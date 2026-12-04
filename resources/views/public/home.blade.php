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
</x-layouts.public>
