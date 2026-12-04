<x-layouts.admin title="Kategori Artikel">
    <x-admin.page-header title="Kategori Artikel">
        <x-slot:actions>
            <x-admin.button :href="route('admin.posts.index')" variant="secondary" icon="arrow-left">Kembali ke Artikel</x-admin.button>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        <x-admin.card title="Tambah Kategori">
            <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
                @csrf
                <x-admin.input name="name" label="Nama Kategori" required />
                <x-admin.button icon="plus">Tambah</x-admin.button>
            </form>
        </x-admin.card>

        <div class="lg:col-span-2">
            <div class="overflow-hidden rounded-2xl border border-earth-200/70 bg-white shadow-xs">
                <ul class="divide-y divide-earth-100">
                    @forelse ($categories as $category)
                        <li x-data="{ editing: false }" class="px-5 py-3">
                            <div x-show="! editing" class="flex items-center gap-3">
                                <span class="flex-1 font-semibold text-forest-900">{{ $category->name }} <span class="text-sm font-normal text-earth-500">· {{ $category->posts_count }} artikel</span></span>
                                <button type="button" @click="editing = true" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-sm font-medium text-forest-700 hover:bg-forest-50"><x-icon name="edit" class="size-4" /> Ubah</button>
                                <x-admin.delete-button :action="route('admin.categories.destroy', $category)" confirm="Hapus kategori ini? Artikel di dalamnya tidak ikut terhapus." />
                            </div>
                            <form x-cloak x-show="editing" method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $category->name }}" required class="flex-1 rounded-lg border border-earth-200 px-3 py-2 text-sm focus:border-forest-500 focus:outline-none">
                                <x-admin.button>Simpan</x-admin.button>
                                <x-admin.button type="button" variant="secondary" x-on:click="editing = false">Batal</x-admin.button>
                            </form>
                        </li>
                    @empty
                        <li class="px-5 py-6 text-sm text-earth-600">Belum ada kategori.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-layouts.admin>
