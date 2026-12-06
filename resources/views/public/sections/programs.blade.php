<section id="program" class="relative scroll-mt-16 overflow-hidden bg-gradient-to-b from-white via-earth-50/60 to-white py-20 sm:py-32" x-data="{ active: null }" x-effect="document.documentElement.classList.toggle('overflow-hidden', active !== null)" @keydown.escape.window="active = null">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-public.section-heading eyebrow="Program Kerja" title="Pilar Kegiatan Kami" subtitle="Tindakan nyata untuk menjaga bumi, dari penghijauan hingga pemberdayaan masyarakat." />

        <div data-reveal-group class="mt-10 grid gap-3 sm:mt-16 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
            @foreach ($programs as $program)
                <article class="group relative flex flex-col overflow-hidden rounded-2xl bg-white ring-1 ring-earth-200/70 transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_30px_50px_-28px_rgba(26,56,36,0.4)] hover:ring-sun-400/50 sm:rounded-3xl">
                    <div class="absolute inset-x-0 top-0 z-10 h-0.5 origin-left scale-x-0 bg-gradient-to-r from-sun-400 to-sun-300 transition duration-500 group-hover:scale-x-100"></div>
                    <span @class(['absolute top-3 right-4 z-10 font-display text-sm font-semibold tracking-widest', 'text-sun-600/70' => ! $program->image_url, 'rounded-full bg-white/90 px-2.5 py-1 text-sun-600' => $program->image_url])>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    @if ($program->image_url)
                        <img src="{{ $program->image_url }}" alt="{{ $program->title }}" class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                    @endif
                    <div class="flex flex-1 gap-4 p-4 sm:flex-col sm:gap-0 sm:p-6">
                        @unless ($program->image_url)
                            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-forest-600 to-forest-800 text-sun-300 shadow-lg shadow-forest-800/25 ring-1 ring-sun-400/30 transition duration-300 group-hover:from-sun-400 group-hover:to-sun-500 group-hover:text-forest-950 sm:size-14">
                                <x-icon :name="$program->icon ?: 'leaf'" class="size-6" />
                            </span>
                        @endunless
                        <div class="flex min-w-0 flex-1 flex-col">
                            <h3 @class(['font-display text-lg leading-snug font-semibold text-forest-950 sm:text-xl', 'sm:mt-6' => ! $program->image_url])>{{ $program->title }}</h3>
                            @if ($program->summary)
                                <p class="mt-1.5 line-clamp-3 flex-1 text-sm leading-relaxed text-earth-700 sm:mt-2 sm:line-clamp-none">{{ $program->summary }}</p>
                            @endif
                            <button type="button" @click="active = {{ $loop->index }}" class="mt-3 inline-flex items-center gap-1.5 self-start border-b border-sun-400/60 pb-0.5 text-sm font-bold text-forest-800 after:absolute after:inset-0 hover:border-sun-500 hover:text-forest-950 sm:mt-6">
                                Selengkapnya <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-0.5" />
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    @foreach ($programs as $program)
        <div x-cloak x-show="active === {{ $loop->index }}" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center bg-forest-950/70 p-4 backdrop-blur-sm sm:p-6" @click.self="active = null" role="dialog" aria-modal="true" aria-label="{{ $program->title }}">
            <div x-show="active === {{ $loop->index }}" x-transition class="max-h-[calc(100dvh-2rem)] w-full max-w-2xl overflow-y-auto overscroll-contain rounded-3xl border-t-4 border-sun-400 bg-white shadow-2xl sm:max-h-[90vh]">
                @if ($program->image_url)
                    <img src="{{ $program->image_url }}" alt="" class="aspect-video w-full object-cover">
                @endif
                <div class="p-6 sm:p-8">
                    <div class="flex items-start gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-forest-600 to-forest-800 text-sun-300 ring-1 ring-sun-400/30"><x-icon :name="$program->icon ?: 'leaf'" class="size-6" /></span>
                        <h3 class="flex-1 font-display text-2xl font-semibold text-forest-950">{{ $program->title }}</h3>
                        <button type="button" @click="active = null" class="rounded-full p-2 text-earth-500 hover:bg-earth-100" aria-label="Tutup"><x-icon name="close" /></button>
                    </div>
                    @if ($program->content)
                        <div class="prose-content mt-6">{!! $program->content !!}</div>
                    @elseif ($program->summary)
                        <p class="mt-6 leading-relaxed text-earth-800">{{ $program->summary }}</p>
                    @endif
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('programs.show', $program) }}" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-forest-700 to-forest-800 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-forest-800/20 transition hover:from-forest-600 hover:to-forest-700">Buka Halaman Program <x-icon name="arrow-right" class="size-4" /></a>
                        <button type="button" @click="active = null" class="rounded-full border border-earth-200 px-5 py-2.5 text-sm font-bold text-forest-900 hover:bg-earth-50">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</section>
