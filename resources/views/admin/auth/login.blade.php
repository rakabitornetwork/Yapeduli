<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin · {{ $site['short_name'] ?? $site['name'] }}</title>
    @if ($site['favicon_url'])
        <link rel="icon" href="{{ $site['favicon_url'] }}">
    @endif
    @include('partials.theme')
</head>
<body class="grid min-h-screen bg-forest-950 font-sans text-earth-900 antialiased lg:grid-cols-2">
    <div class="relative hidden overflow-hidden bg-gradient-to-br from-forest-800 via-forest-900 to-forest-950 p-12 text-forest-50 lg:flex lg:flex-col lg:justify-between">
        <div class="pointer-events-none absolute -right-24 -bottom-24 size-96 rounded-full bg-forest-600/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -top-20 -left-20 size-72 rounded-full bg-sun-400/10 blur-3xl"></div>
        <a href="{{ route('home') }}" class="relative flex items-center gap-3">
            @if ($site['logo_url'])
                <img src="{{ $site['logo_url'] }}" alt="" class="size-12 rounded-full bg-white">
            @endif
            <span class="font-semibold">{{ $site['name'] }}</span>
        </a>
        <div class="relative">
            @if ($site['tagline'])
                <p class="font-display text-4xl leading-tight font-semibold">{{ $site['tagline'] }}</p>
            @endif
            <p class="mt-4 max-w-md text-forest-200">Panel pengelolaan konten website resmi yayasan.</p>
        </div>
        <p class="relative text-sm text-forest-400">&copy; {{ date('Y') }} {{ $site['short_name'] ?? $site['name'] }}</p>
    </div>

    <main class="flex items-center justify-center bg-earth-50 px-6 py-12">
        <div class="w-full max-w-sm">
            <div class="mb-8 text-center lg:hidden">
                @if ($site['logo_url'])
                    <img src="{{ $site['logo_url'] }}" alt="" class="mx-auto size-16 rounded-full bg-white shadow">
                @endif
                <p class="mt-3 font-semibold text-forest-900">{{ $site['name'] }}</p>
            </div>

            <h1 class="font-display text-3xl font-semibold text-forest-900">Masuk Admin</h1>
            <p class="mt-1 text-sm text-earth-600">Gunakan akun administrator untuk mengelola konten.</p>

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                @csrf
                <x-admin.input name="email" label="Email" type="email" required autofocus autocomplete="username" />
                <x-admin.input name="password" label="Kata Sandi" type="password" required autocomplete="current-password" />
                <label class="flex items-center gap-2 text-sm text-earth-700">
                    <input type="checkbox" name="remember" value="1" class="rounded border-earth-300 text-forest-600">
                    Ingat saya
                </label>
                <button type="submit" class="w-full rounded-lg bg-forest-700 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-forest-800">Masuk</button>
            </form>

            <a href="{{ route('home') }}" class="mt-8 inline-flex items-center gap-1.5 text-sm font-medium text-forest-700 hover:text-forest-900">
                <x-icon name="arrow-left" class="size-4" /> Kembali ke website
            </a>
        </div>
    </main>
</body>
</html>
