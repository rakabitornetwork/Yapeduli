@props(['href', 'label' => 'Ubah'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-sm font-medium text-forest-700 hover:bg-forest-50']) }} title="{{ $label }}">
    <x-icon name="edit" class="size-4" /> <span class="sr-only sm:not-sr-only">{{ $label }}</span>
</a>
