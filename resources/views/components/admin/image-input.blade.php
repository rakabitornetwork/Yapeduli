@props(['name', 'label', 'current' => null, 'help' => 'Format JPG, PNG, atau WEBP. Maksimal 4 MB.', 'removable' => true, 'accept' => 'image/jpeg,image/png,image/webp', 'aspect' => 'aspect-video'])

<div {{ $attributes->merge(['class' => '']) }} x-data="{ preview: @js($current), remove: false }">
    <span class="mb-1.5 block text-sm font-medium text-forest-900">{{ $label }}</span>
    <div class="flex flex-col gap-3">
        <div class="{{ $aspect }} w-full max-w-56 shrink-0 overflow-hidden rounded-lg border border-dashed border-earth-300 bg-earth-50">
            <template x-if="preview && ! remove">
                <img :src="preview" alt="" class="size-full object-contain">
            </template>
            <div x-show="! preview || remove" class="grid size-full place-items-center text-earth-400">
                <x-icon name="image" class="size-8" />
            </div>
        </div>
        <div class="flex-1 space-y-2">
            <input type="file" name="{{ $name }}" accept="{{ $accept }}"
                   @change="const file = $event.target.files[0]; if (file) { preview = URL.createObjectURL(file); remove = false; }"
                   class="block w-full text-sm text-earth-700 file:mr-3 file:rounded-lg file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-forest-800 hover:file:bg-forest-100">
            @if ($help)
                <p class="text-xs text-earth-600">{{ $help }}</p>
            @endif
            @if ($removable && $current)
                <label class="flex items-center gap-2 text-sm text-red-700">
                    <input type="checkbox" name="remove_{{ $name }}" value="1" x-model="remove" class="rounded border-earth-300 text-red-600">
                    Hapus gambar saat ini
                </label>
            @endif
            @error($name)
                <p class="text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
