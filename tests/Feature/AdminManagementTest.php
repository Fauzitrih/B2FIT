<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ExerciseRatings;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_users_cannot_change_admin_managed_records(): void
    {
        $user = User::factory()->create();
        $ratings = app(ExerciseRatings::class);
        $ratings->save($user, 'EX01', 3);
        $ratingId = DB::table('exercise_ratings')->value('id');

        $this->put(route('admin.exercises.update', 'EX01'))->assertRedirectToRoute('login');
        $this->actingAs($user);
        $this->put(route('admin.exercises.update', 'EX01'))->assertForbidden();
        $this->put(route('admin.ratings.update', ['exercise' => 'EX01', 'rating' => $ratingId]), ['rating' => 5])->assertForbidden();
        $this->put(route('admin.users.update', $user), ['name' => 'Perubahan paksa'])->assertForbidden();
        $this->assertDatabaseCount('exercise_catalog_edits', 0);
        $this->assertSame(3, $ratings->forUser($user, ['EX01'])->get('EX01'));
        $this->assertSame($user->name, $user->refresh()->name);
    }

    public function test_admin_can_update_an_existing_rating_and_its_public_average(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $ratings = app(ExerciseRatings::class);
        $ratings->save($user, 'EX01', 3);
        $ratings->save($otherUser, 'EX01', 5);
        $ratings->save($user, 'EX02', 1);
        $ratingId = DB::table('exercise_ratings')->where('exercise_code', 'EX01')->where('user_id', $user->id)->value('id');
        $this->actingAs($admin)->get(route('admin.ratings.index', 'EX01'))
            ->assertOk()->assertSee($user->email)->assertSee($otherUser->email);

        $response = $this->put(route('admin.ratings.update', ['exercise' => 'EX01', 'rating' => $ratingId]), ['rating' => 4]);

        $response->assertRedirectToRoute('admin.ratings.index', ['exercise' => 'EX01'])
            ->assertSessionHas('status', 'Rating diperbarui.');
        $this->assertDatabaseCount('exercise_ratings', 3);
        $this->assertSame(['EX01' => 4, 'EX02' => 1], $ratings->forUser($user, ['EX01', 'EX02'])->all());
        $this->get(route('catalog'))->assertOk()->assertSee('4,5 / 5')->assertSee('(2 penilaian)');
    }

    public function test_admin_rating_edit_requires_a_valid_value_and_matching_exercise(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $ratings = app(ExerciseRatings::class);
        $ratings->save($user, 'EX01', 3);
        $ratingId = DB::table('exercise_ratings')->value('id');
        $this->actingAs($admin);

        $this->from(route('admin.ratings.index', 'EX01'))
            ->put(route('admin.ratings.update', ['exercise' => 'EX01', 'rating' => $ratingId]), ['rating' => 9])
            ->assertSessionHasErrorsIn('rating_'.$ratingId, ['rating' => 'Pilih rating dari 1 sampai 5 bintang.']);
        $this->put(route('admin.ratings.update', ['exercise' => 'EX02', 'rating' => $ratingId]), ['rating' => 5])
            ->assertNotFound();
        $this->assertSame(3, $ratings->forUser($user, ['EX01'])->get('EX01'));
    }

    public function test_admin_can_change_a_user_profile_without_changing_credentials_or_role(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $password = $user->password;
        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertOk()->assertSee($user->email)->assertDontSee($admin->email);
        $this->get(route('admin.users.edit', $user))->assertOk()->assertSee($user->email);

        $response = $this->put(route('admin.users.update', $user), [
            'name' => 'Nama Diperbarui',
            'email' => 'updated@example.com',
            'is_admin' => true,
            'password' => 'kata-sandi-pengganti',
        ]);

        $response->assertRedirectToRoute('admin.users.edit', $user)
            ->assertSessionHas('status', 'Profil pengguna diperbarui.');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Diperbarui',
            'email' => 'updated@example.com',
            'password' => $password,
            'is_admin' => false,
            'email_verified_at' => null,
        ]);
    }

    public function test_admin_cannot_edit_other_admins_or_assign_an_existing_email(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => 'Perubahan nama',
            'email' => 'updated@example.com',
        ])->assertNotFound();
        $this->from(route('admin.users.edit', $user))->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => $admin->email,
        ])->assertSessionHasErrors(['email' => 'Email ini sudah digunakan.']);
        $this->assertSame($user->email, $user->refresh()->email);
    }
}
