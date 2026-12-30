@extends('layouts.app')

@section('title', 'Katalog latihan')

@section('content')
<div class="catalog-page mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
    <nav aria-label="Breadcrumb" class="mb-5 flex items-center gap-2 text-sm text-[#526c62]">
        <a class="underline-offset-4 hover:underline" href="{{ route('home') }}">Beranda</a>
        <span aria-hidden="true">/</span><span aria-current="page">Katalog latihan</span>
    </nav>

    <header class="catalog-heading flex flex-wrap items-end justify-between gap-6 rounded-2xl bg-[#17483f] px-6 py-8 text-white sm:px-9 sm:py-10">
        <div>
            <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">Katalog latihan</h1>
            <p class="mt-3 max-w-xl leading-7 text-[#dbebe2]">Pilih area cedera dan fase pemulihan untuk melihat gerakan, dosis dasar, dan video latihan.</p>
        </div>
        <a href="{{ route('consultations.create') }}" class="inline-flex min-h-11 items-center rounded-lg border border-[#91b5a5] px-4 font-semibold hover:bg-[#24594f]">Mulai screening</a>
    </header>

    <form method="GET" action="{{ route('catalog') }}" class="mt-5 grid items-end gap-4 rounded-xl border border-[#d9e5dc] bg-white p-5 sm:grid-cols-2 lg:flex">
        <div class="min-w-0 flex-1">
            <label class="field-label" for="area">Area cedera</label>
            <select name="area" id="area" class="field-input">
                <option value="">Semua area</option>
                @foreach (config('backtofit.areas') as $key => $item)
                    <option value="{{ $key }}" @selected(($filters['area'] ?? null) === $key)>{{ $item['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="min-w-0 flex-1">
            <label class="field-label" for="phase">Fase pemulihan</label>
            <select name="phase" id="phase" class="field-input">
                <option value="">Semua fase</option>
                @foreach (config('backtofit.phases') as $key => $item)
                    <option value="{{ $key }}" @selected(($filters['phase'] ?? null) === $key)>{{ $item['name'] }}</option>
                @endforeach
            </select>
        </div>
        @unless ($staticPreview ?? false)
            <div class="min-w-0 flex-1">
                <label class="field-label" for="sort">Urutkan</label>
                <select name="sort" id="sort" class="field-input">
                    <option value="">Kode latihan</option>
                    <option value="top" @selected(($filters['sort'] ?? null) === 'top')>Rating tertinggi</option>
                </select>
            </div>
        @endunless
        <button type="submit" class="min-h-12 rounded-lg bg-[#155f56] px-5 py-3 text-sm font-bold text-white hover:bg-[#104d46]">Terapkan filter</button>
        <a href="{{ route('catalog') }}" class="min-h-11 px-2 py-3 text-center text-sm font-semibold text-[#31594f] underline underline-offset-4">Atur ulang</a>
    </form>

    @if (! ($staticPreview ?? false) && auth()->guest())
        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#dce8e1] bg-[#edf5ec] px-5 py-4 text-sm text-[#31594f]">
            <p>Masuk untuk memberi rating pada latihan.</p>
            <a href="{{ route('login', ['next' => 'catalog']) }}" class="rounded-lg bg-white px-4 py-2 font-bold text-[#176d59] hover:underline">Masuk</a>
        </div>
    @endif

    <div class="mt-7 flex flex-wrap items-center justify-between gap-2">
        <p class="text-lg font-bold text-[#214c40]"><strong data-catalog-count class="text-[#1f6353]">{{ $exercises->count() }}</strong> latihan</p>
        <p class="text-sm text-[#526c62]">Dosis dasar · dapat disesuaikan setelah konsultasi</p>
    </div>

    <div class="mt-4 grid items-start gap-5 md:grid-cols-2">
        @forelse ($exercises as $code => $exercise)
            @php
                $summary = $ratingSummaries->get($code);
                $userRating = $userRatings->get($code);
                $videoUrl = $exercise['video_url'] ?? '';
                $thumbnail = $exercise['image_url'] ?? null;
                if ($videoUrl && $videoUrl === config("backtofit.exercises.$code.video_url")) {
                    $thumbnail = asset("exercise-thumbnails/$code.webp");
                } elseif (preg_match('~^https://(?:www\.)?(?:youtu\.be/|youtube\.com/(?:watch\?v=|shorts/|embed/))([A-Za-z0-9_-]{11})(?:[?&#/]|$)~', $videoUrl, $matches)) {
                    $thumbnail = "https://i.ytimg.com/vi/{$matches[1]}/hqdefault.jpg";
                }
            @endphp
            <article id="latihan-{{ $code }}" data-exercise-area="{{ $exercise['area'] }}" data-exercise-phase="{{ $exercise['phase'] }}" class="min-w-0 scroll-mt-28 rounded-xl border border-[#d4e0d7] bg-white p-5 sm:p-6">
                @if ($videoUrl && $thumbnail)
                    <a href="{{ $videoUrl }}" target="_blank" rel="noopener noreferrer" class="group relative -mx-5 -mt-5 mb-5 block aspect-video overflow-hidden rounded-t-xl bg-[#edf5ec] sm:-mx-6 sm:-mt-6">
                        <img src="{{ $thumbnail }}" alt="" width="640" height="360" loading="{{ $loop->first ? 'eager' : 'lazy' }}" class="size-full object-cover motion-safe:transition-transform motion-safe:group-hover:scale-[1.02]">
                        <span class="absolute bottom-3 left-3 inline-flex items-center gap-2 rounded-full bg-black/80 px-3 py-2 text-sm font-semibold text-white"><span aria-hidden="true">&#9654;</span> Tonton video<span class="sr-only"> {{ $exercise['name'] }} (tab baru)</span></span>
                    </a>
                @endif
                <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1 text-sm text-[#44665b]">
                    <p>{{ config('backtofit.areas.'.$exercise['area'].'.name') }} <span aria-hidden="true">·</span> {{ config('backtofit.phases.'.$exercise['phase'].'.name') }}</p>
                    <span class="font-mono text-xs">{{ $code }}</span>
                </div>
                <h2 class="mt-3 text-2xl font-bold leading-tight tracking-tight text-[#183e35]">{{ $exercise['name'] }}</h2>
                @unless ($staticPreview ?? false)
                    <div class="mt-3 flex flex-wrap items-center gap-2 text-sm text-[#52706d]">
                        @if ($summary)
                            <strong class="text-[#22584c]">{{ number_format($summary->average_rating, 1, ',', '.') }} / 5</strong>
                            <span aria-hidden="true" class="relative inline-block whitespace-nowrap text-lg leading-none text-stone-300">
                                &#9733;&#9733;&#9733;&#9733;&#9733;<span class="absolute inset-y-0 left-0 overflow-hidden text-amber-500" style="width: {{ $summary->average_rating * 20 }}%">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                            </span>
                            <span>({{ $summary->rating_count }} penilaian)</span>
                        @else
                            <span aria-hidden="true" class="text-lg leading-none text-stone-300">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                            <span>Belum ada rating</span>
                        @endif
                    </div>
                @endunless
                <p class="mt-3 text-base leading-6 text-[#466259]">{{ $exercise['goal'] }}</p>
                <dl class="mt-4 border-y border-[#e0e9e2] py-3">
                    <dt class="text-sm font-semibold text-[#4a685b]">Dosis dasar</dt>
                    <dd class="mt-1 font-semibold text-[#214c40]">{{ $exercise['dose'] }}</dd>
                </dl>
                <p class="mt-4 border-l-2 border-[#cba75f] pl-3 text-sm leading-6 text-[#455b50]"><strong>Perhatikan</strong> · {{ $exercise['safety'] }}</p>
                <div class="mt-4">
                    @if ($videoUrl && ! $thumbnail)
                        <a href="{{ $exercise['video_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center gap-2 rounded-lg bg-[#155f56] px-4 text-sm font-bold text-white hover:bg-[#104d46]">
                            <span aria-hidden="true">▷</span> Tonton video<span class="sr-only"> {{ $exercise['name'] }} (tab baru)</span>
                        </a>
                    @endif
                    <details class="mt-2">
                        <summary class="w-fit cursor-pointer py-3 text-sm font-semibold text-[#176d59]">Rincian latihan<span class="sr-only"> {{ $exercise['name'] }}</span></summary>
                        <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 text-sm leading-6">
                            <dt class="font-semibold">Alat</dt><dd>{{ $exercise['equipment'] }}</dd>
                            <dt class="font-semibold">Target</dt><dd>{{ $exercise['target'] }}</dd>
                        </dl>
                        @include('consultations.exercise-guide', ['exercise' => $exercise, 'showInstructions' => true, 'showVideo' => false])
                    </details>
                </div>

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
                                            <span aria-hidden="true" class="flex min-h-11 min-w-11 items-center justify-center gap-0.5 rounded-lg border border-[#dce8e1] px-1.5 text-sm font-bold text-[#52706d] hover:bg-amber-50 peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:text-amber-900 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-[#176d59]">
                                                {{ $star }} <span class="text-amber-600">★</span>
                                            </span>
                                            <span class="sr-only">{{ $star }} bintang</span>
                                        </label>
                                    @endfor
                                </div>
                            </fieldset>
                            <div class="mt-3 flex flex-wrap items-center gap-3">
                                <button type="submit" class="rounded-lg min-h-11 bg-[#155f56] px-4 py-2 text-sm font-bold text-white hover:bg-[#104d46]">{{ $userRating ? 'Perbarui rating' : 'Simpan rating' }}</button>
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
