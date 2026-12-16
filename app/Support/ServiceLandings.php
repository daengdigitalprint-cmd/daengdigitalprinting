<?php

namespace App\Support;

/**
 * Isi halaman layanan lokal ("<layanan> Makassar") yang dirender oleh
 * resources/js/pages/ServiceLanding.vue. Satu entri = satu halaman, satu
 * kata kunci utama. Fakta (bahan, ukuran, lama proses) mengikuti deskripsi
 * produk di toko; harga diambil dari produk yang cocok, bukan ditulis di sini.
 *
 * Kunci produk:
 * - terms:    kata pada nama produk yang ditampilkan di halaman
 * - exclude:  kata pada nama produk yang tidak boleh tampil
 * - fallback: kata cadangan bila tidak ada produk yang cocok
 */
class ServiceLandings
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'cetak-stiker-makassar' => [
                'name' => 'Cetak Stiker Makassar',
                'title' => 'Cetak Stiker Makassar Murah - Stiker Label Produk & Segel',
                'description' => 'Cetak stiker di Makassar untuk label produk, segel kemasan, olshop dan UMKM. Bahan chromo atau vinyl, cutting bulat/kotak, pesan online dan bisa diantar.',
                'keywords' => 'cetak stiker makassar, stiker label makassar, stiker label produk makassar, stiker segel makassar, cetak stiker murah makassar',
                'intro' => 'Cetak stiker label produk, stiker segel kemasan dan stiker logo usaha di Makassar. Cocok untuk UMKM, olshop, kuliner dan hampers, dengan potongan rapi sesuai bentuk desain.',
                'whatsapp' => 'Halo Daeng Digital Printing, saya mau tanya cetak stiker label.',
                'terms' => ['stiker', 'sticker', 'label'],
                'exclude' => ['wisuda', 'x-banner'],
                'fallback' => [],
                'sections' => [
                    [
                        'heading' => 'Jenis Stiker yang Bisa Dicetak',
                        'cards' => [
                            ['title' => 'Stiker Label Produk', 'text' => 'Label untuk botol, toples, pouch dan kemasan makanan. Tampilkan logo, nama produk, komposisi atau tanggal kedaluwarsa.'],
                            ['title' => 'Stiker Segel Kemasan', 'text' => 'Stiker kecil untuk menyegel box dan plastik kemasan agar terlihat rapi dan meyakinkan pembeli.'],
                            ['title' => 'Stiker Logo & Thank You', 'text' => 'Stiker logo usaha atau ucapan terima kasih untuk paket olshop, tas belanja dan hampers.'],
                            ['title' => 'Stiker Bulat Cutting', 'text' => 'Stiker dengan potongan bulat (kiss cut) sehingga mudah dikelupas satu per satu dari lembarannya.'],
                        ],
                    ],
                    [
                        'heading' => 'Bahan Stiker: Chromo atau Vinyl?',
                        'paragraphs' => [
                            'Stiker chromo berbahan kertas dengan permukaan mengilap. Harganya paling hemat dan hasil cetaknya tajam, cocok untuk label kemasan kering, segel box dan stiker thank you. Chromo tidak tahan air, jadi kurang cocok untuk botol minuman dingin.',
                            'Stiker vinyl berbahan plastik sehingga lebih tahan air dan tidak mudah sobek. Pilih vinyl untuk label botol, produk yang disimpan di kulkas atau stiker yang ditempel di luar ruangan.',
                        ],
                    ],
                    [
                        'heading' => 'Ukuran Stiker Bulat per Lembar A3',
                        'paragraphs' => ['Stiker dicetak per lembar A3. Semakin kecil ukurannya, semakin banyak isi per lembar:'],
                        'table' => [
                            'head' => ['Ukuran stiker', 'Isi per lembar A3'],
                            'rows' => [['3 x 3 cm', '126 pcs'], ['4 x 4 cm', '70 pcs'], ['5 x 5 cm', '50 pcs'], ['6 x 6 cm', '35 pcs'], ['7 x 7 cm', '24 pcs'], ['8 x 8 cm', '15 pcs']],
                        ],
                    ],
                ],
                'steps' => [
                    'Pilih produk stiker di bawah atau chat kami untuk ukuran dan bahan lain.',
                    'Kirim file desain atau minta dibantu desain lewat WhatsApp.',
                    'Periksa contoh desain, lalu lakukan pembayaran.',
                    'Stiker dicetak dan dipotong, lalu bisa diambil di toko atau dikirim.',
                ],
                'faqs' => [
                    ['q' => 'Berapa lama proses cetak stiker di Makassar?', 'a' => 'Cetak stiker label umumnya selesai 1 sampai 3 hari kerja setelah desain disetujui, tergantung jumlah dan jenis potongan.'],
                    ['q' => 'Berapa minimal pemesanan stiker?', 'a' => 'Untuk stiker label bulat, pemesanan dihitung per lembar A3 dengan minimal sekitar 100 pcs stiker. Jumlah isi per lembar mengikuti ukuran stiker.'],
                    ['q' => 'Apakah stiker chromo tahan air?', 'a' => 'Tidak. Chromo berbahan kertas dan tidak tahan air. Untuk label botol atau produk yang terkena air, pilih bahan vinyl.'],
                    ['q' => 'Apakah bisa dibantu membuat desain stiker?', 'a' => 'Bisa. Kirimkan logo, nama usaha, warna dan informasi yang ingin dicantumkan lewat WhatsApp, kami kirimkan contoh desainnya.'],
                ],
            ],

            'cetak-kartu-nama-makassar' => [
                'name' => 'Cetak Kartu Nama Makassar',
                'title' => 'Cetak Kartu Nama Makassar Murah - Isi 100 Lembar',
                'description' => 'Cetak kartu nama di Makassar dengan art paper 260 gram, ukuran 9 x 5,5 cm, 1 atau 2 sisi, isi 100 lembar. Bisa juga thank you card. Pesan online, ambil atau kirim.',
                'keywords' => 'cetak kartu nama makassar, kartu nama murah makassar, bikin kartu nama makassar, thank you card makassar, kartu nama 2 sisi',
                'intro' => 'Cetak kartu nama untuk karyawan, pemilik usaha dan freelancer di Makassar. Kertas art paper 260 gram yang tebal dan mengilap, bisa satu sisi atau bolak-balik.',
                'whatsapp' => 'Halo Daeng Digital Printing, saya mau cetak kartu nama.',
                'terms' => ['kartu nama', 'thank you card', 'business card'],
                'exclude' => [],
                'fallback' => [],
                'sections' => [
                    [
                        'heading' => 'Spesifikasi Kartu Nama',
                        'table' => [
                            'head' => ['Keterangan', 'Detail'],
                            'rows' => [
                                ['Ukuran', '9 x 5,5 cm (ukuran standar kartu nama)'],
                                ['Bahan', 'Art paper / kingstruk 260 gram, permukaan glossy'],
                                ['Sisi cetak', '1 sisi atau 2 sisi (bolak-balik)'],
                                ['Isi', '100 lembar per box'],
                            ],
                        ],
                    ],
                    [
                        'heading' => 'Tips Desain Kartu Nama yang Mudah Dibaca',
                        'items' => [
                            'Cantumkan nama, jabatan, nomor WhatsApp, email dan alamat atau akun media sosial usaha.',
                            'Gunakan ukuran huruf minimal 7 pt agar tetap terbaca setelah dicetak.',
                            'Beri jarak aman sekitar 3 mm dari tepi kartu supaya teks tidak terpotong.',
                            'Manfaatkan sisi belakang untuk logo, QR code katalog atau peta lokasi toko.',
                        ],
                    ],
                    [
                        'heading' => 'Bisa Juga untuk Thank You Card',
                        'paragraphs' => ['Ukuran dan bahan yang sama cocok untuk thank you card olshop. Selipkan di setiap paket berisi ucapan terima kasih, kode diskon atau ajakan memberi ulasan.'],
                    ],
                ],
                'steps' => [
                    'Pilih produk kartu nama dan variasi 1 sisi atau 2 sisi.',
                    'Kirim desain atau data kartu nama lewat WhatsApp.',
                    'Periksa contoh desain sebelum dicetak.',
                    'Kartu nama dicetak, dipotong rapi dan siap diambil atau dikirim.',
                ],
                'faqs' => [
                    ['q' => 'Berapa isi satu kali cetak kartu nama?', 'a' => 'Satu pesanan berisi 100 lembar kartu nama ukuran 9 x 5,5 cm.'],
                    ['q' => 'Apakah kartu nama bisa dicetak bolak-balik?', 'a' => 'Bisa. Pilih variasi 2 sisi untuk mencetak bagian depan dan belakang kartu.'],
                    ['q' => 'Saya belum punya desain, apakah bisa dibantu?', 'a' => 'Bisa. Kirimkan nama, jabatan, kontak dan logo lewat WhatsApp, kami bantu buatkan desainnya.'],
                    ['q' => 'Bisakah satu desain untuk beberapa nama karyawan?', 'a' => 'Bisa. Kirimkan daftar nama dan jabatannya, setiap nama dihitung sebagai satu pesanan 100 lembar.'],
                ],
            ],

            'x-banner-makassar' => [
                'name' => 'X-Banner & Roll Up Banner Makassar',
                'title' => 'X-Banner & Roll Up Banner Makassar - Cetak Plus Stand',
                'description' => 'Cetak x-banner dan roll up banner di Makassar ukuran 60 x 160 cm, sudah termasuk stand. Untuk promosi toko, pameran, kantor dan acara. Pesan online, bisa diantar.',
                'keywords' => 'x banner makassar, cetak x banner makassar, roll up banner makassar, standing banner makassar, x banner murah makassar',
                'intro' => 'X-banner dan roll up banner adalah media promosi berdiri yang ringkas dan mudah dipindah. Kami cetak di Makassar lengkap dengan stand-nya, siap dipasang di toko, kantor, pameran atau acara.',
                'whatsapp' => 'Halo Daeng Digital Printing, saya mau tanya cetak x-banner / roll up banner.',
                'terms' => ['x-banner', 'x banner', 'roll up', 'roll banner', 'standing banner'],
                'exclude' => [],
                'fallback' => [],
                'sections' => [
                    [
                        'heading' => 'X-Banner atau Roll Up Banner?',
                        'table' => [
                            'head' => ['', 'X-Banner', 'Roll Up Banner'],
                            'rows' => [
                                ['Ukuran umum', '60 x 160 cm', '60 x 160 cm'],
                                ['Stand', 'Rangka X dari plastik fiber, ringan', 'Aluminium, banner tergulung di dalam stand'],
                                ['Kelebihan', 'Paling hemat, mudah dirakit', 'Lebih kokoh dan rapi, banner terlindungi saat dibawa'],
                                ['Cocok untuk', 'Promo toko, wisuda, acara sekali pakai', 'Pameran, kantor, bank, mal, dipakai berulang'],
                            ],
                        ],
                    ],
                    [
                        'heading' => 'Pilihan Bahan',
                        'items' => [
                            'Flexi China 280 gram: pilihan hemat untuk pemakaian umum.',
                            'Flexi Korea 340 gram: lebih tebal, hasil cetak lebih tajam.',
                            'Albatros: permukaan halus dan tidak mengilap, cocok untuk roll up banner yang dilihat dari dekat.',
                        ],
                    ],
                    [
                        'heading' => 'Tips Desain Banner Berdiri',
                        'items' => [
                            'Taruh pesan utama dan logo di sepertiga atas, sejajar dengan pandangan mata.',
                            'Gunakan huruf besar dan maksimal 3 sampai 4 poin informasi.',
                            'Sisakan ruang kosong di bagian bawah karena sering tertutup meja atau barang.',
                            'Tambahkan QR code ke WhatsApp atau katalog agar pengunjung bisa langsung menghubungi.',
                        ],
                    ],
                ],
                'steps' => [
                    'Pilih x-banner atau roll up banner di bawah.',
                    'Kirim desain atau minta dibantu desain lewat WhatsApp.',
                    'Setujui desain dan lakukan pembayaran.',
                    'Banner dicetak dan dipasang di stand, siap diambil atau dikirim.',
                ],
                'faqs' => [
                    ['q' => 'Apakah harga x-banner sudah termasuk stand?', 'a' => 'Ya, x-banner dan roll up banner di halaman ini sudah termasuk stand. Detailnya ada di deskripsi masing-masing produk.'],
                    ['q' => 'Berapa lama proses cetak x-banner?', 'a' => 'Layanan one day service: pesanan yang masuk sebelum pukul 15.00 WITA diproses hari itu juga, setelahnya diproses keesokan harinya.'],
                    ['q' => 'Bisakah ganti banner saja tanpa beli stand baru?', 'a' => 'Bisa. Chat kami lewat WhatsApp untuk cetak banner pengganti sesuai ukuran stand yang Anda miliki.'],
                    ['q' => 'Apakah x-banner bisa dipakai di luar ruangan?', 'a' => 'Bisa untuk sementara, misalnya di depan toko. Stand x-banner ringan sehingga sebaiknya diberi pemberat atau dipasang di tempat yang tidak terlalu berangin.'],
                ],
            ],

            'banner-ulang-tahun-makassar' => [
                'name' => 'Banner Ulang Tahun Makassar',
                'title' => 'Banner Ulang Tahun Makassar - Backdrop & Banner Ultah Custom',
                'description' => 'Cetak banner ulang tahun di Makassar: backdrop pesta, banner ucapan dan photobooth ultah anak maupun dewasa. Desain custom dengan nama dan foto, pesan lewat WhatsApp.',
                'keywords' => 'banner ulang tahun makassar, banner ultah makassar, backdrop ulang tahun makassar, cetak banner ulang tahun, banner birthday makassar',
                'intro' => 'Bikin pesta ulang tahun lebih meriah dengan banner custom berisi nama, usia dan foto yang berulang tahun. Kami cetak backdrop, banner ucapan dan banner photobooth untuk ultah anak, remaja maupun dewasa di Makassar.',
                'whatsapp' => 'Halo Daeng Digital Printing, saya mau cetak banner ulang tahun.',
                'terms' => ['ulang tahun', 'ultah', 'birthday'],
                'exclude' => [],
                'fallback' => ['banner', 'spanduk', 'backdrop'],
                'fallbackExclude' => ['wisuda'],
                'sections' => [
                    [
                        'heading' => 'Jenis Banner Ulang Tahun',
                        'cards' => [
                            ['title' => 'Backdrop Pesta', 'text' => 'Banner besar di belakang meja kue sebagai latar utama foto, dengan tema karakter, warna favorit atau konsep elegan.'],
                            ['title' => 'Banner Ucapan', 'text' => 'Spanduk "Happy Birthday" berisi nama dan usia, dipasang di dinding rumah, kafe atau sekolah.'],
                            ['title' => 'Banner Photobooth', 'text' => 'Latar foto untuk tamu, bisa ditambah frame atau tagar agar foto mudah dibagikan.'],
                            ['title' => 'Standing Banner Ucapan', 'text' => 'Banner berdiri 60 x 160 cm dengan foto yang berulang tahun, praktis dipindah dan dipakai lagi.'],
                        ],
                    ],
                    [
                        'heading' => 'Ukuran Banner Ulang Tahun yang Umum',
                        'table' => [
                            'head' => ['Kegunaan', 'Ukuran umum'],
                            'rows' => [
                                ['Standing banner ucapan', '60 x 160 cm'],
                                ['Banner ucapan dinding', '1 x 2 m atau 1 x 3 m'],
                                ['Backdrop meja kue', '2 x 2 m sampai 3 x 2 m'],
                                ['Photobooth', '2 x 2 m'],
                            ],
                        ],
                    ],
                    [
                        'heading' => 'Data yang Perlu Disiapkan',
                        'items' => [
                            'Nama dan usia yang berulang tahun.',
                            'Tema atau karakter favorit dan warna yang diinginkan.',
                            'Foto dengan resolusi cukup besar (bukan hasil tangkapan layar).',
                            'Tanggal acara dan ukuran area pemasangan.',
                        ],
                    ],
                ],
                'steps' => [
                    'Hubungi kami lewat WhatsApp dengan jenis banner, ukuran dan tanggal acara.',
                    'Kirim nama, usia, tema dan foto untuk desain.',
                    'Periksa contoh desain dan minta revisi bila perlu.',
                    'Banner dicetak dan bisa diambil di toko atau dikirim ke alamat Anda.',
                ],
                'faqs' => [
                    ['q' => 'Berapa lama banner ulang tahun selesai?', 'a' => 'Setelah desain disetujui, banner umumnya selesai dalam 1 hari kerja. Sebaiknya pesan 2 sampai 3 hari sebelum acara agar ada waktu untuk revisi desain.'],
                    ['q' => 'Apakah bisa memakai foto dan karakter favorit anak?', 'a' => 'Bisa. Kirimkan foto dan tema yang diinginkan, kami sesuaikan desainnya.'],
                    ['q' => 'Bahan apa yang dipakai untuk banner ulang tahun?', 'a' => 'Umumnya flexi yang kuat dan warnanya tajam. Untuk banner yang difoto dari dekat, tanyakan pilihan bahan dengan hasil cetak lebih halus.'],
                    ['q' => 'Apakah banner bisa dikirim ke rumah atau kafe?', 'a' => 'Bisa diambil di toko atau dikirim ke alamat Anda di Makassar dan sekitarnya.'],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }
}
