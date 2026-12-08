@props(['type', 'value'])

@php
    $logo = match ($type) {
        'os' => match (true) {
            str_starts_with($value, 'Android') => 'android.svg',
            str_starts_with($value, 'iOS'), str_starts_with($value, 'iPadOS'), $value === 'macOS' => 'apple.svg',
            str_starts_with($value, 'Windows') => 'windows.svg',
            $value === 'Linux' => 'linux.svg',
            in_array($value, ['Ubuntu', 'Debian', 'Fedora', 'Linux Mint', 'Arch Linux', 'openSUSE', 'Red Hat', 'CentOS', 'Manjaro', 'Kali Linux'], true) => Str::slug($value).'.svg',
            $value === 'ChromeOS' => 'chrome.svg',
            default => null,
        },
        'browser' => match ($value) {
            'Chrome' => 'chrome.svg',
            'Firefox' => 'firefox.svg',
            'Safari' => 'safari.svg',
            'Edge' => 'edge.svg',
            'Opera' => 'opera.svg',
            'Samsung Internet' => 'samsung-internet.png',
            'UC Browser' => 'uc-browser.png',
            'Instagram' => 'instagram.svg',
            'Facebook' => 'facebook.svg',
            default => null,
        },
        'source' => collect([
            'google.svg' => '/(^|\.)google(\.[a-z]{2,3}){1,2}$/',
            'facebook.svg' => '/(^|\.)(facebook\.com|fb\.me)$/',
            'instagram.svg' => '/(^|\.)instagram\.com$/',
            'whatsapp.svg' => '/(^|\.)(whatsapp\.com|wa\.me)$/',
            'youtube.svg' => '/(^|\.)(youtube\.com|youtu\.be)$/',
            'tiktok.svg' => '/(^|\.)tiktok\.com$/',
            'x.svg' => '/^(t\.co|(.+\.)?(x|twitter)\.com)$/',
            'telegram.svg' => '/(^|\.)(t\.me|telegram\.org)$/',
            'duckduckgo.svg' => '/(^|\.)duckduckgo\.com$/',
            'yahoo.svg' => '/(^|\.)yahoo\.com$/',
        ])->search(fn (string $pattern): bool => preg_match($pattern, $value) === 1) ?: null,
        default => null,
    };

    $fallback = match ($value) {
        'Ponsel' => 'smartphone',
        'Tablet' => 'tablet',
        'Komputer' => 'monitor',
        default => 'globe',
    };
@endphp

@if ($logo)
    <img src="{{ asset('images/brands/'.$logo) }}" alt="" class="size-4.5 shrink-0 object-contain">
@else
    <x-icon :name="$fallback" class="size-4.5 shrink-0 text-earth-500" />
@endif
