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
    @stack('head')
</head>
<body class="bg-earth-50 font-sans text-earth-900 antialiased">
    <header x-data="{ open: false, scrolled: false }"
            x-init="scrolled = window.scrollY > 24"
            @scroll.window="scrolled = window.scrollY > 24"
            class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
            :class="(scrolled || open || {{ $transparentNav ? 'false' : 'true' }}) ? 'bg-white/95 shadow-sm backdrop-blur' : 'bg-transparent'">
        <nav class="mx-auto flex h-18 max-w-7xl items-center gap-6 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
                @if ($site['logo_url'])
                    <img src="{{ $site['logo_url'] }}" alt="Logo {{ $site['name'] }}" class="size-11 shrink-0 rounded-full bg-white shadow-sm">
                @endif
                <span class="min-w-0 leading-tight transition-colors" :class="(scrolled || open || {{ $transparentNav ? 'false' : 'true' }}) ? 'text-forest-900' : 'text-white'">
                    <span class="block truncate text-sm font-extrabold tracking-tight sm:text-base">{{ $site['short_name'] ?? $site['name'] }}</span>
                    @if ($site['short_name'])
                        <span class="hidden truncate text-[11px] font-medium opacity-75 sm:block">{{ $site['name'] }}</span>
                    @endif
                </span>
            </a>

            <div class="ml-auto hidden items-center gap-1 lg:flex">
                @foreach ($site['navigation'] as $item)
                    <a href="{{ $anchorUrl($item['anchor']) }}" class="rounded-full px-3 py-2 text-sm font-semibold transition"
                       :class="(scrolled || {{ $transparentNav ? 'false' : 'true' }}) ? 'text-forest-800 hover:bg-forest-50' : 'text-white/90 hover:bg-white/10 hover:text-white'">{{ $item['label'] }}</a>
                @endforeach
            </div>

            @if ($ctaUrl)
                <a href="{{ $ctaUrl }}" @if ($site['whatsapp_url']) target="_blank" rel="noopener" @endif
                   class="ml-auto hidden items-center gap-2 rounded-full bg-sun-400 px-5 py-2.5 text-sm font-bold text-forest-950 shadow-sm transition hover:bg-sun-300 sm:inline-flex lg:ml-2">
                    <x-icon :name="$site['whatsapp_url'] ? 'whatsapp' : 'mail'" class="size-4" /> Hubungi Kami
                </a>
            @endif

            <button type="button" @click="open = ! open" class="rounded-lg p-2 transition lg:hidden" :class="(scrolled || open || {{ $transparentNav ? 'false' : 'true' }}) ? 'text-forest-900 hover:bg-forest-50' : 'text-white hover:bg-white/10'" :aria-expanded="open" aria-label="Menu">
                <x-icon name="menu" x-show="! open" class="size-6" />
                <x-icon name="close" x-show="open" x-cloak class="size-6" />
            </button>
        </nav>

        <div x-cloak x-show="open" x-transition.origin.top class="border-t border-earth-100 bg-white px-4 pt-2 pb-5 lg:hidden">
            @foreach ($site['navigation'] as $item)
                <a href="{{ $anchorUrl($item['anchor']) }}" @click="open = false" class="block rounded-lg px-3 py-2.5 font-semibold text-forest-900 hover:bg-forest-50">{{ $item['label'] }}</a>
            @endforeach
            @if ($ctaUrl)
                <a href="{{ $ctaUrl }}" @if ($site['whatsapp_url']) target="_blank" rel="noopener" @endif class="mt-3 flex items-center justify-center gap-2 rounded-full bg-sun-400 px-5 py-3 text-sm font-bold text-forest-950">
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
        <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 md:grid-cols-2 lg:grid-cols-12 lg:px-8">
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
                                    <li class="flex gap-3"><x-icon name="mail" class="mt-0.5 size-4 text-sun-400" /> <a href="mailto:{{ $site['email'] }}" class="break-all hover:text-white">{{ $site['email'] }}</a></li>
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
        <div class="relative border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-6 text-xs text-forest-300 sm:flex-row sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} {{ $site['name'] }}. Hak cipta dilindungi.</p>
                <a href="{{ route('admin.login') }}" class="hover:text-white">Admin</a>
            </div>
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
