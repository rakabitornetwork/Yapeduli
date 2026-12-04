<section id="dampak" class="scroll-mt-16 bg-forest-900 py-16 text-white sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-center text-sm font-bold tracking-[0.2em] text-sun-300 uppercase">Dampak Kami</p>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-{{ min(max($statistics->count(), 2), 4) }}">
            @foreach ($statistics as $statistic)
                @php $numeric = (int) preg_replace('/\D/', '', $statistic->value); @endphp
                <div class="rounded-3xl border border-white/10 bg-white/5 p-8 text-center backdrop-blur"
                     x-data="{ shown: @js($statistic->value), target: {{ $numeric }}, isNumeric: @js(preg_match('/^[\d.,\s]+$/', $statistic->value) === 1) }"
                     x-intersect.once="if (isNumeric && target > 0) { const start = performance.now(); const tick = (now) => { const p = Math.min((now - start) / 1600, 1); shown = Math.round(target * (1 - Math.pow(1 - p, 3))).toLocaleString('id-ID'); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); }">
                    <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-sun-400/15 text-sun-300"><x-icon :name="$statistic->icon ?: 'leaf'" class="size-6" /></span>
                    <p class="mt-5 font-display text-4xl font-semibold sm:text-5xl"><span x-text="shown">{{ $statistic->value }}</span>{{ $statistic->suffix }}</p>
                    <p class="mt-2 text-forest-200">{{ $statistic->label }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
