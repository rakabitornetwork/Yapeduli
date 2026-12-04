<section id="tentang" class="scroll-mt-20 bg-earth-50 py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-bold tracking-[0.2em] text-forest-600 uppercase">Tentang Kami</p>
            <h2 class="mt-3 font-display text-3xl font-semibold text-forest-950 sm:text-4xl">{{ $site['name'] }}</h2>
            @if ($about['intro'])
                <p class="mt-5 text-lg leading-relaxed text-earth-800">{{ $about['intro'] }}</p>
            @endif
        </div>

        @if ($about['history'] || $about['vision'])
            <div class="mt-16 grid gap-8 lg:grid-cols-5">
                @if ($about['history'])
                    <div @class(['rounded-3xl bg-white p-8 shadow-sm ring-1 ring-earth-200/60 sm:p-10', 'lg:col-span-3' => $about['vision'], 'lg:col-span-5' => ! $about['vision']])>
                        <h3 class="flex items-center gap-3 text-xl font-bold text-forest-900">
                            <span class="grid size-10 place-items-center rounded-xl bg-earth-100 text-earth-700"><x-icon name="clock" /></span>
                            Sejarah Singkat
                        </h3>
                        <div class="mt-6 space-y-4 leading-relaxed text-earth-800">
                            @foreach (preg_split('/\R{2,}/', trim($about['history'])) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($about['vision'])
                    <div @class(['relative overflow-hidden rounded-3xl bg-forest-900 p-8 text-white shadow-lg sm:p-10', 'lg:col-span-2' => $about['history'], 'lg:col-span-5' => ! $about['history']])>
                        <div class="pointer-events-none absolute -right-16 -bottom-16 size-56 rounded-full bg-forest-600/40 blur-2xl"></div>
                        <h3 class="relative flex items-center gap-3 text-xl font-bold">
                            <span class="grid size-10 place-items-center rounded-xl bg-white/10 text-sun-300"><x-icon name="target" /></span>
                            Visi
                        </h3>
                        <p class="relative mt-6 font-display text-xl leading-relaxed text-forest-50 sm:text-2xl">“{{ $about['vision'] }}”</p>
                        @if ($about['motto'])
                            <p class="relative mt-8 border-t border-white/15 pt-6 text-sm font-bold tracking-wide text-sun-300 uppercase">{{ $about['motto'] }}</p>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        @if ($about['missions'])
            <div class="mt-16">
                <h3 class="flex items-center gap-3 text-xl font-bold text-forest-900">
                    <span class="grid size-10 place-items-center rounded-xl bg-forest-100 text-forest-700"><x-icon name="flag" /></span>
                    Misi
                </h3>
                <ol class="mt-6 grid gap-4 md:grid-cols-2">
                    @foreach ($about['missions'] as $mission)
                        <li class="flex gap-4 rounded-2xl bg-white p-5 shadow-xs ring-1 ring-earth-200/60">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-forest-600 text-sm font-bold text-white">{{ $loop->iteration }}</span>
                            <p class="leading-relaxed text-earth-800">{{ $mission }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

        @if ($about['values'])
            <div class="mt-16">
                <h3 class="flex items-center gap-3 text-xl font-bold text-forest-900">
                    <span class="grid size-10 place-items-center rounded-xl bg-sun-300/40 text-sun-600"><x-icon name="sparkles" /></span>
                    Nilai-Nilai Kami
                </h3>
                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($about['values'] as $value)
                        <div class="group rounded-2xl border border-earth-200/70 bg-gradient-to-br from-white to-earth-50 p-6 transition hover:-translate-y-0.5 hover:border-forest-300 hover:shadow-md">
                            <p class="text-lg font-bold text-forest-900">{{ $value['title'] ?? '' }}</p>
                            @if (! empty($value['description']))
                                <p class="mt-2 text-sm leading-relaxed text-earth-700">{{ $value['description'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($about['legal_items'] || $about['legal_summary'])
            <div class="mt-16 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-earth-200/60">
                <div class="grid lg:grid-cols-3">
                    <div class="bg-earth-100/70 p-8 sm:p-10">
                        <span class="grid size-12 place-items-center rounded-2xl bg-white text-earth-700 shadow-xs"><x-icon name="scale" class="size-6" /></span>
                        <h3 class="mt-5 text-xl font-bold text-forest-900">Legalitas Yayasan</h3>
                        @if ($about['legal_summary'])
                            <p class="mt-3 leading-relaxed text-earth-700">{{ $about['legal_summary'] }}</p>
                        @endif
                    </div>
                    @if ($about['legal_items'])
                        <dl class="divide-y divide-earth-100 p-4 sm:p-6 lg:col-span-2">
                            @foreach ($about['legal_items'] as $item)
                                <div class="grid gap-1 px-4 py-4 sm:grid-cols-5 sm:gap-6">
                                    <dt class="text-sm font-semibold text-earth-600 sm:col-span-2">{{ $item['label'] ?? '' }}</dt>
                                    <dd class="font-semibold text-forest-900 sm:col-span-3">{{ $item['value'] ?? '' }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>
