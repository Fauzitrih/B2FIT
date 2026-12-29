@extends('layouts.app')

@section('title', 'Riwayat konsultasi')

@section('content')
@php
    $statuses = [
        'referral' => ['Perlu evaluasi medis', 'bg-[#fff1eb] text-[#9b493d]'],
        'pending_review' => ['Menunggu validasi', 'bg-[#fff8e8] text-[#785b2e]'],
        'no_match' => ['Belum ada paket yang sesuai', 'bg-[#fff8e8] text-[#785b2e]'],
        'recommended' => ['Rekomendasi tersedia', 'bg-[#e9f4eb] text-[#216c57]'],
    ];
@endphp
<div class="mx-auto max-w-5xl px-5 pt-12 lg:px-8">
    <div class="flex flex-wrap items-start justify-between gap-5">
        <div>
            <h1 class="text-4xl font-black tracking-tight">Riwayat konsultasi</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-[#52706d]">
                @if ($accountHistory)
                    Ringkasan yang Anda pilih untuk disimpan berisi tanggal, status, dan kode paket jika tersedia.
                @else
                    Hasil tamu tersedia sementara di browser ini. <a href="{{ route('login') }}" class="font-bold text-[#176d59] underline">Masuk</a> untuk menyimpan ringkasan konsultasi berikutnya ke akun.
                @endif
            </p>
        </div>
        <a href="{{ route('consultations.create') }}" class="rounded-full bg-[#155f56] px-5 py-3 text-sm font-bold text-white">Screening baru</a>
    </div>

    @if (session('status'))
        <p role="status" class="mt-6 rounded-xl bg-[#e5f3e8] p-4 text-sm font-semibold text-[#286e56]">{{ session('status') }}</p>
    @endif

    @if (count($history) === 0)
        <div class="form-panel mt-7">
            <h2 class="text-xl font-bold">Belum ada konsultasi tersimpan.</h2>
        </div>
    @else
        <ul class="mt-7 grid gap-3">
            @foreach ($history as $item)
                @php
                    $statusKey = ! $accountHistory && $item['status'] === 'recommended' && empty($item['review']) ? 'pending_review' : $item['status'];
                    [$label, $tone] = $statuses[$statusKey];
                @endphp
                <li>
                    <a href="{{ route('consultations.show', $item['id']) }}" class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#e0eae2] bg-white p-4 hover:border-[#a7d2b5]">
                        <span>
                            <strong class="block text-sm">{{ \Illuminate\Support\Carbon::parse($item['created_at'])->locale('id')->translatedFormat('d F Y, H:i') }}</strong>
                            @if (! $accountHistory && ! empty($item['area']['name']))
                                <span class="mt-1 block text-xs text-[#52706d]">{{ $item['area']['name'] }}</span>
                            @endif
                            @if ($statusKey === 'recommended' && ! empty($item['package_code']))
                                <span class="mt-1 block text-xs text-[#52706d]">Paket {{ $item['package_code'] }}</span>
                            @endif
                        </span>
                        <span class="{{ $tone }} rounded-full px-3 py-1 text-xs font-bold">{{ $label }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
        @if ($accountHistory && $history->hasPages())
            <div class="mt-5">{{ $history->links() }}</div>
        @endif
        <form method="POST" action="{{ route('consultations.clear-history') }}" class="mt-6 text-right">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm font-bold text-[#a45b4d] underline" onclick="return confirm('Hapus semua hasil dalam riwayat ini?')">Hapus riwayat</button>
        </form>
    @endif
</div>
@endsection
