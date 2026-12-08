@props(['title' => null, 'description' => null, 'image' => null, 'transparentNav' => false])

@php
    $pageTitle = $title ? $title.' · '.$site['name'] : $site['name'].($site['tagline'] ? ' — '.$site['tagline'] : '');
    $pageDescription = $description ?: $site['meta_description'];
    $pageImage = $image ?: $site['logo_url'];
    $isHome = request()->routeIs('home');
    $anchorUrl = fn (string $anchor): string => $isHome ? '#'.$anchor : route('home').'#'.$anchor;
    $hasContactSection = collect($site['navigation'])->contains('anchor', 'kontak');
    $ctaUrl = $site['whatsapp_url'] ?? ($hasContactSection ? $anchorUrl('kontak') : null);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    @if ($pageDescription)
        <meta name="description" content="{{ $pageDescription }}">
    @endif
    @if ($site['meta_keywords'])
        <meta name="keywords" content="{{ $site['meta_keywords'] }}">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:title" content="{{ $title ?? $site['name'] }}">
    @if ($pageDescription)
        <meta property="og:description" content="{{ $pageDescription }}">
    @endif
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($pageImage)
        <meta property="og:image" content="{{ $pageImage }}">
    @endif
    <meta name="theme-color" content="#1f432a">
    @if ($site['favicon_url'])
        <link rel="icon" href="{{ $site['favicon_url'] }}">
        <link rel="apple-touch-icon" href="{{ $site['logo_url'] ?? $site['favicon_url'] }}">
    @endif
    @include('partials.theme')
    @include('partials.motion')
    @stack('head')
</head>
<body class="overflow-x-clip bg-earth-50 font-sans text-earth-900 antialiased">
    <header x-data="{ open: false, scrolled: false, solid: @js(! $transparentNav) }"
            x-init="scrolled = window.scrollY > 24"
            @scroll.window="scrolled = window.scrollY > 24"
            @resize.window="if (window.innerWidth >= 1024) open = false"
            @keydown.escape.window="open = false"
            x-effect="document.documentElement.classList.toggle('overflow-hidden', open)"
            class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
            :class="open ? 'bg-white/95 shadow-sm' : ((scrolled || solid) ? 'border-b border-white/40 bg-white/65 shadow-sm shadow-forest-950/5 backdrop-blur-lg backdrop-saturate-150' : 'border-b border-transparent bg-transparent')">
        <nav class="anim-drop mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:h-18 sm:px-6 lg:px-8" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="flex min-w-0 flex-1 items-center gap-2.5 sm:gap-3 lg:flex-none">
                @if ($site['logo_url'])
                    <img src="{{ $site['logo_url'] }}" alt="Logo {{ $site['name'] }}" width="44" height="44" class="size-10 shrink-0 rounded-full bg-white shadow-sm ring-2 ring-white/70 sm:size-11">
                @endif
                <span class="min-w-0 leading-tight transition-colors" :class="(scrolled || open || solid) ? 'text-forest-900' : 'text-white'">
                    <span class="block truncate text-[15px] font-extrabold tracking-tight sm:text-base">{{ $site['short_name'] ?? $site['name'] }}</span>
                    @if ($site['short_name'])
                        <span class="block truncate text-[10.5px] font-medium opacity-75 sm:text-[11px]">{{ $site['name'] }}</span>
                    @endif
                </span>
            </a>

            <div class="hidden items-center gap-1 lg:ml-auto lg:flex">
                @foreach ($site['navigation'] as $item)
                    <a href="{{ $anchorUrl($item['anchor']) }}" class="rounded-full px-3 py-2 text-sm font-semibold transition"
                       :class="(scrolled || solid) ? 'text-forest-800 hover:bg-forest-50' : 'text-white/90 hover:bg-white/10 hover:text-white'">{{ $item['label'] }}</a>
                @endforeach
            </div>

            <div class="ml-auto flex shrink-0 items-center gap-2 lg:ml-2">
                @if ($ctaUrl)
                    <a href="{{ $ctaUrl }}" @if ($site['whatsapp_url']) target="_blank" rel="noopener" @endif
                       class="hidden items-center gap-2 rounded-full bg-sun-400 px-5 py-2.5 text-sm font-bold text-forest-950 shadow-sm transition hover:bg-sun-300 sm:inline-flex">
                        <x-icon :name="$site['whatsapp_url'] ? 'whatsapp' : 'mail'" class="size-4" /> Hubungi Kami
                    </a>
                @endif

                @if ($site['navigation'] || $ctaUrl)
                    <button type="button" @click="open = ! open"
                            class="grid size-11 place-items-center rounded-full ring-1 transition lg:hidden"
                            :class="(scrolled || open || solid) ? 'bg-forest-50 text-forest-900 ring-forest-100 hover:bg-forest-100' : 'bg-white/10 text-white ring-white/25 hover:bg-white/20'"
                            :aria-expanded="open.toString()" aria-controls="mobile-menu" :aria-label="open ? 'Tutup menu' : 'Buka menu'">
                        <x-icon name="menu" x-show="! open" class="size-5.5" />
                        <x-icon name="close" x-show="open" x-cloak class="size-5.5" />
                    </button>
                @endif
            </div>
        </nav>

        <div x-cloak x-show="open" x-transition.opacity class="fixed inset-x-0 top-16 bottom-0 bg-forest-950/40 backdrop-blur-[2px] sm:top-18 lg:hidden" @click="open = false" aria-hidden="true"></div>

        <div id="mobile-menu" x-cloak x-show="open"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 -translate-y-2"
             class="absolute inset-x-0 top-full max-h-[calc(100dvh-4rem)] overflow-y-auto rounded-b-3xl border-t border-earth-100 bg-white px-4 pt-3 pb-6 shadow-xl sm:px-6 lg:hidden">
            <nav class="grid gap-1" aria-label="Menu seluler">
                @foreach ($site['navigation'] as $item)
                    <a href="{{ $anchorUrl($item['anchor']) }}" @click="open = false" class="flex items-center justify-between rounded-2xl px-4 py-3.5 text-base font-semibold text-forest-900 transition hover:bg-forest-50 active:bg-forest-100">
                        {{ $item['label'] }}
                        <x-icon name="chevron-right" class="size-4 text-earth-400" />
                    </a>
                @endforeach
            </nav>
            @if ($ctaUrl)
                <a href="{{ $ctaUrl }}" @if ($site['whatsapp_url']) target="_blank" rel="noopener" @endif class="mt-4 flex items-center justify-center gap-2 rounded-full bg-sun-400 px-5 py-3.5 text-sm font-bold text-forest-950 shadow-sm">
                    <x-icon :name="$site['whatsapp_url'] ? 'whatsapp' : 'mail'" class="size-4" /> Hubungi Kami
                </a>
            @endif
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="relative overflow-hidden bg-forest-950 text-forest-100">
        <div class="pointer-events-none absolute -top-32 right-0 size-96 rounded-full bg-forest-700/20 blur-3xl"></div>
        <div class="relative mx-auto grid max-w-7xl gap-10 px-4 pt-14 pb-24 sm:px-6 sm:py-16 md:grid-cols-2 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-5">
                <div class="flex items-center gap-3">
                    @if ($site['logo_url'])
                        <img src="{{ $site['logo_url'] }}" alt="" class="size-14 rounded-full bg-white">
                    @endif
                    <div>
                        <p class="font-bold text-white">{{ $site['name'] }}</p>
                        @if ($site['short_name'])
                            <p class="text-sm text-forest-300">{{ $site['short_name'] }}</p>
                        @endif
                    </div>
                </div>
                @if ($site['footer_about'])
                    <p class="mt-5 max-w-md text-sm leading-relaxed text-forest-200">{{ $site['footer_about'] }}</p>
                @endif
                @if ($site['tagline'])
                    <p class="mt-5 font-display text-lg text-sun-300 italic">“{{ $site['tagline'] }}”</p>
                @endif
                @if ($site['socials'])
                    <div class="mt-6 flex gap-2">
                        @foreach ($site['socials'] as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}" class="grid size-10 place-items-center rounded-full bg-white/10 text-white transition hover:bg-sun-400 hover:text-forest-950">
                                <x-icon :name="$social['key']" class="size-4.5" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($site['navigation'])
                <div class="lg:col-span-2">
                    <p class="text-sm font-bold tracking-wider text-white uppercase">Jelajahi</p>
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach ($site['navigation'] as $item)
                            <li><a href="{{ $anchorUrl($item['anchor']) }}" class="text-forest-200 hover:text-white">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($site['address'] || $site['email'] || $site['phone'] || $site['bank'])
                <div class="space-y-6 lg:col-span-5">
                    @if ($site['address'] || $site['email'] || $site['phone'])
                        <div>
                            <p class="text-sm font-bold tracking-wider text-white uppercase">Sekretariat</p>
                            <ul class="mt-4 space-y-3 text-sm text-forest-200">
                                @if ($site['address'])
                                    <li class="flex gap-3"><x-icon name="map-pin" class="mt-0.5 size-4 text-sun-400" /> {{ $site['address'] }}</li>
                                @endif
                                @if ($site['email'])
                                    <li class="flex gap-3"><x-icon name="mail" class="mt-0.5 size-4 text-sun-400" /> <a href="mailto:{{ $site['email'] }}" class="[overflow-wrap:anywhere] hover:text-white">{{ $site['email'] }}</a></li>
                                @endif
                                @if ($site['phone'])
                                    <li class="flex gap-3"><x-icon name="phone" class="mt-0.5 size-4 text-sun-400" /> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site['phone']) }}" class="hover:text-white">{{ $site['phone'] }}</a></li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    @if (! empty($site['bank']['number']))
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-sm">
                            <p class="flex items-center gap-2 font-bold text-white"><x-icon name="bank" class="size-4 text-sun-400" /> Rekening Resmi Yayasan</p>
                            <p class="mt-2 text-forest-200">{{ $site['bank']['name'] ?? '' }} · <span class="font-semibold text-white">{{ $site['bank']['number'] }}</span></p>
                            @if (! empty($site['bank']['holder']))
                                <p class="text-forest-300">a.n. {{ $site['bank']['holder'] }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
        </div>
        {{ $footerExtra ?? '' }}
        <div class="relative border-t border-white/10">
            <p class="mx-auto max-w-7xl px-4 py-6 text-center text-xs leading-relaxed text-forest-300 sm:px-6 sm:text-sm lg:px-8">
                <span class="block sm:inline">&copy; {{ date('Y') }} {{ $site['name'] }}.</span>
                <span class="block sm:inline">Hak cipta dilindungi.</span>
            </p>
        </div>
    </footer>

    @if ($site['whatsapp_url'])
        <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp"
           class="fixed right-5 bottom-5 z-40 grid size-14 place-items-center rounded-full bg-[#25D366] text-white shadow-lg shadow-black/20 transition hover:scale-105">
            <x-icon name="whatsapp" class="size-7" />
        </a>
    @endif

    @stack('scripts')
</body>
</html>
