<x-layouts.admin title="Dashboard">
    <x-admin.page-header title="Selamat datang, {{ auth()->user()->name }}" description="Ringkasan konten website yayasan." />

    @php
        $cards = [
            ['label' => 'Program Kerja', 'value' => $counts['programs'], 'icon' => 'sprout', 'route' => 'admin.programs.index', 'tone' => 'from-forest-500 to-forest-800 shadow-forest-800/25'],
            ['label' => 'Artikel Terbit', 'value' => $counts['published_posts'], 'icon' => 'newspaper', 'route' => 'admin.posts.index', 'note' => $counts['draft_posts'].' draft', 'tone' => 'from-sea-400 to-[#0f6f7e] shadow-sea-500/25'],
            ['label' => 'Foto Galeri', 'value' => $counts['gallery'], 'icon' => 'image', 'route' => 'admin.gallery.index', 'tone' => 'from-sun-400 to-[#c9780f] shadow-sun-500/25'],
            ['label' => 'Pengurus', 'value' => $counts['team'], 'icon' => 'users', 'route' => 'admin.team-members.index', 'tone' => 'from-earth-500 to-earth-800 shadow-earth-700/25'],
            ['label' => 'Mitra', 'value' => $counts['partners'], 'icon' => 'handshake', 'route' => 'admin.partners.index', 'tone' => 'from-[#7c6fd6] to-[#4a3fa8] shadow-[#4a3fa8]/25'],
            ['label' => 'Pesan Belum Dibaca', 'value' => $counts['unread_messages'], 'icon' => 'inbox', 'route' => 'admin.messages.index', 'tone' => 'from-[#ea6a5a] to-[#b43a2c] shadow-[#b43a2c]/25'],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($cards as $card)
            <a href="{{ route($card['route']) }}" class="group relative flex items-center gap-4 overflow-hidden rounded-2xl bg-gradient-to-br {{ $card['tone'] }} p-5 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <x-icon :name="$card['icon']" class="pointer-events-none absolute -right-4 -bottom-5 size-28 rotate-12 text-white/10 transition duration-500 group-hover:scale-110 group-hover:text-white/15" />
                <span class="relative grid size-12 shrink-0 place-items-center rounded-xl bg-white/20 ring-1 ring-white/30 backdrop-blur-sm"><x-icon :name="$card['icon']" class="size-6" /></span>
                <span class="relative">
                    <span class="block text-3xl leading-none font-bold">{{ $card['value'] }}</span>
                    <span class="mt-1 block text-sm font-medium text-white/90">{{ $card['label'] }} @isset($card['note'])<span class="text-white/70">· {{ $card['note'] }}</span>@endisset</span>
                </span>
            </a>
        @endforeach
    </div>

    <section aria-labelledby="aksi-cepat" class="relative mt-6 overflow-hidden rounded-2xl bg-gradient-to-br from-forest-800 via-forest-900 to-forest-950 p-5 text-white shadow-lg shadow-forest-900/20 ring-1 ring-sun-400/30 sm:p-6">
        <div class="pointer-events-none absolute -top-16 -right-10 size-48 rounded-full bg-sun-400/15 blur-3xl"></div>
        <x-icon name="newspaper" class="pointer-events-none absolute -right-3 -bottom-6 size-32 rotate-12 text-white/[0.06]" />
        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-sun-300 to-sun-500 text-forest-950 shadow-md shadow-sun-500/25"><x-icon name="edit" class="size-6" /></span>
                <div>
                    <p id="aksi-cepat" class="text-xs font-bold tracking-[0.2em] text-sun-300 uppercase">Aksi Cepat</p>
                    <p class="mt-1 text-lg font-semibold">Bagikan kabar terbaru yayasan</p>
                    <p class="text-sm text-forest-200">Tulis berita, artikel, atau laporan kegiatan baru.</p>
                </div>
            </div>
            <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-sun-300 to-sun-500 px-6 py-3 text-sm font-bold text-forest-950 shadow-lg shadow-sun-500/20 transition hover:-translate-y-0.5 hover:shadow-xl">
                <x-icon name="plus" class="size-4" /> Tulis Artikel Baru
            </a>
        </div>
    </section>

    <x-admin.card title="Statistik Pengunjung" description="Kunjungan ke landing page" class="mt-8 min-w-0">
        <x-admin.visit-summary :summary="$visitorSummary" />
        <x-admin.visit-chart :daily="$dailyVisitors" class="mt-6" />
        <a href="{{ route('admin.visits.index') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-forest-700 hover:underline">
            Lihat rincian IP, OS, dan browser <x-icon name="arrow-right" class="size-4" />
        </a>
    </x-admin.card>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <x-admin.card title="Pesan Terbaru" class="min-w-0">
            @forelse ($latestMessages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="-mx-2 flex min-w-0 items-start gap-3 rounded-lg px-2 py-2.5 hover:bg-earth-50">
                    <span @class(['mt-1.5 size-2 shrink-0 rounded-full', 'bg-sun-500' => ! $message->read_at, 'bg-earth-200' => $message->read_at])></span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold text-forest-900">{{ $message->name }} <span class="font-normal text-earth-500">· {{ $message->subject ?: 'Tanpa subjek' }}</span></span>
                        <span class="block truncate text-sm text-earth-600">{{ $message->message }}</span>
                    </span>
                    <span class="shrink-0 text-xs whitespace-nowrap text-earth-500">{{ $message->created_at->diffForHumans() }}</span>
                </a>
            @empty
                <p class="text-sm text-earth-600">Belum ada pesan masuk.</p>
            @endforelse
        </x-admin.card>

        <x-admin.card title="Artikel Terbaru" class="min-w-0">
            @forelse ($latestPosts as $post)
                <a href="{{ route('admin.posts.edit', $post) }}" class="-mx-2 flex min-w-0 items-center gap-3 rounded-lg px-2 py-2.5 hover:bg-earth-50">
                    <span class="min-w-0 flex-1 truncate text-sm font-semibold text-forest-900">{{ $post->title }}</span>
                    <x-admin.status-badge :active="$post->status === \App\Enums\PostStatus::Published" on="Published" off="Draft" />
                </a>
            @empty
                <p class="text-sm text-earth-600">Belum ada artikel. <a href="{{ route('admin.posts.create') }}" class="font-semibold text-forest-700 underline">Tulis artikel pertama</a>.</p>
            @endforelse
        </x-admin.card>
    </div>
</x-layouts.admin>
