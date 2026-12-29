@extends('layouts.app')

@section('title', 'Basis pengetahuan')

@section('content')
<div class="mx-auto max-w-5xl px-5 pt-12 lg:px-8">
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-[#176d59] hover:underline">← Panel admin</a>
    <h1 class="mt-4 text-3xl font-black tracking-tight">Basis pengetahuan</h1>

    <section class="form-panel mt-6">
        <h2 class="text-xl font-bold">Tinjauan pakar</h2>
        @if ($review)
            <p class="mt-3 text-sm text-[#31594f]">{{ $review->reviewer }} · {{ $review->reviewed_on }}</p>
            <p class="mt-2 break-words text-sm text-[#52706d]">{{ $review->reference }}</p>
        @else
            <p class="mt-3 rounded-xl bg-[#fff8e8] p-4 text-sm text-[#785b2e]">Menunggu validasi pakar. Rekomendasi personal tersedia setelah aturan dan materi versi ini ditinjau dan catatannya tersedia.</p>
        @endif
        <p class="mt-4 text-sm text-[#52706d]">{{ count($rules) }} aturan di database</p>
        <p class="mt-2 break-all text-xs text-[#52706d]">Sidik versi · {{ $signature }}</p>

        @if ($rules !== [])
            <dl class="mt-5 divide-y divide-[#e6ece7]">
                @foreach ($rules as $rule)
                    <div class="py-3">
                        <dt class="text-sm font-bold">{{ $rule['code'] }} · {{ $rule['stage'] }} · Prioritas {{ $rule['priority'] }}</dt>
                        <dd class="mt-1 break-words text-xs text-[#52706d]">Kondisi · {{ json_encode($rule['conditions'], JSON_UNESCAPED_UNICODE) }}</dd>
                        <dd class="mt-1 break-words text-xs text-[#52706d]">Kesimpulan · {{ json_encode($rule['conclusions'], JSON_UNESCAPED_UNICODE) }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif
    </section>

    <section class="form-panel mt-6">
        <h2 class="text-xl font-bold">Referensi klinis untuk peninjauan</h2>
        <ul class="mt-4 space-y-3 text-sm">
            @foreach ($references as $label => $url)
                <li><a class="font-semibold text-[#176d59] underline" href="{{ $url }}" rel="noreferrer">{{ $label }} ↗</a></li>
            @endforeach
        </ul>
    </section>
</div>
@endsection
