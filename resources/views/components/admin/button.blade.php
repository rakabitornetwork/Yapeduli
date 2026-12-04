@props(['href' => null, 'variant' => 'primary', 'icon' => null])

@php
    $classes = match ($variant) {
        'secondary' => 'border border-earth-200 bg-white text-forest-900 hover:bg-earth-50',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        default => 'bg-forest-700 text-white hover:bg-forest-800',
    };
    $classes = 'inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold shadow-xs transition '.$classes;
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="size-4" />@endif
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="size-4" />@endif
        {{ $slot }}
    </button>
@endif
