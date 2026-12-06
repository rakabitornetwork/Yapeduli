<section id="tentang" class="relative -mt-px scroll-mt-16">
<div class="relative overflow-hidden bg-gradient-to-b from-earth-50 via-earth-100/50 to-earth-50 pt-20 pb-16 sm:pt-32 sm:pb-24">
    <div class="pointer-events-none absolute -top-32 -left-40 size-[34rem] rounded-full bg-forest-100/60 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute top-1/2 -right-48 size-[30rem] rounded-full bg-sun-300/15 blur-3xl" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <div class="flex items-center justify-center gap-4 text-sun-600">
                <span class="h-px w-10 bg-gradient-to-r from-transparent to-sun-500 sm:w-16"></span>
                <p class="text-xs font-bold tracking-[0.3em] uppercase sm:text-sm">Tentang Kami</p>
                <span class="h-px w-10 bg-gradient-to-l from-transparent to-sun-500 sm:w-16"></span>
            </div>
            <h2 class="mt-5 font-display text-[1.9rem] leading-[1.15] font-semibold text-balance text-forest-950 sm:text-5xl">{{ $site['name'] }}</h2>
            @if ($about['intro'])
                <p class="mx-auto mt-6 max-w-2xl text-base leading-[1.8] text-earth-800 sm:text-lg">{{ $about['intro'] }}</p>
            @endif
            <div data-reveal style="--d: 150ms" class="mt-8 flex items-center justify-center gap-3 text-sun-500" aria-hidden="true">
                <span class="size-1 rotate-45 bg-current"></span>
                <span class="size-1.5 rotate-45 bg-current"></span>
                <span class="size-1 rotate-45 bg-current"></span>
            </div>
        </div>

        @if ($about['image'])
            <figure data-reveal class="relative mx-auto mt-12 max-w-5xl overflow-hidden rounded-[1.5rem] bg-forest-900 shadow-[0_30px_60px_-30px_rgba(26,56,36,0.45)] ring-1 ring-sun-400/30 sm:mt-16 sm:rounded-[2rem]">
                <img src="{{ $about['image'] }}" alt="{{ $about['image_caption'] ?: $site['name'] }}" loading="lazy" class="aspect-video w-full object-cover">
                @if ($about['image_caption'])
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-forest-950/85 to-transparent px-5 pt-12 pb-4 text-sm font-medium text-white sm:px-8 sm:pb-6 sm:text-base">{{ $about['image_caption'] }}</figcaption>
                @endif
            </figure>
        @endif
    </div>
</div>

@if ($about['history'])
<div class="relative overflow-hidden bg-gradient-to-b from-white via-earth-50/60 to-white py-16 sm:py-24">
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($about['history'])
            <article data-reveal class="relative overflow-hidden rounded-[2rem] bg-white shadow-[0_30px_60px_-30px_rgba(26,56,36,0.25)] ring-1 ring-earth-200/70">
                <div class="absolute inset-x-0 top-0 z-10 h-1 bg-gradient-to-r from-sun-300 via-sun-500 to-sun-300"></div>
                <div @class(['grid', 'lg:grid-cols-5' => $about['history_image']])>
                    @if ($about['history_image'])
                        <div class="relative aspect-[4/3] lg:col-span-2 lg:aspect-auto lg:min-h-full">
                            <img src="{{ $about['history_image'] }}" alt="Perjalanan {{ $site['name'] }}" loading="lazy" class="absolute inset-0 size-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-forest-950/30 to-transparent"></div>
                        </div>
                    @endif
                    <div @class(['p-7 sm:p-12', 'lg:col-span-3' => $about['history_image']])>
                        <p class="text-xs font-bold tracking-[0.25em] text-sun-600 uppercase">Perjalanan Kami</p>
                        <h3 class="mt-2 font-display text-2xl font-semibold text-forest-950 sm:text-3xl">Sejarah Singkat</h3>
                        <div class="mt-6 space-y-5 text-[15px] leading-[1.85] text-earth-800 sm:mt-8 sm:text-base">
                            @foreach (preg_split('/\R{2,}/', trim($about['history'])) as $paragraph)
                                <p @class(['first-letter:float-left first-letter:mr-3 first-letter:font-display first-letter:text-6xl first-letter:leading-[0.85] first-letter:font-semibold first-letter:text-forest-700' => $loop->first])>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            </article>
        @endif
    </div>
</div>
@endif

@if ($about['vision'])
<div class="relative overflow-hidden bg-gradient-to-b from-earth-50 via-earth-100/50 to-earth-50 py-16 sm:py-24">
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($about['vision'])
            <article data-reveal class="relative isolate overflow-hidden rounded-[2rem] bg-gradient-to-br from-forest-800 via-forest-900 to-forest-950 px-6 py-12 text-center text-white shadow-[0_40px_80px_-30px_rgba(13,31,19,0.7)] ring-1 ring-sun-400/40 sm:px-16 sm:py-20">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-transparent via-sun-400 to-transparent"></div>
                <div class="pointer-events-none absolute -top-28 left-1/2 -z-10 size-[28rem] -translate-x-1/2 rounded-full bg-sun-400/15 blur-3xl"></div>
                <div class="pointer-events-none absolute -right-24 -bottom-32 -z-10 size-80 rounded-full bg-forest-500/30 blur-3xl"></div>
                <div class="pointer-events-none absolute -top-28 left-1/2 -z-10 size-[28rem] -translate-x-1/2 rounded-full bg-sun-400/15 blur-3xl"></div>
                <div class="pointer-events-none absolute -right-24 -bottom-32 -z-10 size-80 rounded-full bg-forest-500/30 blur-3xl"></div>
                <span class="pointer-events-none absolute top-0 left-4 -z-10 font-display text-[12rem] leading-none text-white/[0.06] select-none sm:left-12 sm:text-[18rem]" aria-hidden="true">“</span>
                <p class="text-xs font-bold tracking-[0.3em] text-sun-300 uppercase">Arah Perjuangan</p>
                <h3 class="mt-3 font-display text-3xl font-semibold sm:text-5xl">Visi Kami</h3>
                <div class="mx-auto mt-6 h-px w-20 bg-gradient-to-r from-transparent via-sun-400 to-transparent"></div>
                <p class="mx-auto mt-8 max-w-4xl font-display text-xl leading-[1.55] text-balance text-forest-50 sm:text-3xl sm:leading-[1.5]">“{{ $about['vision'] }}”</p>
                @if ($about['motto'])
                    <p class="mx-auto mt-10 inline-flex max-w-full items-center gap-3 rounded-full border border-sun-400/40 bg-white/5 px-5 py-2.5 text-[11px] font-bold tracking-[0.15em] text-sun-300 uppercase sm:text-[13px]">
                        <x-icon name="leaf" class="size-4 shrink-0" />
                        <span class="min-w-0 text-left">{{ $about['motto'] }}</span>
                    </p>
                @endif
            </article>
        @endif
    </div>
</div>
@endif

@if ($about['missions'])
<div class="relative overflow-hidden bg-gradient-to-b from-white via-earth-50/60 to-white py-16 sm:py-24">
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($about['missions'])
            @php
                $collapsedMissionCount = 4;
                $missionIconKeywords = [
                    'hand-heart' => ['donasi', 'kepedulian sosial', 'filantropi'],
                    'handshake' => ['kemitraan', 'kolaborasi', 'kerja sama', 'kerjasama'],
                    'eye' => ['pengawasan', 'advokasi', 'monitoring'],
                    'sprout' => ['generasi', 'regenerasi'],
                    'waves' => ['pesisir', 'laut', 'pantai', 'mangrove'],
                    'factory' => ['limbah', 'industri', 'polusi'],
                    'recycle' => ['sampah', 'daur ulang'],
                    'book' => ['pendidikan', 'edukasi', 'pelatihan'],
                    'megaphone' => ['kesadaran', 'sosialisasi', 'kampanye'],
                    'tree' => ['penghijauan', 'pohon', 'penanaman'],
                ];
                $missionIcon = function (string $mission) use ($missionIconKeywords): string {
                    $text = mb_strtolower($mission);

                    foreach ($missionIconKeywords as $icon => $keywords) {
                        foreach ($keywords as $keyword) {
                            if (str_contains($text, $keyword)) {
                                return $icon;
                            }
                        }
                    }

                    return 'leaf';
                };
            @endphp
            <div x-data="{ showAllMissions: false }">
                <div data-reveal class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-bold tracking-[0.25em] text-sun-600 uppercase">Komitmen Kami</p>
                    <h3 class="mt-2 font-display text-3xl font-semibold text-forest-950 sm:text-5xl">Misi Kami</h3>
                    <div class="mx-auto mt-5 h-px w-20 bg-gradient-to-r from-transparent via-sun-500 to-transparent"></div>
                </div>
                <ol data-reveal-group class="mt-8 grid gap-4 sm:mt-14 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                    @foreach ($about['missions'] as $mission)
                        <li @class(['group relative flex flex-col overflow-hidden rounded-3xl bg-white p-6 ring-1 ring-earth-200/70 transition duration-300 hover:-translate-y-1 hover:shadow-[0_25px_40px_-25px_rgba(26,56,36,0.35)] hover:ring-sun-400/50 sm:p-7', 'max-sm:hidden' => $loop->index >= $collapsedMissionCount, 'lg:col-span-3' => $loop->last && count($about['missions']) % 3 === 1])
                            @if ($loop->index >= $collapsedMissionCount) :class="{ 'max-sm:hidden': ! showAllMissions }" @endif>
                            <div class="absolute inset-x-0 top-0 h-0.5 origin-left scale-x-0 bg-gradient-to-r from-sun-400 to-sun-300 transition duration-500 group-hover:scale-x-100"></div>
                            <span class="pointer-events-none absolute -top-3 right-3 font-display text-7xl leading-none font-semibold text-sun-500/15 tabular-nums select-none sm:text-8xl">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="relative grid size-12 place-items-center rounded-2xl bg-gradient-to-br from-forest-700 to-forest-900 text-sun-300 shadow-md shadow-forest-900/20 ring-1 ring-sun-400/40"><x-icon :name="$missionIcon($mission)" class="size-6" /></span>
                            <p class="relative mt-4 text-[15px] leading-[1.75] text-earth-800 sm:text-base">{{ $mission }}</p>
                        </li>
                    @endforeach
                </ol>
                @if (count($about['missions']) > $collapsedMissionCount)
                    <button type="button" @click="showAllMissions = ! showAllMissions" class="mt-5 flex w-full items-center justify-center gap-2 rounded-full border border-forest-200 bg-white px-4 py-3 text-sm font-bold text-forest-800 shadow-xs sm:hidden">
                        <span x-text="showAllMissions ? 'Ringkas daftar misi' : @js('Lihat semua '.count($about['missions']).' misi')">Lihat semua {{ count($about['missions']) }} misi</span>
                        <x-icon name="chevron-right" class="size-4 rotate-90 transition" x-bind:class="showAllMissions && '-rotate-90'" />
                    </button>
                @endif
            </div>
        @endif
    </div>
</div>
@endif

@if ($about['values'])
<div class="relative overflow-hidden bg-gradient-to-b from-earth-50 via-earth-100/50 to-earth-50 py-16 sm:py-24">
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($about['values'])
            <div>
                <div data-reveal class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-bold tracking-[0.25em] text-sun-600 uppercase">Prinsip Kami</p>
                    <h3 class="mt-2 font-display text-2xl font-semibold text-forest-950 sm:text-4xl">Nilai-Nilai Kami</h3>
                </div>
                <div data-reveal-group class="mt-8 grid grid-cols-2 gap-3 sm:mt-12 sm:gap-5 lg:grid-cols-3">
                    @foreach ($about['values'] as $value)
                        <div class="group relative min-w-0 overflow-hidden rounded-2xl bg-white p-5 break-words hyphens-auto ring-1 ring-earth-200/70 transition duration-300 hover:-translate-y-1 hover:shadow-[0_25px_40px_-25px_rgba(26,56,36,0.35)] hover:ring-sun-400/50 sm:rounded-3xl sm:p-8">
                            <div class="absolute inset-x-0 top-0 h-0.5 origin-left scale-x-0 bg-gradient-to-r from-sun-400 to-sun-300 transition duration-500 group-hover:scale-x-100"></div>
                            <span class="font-display text-sm font-semibold tracking-widest text-sun-600">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <p class="mt-2 font-display text-[1.05rem] leading-snug font-semibold text-forest-900 sm:mt-3 sm:text-xl">{{ $value['title'] ?? '' }}</p>
                            @if (! empty($value['description']))
                                <p class="mt-2 text-[13px] leading-relaxed text-earth-700 sm:mt-3 sm:text-sm">{{ $value['description'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endif

@if ($about['legal_items'] || $about['legal_summary'])
<div class="relative overflow-hidden bg-gradient-to-b from-white via-earth-50/60 to-white py-16 sm:py-24">
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($about['legal_items'] || $about['legal_summary'])
            <div data-reveal class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-forest-900 to-forest-950 text-white shadow-[0_30px_60px_-25px_rgba(13,31,19,0.6)] ring-1 ring-sun-400/30">
                <div class="pointer-events-none absolute -top-20 -left-20 size-64 rounded-full bg-sun-400/10 blur-3xl"></div>
                <div class="relative grid lg:grid-cols-5">
                    <div class="p-7 sm:p-12 lg:col-span-2">
                        <span class="grid size-14 place-items-center rounded-2xl bg-gradient-to-br from-sun-300 to-sun-500 text-forest-950 shadow-lg shadow-sun-500/20"><x-icon name="scale" class="size-7" /></span>
                        <p class="mt-6 text-xs font-bold tracking-[0.25em] text-sun-300 uppercase">Badan Hukum</p>
                        <h3 class="mt-2 font-display text-2xl font-semibold sm:text-3xl">Legalitas Yayasan</h3>
                        @if ($about['legal_summary'])
                            <p class="mt-4 leading-[1.8] text-forest-100">{{ $about['legal_summary'] }}</p>
                        @endif
                    </div>
                    @if ($about['legal_items'])
                        <dl class="divide-y divide-white/10 border-t border-white/10 px-3 py-2 sm:px-10 sm:py-8 lg:col-span-3 lg:border-t-0 lg:border-l">
                            @foreach ($about['legal_items'] as $item)
                                <div class="grid gap-1 px-4 py-4 sm:grid-cols-5 sm:gap-6 sm:px-0 sm:py-5">
                                    <dt class="text-xs font-semibold tracking-wider text-sun-300 uppercase sm:col-span-2 sm:pt-1">{{ $item['label'] ?? '' }}</dt>
                                    <dd class="text-[15px] font-semibold break-words text-white sm:col-span-3 sm:text-base">{{ $item['value'] ?? '' }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endif
</section>
