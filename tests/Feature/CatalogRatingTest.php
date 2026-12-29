<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ExerciseRatings;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class CatalogRatingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_catalog_can_rank_rated_exercises_by_average_within_filters(): void
    {
        $user = User::factory()->create();
        $ratings = app(ExerciseRatings::class);
        $ratings->save($user, 'EX01', 3);
        $ratings->save($user, 'EX02', 5);
        $ratings->save($user, 'EX10', 5);

        $this->get(route('catalog', ['area' => 'ankle', 'phase' => 'acute', 'sort' => 'top']))
            ->assertOk()
            ->assertSeeInOrder(['Ankle Alphabet', 'Ankle Pumps', 'Isometric Ankle Eversion'])
            ->assertDontSee('Supine Pelvic Tilt');
    }

    public function test_catalog_shows_shared_ratings_and_only_the_signed_in_users_selection(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $ratings = app(ExerciseRatings::class);
        $ratings->save($user, 'EX01', 4);
        $ratings->save($anotherUser, 'EX01', 5);
        $ratings->save($anotherUser, 'EX02', 2);

        $response = $this->actingAs($user)->get(route('catalog', ['area' => 'ankle', 'phase' => 'acute']));

        $response->assertOk()
            ->assertSee('4,5 / 5')
            ->assertSee('(2 penilaian)')
            ->assertSee('Belum ada rating')
            ->assertSee('Rating Anda')
            ->assertViewHas('userRatings', fn ($userRatings): bool => $userRatings->all() === ['EX01' => 4]);
    }

    public function test_guest_can_see_the_catalog_and_is_redirected_to_login_when_submitting_a_rating(): void
    {
        $this->get(route('catalog'))
            ->assertOk()
            ->assertSee('Masuk untuk memberi rating')
            ->assertDontSee('Simpan rating');

        $response = $this->put(route('catalog.ratings.update', 'EX01'), ['rating' => 4]);

        $response->assertRedirectToRoute('login');
        $this->assertDatabaseCount('exercise_ratings', 0);
    }

    public function test_rating_is_saved_for_the_current_account_and_keeps_the_catalog_filters(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $filters = ['area' => 'ankle', 'phase' => 'acute'];

        $response = $this->actingAs($user)
            ->put(route('catalog.ratings.update', ['exercise' => 'EX01'] + $filters), [
                'rating' => 5,
                'user_id' => $anotherUser->id,
                'exercise_code' => 'EX02',
            ]);

        $response->assertRedirect(route('catalog', $filters).'#latihan-EX01')
            ->assertSessionHas('rated_exercise', 'EX01');
        $this->assertDatabaseCount('exercise_ratings', 1);
        $this->assertDatabaseHas('exercise_ratings', ['user_id' => $user->id, 'exercise_code' => 'EX01', 'rating' => 5]);
    }

    public function test_rating_an_exercise_again_updates_only_the_current_users_rating(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $ratings = app(ExerciseRatings::class);
        $ratings->save($user, 'EX01', 3);
        $ratings->save($anotherUser, 'EX01', 5);
        $ratings->save($user, 'EX02', 4);

        $response = $this->actingAs($user)->put(route('catalog.ratings.update', 'EX01'), ['rating' => 1]);

        $response->assertRedirect(route('catalog').'#latihan-EX01');
        $this->assertDatabaseCount('exercise_ratings', 3);
        $this->assertDatabaseHas('exercise_ratings', ['user_id' => $user->id, 'exercise_code' => 'EX01', 'rating' => 1]);
        $this->assertDatabaseHas('exercise_ratings', ['user_id' => $anotherUser->id, 'exercise_code' => 'EX01', 'rating' => 5]);
        $this->assertDatabaseHas('exercise_ratings', ['user_id' => $user->id, 'exercise_code' => 'EX02', 'rating' => 4]);
    }

    #[TestWith([[]], 'missing rating')]
    #[TestWith([['rating' => 0]], 'below range')]
    #[TestWith([['rating' => 6]], 'above range')]
    #[TestWith([['rating' => 2.5]], 'fractional rating')]
    public function test_invalid_rating_returns_a_card_error_without_saving(array $payload): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('catalog'))
            ->put(route('catalog.ratings.update', 'EX01'), $payload);

        $response->assertRedirectToRoute('catalog')
            ->assertSessionHasErrorsIn('EX01', ['rating' => 'Pilih rating dari 1 sampai 5 bintang.']);
        $this->assertDatabaseCount('exercise_ratings', 0);
    }

    public function test_unknown_exercise_cannot_be_rated(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('catalog.ratings.update', 'EX99'), ['rating' => 5]);

        $response->assertNotFound();
        $this->assertDatabaseCount('exercise_ratings', 0);
    }

    public function test_admin_cannot_submit_a_user_rating(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->put(route('catalog.ratings.update', 'EX01'), ['rating' => 5]);

        $response->assertForbidden();
        $this->assertDatabaseCount('exercise_ratings', 0);
    }
}
