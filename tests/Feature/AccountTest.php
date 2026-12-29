<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ExerciseRatings;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_creates_a_regular_user_and_returns_to_the_catalog_if_requested(): void
    {
        $registration = route('register', ['next' => 'catalog']);
        $this->get($registration)->assertOk()->assertSee('Buat akun');

        $response = $this->post($registration, [
            'name' => 'Dara',
            'email' => 'dara@example.com',
            'password' => 'kata-sandi-aman',
            'password_confirmation' => 'kata-sandi-aman',
            'is_admin' => true,
        ]);

        $response->assertRedirectToRoute('catalog');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'dara@example.com', 'is_admin' => false]);
    }

    public function test_sign_in_and_sign_out_use_the_account_session(): void
    {
        $user = User::factory()->create();
        $this->get(route('login'))->assertOk()->assertSee('Kata sandi');

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirectToRoute('dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirectToRoute('home');
        $this->assertGuest();
    }

    #[TestWith(["contoh\0kata-sandi"], 'null byte')]
    #[TestWith(['日本語日本語日本語日本語日本語日本語日本語日本語日本語'], 'multibyte password over 72 bytes')]
    public function test_registration_rejects_passwords_that_cannot_be_hashed_safely(string $password): void
    {
        $response = $this->from(route('register'))->post(route('register'), [
            'name' => 'Dara',
            'email' => 'dara@example.com',
            'password' => $password,
            'password_confirmation' => $password,
        ]);

        $response->assertRedirectToRoute('register')
            ->assertSessionHasErrors(['password' => 'Kata sandi terlalu panjang atau mengandung karakter yang tidak didukung.']);
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_invalid_credentials_do_not_open_an_account_session(): void
    {
        $user = User::factory()->create();

        $response = $this->from(route('login'))->post(route('login'), [
            'email' => $user->email,
            'password' => 'kata-sandi-salah',
        ]);

        $response->assertRedirectToRoute('login')
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        $this->assertGuest();
    }

    public function test_user_dashboard_shows_only_the_users_ratings(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $ratings = app(ExerciseRatings::class);
        $ratings->save($user, 'EX01', 5);
        $ratings->save($anotherUser, 'EX02', 2);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Rating saya')
            ->assertSee('Ankle Pumps')
            ->assertSee('5 / 5')
            ->assertDontSee('Ankle Alphabet');
    }

    public function test_guest_and_regular_user_cannot_open_the_admin_panel(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirectToRoute('login');

        $response = $this->actingAs(User::factory()->create())->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_admin_dashboard_lists_rating_totals_and_unrated_exercises(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        app(ExerciseRatings::class)->save($user, 'EX01', 4);
        $this->actingAs($admin)->get(route('dashboard'))->assertRedirectToRoute('admin.dashboard');

        $response = $this->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('1 penilaian pada 1 dari 27 latihan')
            ->assertSee('4,0 / 5')
            ->assertSee('Belum ada rating')
            ->assertSee('EX27');
    }
}
