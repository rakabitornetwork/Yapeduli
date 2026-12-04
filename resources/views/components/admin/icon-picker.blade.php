@props(['name' => 'icon', 'label' => 'Ikon', 'value' => null])

@php
    $choices = ['tree', 'leaf', 'sprout', 'recycle', 'waves', 'droplet', 'mountain', 'sun', 'book', 'shield', 'heart', 'handshake', 'users', 'award', 'target', 'chart', 'globe', 'flag', 'sparkles', 'calendar'];
    $current = old($name, $value);
@endphp

<div {{ $attributes }} x-data="{ selected: @js($current) }">
    <span class="mb-1.5 block text-sm font-medium text-forest-900">{{ $label }}</span>
    <input type="hidden" name="{{ $name }}" :value="selected">
    <div class="flex flex-wrap gap-2">
        @foreach ($choices as $choice)
            <button type="button" @click="selected = @js($choice)" title="{{ $choice }}"
                    class="grid size-10 place-items-center rounded-lg border transition"
                    :class="selected === @js($choice) ? 'border-forest-600 bg-forest-600 text-white' : 'border-earth-200 bg-white text-forest-700 hover:border-forest-300'">
                <x-icon :name="$choice" class="size-5" />
            </button>
        @endforeach
    </div>
    @error($name)
        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
