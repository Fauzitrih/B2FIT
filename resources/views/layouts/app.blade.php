<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f9f5">
    <meta name="description" content="Back To Fit membantu menemukan panduan latihan pemulihan fisik ringan yang sesuai dengan kondisi Anda.">
    <title>@yield('title', 'Back To Fit') — Panduan pemulihan yang lebih terarah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7f9f5] text-[#183438] antialiased">
    <div class="border-b border-[#d8e6e0] bg-[#e9f2ec] px-4 py-2 text-center text-xs font-medium leading-relaxed text-[#3b6a61]">
        Informasi edukasi. Konsultasikan keputusan perawatan dengan tenaga kesehatan.
    </div>
    <header class="sticky top-0 z-40 border-b border-[#e4ebe7] bg-[#f7f9f5]/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-4 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="Back To Fit — beranda">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#155f56] text-white shadow-sm">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" aria-hidden="true"><path d="M3 16.5c3.5 0 4-7.5 7.5-7.5 2.5 0 2.5 7 5 7 2.2 0 2.6-4 6.5-4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><circle cx="12.5" cy="4.5" r="2" fill="currentColor"/></svg>
                </span>
                <span class="text-xl font-black tracking-[-.055em]">Back<span class="text-[#2c9d81]">To</span>Fit<span class="text-[#f2a65a]">.</span></span>
            </a>
            <nav class="hidden items-center gap-6 text-sm font-semibold text-[#52706d] md:flex" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'nav-active' : '' }}">Beranda</a>
                <a href="{{ route('catalog') }}" class="nav-link {{ request()->routeIs('catalog') ? 'nav-active' : '' }}">Katalog latihan</a>
                <a href="{{ route('consultations.history') }}" class="nav-link {{ request()->routeIs('consultations.history') ? 'nav-active' : '' }}">Riwayat</a>
            </nav>
            <div class="hidden shrink-0 items-center gap-4 text-sm font-bold md:flex">
                @auth
                    @can('view-admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-link text-[#155f56]">Panel admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="nav-link text-[#155f56]">Akun saya</a>
                    @endcan
                @elseif (! ($staticPreview ?? false))
                    <a href="{{ route('login') }}" class="nav-link text-[#155f56]">Masuk</a>
                @endauth
                <a href="{{ route('consultations.create') }}" class="rounded-full bg-[#155f56] px-4 py-3 text-white transition hover:bg-[#104d46]">Mulai konsultasi</a>
            </div>
            <button type="button" id="menu-toggle" class="flex h-10 w-10 items-center justify-center rounded-lg border border-[#dce8e1] md:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-menu"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
        </div>
        <nav id="mobile-menu" class="hidden border-t border-[#e4ebe7] px-5 pb-5 pt-3 text-sm font-semibold md:hidden" aria-label="Navigasi seluler">
            <a class="block py-2" href="{{ route('home') }}">Beranda</a>
            <a class="block py-2" href="{{ route('catalog') }}">Katalog latihan</a>
            <a class="block py-2" href="{{ route('consultations.history') }}">Riwayat</a>
            @auth
                @can('view-admin')
                    <a class="block py-2" href="{{ route('admin.dashboard') }}">Panel admin</a>
                @else
                    <a class="block py-2" href="{{ route('dashboard') }}">Akun saya</a>
                @endcan
            @elseif (! ($staticPreview ?? false))
                <a class="block py-2" href="{{ route('login') }}">Masuk</a>
            @endauth
            <a class="mt-3 block rounded-full bg-[#155f56] px-5 py-3 text-center text-white" href="{{ route('consultations.create') }}">Mulai konsultasi</a>
        </nav>
    </header>

    <main id="main-content">@yield('content')</main>

    <footer class="mt-24 border-t border-[#dce8e1] bg-[#eff4ed]">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-12 md:grid-cols-[1.4fr_1fr_1fr] lg:px-8">
            <div>
                <div class="text-xl font-black tracking-[-.055em]">Back<span class="text-[#2c9d81]">To</span>Fit<span class="text-[#f2a65a]">.</span></div>
                <p class="mt-3 max-w-sm text-sm leading-7 text-[#6a817b]">Screening awal dan informasi edukasi latihan pemulihan cedera fisik ringan.</p>
            </div>
            <div><h2 class="text-sm font-bold">Jelajahi</h2><div class="mt-4 grid gap-3 text-sm text-[#6a817b]"><a href="{{ route('consultations.create') }}">Mulai screening</a><a href="{{ route('catalog') }}">Katalog latihan</a><a href="{{ route('consultations.history') }}">Riwayat konsultasi</a><a href="{{ route('consultations.method') }}">Cara kerja sistem</a></div></div>
            <div><h2 class="text-sm font-bold">Keselamatan</h2><p class="mt-4 text-sm leading-7 text-[#6a817b]">Jika gejala berat, memburuk, atau muncul tanda bahaya, hentikan latihan dan segera hubungi tenaga kesehatan.</p></div>
        </div>
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-3 border-t border-[#dce8e1] px-5 py-5 text-xs text-[#82958e] md:flex-row lg:px-8"><span>© {{ date('Y') }} Back To Fit</span><span>Dibuat untuk Proyek TI II · D3 Teknik Informatika ULBI</span></div>
    </footer>
</body>
</html>
