@php
    $contactItems = array_values(array_filter([
        $site['address'] ? ['icon' => 'map-pin', 'label' => 'Alamat Sekretariat', 'value' => $site['address'], 'href' => null] : null,
        $site['email'] ? ['icon' => 'mail', 'label' => 'Email', 'value' => $site['email'], 'href' => 'mailto:'.$site['email']] : null,
        $site['phone'] ? ['icon' => 'phone', 'label' => 'Telepon', 'value' => $site['phone'], 'href' => 'tel:'.preg_replace('/[^0-9+]/', '', $site['phone'])] : null,
        $site['office_hours'] ? ['icon' => 'clock', 'label' => 'Jam Layanan', 'value' => $site['office_hours'], 'href' => null] : null,
    ]));
@endphp

<section id="kontak" class="relative scroll-mt-16 overflow-hidden bg-gradient-to-b from-white via-earth-50/70 to-white py-20 sm:py-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-public.section-heading eyebrow="Kontak" title="Mari Bergerak Bersama" subtitle="Punya pertanyaan, ingin menjadi relawan, atau menjalin kerja sama? Hubungi kami." />

        <div class="mt-12 grid gap-6 sm:mt-16 sm:gap-8 lg:grid-cols-5">
            <div data-reveal-group class="min-w-0 space-y-3 sm:space-y-4 lg:col-span-2">
                @foreach ($contactItems as $item)
                    <div class="flex gap-4 rounded-2xl bg-white p-4 shadow-xs ring-1 ring-earth-200/70 transition duration-300 hover:shadow-lg hover:ring-sun-400/50 sm:p-5">
                        <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-forest-600 to-forest-800 text-sun-300 ring-1 ring-sun-400/30"><x-icon :name="$item['icon']" /></span>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold tracking-[0.2em] text-sun-600 uppercase">{{ $item['label'] }}</p>
                            @if ($item['href'])
                                <a href="{{ $item['href'] }}" class="mt-0.5 block text-[14px] font-semibold [overflow-wrap:anywhere] text-forest-900 hover:text-forest-600 min-[420px]:text-base">{{ $item['value'] }}</a>
                            @else
                                <p class="mt-0.5 font-semibold text-forest-900">{{ $item['value'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if ($site['whatsapp_url'])
                    <a href="{{ $site['whatsapp_url'] }}?text={{ rawurlencode('Halo '.($site['short_name'] ?? $site['name']).', saya ingin bertanya.') }}" target="_blank" rel="noopener"
                       class="flex items-center justify-center gap-3 rounded-full bg-[#25D366] px-5 py-4 font-bold text-white shadow-lg shadow-green-600/25 transition hover:-translate-y-0.5 hover:brightness-95">
                        <x-icon name="whatsapp" class="size-6" /> Chat via WhatsApp
                    </a>
                @endif

                @if (! empty($site['bank']['number']))
                    <div class="rounded-2xl border-2 border-dashed border-sun-400/60 bg-sun-300/10 p-5" x-data="{ copied: false }">
                        <p class="flex items-center gap-2 text-sm font-bold text-forest-900"><x-icon name="bank" class="size-4 text-sun-600" /> Rekening Resmi Yayasan</p>
                        @if (! empty($site['bank']['name']))
                            <p class="mt-2 text-sm text-earth-700">{{ $site['bank']['name'] }}</p>
                        @endif
                        <div class="mt-1 flex items-center gap-2">
                            <p class="font-display text-2xl font-semibold tracking-wide text-forest-950">{{ $site['bank']['number'] }}</p>
                            <button type="button" @click="navigator.clipboard.writeText(@js($site['bank']['number'])); copied = true; setTimeout(() => copied = false, 2000)" class="rounded-lg p-1.5 text-earth-600 hover:bg-white" aria-label="Salin nomor rekening">
                                <x-icon name="copy" class="size-4" x-show="! copied" />
                                <x-icon name="check" class="size-4 text-forest-600" x-show="copied" x-cloak />
                            </button>
                        </div>
                        @if (! empty($site['bank']['holder']))
                            <p class="text-sm text-earth-700">a.n. {{ $site['bank']['holder'] }}</p>
                        @endif
                    </div>
                @endif

                @if ($site['socials'])
                    <div class="flex flex-wrap gap-2 pt-2">
                        @foreach ($site['socials'] as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full bg-forest-50 px-4 py-2 text-sm font-semibold text-forest-800 hover:bg-forest-100">
                                <x-icon :name="$social['key']" class="size-4" /> {{ $social['label'] }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div data-reveal style="--d: 150ms" class="min-w-0 lg:col-span-3">
                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-forest-800 via-forest-900 to-forest-950 p-6 text-white shadow-[0_30px_60px_-25px_rgba(13,31,19,0.6)] ring-1 ring-sun-400/30 sm:p-12">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-sun-300 via-sun-500 to-sun-300"></div>
                    <p class="text-xs font-bold tracking-[0.25em] text-sun-300 uppercase">Hubungi Kami</p>
                    <h3 class="mt-2 font-display text-2xl font-semibold sm:text-3xl">Kirim Pesan</h3>
                    @if (session('contact_status'))
                        <div class="mt-5 flex items-start gap-3 rounded-2xl bg-forest-600/40 p-4 text-sm text-forest-50 ring-1 ring-forest-400/40">
                            <x-icon name="check" class="mt-0.5 size-5 text-sun-300" /> {{ session('contact_status') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('contact.store') }}" class="mt-6 grid gap-4 sm:grid-cols-2">
                        @csrf
                        <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                        @foreach ([
                            ['name' => 'name', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true, 'span' => false],
                            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'span' => false],
                            ['name' => 'phone', 'label' => 'No. Telepon / WhatsApp', 'type' => 'tel', 'required' => false, 'span' => false],
                            ['name' => 'subject', 'label' => 'Subjek', 'type' => 'text', 'required' => false, 'span' => false],
                        ] as $field)
                            <div>
                                <label for="contact-{{ $field['name'] }}" class="mb-1.5 block text-sm font-semibold text-forest-100">{{ $field['label'] }} @if ($field['required'])<span class="text-sun-300">*</span>@endif</label>
                                <input id="contact-{{ $field['name'] }}" type="{{ $field['type'] }}" name="{{ $field['name'] }}" value="{{ old($field['name']) }}" @required($field['required'])
                                       class="block w-full rounded-xl border-0 bg-white/10 px-4 py-3 text-white ring-1 ring-white/15 placeholder:text-forest-300 focus:bg-white/15 focus:ring-2 focus:ring-sun-400 focus:outline-none">
                                @error($field['name'])
                                    <p class="mt-1 text-xs font-semibold text-sun-300">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                        <div class="sm:col-span-2">
                            <label for="contact-message" class="mb-1.5 block text-sm font-semibold text-forest-100">Pesan <span class="text-sun-300">*</span></label>
                            <textarea id="contact-message" name="message" rows="5" required class="block w-full rounded-xl border-0 bg-white/10 px-4 py-3 text-white ring-1 ring-white/15 focus:bg-white/15 focus:ring-2 focus:ring-sun-400 focus:outline-none">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs font-semibold text-sun-300">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-sun-300 to-sun-500 px-8 py-3.5 text-sm font-bold text-forest-950 shadow-lg shadow-sun-500/20 transition hover:-translate-y-0.5 hover:shadow-sun-500/40 sm:w-auto">
                                <x-icon name="send" class="size-4" /> Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if ($site['map_embed_url'])
            <div data-reveal class="mt-10 overflow-hidden rounded-[2rem] shadow-[0_30px_60px_-30px_rgba(26,56,36,0.35)] ring-1 ring-sun-400/30 sm:mt-14">
                <iframe src="{{ $site['map_embed_url'] }}" title="Peta lokasi sekretariat" class="h-64 w-full sm:h-96" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        @endif
    </div>
</section>
