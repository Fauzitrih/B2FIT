@extends('layouts.app')

@section('title', 'Akun saya')

@section('content')
<div class="mx-auto max-w-4xl px-5 pt-12 lg:px-8">
    <header class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight sm:text-4xl">Akun saya</h1>
            <p class="mt-2 text-sm text-[#52706d]">{{ $user->name }} · {{ $user->email }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="rounded-full border border-[#cdded4] bg-white px-5 py-2.5 text-sm font-bold text-[#265d55] hover:border-[#2f9c7f]">Keluar</button>
        </form>
    </header>

    <a href="{{ route('consultations.history') }}" class="mt-5 inline-flex rounded-full bg-[#155f56] px-5 py-2.5 text-sm font-bold text-white">Riwayat konsultasi</a>

    <section class="form-panel mt-7" aria-labelledby="my-ratings">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 id="my-ratings" class="text-xl font-bold">Rating saya</h2>
            <a href="{{ route('catalog') }}" class="text-sm font-bold text-[#176d59] underline underline-offset-4">Lihat katalog latihan</a>
        </div>
        @if ($userRatings->isEmpty())
            <p class="mt-5 text-sm text-[#52706d]">Anda belum memberi rating latihan.</p>
        @else
            <ul class="mt-4 divide-y divide-[#e6ece7]">
                @foreach ($userRatings as $code => $rating)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-4">
                        <a href="{{ route('catalog') }}#latihan-{{ $code }}" class="font-semibold text-[#22584c] hover:underline">{{ $exercises[$code]['name'] }}</a>
                        <span class="text-sm font-bold text-[#31594f]"><span class="text-amber-600" aria-hidden="true">★</span> {{ $rating }} / 5</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection
