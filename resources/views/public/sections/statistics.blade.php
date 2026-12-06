<section id="dampak" class="relative isolate scroll-mt-16 overflow-hidden bg-gradient-to-br from-forest-900 via-forest-950 to-forest-950 py-20 text-white sm:py-28">
    <div class="pointer-events-none absolute -top-32 left-1/4 -z-10 size-96 rounded-full bg-forest-500/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 -bottom-32 -z-10 size-96 rounded-full bg-sun-400/10 blur-3xl"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-public.section-heading eyebrow="Dampak Kami" title="Angka yang Berbicara" dark />
        <div data-reveal-group class="mt-10 grid grid-cols-2 gap-3 sm:mt-16 sm:gap-6 lg:grid-cols-{{ min(max($statistics->count(), 2), 4) }}">
            @foreach ($statistics as $statistic)
                @php $numeric = (int) preg_replace('/\D/', '', $statistic->value); @endphp
                <div class="group relative overflow-hidden rounded-2xl bg-white/[0.04] px-3 py-6 text-center ring-1 ring-sun-400/20 backdrop-blur transition duration-300 hover:bg-white/[0.07] hover:ring-sun-400/50 max-sm:last:odd:col-span-2 sm:rounded-3xl sm:p-10"
                     x-data="{ shown: @js($statistic->value), target: {{ $numeric }}, isNumeric: @js(preg_match('/^[\d.,\s]+$/', $statistic->value) === 1) }"
                     x-intersect.once="if (isNumeric && target > 0) { const start = performance.now(); const tick = (now) => { const p = Math.min((now - start) / 1600, 1); shown = Math.round(target * (1 - Math.pow(1 - p, 3))).toLocaleString('id-ID'); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); }">
                    <div class="absolute inset-x-6 top-0 h-px bg-gradient-to-r from-transparent via-sun-400/70 to-transparent"></div>
                    <span class="mx-auto grid size-11 place-items-center rounded-xl bg-gradient-to-br from-sun-300 to-sun-500 text-forest-950 shadow-lg shadow-sun-500/20 sm:size-14 sm:rounded-2xl"><x-icon :name="$statistic->icon ?: 'leaf'" class="size-5 sm:size-7" /></span>
                    <p class="mt-4 bg-gradient-to-b from-white to-sun-300 bg-clip-text font-display text-[2rem] leading-tight font-semibold text-transparent sm:mt-6 sm:text-6xl"><span x-text="shown">{{ $statistic->value }}</span>{{ $statistic->suffix }}</p>
                    <p class="mt-2 text-[11px] leading-snug font-semibold tracking-wide text-forest-200 uppercase sm:mt-3 sm:text-sm">{{ $statistic->label }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
