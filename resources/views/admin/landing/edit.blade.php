<x-layouts.admin title="Hero & Tentang Kami">
    <x-admin.page-header title="Manajemen Section Landing Page" description="Atur teks hero, Tentang Kami, legalitas, dan visibilitas tiap section." />

    @php
        $missionRows = old('missions', $missions ?: ['']);
        $valueRows = old('values', $values ?: [['title' => '', 'description' => '']]);
        $legalRows = old('legal_items', $legalItems ?: [['label' => '', 'value' => '']]);
    @endphp

    <form method="POST" action="{{ route('admin.landing.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <x-admin.card title="Visibilitas Section" description="Section yang aktif tetap hanya tampil bila datanya tersedia.">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($sections as $key => $section)
                    <x-admin.toggle name="sections[{{ $key }}]" :label="$section['label']" :checked="old('sections.'.$key, $section['visible'])" />
                @endforeach
            </div>
        </x-admin.card>

        <x-admin.card title="Hero Section">
            <div class="grid gap-5 md:grid-cols-2">
                <x-admin.input name="hero_badge" label="Label Kecil di Atas Judul" :value="$settings['hero_badge'] ?? null" class="md:col-span-2" />
                <x-admin.input name="hero_title" label="Headline Utama" :value="$settings['hero_title'] ?? null" class="md:col-span-2" />
                <x-admin.textarea name="hero_subtitle" label="Sub-headline" :value="$settings['hero_subtitle'] ?? null" rows="3" class="md:col-span-2" />
                <x-admin.input name="hero_cta_text" label="Teks Tombol CTA" :value="$settings['hero_cta_text'] ?? null" />
                <x-admin.input name="hero_cta_url" label="Tautan Tombol CTA" :value="$settings['hero_cta_url'] ?? null" help="Contoh: #program, #kontak, atau URL lengkap." />
                <x-admin.image-input name="hero_image" label="Gambar Latar Banner" :current="\App\Models\Setting::imageUrl('hero_image')" help="Disarankan foto lanskap minimal 1600×900 piksel. Maksimal 6 MB." class="md:col-span-2" />
            </div>
        </x-admin.card>

        <x-admin.card title="Tentang Kami">
            <div class="grid gap-5">
                <x-admin.image-input name="about_image" label="Foto Tentang Kami" :current="\App\Models\Setting::imageUrl('about_image')" help="Rekomendasi: foto lanskap rasio 16:9, ukuran 1600×900 piksel (minimal 1200×675). Format JPG/PNG/WEBP, maksimal 5 MB. Bagian tepi bisa terpotong sedikit, jadi letakkan objek utama di tengah foto." />
                <x-admin.input name="about_image_caption" label="Keterangan Foto (opsional)" :value="$settings['about_image_caption'] ?? null" help="Singkat, maksimal 160 karakter. Tampil di bagian bawah foto." />
                <x-admin.textarea name="about_intro" label="Ringkasan / Tujuan Yayasan" :value="$settings['about_intro'] ?? null" rows="4" />
                <x-admin.image-input name="about_history_image" label="Foto Perjalanan Kami (Sejarah)" :current="\App\Models\Setting::imageUrl('about_history_image')" help="Rekomendasi: rasio 4:3, ukuran 1200×900 piksel (minimal 900×675). Format JPG/PNG/WEBP, maksimal 5 MB. Tampil di samping teks sejarah; di HP tampil di atas teks." />
                <x-admin.textarea name="about_history" label="Sejarah Singkat" :value="$settings['about_history'] ?? null" rows="8" help="Pisahkan paragraf dengan baris kosong." />
                <x-admin.textarea name="vision" label="Visi" :value="$settings['vision'] ?? null" rows="3" />
                <x-admin.input name="motto" label="Semboyan" :value="$settings['motto'] ?? null" />
            </div>
        </x-admin.card>

        <x-admin.card title="Misi" description="Tambah, ubah, atau hapus butir misi.">
            <div x-data="{ rows: @js(array_values($missionRows)) }" class="space-y-3">
                <template x-for="(row, index) in rows" :key="index">
                    <div class="flex items-start gap-3">
                        <span class="mt-2 grid size-7 shrink-0 place-items-center rounded-full bg-forest-100 text-xs font-bold text-forest-800" x-text="index + 1"></span>
                        <textarea :name="`missions[${index}]`" x-model="rows[index]" rows="2" class="block w-full rounded-lg border border-earth-200 px-3 py-2 text-sm focus:border-forest-500 focus:ring-2 focus:ring-forest-500/20 focus:outline-none"></textarea>
                        <button type="button" @click="rows.splice(index, 1)" class="mt-1.5 rounded-lg p-2 text-red-600 hover:bg-red-50" aria-label="Hapus"><x-icon name="trash" class="size-4" /></button>
                    </div>
                </template>
                <x-admin.button type="button" variant="secondary" icon="plus" x-on:click="rows.push('')">Tambah Misi</x-admin.button>
            </div>
        </x-admin.card>

        <x-admin.card title="Nilai-Nilai Yayasan">
            <div x-data="{ rows: @js(array_values($valueRows)) }" class="space-y-3">
                <template x-for="(row, index) in rows" :key="index">
                    <div class="grid gap-3 rounded-xl border border-earth-200/70 bg-earth-50/60 p-3 sm:grid-cols-[1fr_2fr_auto]">
                        <input type="text" :name="`values[${index}][title]`" x-model="row.title" placeholder="Nama nilai" class="rounded-lg border border-earth-200 bg-white px-3 py-2 text-sm focus:border-forest-500 focus:outline-none">
                        <input type="text" :name="`values[${index}][description]`" x-model="row.description" placeholder="Penjelasan singkat" class="rounded-lg border border-earth-200 bg-white px-3 py-2 text-sm focus:border-forest-500 focus:outline-none">
                        <button type="button" @click="rows.splice(index, 1)" class="rounded-lg p-2 text-red-600 hover:bg-red-50" aria-label="Hapus"><x-icon name="trash" class="size-4" /></button>
                    </div>
                </template>
                <x-admin.button type="button" variant="secondary" icon="plus" x-on:click="rows.push({ title: '', description: '' })">Tambah Nilai</x-admin.button>
            </div>
        </x-admin.card>

        <x-admin.card title="Legalitas / Akta Yayasan">
            <x-admin.textarea name="legal_summary" label="Ringkasan Legalitas" :value="$settings['legal_summary'] ?? null" rows="2" class="mb-5" />
            <div x-data="{ rows: @js(array_values($legalRows)) }" class="space-y-3">
                <template x-for="(row, index) in rows" :key="index">
                    <div class="grid gap-3 rounded-xl border border-earth-200/70 bg-earth-50/60 p-3 sm:grid-cols-[1fr_2fr_auto]">
                        <input type="text" :name="`legal_items[${index}][label]`" x-model="row.label" placeholder="Jenis dokumen (mis. NIB)" class="rounded-lg border border-earth-200 bg-white px-3 py-2 text-sm focus:border-forest-500 focus:outline-none">
                        <input type="text" :name="`legal_items[${index}][value]`" x-model="row.value" placeholder="Nomor / keterangan" class="rounded-lg border border-earth-200 bg-white px-3 py-2 text-sm focus:border-forest-500 focus:outline-none">
                        <button type="button" @click="rows.splice(index, 1)" class="rounded-lg p-2 text-red-600 hover:bg-red-50" aria-label="Hapus"><x-icon name="trash" class="size-4" /></button>
                    </div>
                </template>
                <x-admin.button type="button" variant="secondary" icon="plus" x-on:click="rows.push({ label: '', value: '' })">Tambah Dokumen</x-admin.button>
            </div>
        </x-admin.card>

        <div class="sticky bottom-4 flex justify-end">
            <x-admin.button icon="check" class="shadow-lg">Simpan Perubahan</x-admin.button>
        </div>
    </form>
</x-layouts.admin>
