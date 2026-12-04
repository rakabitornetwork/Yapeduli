@props(['title' => 'Dashboard'])
@php
    $menu = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'dashboard'],
        ['heading' => 'Konten Landing Page'],
        ['label' => 'Pengaturan Umum', 'route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'icon' => 'settings'],
        ['label' => 'Hero & Tentang Kami', 'route' => 'admin.landing.edit', 'match' => 'admin.landing.*', 'icon' => 'layout'],
        ['label' => 'Statistik Dampak', 'route' => 'admin.statistics.index', 'match' => 'admin.statistics.*', 'icon' => 'chart'],
        ['label' => 'Program Kerja', 'route' => 'admin.programs.index', 'match' => 'admin.programs.*', 'icon' => 'sprout'],
        ['heading' => 'Publikasi'],
        ['label' => 'Berita & Artikel', 'route' => 'admin.posts.index', 'match' => 'admin.posts.*', 'icon' => 'newspaper'],
        ['label' => 'Kategori', 'route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'icon' => 'folder'],
        ['label' => 'Galeri Foto', 'route' => 'admin.gallery.index', 'match' => 'admin.gallery.*', 'icon' => 'image'],
        ['heading' => 'Organisasi'],
        ['label' => 'Pengurus', 'route' => 'admin.team-members.index', 'match' => 'admin.team-members.*', 'icon' => 'users'],
        ['label' => 'Mitra', 'route' => 'admin.partners.index', 'match' => 'admin.partners.*', 'icon' => 'handshake'],
        ['label' => 'Pesan Masuk', 'route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'icon' => 'inbox', 'badge' => $unreadMessagesCount],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} · Admin {{ $site['short_name'] ?? $site['name'] }}</title>
    @if ($site['favicon_url'])
        <link rel="icon" href="{{ $site['favicon_url'] }}">
    @endif
    @include('partials.theme')
    @stack('head')
</head>
<body class="min-h-screen bg-earth-50 font-sans text-earth-900 antialiased" x-data="{ sidebarOpen: false }">
    <div x-cloak x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-30 bg-forest-950/50 lg:hidden" @click="sidebarOpen = false"></div>

    <aside class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-forest-900 text-forest-50 transition-transform lg:translate-x-0"
           :class="{ 'translate-x-0': sidebarOpen }">
        <a href="{{ route('admin.dashboard') }}" class="flex h-20 shrink-0 items-center gap-3 border-b border-white/10 px-6">
            @if ($site['logo_url'])
                <img src="{{ $site['logo_url'] }}" alt="" class="size-10 rounded-full bg-white">
            @else
                <span class="grid size-10 place-items-center rounded-full bg-forest-600"><x-icon name="leaf" /></span>
            @endif
            <span class="leading-tight">
                <span class="block text-sm font-bold">{{ $site['short_name'] ?? $site['name'] }}</span>
                <span class="block text-xs text-forest-300">Panel Admin CMS</span>
            </span>
        </a>

        <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-5 text-sm">
            @foreach ($menu as $item)
                @isset($item['heading'])
                    <p class="px-3 pt-4 pb-1 text-[11px] font-semibold tracking-wider text-forest-400 uppercase">{{ $item['heading'] }}</p>
                @else
                    @php $isActive = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       @class([
                           'flex items-center gap-3 rounded-lg px-3 py-2 font-medium transition',
                           'bg-white/10 text-white' => $isActive,
                           'text-forest-200 hover:bg-white/5 hover:text-white' => ! $isActive,
                       ])>
                        <x-icon :name="$item['icon']" class="size-4.5" />
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @if (! empty($item['badge']))
                            <span class="rounded-full bg-sun-400 px-2 py-0.5 text-xs font-bold text-forest-950">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endisset
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-4">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-forest-200 hover:bg-white/5 hover:text-white">
                <x-icon name="globe" class="size-4.5" /> Lihat Website
            </a>
        </div>
    </aside>

    <div class="lg:pl-72">
        <header class="sticky top-0 z-20 flex h-20 items-center gap-4 border-b border-earth-200/70 bg-white/80 px-4 backdrop-blur sm:px-8">
            <button type="button" class="rounded-lg p-2 text-forest-800 hover:bg-forest-50 lg:hidden" @click="sidebarOpen = true" aria-label="Buka menu">
                <x-icon name="menu" />
            </button>
            <h1 class="flex-1 truncate text-lg font-semibold text-forest-900">{{ $title }}</h1>
            <div class="hidden text-right text-sm sm:block">
                <p class="font-semibold text-forest-900">{{ auth()->user()->name }}</p>
                <p class="text-xs text-earth-600">{{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 rounded-lg border border-earth-200 px-3 py-2 text-sm font-medium text-earth-700 hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                    <x-icon name="logout" class="size-4" /> <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-8">
            @if (session('status'))
                <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 flex items-start gap-3 rounded-xl border border-forest-200 bg-forest-50 px-4 py-3 text-sm text-forest-800">
                    <x-icon name="check" class="mt-0.5 size-4" />
                    <p class="flex-1">{{ session('status') }}</p>
                    <button type="button" @click="show = false" aria-label="Tutup"><x-icon name="close" class="size-4" /></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-semibold">Periksa kembali isian Anda:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    @stack('scripts')
</body>
</html>
