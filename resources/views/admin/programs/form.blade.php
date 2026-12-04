<x-layouts.admin :title="$program->exists ? 'Ubah Program' : 'Tambah Program'">
    <x-admin.page-header :title="$program->exists ? 'Ubah Program' : 'Tambah Program'" />

    <form method="POST" action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($program->exists) @method('PUT') @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <x-admin.card>
                    <div class="grid gap-5">
                        <x-admin.input name="title" label="Judul Program" :value="$program->title" required />
                        <x-admin.input name="slug" label="Slug URL" :value="$program->slug" help="Kosongkan untuk dibuat otomatis dari judul." />
                        <x-admin.textarea name="summary" label="Ringkasan" :value="$program->summary" rows="3" help="Tampil pada kartu program di halaman utama." />
                        <x-admin.rich-editor name="content" label="Konten Lengkap" :value="$program->content" />
                    </div>
                </x-admin.card>
            </div>
            <div class="space-y-6">
                <x-admin.card title="Publikasi">
                    <div class="space-y-5">
                        <x-admin.toggle name="is_active" label="Aktif / tampil di website" :checked="$program->is_active" />
                        <x-admin.input name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$program->sort_order ?? 0" />
                    </div>
                </x-admin.card>
                <x-admin.card title="Visual">
                    <div class="space-y-5">
                        <x-admin.image-input name="image" label="Gambar Utama" :current="$program->image_url" />
                        <x-admin.icon-picker :value="$program->icon ?: 'leaf'" label="Ikon (dipakai bila tanpa gambar)" />
                    </div>
                </x-admin.card>
                <div class="flex justify-end gap-2">
                    <x-admin.button :href="route('admin.programs.index')" variant="secondary">Batal</x-admin.button>
                    <x-admin.button icon="check">Simpan</x-admin.button>
                </div>
            </div>
        </div>
    </form>
</x-layouts.admin>
