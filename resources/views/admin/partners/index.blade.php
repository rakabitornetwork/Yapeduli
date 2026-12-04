<x-layouts.admin title="Mitra">
    <x-admin.page-header title="Mitra & Kolaborator" description="Logo mitra kerja sama. Section Mitra tampil otomatis bila ada mitra aktif.">
        <x-slot:actions>
            <x-admin.button :href="route('admin.partners.create')" icon="plus">Tambah Mitra</x-admin.button>
        </x-slot:actions>
    </x-admin.page-header>

    @if ($partners->isEmpty())
        <x-admin.empty-state icon="handshake" title="Belum ada mitra" description="Tambahkan mitra setelah kerja sama resmi terjalin.">
            <x-admin.button :href="route('admin.partners.create')" icon="plus">Tambah Mitra</x-admin.button>
        </x-admin.empty-state>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($partners as $partner)
                <div class="flex items-center gap-4 rounded-2xl border border-earth-200/70 bg-white p-4 shadow-xs">
                    <div class="grid size-16 shrink-0 place-items-center overflow-hidden rounded-lg bg-earth-50">
                        @if ($partner->logo_url)
                            <img src="{{ $partner->logo_url }}" alt="" class="max-h-14 max-w-14 object-contain">
                        @else
                            <x-icon name="handshake" class="size-6 text-earth-400" />
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-semibold text-forest-900">{{ $partner->name }}</p>
                        <x-admin.status-badge :active="$partner->is_active" />
                        <div class="mt-1 flex gap-1">
                            <x-admin.edit-link :href="route('admin.partners.edit', $partner)" />
                            <x-admin.delete-button :action="route('admin.partners.destroy', $partner)" />
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.admin>
