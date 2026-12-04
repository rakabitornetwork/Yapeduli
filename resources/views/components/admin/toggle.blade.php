@props(['name', 'label', 'checked' => false, 'help' => null])

@php $isChecked = (bool) old($name, $checked); @endphp

<label {{ $attributes->merge(['class' => 'flex cursor-pointer items-start gap-3']) }}>
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked($isChecked) class="peer sr-only">
    <span class="relative mt-0.5 inline-flex h-6 w-11 shrink-0 rounded-full bg-earth-200 transition peer-checked:bg-forest-600 peer-focus-visible:ring-2 peer-focus-visible:ring-forest-500/40 after:absolute after:top-0.5 after:left-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition peer-checked:after:translate-x-5"></span>
    <span class="text-sm">
        <span class="font-medium text-forest-900">{{ $label }}</span>
        @if ($help)
            <span class="block text-xs text-earth-600">{{ $help }}</span>
        @endif
    </span>
</label>
