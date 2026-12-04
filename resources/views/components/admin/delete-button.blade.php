@props(['action', 'confirm' => 'Yakin ingin menghapus data ini?', 'label' => 'Hapus'])

<form method="POST" action="{{ $action }}" onsubmit="return confirm(@js($confirm))" {{ $attributes->only('class') }}>
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-sm font-medium text-red-700 hover:bg-red-50" title="{{ $label }}">
        <x-icon name="trash" class="size-4" /> <span class="sr-only sm:not-sr-only">{{ $label }}</span>
    </button>
</form>
