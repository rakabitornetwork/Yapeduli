<x-layouts.admin title="Ubah Foto">
    <x-admin.page-header title="Ubah Foto Galeri" />

    <form method="POST" action="{{ route('admin.gallery.update', $item) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        <x-admin.card>
            <div class="grid gap-5 md:grid-cols-2">
                <x-admin.image-input name="image" label="Foto" :current="$item->image_url" :removable="false" help="Unggah foto baru untuk mengganti. Maksimal 6 MB." class="md:col-span-2" />
                <x-admin.input name="title" label="Judul" :value="$item->title" />
                <x-admin.input name="category" label="Kategori Kegiatan" :value="$item->category" list="gallery-categories" />
                <x-admin.textarea name="caption" label="Keterangan" :value="$item->caption" rows="2" class="md:col-span-2" />
                <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$item->sort_order" />
                <x-admin.toggle name="is_active" label="Tampilkan di website" :checked="$item->is_active" class="self-end" />
            </div>
            <datalist id="gallery-categories">
                @foreach ($categories as $category)
                    <option value="{{ $category }}">
                @endforeach
            </datalist>
        </x-admin.card>
        <div class="flex justify-end gap-2">
            <x-admin.button :href="route('admin.gallery.index')" variant="secondary">Batal</x-admin.button>
            <x-admin.button icon="check">Simpan</x-admin.button>
        </div>
    </form>
</x-layouts.admin>
