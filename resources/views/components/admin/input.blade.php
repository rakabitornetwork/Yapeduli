@props(['name', 'label', 'value' => null, 'type' => 'text', 'help' => null, 'required' => false])

<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-forest-900">
        {{ $label }} @if ($required)<span class="text-red-600">*</span>@endif
    </label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}" @required($required)
           {{ $attributes->except('class')->merge(['class' => 'block w-full rounded-lg border border-earth-200 bg-white px-3 py-2 text-sm shadow-xs focus:border-forest-500 focus:ring-2 focus:ring-forest-500/20 focus:outline-none']) }}>
    @if ($help)
        <p class="mt-1 text-xs text-earth-600">{{ $help }}</p>
    @endif
    @error($name)
        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
