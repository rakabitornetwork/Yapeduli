<section id="program" class="scroll-mt-16 bg-white py-16 sm:py-28" x-data="{ active: null }" @keydown.escape.window="active = null">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <p class="text-sm font-bold tracking-[0.2em] text-forest-600 uppercase">Program Kerja</p>
                <h2 class="mt-3 font-display text-[1.7rem] font-semibold text-forest-950 sm:text-4xl">Pilar Kegiatan Kami</h2>
                <p class="mt-3 text-base text-earth-700 sm:mt-4 sm:text-lg">Tindakan nyata untuk menjaga bumi, dari penghijauan hingga pemberdayaan masyarakat.</p>
            </div>
        </div>

        <div class="mt-8 grid gap-3 sm:mt-12 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
            @foreach ($programs as $program)
                <article class="group relative flex flex-col overflow-hidden rounded-2xl border border-earth-200/70 bg-earth-50/50 transition hover:-translate-y-1 hover:border-forest-300 hover:bg-white hover:shadow-xl hover:shadow-forest-900/5 sm:rounded-3xl">
                    @if ($program->image_url)
                        <img src="{{ $program->image_url }}" alt="{{ $program->title }}" class="aspect-[4/3] w-full object-cover" loading="lazy">
                    @endif
                    <div class="flex flex-1 gap-4 p-4 sm:flex-col sm:gap-0 sm:p-6">
                        @unless ($program->image_url)
                            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-forest-600 text-white shadow-md shadow-forest-600/20 transition group-hover:bg-sun-400 group-hover:text-forest-950 sm:size-13">
                                <x-icon :name="$program->icon ?: 'leaf'" class="size-6" />
                            </span>
                        @endunless
                        <div class="flex min-w-0 flex-1 flex-col">
                            <h3 @class(['text-base leading-snug font-bold text-forest-900 sm:text-lg', 'sm:mt-5' => ! $program->image_url])>{{ $program->title }}</h3>
                            @if ($program->summary)
                                <p class="mt-1.5 line-clamp-3 flex-1 text-sm leading-relaxed text-earth-700 sm:mt-2 sm:line-clamp-none">{{ $program->summary }}</p>
                            @endif
                            <button type="button" @click="active = {{ $loop->index }}" class="mt-3 inline-flex items-center gap-1.5 self-start text-sm font-bold text-forest-700 after:absolute after:inset-0 hover:text-forest-900 sm:mt-5">
                                Selengkapnya <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-0.5" />
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    @foreach ($programs as $program)
        <div x-cloak x-show="active === {{ $loop->index }}" x-transition.opacity class="fixed inset-0 z-[60] flex items-end justify-center bg-forest-950/70 p-0 backdrop-blur-sm sm:items-center sm:p-6" @click.self="active = null" role="dialog" aria-modal="true" aria-label="{{ $program->title }}">
            <div x-show="active === {{ $loop->index }}" x-transition class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl">
                @if ($program->image_url)
                    <img src="{{ $program->image_url }}" alt="" class="aspect-video w-full object-cover">
                @endif
                <div class="p-6 sm:p-8">
                    <div class="flex items-start gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-forest-600 text-white"><x-icon :name="$program->icon ?: 'leaf'" class="size-6" /></span>
                        <h3 class="flex-1 font-display text-2xl font-semibold text-forest-950">{{ $program->title }}</h3>
                        <button type="button" @click="active = null" class="rounded-full p-2 text-earth-500 hover:bg-earth-100" aria-label="Tutup"><x-icon name="close" /></button>
                    </div>
                    @if ($program->content)
                        <div class="prose-content mt-6">{!! $program->content !!}</div>
                    @elseif ($program->summary)
                        <p class="mt-6 leading-relaxed text-earth-800">{{ $program->summary }}</p>
                    @endif
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('programs.show', $program) }}" class="inline-flex items-center gap-2 rounded-full bg-forest-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-forest-800">Buka Halaman Program <x-icon name="arrow-right" class="size-4" /></a>
                        <button type="button" @click="active = null" class="rounded-full border border-earth-200 px-5 py-2.5 text-sm font-bold text-forest-900 hover:bg-earth-50">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</section>
