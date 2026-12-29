@extends('layouts.app')

@section('title', $heading)

@section('content')
<div class="mx-auto max-w-3xl px-5 pt-12 lg:px-8">
    <h1 class="text-4xl font-black tracking-tight">{{ $heading }}</h1>
    <p class="mt-4 text-sm leading-7 text-[#52706d]">Screening, rekomendasi personal, akun, dan riwayat tersedia melalui aplikasi Back To Fit dengan server Laravel dan database.</p>
    <div class="mt-6 flex flex-wrap gap-4 text-sm font-bold text-[#176d59]">
        <a class="underline" href="{{ route('catalog') }}">Lihat katalog latihan</a>
        <a class="underline" href="{{ route('consultations.method') }}">Pelajari Forward Chaining</a>
    </div>
</div>
@endsection
