<x-layouts.admin :title="$post->exists ? 'Ubah Artikel' : 'Tulis Artikel'">
    <x-admin.page-header :title="$post->exists ? 'Ubah Artikel' : 'Tulis Artikel'" />

    <form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($post->exists) @method('PUT') @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <x-admin.card>
                    <div class="grid gap-5">
                        <x-admin.input name="title" label="Judul" :value="$post->title" required />
                        <x-admin.input name="slug" label="Slug URL" :value="$post->slug" help="Kosongkan untuk dibuat otomatis dari judul." />
                        <x-admin.textarea name="excerpt" label="Ringkasan" :value="$post->excerpt" rows="3" help="Opsional. Bila kosong, diambil dari awal konten." />
                        <x-admin.rich-editor name="content" label="Isi Artikel" :value="$post->content" />
                    </div>
                </x-admin.card>
            </div>
            <div class="space-y-6">
                <x-admin.card title="Publikasi">
                    <div class="space-y-5">
                        <x-admin.select name="status" label="Status" :options="collect(\App\Enums\PostStatus::cases())->mapWithKeys(fn ($status) => [$status->value => $status->label()])" :value="$post->status?->value" required />
                        <x-admin.input name="published_at" label="Tanggal Publikasi" type="datetime-local" :value="$post->published_at?->format('Y-m-d\TH:i')" help="Tanggal di masa depan = terjadwal." />
                    </div>
                </x-admin.card>
                <x-admin.card title="Klasifikasi">
                    <div class="space-y-5">
                        <x-admin.select name="category_id" label="Kategori" :options="$categories->pluck('name', 'id')" :value="$post->category_id" placeholder="— Tanpa kategori —" />
                        <x-admin.input name="tags" label="Tag" :value="implode(', ', $post->tags ?? [])" help="Pisahkan dengan koma, misalnya: penghijauan, indramayu" />
                    </div>
                </x-admin.card>
                <x-admin.card title="Gambar Sampul">
                    <x-admin.image-input name="cover_image" label="Cover" :current="$post->cover_image_url" />
                </x-admin.card>
                <div class="flex justify-end gap-2">
                    <x-admin.button :href="route('admin.posts.index')" variant="secondary">Batal</x-admin.button>
                    <x-admin.button icon="check">Simpan</x-admin.button>
                </div>
            </div>
        </div>
    </form>
</x-layouts.admin>
