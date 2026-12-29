@extends('layouts.app')

@section('title', 'Hasil screening')

@section('content')
@php
    $summaryOnly = $summaryOnly ?? false;
    $status = $result['status'] === 'recommended' && ! $summaryOnly && empty($result['review']) ? 'pending_review' : $result['status'];
    $titles = [
        'referral' => 'Sebaiknya periksa ke tenaga kesehatan.',
        'pending_review' => 'Rekomendasi menunggu validasi pakar.',
        'no_match' => 'Belum ada paket yang sesuai.',
        'recommended' => 'Rekomendasi latihan',
    ];
@endphp
<div class="mx-auto max-w-6xl px-5 pt-12 lg:px-8">
    <h1 class="text-4xl font-black tracking-tight">{{ $titles[$status] }}</h1>

    @if ($summaryOnly)
        <section class="form-panel mt-6">
            <h2 class="text-xl font-bold">Ringkasan tersimpan</h2>
            <p class="mt-3 text-sm text-[#52706d]">{{ \Illuminate\Support\Carbon::parse($result['created_at'])->locale('id')->translatedFormat('d F Y, H:i') }}</p>
            @if ($status === 'recommended' && ! empty($result['package_code']))
                <p class="mt-2 text-sm font-bold">Paket {{ $result['package_code'] }}</p>
            @endif
            @if ($status === 'referral')
                <p class="mt-2 text-sm leading-6">Hubungi tenaga kesehatan untuk menilai keluhan Anda.</p>
            @endif
        </section>
    @else
        @if ($status === 'referral')
            <section class="mt-6 rounded-2xl border border-[#efc7bd] bg-[#fff1eb] p-6 text-[#613b36]">
                <h2 class="text-xl font-bold">Arahan screening</h2>
                <p class="mt-3 text-sm leading-7">Hubungi dokter atau tenaga kesehatan untuk menilai keluhan Anda. Jika nyeri punggung disertai perubahan kontrol BAK/BAB, mati rasa di sekitar selangkangan, atau kelemahan pada kedua kaki, segera ke IGD. <a class="font-semibold underline" href="https://www.nhs.uk/conditions/back-pain/" rel="noreferrer">Rujukan NHS</a></p>
                <ul class="mt-4 list-disc space-y-2 pl-5 text-sm">
                    @foreach ($result['flags'] as $flag)
                        <li>{{ $flag['message'] }}</li>
                    @endforeach
                </ul>
            </section>
        @elseif ($status === 'pending_review' || $status === 'no_match')
            <section class="mt-6 rounded-2xl border border-[#eddfb7] bg-[#fff8e8] p-6 text-sm leading-7 text-[#785b2e]">
                @if ($status === 'pending_review')
                    <p>Jawaban screening sudah diterima. Rekomendasi latihan personal tersedia setelah tinjauan pakar atas aturan dan materi latihan tercatat. Jika Anda memerlukan panduan sekarang, konsultasikan keluhan dengan tenaga kesehatan.</p>
                @else
                    <p>Jawaban Anda belum menghasilkan paket yang memenuhi aturan. Konsultasikan keluhan dengan tenaga kesehatan untuk panduan yang sesuai.</p>
                @endif
            </section>
        @else
            <div class="mt-5 flex flex-wrap gap-3 text-sm font-semibold text-[#22584c]">
                <span>{{ $result['area']['name'] }}</span>
                <span>· {{ $result['phase']['name'] }}</span>
                <span>· Paket {{ $result['package_code'] }}</span>
            </div>
            <p class="mt-3 text-sm text-[#52706d]">Tinjauan pakar {{ $result['review']['reviewed_on'] }} · {{ $result['review']['reference'] }}</p>

            <section class="mt-8" aria-label="Latihan yang direkomendasikan">
                <div class="grid gap-5 md:grid-cols-3">
                    @foreach ($result['exercises'] as $exercise)
                        <article class="exercise-card">
                            <p class="text-xs font-bold text-[#176d59]">{{ $exercise['code'] }}</p>
                            <h2 class="mt-2 text-xl font-bold">{{ $exercise['name'] }}</h2>
                            <p class="mt-2 text-sm leading-6 text-[#52706d]">{{ $exercise['goal'] }}</p>
                            @include('consultations.exercise-guide', ['exercise' => $exercise, 'showInstructions' => true])
                            <dl class="mt-4 grid gap-3 border-t border-[#e6ece7] pt-4 text-sm">
                                <div><dt class="font-bold">Dosis dasar</dt><dd>{{ $exercise['dose'] }}</dd></div>
                                <div><dt class="font-bold">Alat</dt><dd>{{ $exercise['equipment'] }}</dd></div>
                                <div><dt class="font-bold">Perhatian</dt><dd>{{ $exercise['safety'] }}</dd></div>
                            </dl>
                            <a href="{{ route('catalog') }}#latihan-{{ $exercise['code'] }}" class="mt-4 inline-flex text-sm font-bold text-[#176d59] underline underline-offset-4">Lihat rating latihan</a>
                        </article>
                    @endforeach
                </div>
            </section>

            @if ($result['modifiers'] !== [])
                <section class="form-panel mt-7">
                    <h2 class="text-xl font-bold">Penyesuaian latihan</h2>
                    <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                        @foreach ($result['modifiers'] as $modifier)
                            <div class="rounded-xl bg-[#edf5ec] p-4 text-sm">
                                <dt class="font-bold">{{ $modifier['title'] }}</dt>
                                <dd class="mt-2 leading-6 text-[#52706d]">{{ $modifier['detail'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endif
        @endif

        <section class="form-panel mt-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-bold">Mengapa hasil ini muncul?</h2>
                <a href="{{ route('consultations.method') }}" class="text-sm font-bold text-[#176d59] underline underline-offset-4">Lihat metode Forward Chaining</a>
            </div>
            <h3 class="mt-5 font-bold">Fakta awal dari jawaban Anda</h3>
            <ul class="mt-2 flex flex-wrap gap-2 text-sm text-[#31594f]">
                <li class="rounded-lg bg-[#edf5ec] px-3 py-2">{{ $result['area']['name'] }}</li>
                <li class="rounded-lg bg-[#edf5ec] px-3 py-2">{{ $result['input']['days'] }} hari</li>
                <li class="rounded-lg bg-[#edf5ec] px-3 py-2">Nyeri {{ $result['input']['pain'] }}/10</li>
                <li class="rounded-lg bg-[#edf5ec] px-3 py-2">{{ $result['input']['age'] }} tahun</li>
                <li class="rounded-lg bg-[#edf5ec] px-3 py-2">{{ $result['input']['fitness'] === 'active' ? 'Aktif' : 'Pemula' }}</li>
                <li class="rounded-lg bg-[#edf5ec] px-3 py-2">{{ $result['input']['equipment'] === 'home' ? 'Alat rumah tangga' : 'Matras atau pita elastis' }}</li>
            </ul>
            <details class="mt-4 text-sm">
                <summary class="cursor-pointer font-bold text-[#176d59]">Lihat jawaban screening</summary>
                <dl class="mt-2 grid gap-3">
                    @foreach (config('backtofit.screening_questions') as $code => $question)
                        <div><dt class="inline">{{ $question }}</dt> <dd class="inline font-semibold">{{ ($result['input']['red_flags'][$code] ?? null) === 'yes' ? 'Ya' : 'Tidak' }}</dd></div>
                    @endforeach
                </dl>
            </details>
            @if (! empty($result['steps']))
                <h3 class="mt-5 font-bold">Aturan yang cocok</h3>
                <ol class="mt-3 grid gap-3">
                    @foreach ($result['steps'] as $step)
                        <li class="rounded-xl bg-[#edf5ec] p-4 text-sm">
                            <strong>{{ $step['code'] }} · {{ $step['stage'] }}</strong>
                            <p class="mt-1">Kondisi cocok · @foreach ($step['matched'] as $match){{ $match['fact'] }} = {{ is_bool($match['value']) ? ($match['value'] ? 'Ya' : 'Tidak') : $match['value'] }}{{ $loop->last ? '' : ', ' }}@endforeach</p>
                            <p>Fakta baru · @foreach ($step['added'] as $fact => $value){{ $fact }} = {{ is_bool($value) ? ($value ? 'Ya' : 'Tidak') : $value }}{{ $loop->last ? '' : ', ' }}@endforeach</p>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
    @endif

    <div class="mt-7 flex flex-wrap items-center gap-4">
        <a class="rounded-full bg-[#155f56] px-5 py-3 text-sm font-bold text-white" href="{{ route('consultations.history') }}">Lihat riwayat</a>
        <a class="text-sm font-bold text-[#176d59] hover:underline" href="{{ route('consultations.create') }}">Screening baru</a>
        @isset($saved)
            <span class="text-sm text-[#52706d]">{{ $saved ? 'Ringkasan disimpan ke akun Anda.' : 'Hasil ini tersedia sementara dalam sesi Anda.' }}</span>
        @endisset
    </div>
</div>
@endsection
