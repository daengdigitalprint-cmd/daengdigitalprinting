<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Draf artikel blog bertopik percetakan yang menautkan ke halaman layanan
 * Makassar. Disimpan sebagai DRAF: admin memeriksa lalu menerbitkannya
 * sendiri. Aman dijalankan ulang: artikel dengan slug yang sudah ada
 * tidak diubah.
 *
 *   php artisan db:seed --class=SeoBlogDraftsSeeder
 */
class SeoBlogDraftsSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = Blog::query()->value('author_id') ?? User::query()->value('id');
        if (! $authorId) {
            $this->command?->warn('Belum ada pengguna untuk penulis artikel; draf tidak dibuat.');

            return;
        }

        foreach ($this->articles() as $article) {
            $blog = Blog::firstOrCreate(
                ['slug' => $article['slug']],
                [
                    'title' => $article['title'],
                    'excerpt' => $article['excerpt'],
                    'content' => trim($article['content']),
                    'meta_title' => $article['title'],
                    'meta_description' => $article['excerpt'],
                    'meta_keywords' => $article['keywords'],
                    'status' => 'draft',
                    'is_featured' => false,
                    'published_at' => null,
                    'author_id' => $authorId,
                    'category_id' => Category::where('slug', $article['category'])->value('id'),
                ],
            );

            $this->command?->line(($blog->wasRecentlyCreated ? 'Dibuat (draf): ' : 'Sudah ada, dilewati: ') . $blog->title);
        }
    }

    /**
     * @return list<array<string, string>>
     */
    private function articles(): array
    {
        return [
            [
                'slug' => 'ukuran-banner-wisuda-yang-pas-untuk-foto',
                'category' => 'x-banner',
                'title' => 'Ukuran Banner Wisuda yang Pas untuk Foto: 60 x 160 cm atau 100 x 60 cm?',
                'excerpt' => 'Bingung memilih ukuran banner wisuda? Bandingkan ukuran 60 x 160 cm dan 100 x 60 cm, data yang perlu disiapkan, dan tips agar banner terlihat bagus di foto.',
                'keywords' => 'ukuran banner wisuda, banner wisuda 60x160, banner wisuda makassar, desain banner wisuda',
                'content' => <<<'HTML'
<p>Banner wisuda sudah menjadi bagian wajib dari foto bersama keluarga dan teman di hari kelulusan. Sebelum memesan, ada satu hal yang sering membuat bingung: ukuran mana yang paling pas? Artikel ini membandingkan dua ukuran yang paling sering dipesan dan memberi tips agar banner terlihat bagus di kamera.</p>

<h2>Ukuran 60 x 160 cm: berdiri setinggi badan</h2>
<p>Ukuran ini dipasang tegak di stand banner, sehingga tingginya kurang lebih setara dengan orang dewasa. Wisudawan bisa berdiri di samping banner tanpa harus memegangnya, dan foto satu badan terlihat seimbang. Ukuran 60 x 160 cm cocok untuk dipasang di depan gedung wisuda, di rumah saat syukuran, atau dibawa ke studio foto.</p>
<ul>
<li>Kelebihan: berdiri sendiri, terlihat jelas di foto ramai-ramai.</li>
<li>Perhatikan: butuh sedikit ruang dan stand harus dirakit di lokasi.</li>
</ul>

<h2>Ukuran 100 x 60 cm: mendatar dan mudah dipegang</h2>
<p>Banner mendatar ini biasanya dipegang bersama oleh wisudawan dan keluarga, atau diletakkan di meja. Karena lebih kecil, banner ini mudah dibawa dan cocok untuk foto setengah badan.</p>
<ul>
<li>Kelebihan: ringan, praktis, cocok untuk foto close-up.</li>
<li>Perhatikan: teks harus cukup besar karena bidangnya lebih kecil.</li>
</ul>

<h2>Data yang perlu disiapkan</h2>
<ul>
<li>Nama lengkap beserta gelar, misalnya S.Kep., S.Pd. atau S.T.</li>
<li>Jurusan, nama kampus atau sekolah, dan tanggal wisuda.</li>
<li>Foto wisudawan dengan resolusi cukup besar, sebaiknya bukan tangkapan layar.</li>
<li>Ucapan tambahan dari keluarga atau teman, bila ada.</li>
</ul>

<h2>Tips agar banner wisuda bagus di foto</h2>
<ul>
<li>Pilih warna latar yang kontras dengan warna toga agar wisudawan tidak tenggelam di foto.</li>
<li>Letakkan nama dan gelar di sepertiga atas banner, sejajar dengan wajah.</li>
<li>Jangan terlalu banyak teks: nama, gelar, kampus dan satu kalimat ucapan sudah cukup.</li>
<li>Pesan 2 sampai 3 hari sebelum wisuda, terutama saat musim wisuda ketika pesanan ramai.</li>
</ul>

<h2>Pesan banner wisuda di Makassar</h2>
<p>Daeng Digital Printing menyediakan template banner wisuda bertema Netflix, Spotify, Upin Ipin dan lainnya, atau desain custom sesuai keinginan. Harga sudah termasuk desain, cetak dan stand banner. Lihat pilihannya di halaman <a href="/banner-wisuda-makassar">Banner Wisuda Makassar</a>.</p>
HTML,
            ],
            [
                'slug' => 'flexi-china-280-vs-flexi-korea-340-bahan-spanduk',
                'category' => 'spanduk',
                'title' => 'Flexi China 280 vs Flexi Korea 340: Bahan Spanduk Mana yang Cocok?',
                'excerpt' => 'Perbedaan bahan spanduk flexi China 280 gram dan flexi Korea 340 gram, dari ketebalan, hasil cetak sampai kegunaan, agar Anda tidak salah pilih saat cetak spanduk.',
                'keywords' => 'bahan spanduk, flexi china 280, flexi korea 340, cetak spanduk makassar, bahan banner',
                'content' => <<<'HTML'
<p>Saat memesan spanduk atau banner, Anda biasanya ditanya mau bahan apa. Dua pilihan yang paling umum adalah flexi China 280 gram dan flexi Korea 340 gram. Keduanya sama-sama bahan flexi, tetapi berbeda ketebalan dan hasil cetaknya. Berikut perbandingannya.</p>

<h2>Apa itu bahan flexi?</h2>
<p>Flexi adalah bahan plastik (PVC) berlapis serat yang lentur, kuat dan tahan cuaca. Bahan ini paling banyak dipakai untuk spanduk, baliho, backdrop acara dan x-banner. Angka 280 atau 340 menunjukkan berat bahan dalam gram per meter persegi: semakin besar, semakin tebal.</p>

<h2>Flexi China 280 gram</h2>
<ul>
<li>Lebih tipis dan ringan, mudah dilipat dan dibawa.</li>
<li>Harga lebih hemat, cocok untuk pesanan banyak.</li>
<li>Hasil cetak cukup baik untuk dilihat dari jarak sedang hingga jauh.</li>
<li>Cocok untuk: spanduk promo warung, spanduk acara sekali pakai, penunjuk arah.</li>
</ul>

<h2>Flexi Korea 340 gram</h2>
<ul>
<li>Lebih tebal dan kaku, tidak mudah sobek atau melengkung.</li>
<li>Permukaan lebih halus sehingga warna dan detail gambar lebih tajam.</li>
<li>Lebih tahan lama untuk pemasangan berbulan-bulan di luar ruangan.</li>
<li>Cocok untuk: papan nama usaha, backdrop pelaminan, banner yang difoto dari dekat.</li>
</ul>

<h2>Cara memilih</h2>
<p>Tanyakan dua hal: berapa lama spanduk akan dipakai, dan dari jarak berapa spanduk akan dilihat. Untuk pemakaian singkat dan dilihat dari jauh, flexi 280 sudah cukup dan lebih hemat. Untuk pemakaian lama atau banner yang akan difoto dari dekat, pilih flexi 340.</p>

<h2>Tips agar spanduk awet</h2>
<ul>
<li>Minta mata ayam (ring) di setiap sudut dan setiap 50 cm agar tali tidak merobek bahan.</li>
<li>Pasang dengan tali yang kencang supaya spanduk tidak berkibar dan robek saat angin kencang.</li>
<li>Gulung, jangan dilipat, saat menyimpan agar tinta tidak retak.</li>
</ul>

<p>Ingin cetak spanduk di Makassar? Lihat pilihan ukuran dan bahan di halaman <a href="/cetak-spanduk-online-makassar">Cetak Spanduk Online Makassar</a>, atau untuk acara pernikahan di <a href="/banner-wedding-makassar">Banner Wedding Makassar</a>.</p>
HTML,
            ],
            [
                'slug' => 'stiker-chromo-vs-vinyl-untuk-label-produk-umkm',
                'category' => 'sticker',
                'title' => 'Stiker Chromo vs Vinyl: Mana yang Cocok untuk Label Produk UMKM?',
                'excerpt' => 'Panduan memilih bahan stiker label produk untuk UMKM: kapan memakai chromo yang hemat dan kapan memakai vinyl yang tahan air, plus tips ukuran dan desain label.',
                'keywords' => 'stiker label produk, stiker chromo, stiker vinyl, cetak stiker makassar, label kemasan umkm',
                'content' => <<<'HTML'
<p>Label yang rapi membuat produk UMKM terlihat lebih profesional dan dipercaya pembeli. Pertanyaan pertama saat mencetak label biasanya soal bahan: chromo atau vinyl? Keduanya punya kelebihan masing-masing, tergantung produk dan cara penyimpanannya.</p>

<h2>Stiker chromo: hemat dan tajam</h2>
<p>Chromo adalah stiker berbahan kertas dengan permukaan mengilap. Warna hasil cetaknya cerah dan detailnya tajam, sementara harganya paling hemat.</p>
<ul>
<li>Cocok untuk: label kemasan kering seperti keripik, kue kering, kopi bubuk, segel box dan stiker thank you.</li>
<li>Kekurangan: tidak tahan air dan mudah sobek bila terkena basah.</li>
</ul>

<h2>Stiker vinyl: tahan air dan awet</h2>
<p>Vinyl berbahan plastik sehingga tidak luntur dan tidak sobek saat terkena air atau embun.</p>
<ul>
<li>Cocok untuk: label botol minuman, sambal, produk yang disimpan di kulkas, dan stiker yang ditempel di luar ruangan.</li>
<li>Kekurangan: harganya sedikit lebih tinggi daripada chromo.</li>
</ul>

<h2>Memilih ukuran label</h2>
<p>Stiker label biasanya dicetak per lembar A3, lalu dipotong sesuai bentuk. Semakin kecil stikernya, semakin banyak isi per lembar. Sebagai gambaran, stiker bulat 5 x 5 cm berisi sekitar 50 pcs per lembar A3, sedangkan 3 x 3 cm bisa berisi lebih dari 100 pcs. Ukur dulu bagian kemasan yang akan ditempeli label sebelum menentukan ukuran.</p>

<h2>Isi yang sebaiknya ada di label produk</h2>
<ul>
<li>Logo dan nama produk yang mudah dibaca.</li>
<li>Varian rasa atau ukuran.</li>
<li>Komposisi, berat bersih dan tanggal kedaluwarsa.</li>
<li>Nomor izin seperti PIRT atau halal, bila sudah ada.</li>
<li>Kontak WhatsApp atau akun media sosial untuk pemesanan ulang.</li>
</ul>

<p>Butuh stiker label untuk produk Anda? Lihat pilihan bahan dan ukuran di halaman <a href="/cetak-stiker-makassar">Cetak Stiker Makassar</a>.</p>
HTML,
            ],
            [
                'slug' => 'cara-menyiapkan-file-desain-siap-cetak',
                'category' => 'banner',
                'title' => 'Cara Menyiapkan File Desain Siap Cetak agar Hasilnya Tidak Pecah',
                'excerpt' => 'Panduan singkat menyiapkan file desain untuk dicetak: resolusi, mode warna CMYK, ukuran dan bleed, format file, serta kesalahan yang sering membuat hasil cetak pecah.',
                'keywords' => 'file siap cetak, desain siap cetak, resolusi cetak, cmyk, percetakan makassar',
                'content' => <<<'HTML'
<p>Desain yang terlihat bagus di layar belum tentu bagus saat dicetak. Gambar bisa pecah, warna bisa berbeda, atau teks terpotong di tepi. Ikuti langkah berikut agar file Anda siap cetak dan hasilnya sesuai harapan.</p>

<h2>1. Gunakan ukuran sebenarnya</h2>
<p>Buat dokumen sesuai ukuran cetak, misalnya 60 x 160 cm untuk x-banner atau 9 x 5,5 cm untuk kartu nama. Mengubah ukuran desain kecil menjadi besar di akhir pengerjaan sering membuat gambar pecah.</p>

<h2>2. Perhatikan resolusi</h2>
<ul>
<li>Brosur, kartu nama dan stiker: sekitar 300 dpi.</li>
<li>Spanduk dan banner besar yang dilihat dari jauh: 72 sampai 150 dpi pada ukuran sebenarnya sudah cukup.</li>
<li>Hindari foto hasil tangkapan layar atau gambar dari media sosial yang sudah dikompres.</li>
</ul>

<h2>3. Pakai mode warna CMYK</h2>
<p>Layar menampilkan warna dalam RGB, sedangkan mesin cetak memakai tinta CMYK. Desain yang dibuat dalam RGB bisa terlihat lebih kusam saat dicetak, terutama warna neon dan biru terang. Ubah dokumen ke CMYK sejak awal agar perbedaannya bisa Anda lihat sebelum dicetak.</p>

<h2>4. Beri bleed dan jarak aman</h2>
<p>Bleed adalah kelebihan latar sekitar 3 mm di setiap sisi untuk area potong. Jarak aman adalah ruang kosong sekitar 3 mm di dalam garis potong. Letakkan teks dan logo penting di dalam jarak aman agar tidak terpotong.</p>

<h2>5. Simpan dengan format yang tepat</h2>
<ul>
<li>PDF berkualitas tinggi atau JPG kualitas maksimal untuk kebanyakan pesanan.</li>
<li>Ubah teks menjadi kurva (outline) bila memakai CorelDRAW atau Illustrator, supaya huruf tidak berubah.</li>
<li>Kirim file asli bila ingin kami bantu menyesuaikan desain.</li>
</ul>

<h2>Belum punya desain?</h2>
<p>Tidak masalah. Daeng Digital Printing bisa membantu membuat desain untuk <a href="/cetak-spanduk-online-makassar">spanduk</a>, <a href="/x-banner-makassar">x-banner</a>, <a href="/cetak-kartu-nama-makassar">kartu nama</a>, <a href="/cetak-stiker-makassar">stiker</a> dan <a href="/cetak-brosur-murah-makassar">brosur</a> di Makassar. Kirimkan isi dan konsepnya lewat WhatsApp, kami kirimkan contoh desain sebelum dicetak.</p>
HTML,
            ],
        ];
    }
}
