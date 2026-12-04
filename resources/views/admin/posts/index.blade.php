<x-layouts.admin title="Berita & Artikel">
    <x-admin.page-header title="Berita, Artikel & Laporan Kegiatan">
        <x-slot:actions>
            <x-admin.button :href="route('admin.categories.index')" variant="secondary" icon="folder">Kategori</x-admin.button>
            <x-admin.button :href="route('admin.posts.create')" icon="plus">Tulis Artikel</x-admin.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="GET" class="mb-4 flex flex-col gap-2 sm:flex-row">
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari judul..." class="flex-1 rounded-lg border border-earth-200 bg-white px-3 py-2 text-sm focus:border-forest-500 focus:outline-none">
        <select name="status" class="rounded-lg border border-earth-200 bg-white px-3 py-2 text-sm">
            <option value="">Semua status</option>
            @foreach (\App\Enums\PostStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <x-admin.button variant="secondary">Filter</x-admin.button>
    </form>

    @if ($posts->isEmpty())
        <x-admin.empty-state icon="newspaper" title="Belum ada artikel" description="Section Berita di halaman utama otomatis tampil setelah ada artikel berstatus Published.">
            <x-admin.button :href="route('admin.posts.create')" icon="plus">Tulis Artikel</x-admin.button>
        </x-admin.empty-state>
    @else
        <div class="overflow-hidden rounded-2xl border border-earth-200/70 bg-white shadow-xs">
            <table class="w-full text-left text-sm">
                <thead class="bg-earth-50 text-xs tracking-wide text-earth-600 uppercase">
                    <tr><th class="px-5 py-3">Judul</th><th class="hidden px-5 py-3 md:table-cell">Kategori</th><th class="hidden px-5 py-3 md:table-cell">Tanggal</th><th class="px-5 py-3">Status</th><th class="px-5 py-3"></th></tr>
                </thead>
                <tbody class="divide-y divide-earth-100">
                    @foreach ($posts as $post)
                        <tr>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($post->cover_image_url)
                                        <img src="{{ $post->cover_image_url }}" alt="" class="h-10 w-14 rounded-md object-cover">
                                    @endif
                                    <span class="font-semibold text-forest-900">{{ $post->title }}</span>
                                </div>
                            </td>
                            <td class="hidden px-5 py-3 text-earth-700 md:table-cell">{{ $post->category?->name ?? '—' }}</td>
                            <td class="hidden px-5 py-3 whitespace-nowrap text-earth-700 md:table-cell">{{ $post->published_at?->translatedFormat('d M Y') ?? '—' }}</td>
                            <td class="px-5 py-3"><x-admin.status-badge :active="$post->status === \App\Enums\PostStatus::Published" on="Published" off="Draft" /></td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-1">
                                    @if ($post->isPublished())
                                        <a href="{{ route('posts.show', $post) }}" target="_blank" class="rounded-lg px-2.5 py-1.5 text-earth-600 hover:bg-earth-50" title="Lihat"><x-icon name="eye" class="size-4" /></a>
                                    @endif
                                    <x-admin.edit-link :href="route('admin.posts.edit', $post)" />
                                    <x-admin.delete-button :action="route('admin.posts.destroy', $post)" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $posts->links() }}</div>
    @endif
</x-layouts.admin>
