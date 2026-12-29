@extends('layouts.app')

@section('title', 'Katalog latihan')

@section('content')
<div class="mx-auto max-w-7xl px-5 pb-24 pt-12 lg:px-8">
    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#82998d]">
        <a href="{{ route('home') }}">Beranda</a>
        <span>›</span>
        <span class="text-[#176d59]">Katalog latihan</span>
    </div>

    <div class="mt-10 flex flex-col justify-between gap-5 md:flex-row md:items-end">
        <div>
            <span class="section-eyebrow">PUSTAKA GERAKAN</span>
            <h1 class="mt-4 text-4xl font-black tracking-[-.055em] sm:text-5xl">Latihan untuk setiap fase.</h1>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-[#72897f]">Jelajahi latihan dan referensi gerakan. Kesesuaian latihan untuk kondisi Anda memerlukan penilaian tenaga kesehatan.</p>
        </div>
        <a href="{{ route('consultations.create') }}" class="shrink-0 rounded-full bg-[#155f56] px-6 py-3 text-center text-sm font-bold text-white">Mulai screening ↗</a>
    </div>

    <form method="GET" action="{{ route('catalog') }}" class="mt-9 flex flex-wrap items-end gap-3 rounded-[1.5rem] border border-[#e0eae2] bg-white p-5">
        <div class="min-w-[210px] flex-1">
            <label class="field-label" for="area">Area cedera</label>
            <select name="area" id="area" class="field-input">
                <option value="">Semua area</option>
                @foreach (config('backtofit.areas') as $key => $item)
                    <option value="{{ $key }}" @selected(($filters['area'] ?? null) === $key)>{{ $item['name'] }}</option>
                @endforeach
            </select>
        </div>
        @unless ($staticPreview ?? false)
            <div class="min-w-[150px] flex-1">
                <label class="field-label" for="sort">Urutkan</label>
                <select name="sort" id="sort" class="field-input">
                    <option value="">Kode latihan</option>
                    <option value="top" @selected(($filters['sort'] ?? null) === 'top')>Rating tertinggi</option>
                </select>
            </div>
        @endunless
        <div class="min-w-[210px] flex-1">
            <label class="field-label" for="phase">Fase pemulihan</label>
            <select name="phase" id="phase" class="field-input">
                <option value="">Semua fase</option>
                @foreach (config('backtofit.phases') as $key => $item)
                    <option value="{{ $key }}" @selected(($filters['phase'] ?? null) === $key)>{{ $item['name'] }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="rounded-xl bg-[#e6f2e8] px-6 py-3.5 text-sm font-bold text-[#216c57]">Terapkan filter</button>
        <a href="{{ route('catalog') }}" class="px-3 py-3.5 text-sm font-semibold text-[#7c9187]">Atur ulang</a>
    </form>

    @if (! ($staticPreview ?? false) && auth()->guest())
        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#dce8e1] bg-[#edf5ec] px-5 py-4 text-sm text-[#31594f]">
            <p>Masuk untuk memberi rating pada latihan.</p>
            <a href="{{ route('login', ['next' => 'catalog']) }}" class="rounded-lg bg-white px-4 py-2 font-bold text-[#176d59] hover:underline">Masuk</a>
        </div>
    @endif

    <div class="mt-7 flex flex-wrap items-center justify-between gap-2">
        <p class="text-sm font-semibold text-[#758b80]">Menampilkan <strong data-catalog-count class="text-[#1f6353]">{{ $exercises->count() }}</strong> latihan</p>
        <p class="text-xs text-[#90a399]">Dosis dasar · dapat disesuaikan setelah konsultasi</p>
    </div>

    <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($exercises as $code => $exercise)
            @php($summary = $ratingSummaries->get($code))
            @php($userRating = $userRatings->get($code))
            <article id="latihan-{{ $code }}" data-exercise-area="{{ $exercise['area'] }}" data-exercise-phase="{{ $exercise['phase'] }}" class="exercise-card flex scroll-mt-28 flex-col">
                <div class="flex items-center justify-between gap-3">
                    <span class="rounded-full bg-[#e6f3e9] px-3 py-1 text-xs font-bold text-[#26735e]">{{ $code }}</span>
                    <span class="text-xs font-semibold text-[#86a092]">{{ config('backtofit.phases.'.$exercise['phase'].'.name') }}</span>
                </div>
                <div class="mt-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#edf5ec] text-3xl text-[#2b8f70]">✳</div>
                <p class="mt-6 text-xs font-bold uppercase tracking-widest text-[#5ca888]">{{ config('backtofit.areas.'.$exercise['area'].'.name') }}</p>
                <h2 class="mt-2 text-xl font-bold leading-snug">{{ $exercise['name'] }}</h2>
                @unless ($staticPreview ?? false)
                    <div class="mt-3 flex items-center gap-2 text-sm text-[#52706d]">
                    <span aria-hidden="true" class="text-lg leading-none text-amber-600">★</span>
                    @if ($summary)
                        <strong class="text-[#22584c]">{{ number_format($summary->average_rating, 1, ',', '.') }} / 5</strong>
                        <span>({{ $summary->rating_count }} penilaian)</span>
                    @else
                        <span>Belum ada rating</span>
                    @endif
                    </div>
                @endunless
                <p class="mt-3 min-h-16 text-sm leading-7 text-[#738a82]">{{ $exercise['goal'] }}</p>
                <div class="mt-5 border-t border-[#e6ece7] pt-5 text-sm">
                    <span class="text-xs font-bold tracking-wider text-[#91a59a]">DOSIS DASAR</span>
                    <p class="mt-2 font-bold text-[#22584c]">{{ $exercise['dose'] }}</p>
                    <span class="mt-4 block text-xs font-bold tracking-wider text-[#91a59a]">ALAT</span>
                    <p class="mt-2 leading-6">{{ $exercise['equipment'] }}</p>
                    <span class="mt-4 block text-xs font-bold tracking-wider text-[#91a59a]">TARGET</span>
                    <p class="mt-2 leading-6">{{ $exercise['target'] }}</p>
                </div>
                <div class="mt-5 rounded-xl bg-[#f4f7f1] p-4 text-xs leading-6 text-[#62776d]">
                    <strong>Perhatikan</strong> · {{ $exercise['safety'] }}
                </div>
                @include('consultations.exercise-guide', ['exercise' => $exercise, 'showInstructions' => false])

                @can('rate-exercises')
                    <div class="mt-auto pt-5">
                        <form method="POST" action="{{ route('catalog.ratings.update', ['exercise' => $code] + $filters) }}" class="border-t border-[#e6ece7] pt-4">
                            @csrf
                            @method('PUT')
                            <fieldset>
                                <legend class="text-sm font-bold text-[#31594f]">Rating Anda<span class="sr-only"> untuk {{ $exercise['name'] }}</span></legend>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @for ($star = 1; $star <= 5; $star++)
                                        <label class="cursor-pointer">
                                            <input type="radio" class="peer sr-only" name="rating" value="{{ $star }}" @checked((int) $userRating === $star) required>
                                            <span aria-hidden="true" class="flex min-h-10 min-w-10 items-center justify-center gap-0.5 rounded-lg border border-[#dce8e1] px-1.5 text-sm font-bold text-[#52706d] hover:bg-amber-50 peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:text-amber-900 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-[#176d59]">
                                                {{ $star }} <span class="text-amber-600">★</span>
                                            </span>
                                            <span class="sr-only">{{ $star }} bintang</span>
                                        </label>
                                    @endfor
                                </div>
                            </fieldset>
                            <div class="mt-3 flex flex-wrap items-center gap-3">
                                <button type="submit" class="rounded-lg bg-[#155f56] px-3 py-2 text-xs font-bold text-white hover:bg-[#104d46]">{{ $userRating ? 'Perbarui rating' : 'Simpan rating' }}</button>
                                @if (session('rated_exercise') === $code)
                                    <p role="status" class="text-xs font-semibold text-[#176d59]">Rating tersimpan.</p>
                                @endif
                                @error('rating', $code)
                                    <p role="alert" class="field-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </form>
                    </div>
                @endcan
            </article>
        @empty
            <div class="col-span-full rounded-2xl bg-white p-10 text-center text-sm text-[#758b80]">
                Tidak ada latihan untuk filter ini. <a class="font-bold text-[#176d59]" href="{{ route('catalog') }}">Lihat semua latihan.</a>
            </div>
        @endforelse
        @if ($staticPreview ?? false)
            <p data-catalog-empty class="col-span-full rounded-xl bg-white p-6 text-sm text-[#52706d]" hidden>Tidak ada latihan untuk filter ini.</p>
        @endif
    </div>

    <div class="mt-10 rounded-2xl border border-[#eddfb7] bg-[#fff8e8] p-5 text-sm leading-7 text-[#846b3d]">Katalog ini adalah bahan edukasi. Rekomendasi personal memerlukan aturan dan materi latihan yang telah ditinjau pakar.</div>
</div>
@endsection
