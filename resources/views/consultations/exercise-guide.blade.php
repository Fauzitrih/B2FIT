@if (($showInstructions ?? false) && ! empty($exercise['instructions']))
    <div class="mt-4">
        <p class="text-xs font-bold text-[#31594f]">Cara melakukan</p>
        <p class="mt-1 text-sm leading-6 text-[#52706d]">{{ $exercise['instructions'] }}</p>
    </div>
@endif

@if (! empty($exercise['image_url']))
    <figure class="mt-4 rounded-xl border border-[#e6ece7] bg-white p-3">
        <img class="mx-auto max-h-44 rounded-lg object-contain" src="{{ str_starts_with($exercise['image_url'], '/') ? asset(ltrim($exercise['image_url'], '/')) : $exercise['image_url'] }}" alt="Ilustrasi gerakan {{ $exercise['name'] }}" loading="lazy" referrerpolicy="no-referrer">
        @if ($exercise['image_url'] === '/ankle-motion-openstax.png')
            <figcaption class="mt-2 text-xs text-[#52706d]">
                Gerak pergelangan kaki. <a class="underline" href="https://commons.wikimedia.org/wiki/File:Dorsalextension_und_Plantarflexion.PNG" rel="noreferrer">OpenStax College / Connexions, adaptasi Dr-Victor-von-Doom</a> · <a class="underline" href="https://creativecommons.org/licenses/by/3.0/" rel="noreferrer">CC BY 3.0</a>.
            </figcaption>
        @endif
    </figure>
@endif

@if ((($showVideo ?? true) && ! empty($exercise['video_url'])) || ! empty($exercise['guide_url']))
    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2">
        @if (($showVideo ?? true) && ! empty($exercise['video_url']))
            <a href="{{ $exercise['video_url'] }}" class="inline-flex rounded-lg bg-[#155f56] px-3 py-2 text-sm font-bold text-white hover:bg-[#104d46]" target="_blank" rel="noopener noreferrer">
                Tonton video<span class="sr-only"> {{ $exercise['name'] }} (tab baru)</span>
            </a>
        @endif
        @if (! empty($exercise['guide_url']))
            <a href="{{ $exercise['guide_url'] }}" class="text-sm font-bold text-[#176d59] underline underline-offset-4" rel="noreferrer">Buka referensi panduan gerakan ↗</a>
        @endif
    </div>
@endif
