@extends('layouts.app')

@section('title', 'Kelola pengguna')

@section('content')
<div class="mx-auto max-w-4xl px-5 pt-12 lg:px-8">
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-[#176d59] hover:underline">← Panel admin</a>
    <h1 class="mt-4 text-3xl font-black tracking-tight">Kelola pengguna</h1>

    <section class="form-panel mt-6" aria-label="Daftar pengguna">
        @forelse ($users as $user)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e6ece7] py-4">
                <div class="min-w-0">
                    <p class="font-semibold text-[#22584c]">{{ $user->name }}</p>
                    <p class="break-all text-sm text-[#52706d]">{{ $user->email }}</p>
                </div>
                <a href="{{ route('admin.users.edit', $user) }}" class="rounded-lg bg-[#edf5ec] px-4 py-2 text-sm font-bold text-[#176d59] hover:underline">
                    Edit profil<span class="sr-only"> {{ $user->name }}</span>
                </a>
            </div>
        @empty
            <p class="text-sm text-[#52706d]">Belum ada pengguna terdaftar.</p>
        @endforelse

        @if ($users->hasPages())
            <div class="mt-5">{{ $users->links() }}</div>
        @endif
    </section>
</div>
@endsection
