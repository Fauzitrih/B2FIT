@extends('layouts.app')

@section('title', $registering ? 'Daftar akun' : 'Masuk')

@section('content')
<div class="mx-auto max-w-lg px-5 pt-12 sm:pt-16">
    @php($next = request()->query('next') === 'catalog' ? ['next' => 'catalog'] : [])
    <section class="form-panel">
        <h1 class="text-3xl font-black tracking-tight">{{ $registering ? 'Daftar akun' : 'Masuk' }}</h1>

        <form method="POST" action="{{ route($registering ? 'register' : 'login', $next) }}" class="mt-6 grid gap-5">
            @csrf
            @if ($registering)
                <div>
                    <label class="field-label" for="name">Nama</label>
                    <input class="field-input" id="name" name="name" autocomplete="name" maxlength="100" value="{{ old('name') }}" required>
                    @error('name')
                        <p class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            @endif
            <div>
                <label class="field-label" for="email">Email</label>
                <input class="field-input" type="email" id="email" name="email" autocomplete="email" maxlength="255" value="{{ old('email') }}" required>
                @error('email')
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="field-label" for="password">Kata sandi</label>
                <input class="field-input" type="password" id="password" name="password" autocomplete="{{ $registering ? 'new-password' : 'current-password' }}" @if ($registering) minlength="8" maxlength="72" aria-describedby="password-hint" @endif required>
                @if ($registering)
                    <p id="password-hint" class="mt-2 text-xs text-[#52706d]">Gunakan minimal 8 karakter.</p>
                @endif
                @error('password')
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            @if ($registering)
                <div>
                    <label class="field-label" for="password_confirmation">Konfirmasi kata sandi</label>
                    <input class="field-input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
                </div>
            @endif
            <button type="submit" class="rounded-xl bg-[#155f56] px-5 py-3 text-sm font-bold text-white hover:bg-[#104d46]">{{ $registering ? 'Buat akun' : 'Masuk' }}</button>
        </form>

        <p class="mt-6 text-sm text-[#52706d]">
            @if ($registering)
                Sudah punya akun? <a class="font-bold text-[#176d59] underline" href="{{ route('login', $next) }}">Masuk</a>
            @else
                Belum punya akun? <a class="font-bold text-[#176d59] underline" href="{{ route('register', $next) }}">Daftar</a>
            @endif
        </p>
    </section>
</div>
@endsection
