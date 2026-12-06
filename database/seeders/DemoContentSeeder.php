<?php

namespace Database\Seeders;

use App\Enums\PostStatus;
use App\Models\Category;
use App\Models\Post;
use App\Models\Statistic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data CONTOH untuk statistik dan berita, hanya untuk pengembangan/pratinjau.
 *
 * Tidak dipanggil oleh DatabaseSeeder. Jalankan manual:
 *   php artisan db:seed --class=DemoContentSeeder
 *
 * Semua angka dan berita di sini fiktif. Hapus atau ganti lewat panel admin
 * sebelum situs diumumkan ke publik. Berita contoh bertanda tag "contoh".
 *
 * Foto sampul (database/seeders/assets/posts) berasal dari Wikimedia Commons,
 * berlisensi CC0/domain publik (tanpa kewajiban atribusi), dan hanya ilustrasi
 * generik, bukan dokumentasi kegiatan yayasan. Foto sampul tidak ditimpa bila
 * sudah diganti lewat panel admin.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedStatistics();
        $this->seedPosts();
    }

    private function seedStatistics(): void
    {
        $statistics = [
            ['label' => 'Pohon Ditanam', 'value' => '1250', 'suffix' => '+', 'icon' => 'tree'],
            ['label' => 'Relawan Terlibat', 'value' => '320', 'suffix' => '+', 'icon' => 'users'],
            ['label' => 'Kegiatan Bersih Pantai', 'value' => '18', 'suffix' => null, 'icon' => 'waves'],
            ['label' => 'Sampah Terkelola (kg)', 'value' => '4800', 'suffix' => '+', 'icon' => 'recycle'],
        ];

        foreach ($statistics as $index => $statistic) {
            Statistic::query()->updateOrCreate(
                ['label' => $statistic['label']],
                [...$statistic, 'sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }

    private function seedPosts(): void
    {
        $authorId = User::query()->value('id');

        $posts = [
            [
                'category' => 'Berita',
                'title' => 'Aksi Tanam Pohon Perdana di Kawasan Pesisir Indramayu',
                'excerpt' => 'Relawan dan warga menanam ratusan bibit pohon sebagai langkah awal gerakan penghijauan yayasan.',
                'content' => '<p>Puluhan relawan bersama warga setempat menggelar aksi tanam pohon perdana di kawasan pesisir Indramayu. Kegiatan ini menjadi langkah awal gerakan penghijauan yang digagas YPLHI Darma Ayu.</p><p>Bibit yang ditanam dipilih sesuai kondisi tanah dan cuaca setempat agar tumbuh dengan baik. Setiap bibit diberi tanda dan akan dipantau secara berkala oleh kelompok warga.</p><h3>Mengapa penghijauan penting?</h3><p>Pohon menyerap karbon, menahan abrasi, menjaga sumber air, dan menjadi rumah bagi beragam makhluk hidup. Semakin banyak pohon yang tumbuh, semakin sehat lingkungan tempat kita hidup.</p>',
                'tags' => ['penghijauan', 'relawan', 'contoh'],
                'days_ago' => 3,
                'cover' => 'tanam',
            ],
            [
                'category' => 'Berita',
                'title' => 'Bank Sampah Warga: Mengubah Limbah Menjadi Nilai Ekonomi',
                'excerpt' => 'Pemilahan sampah dari rumah membuka peluang tambahan penghasilan sekaligus mengurangi timbunan sampah.',
                'content' => '<p>Gerakan bank sampah mengajak warga memilah sampah sejak dari rumah. Sampah anorganik yang sudah dipilah ditimbang, dicatat, dan ditabung atas nama setiap warga.</p><p>Selain mengurangi sampah yang berakhir di tempat pembuangan, program ini membangun kebiasaan baru: melihat sampah sebagai sumber daya.</p><ul><li>Pilah sampah organik dan anorganik</li><li>Bersihkan sebelum disetor</li><li>Catat tabungan sampah secara rutin</li></ul>',
                'tags' => ['bank sampah', 'daur ulang', 'contoh'],
                'days_ago' => 8,
                'cover' => 'sampah',
            ],
            [
                'category' => 'Artikel',
                'title' => 'Mengapa Mangrove Penting bagi Pesisir Kita',
                'excerpt' => 'Hutan mangrove menahan abrasi, menyaring polusi, dan menjadi tempat berkembang biak ikan dan kepiting.',
                'content' => '<p>Mangrove adalah benteng alami pesisir. Akarnya yang kokoh menahan gelombang dan lumpur, sehingga garis pantai tidak mudah terkikis.</p><h3>Manfaat utama mangrove</h3><ul><li>Menahan abrasi dan mengurangi dampak gelombang</li><li>Menjadi tempat pemijahan ikan, udang, dan kepiting</li><li>Menyimpan karbon dalam jumlah besar</li><li>Menyaring limbah sebelum masuk ke laut</li></ul><p>Menjaga mangrove berarti menjaga mata pencaharian nelayan dan keselamatan permukiman pesisir.</p>',
                'tags' => ['mangrove', 'pesisir', 'contoh'],
                'days_ago' => 14,
                'cover' => 'mangrove',
            ],
            [
                'category' => 'Artikel',
                'title' => 'Lima Langkah Sederhana Mengurangi Sampah Plastik di Rumah',
                'excerpt' => 'Perubahan kecil dalam kebiasaan harian bisa mengurangi plastik sekali pakai secara nyata.',
                'content' => '<p>Mengurangi sampah plastik tidak harus rumit. Mulailah dari kebiasaan kecil yang konsisten.</p><ol><li>Bawa tas belanja dan botol minum sendiri.</li><li>Tolak sedotan dan kantong plastik sekali pakai.</li><li>Pilih produk isi ulang atau kemasan besar.</li><li>Pakai wadah makan yang bisa dicuci ulang.</li><li>Pilah sampah dan setorkan plastik bersih ke bank sampah.</li></ol><p>Jika dilakukan bersama, langkah-langkah kecil ini berdampak besar bagi lingkungan sekitar.</p>',
                'tags' => ['plastik', 'tips', 'contoh'],
                'days_ago' => 21,
                'cover' => 'plastik',
            ],
            [
                'category' => 'Laporan Kegiatan',
                'title' => 'Laporan Kegiatan Bersih Pantai Bersama Pelajar',
                'excerpt' => 'Pelajar, guru, dan relawan membersihkan pantai dan mengumpulkan sampah untuk dipilah.',
                'content' => '<p>Kegiatan bersih pantai diikuti pelajar, guru, relawan, dan warga sekitar. Sampah yang terkumpul dipilah berdasarkan jenisnya dan sebagian disetorkan ke bank sampah.</p><h3>Ringkasan kegiatan</h3><ul><li>Pembukaan dan pengarahan singkat</li><li>Pembersihan area pantai per kelompok</li><li>Pemilahan dan penimbangan sampah</li><li>Diskusi tentang asal sampah laut</li></ul><p>Terima kasih kepada seluruh peserta yang telah meluangkan waktu untuk bumi.</p>',
                'tags' => ['bersih pantai', 'pelajar', 'contoh'],
                'days_ago' => 30,
                'cover' => 'pantai',
            ],
            [
                'category' => 'Berita',
                'title' => 'Kampanye Sekolah Peduli Bumi untuk Generasi Muda',
                'excerpt' => 'Edukasi lingkungan di sekolah menanamkan kebiasaan peduli alam sejak dini.',
                'content' => '<p>Kampanye Sekolah Peduli Bumi menghadirkan materi pengenalan lingkungan, praktik memilah sampah, dan menanam pohon bersama siswa.</p><p>Generasi muda adalah kunci keberlanjutan. Dengan pemahaman dan kebiasaan yang tepat sejak dini, mereka akan tumbuh sebagai pelopor pelestarian alam di lingkungannya.</p>',
                'tags' => ['edukasi', 'sekolah', 'contoh'],
                'days_ago' => 40,
                'cover' => 'sekolah',
            ],
        ];

        foreach ($posts as $post) {
            $category = Category::query()->firstOrCreate(
                ['slug' => Str::slug($post['category'])],
                ['name' => $post['category']],
            );

            $record = Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'category_id' => $category->id,
                    'user_id' => $authorId,
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'content' => $post['content'],
                    'tags' => $post['tags'],
                    'status' => PostStatus::Published,
                    'published_at' => now()->subDays($post['days_ago']),
                ],
            );

            $this->attachCover($record, $post['cover']);
        }
    }

    private function attachCover(Post $post, string $name): void
    {
        $source = database_path("seeders/assets/posts/{$name}.jpg");

        if (filled($post->cover_image) || ! File::exists($source)) {
            return;
        }

        $path = "posts/demo-{$name}.jpg";
        Storage::disk('public')->put($path, File::get($source));

        $post->update(['cover_image' => $path]);
    }
}
