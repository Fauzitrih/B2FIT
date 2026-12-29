@extends('layouts.app')

@section('title', 'Screening cedera')

@section('content')
<div class="mx-auto max-w-5xl px-5 pt-12 lg:px-8">
    <h1 class="text-4xl font-black tracking-tight">Screening cedera</h1>
    <p class="mt-3 max-w-3xl text-sm leading-7 text-[#52706d]">Back To Fit mencakup orang dewasa dengan keseleo ringan pada pergelangan kaki, keluhan punggung bawah nonspesifik, atau cedera ringan hamstring. Jika jenis keluhan belum diketahui, pilih “Di luar cakupan atau belum tahu”.</p>
    <p class="mt-4 rounded-xl border border-[#eddfb7] bg-[#fff8e8] p-4 text-sm leading-6 text-[#785b2e]">Jika Anda mengalami nyeri punggung disertai perubahan kontrol BAK/BAB, mati rasa di sekitar selangkangan, atau kelemahan pada kedua kaki, segera ke IGD. <a class="font-semibold underline" href="https://www.nhs.uk/conditions/back-pain/" rel="noreferrer">Rujukan NHS</a></p>

    @if ($errors->any())
        <div role="alert" class="mt-6 rounded-xl border border-[#efc7bd] bg-[#fff1eb] p-4 text-sm text-[#9b493d]">Periksa kolom yang ditandai dan lengkapi semua jawaban screening.</div>
    @endif

    <form method="POST" action="{{ route('consultations.store') }}" class="mt-7 grid gap-6" novalidate>
        @csrf
        <section class="form-panel">
            <h2 class="text-xl font-bold">Keluhan saat ini</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="field-label" for="area">Area keluhan</label>
                    <select class="field-input" name="area" id="area" required>
                        <option value="">Pilih area</option>
                        @foreach (config('backtofit.areas') as $key => $area)
                            <option value="{{ $key }}" @selected(old('area') === $key)>{{ $area['name'] }} · {{ $area['detail'] }}</option>
                        @endforeach
                        <option value="other" @selected(old('area') === 'other')>Di luar cakupan atau belum tahu</option>
                    </select>
                    @error('area')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="field-label" for="days">Jumlah hari sejak keluhan mulai</label>
                    <input class="field-input" type="number" id="days" name="days" min="0" max="3650" value="{{ old('days') }}" required>
                    @error('days')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="field-label" for="pain">Tingkat nyeri saat ini</label>
                    <select class="field-input" name="pain" id="pain" required>
                        <option value="">Pilih skala 1–10</option>
                        @for ($level = 1; $level <= 10; $level++)
                            <option value="{{ $level }}" @selected(old('pain') == $level)>{{ $level }} / 10</option>
                        @endfor
                    </select>
                    @error('pain')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>
        <section class="form-panel">
            <h2 class="text-xl font-bold">Cek tanda bahaya dan batas cakupan</h2>
            <p class="mt-2 text-sm text-[#52706d]">Jawab “Ya” jika salah satu kondisi pada pertanyaan berlaku.</p>
            <div class="mt-4 divide-y divide-[#e7ede8]">
                @foreach ($questions as $code => $question)
                    <fieldset class="grid gap-3 py-4">
                        <legend class="sr-only">{{ $question }}</legend>
                        <p class="text-sm font-medium leading-6">{{ $question }}</p>
                        <div class="flex gap-2">
                            <label class="choice-pill"><input type="radio" name="red_flags[{{ $code }}]" value="no" @checked(old('red_flags.'.$code) === 'no') required><span>Tidak</span></label>
                            <label class="choice-pill"><input type="radio" name="red_flags[{{ $code }}]" value="yes" @checked(old('red_flags.'.$code) === 'yes') required><span>Ya</span></label>
                        </div>
                        @error('red_flags.'.$code)<p class="field-error">{{ $message }}</p>@enderror
                    </fieldset>
                @endforeach
            </div>
        </section>
        <section class="form-panel">
            <h2 class="text-xl font-bold">Kondisi pengguna</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-3">
                <div>
                    <label class="field-label" for="age">Usia (tahun)</label>
                    <input class="field-input" type="number" id="age" name="age" min="18" max="100" value="{{ old('age') }}" required>
                    @error('age')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="field-label" for="fitness">Kebugaran</label>
                    <select class="field-input" id="fitness" name="fitness" required>
                        <option value="">Pilih tingkat</option>
                        <option value="beginner" @selected(old('fitness') === 'beginner')>Pemula</option>
                        <option value="active" @selected(old('fitness') === 'active')>Aktif</option>
                    </select>
                    @error('fitness')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="field-label" for="equipment">Alat yang tersedia</label>
                    <select class="field-input" id="equipment" name="equipment" required>
                        <option value="">Pilih alat</option>
                        <option value="home" @selected(old('equipment') === 'home')>Alat rumah tangga</option>
                        <option value="simple" @selected(old('equipment') === 'simple')>Matras atau pita elastis</option>
                    </select>
                    @error('equipment')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>
        <div class="grid gap-4 rounded-2xl bg-[#eaf3e9] p-5">
            <label class="flex items-start gap-3 text-sm leading-6">
                <input type="checkbox" name="acknowledged" value="1" class="mt-1.5 accent-[#1d7e66]" @checked(old('acknowledged')) required>
                <span>Saya memahami bahwa screening ini bersifat edukatif. Keputusan perawatan memerlukan penilaian tenaga kesehatan.</span>
            </label>
            @error('acknowledged')<p class="field-error">{{ $message }}</p>@enderror
            @auth
                <label class="flex items-start gap-3 text-sm leading-6">
                    <input type="checkbox" name="save_summary" value="1" class="mt-1.5 accent-[#1d7e66]" @checked(old('save_summary'))>
                    <span>Simpan ringkasan terenkripsi ke riwayat akun saya. Yang disimpan hanya status, tanggal, dan kode paket jika tersedia.</span>
                </label>
                @error('save_summary')<p class="field-error">{{ $message }}</p>@enderror
            @endauth
            <button type="submit" class="justify-self-start rounded-full bg-[#155f56] px-6 py-3 text-sm font-bold text-white">Lihat hasil screening</button>
        </div>
    </form>
</div>
@endsection
