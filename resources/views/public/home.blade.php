<x-layouts.public :transparent-nav="true">
    @include('public.sections.hero')

    @if ($about)
        @include('public.sections.about')
    @endif

    @if ($statistics->isNotEmpty())
        @include('public.sections.statistics')
    @endif

    @if ($programs->isNotEmpty())
        @include('public.sections.programs')
    @endif

    @if ($posts->isNotEmpty())
        @include('public.sections.posts')
    @endif

    @if ($galleryItems->isNotEmpty())
        @include('public.sections.gallery')
    @endif

    @if ($teamMembers->isNotEmpty() || $partners->isNotEmpty())
        @include('public.sections.team')
    @endif

    @if ($showContact)
        @include('public.sections.contact')
    @endif

    @if ($visitorCounter && $visitorCounter['all']['visitors'] > 0)
        <x-slot:footerExtra>
            <div class="relative border-t border-white/10">
                <dl class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-8 gap-y-2 px-4 py-5 text-sm text-forest-300 sm:px-6 lg:px-8">
                    @foreach (['today' => 'Pengunjung hari ini', 'month' => '30 hari terakhir', 'all' => '12 bulan terakhir'] as $period => $label)
                        <div class="flex items-center gap-2">
                            <x-icon name="users" class="size-4 text-sun-400" />
                            <dt>{{ $label }}</dt>
                            <dd class="font-bold text-white">{{ number_format($visitorCounter[$period]['visitors'], 0, ',', '.') }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </x-slot:footerExtra>
    @endif
</x-layouts.public>
