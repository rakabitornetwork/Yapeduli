@props(['icon' => 'leaf', 'title', 'description' => null])

<div class="rounded-2xl border border-dashed border-earth-300 bg-white px-6 py-14 text-center">
    <span class="mx-auto grid size-12 place-items-center rounded-full bg-forest-50 text-forest-600"><x-icon :name="$icon" class="size-6" /></span>
    <h3 class="mt-4 font-semibold text-forest-900">{{ $title }}</h3>
    @if ($description)
        <p class="mx-auto mt-1 max-w-md text-sm text-earth-600">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
