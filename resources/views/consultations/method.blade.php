@extends('layouts.app')

@section('title', 'Forward Chaining')

@section('content')
<div class="mx-auto max-w-4xl px-5 pt-12 lg:px-8">
    <h1 class="text-4xl font-black tracking-tight">Forward Chaining</h1>
    <p class="mt-4 max-w-3xl text-sm leading-7 text-[#52706d]">Sistem berbasis aturan menyimpan pengetahuan sebagai kondisi dan kesimpulan. Forward Chaining mulai dari fakta yang tersedia. Saat suatu kondisi cocok, sistem menambahkan kesimpulannya sebagai fakta baru yang dapat memicu aturan lain.</p>

    <section class="form-panel mt-7">
        <h2 class="text-xl font-bold">Contoh pencocokan aturan</h2>
        <p class="mt-2 text-sm text-[#52706d]">Dalam contoh nonklinis ini, bahan tersedia dan petunjuk sudah dibaca.</p>
        <ol class="mt-5 grid gap-4">
            @foreach ($example['steps'] as $step)
                <li class="rounded-xl bg-[#edf5ec] p-4 text-sm">
                    <strong>{{ $step['code'] }}</strong>
                    <p class="mt-2">Cocok dengan @foreach ($step['matched'] as $match){{ $match['fact'] }} = {{ $match['value'] }}{{ $loop->last ? '.' : ', ' }}@endforeach</p>
                    <p class="mt-1">Fakta baru @foreach ($step['added'] as $fact => $value){{ $fact }} = {{ $value }}{{ $loop->last ? '.' : ', ' }}@endforeach</p>
                </li>
            @endforeach
        </ol>
        <p class="mt-5 text-sm font-bold">Kesimpulan contoh · {{ $example['conclusion'] }}</p>
    </section>

    <section class="form-panel mt-6">
        <h2 class="text-xl font-bold">Penerapan di Back To Fit</h2>
        <ol class="mt-4 list-decimal space-y-2 pl-5 text-sm leading-6 text-[#52706d]">
            <li>Jawaban pengguna menjadi fakta awal, seperti area keluhan, jumlah hari, usia, dan jawaban screening.</li>
            <li>Sistem memprioritaskan arahan medis jika pengguna melaporkan tanda bahaya atau keluhan berada di luar cakupan.</li>
            <li>Untuk basis pengetahuan yang telah ditinjau, sistem membaca aturan dan kondisi dari database. Kondisi yang cocok menambahkan fakta baru hingga tidak ada aturan yang dapat diterapkan.</li>
            <li>Hasil menampilkan fakta, aturan yang cocok, dan kesimpulan. Paket latihan memerlukan tinjauan pakar yang tercatat untuk versi basis pengetahuan tersebut.</li>
        </ol>
    </section>
</div>
@endsection
