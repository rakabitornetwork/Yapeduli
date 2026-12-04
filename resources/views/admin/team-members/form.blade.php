<x-layouts.admin :title="$member->exists ? 'Ubah Pengurus' : 'Tambah Pengurus'">
    <x-admin.page-header :title="$member->exists ? 'Ubah Pengurus' : 'Tambah Pengurus'" />

    <form method="POST" action="{{ $member->exists ? route('admin.team-members.update', $member) : route('admin.team-members.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($member->exists) @method('PUT') @endif
        <x-admin.card>
            <div class="grid gap-5 md:grid-cols-2">
                <x-admin.input name="name" label="Nama Lengkap" :value="$member->name" required />
                <x-admin.input name="position" label="Jabatan" :value="$member->position" required />
                <x-admin.select name="group" label="Kelompok Organ" :options="\App\Models\TeamMember::GROUPS" :value="$member->group" required />
                <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$member->sort_order ?? 0" />
                <x-admin.textarea name="bio" label="Profil / Tugas Singkat" :value="$member->bio" rows="3" class="md:col-span-2" />
                <x-admin.image-input name="photo" label="Foto" :current="$member->photo_url" aspect="aspect-square" class="md:col-span-2" />
                <x-admin.toggle name="is_active" label="Tampilkan di website" :checked="$member->is_active" />
            </div>
        </x-admin.card>
        <div class="flex justify-end gap-2">
            <x-admin.button :href="route('admin.team-members.index')" variant="secondary">Batal</x-admin.button>
            <x-admin.button icon="check">Simpan</x-admin.button>
        </div>
    </form>
</x-layouts.admin>
