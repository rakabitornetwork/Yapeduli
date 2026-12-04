<x-layouts.admin :title="$partner->exists ? 'Ubah Mitra' : 'Tambah Mitra'">
    <x-admin.page-header :title="$partner->exists ? 'Ubah Mitra' : 'Tambah Mitra'" />

    <form method="POST" action="{{ $partner->exists ? route('admin.partners.update', $partner) : route('admin.partners.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($partner->exists) @method('PUT') @endif
        <x-admin.card>
            <div class="grid gap-5 md:grid-cols-2">
                <x-admin.input name="name" label="Nama Mitra" :value="$partner->name" required />
                <x-admin.input name="url" label="Situs Web" type="url" :value="$partner->url" help="Opsional, URL lengkap dengan https://" />
                <x-admin.image-input name="logo" label="Logo" :current="$partner->logo_url" aspect="aspect-square" class="md:col-span-2" help="PNG transparan disarankan. Maksimal 4 MB." />
                <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$partner->sort_order ?? 0" />
                <x-admin.toggle name="is_active" label="Tampilkan di website" :checked="$partner->is_active" class="self-end" />
            </div>
        </x-admin.card>
        <div class="flex justify-end gap-2">
            <x-admin.button :href="route('admin.partners.index')" variant="secondary">Batal</x-admin.button>
            <x-admin.button icon="check">Simpan</x-admin.button>
        </div>
    </form>
</x-layouts.admin>
