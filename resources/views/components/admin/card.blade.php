@props(['title' => null, 'description' => null])

<section {{ $attributes->merge(['class' => 'rounded-2xl border border-earth-200/70 bg-white p-6 shadow-xs']) }}>
    @if ($title)
        <header class="mb-5">
            <h2 class="text-base font-semibold text-forest-900">{{ $title }}</h2>
            @if ($description)
                <p class="mt-0.5 text-sm text-earth-600">{{ $description }}</p>
            @endif
        </header>
    @endif
    {{ $slot }}
</section>
