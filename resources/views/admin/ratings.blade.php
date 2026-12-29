@extends('layouts.app')

@section('title', 'Kelola rating')

@section('content')
<div class="mx-auto max-w-4xl px-5 pt-12 lg:px-8">
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-[#176d59] hover:underline">← Panel admin</a>
    <h1 class="mt-4 text-3xl font-black tracking-tight">Rating {{ $exercise['name'] }}</h1>
    <p class="mt-2 text-sm text-[#52706d]">{{ $exercise['code'] }} · {{ $ratings->total() }} penilaian</p>

    <section class="form-panel mt-6" aria-label="Daftar rating pengguna">
        @if (session('status'))
            <p role="status" class="mb-4 rounded-xl bg-[#edf5ec] px-4 py-3 text-sm font-semibold text-[#176d59]">{{ session('status') }}</p>
        @endif

        @forelse ($ratings as $entry)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e6ece7] py-4 last:border-b-0">
                <div class="min-w-0">
                    <p class="font-semibold text-[#22584c]">{{ $entry->name }}</p>
                    <p class="break-all text-sm text-[#52706d]">{{ $entry->email }}</p>
                </div>
                <form method="POST" action="{{ route('admin.ratings.update', ['exercise' => $exercise['code'], 'rating' => $entry->id]) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="page" value="{{ $ratings->currentPage() }}">
                    <div class="flex items-center gap-3">
                        <label for="rating-{{ $entry->id }}" class="sr-only">Rating {{ $entry->name }}</label>
                        <select class="field-input" id="rating-{{ $entry->id }}" name="rating" required>
                            @for ($star = 1; $star <= 5; $star++)
                                <option value="{{ $star }}" @selected((int) $entry->rating === $star)>{{ $star }} bintang</option>
                            @endfor
                        </select>
                        <button type="submit" class="rounded-xl bg-[#155f56] px-4 py-3 text-sm font-bold text-white hover:bg-[#104d46]">Simpan</button>
                    </div>
                    @error('rating', 'rating_'.$entry->id)
                        <p class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </form>
            </div>
        @empty
            <p class="text-sm text-[#52706d]">Belum ada rating untuk latihan ini.</p>
        @endforelse

        @if ($ratings->hasPages())
            <div class="mt-5">{{ $ratings->links() }}</div>
        @endif
    </section>
</div>
@endsection
