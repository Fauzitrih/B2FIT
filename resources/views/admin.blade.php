@extends('layouts.app')

@section('title', 'Panel admin')

@section('content')
<div class="mx-auto max-w-6xl px-5 pt-12 lg:px-8">
    <header class="flex flex-wrap items-start justify-between gap-4">
        <h1 class="text-3xl font-black tracking-tight sm:text-4xl">Panel admin</h1>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.knowledge.index') }}" class="rounded-full border border-[#cdded4] bg-white px-5 py-2.5 text-sm font-bold text-[#265d55] hover:border-[#2f9c7f]">Basis pengetahuan</a>
            <a href="{{ route('admin.users.index') }}" class="rounded-full bg-[#155f56] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#104d46]">Kelola pengguna</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded-full border border-[#cdded4] bg-white px-5 py-2.5 text-sm font-bold text-[#265d55] hover:border-[#2f9c7f]">Keluar</button>
            </form>
        </div>
    </header>

    <section class="form-panel mt-7" aria-labelledby="catalog-ratings">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 id="catalog-ratings" class="text-xl font-bold">Katalog dan rating latihan</h2>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('catalog') }}" class="text-sm font-bold text-[#176d59] underline underline-offset-4">Lihat katalog latihan</a>
                <a href="{{ route('admin.exercises.create') }}" class="rounded-full bg-[#155f56] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#104d46]">Tambah latihan</a>
            </div>
        </div>
        <p class="mt-2 text-sm text-[#52706d]">{{ $ratingSummaries->sum('rating_count') }} penilaian pada {{ $ratingSummaries->count() }} dari {{ count($exercises) }} latihan</p>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead class="bg-[#edf5ec] text-[#31594f]">
                    <tr>
                        <th scope="col" class="px-3 py-3">Latihan</th>
                        <th scope="col" class="px-3 py-3">Rata-rata</th>
                        <th scope="col" class="px-3 py-3 text-right">Jumlah penilaian</th>
                        <th scope="col" class="px-3 py-3">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e6ece7]">
                    @foreach ($exercises as $code => $exercise)
                        @php($summary = $ratingSummaries->get($code))
                        <tr>
                            <th scope="row" class="px-3 py-3 font-semibold">
                                <span class="block text-xs font-medium text-[#52706d]">{{ $code }}</span>
                                <a class="hover:underline" href="{{ route('catalog') }}#latihan-{{ $code }}">{{ $exercise['name'] }}</a>
                            </th>
                            <td class="px-3 py-3 text-[#31594f]">
                                {{ $summary ? number_format($summary->average_rating, 1, ',', '.').' / 5' : 'Belum ada rating' }}
                            </td>
                            <td class="px-3 py-3 text-right tabular-nums">{{ $summary->rating_count ?? 0 }}</td>
                            <td class="px-3 py-3">
                                <div class="flex min-w-24 flex-wrap gap-x-3 gap-y-2 text-xs font-bold text-[#176d59] sm:text-sm">
                                    <a class="hover:underline" href="{{ route('admin.exercises.edit', $code) }}">Edit latihan<span class="sr-only"> {{ $exercise['name'] }}</span></a>
                                    @if (! empty($exercise['video_url']))
                                        <a class="hover:underline" href="{{ $exercise['video_url'] }}" target="_blank" rel="noopener noreferrer">Tonton video<span class="sr-only"> {{ $exercise['name'] }} (tab baru)</span></a>
                                    @endif
                                    <a class="hover:underline" href="{{ route('admin.ratings.index', $code) }}">Kelola rating<span class="sr-only"> {{ $exercise['name'] }}</span></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
