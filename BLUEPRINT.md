Buatkan aplikasi web Company Profile / Landing Page berbasis CMS lengkap untuk **Yayasan Peduli Lingkungan Hidup Indonesia**. 

### 1. Ekstraksi, Seleksi & Tampilan Kondisional dari Folder `bahan/`
- Pindai dan baca seluruh file, dokumen, gambar, dan catatan yang ada di dalam folder `bahan/`.
- **Filter Relevansi Ketat:** Ekstrak dan masukkan **hanya informasi yang relevan** untuk kebutuhan publikasi profil yayasan (seperti profil resmi, visi & misi, sejarah, program kerja, susunan pengurus, legalitas/akta yayasan, kontak resmi, dan foto dokumentasi kegiatan/logo yang layak tayang). **Abaikan** file duplikat, dokumen mentah yang tidak relevan, catatan internal/draft acak, atau aset gambar yang tidak layak tayang.
- Masukkan data relevan hasil seleksi tersebut ke dalam **`DatabaseSeeder`** sebagai konten awal website.
- **Aturan Tampilan Kondisional (*Render Only If Exists*):**
  - Pada tampilan publik (landing page), **hanya tampilkan section, kartu, atau kolom informasi yang datanya memang tersedia dan relevan** dari hasil ekstraksi `bahan/` (atau yang sudah diisi via CMS).
  - **Jangan menampilkan** teks *placeholder* ("Lorem ipsum", "[Isi di sini]", atau angka statistik fiktif) maupun section kosong di halaman publik jika datanya belum ada di folder `bahan/`. Sembunyikan section yang datanya kosong secara otomatis di view Blade (`@if(...)`), namun tetap sediakan form inputnya di panel admin CMS agar sewaktu-waktu bisa saya isi dan tampilkan secara manual.

### 2. Tech Stack & Arsitektur (Tanpa Build Node.js di Server)
- **Backend:** Laravel (versi terbaru yang terpasang di project) + SQLite
- **Frontend:** Laravel Blade + Tailwind CSS (via CDN) + Alpine.js (via CDN). **Jangan gunakan Vite/React/npm build** karena aplikasi akan langsung di-deploy ke VPS yang tidak mengizinkan/menjalankan proses `npm run build`.
- **Autentikasi:** Sistem login berbasis Blade (khusus akses Admin CMS, tanpa registrasi publik).
- **Penyimpanan Media:** Laravel Storage (`public` disk) dengan dukungan upload gambar standar.

### 3. Kredensial Admin Default (Wajib di Seeder)
Buatkan akun admin default di `DatabaseSeeder` menggunakan data berikut:
- **Nama:** Admin Yayasan
- **Email:** `info@sapujogan.my.id`
- **Password:** `gantengmax`

### 4. Struktur Halaman Publik (Landing Page — Dinamis & Kondisional)
Desain modern, bersih, responsif, dan bertema alam/konservasi (palet warna hijau hutan, earth tone, putih bersih, dan aksen hangat). Setiap bagian di bawah ini tampil secara otomatis jika datanya terisi:
- **Navbar:** Logo & nama yayasan, tautan navigasi yang otomatis menyesuaikan section yang aktif/terisi, dan tombol CTA utama.
- **Hero Section:** Headline utama, sub-headline singkat, tombol CTA, dan gambar latar belakang terbaik dari folder `bahan/`.
- **Tentang Kami (About):** Sejarah singkat, Visi & Misi, nilai-nilai yayasan, serta ringkasan legalitas/akta yayasan (tampil sesuai sub-data yang tersedia).
- **Statistik / Dampak (Impact Counter):** Angka pencapaian yayasan (hanya tampil jika ada data statistik relevan dari `bahan/` atau sudah diinput di CMS).
- **Program Kerja / Pilar Kegiatan:** Kartu-kartu program utama yayasan lengkap dengan foto/ikon relevan, ringkasan, dan halaman/modal detail program.
- **Berita, Artikel & Laporan Kegiatan:** Daftar publikasi terbaru dengan kategori, tanggal, thumbnail, dan halaman baca artikel penuh.
- **Galeri Dokumentasi:** Grid foto kegiatan lapangan pilihan dari `bahan/` dengan filter kategori dan *lightbox preview* (Alpine.js).
- **Struktur Pengurus / Tim & Mitra:** Profil singkat jajaran pengurus yayasan serta logo mitra/kolaborator.
- **Kontak & Footer:** Alamat sekretariat, email, nomor WhatsApp (tombol *direct chat*), tautan media sosial, peta lokasi (embed), dan informasi rekening resmi yayasan (masing-masing hanya muncul jika datanya terisi).

### 5. Fitur CMS Admin Panel (`/admin`)
Seluruh konten pada halaman publik di atas **wajib bisa dikelola, ditambah, atau disembunyikan secara manual** melalui dashboard admin:
- **Pengaturan Umum & Identitas:** Edit nama yayasan, logo, favicon, deskripsi meta SEO, nomor WhatsApp, email, alamat, link media sosial, dan info rekening.
- **Manajemen Section Landing Page:** Edit teks Hero (judul, subjudul, gambar banner), Tentang Kami (Visi, Misi, Sejarah, Legalitas), dan kelola item Statistik Dampak (tambah/hapus item statistik).
- **CRUD Program Kerja:** Tambah, ubah, hapus, dan atur urutan tampil program yayasan (judul, slug, ringkasan, konten lengkap, gambar utama, status aktif).
- **CRUD Berita & Artikel:** Editor artikel (*Rich Text Editor* via CDN seperti Quill atau Trix), upload gambar cover, kategori, tag, status *Draft / Published*, dan tanggal publikasi.
- **CRUD Galeri Foto:** Upload foto kegiatan (mendukung multi-upload), judul foto, keterangan singkat, dan kategori kegiatan.
- **CRUD Pengurus & Mitra:** Kelola data profil pengurus (nama, jabatan, foto) dan logo mitra kerja sama.
- **Pesan Masuk (Inbox Kontak):** Menyimpan dan menampilkan pesan dari formulir kontak pengunjung di landing page.

### 6. Tahapan Eksekusi & Pelaporan Progres (Wajib Beri Tanda Selesai)
Kerjakan proyek ini secara berurutan per fase. **Setiap kali satu fase selesai dikerjakan, wajib tampilkan laporan status progres dengan memberi tanda `✅ [SELESAI]`** beserta ringkasan singkat hasil yang dikerjakan pada fase tersebut sebelum lanjut ke fase berikutnya:

- **Fase 1 — Audit & Kurasi Folder `bahan/`:** Memeriksa struktur project serta memindai dan menyaring hanya informasi/aset relevan dari folder `bahan/`. *(Tandai `✅ [SELESAI]` + tampilkan daftar data relevan yang dipilih & yang diabaikan).*
- **Fase 2 — Database Schema & Seeder:** Membuat file migrasi database, model Eloquent, serta `DatabaseSeeder` untuk menyalin aset relevan ke `storage/app/public/`, mengisi data awal dari `bahan/`, dan membuat akun admin (`info@sapujogan.my.id` / `gantengmax`). *(Tandai `✅ [SELESAI]`).*
- **Fase 3 — Autentikasi & Panel CMS Admin (`/admin`):** Membangun sistem login Blade dan seluruh halaman CRUD/manajemen konten di dashboard admin menggunakan Tailwind CSS & Alpine.js via CDN. *(Tandai `✅ [SELESAI]`).*
- **Fase 4 — Landing Page Publik Kondisional:** Membangun tampilan halaman publik dengan pengecekan `@if` ketat sehingga hanya menampilkan informasi/section yang tersedia dan relevan tanpa `npm run build`. *(Tandai `✅ [SELESAI]`).*
- **Fase 5 — Migrasi, Seeding & Verifikasi Akhir:** Menjalankan `php artisan migrate:fresh --seed` dan `php artisan storage:link`, menguji rute halaman utama dan `/admin` bebas error, serta menampilkan rekap akhir seluruh fase yang telah bertanda `✅ [SELESAI]`.