<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Program;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\User;
use GdImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Seeds initial website content curated from the documents in the `bahan/` folder:
 * Visi & Misi, AD/ART YPLHI, SK Pengurus, SK Kemenkumham (AHU), NIB, NPWP and the official logo.
 * Personal data (NIK, birth dates, home addresses) is intentionally excluded.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Folder (relative to the project root) holding the original source documents. Not committed to git.
     */
    protected string $sourceDirectory = 'bahan';

    /**
     * Folder (relative to the project root) holding the committed, pre-processed logo and favicon.
     */
    protected string $bundledBrandingDirectory = 'database/seeders/assets/branding';

    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'info@sapujogan.my.id'],
            ['name' => 'Admin Yayasan', 'password' => 'gantengmax', 'email_verified_at' => now()],
        );

        $brandingAssets = $this->copyBrandingAssets();

        $this->seedSettings($brandingAssets);
        $this->seedPrograms();
        $this->seedTeamMembers();
        $this->seedCategories();

        Setting::flushCache();
    }

    /**
     * Put the official logo and favicon on the public disk.
     *
     * Prefers processing `bahan/logo.jpeg` (trimmed into a circular PNG); falls back to the
     * pre-processed copies committed in the repository when `bahan/` is absent (e.g. on a fresh server).
     *
     * @return array{logo: string|null, favicon: string|null}
     */
    private function copyBrandingAssets(): array
    {
        $source = base_path($this->sourceDirectory.'/logo.jpeg');
        $disk = Storage::disk('public');

        if (is_file($source) && function_exists('imagecreatefromjpeg')) {
            $logo = $this->circularLogo($source, 384);
            $favicon = imagescale($logo, 64, 64, IMG_BICUBIC);
            imagealphablending($favicon, false);
            imagesavealpha($favicon, true);

            $disk->put('branding/logo.png', $this->pngBytes($logo));
            $disk->put('branding/favicon.png', $this->pngBytes($favicon));

            return ['logo' => 'branding/logo.png', 'favicon' => 'branding/favicon.png'];
        }

        $bundled = base_path($this->bundledBrandingDirectory);

        if (is_file($bundled.'/logo.png') && is_file($bundled.'/favicon.png')) {
            $disk->put('branding/logo.png', file_get_contents($bundled.'/logo.png'));
            $disk->put('branding/favicon.png', file_get_contents($bundled.'/favicon.png'));

            return ['logo' => 'branding/logo.png', 'favicon' => 'branding/favicon.png'];
        }

        $this->command?->warn('Logo tidak ditemukan (bahan/logo.jpeg maupun aset bawaan), logo dilewati.');

        return ['logo' => null, 'favicon' => null];
    }

    /**
     * Trim the white margin around the round emblem and mask it into a transparent circle.
     */
    private function circularLogo(string $source, int $size): GdImage
    {
        $original = imagecreatefromjpeg($source);
        $cropped = imagecropauto($original, IMG_CROP_THRESHOLD, 0.3, 0xFFFFFF) ?: $original;

        $side = (int) ceil(max(imagesx($cropped), imagesy($cropped)) * 1.05);
        $square = imagecreatetruecolor($side, $side);
        imagefill($square, 0, 0, imagecolorallocate($square, 255, 255, 255));
        imagecopy(
            $square,
            $cropped,
            intdiv($side - imagesx($cropped), 2),
            intdiv($side - imagesy($cropped), 2),
            0,
            0,
            imagesx($cropped),
            imagesy($cropped),
        );

        $resized = imagescale($square, $size, $size, IMG_BICUBIC);

        $output = imagecreatetruecolor($size, $size);
        imagealphablending($output, false);
        imagesavealpha($output, true);
        imagefill($output, 0, 0, imagecolorallocatealpha($output, 0, 0, 0, 127));

        $radius = $size / 2;

        for ($x = 0; $x < $size; $x++) {
            for ($y = 0; $y < $size; $y++) {
                $distance = sqrt(($x - $radius + 0.5) ** 2 + ($y - $radius + 0.5) ** 2);

                if ($distance > $radius) {
                    continue;
                }

                $rgb = imagecolorat($resized, $x, $y);
                $alpha = $distance > $radius - 1 ? (int) round(127 * ($distance - ($radius - 1))) : 0;

                imagesetpixel($output, $x, $y, imagecolorallocatealpha(
                    $output,
                    ($rgb >> 16) & 0xFF,
                    ($rgb >> 8) & 0xFF,
                    $rgb & 0xFF,
                    $alpha,
                ));
            }
        }

        return $output;
    }

    private function pngBytes(GdImage $image): string
    {
        ob_start();
        imagepng($image, null, 9);

        return (string) ob_get_clean();
    }

    /**
     * @param  array{logo: string|null, favicon: string|null}  $brandingAssets
     */
    private function seedSettings(array $brandingAssets): void
    {
        Setting::putMany([
            // Identitas
            'site_name' => 'Yayasan Peduli Lingkungan Hidup Indonesia',
            'site_short_name' => 'YPLHI Darma Ayu',
            'tagline' => 'Rawat Bumi, Hijaukan Negeri, Lestarikan Masa Depan.',
            'logo' => $brandingAssets['logo'],
            'favicon' => $brandingAssets['favicon'],
            'meta_description' => 'Yayasan Peduli Lingkungan Hidup Indonesia (YPLHI) Darma Ayu, Kabupaten Indramayu: gerakan penghijauan, pengelolaan sampah, pendidikan lingkungan, pelestarian pesisir, dan sosial kemanusiaan.',
            'meta_keywords' => 'YPLHI, Darma Ayu, yayasan lingkungan hidup, Indramayu, penghijauan, pengelolaan sampah, bank sampah, pendidikan lingkungan, bersih pantai',
            'footer_about' => 'Wadah gerakan sosial dan lingkungan yang mengajak seluruh lapisan masyarakat untuk berperan aktif menjaga bumi, memulihkan lingkungan yang rusak, dan mengurangi pencemaran.',

            // Kontak
            'address' => 'Blok Dukuh RT 004 RW 001, Desa Gadingan, Kecamatan Sliyeg, Kabupaten Indramayu, Jawa Barat 45281',
            'email' => 'yayasanpedulidarmaayu@gmail.com',
            'phone' => '08131246725',
            'whatsapp' => '08131246725',
            'map_embed_url' => 'https://maps.google.com/maps?q='.rawurlencode('Gadingan, Sliyeg, Indramayu, Jawa Barat 45281').'&z=14&output=embed',
            'office_hours' => null,

            // Media sosial & rekening (belum tersedia di bahan/)
            'social_facebook' => null,
            'social_instagram' => null,
            'social_youtube' => null,
            'social_tiktok' => null,
            'social_x' => null,
            'bank_name' => null,
            'bank_account_number' => null,
            'bank_account_name' => null,

            // Hero
            'hero_badge' => 'Spiritualitas Tanpa Ekologi Adalah Ilusi',
            'hero_title' => 'Rawat Bumi, Hijaukan Negeri, Lestarikan Masa Depan.',
            'hero_subtitle' => 'Peduli Alam, Bergerak Bersama, Menjaga Kehidupan. Bersama YPLHI Darma Ayu, kita hadirkan tindakan nyata melalui penanaman pohon, pengelolaan sampah, pelestarian laut, edukasi, dan kerja sama lintas sektor.',
            'hero_image' => null,
            'hero_cta_text' => 'Kenali Program Kami',
            'hero_cta_url' => '#program',

            // Tentang kami
            'about_intro' => 'YPLHI Darma Ayu bertujuan menjadi wadah gerakan sosial dan lingkungan yang mengajak seluruh lapisan masyarakat untuk berperan aktif menjaga bumi, memulihkan lingkungan yang rusak, mengurangi pencemaran, serta mewujudkan lingkungan yang sehat dan berkelanjutan bagi generasi sekarang dan generasi mendatang.',
            'about_history' => implode("\n\n", [
                'Yayasan Peduli Lingkungan Hidup Indonesia, disingkat YPLHI, dengan nama identitas kegiatan dan gerakan YPLHI Darma Ayu, didirikan di Kabupaten Indramayu, Jawa Barat, berdasarkan Akta Pendirian Nomor 05 tanggal 5 November 2026 yang dibuat di hadapan Notaris Reni Devi Susanti, S.H., M.Kn.',
                'Pendirian yayasan disahkan oleh Menteri Hukum Republik Indonesia melalui Keputusan Nomor AHU-0022803.AH.01.04.Tahun 2026 tanggal 9 November 2026. Sehari kemudian, pada 10 November 2026, yayasan memperoleh Nomor Induk Berusaha (NIB) dan terdaftar sebagai wajib pajak di KPP Pratama Indramayu.',
                'Berasaskan Pancasila dan Undang-Undang Dasar 1945, YPLHI Darma Ayu bersifat independen, sosial, kemanusiaan, pendidikan, dan lingkungan hidup. Prinsip perjuangan kami: tidak hanya mengajak masyarakat mencintai lingkungan melalui kata-kata, tetapi juga menghadirkan tindakan nyata.',
            ]),
            'vision' => 'Terwujudnya lingkungan hidup Indonesia yang lestari, bersih, hijau, sehat, dan berkelanjutan melalui gerakan penghijauan, pengelolaan sampah, pengendalian pencemaran, serta pemberdayaan masyarakat yang berlandaskan kepedulian, gotong royong, dan tanggung jawab terhadap alam.',
            'missions' => [
                'Melaksanakan gerakan penghijauan: penanaman dan pemeliharaan pohon di sepanjang jalan, lahan kritis, kawasan permukiman, fasilitas umum, serta wilayah yang membutuhkan penghijauan.',
                'Meningkatkan kesadaran masyarakat tentang pentingnya menjaga kelestarian lingkungan dan membangun budaya hidup bersih, sehat, serta ramah lingkungan.',
                'Mengelola sampah secara berkelanjutan melalui pengurangan, pemilahan, daur ulang, pemanfaatan sampah menjadi produk bernilai ekonomi, dan pengembangan bank sampah berbasis masyarakat.',
                'Mendorong pengendalian limbah industri dan pencegahan pencemaran lingkungan sesuai ketentuan peraturan perundang-undangan.',
                'Melestarikan lingkungan pesisir dan kelautan melalui kegiatan bersih pantai, menjaga ekosistem laut, dan mengurangi pencemaran plastik.',
                'Mengembangkan pendidikan lingkungan melalui sosialisasi, pelatihan, seminar, kampanye, dan kegiatan edukatif bagi pelajar, pemuda, masyarakat, serta komunitas.',
                'Membangun kemitraan dan kolaborasi dengan pemerintah, lembaga pendidikan, dunia usaha, organisasi masyarakat, dan komunitas.',
                'Mengembangkan gerakan donasi dan kepedulian sosial untuk membiayai kegiatan penghijauan, penanggulangan sampah, pendidikan lingkungan, dan kegiatan sosial.',
                'Melakukan pengawasan dan advokasi lingkungan dengan menyampaikan aspirasi, laporan, dan rekomendasi kepada instansi berwenang terkait dugaan pencemaran atau kerusakan lingkungan.',
                'Membangun generasi peduli bumi dengan menanamkan nilai tanggung jawab ekologis kepada generasi muda agar tumbuh menjadi pelopor pelestarian alam.',
            ],
            'values' => [
                ['title' => 'Kepedulian', 'description' => 'Bergerak dari rasa peduli terhadap alam, lingkungan, dan sesama.'],
                ['title' => 'Gotong Royong', 'description' => 'Peduli alam, bergerak bersama seluruh lapisan masyarakat.'],
                ['title' => 'Tanggung Jawab', 'description' => 'Menjaga bumi adalah tanggung jawab bersama demi generasi mendatang.'],
                ['title' => 'Kejujuran & Transparansi', 'description' => 'Setiap kegiatan dan pengelolaan dana dicatat secara terbuka dan dapat dipertanggungjawabkan.'],
                ['title' => 'Independen', 'description' => 'Tidak berafiliasi secara organisatoris dengan partai politik mana pun.'],
                ['title' => 'Tindakan Nyata', 'description' => 'Tidak berhenti pada kata-kata, tetapi hadir lewat aksi nyata di lapangan.'],
            ],
            'motto' => 'Rawat Bumi, Hijaukan Negeri, Lestarikan Masa Depan.',
            'legal_summary' => 'YPLHI Darma Ayu adalah badan hukum yayasan yang sah dan terdaftar, berkedudukan di Kabupaten Indramayu, Provinsi Jawa Barat.',
            'legal_items' => [
                ['label' => 'Akta Pendirian', 'value' => 'Nomor 05, tanggal 5 November 2026 — Notaris Reni Devi Susanti, S.H., M.Kn.'],
                ['label' => 'SK Pengesahan Menteri Hukum RI', 'value' => 'AHU-0022803.AH.01.04.Tahun 2026, tanggal 9 November 2026'],
                ['label' => 'Daftar Yayasan', 'value' => 'AHU-0039845.AH.01.12.Tahun 2026'],
                ['label' => 'Nomor Induk Berusaha (NIB)', 'value' => '1011260071826, terbit 10 November 2026'],
                ['label' => 'NPWP', 'value' => '1000 0000 1193 7120 — KPP Pratama Indramayu'],
            ],

            // Visibilitas section
            'section_about_visible' => '1',
            'section_stats_visible' => '1',
            'section_programs_visible' => '1',
            'section_posts_visible' => '1',
            'section_gallery_visible' => '1',
            'section_team_visible' => '1',
            'section_partners_visible' => '1',
            'section_contact_visible' => '1',
            'section_visitor_counter_visible' => '1',
        ]);
    }

    private function seedPrograms(): void
    {
        $programs = [
            [
                'title' => 'Penghijauan & Pembibitan',
                'icon' => 'tree',
                'summary' => 'Penanaman dan pemeliharaan pohon di sepanjang jalan, lahan kritis, kawasan permukiman, fasilitas umum, serta wilayah yang membutuhkan penghijauan.',
                'content' => [
                    'Bidang Penghijauan menjadi langkah awal gerakan YPLHI Darma Ayu dalam memulihkan lingkungan. Kegiatan meliputi penanaman pohon, pembibitan, dan pemeliharaan tanaman agar setiap pohon yang ditanam dapat tumbuh dan memberi manfaat jangka panjang.',
                    'Selain penanaman, yayasan juga mendorong pelestarian kawasan hutan, sungai, dan sumber daya alam serta perlindungan keanekaragaman hayati bersama masyarakat dan instansi terkait.',
                ],
            ],
            [
                'title' => 'Pengelolaan Sampah & Daur Ulang',
                'icon' => 'recycle',
                'summary' => 'Gerakan Indonesia bebas sampah: edukasi pemilahan, bank sampah berbasis masyarakat, daur ulang, dan pengolahan sampah organik maupun anorganik.',
                'content' => [
                    'YPLHI Darma Ayu mendorong pengelolaan sampah dari sumbernya, terutama rumah tangga. Kegiatan meliputi edukasi pemilahan sampah, pengembangan bank sampah berbasis masyarakat, daur ulang, serta pengolahan sampah organik dan anorganik.',
                    'Melalui Gerakan Indonesia Bebas Sampah, yayasan mengajak masyarakat mengurangi timbulan sampah dan memanfaatkannya kembali menjadi barang yang bernilai guna.',
                ],
            ],
            [
                'title' => 'Pendidikan & Kampanye Lingkungan',
                'icon' => 'book',
                'summary' => 'Sosialisasi, pelatihan, seminar, diskusi, dan kampanye lingkungan untuk pelajar, pemuda, masyarakat, dan komunitas sejak usia dini.',
                'content' => [
                    'Kesadaran adalah awal dari perubahan. Bidang Pendidikan Lingkungan menyelenggarakan sosialisasi ke sekolah, masyarakat, dan komunitas, termasuk edukasi tentang pencemaran tanah, air, udara, dan laut.',
                    'Program ini juga bertujuan membangun generasi peduli bumi: menanamkan nilai tanggung jawab ekologis kepada generasi muda agar tumbuh menjadi pelopor pelestarian alam.',
                ],
            ],
            [
                'title' => 'Pelestarian Pesisir & Kelautan',
                'icon' => 'waves',
                'summary' => 'Kegiatan bersih pantai dan sungai, menjaga ekosistem laut, mengurangi pencemaran plastik, serta mendukung pelestarian kawasan pesisir.',
                'content' => [
                    'Sebagai yayasan yang berkedudukan di wilayah pesisir utara Jawa, YPLHI Darma Ayu memberi perhatian khusus pada lingkungan pesisir dan kelautan.',
                    'Kegiatan meliputi bersih pantai, sungai, jalan, dan fasilitas umum; menjaga ekosistem laut; mengurangi pencemaran plastik; serta mendukung pelestarian kawasan pesisir.',
                ],
            ],
            [
                'title' => 'Pengawasan & Advokasi Lingkungan',
                'icon' => 'shield',
                'summary' => 'Pemantauan dugaan pencemaran, termasuk limbah industri, serta penyampaian laporan dan rekomendasi kepada instansi berwenang.',
                'content' => [
                    'Bidang Pengawasan Lingkungan melakukan pemantauan dugaan pencemaran, pengumpulan informasi, dokumentasi, dan penyampaian laporan kepada instansi berwenang.',
                    'Yayasan berpartisipasi dalam upaya pencegahan pencemaran akibat limbah industri dan mendorong kepatuhan terhadap peraturan lingkungan hidup, dengan tetap menjunjung prinsip tidak menyebarkan informasi yang belum terverifikasi sebagai fakta.',
                ],
            ],
            [
                'title' => 'Sosial & Kemanusiaan',
                'icon' => 'heart',
                'summary' => 'Bantuan masyarakat, penggalangan donasi untuk kegiatan lingkungan dan kemanusiaan, serta kepedulian terhadap korban bencana.',
                'content' => [
                    'Kepedulian terhadap lingkungan berjalan seiring dengan kepedulian terhadap sesama. Bidang Sosial dan Kemanusiaan menyalurkan bantuan masyarakat dan kepedulian terhadap korban bencana.',
                    'Donasi diterima secara sukarela dan tidak mengikat, dicatat dalam pembukuan, digunakan sesuai tujuan penggalangan, dan dilaporkan kepada pihak terkait.',
                ],
            ],
            [
                'title' => 'Pemberdayaan Ekonomi Sirkular',
                'icon' => 'sprout',
                'summary' => 'Pengembangan produk daur ulang dan usaha berbasis lingkungan untuk meningkatkan kesejahteraan masyarakat.',
                'content' => [
                    'Bidang Pemberdayaan Ekonomi mengembangkan pemanfaatan sampah menjadi barang bernilai guna dan ekonomi melalui produk daur ulang serta usaha berbasis lingkungan.',
                    'Dengan pendekatan ekonomi sirkular, pelestarian lingkungan sekaligus menjadi peluang untuk meningkatkan kesejahteraan masyarakat.',
                ],
            ],
            [
                'title' => 'Kemitraan & Publikasi',
                'icon' => 'handshake',
                'summary' => 'Kerja sama dengan pemerintah, lembaga pendidikan, dunia usaha, dan komunitas, serta dokumentasi dan penyebaran informasi lingkungan.',
                'content' => [
                    'YPLHI Darma Ayu terbuka untuk bekerja sama dengan pemerintah, masyarakat, lembaga pendidikan, dunia usaha, dan organisasi lainnya dalam menjalankan program pelestarian lingkungan.',
                    'Bidang Kemitraan dan Publikasi juga mengelola dokumentasi, kampanye, serta penerbitan informasi dan publikasi kegiatan lingkungan.',
                ],
            ],
        ];

        foreach ($programs as $index => $program) {
            Program::query()->updateOrCreate(
                ['slug' => Str::slug($program['title'])],
                [
                    'title' => $program['title'],
                    'icon' => $program['icon'],
                    'summary' => $program['summary'],
                    'content' => collect($program['content'])->map(fn (string $paragraph): string => '<p>'.e($paragraph).'</p>')->implode(''),
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }
    }

    private function seedTeamMembers(): void
    {
        $members = [
            ['name' => 'H. Karmadi', 'position' => 'Ketua Dewan Pembina', 'group' => 'pembina', 'bio' => 'Memberikan arahan dan pertimbangan strategis terhadap kebijakan yayasan.'],
            ['name' => 'H. Suwirto', 'position' => 'Ketua Pengawas', 'group' => 'pengawas', 'bio' => 'Mengawasi kinerja pengurus, transparansi program, serta laporan keuangan.'],
            ['name' => 'Diman Suherman', 'position' => 'Ketua', 'group' => 'pengurus', 'bio' => 'Memimpin organisasi, mewakili yayasan, dan mengoordinasikan seluruh program kerja.'],
            ['name' => 'Wasim', 'position' => 'Wakil Ketua', 'group' => 'pengurus', 'bio' => null],
            ['name' => 'Mimin Sugiarto', 'position' => 'Sekretaris', 'group' => 'pengurus', 'bio' => 'Administrasi, surat-menyurat, arsip, notulen rapat, dan dokumentasi kegiatan.'],
            ['name' => 'Nastiyo', 'position' => 'Bendahara', 'group' => 'pengurus', 'bio' => 'Mengelola keuangan, pencatatan pemasukan-pengeluaran, dan laporan keuangan berkala.'],
            ['name' => 'Yon Haryono', 'position' => 'Bidang Kelautan dan Pesisir', 'group' => 'divisi', 'bio' => null],
            ['name' => 'Saman', 'position' => 'Bidang Penelitian Data dan Pemetaan Lingkungan', 'group' => 'divisi', 'bio' => null],
            ['name' => 'Tagi Wasdiantoro', 'position' => 'Bidang Penelitian Data dan Pemetaan Lingkungan', 'group' => 'divisi', 'bio' => null],
            ['name' => 'Ardiyanto', 'position' => 'Bidang Pengelolaan Sampah dan Daur Ulang', 'group' => 'divisi', 'bio' => null],
            ['name' => 'Heri Susanto', 'position' => 'Bidang Pendidikan dan Kampanye Lingkungan', 'group' => 'divisi', 'bio' => null],
        ];

        foreach ($members as $index => $member) {
            TeamMember::query()->updateOrCreate(
                ['name' => $member['name']],
                [...$member, 'sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }

    private function seedCategories(): void
    {
        foreach (['Berita', 'Artikel', 'Laporan Kegiatan'] as $name) {
            Category::query()->firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }
    }
}
