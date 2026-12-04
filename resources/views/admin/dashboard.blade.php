<x-layouts.admin title="Dashboard">
    <x-admin.page-header title="Selamat datang, {{ auth()->user()->name }}" description="Ringkasan konten website yayasan." />

    @php
        $cards = [
            ['label' => 'Program Kerja', 'value' => $counts['programs'], 'icon' => 'sprout', 'route' => 'admin.programs.index'],
            ['label' => 'Artikel Terbit', 'value' => $counts['published_posts'], 'icon' => 'newspaper', 'route' => 'admin.posts.index', 'note' => $counts['draft_posts'].' draft'],
            ['label' => 'Foto Galeri', 'value' => $counts['gallery'], 'icon' => 'image', 'route' => 'admin.gallery.index'],
            ['label' => 'Pengurus', 'value' => $counts['team'], 'icon' => 'users', 'route' => 'admin.team-members.index'],
            ['label' => 'Mitra', 'value' => $counts['partners'], 'icon' => 'handshake', 'route' => 'admin.partners.index'],
            ['label' => 'Pesan Belum Dibaca', 'value' => $counts['unread_messages'], 'icon' => 'inbox', 'route' => 'admin.messages.index'],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($cards as $card)
            <a href="{{ route($card['route']) }}" class="group flex items-center gap-4 rounded-2xl border border-earth-200/70 bg-white p-5 shadow-xs transition hover:border-forest-300 hover:shadow">
                <span class="grid size-12 place-items-center rounded-xl bg-forest-50 text-forest-700 group-hover:bg-forest-600 group-hover:text-white"><x-icon :name="$card['icon']" class="size-6" /></span>
                <span>
                    <span class="block text-2xl font-bold text-forest-900">{{ $card['value'] }}</span>
                    <span class="block text-sm text-earth-600">{{ $card['label'] }} @isset($card['note'])<span class="text-earth-400">· {{ $card['note'] }}</span>@endisset</span>
                </span>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <x-admin.card title="Pesan Terbaru">
            @forelse ($latestMessages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="-mx-2 flex items-start gap-3 rounded-lg px-2 py-2.5 hover:bg-earth-50">
                    <span @class(['mt-1.5 size-2 shrink-0 rounded-full', 'bg-sun-500' => ! $message->read_at, 'bg-earth-200' => $message->read_at])></span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold text-forest-900">{{ $message->name }} <span class="font-normal text-earth-500">· {{ $message->subject ?: 'Tanpa subjek' }}</span></span>
                        <span class="block truncate text-sm text-earth-600">{{ $message->message }}</span>
                    </span>
                    <span class="text-xs whitespace-nowrap text-earth-500">{{ $message->created_at->diffForHumans() }}</span>
                </a>
            @empty
                <p class="text-sm text-earth-600">Belum ada pesan masuk.</p>
            @endforelse
        </x-admin.card>

        <x-admin.card title="Artikel Terbaru">
            @forelse ($latestPosts as $post)
                <a href="{{ route('admin.posts.edit', $post) }}" class="-mx-2 flex items-center gap-3 rounded-lg px-2 py-2.5 hover:bg-earth-50">
                    <span class="min-w-0 flex-1 truncate text-sm font-semibold text-forest-900">{{ $post->title }}</span>
                    <x-admin.status-badge :active="$post->status === \App\Enums\PostStatus::Published" on="Published" off="Draft" />
                </a>
            @empty
                <p class="text-sm text-earth-600">Belum ada artikel. <a href="{{ route('admin.posts.create') }}" class="font-semibold text-forest-700 underline">Tulis artikel pertama</a>.</p>
            @endforelse
        </x-admin.card>
    </div>
</x-layouts.admin>
