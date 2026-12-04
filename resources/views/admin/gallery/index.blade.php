<x-layouts.admin title="Galeri Foto">
    <x-admin.page-header title="Galeri Dokumentasi" description="Unggah beberapa foto sekaligus. Section Galeri tampil otomatis bila ada foto aktif." />

    <x-admin.card title="Unggah Foto" class="mb-6">
        <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" x-data="{ previews: [] }" class="space-y-5">
            @csrf
            <label class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-earth-300 bg-earth-50 px-6 py-8 text-center hover:border-forest-400 hover:bg-forest-50/50">
                <x-icon name="upload" class="size-8 text-forest-600" />
                <span class="text-sm font-semibold text-forest-900">Pilih foto (bisa lebih dari satu)</span>
                <span class="text-xs text-earth-600">JPG, PNG, WEBP · maks. 6 MB per foto · maks. 20 foto sekali unggah</span>
                <input type="file" name="images[]" multiple required accept="image/jpeg,image/png,image/webp" class="sr-only"
                       @change="previews = Array.from($event.target.files).map(file => URL.createObjectURL(file))">
            </label>
            <div x-show="previews.length" x-cloak class="grid grid-cols-4 gap-2 sm:grid-cols-8">
                <template x-for="src in previews" :key="src"><img :src="src" alt="" class="aspect-square w-full rounded-lg object-cover"></template>
            </div>
            <div class="grid gap-5 md:grid-cols-3">
                <x-admin.input name="title" label="Judul (opsional)" />
                <x-admin.input name="category" label="Kategori Kegiatan" list="gallery-categories" help="Contoh: Penghijauan, Bersih Pantai" />
                <x-admin.input name="caption" label="Keterangan Singkat" />
            </div>
            <datalist id="gallery-categories">
                @foreach ($categories as $category)
                    <option value="{{ $category }}">
                @endforeach
            </datalist>
            <x-admin.button icon="upload">Unggah</x-admin.button>
        </form>
    </x-admin.card>

    @if ($categories)
        <div class="mb-4 flex flex-wrap gap-2 text-sm">
            <a href="{{ route('admin.gallery.index') }}" @class(['rounded-full px-3 py-1 font-medium', 'bg-forest-700 text-white' => $activeCategory === '', 'bg-white text-forest-800 ring-1 ring-earth-200' => $activeCategory !== ''])>Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('admin.gallery.index', ['category' => $category]) }}" @class(['rounded-full px-3 py-1 font-medium', 'bg-forest-700 text-white' => $activeCategory === $category, 'bg-white text-forest-800 ring-1 ring-earth-200' => $activeCategory !== $category])>{{ $category }}</a>
            @endforeach
        </div>
    @endif

    @if ($items->isEmpty())
        <x-admin.empty-state icon="image" title="Belum ada foto" description="Unggah foto dokumentasi kegiatan lapangan yayasan." />
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($items as $item)
                <figure class="group overflow-hidden rounded-xl border border-earth-200/70 bg-white shadow-xs">
                    <div class="relative aspect-[4/3]">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="size-full object-cover" loading="lazy">
                        @unless ($item->is_active)
                            <span class="absolute top-2 left-2 rounded-full bg-earth-900/70 px-2 py-0.5 text-xs text-white">Disembunyikan</span>
                        @endunless
                    </div>
                    <figcaption class="p-3">
                        <p class="truncate text-sm font-semibold text-forest-900">{{ $item->title ?: 'Tanpa judul' }}</p>
                        <p class="truncate text-xs text-earth-600">{{ $item->category ?: 'Tanpa kategori' }}</p>
                        <div class="mt-2 flex justify-end gap-1">
                            <x-admin.edit-link :href="route('admin.gallery.edit', $item)" />
                            <x-admin.delete-button :action="route('admin.gallery.destroy', $item)" confirm="Hapus foto ini?" />
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
        <div class="mt-4">{{ $items->links() }}</div>
    @endif
</x-layouts.admin>
