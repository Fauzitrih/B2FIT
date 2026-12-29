<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        return view('admin.users', [
            'users' => User::where('is_admin', false)->orderBy('name')->orderBy('id')->paginate(20),
        ]);
    }

    public function edit(User $user): View
    {
        abort_if($user->is_admin, 404);

        return view('admin.edit-user', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is_admin, 404);

        $profile = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)->ignore($user)],
        ], [
            'required' => 'Bagian ini wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.unique' => 'Email ini sudah digunakan.',
            'max.string' => 'Gunakan paling banyak :max karakter.',
        ]);

        $user->fill($profile);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Email ini sudah digunakan.']);
        }

        return redirect()->route('admin.users.edit', $user)->with('status', 'Profil pengguna diperbarui.');
    }
}
