<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function loginForm(): View
    {
        return view('auth.access', ['registering' => false]);
    }

    public function registerForm(): View
    {
        return view('auth.access', ['registering' => true]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'required' => 'Bagian ini wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
        ]);

        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return $this->afterSignIn($request);
    }

    public function register(Request $request): RedirectResponse
    {
        $account = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'regex:/\A[^\x00]{1,72}\z/', 'confirmed'],
        ], [
            'required' => 'Bagian ini wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.unique' => 'Email ini sudah digunakan.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Gunakan minimal 8 karakter.',
            'password.regex' => 'Kata sandi terlalu panjang atau mengandung karakter yang tidak didukung.',
        ]);

        try {
            $user = User::create($account);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Email ini sudah digunakan.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->afterSignIn($request);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function afterSignIn(Request $request): RedirectResponse
    {
        $destination = $request->query('next') === 'catalog' ? 'catalog' : 'dashboard';

        return redirect()->intended(route($destination));
    }
}
