@php
    $leadershipGroups = collect(\App\Models\TeamMember::GROUPS)->except('divisi');
@endphp

<section id="pengurus" class="scroll-mt-16 bg-earth-50 py-16 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($teamMembers->isNotEmpty())
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-sm font-bold tracking-[0.2em] text-forest-600 uppercase">Struktur Organisasi</p>
                <h2 class="mt-3 font-display text-[1.7rem] font-semibold text-forest-950 sm:text-4xl">Pengurus Yayasan</h2>
            </div>

            @php
                $leaders = $leadershipGroups->keys()->flatMap(fn ($group) => $teamMembers->get($group, collect()));
            @endphp

            @if ($leaders->isNotEmpty())
                <div class="mt-8 grid gap-3 sm:mt-12 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                    @foreach ($leaders as $member)
                        <div class="flex items-start gap-4 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-earth-200/60 sm:rounded-3xl sm:p-6">
                            @if ($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="size-14 shrink-0 rounded-2xl object-cover sm:size-16">
                            @else
                                <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-forest-500 to-forest-700 text-lg font-bold text-white sm:size-16">{{ $member->initials }}</span>
                            @endif
                            <div>
                                <p class="text-xs font-bold tracking-wide text-earth-500 uppercase">{{ $member->group_label }}</p>
                                <p class="mt-0.5 text-lg font-bold text-forest-900">{{ $member->name }}</p>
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
                <h3 class="mt-10 text-center text-lg font-bold text-forest-900 sm:mt-14">{{ \App\Models\TeamMember::GROUPS['divisi'] }}</h3>
                <div class="mt-5 grid grid-cols-2 gap-3 sm:mt-6 sm:gap-4 lg:grid-cols-3 xl:grid-cols-5">
                    @foreach ($teamMembers['divisi'] as $member)
                        <div class="rounded-2xl bg-white p-4 text-center shadow-xs ring-1 ring-earth-200/60 sm:p-5">
                            @if ($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="mx-auto size-16 rounded-full object-cover">
                            @else
                                <span class="mx-auto grid size-14 place-items-center rounded-full bg-earth-100 text-lg font-bold text-earth-700 sm:size-16">{{ $member->initials }}</span>
                            @endif
                            <p class="mt-3 text-[15px] leading-snug font-bold text-forest-900 sm:text-base">{{ $member->name }}</p>
                            <p class="mt-1 text-xs leading-snug text-earth-600">{{ $member->position }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif

        @if ($partners->isNotEmpty())
            <div id="mitra" @class(['scroll-mt-24', 'mt-20 border-t border-earth-200 pt-16' => $teamMembers->isNotEmpty()])>
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-bold tracking-[0.2em] text-forest-600 uppercase">Kolaborasi</p>
                    <h2 class="mt-3 font-display text-3xl font-semibold text-forest-950">Mitra & Kolaborator</h2>
                </div>
                <div class="mt-10 flex flex-wrap items-center justify-center gap-6">
                    @foreach ($partners as $partner)
                        @php $tag = $partner->url ? 'a' : 'div'; @endphp
                        <{{ $tag }} @if ($partner->url) href="{{ $partner->url }}" target="_blank" rel="noopener" @endif title="{{ $partner->name }}"
                            class="flex h-24 w-44 items-center justify-center rounded-2xl bg-white p-4 shadow-xs ring-1 ring-earth-200/60 transition hover:shadow-md">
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
