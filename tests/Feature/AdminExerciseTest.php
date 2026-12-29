<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ExerciseCatalog;
use App\Services\ExerciseRatings;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminExerciseTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_add_and_edit_an_exercise_in_the_public_catalog(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $details = [
            'name' => 'Latihan katalog tambahan',
            'area' => 'ankle',
            'phase' => 'acute',
            'video_url' => 'https://example.com/video-latihan',
        ] + $this->exerciseDetails();

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.exercises.create'));
        $this->get(route('admin.exercises.create'))->assertOk()->assertSee('Tambah latihan');

        $response = $this->post(route('admin.exercises.store'), $details + ['exercise_code' => 'EX01']);
        $code = DB::table('exercise_catalog_edits')->where('name', $details['name'])->value('exercise_code');
        $this->assertIsString($code);
        $this->assertNotSame('EX01', $code);
        $response->assertRedirectToRoute('admin.exercises.edit', ['exercise' => $code])
            ->assertSessionHas('status', 'Latihan baru ditambahkan.');
        $this->assertDatabaseHas('exercise_catalog_edits', ['exercise_code' => $code] + $details);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee($details['video_url']);
        $this->get(route('admin.exercises.edit', $code))
            ->assertOk()
            ->assertSee($details['name'])
            ->assertSee($details['video_url']);
        $this->get(route('catalog', ['area' => 'ankle', 'phase' => 'acute']))
            ->assertOk()
            ->assertSee($details['name'])
            ->assertSee($details['video_url']);

        $updated = [
            'name' => 'Latihan katalog diperbarui',
            'area' => 'back',
            'phase' => 'subacute',
            'video_url' => 'https://example.com/demonstrasi-baru',
        ] + $details;
        $this->put(route('admin.exercises.update', $code), $updated)
            ->assertRedirectToRoute('admin.exercises.edit', ['exercise' => $code]);
        $this->assertDatabaseHas('exercise_catalog_edits', ['exercise_code' => $code] + $updated);
        $this->get(route('catalog', ['area' => 'back', 'phase' => 'subacute']))
            ->assertOk()
            ->assertSee($updated['name'])
            ->assertSee($updated['video_url'])
            ->assertDontSee($details['video_url']);
        $this->get(route('catalog', ['area' => 'ankle', 'phase' => 'acute']))
            ->assertOk()
            ->assertDontSee($updated['name']);

        $user = User::factory()->create();
        $this->actingAs($user)->put(route('catalog.ratings.update', $code), ['rating' => 4])
            ->assertSessionHas('rated_exercise', $code);
        $rating = DB::table('exercise_ratings')->where('exercise_code', $code)->where('user_id', $user->id)->value('id');
        $this->assertNotNull($rating);
        $this->actingAs($admin)->put(route('admin.ratings.update', ['exercise' => $code, 'rating' => $rating]), ['rating' => 5])
            ->assertRedirectToRoute('admin.ratings.index', ['exercise' => $code]);
        $this->assertDatabaseHas('exercise_ratings', ['exercise_code' => $code, 'user_id' => $user->id, 'rating' => 5]);
    }

    public function test_admin_can_only_add_exercises_to_supported_areas_and_phases(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->from(route('admin.exercises.create'))
            ->post(route('admin.exercises.store'), $this->exerciseDetails() + [
                'area' => 'other',
                'phase' => 'unknown',
                'video_url' => 'https://example.com/video-latihan',
            ])
            ->assertRedirectToRoute('admin.exercises.create')
            ->assertSessionHasErrors([
                'area' => 'Pilih area latihan yang tersedia.',
                'phase' => 'Pilih fase latihan yang tersedia.',
            ]);
        $this->assertDatabaseCount('exercise_catalog_edits', 0);
    }

    public function test_admin_must_provide_an_https_video_when_adding_an_exercise(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $details = $this->exerciseDetails() + ['area' => 'ankle', 'phase' => 'acute'];
        $create = route('admin.exercises.create');
        $store = route('admin.exercises.store');

        $this->actingAs($admin)->from($create)->post($store, $details)
            ->assertRedirect($create)
            ->assertSessionHasErrors(['video_url' => 'Masukkan tautan video latihan.']);
        $this->from($create)->post($store, $details + ['video_url' => 'http://example.com/video'])
            ->assertRedirect($create)
            ->assertSessionHasErrors(['video_url' => 'Masukkan tautan HTTPS yang valid.']);
        $this->assertDatabaseCount('exercise_catalog_edits', 0);
    }

    public function test_public_catalog_shows_a_video_for_every_default_exercise(): void
    {
        $response = $this->get(route('catalog'))->assertOk();

        foreach (config('backtofit.exercises') as $exercise) {
            $response->assertSee('href="'.e($exercise['video_url']).'"', false);
        }
    }

    public function test_only_admins_can_access_the_exercise_creation_form_and_store_exercises(): void
    {
        $create = route('admin.exercises.create');
        $store = route('admin.exercises.store');
        $details = $this->exerciseDetails() + ['area' => 'ankle', 'phase' => 'acute'];

        $this->get($create)->assertRedirectToRoute('login');
        $this->post($store, $details)->assertRedirectToRoute('login');

        $user = User::factory()->create();
        $this->actingAs($user)->get($create)->assertForbidden();
        $this->post($store, $details)->assertForbidden();
        $this->assertDatabaseCount('exercise_catalog_edits', 0);
    }

    public function test_admin_updates_the_public_exercise_without_losing_its_rating(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        app(ExerciseRatings::class)->save($user, 'EX01', 4);
        $details = $this->exerciseDetails();
        app(ExerciseCatalog::class)->save('EX01', ['name' => 'Nama sebelumnya'] + $details);
        $this->actingAs($admin)->get(route('admin.exercises.edit', 'EX01'))
            ->assertOk()
            ->assertSee('Nama sebelumnya');

        $response = $this->put(route('admin.exercises.update', 'EX01'), $details + [
            'exercise_code' => 'EX02',
            'area' => 'back',
        ]);

        $response->assertRedirectToRoute('admin.exercises.edit', ['exercise' => 'EX01'])
            ->assertSessionHas('status', 'Perubahan latihan disimpan.');
        $this->assertDatabaseCount('exercise_catalog_edits', 1);
        $this->assertDatabaseHas('exercise_catalog_edits', ['exercise_code' => 'EX01'] + $details);
        $this->get(route('catalog', ['area' => 'ankle', 'phase' => 'acute']))
            ->assertOk()
            ->assertSee('Ankle Pumps Dasar')
            ->assertSee('4,0 / 5')
            ->assertDontSee('Nama sebelumnya');
    }

    public function test_admin_cannot_save_incomplete_details_or_edit_an_unknown_exercise(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $this->from(route('admin.exercises.edit', 'EX01'))
            ->put(route('admin.exercises.update', 'EX01'), ['name' => 'Nama baru'])
            ->assertRedirectToRoute('admin.exercises.edit', ['exercise' => 'EX01'])
            ->assertSessionHasErrors(['goal', 'dose', 'equipment', 'target', 'safety']);
        $this->put(route('admin.exercises.update', 'EX99'), $this->exerciseDetails())->assertNotFound();
        $this->assertDatabaseCount('exercise_catalog_edits', 0);
    }

    public function test_new_consultation_uses_the_edited_catalog_details(): void
    {
        app(ExerciseCatalog::class)->save('EX01', $this->exerciseDetails());
        $this->installKnowledgeFixture($this->samplePackageRules());

        $response = $this->post(route('consultations.store'), [
            'area' => 'ankle',
            'days' => 1,
            'pain' => 2,
            'age' => 28,
            'fitness' => 'active',
            'equipment' => 'simple',
            'red_flags' => array_fill_keys(['rf01', 'rf02', 'rf03', 'rf04', 'rf05', 'rf06'], 'no'),
            'acknowledged' => '1',
        ]);

        $response->assertRedirect()
            ->assertSessionHas('consultations.0.package_code', 'K01');
        $this->get($response->headers->get('Location'))
            ->assertOk()
            ->assertSee('Ankle Pumps Dasar')
            ->assertSee('Tonton video')
            ->assertSee(config('backtofit.exercises.EX01.video_url'));
    }

    /** @return array{name: string, goal: string, dose: string, equipment: string, target: string, safety: string} */
    private function exerciseDetails(): array
    {
        return [
            'name' => 'Ankle Pumps Dasar',
            'goal' => 'Latihan gerak pergelangan kaki.',
            'dose' => config('backtofit.exercises.EX01.dose'),
            'equipment' => config('backtofit.exercises.EX01.equipment'),
            'target' => config('backtofit.exercises.EX01.target'),
            'safety' => config('backtofit.exercises.EX01.safety'),
        ];
    }
}
