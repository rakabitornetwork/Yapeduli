<section id="tentang" class="relative -mt-px scroll-mt-16 bg-earth-50 py-16 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-bold tracking-[0.2em] text-forest-600 uppercase">Tentang Kami</p>
            <h2 class="mt-3 font-display text-[1.7rem] leading-tight font-semibold text-balance text-forest-950 sm:text-4xl">{{ $site['name'] }}</h2>
            @if ($about['intro'])
                <p class="mt-5 text-base leading-relaxed text-earth-800 sm:text-lg">{{ $about['intro'] }}</p>
            @endif
        </div>

        @if ($about['history'] || $about['vision'])
            <div class="mt-10 grid gap-5 sm:mt-16 sm:gap-8 lg:grid-cols-5">
                @if ($about['history'])
                    <div @class(['rounded-3xl bg-white p-6 shadow-sm ring-1 ring-earth-200/60 sm:p-10', 'lg:col-span-3' => $about['vision'], 'lg:col-span-5' => ! $about['vision']])>
                        <h3 class="flex items-center gap-3 text-xl font-bold text-forest-900">
                            <span class="grid size-10 place-items-center rounded-xl bg-earth-100 text-earth-700"><x-icon name="clock" /></span>
                            Sejarah Singkat
                        </h3>
                        <div class="mt-5 space-y-4 text-[15px] leading-relaxed text-earth-800 sm:mt-6 sm:text-base">
                            @foreach (preg_split('/\R{2,}/', trim($about['history'])) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($about['vision'])
                    <div @class(['relative overflow-hidden rounded-3xl bg-forest-900 p-6 text-white shadow-lg sm:p-10', 'lg:col-span-2' => $about['history'], 'lg:col-span-5' => ! $about['history']])>
                        <div class="pointer-events-none absolute -right-16 -bottom-16 size-56 rounded-full bg-forest-600/40 blur-2xl"></div>
                        <h3 class="relative flex items-center gap-3 text-xl font-bold">
                            <span class="grid size-10 place-items-center rounded-xl bg-white/10 text-sun-300"><x-icon name="target" /></span>
                            Visi
                        </h3>
                        <p class="relative mt-5 font-display text-lg leading-relaxed text-forest-50 sm:mt-6 sm:text-2xl">“{{ $about['vision'] }}”</p>
                        @if ($about['motto'])
                            <p class="relative mt-6 border-t border-white/15 pt-5 text-xs font-bold tracking-wide text-sun-300 uppercase sm:mt-8 sm:pt-6 sm:text-sm">{{ $about['motto'] }}</p>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        @if ($about['missions'])
            @php $collapsedMissionCount = 4; @endphp
            <div class="mt-12 sm:mt-16" x-data="{ showAllMissions: false }">
                <h3 class="flex items-center gap-3 text-xl font-bold text-forest-900">
                    <span class="grid size-10 place-items-center rounded-xl bg-forest-100 text-forest-700"><x-icon name="flag" /></span>
                    Misi
                </h3>
                <ol class="mt-5 grid gap-3 sm:mt-6 sm:gap-4 md:grid-cols-2">
                    @foreach ($about['missions'] as $mission)
                        <li @class(['flex gap-3.5 rounded-2xl bg-white p-4 shadow-xs ring-1 ring-earth-200/60 sm:gap-4 sm:p-5', 'max-sm:hidden' => $loop->index >= $collapsedMissionCount])
                            @if ($loop->index >= $collapsedMissionCount) :class="{ 'max-sm:hidden': ! showAllMissions }" @endif>
                            <span class="grid size-8 shrink-0 place-items-center rounded-full bg-forest-600 text-sm font-bold text-white sm:size-9">{{ $loop->iteration }}</span>
                            <p class="text-[15px] leading-relaxed text-earth-800 sm:text-base">{{ $mission }}</p>
                        </li>
                    @endforeach
                </ol>
                @if (count($about['missions']) > $collapsedMissionCount)
                    <button type="button" @click="showAllMissions = ! showAllMissions" class="mt-3 flex w-full items-center justify-center gap-2 rounded-2xl border border-dashed border-forest-300 bg-white/60 px-4 py-3 text-sm font-bold text-forest-700 sm:hidden">
                        <span x-text="showAllMissions ? 'Ringkas daftar misi' : @js('Lihat semua '.count($about['missions']).' misi')">Lihat semua {{ count($about['missions']) }} misi</span>
                        <x-icon name="chevron-right" class="size-4 rotate-90 transition" x-bind:class="showAllMissions && '-rotate-90'" />
                    </button>
                @endif
            </div>
        @endif

        @if ($about['values'])
            <div class="mt-12 sm:mt-16">
                <h3 class="flex items-center gap-3 text-xl font-bold text-forest-900">
                    <span class="grid size-10 place-items-center rounded-xl bg-sun-300/40 text-sun-600"><x-icon name="sparkles" /></span>
                    Nilai-Nilai Kami
                </h3>
                <div class="mt-5 grid grid-cols-2 gap-3 sm:mt-6 sm:gap-4 lg:grid-cols-3">
                    @foreach ($about['values'] as $value)
                        <div class="group min-w-0 rounded-2xl border border-earth-200/70 bg-gradient-to-br from-white to-earth-50 p-4 break-words hyphens-auto transition hover:-translate-y-0.5 hover:border-forest-300 hover:shadow-md sm:p-6">
                            <p class="text-[15px] leading-snug font-bold text-forest-900 sm:text-lg">{{ $value['title'] ?? '' }}</p>
                            @if (! empty($value['description']))
                                <p class="mt-1.5 text-[13px] leading-relaxed text-earth-700 sm:mt-2 sm:text-sm">{{ $value['description'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($about['legal_items'] || $about['legal_summary'])
            <div class="mt-12 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-earth-200/60 sm:mt-16">
                <div class="grid lg:grid-cols-3">
                    <div class="bg-earth-100/70 p-6 sm:p-10">
                        <span class="grid size-12 place-items-center rounded-2xl bg-white text-earth-700 shadow-xs"><x-icon name="scale" class="size-6" /></span>
                        <h3 class="mt-5 text-xl font-bold text-forest-900">Legalitas Yayasan</h3>
                        @if ($about['legal_summary'])
                            <p class="mt-3 leading-relaxed text-earth-700">{{ $about['legal_summary'] }}</p>
                        @endif
                    </div>
                    @if ($about['legal_items'])
                        <dl class="divide-y divide-earth-100 px-2 py-2 sm:p-6 lg:col-span-2">
                            @foreach ($about['legal_items'] as $item)
                                <div class="grid gap-1 px-4 py-4 sm:grid-cols-5 sm:gap-6">
                                    <dt class="text-sm font-semibold text-earth-600 sm:col-span-2">{{ $item['label'] ?? '' }}</dt>
                                    <dd class="text-[15px] font-semibold break-words text-forest-900 sm:col-span-3 sm:text-base">{{ $item['value'] ?? '' }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>
