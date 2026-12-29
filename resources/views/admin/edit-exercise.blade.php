@extends('layouts.app')

@php($title = $exercise === null ? 'Tambah latihan' : 'Edit latihan')

@section('title', $title)

@section('content')
<div class="mx-auto max-w-3xl px-5 pt-12 lg:px-8">
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-[#176d59] hover:underline">← Panel admin</a>
    <h1 class="mt-4 text-3xl font-black tracking-tight">{{ $title }}</h1>
    @if ($exercise !== null)
        <p class="mt-2 text-sm text-[#52706d]">
            {{ $exercise['code'] }} · {{ config('backtofit.areas.'.$exercise['area'].'.name') }} · {{ config('backtofit.phases.'.$exercise['phase'].'.name') }}
        </p>
    @endif

    <form method="POST" action="{{ $exercise === null ? route('admin.exercises.store') : route('admin.exercises.update', $exercise['code']) }}" class="form-panel mt-6 grid gap-5">
        @csrf
        @if ($exercise !== null)
            @method('PUT')
        @endif

        @if (session('status'))
            <p role="status" class="rounded-xl bg-[#edf5ec] px-4 py-3 text-sm font-semibold text-[#176d59]">{{ session('status') }}</p>
        @endif

        @if ($canEditClassification)
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach (['area' => ['Area latihan', 'areas'], 'phase' => ['Fase latihan', 'phases']] as $field => [$label, $options])
                    <div>
                        <label class="field-label" for="{{ $field }}">{{ $label }}</label>
                        <select class="field-input" id="{{ $field }}" name="{{ $field }}" required>
                            <option value="">Pilih {{ strtolower($label) }}</option>
                            @foreach (config('backtofit.'.$options) as $value => $option)
                                <option value="{{ $value }}" @selected(old($field, $exercise[$field] ?? null) === $value)>{{ $option['name'] }}</option>
                            @endforeach
                        </select>
                        @error($field)
                            <p class="field-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
        @endif

        @foreach ([
            'name' => ['Nama latihan', 160],
            'goal' => ['Tujuan latihan', 1000],
            'dose' => ['Dosis dasar', 255],
            'equipment' => ['Alat', 255],
            'target' => ['Target pengguna', 255],
            'safety' => ['Petunjuk keselamatan', 1000],
            'instructions' => ['Cara melakukan latihan', 1500],
        ] as $field => [$label, $length])
            <div>
                <label class="field-label" for="{{ $field }}">{{ $label }}</label>
                @if (in_array($field, ['goal', 'safety', 'instructions'], true))
                    <textarea class="field-input" id="{{ $field }}" name="{{ $field }}" rows="3" maxlength="{{ $length }}" @required($field !== 'instructions')>{{ old($field, $exercise[$field] ?? '') }}</textarea>
                @else
                    <input class="field-input" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $exercise[$field] ?? '') }}" maxlength="{{ $length }}" required>
                @endif
                @error($field)
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        @foreach (['video_url' => 'Tautan video latihan', 'guide_url' => 'Tautan referensi panduan', 'image_url' => 'Tautan gambar berizin'] as $field => $label)
            <div>
                <label class="field-label" for="{{ $field }}">{{ $label }}</label>
                <input type="url" class="field-input" id="{{ $field }}" name="{{ $field }}" maxlength="500" placeholder="https://" value="{{ old($field, str_starts_with($exercise[$field] ?? '', 'https://') ? $exercise[$field] : '') }}" @required($field === 'video_url')>
                @error($field)
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <div class="flex flex-wrap items-center gap-4">
            <button type="submit" class="rounded-xl bg-[#155f56] px-5 py-3 text-sm font-bold text-white hover:bg-[#104d46]">Simpan latihan</button>
            @if ($exercise !== null)
                <a href="{{ route('catalog') }}#latihan-{{ $exercise['code'] }}" class="text-sm font-bold text-[#176d59] hover:underline">Lihat di katalog</a>
            @endif
        </div>
    </form>
</div>
@endsection
