<x-layouts.admin title="Pengaturan Umum">
    <x-admin.page-header title="Pengaturan Umum & Identitas" description="Kolom yang dikosongkan otomatis disembunyikan dari halaman publik." />

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <x-admin.card title="Identitas Yayasan">
            <div class="grid gap-5 md:grid-cols-2">
                <x-admin.input name="site_name" label="Nama Yayasan" :value="$settings['site_name'] ?? null" required />
                <x-admin.input name="site_short_name" label="Nama Singkat / Identitas Gerakan" :value="$settings['site_short_name'] ?? null" />
                <x-admin.input name="tagline" label="Tagline / Semboyan" :value="$settings['tagline'] ?? null" class="md:col-span-2" />
                <x-admin.image-input name="logo" label="Logo" :current="\App\Models\Setting::imageUrl('logo')" aspect="aspect-square" class="md:col-span-1" />
                <x-admin.image-input name="favicon" label="Favicon" :current="\App\Models\Setting::imageUrl('favicon')" aspect="aspect-square" accept="image/png,image/x-icon,image/jpeg,image/webp" help="PNG/ICO persegi, misalnya 64×64 piksel. Maksimal 1 MB." />
                <x-admin.textarea name="footer_about" label="Deskripsi Singkat (Footer)" :value="$settings['footer_about'] ?? null" rows="3" class="md:col-span-2" />
            </div>
        </x-admin.card>

        <x-admin.card title="SEO" description="Ditampilkan pada hasil pencarian Google dan saat tautan dibagikan.">
            <div class="grid gap-5">
                <x-admin.textarea name="meta_description" label="Deskripsi Meta" :value="$settings['meta_description'] ?? null" rows="3" help="Disarankan 150–160 karakter." />
                <x-admin.input name="meta_keywords" label="Kata Kunci Meta" :value="$settings['meta_keywords'] ?? null" help="Pisahkan dengan koma." />
            </div>
        </x-admin.card>

        <x-admin.card title="Kontak & Lokasi">
            <div class="grid gap-5 md:grid-cols-2">
                <x-admin.textarea name="address" label="Alamat Sekretariat" :value="$settings['address'] ?? null" rows="2" class="md:col-span-2" />
                <x-admin.input name="email" label="Email" type="email" :value="$settings['email'] ?? null" />
                <x-admin.input name="phone" label="Telepon / HP" :value="$settings['phone'] ?? null" />
                <x-admin.input name="whatsapp" label="Nomor WhatsApp" :value="$settings['whatsapp'] ?? null" help="Contoh: 08131246725 atau +628131246725. Dipakai untuk tombol chat langsung." />
                <x-admin.input name="office_hours" label="Jam Layanan" :value="$settings['office_hours'] ?? null" help="Contoh: Senin–Jumat, 08.00–16.00 WIB" />
                <x-admin.textarea name="map_embed_url" label="Embed Peta Google Maps" :value="$settings['map_embed_url'] ?? null" rows="3" class="md:col-span-2" help="Tempel URL embed atau seluruh kode <iframe> dari Google Maps (Bagikan → Sematkan peta)." />
            </div>
        </x-admin.card>

        <x-admin.card title="Media Sosial" description="Isi URL lengkap, misalnya https://instagram.com/akun-yayasan.">
            <div class="grid gap-5 md:grid-cols-2">
                <x-admin.input name="social_facebook" label="Facebook" type="url" :value="$settings['social_facebook'] ?? null" />
                <x-admin.input name="social_instagram" label="Instagram" type="url" :value="$settings['social_instagram'] ?? null" />
                <x-admin.input name="social_youtube" label="YouTube" type="url" :value="$settings['social_youtube'] ?? null" />
                <x-admin.input name="social_tiktok" label="TikTok" type="url" :value="$settings['social_tiktok'] ?? null" />
                <x-admin.input name="social_x" label="X (Twitter)" type="url" :value="$settings['social_x'] ?? null" />
            </div>
        </x-admin.card>

        <x-admin.card title="Rekening Resmi Yayasan" description="Ditampilkan untuk donasi apabila nomor rekening diisi.">
            <div class="grid gap-5 md:grid-cols-3">
                <x-admin.input name="bank_name" label="Nama Bank" :value="$settings['bank_name'] ?? null" />
                <x-admin.input name="bank_account_number" label="Nomor Rekening" :value="$settings['bank_account_number'] ?? null" />
                <x-admin.input name="bank_account_name" label="Atas Nama" :value="$settings['bank_account_name'] ?? null" />
            </div>
        </x-admin.card>

        <div class="sticky bottom-4 flex justify-end">
            <x-admin.button icon="check" class="shadow-lg">Simpan Pengaturan</x-admin.button>
        </div>
    </form>
</x-layouts.admin>
