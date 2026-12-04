@php
    $leadershipGroups = collect(\App\Models\TeamMember::GROUPS)->except('divisi');
@endphp

<section id="pengurus" class="relative scroll-mt-16 overflow-hidden bg-gradient-to-b from-earth-50 via-white to-earth-50 py-20 sm:py-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($teamMembers->isNotEmpty())
            <x-public.section-heading eyebrow="Struktur Organisasi" title="Pengurus Yayasan" />

            @php
                $leaders = $leadershipGroups->keys()->flatMap(fn ($group) => $teamMembers->get($group, collect()));
            @endphp

            @if ($leaders->isNotEmpty())
                <div data-reveal-group class="mt-10 grid gap-3 sm:mt-16 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    @foreach ($leaders as $member)
                        <div class="group relative flex items-start gap-4 overflow-hidden rounded-2xl bg-white p-5 ring-1 ring-earth-200/70 transition duration-300 hover:-translate-y-1 hover:shadow-[0_25px_40px_-25px_rgba(26,56,36,0.35)] hover:ring-sun-400/50 sm:rounded-3xl sm:p-7">
                            <div class="absolute inset-x-0 top-0 h-0.5 origin-left scale-x-0 bg-gradient-to-r from-sun-400 to-sun-300 transition duration-500 group-hover:scale-x-100"></div>
                            @if ($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="size-14 shrink-0 rounded-full object-cover ring-2 ring-sun-400/60 ring-offset-2 sm:size-16">
                            @else
                                <span class="grid size-14 shrink-0 place-items-center rounded-full bg-gradient-to-br from-forest-600 to-forest-800 font-display text-lg font-semibold text-sun-300 ring-2 ring-sun-400/60 ring-offset-2 sm:size-16">{{ $member->initials }}</span>
                            @endif
                            <div>
                                <p class="text-[11px] font-bold tracking-[0.2em] text-sun-600 uppercase">{{ $member->group_label }}</p>
                                <p class="mt-1 font-display text-lg font-semibold text-forest-950 sm:text-xl">{{ $member->name }}</p>
                                <p class="text-sm font-semibold text-forest-600">{{ $member->position }}</p>
                                @if ($member->bio)
                                    <p class="mt-2 text-sm leading-relaxed text-earth-700">{{ $member->bio }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($teamMembers->has('divisi'))
                <div data-reveal class="mt-14 flex items-center justify-center gap-4 text-sun-600 sm:mt-20">
                    <span class="h-px w-10 bg-gradient-to-r from-transparent to-sun-500 sm:w-14"></span>
                    <h3 class="font-display text-xl font-semibold text-forest-950 sm:text-2xl">{{ \App\Models\TeamMember::GROUPS['divisi'] }}</h3>
                    <span class="h-px w-10 bg-gradient-to-l from-transparent to-sun-500 sm:w-14"></span>
                </div>
                <div data-reveal-group class="mt-8 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3 xl:grid-cols-5">
                    @foreach ($teamMembers['divisi'] as $member)
                        <div class="rounded-2xl bg-white p-4 text-center ring-1 ring-earth-200/70 transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:ring-sun-400/50 sm:p-6">
                            @if ($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="mx-auto size-16 rounded-full object-cover ring-2 ring-sun-400/50 ring-offset-2">
                            @else
                                <span class="mx-auto grid size-14 place-items-center rounded-full bg-gradient-to-br from-earth-100 to-earth-200 font-display text-lg font-semibold text-earth-800 ring-2 ring-sun-400/50 ring-offset-2 sm:size-16">{{ $member->initials }}</span>
                            @endif
                            <p class="mt-4 font-display text-base leading-snug font-semibold text-forest-950 sm:text-lg">{{ $member->name }}</p>
                            <p class="mt-1 text-xs leading-snug text-earth-600">{{ $member->position }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif

        @if ($partners->isNotEmpty())
            <div id="mitra" @class(['scroll-mt-24', 'mt-20 border-t border-earth-200 pt-16' => $teamMembers->isNotEmpty()])>
                <x-public.section-heading eyebrow="Kolaborasi" title="Mitra & Kolaborator" />
                <div class="mt-10 flex flex-wrap items-center justify-center gap-6">
                    @foreach ($partners as $partner)
                        @php $tag = $partner->url ? 'a' : 'div'; @endphp
                        <{{ $tag }} @if ($partner->url) href="{{ $partner->url }}" target="_blank" rel="noopener" @endif title="{{ $partner->name }}"
                            class="flex h-24 w-44 items-center justify-center rounded-2xl bg-white p-4 ring-1 ring-earth-200/70 transition hover:-translate-y-0.5 hover:shadow-lg hover:ring-sun-400/50">
                            @if ($partner->logo_url)
                                <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="max-h-full max-w-full object-contain grayscale transition hover:grayscale-0">
                            @else
                                <span class="text-center text-sm font-bold text-forest-800">{{ $partner->name }}</span>
                            @endif
                        </{{ $tag }}>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
