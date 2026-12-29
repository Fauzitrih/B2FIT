@extends('layouts.app')

@section('title', 'Edit profil pengguna')

@section('content')
<div class="mx-auto max-w-2xl px-5 pt-12 lg:px-8">
    <a href="{{ route('admin.users.index') }}" class="text-sm font-bold text-[#176d59] hover:underline">← Kelola pengguna</a>
    <h1 class="mt-4 text-3xl font-black tracking-tight">Edit profil pengguna</h1>

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="form-panel mt-6 grid gap-5">
        @csrf
        @method('PUT')

        @if (session('status'))
            <p role="status" class="rounded-xl bg-[#edf5ec] px-4 py-3 text-sm font-semibold text-[#176d59]">{{ session('status') }}</p>
        @endif

        <div>
            <label class="field-label" for="name">Nama</label>
            <input class="field-input" id="name" name="name" maxlength="100" value="{{ old('name', $user->name) }}" required>
            @error('name')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="field-label" for="email">Email</label>
            <input class="field-input" type="email" id="email" name="email" maxlength="255" value="{{ old('email', $user->email) }}" required>
            @error('email')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="justify-self-start rounded-xl bg-[#155f56] px-5 py-3 text-sm font-bold text-white hover:bg-[#104d46]">Simpan profil</button>
    </form>
</div>
@endsection
