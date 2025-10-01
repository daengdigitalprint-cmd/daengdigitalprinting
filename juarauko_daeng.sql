-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 04 Sep 2025 pada 07.40
-- Versi server: 10.5.29-MariaDB-cll-lve
-- Versi PHP: 8.4.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `juarauko_daeng`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `province_id` bigint(20) UNSIGNED DEFAULT NULL,
  `province_name` varchar(255) DEFAULT NULL,
  `city_id` bigint(20) UNSIGNED DEFAULT NULL,
  `district_id` bigint(20) UNSIGNED DEFAULT NULL,
  `district_name` varchar(255) DEFAULT NULL,
  `subdistrict_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subdistrict_name` varchar(255) DEFAULT NULL,
  `city_name` varchar(255) DEFAULT NULL,
  `city` varchar(255) NOT NULL,
  `postal_code` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bank_accounts`
--

CREATE TABLE `bank_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `account_number` varchar(255) NOT NULL,
  `account_name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bank_accounts`
--

INSERT INTO `bank_accounts` (`id`, `bank_name`, `account_number`, `account_name`, `logo`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Bank BCA', '1234567890', 'PT. TokoKu Indonesia', '/images/bca-logo.png', 1, 0, '2025-08-28 14:22:47', '2025-08-28 14:22:47'),
(2, 'Bank Mandiri', '0987654321', 'PT. TokoKu Indonesia', '/images/mandiri-logo.png', 1, 1, '2025-08-28 14:22:47', '2025-08-28 14:22:47'),
(3, 'Bank BNI', '1122334455', 'PT. TokoKu Indonesia', '/images/bni-logo.png', 1, 2, '2025-08-28 14:22:47', '2025-08-28 14:22:47'),
(4, 'Bank BRI', '5566778899', 'PT. TokoKu Indonesia', '/images/bri-logo.png', 0, 3, '2025-08-28 14:22:47', '2025-08-28 14:22:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'main',
  `position` varchar(255) NOT NULL DEFAULT 'left',
  `button_text` varchar(255) DEFAULT NULL,
  `button_url` varchar(255) DEFAULT NULL,
  `badge_text` varchar(255) DEFAULT NULL,
  `badge_position` varchar(255) NOT NULL DEFAULT 'top-right',
  `gradient_from` varchar(255) NOT NULL DEFAULT 'blue-600',
  `gradient_to` varchar(255) NOT NULL DEFAULT 'blue-700',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `banners`
--

INSERT INTO `banners` (`id`, `title`, `description`, `image`, `type`, `position`, `button_text`, `button_url`, `badge_text`, `badge_position`, `gradient_from`, `gradient_to`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(5, 'banner2', NULL, 'banners/z9O7geVmqrzrLe8ZlXdWFwssHgND64G71YtmPlAS.png', 'small', 'left', NULL, NULL, NULL, 'top-right', 'blue-600', 'blue-700', 1, 0, '2025-08-28 14:54:11', '2025-08-28 14:54:11'),
(6, 'banner3', NULL, 'banners/NqGuuXa2gCF0LYzGkYYAumyO7YP8cmoQNrjQ10aL.png', 'small', 'left', NULL, NULL, NULL, 'top-right', 'blue-600', 'blue-700', 1, 0, '2025-08-28 14:54:46', '2025-08-28 14:54:46'),
(8, 'Banner Utama', NULL, 'banners/vZy4P3aYF5UFO03OEiT17z4YWaVgXBE1CItbsnQO.jpg', 'main', 'left', NULL, NULL, NULL, 'top-right', 'blue-600', 'blue-700', 1, 0, '2025-09-02 02:27:34', '2025-09-02 02:27:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `view_count` int(11) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `is_featured`, `view_count`, `published_at`, `author_id`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 'Tips Memilih Kertas yang Tepat untuk Digital Printing', 'tips-memilih-kertas-yang-tepat-untuk-digital-printing', 'Pemilihan kertas yang tepat sangat penting untuk hasil digital printing yang optimal. Artikel ini akan membahas berbagai jenis kertas dan penggunaannya.', '<h2>Pentingnya Memilih Kertas yang Tepat</h2>\r\n        <p>Dalam dunia digital printing, pemilihan kertas yang tepat sangat menentukan kualitas hasil akhir. Kertas yang salah dapat menyebabkan hasil cetak yang tidak optimal, bahkan bisa merusak mesin printer.</p>\r\n        \r\n        <h3>Jenis Kertas untuk Digital Printing</h3>\r\n        <ul>\r\n            <li><strong>Kertas HVS:</strong> Cocok untuk dokumen umum dan brosur</li>\r\n            <li><strong>Kertas Art Paper:</strong> Ideal untuk brosur premium dan katalog</li>\r\n            <li><strong>Kertas Glossy:</strong> Memberikan efek mengkilap pada foto</li>\r\n            <li><strong>Kertas Matte:</strong> Memberikan efek halus tanpa kilau</li>\r\n        </ul>\r\n        \r\n        <h3>Tips Memilih Kertas</h3>\r\n        <p>Pertimbangkan faktor-faktor berikut saat memilih kertas:</p>\r\n        <ul>\r\n            <li>Gramatur yang sesuai dengan kebutuhan</li>\r\n            <li>Tekstur permukaan yang diinginkan</li>\r\n            <li>Kemampuan menyerap tinta</li>\r\n            <li>Daya tahan dan ketahanan terhadap cuaca</li>\r\n        </ul>', 'blog-images/zef9iPRHEPGONqAVqUkViAZayxlCFf8bSXGHsgu4.jpg', 'Tips Memilih Kertas yang Tepat untuk Digital Printing', 'Pemilihan kertas yang tepat sangat penting untuk hasil digital printing yang optimal. Artikel ini akan membahas berbagai jenis kertas dan penggunaannya.', 'digital printing, banner, sticker, brosur, kalender, x-banner', 'published', 1, 4, '2025-08-26 19:36:00', 3, 1, '2025-08-28 19:36:59', '2025-08-29 01:10:02'),
(2, 'Cara Membuat Desain Banner yang Menarik dan Efektif', 'cara-membuat-desain-banner-yang-menarik-dan-efektif', 'Banner yang menarik dapat meningkatkan engagement dan conversion rate. Pelajari tips dan trik membuat desain banner yang efektif.', '<h2>Desain Banner yang Menarik</h2>\r\n        <p>Banner yang menarik dapat meningkatkan engagement dan conversion rate secara signifikan. Berikut adalah tips untuk membuat desain banner yang efektif.</p>\r\n        \r\n        <h3>Prinsip Desain Banner</h3>\r\n        <ul>\r\n            <li><strong>Hierarchy Visual:</strong> Buat hierarki informasi yang jelas</li>\r\n            <li><strong>Kontras Warna:</strong> Gunakan kontras yang kuat untuk readability</li>\r\n            <li><strong>Typography:</strong> Pilih font yang mudah dibaca dari jauh</li>\r\n            <li><strong>White Space:</strong> Berikan ruang bernafas pada desain</li>\r\n        </ul>\r\n        \r\n        <h3>Ukuran dan Resolusi</h3>\r\n        <p>Pastikan desain memiliki resolusi yang cukup untuk ukuran cetak yang diinginkan. Untuk banner outdoor, gunakan resolusi minimal 150 DPI.</p>', 'blog-images/iDVlIfhdQC4isZhsyurp6PLiUuPqe4VXrrt7agEM.jpg', 'Cara Membuat Desain Banner yang Menarik dan Efektif', 'Banner yang menarik dapat meningkatkan engagement dan conversion rate. Pelajari tips dan trik membuat desain banner yang efektif.', 'desain, banner, marketing, visual, bisnis, kreatif', 'published', 1, 13, '2025-08-23 19:36:00', 3, 1, '2025-08-28 19:36:59', '2025-09-03 10:08:03'),
(3, 'Perbedaan Sticker Vinyl Indoor dan Outdoor', 'perbedaan-sticker-vinyl-indoor-dan-outdoor', 'Sticker vinyl indoor dan outdoor memiliki karakteristik yang berbeda. Ketahui perbedaannya untuk memilih produk yang tepat.', '<h2>Sticker Vinyl Indoor vs Outdoor</h2>\r\n        <p>Sticker vinyl indoor dan outdoor memiliki karakteristik yang berbeda. Memahami perbedaannya akan membantu Anda memilih produk yang tepat untuk kebutuhan Anda.</p>\r\n        \r\n        <h3>Sticker Vinyl Indoor</h3>\r\n        <ul>\r\n            <li>Lebih tipis dan fleksibel</li>\r\n            <li>Harga lebih ekonomis</li>\r\n            <li>Cocok untuk penggunaan dalam ruangan</li>\r\n            <li>Tahan hingga 2-3 tahun</li>\r\n        </ul>\r\n        \r\n        <h3>Sticker Vinyl Outdoor</h3>\r\n        <ul>\r\n            <li>Lebih tebal dan tahan lama</li>\r\n            <li>Tahan terhadap cuaca ekstrem</li>\r\n            <li>Cocok untuk penggunaan luar ruangan</li>\r\n            <li>Tahan hingga 5-7 tahun</li>\r\n        </ul>', 'blog-images/wFZ2b5zrifnv6mp62iwfFKLQTjr6ADTlgZiPvn3T.jpg', 'Perbedaan Sticker Vinyl Indoor dan Outdoor', 'Sticker vinyl indoor dan outdoor memiliki karakteristik yang berbeda. Ketahui perbedaannya untuk memilih produk yang tepat.', 'digital printing, banner, sticker, brosur, kalender, x-banner', 'published', 1, 4, '2025-08-20 19:36:00', 3, 3, '2025-08-28 19:36:59', '2025-08-29 01:18:53'),
(4, 'Panduan Lengkap Cetak Brosur Berkualitas Tinggi', 'panduan-lengkap-cetak-brosur-berkualitas-tinggi', 'Brosur adalah media promosi yang efektif. Pelajari cara membuat dan mencetak brosur dengan kualitas terbaik.', '<h2>Cetak Brosur Berkualitas Tinggi</h2>\r\n        <p>Brosur adalah media promosi yang efektif dan terjangkau. Berikut adalah panduan lengkap untuk membuat dan mencetak brosur dengan kualitas terbaik.</p>\r\n        \r\n        <h3>Persiapan Desain</h3>\r\n        <ul>\r\n            <li>Gunakan software desain grafis profesional</li>\r\n            <li>Set resolusi minimal 300 DPI</li>\r\n            <li>Gunakan mode warna CMYK</li>\r\n            <li>Buat bleeds untuk hasil cetak yang rapi</li>\r\n        </ul>\r\n        \r\n        <h3>Pemilihan Kertas</h3>\r\n        <p>Pilih kertas yang sesuai dengan budget dan kebutuhan. Kertas art paper 150gsm adalah pilihan yang populer untuk brosur.</p>', 'blog-images/4rmrwFPMZeYfiKc6nmLKJB24kPiFRw8lBZvXTPXF.jpg', 'Panduan Lengkap Cetak Brosur Berkualitas Tinggi', 'Brosur adalah media promosi yang efektif. Pelajari cara membuat dan mencetak brosur dengan kualitas terbaik.', 'digital printing, banner, sticker, brosur, kalender, x-banner', 'published', 0, 2, '2025-08-18 19:36:00', 3, 4, '2025-08-28 19:36:59', '2025-09-03 10:07:56'),
(5, 'Inovasi Desain Kalender 2025 yang Unik dan Kreatif', 'inovasi-desain-kalender-2025-yang-unik-dan-kreatif', 'Kalender tidak hanya berfungsi sebagai penunjuk waktu, tapi juga bisa menjadi media promosi yang menarik.', '<h2>Desain Kalender 2025 yang Kreatif</h2>\r\n        <p>Kalender tidak hanya berfungsi sebagai penunjuk waktu, tapi juga bisa menjadi media promosi yang menarik dan bermanfaat sepanjang tahun.</p>\r\n        \r\n        <h3>Ide Desain Kalender</h3>\r\n        <ul>\r\n            <li>Kalender dinding dengan foto produk</li>\r\n            <li>Kalender meja dengan tips bisnis</li>\r\n            <li>Kalender saku dengan informasi kontak</li>\r\n            <li>Kalender custom sesuai tema perusahaan</li>\r\n        </ul>\r\n        \r\n        <h3>Manfaat Kalender Promosi</h3>\r\n        <p>Kalender promosi memberikan exposure yang konsisten sepanjang tahun, meningkatkan brand awareness dan customer engagement.</p>', 'blog-images/YMXFjaAi69oG3ailqnRrpibPtwr8pX6qukIVV4vH.jpg', 'Inovasi Desain Kalender 2025 yang Unik dan Kreatif', 'Kalender tidak hanya berfungsi sebagai penunjuk waktu, tapi juga bisa menjadi media promosi yang menarik.', 'digital printing, banner, sticker, brosur, kalender, x-banner', 'published', 0, 0, '2025-08-16 19:36:00', 3, 5, '2025-08-28 19:36:59', '2025-08-29 01:13:32'),
(6, 'Cetak Banner Wisuda di Makassar: Desain Elegan untuk Momen Spesial', 'cetak-banner-wisuda-di-makassar-desain-elegan-untuk-momen-spesial', 'Ingin membuat momen wisuda semakin berkesan? Daeng Digital Printing siap membantu Anda dengan layanan cetak banner wisuda di Makassar yang elegan, berkualitas, dan cepat. Pilihan desain menarik, bahan terbaik, serta harga terjangkau menjadikan banner wisuda Anda lebih istimewa untuk dirayakan bersama keluarga dan sahabat.', '<p>Wisuda adalah salah satu momen paling berkesan dalam hidup. Setelah bertahun-tahun berjuang menyelesaikan studi, akhirnya datang hari di mana toga dikenakan dan rasa bangga menyelimuti diri serta keluarga. Nah, salah satu hal yang tak kalah penting untuk meramaikan momen ini adalah <strong>banner wisuda</strong>. Selain jadi latar foto, banner juga bisa menjadi simbol ucapan selamat yang penuh arti.</p><p>Kalau kamu sedang mencari tempat <strong>cetak banner wisuda di Makassar</strong>, tenang saja—banyak pilihan menarik dengan desain elegan dan harga yang tetap ramah di kantong.</p><h2>Kenapa Banner Wisuda Itu Penting?</h2><p>Banner bukan sekadar kain bergambar besar. Untuk wisuda, banner punya peran khusus:</p><p><strong>Menyampaikan ucapan selamat</strong> dari keluarga atau sahabat.</p><p><strong>Mempercantik suasana acara</strong>, apalagi jika dipajang di depan rumah atau tempat resepsi.</p><p><strong>Menjadi spot foto keren</strong> untuk kenangan seumur hidup.</p><p>Bayangkan, setelah upacara, semua kerabat berkumpul, lalu berfoto di depan banner yang desainnya elegan. Foto itu akan jadi dokumentasi yang berharga, kan?</p><h2>Pilihan Desain Banner Wisuda</h2><p>Setiap orang punya gaya sendiri, tapi ada beberapa desain banner yang selalu jadi favorit:</p><p><strong>Desain Elegan Minimalis</strong><br>Dominasi warna hitam, emas, atau navy dengan tulisan tegas—memberi kesan mewah tapi tetap simpel.</p><p><strong>Desain Ceria dan Colorful</strong><br>Cocok untuk wisuda mahasiswa muda, penuh warna pastel atau kombinasi cerah yang menyenangkan.</p><p><strong>Desain Custom dengan Foto</strong><br>Banner yang dilengkapi foto wisudawan/ wisudawati, ditambah ucapan pribadi dari keluarga. Ini paling sering dipilih karena terasa lebih personal.</p><p><strong>Desain Formal Akademik</strong><br>Menggunakan elemen resmi seperti lambang universitas, toga, dan latar belakang klasik—pas banget untuk kesan profesional.</p><h2>Tips Memesan Cetak Banner Wisuda di Makassar</h2><p>Agar hasilnya maksimal, perhatikan beberapa hal berikut:</p><p><strong>Tentukan ukuran</strong> sesuai kebutuhan (misalnya 1x2 meter atau 2x3 meter).</p><p><strong>Pilih bahan yang tepat</strong>. Flexi Korea biasanya lebih halus dan awet dibandingkan flexi China.</p><p><strong>Gunakan resolusi foto tinggi</strong> supaya hasil cetakan tidak pecah.</p><p><strong>Pesan lebih awal</strong>, jangan mepet hari H, agar ada waktu revisi desain jika diperlukan.</p><h2>Kenapa Harus Cetak di Makassar?</h2><p>Kalau kamu berdomisili di Makassar, mencetak banner wisuda di percetakan lokal punya banyak keuntungan:</p><p><strong>Proses lebih cepat</strong>, bisa jadi dalam hitungan jam.</p><p><strong>Biaya lebih hemat</strong>, karena tidak ada ongkir dari luar kota.</p><p><strong>Bisa konsultasi langsung</strong> dengan desainer untuk hasil yang lebih memuaskan.</p><p>Di Makassar sendiri, sudah banyak percetakan digital printing yang menyediakan layanan cetak banner dengan berbagai pilihan harga dan kualitas.</p><h2>Penutup</h2><p>Wisuda adalah momen yang layak dirayakan dengan penuh gaya. Banner elegan akan membuat perayaan semakin berkesan, baik untuk pribadi maupun keluarga. Jadi, kalau kamu butuh <strong>cetak banner wisuda di Makassar</strong>, pastikan pilih percetakan terpercaya yang bisa memberikan desain menarik, bahan berkualitas, dan hasil cetakan yang memuaskan.</p><p>Karena pada akhirnya, banner bukan hanya sekadar kain bergambar, tapi juga <strong>bagian dari kenangan spesial dalam hidupmu</strong>.</p>', 'blog-images/3fAFXM3ivGJtpOOesv2yfXkO91zW5gzXhGFWQ0Ly.jpg', 'Cetak Banner Wisuda di Makassar: Desain Elegan untuk Momen Spesial', 'Ingin membuat momen wisuda semakin berkesan? Daeng Digital Printing siap membantu Anda dengan layanan cetak banner wisuda di Makassar yang elegan, berkualitas, dan cepat. Pilihan desain menarik, bahan terbaik, serta harga terjangkau menjadikan banner wisuda Anda lebih istimewa untuk dirayakan bersama keluarga dan sahabat.', 'Cetak Banner Wisuda Makassar, digital printing, banner wisuda keren makassar,', 'published', 0, 7, '2025-08-13 19:36:00', 3, 6, '2025-08-28 19:36:59', '2025-09-03 10:07:34'),
(8, 'Tips Kesehatan Mental di Era Digital', 'tips-kesehatan-mental-di-era-digital', 'Bagaimana menjaga kesehatan mental di tengah pesatnya perkembangan teknologi digital.', '<p>Era digital membawa banyak kemudahan, namun juga tantangan baru untuk kesehatan mental kita. Artikel ini membahas strategi praktis untuk menjaga keseimbangan hidup di dunia yang semakin terhubung.</p><h2>Dampak Teknologi pada Mental</h2><p>Penggunaan media sosial yang berlebihan dapat mempengaruhi mood dan self-esteem. Penting untuk mengenali tanda-tandanya.</p>', 'blog-images/HKjWjONNaunjFHaStIbLOXqwXP9eWAdzhWDxqaYU.jpg', NULL, NULL, 'kesehatan, mental, digital, teknologi, wellbeing, stress', 'published', 1, 95, '2025-08-29 00:30:00', 1, NULL, '2025-08-28 22:15:17', '2025-09-03 10:35:58'),
(9, 'Perkembangan AI dalam Industri Kreatif', 'perkembangan-ai-dalam-industri-kreatif', 'Eksplorasi bagaimana kecerdasan buatan mengubah landscape industri kreatif modern.', '<p>Artificial Intelligence (AI) telah merevolusi berbagai aspek kehidupan, termasuk industri kreatif. Dari desain grafis hingga penulisan konten, AI membuka peluang baru sekaligus tantangan.</p><h2>AI dalam Desain</h2><p>Tools AI seperti DALL-E dan Midjourney memungkinkan creator untuk menghasilkan visual yang menakjubkan dengan cepat.</p>', 'blog-images/KGb6JTGGuhCcVWlQ3t7RbQ4ryPaWlnBSV04DRIXe.jpg', NULL, NULL, 'AI, teknologi, kreatif, desain, inovasi, digital', 'published', 0, 234, '2025-08-25 22:15:00', 1, NULL, '2025-08-28 22:15:17', '2025-08-29 01:07:57'),
(10, 'Bagaimana Digital Printing Membantu Promosi UMKM di Makassar', 'bagaimana-digital-printing-membantu-promosi-umkm-di-makassar', 'Promosi UMKM di Makassar kini semakin mudah dengan layanan Daeng digital printing. Dari spanduk, banner, hingga label produk, semua bisa dicetak dengan desain menarik, kualitas tinggi, dan harga ramah di kantong. Jadikan usaha Anda lebih menonjol di tengah persaingan bisnis lokal.', '<p><strong>UMKM di Makassar</strong> terus tumbuh pesat. Dari usaha kuliner, fashion, hingga jasa kreatif, semua berlomba menarik perhatian pelanggan. Nah, di era serba visual seperti sekarang, cara promosi nggak bisa asal-asalan. Salah satu kunci biar produk UMKM makin dikenal adalah lewat <strong>digital printing</strong>.</p><h2>Kenapa Digital Printing Jadi Penting untuk UMKM?</h2><p>Digital printing bukan cuma soal cetak spanduk atau banner. Lebih dari itu, teknologi cetak ini bisa bikin materi promosi jadi lebih menarik, cepat dibuat, dan tentunya ramah di kantong. UMKM biasanya butuh promosi yang <strong>efektif tapi tetap hemat biaya</strong>, dan di sinilah digital printing jadi solusi.</p><h2>Bentuk Promosi UMKM yang Bisa Dibantu Digital Printing</h2><p><strong>Spanduk &amp; Banner</strong><br>Cocok banget buat usaha kuliner di pinggir jalan atau kafe baru. Dengan desain yang eye-catching, orang bisa langsung tahu produk yang dijual.</p><p><strong>Poster &amp; Brosur</strong><br>Untuk usaha fashion atau jasa, brosur berisi promo atau katalog produk bisa jadi cara cepat memperkenalkan bisnis.</p><p><strong>Stiker &amp; Label Produk</strong><br>UMKM makanan dan minuman pasti butuh label kemasan yang keren. Digital printing bisa bikin stiker full color dengan hasil tajam dan tahan lama.</p><p><strong>Kartu Nama &amp; Voucher</strong><br>Jangan remehkan kartu nama. Buat pelaku UMKM, ini bisa jadi cara formal memperkenalkan usaha. Ditambah voucher promo, makin menarik pelanggan.</p><h2>Keuntungan Digital Printing untuk UMKM di Makassar</h2><p><strong>Proses Cepat</strong><br>UMKM nggak perlu nunggu lama. Cetak hari ini, bisa jadi besok.</p><p><strong>Harga Terjangkau</strong><br>Cocok untuk budget UMKM yang masih terbatas.</p><p><strong>Bisa Custom Desain</strong><br>Setiap bisnis punya ciri khas. Dengan digital printing, desain bisa disesuaikan sesuai branding.</p><p><strong>Kualitas Tinggi</strong><br>Warna tajam, hasil cetak jelas, bikin produk UMKM terlihat lebih profesional.</p><h2>Daeng digital printing sebagai Partner UMKM</h2><p>Bisa dibilang, digital printing adalah <strong>partner strategis</strong> untuk UMKM di Makassar. Mulai dari peluncuran produk baru, event promosi, sampai branding jangka panjang—semua bisa didukung dengan materi cetakan yang menarik.</p><p>Dengan materi promosi yang rapi dan profesional, usaha kecil bisa terlihat besar dan lebih dipercaya konsumen.</p><h2>Penutup</h2><p>Promosi adalah nyawa dari UMKM. Tanpa promosi yang tepat, produk sebagus apapun bisa tenggelam di tengah persaingan. Nah, lewat <strong>digital printing di Makassar</strong>, UMKM punya cara mudah dan efektif untuk tampil beda, menarik perhatian, dan membangun brand yang kuat.</p><p>Jadi, buat para pelaku usaha kecil—saatnya manfaatkan digital printing untuk melesatkan bisnismu ke level berikutnya. 🚀</p>', 'blog-images/rhZmLNALez1Kpe4YZ4RlLG2aGtUp9VMyHREyHoeZ.jpg', NULL, NULL, 'marketing, digital, UMKM Makassar, bisnis, sosial media, strategi', 'published', 0, 180, '2025-08-24 22:15:00', 1, NULL, '2025-08-28 22:15:17', '2025-09-03 10:13:26'),
(11, '5 Contoh UMKM Kuliner di Indonesia yang Paling Menjanjikan', '5-contoh-umkm-kuliner-di-indonesia-yang-paling-menjanjikan', 'UMKM kuliner Indonesia tetap jadi pilihan tepat. Artikel ini membahas definisi UMKM, kategori Usaha Mikro–Kecil–Menengah, serta contoh usaha kuliner berpotensi seperti frozen food, coffee shop, warung makan, catering, dan bakery. Temukan cara inovasi produk, kualitas layanan, dan manajemen operasional menekan biaya sambil mendorong pertumbuhan bisnis kuliner UMKM.', '<p>UMKM kuliner telah menjadi magnet investasi bagi banyak pelaku usaha di Indonesia. Dengan variasi produk yang tidak pernah kehilangan daya tarik, sektor ini terus berkembang dan tetap relevan di segala zaman. UMKM, singkatan dari Usaha Mikro, Kecil, dan Menengah, menjadi motor penggerak ekonomi nasional. Berikut pembahasan mendalam tentang UMKM, kategori-kat keterkaitannya, serta contoh-contoh usaha kuliner yang patut dipertimbangkan bagi Anda yang ingin terjun ke dunia bisnis makanan.</p><h2><strong>Apa itu UMKM?</strong></h2><p>UMKM adalah format bisnis yang dijalankan oleh perseorangan atau badan usaha milik perseorangan, dibentuk untuk meningkatkan produktivitas sesuai dengan ketentuan hukum yang berlaku. Tidak semua jenis usaha memenuhi kriteria sebagai UMKM, sehingga definisi ini menekankan kepatuhan pada regulasi yang berlaku. Singkatnya, tidak semua usaha perseorangan otomatis bisa disebut UMKM.</p><h2><strong>Kategori UMKM</strong></h2><p>Sebelum kita menelusuri contoh UMKM kuliner, mari pahami dulu kategori-kategori dasar dalam UMKM. Sesuai dengan singkatannya, UMKM terdiri dari tiga level utama:</p><ul><li><strong>Usaha Mikro</strong>: Dikenal sebagai tingkat paling kecil dengan batasan aset atau keuntungan bersih sekitar Rp50 juta. Ciri khasnya biasanya tidak rapi secara administrasi, sehingga akses ke pembiayaan melalui perbankan relatif sulit. Contoh konvensionalnya: pangkas rambut, warung nasi sederhana, bensin eceran, tambal ban, hingga warung kelontong.</li><li><strong>Usaha Kecil</strong>: Memiliki skala lebih besar namun tetap sederhana, dengan pendapatan tahunan di bawah Rp300 juta. Ciri khasnya meliputi pembukuan yang sederhana atau belum ada, keterbatasan modal, serta bukan pemain ekspor-impor. Contoh umumnya mencakup laundry, tukang jahit, salon, toko pakaian, dan rumah makan pinggiran.</li><li><strong>Usaha Menengah</strong>: Level yang lebih mapan dengan pembukuan terstruktur, laba bersih terpantau, serta aset cukup besar, biasanya sekitar Rp500 juta per bulan. Meskipun bukan bagian dari payung perusahaan besar, tenaga kerja umumnya sudah mendapatkan manfaat jaminan kesehatan dan hak-hak bekerja yang lebih jelas.</li></ul><h2><strong>Contoh Usaha UMKM Kuliner di Indonesia</strong></h2><p>Bisnis kuliner menjadi salah satu pilihan yang paling banyak diminati karena daya tariknya yang konsisten. Namun, tetap penting untuk berinovasi agar mampu bertahan dan tumbuh. Berikut beberapa contoh UMKM kuliner yang memiliki potensi besar, terutama jika dikelola dengan strategi yang tepat:</p><h3><strong>1) Frozen Food</strong></h3><p>Bisnis frozen food tengah berkembang pesat karena tren kemudahan dan kenyamanan. Konsumen cenderung menyukai produk praktis yang tetap lezat dan higienis. Peluang besar bagi ibu rumah tangga maupun pelaku UMKM untuk menjalankan usaha dari rumah dengan modal yang relatif terjangkau. Keunggulannya meliputi jangkauan pasar yang luas, harga yang ekonomis, serta kemudahan distribusi. Selain itu, produk beku cenderung tahan lama, memudahkan perencanaan persediaan dan penjualan.</p><h3><strong>2) Coffee Shop / Cafe</strong></h3><p>Bisnis kafe menawarkan potensi pendapatan yang cukup stabil karena kopi adalah minuman andalan yang banyak diminati. Kafe bukan hanya tempat minum, tetapi juga destinasi untuk ngobrol, rapat, atau momen santai bersama keluarga. Keberhasilan sebuah kafe sering bergantung pada kualitas kopi serta kenyamanan tempatnya. Untuk mendukung operasional, banyak pelaku UMKM memilih bekerja sama dengan pemasok bubuk minuman berkualitas, seperti varian bubuk kopi dengan berbagai rasa. Keunggulan tambahan bisa datang dari pilihan menu pendamping yang menarik serta atmosphere yang nyaman bagi pengunjung.</p><h3><strong>3) Warung Makan</strong></h3><p>Warung makan pinggir jalan tetap menjadi pilihan andalan karena harga bersahabat dan sajian yang beragam. Konsepnya meliputi bakso, mie ayam, masakan Padang, atau kuliner daerah lainnya. Keberhasilan warung makan sering kali berasal dari konsistensi rasa, pelayanan cepat, serta lokasi strategis yang mudah dijangkau. Potensi ekspansi bisa datang ketika reputasi rasa terjaga dan sistem operasionalnya semakin terstruktur.</p><h3><strong>4) Catering</strong></h3><p>Layanan katering menonjol karena kemampuan menyajikan hidangan rumahan dalam jumlah cukup besar untuk acara tertentu. Umumnya modal awal tidak terlalu besar jika rumah jadi basis produksi, dengan fokus pada kemampuan memasak ragam menu yang bisa dikustomisasi sesuai kebutuhan pelanggan. Catering termasuk UMKM menengah yang bisa berkembang dengan peningkatan kapasitas produksi dan peningkatan kualitas layanan.</p><h3><strong>5) Bakery / Toko Roti</strong></h3><p>Usaha bakery menjadi contoh UMKM kuliner yang relatif stabil dengan peluang ekspansi ke jaringan toko roti atau patungan modal untuk fasilitas produksi yang lebih luas. Roti adalah makanan yang dicari sepanjang hari—sarapan, pendamping makan, atau camilan. Permintaan yang konsisten membuat bakery punya peluang pertumbuhan yang kuat, terlebih jika penawaran produk inovatif dan daya tarik estetika produk meningkat.</p><h2><strong>Kesimpulan</strong></h2><p>UMKM kuliner tetap menjadi tulang punggung ekonomi sektor mikro, kecil, dan menengah di Indonesia. Meskipun banyak jenis usaha kuliner yang populer, beberapa contoh di atas menunjukkan bagaimana inovasi, kualitas, dan layanan yang konsisten bisa membuat suatu usaha kuliner menonjol di pasar yang kompetitif. Pelaku UMKM kuliner disarankan untuk terus mengembangkan produk, menjaga standar kebersihan dan keamanan pangan, serta membangun strategi operasional yang efisien agar bisnis tidak mudah tergilas oleh persaingan zaman.</p>', 'blog-images/UuGoe3BJ7P0FOCEoQrL3g8NQch3foWe3oOsgdzfU.jpg', '5 Contoh UMKM Kuliner di Indonesia yang Paling Menjanjikan', 'UMKM kuliner Indonesia tetap jadi pilihan tepat. Artikel ini membahas definisi UMKM, kategori Usaha Mikro–Kecil–Menengah, serta contoh usaha kuliner berpotensi seperti frozen food, coffee shop, warung makan, catering, dan bakery. Temukan cara inovasi produk, kualitas layanan, dan manajemen operasional menekan biaya sambil mendorong pertumbuhan bisnis kuliner UMKM.', '5 Contoh UMKM Kuliner, UMKM Kuliner, Usaha Menjanjikan', 'published', 0, 3, '2025-09-02 18:35:00', 3, 1, '2025-09-03 10:35:28', '2025-09-03 10:41:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('daeng_digital_printing_cache_rajaongkir_cities_province_33', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:24:{i:0;a:4:{s:2:\"id\";i:649;s:4:\"name\";s:8:\"BANTAENG\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:1;a:4:{s:2:\"id\";i:650;s:4:\"name\";s:5:\"BARRU\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:2;a:4:{s:2:\"id\";i:676;s:4:\"name\";s:4:\"BONE\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:3;a:4:{s:2:\"id\";i:651;s:4:\"name\";s:9:\"BULUKUMBA\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:4;a:4:{s:2:\"id\";i:652;s:4:\"name\";s:8:\"ENREKANG\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:5;a:4:{s:2:\"id\";i:673;s:4:\"name\";s:4:\"GOWA\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:6;a:4:{s:2:\"id\";i:653;s:4:\"name\";s:9:\"JENEPONTO\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:7;a:4:{s:2:\"id\";i:679;s:4:\"name\";s:17:\"KEPULAUAN SELAYAR\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:8;a:4:{s:2:\"id\";i:684;s:4:\"name\";s:4:\"LUWU\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:9;a:4:{s:2:\"id\";i:685;s:4:\"name\";s:10:\"LUWU TIMUR\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:10;a:4:{s:2:\"id\";i:686;s:4:\"name\";s:10:\"LUWU UTARA\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:11;a:4:{s:2:\"id\";i:648;s:4:\"name\";s:8:\"MAKASSAR\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:12;a:4:{s:2:\"id\";i:659;s:4:\"name\";s:5:\"MAROS\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:13;a:4:{s:2:\"id\";i:663;s:4:\"name\";s:6:\"PALOPO\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:14;a:4:{s:2:\"id\";i:680;s:4:\"name\";s:20:\"PANGKAJENE KEPULAUAN\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:15;a:4:{s:2:\"id\";i:683;s:4:\"name\";s:8:\"PAREPARE\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:16;a:4:{s:2:\"id\";i:664;s:4:\"name\";s:7:\"PINRANG\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:17;a:4:{s:2:\"id\";i:667;s:4:\"name\";s:17:\"SIDENRENG RAPPANG\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:18;a:4:{s:2:\"id\";i:671;s:4:\"name\";s:6:\"SINJAI\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:19;a:4:{s:2:\"id\";i:678;s:4:\"name\";s:7:\"SOPPENG\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:20;a:4:{s:2:\"id\";i:674;s:4:\"name\";s:7:\"TAKALAR\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:21;a:4:{s:2:\"id\";i:654;s:4:\"name\";s:11:\"TANA TORAJA\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:22;a:4:{s:2:\"id\";i:655;s:4:\"name\";s:12:\"TORAJA UTARA\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}i:23;a:4:{s:2:\"id\";i:670;s:4:\"name\";s:4:\"WAJO\";s:4:\"type\";s:0:\"\";s:11:\"postal_code\";s:0:\"\";}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1756811187);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 1, '2025-08-29 01:33:36', '2025-08-29 01:33:36'),
(2, 3, 17, 1, '2025-09-02 02:23:42', '2025-09-02 02:23:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_popular` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `is_active`, `is_popular`, `created_at`, `updated_at`) VALUES
(1, 'Banner', 'banner', 'Gadget dan perangkat elektronik terbaru', 'categories/5uKm7RUnzxckdzXdjCwWwRuoQMG8VM3cBrBTZN76.png', 1, 1, '2025-08-28 14:21:25', '2025-08-28 14:50:39'),
(2, 'Spanduk', 'spanduk', 'Produk kesehatan dan kebugaran', 'categories/nEVqUJc6U1f2xIzkdyumgNMzsjZVaNwSPOxQ6ln0.png', 1, 0, '2025-08-28 14:21:25', '2025-08-28 14:50:54'),
(3, 'Sticker', 'sticker', 'Pakaian dan aksesoris trendy', 'categories/NeTvSR6l8hQP6BxwPwtcOGrHpfHaojU4YU85AzWb.png', 1, 1, '2025-08-28 14:21:25', '2025-08-28 14:51:08'),
(4, 'Brosur', 'brosur', 'Buku dan alat tulis', 'categories/gqL3e9nKh199x0FKca3SXT5KwOFGikxJECH9j5SB.png', 1, 1, '2025-08-28 14:21:25', '2025-08-28 14:51:47'),
(5, 'Kalender', 'kalender', 'Makanan dan minuman sehat', 'categories/w381PvOG1zGswF2guzIKSEY8gAY99x7xz07xm193.png', 1, 1, '2025-08-28 14:21:25', '2025-08-28 14:52:07'),
(6, 'X-Banner', 'x-banner', 'Peralatan dan dekorasi rumah', 'categories/Gq43RSog28LAwEgl7eCnkq5bOW2xEJRggSeY4OSs.png', 1, 1, '2025-08-28 14:21:25', '2025-08-28 14:52:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `digital_downloads`
--

CREATE TABLE `digital_downloads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `download_token` varchar(255) NOT NULL,
  `download_count` int(11) NOT NULL DEFAULT 0,
  `last_downloaded_at` timestamp NULL DEFAULT NULL,
  `is_expired` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `flash_sales`
--

CREATE TABLE `flash_sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `discount_price` decimal(10,2) NOT NULL,
  `start_at` datetime DEFAULT NULL,
  `end_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `flash_sales`
--

INSERT INTO `flash_sales` (`id`, `product_id`, `discount_price`, `start_at`, `end_at`, `is_active`, `created_at`, `updated_at`) VALUES
(11, 1, 80000.00, '2025-09-01 17:56:00', '2025-09-05 17:56:00', 1, '2025-09-02 02:56:52', '2025-09-02 02:56:52'),
(12, 2, 80000.00, '2025-09-01 17:57:00', '2025-09-06 17:57:00', 1, '2025-09-02 02:57:19', '2025-09-02 02:57:19'),
(13, 3, 80000.00, '2025-09-01 17:57:00', '2025-09-06 17:57:00', 1, '2025-09-02 02:57:35', '2025-09-02 02:57:35'),
(14, 4, 80000.00, '2025-09-01 17:57:00', '2025-09-06 17:57:00', 1, '2025-09-02 02:57:49', '2025-09-02 02:57:49'),
(15, 5, 80000.00, '2025-09-01 17:57:00', '2025-09-06 17:57:00', 1, '2025-09-02 02:58:05', '2025-09-02 02:58:05'),
(16, 6, 80000.00, '2025-09-01 17:58:00', '2025-09-06 17:58:00', 1, '2025-09-02 02:58:24', '2025-09-02 02:58:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_01_01_000003_create_categories_table', 1),
(5, '2024_01_01_000004_create_products_table', 1),
(6, '2024_01_01_000005_create_carts_table', 1),
(7, '2025_01_27_000000_create_store_couriers_table', 1),
(8, '2025_07_26_063958_add_is_admin_to_users_table', 1),
(9, '2025_07_26_075036_create_orders_table', 1),
(10, '2025_07_26_075045_create_promos_table', 1),
(11, '2025_07_26_075658_create_order_items_table', 1),
(12, '2025_07_26_082938_create_flash_sales_table', 1),
(13, '2025_07_26_110209_add_images_to_products_table', 1),
(14, '2025_07_26_114447_add_product_details_and_specifications_to_products_table', 1),
(15, '2025_07_26_120946_create_product_field_templates_table', 1),
(16, '2025_07_26_124256_add_slug_to_products_table', 1),
(17, '2025_07_26_124334_add_slug_to_categories_table', 1),
(18, '2025_07_26_142004_add_original_price_and_weight_to_products_table', 1),
(19, '2025_07_26_161356_create_product_likes_table', 1),
(20, '2025_07_27_022723_update_categories_is_popular_default', 1),
(21, '2025_07_27_023140_create_sliders_table', 1),
(22, '2025_07_27_040126_add_avatar_to_users_table', 1),
(23, '2025_07_27_041015_add_phone_to_users_table', 1),
(24, '2025_07_27_041951_create_addresses_table', 1),
(25, '2025_07_27_071617_add_rajaongkir_fields_to_addresses_table', 1),
(26, '2025_07_27_080631_create_bank_accounts_table', 1),
(27, '2025_07_27_083649_update_orders_table_for_new_structure', 1),
(28, '2025_07_27_131126_add_delivered_at_to_orders_table', 1),
(29, '2025_07_27_133733_update_orders_status_enum_add_delivered', 1),
(30, '2025_07_27_145959_create_ratings_table', 1),
(31, '2025_07_27_161116_add_district_and_subdistrict_to_addresses_table', 1),
(32, '2025_07_28_041335_add_digital_fields_to_products_table', 1),
(33, '2025_07_28_041432_create_digital_downloads_table', 1),
(34, '2025_08_28_215457_create_banners_table', 1),
(35, '2025_08_29_033130_create_blogs_table', 2),
(36, '2025_08_29_094206_add_shopee_link_to_products_table', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `total` int(11) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','completed','cancelled') DEFAULT 'pending',
  `payment_method` varchar(255) NOT NULL,
  `shipping_address` text NOT NULL,
  `shipping_method` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`shipping_method`)),
  `bank_account` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bank_account`)),
  `voucher_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`voucher_data`)),
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `product_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`product_details`)),
  `specifications` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specifications`)),
  `price` decimal(10,2) NOT NULL,
  `original_price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `weight` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_digital` tinyint(1) NOT NULL DEFAULT 0,
  `digital_file_path` text DEFAULT NULL,
  `digital_file_name` varchar(255) DEFAULT NULL,
  `digital_file_size` varchar(255) DEFAULT NULL,
  `digital_instructions` text DEFAULT NULL,
  `digital_download_limit` int(11) DEFAULT NULL,
  `digital_expires_at` timestamp NULL DEFAULT NULL,
  `shopee_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `product_details`, `specifications`, `price`, `original_price`, `stock`, `weight`, `image`, `images`, `category_id`, `is_featured`, `is_active`, `is_digital`, `digital_file_path`, `digital_file_name`, `digital_file_size`, `digital_instructions`, `digital_download_limit`, `digital_expires_at`, `shopee_link`, `created_at`, `updated_at`) VALUES
(1, 'Banner Wisuda Tema Netflix Makassar', 'banner-wisuda-tema-netflix-makassar', 'Percantik momen spesial wisudamu dengan Banner Wisuda Custom ukuran 60x160 cm. Jasa cetak banner wisuda Makassar ini cocok untuk dekorasi di acara wisuda pribadi, sekolah, kampus, maupun sebagai ucapan selamat kepada orang tersayang.\r\n\r\nUkuran: 60 x 160 cm\r\nBahan Banner:\r\nFlexy China 280 gram\r\nFlexy Korea 340 gram (lebih tebal, hasil cetak lebih tajam)\r\nTiang/Stand: Plastik fiber berkualitas – ringan, mudah dipasang, dan tahan lama\r\n\r\nCara Pemesanan:\r\nSiapkan desain/banner wisuda yang ingin dicetak atau bisa di desainkan chat admin untuk pengiriman file\r\n\r\nProses & Layanan:\r\nOne Day Service\r\nOrder sebelum 15.00 WITA: diproses hari ini, dikirim besok\r\nOrder setelah 15.00 WITA: diproses esok hari, dikirim lusa\r\n\r\nGaransi Tukar\r\nDesain tidak sesuai? Bisa ditukar dalam 1x24 jam setelah diterima', '[]', '[]', 80000.00, 115000.00, 50, 2000, 'products/Q9XmvomsblgKmZctwWq1Q0D4yn7k6yEpZW9bjYTO.jpg', '[\"products/Q9XmvomsblgKmZctwWq1Q0D4yn7k6yEpZW9bjYTO.jpg\", \"products/MUul8DeJqXu8EHGr4sDm7bytukKfEeTIHW5oZJy0.jpg\", \"products/J0ROzn8rWSgFurFZyUjN62yPgOBGe1mmMOpBoI6t.jpg\"]', 3, 0, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Banner-Sidang-Skripsi-Wisuda-Tema-Netflix-Spanduk-Standing-X-Termurah-Free-Desain-i.28556588.41711743141', '2025-08-28 14:21:32', '2025-09-02 07:09:27'),
(2, 'X-Banner Desain KTP Makassar', 'x-banner-desain-ktp-makassar', 'Percantik momen spesial wisudamu dengan Banner Wisuda Makassar Custom ukuran 60x160 cm. Cocok untuk dekorasi saat acara wisuda pribadi, sekolah, kampus, atau sebagai ucapan selamat kepada orang tersayang.\r\n\r\n\r\n\r\n✔ Ukuran: 60 x 160 cm\r\n\r\n✔ Bahan Banner:\r\n\r\n - Flexy China 280 gram\r\n\r\n - Flexy Korea 340 gram (lebih tebal, hasil cetak lebih tajam)\r\n\r\n✔ Tiang/Stand: Plastik fiber berkualitas – ringan, mudah dipasang, dan tahan lama\r\n\r\n\r\n\r\nCara Pemesanan:\r\n\r\n\r\n\r\nSiapkan desain/banner wisuda yang ingin dicetak atau bisa di desainkan chat admin untuk pengiriman file\r\n\r\n\r\n\r\n\r\n\r\nProses & Layanan:\r\n\r\nOne Day Service\r\n\r\n\r\n\r\nOrder sebelum 15.00 WITA: diproses hari ini, dikirim besok\r\n\r\n\r\n\r\nOrder setelah 15.00 WITA: diproses esok hari, dikirim lusa\r\n\r\n\r\n\r\nGaransi Tukar\r\n\r\nDesain tidak sesuai? Bisa ditukar dalam 1x24 jam setelah diterima', '[]', '[]', 80000.00, 115000.00, 30, 2000, 'products/ZlKnk0OHWb0lA8hW56in7txnJOmRL3G5fnOdqUKZ.jpg', '[\"products/ZlKnk0OHWb0lA8hW56in7txnJOmRL3G5fnOdqUKZ.jpg\", \"products/cW5K1PxuNDz6Gz8JGYFxTZtxcc8mdwWUgCQIDm2q.jpg\", \"products/ZFPHVpo2qR5IQmMDBHpibjXMK8hPQgEedK1ed5U9.jpg\"]', 1, 0, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Banner-Sidang-Skripsi-Wisuda-Tema-KTP-Spanduk-Standing-X-Termurah-Free-Desain-i.28556588.43614782906', '2025-08-28 14:21:32', '2025-09-03 11:07:36'),
(3, 'X-Banner Desain Upin Ipin', 'x-banner-desain-upin-ipin', 'Percantik momen spesial wisudamu dengan Banner Wisuda Custom ukuran 60x160 cm. Cocok untuk dekorasi saat acara wisuda pribadi, sekolah, kampus, atau sebagai ucapan selamat kepada orang tersayang.\r\n\r\n\r\n\r\n✔ Ukuran: 60 x 160 cm\r\n\r\n✔ Bahan Banner:\r\n\r\n - Flexy China 280 gram\r\n\r\n - Flexy Korea 340 gram (lebih tebal, hasil cetak lebih tajam)\r\n\r\n✔ Tiang/Stand: Plastik fiber berkualitas – ringan, mudah dipasang, dan tahan lama\r\n\r\n\r\n\r\nCara Pemesanan:\r\n\r\n\r\n\r\nSiapkan desain/banner wisuda yang ingin dicetak atau bisa di desainkan chat admin untuk pengiriman file\r\n\r\n\r\n\r\n\r\n\r\nProses & Layanan:\r\n\r\nOne Day Service\r\n\r\n\r\n\r\nOrder sebelum 15.00 WITA: diproses hari ini, dikirim besok\r\n\r\n\r\n\r\nOrder setelah 15.00 WITA: diproses esok hari, dikirim lusa\r\n\r\n\r\n\r\nGaransi Tukar\r\n\r\nDesain tidak sesuai? Bisa ditukar dalam 1x24 jam setelah diterima', '[]', '[]', 80000.00, 115000.00, 50, 2000, 'products/892ekrTy1LVxF6lyxobZ4DmhRrTDTDOpECRDMd91.jpg', '[\"products/892ekrTy1LVxF6lyxobZ4DmhRrTDTDOpECRDMd91.jpg\", \"products/ZE36jjs3qccCAcy4Y3fVBMQ3lNVf4kO9oeg9z3QW.jpg\", \"products/sDHFj2ksbW18sX4KBq1gj4dubllBvVW1H2KOOXgs.jpg\"]', 3, 0, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Banner-Sidang-Skripsi-Wisuda-Tema-UPIN-IPIN-Spanduk-Standing-X-Termurah-Free-Desain-i.28556588.42464784478', '2025-08-28 14:21:32', '2025-09-02 02:53:38'),
(4, 'Banner  Wisuda Tema Spotify Makassar', 'banner-wisuda-tema-spotify-makassar', 'Cetak Banner Makassar\r\n\r\nPercantik momen spesial wisudamu dengan Banner Wisuda Custom ukuran 60x160 cm. Jasa cetak banner wisuda Makassar ini cocok untuk dekorasi di acara wisuda pribadi, sekolah, kampus, maupun sebagai ucapan selamat kepada orang tersayang.\r\n\r\nUkuran: 60 x 160 cm\r\nBahan Banner:\r\nFlexy China 280 gram\r\nFlexy Korea 340 gram (lebih tebal, hasil cetak lebih tajam)\r\nTiang/Stand: Plastik fiber berkualitas – ringan, mudah dipasang, dan tahan lama\r\n\r\n\r\n✔ Ukuran: 60 x 160 cm\r\n✔ Bahan Banner:\r\n - Flexy China 280 gram\r\n - Flexy Korea 340 gram (lebih tebal, hasil cetak lebih tajam)\r\n✔ Tiang/Stand: Plastik fiber berkualitas – ringan, mudah dipasang, dan tahan lama\r\n\r\nCara Pemesanan:\r\n\r\nSiapkan desain/banner wisuda yang ingin dicetak atau bisa di desainkan chat admin untuk pengiriman file\r\n\r\nProses & Layanan:\r\nOne Day Service\r\n\r\nOrder sebelum 15.00 WITA: diproses hari ini, dikirim besok\r\n\r\nOrder setelah 15.00 WITA: diproses esok hari, dikirim lusa\r\n\r\nGaransi Tukar\r\nDesain tidak sesuai? Bisa ditukar dalam 1x24 jam setelah diterima', '[]', '[]', 80000.00, 115000.00, 25, 1000, 'products/xTJTSHxyo2i65qUZPm5P1SoVsBJNzCqpqiXreeSU.jpg', '[\"products/xTJTSHxyo2i65qUZPm5P1SoVsBJNzCqpqiXreeSU.jpg\", \"products/w9urjYCSf4jlaa8DlcrK054ZmierPBwGyUFSE8DN.jpg\", \"products/iROrPb5wMdcFJj96GpaZqoSHTJh1z77wc7qxH0bP.jpg\"]', 6, 0, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://s.shopee.co.id/9pUVq7ojoI', '2025-08-28 14:21:32', '2025-09-02 07:10:02'),
(5, 'X-Banner Desain Tolak Angin', 'x-banner-desain-tolak-angin', 'Percantik momen spesial wisudamu dengan Banner Wisuda Custom ukuran 60x160 cm. Cocok untuk dekorasi saat acara wisuda pribadi, sekolah, kampus, atau sebagai ucapan selamat kepada orang tersayang.\r\n\r\n\r\n\r\n✔ Ukuran: 60 x 160 cm\r\n\r\n✔ Bahan Banner:\r\n\r\n - Flexy China 280 gram\r\n\r\n - Flexy Korea 340 gram (lebih tebal, hasil cetak lebih tajam)\r\n\r\n✔ Tiang/Stand: Plastik fiber berkualitas – ringan, mudah dipasang, dan tahan lama\r\n\r\n\r\n\r\nCara Pemesanan:\r\n\r\n\r\n\r\nSiapkan desain/banner wisuda yang ingin dicetak atau bisa di desainkan chat admin untuk pengiriman file\r\n\r\n\r\n\r\n\r\n\r\nProses & Layanan:\r\n\r\nOne Day Service\r\n\r\n\r\n\r\nOrder sebelum 15.00 WITA: diproses hari ini, dikirim besok\r\n\r\n\r\n\r\nOrder setelah 15.00 WITA: diproses esok hari, dikirim lusa\r\n\r\n\r\n\r\nGaransi Tukar\r\n\r\nDesain tidak sesuai? Bisa ditukar dalam 1x24 jam setelah diterima', '[]', '[]', 80000.00, 115000.00, 15, 2000, 'products/M1OxQLpCVFd6RbtcoZxAtcBwvaQQhlIHRREITcZV.jpg', '[\"products/M1OxQLpCVFd6RbtcoZxAtcBwvaQQhlIHRREITcZV.jpg\", \"products/QlACjFxS3UrUXjQStxoljaRLtMncu8tNI8EFTJzP.jpg\", \"products/hOEm9zq6NKxz7vZ1ga7sM7ARihI2Amg5nvsr0L4O.jpg\"]', 1, 0, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Banner-Sidang-Skripsi-Wisuda-Tema-Tolak-Angin-Spanduk-Standing-X-Termurah-Free-Desain-i.28556588.43464768650', '2025-08-28 14:21:32', '2025-09-02 02:54:28'),
(6, 'X-Banner Desain CWK', 'x-banner-desain-cwk', 'Percantik momen spesial wisudamu dengan Banner Wisuda Custom ukuran 60x160 cm. Cocok untuk dekorasi saat acara wisuda pribadi, sekolah, kampus, atau sebagai ucapan selamat kepada orang tersayang.\r\n\r\n\r\n\r\n✔ Ukuran: 60 x 160 cm\r\n\r\n✔ Bahan Banner:\r\n\r\n - Flexy China 280 gram\r\n\r\n - Flexy Korea 340 gram (lebih tebal, hasil cetak lebih tajam)\r\n\r\n✔ Tiang/Stand: Plastik fiber berkualitas – ringan, mudah dipasang, dan tahan lama\r\n\r\n\r\n\r\nCara Pemesanan:\r\n\r\n\r\n\r\nSiapkan desain/banner wisuda yang ingin dicetak atau bisa di desainkan chat admin untuk pengiriman file\r\n\r\n\r\n\r\n\r\n\r\nProses & Layanan:\r\n\r\nOne Day Service\r\n\r\n\r\n\r\nOrder sebelum 15.00 WITA: diproses hari ini, dikirim besok\r\n\r\n\r\n\r\nOrder setelah 15.00 WITA: diproses esok hari, dikirim lusa\r\n\r\n\r\n\r\nGaransi Tukar\r\n\r\nDesain tidak sesuai? Bisa ditukar dalam 1x24 jam setelah diterima', '[]', '[]', 80000.00, 115000.00, 50, 2000, 'products/lJH0ZQ5OPfLI1kGopKh9ZlatgrHZ8jUzAW7XPovF.jpg', '[\"products/lJH0ZQ5OPfLI1kGopKh9ZlatgrHZ8jUzAW7XPovF.jpg\", \"products/kqWwKmMjJSOQMSAE3Y6u3LhtjzPDbq9uh9jloVko.jpg\", \"products/gKWpe6fChkeoRplQmg2L3WnMk0WkGoKF0XjSq9P9.jpg\"]', 1, 0, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Banner-Sidang-Skripsi-Wisuda-Tema-Cute-Spanduk-Standing-X-Termurah-Free-Desain-i.28556588.44114779071', '2025-08-28 14:21:32', '2025-09-02 02:55:30'),
(17, 'Cetak Spanduk Vynil 280 Makassar Murah', 'cetak-spanduk-vynil-280-makassar-murah', 'Cetak Spanduk Bahan Vinyl Flexy China 280gr makassar murah\r\n\r\nCara Pemesanan :\r\n1. Chat admin untuk request desain ataupun mengirim desainnya sendiri yang sudah ready\r\n2. Ukuran tertentu akan dihitungkan dan diarahkan oleh admin untuk lanjut checkout\r\n\r\nKetentuan Harga:\r\n1. Harga adalah harga per 1 meter persegi (100 cm X 100 cm) X jumlah pesanan\r\n2. Harga pembulatan jika request dibawah  ukuran 100 cm karena dihitung minimal meter persegi (hitungan bahan)\r\n3. Produk sudah melewati quality control sebelum dikirim\r\n\r\nDeskripsi:\r\n1. Bahan Flexy China 280\r\n2. Hasil Cetak yang High Resolution\r\n3. Bahan Flexy yang Berkualitas\r\n4. Maksimal lebar bahan 3 meter, panjang bahan 20 meter (lebih dari itu akan disambung/sambungan rapi)\r\n5. Pengiriman : spanduk dilipat untuk memudahkan dimensi\r\n\r\nONE DAY SERVICE\r\n- Pesanan sebelum 15.00 wita akan diproses dihari yang sama dan dikirim pada hari berikutnya\r\n- Pesanan yang masuk setelah 15.00 wita akan diproses keesokan harinya dan dikirim pada hari lusa\r\n- System Pre Order untuk menghindari antrian orderan.\r\n\r\n#spanduk #banner #cetakspanduk #spandukmakassar #printingspandukmakassar', '[]', '[]', 20000.00, 23000.00, 50, 1000, 'products/OvPmbahpXFymzO7UyR0hoFR0zhcNJNTxXwVKb7Fg.jpg', '[\"products\\/OvPmbahpXFymzO7UyR0hoFR0zhcNJNTxXwVKb7Fg.jpg\"]', 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/product/28556588/19984337142', '2025-08-28 19:22:16', '2025-09-02 07:05:01'),
(20, 'Cetak Stiker Segel / Stiker Seal Label Makassar Murah', 'cetak-stiker-segel-stiker-seal-label-makassar-murah', 'Jasa cetak stiker label / toko olshop / apapun custom sesuka hati dengan cutting Bulat Makassar Murah\r\n- Proses 1-3 hari\r\n- CUTTING KISCUT\r\n- MINIMUM ORDER 100 PCS\r\n- HARGA YANG TERTERA ADALAH PER Lembar\r\n- Bahan sticker CHROMO non waterproof\r\n- Menggunakan mesin cetak besar sehingga gambar berkualitas tinggi dan tidak pudar', '[]', '[]', 20000.00, 24000.00, 100, 500, 'products/uRNHdMNaM6oW1wKQ0Qi5QSUv172D08ucd6tNh2ah.jpg', '[\"products\\/uRNHdMNaM6oW1wKQ0Qi5QSUv172D08ucd6tNh2ah.jpg\",\"products\\/rouEGsjGUlbew1B8WAhfiJbNwBIrpTH0R496Sh2T.jpg\"]', 3, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Cetak-Stiker-Segel-Stiker-Seal-Label-Stiker-Botol-Stiker-Toples-i.28556588.42165017123', '2025-08-28 19:22:16', '2025-09-02 07:05:48'),
(21, 'Cetak Stiker Label BULAT CHROMO Makassar', 'cetak-stiker-label-bulat-chromo-makassar', 'Jasa cetak stiker label / toko olshop / apapun custom sesuka hati dengan cutting Bulat MAkassar Murah \r\n- Proses 1-3 hari\r\n- CUTTING KISCUT\r\n- MINIMUM ORDER 100 PCS\r\n- HARGA YANG TERTERA ADALAH PER Lembar\r\n- Bahan sticker CHROMO non waterproof\r\n- Menggunakan mesin cetak besar sehingga gambar berkualitas tinggi dan tidak pudar\r\n\r\n\r\nHARGA diatas adalah harga untuk 1 lembar A3, jumlah isinya tergantung ukuran stiker berikut :\r\n-  3  x 3  cm  : isi 126 pcs \r\n-  4  x 4  cm  : isi 70 pcs \r\n-  5  x 5  cm  : isi 50 pcs \r\n-  6  x  6  cm  : isi 35 pcs \r\n-  7  x 7   cm  : isi 24 pcs \r\n-  8  x 8   cm  : isi 15 pcs', '[]', '[]', 25000.00, 28000.00, 80, 500, 'products/5t6LYxWh3bouq6x3AYI4SdKoy1YckWYklIEB8yx7.jpg', '[\"products\\/5t6LYxWh3bouq6x3AYI4SdKoy1YckWYklIEB8yx7.jpg\"]', 3, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Cetak-Stiker-Label-BULAT-CHROMO-Non-Waterproof-Toko-Olshop-i.28556588.22580811941', '2025-08-28 19:22:16', '2025-09-02 02:42:23'),
(24, 'Roll Up Banner Display Aluminium Portable', 'roll-up-banner-display-aluminium-portable', 'Roll Up Banner Display Aluminium Portable ukuran 60x160 cm \r\n\r\nPilihan yang sempurna untuk Anda yang ingin mempromosikan bisnis atau acara Anda dengan cara yang praktis dan efektif. Dengan ukuran yang besar namun mudah dibawa-bawa, banner ini sangat cocok ditempatkan di berbagai tempat seperti toko, kantor, restaurant, hotel, rumah makan, bank, pegadaian, bahkan pameran dan di mall atau counter.\r\n\r\n1) Stand Only Ukuran 60x160cm ( bahan alumunium)\r\n2) Albatros 200gr standart\r\n3) Sarung / Tas Stand Roll Up banner', '[]', '[]', 320000.00, 350000.00, 500, 3000, 'products/or2tvJpAIXJg4w7qq6elhzvGYqb8bDIdwjYF1HSE.png', '[\"products/or2tvJpAIXJg4w7qq6elhzvGYqb8bDIdwjYF1HSE.png\"]', 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Stand-Roll-Up-Banner-i.28556588.25268672102', '2025-08-28 19:22:16', '2025-09-02 02:48:06'),
(27, 'Brosur, Flyer, Leaflet', 'brosur-flyer-leaflet', 'Brosur, Flyer, Leaflet Bahan Art Paper 120GSM uk. A6, A5, A4 Makassar Murah\r\n- Minimum order 50 pcs \r\n\r\n- Harga tertera untuk 1 pcs brosur\r\n\r\n- Ukuran brosur :\r\n\r\n  A6 ( 10,5X14,8 CM)\r\n\r\n  A5 ( 14,8X21 CM)\r\n\r\n  A4 ( 21X29,7CM)\r\n\r\n- Bisa 1 sisi atau 2 sisi (bolak balik)\r\n\r\n- Order per Rim harga lebih murah, Silahkan cek produk brosur per rim ditoko kami\r\n\r\n\r\n\r\nSPESIFIKASI BAHAN:\r\n\r\n- Bahan Art Paper 120 GSM.\r\n\r\n- Karakter kertas mengkilap/glossy.\r\n\r\n\r\n\r\nCara Pemesanan:\r\n\r\n1. Kirim file atau desain yang ingin di custom ke email makassardigitalprinting01@gmail.com\r\n\r\n2. Isi catatan pembeli dengan nama email yang digunakan untuk kirim file atau desain\r\n\r\n3. Jika ingin custom desain silahkan pilih model template (jika ada) yang disediakan dan cantumkan kode template yang ingin di custom di catatan pembeli.', '[]', '[]', 1600.00, NULL, 100, 280, 'products/eIV4Y8b8H6YFuTosmf4qikFNhKSveLTGx8JMDeBN.jpg', '[\"products/eIV4Y8b8H6YFuTosmf4qikFNhKSveLTGx8JMDeBN.jpg\"]', 5, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-28 19:22:16', '2025-09-02 02:50:06'),
(28, 'Cetak Poster Custom Art Paper A3+', 'cetak-poster-custom-art-paper-a3', 'Cetak Foto Poster Custom :\r\n\r\nBahan Art Paper 260 Gsm Tebal\r\nDicetak dengan Mesin Cetak Khusus Mesin Digital\r\nWarna Tahan dan Awet\r\nChek Out Variasi Glossy yang ingin hasil mengkilat (Tambahan Laminating Glossy) \r\n\r\nMinimal Order :\r\nSize A3+ (4 Pcs)', '[]', '[]', 9000.00, 12000.00, 800, 500, 'products/5gFwzjlCtQrFFf91J5NKuwJSqVHNQbVEolZBdwf1.jpg', '[\"products\\/5gFwzjlCtQrFFf91J5NKuwJSqVHNQbVEolZBdwf1.jpg\",\"products\\/VQ0wp9Ig8W9efEncp33MHdnNdCWMdr4BOynRp636.jpg\"]', 4, 0, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Cetak-Poster-Custom-Art-Paper-A3--i.28556588.25518679574', '2025-09-03 11:01:39', '2025-09-03 11:01:39'),
(29, 'Spanduk Usaha / Jualan / Warung 2 x 1 Meter', 'spanduk-usaha-jualan-warung-2-x-1-meter', '✅ Bahan: Flexi China\r\n✅ Ukuran: Custom (Tersedia berbagai ukuran – chat kami!)\r\n✅ Cetak: Full Color, Resolusi Tinggi\r\n✅ Tahan Air & Cuaca (Cocok untuk outdoor & indoor)\r\n\r\n\r\nCocok Digunakan Untuk:\r\nPromosi Toko, Warung, dan UMKM Makassar\r\nBanner Event & Acara Sekolah\r\nSpanduk Bazar, Diskon, dan Pembukaan Usaha Baru\r\nUcapan Selamat & Dekorasi Acara', '[]', '[]', 45000.00, 52000.00, 999, 1000, 'products/lkWb0hSAkEBrjJlJdkrTFJwNmSRF2Ynu7u0gsF92.png', '[\"products\\/lkWb0hSAkEBrjJlJdkrTFJwNmSRF2Ynu7u0gsF92.png\"]', 2, 0, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Spanduk-Usaha-i.28556588.40061317826', '2025-09-03 11:06:59', '2025-09-03 11:06:59'),
(30, 'Buat Kartu Nama Makassar', 'buat-kartu-nama-makassar', 'Kartu Nama / Thank You Card / Business Card Bahan Art Paper 260gr 1 sisi  dan 2 sisi\r\n\r\nDeskripsi bahan :\r\n- Bahan Kertas Kingstruk/ Artpaper 260gr (Bahan glossy/mengkilap)\r\n- Ukuran 9x5,5cm\r\n- Bisa timbal balik (2 sisi)\r\n- Isi 100 lembar\r\n\r\ncara pemesanan :\r\n1. Pilih Variasi\r\n2. Kirim file atau desain yang ingin di custom ke email makassardigitalprinting01@gmail.com\r\n3. Isi catatan pembeli dengan nama email yang digunakan untuk kirim file atau desain', '[]', '[]', 40000.00, NULL, 555, 500, 'products/3WCyO3Eq3lCowsdcGQZg20qIJ65gfaSg2n2nfYBI.jpg', '[\"products\\/3WCyO3Eq3lCowsdcGQZg20qIJ65gfaSg2n2nfYBI.jpg\",\"products\\/2HV1soxirJyRHeEyDrP525pqapltAaB730TM1Acj.jpg\"]', 4, 0, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Kartu-Nama-Custom-Thank-You-Card-Business-Card-Bahan-Art-Paper-260gr-1-sisi-dan-2-sisi-i.28556588.22080804504', '2025-09-03 17:15:00', '2025-09-03 17:15:00'),
(31, 'Cetak Banner Spanduk BRI-Link', 'cetak-banner-spanduk-bri-link', 'Banner Spanduk BRI-Link\r\nBisa ditambahi / diganti seperti: \r\n\r\n- No Agen\r\n- Nama & Alamat Toko\r\n- Ketersediaan Jasa\r\n- Gambar Lainnya\r\n\r\n\r\nIngin pesan dengan ukuran & design berbeda?\r\n\r\nTenang..... Pastinya bisa!!!\r\nLangsung chat saja admin ya...\r\n\r\n\r\nHarga diatas adalah sudah termasuk finishing dan pakcing.\r\n\r\njika masih ada yang belum dipahami, akan admin bantu ya kak.', '[]', '[]', 65000.00, 70000.00, 499, 1000, 'products/VGPNowyUokU1nFfSuinqFJSXklKqyIQTX5dFT7pg.jpg', '[\"products\\/VGPNowyUokU1nFfSuinqFJSXklKqyIQTX5dFT7pg.jpg\"]', 1, 0, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'https://shopee.co.id/Cetak-Spanduk-BRILINK-Spanduk-Counter-i.28556588.24515458002', '2025-09-03 17:27:39', '2025-09-03 17:33:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_field_templates`
--

CREATE TABLE `product_field_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `field_type` varchar(255) NOT NULL,
  `field_key` varchar(255) NOT NULL,
  `field_label` varchar(255) NOT NULL,
  `field_placeholder` varchar(255) DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_likes`
--

CREATE TABLE `product_likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `promos`
--

CREATE TABLE `promos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `type` enum('percentage','fixed','shipping') NOT NULL,
  `value` int(11) NOT NULL,
  `min_purchase` int(11) NOT NULL,
  `max_discount` int(11) DEFAULT NULL,
  `usage_limit` int(11) NOT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ratings`
--

CREATE TABLE `ratings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) NOT NULL COMMENT 'Rating 1-5 bintang',
  `comment` text DEFAULT NULL COMMENT 'Komentar customer',
  `is_anonymous` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Apakah review anonymous',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('03SB7gPJGqVZpHtxchZNw0wC4Idb2ifg6C3Y9yeR', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbGhrUm5wd2VDdFFSa2czUjJsWGJrSm5aazkwUm5jOVBTSXNJblpoYkhWbElqb2lWV1pwV25WTVVuTlpVSEZZVW1wUlRWUlBOVXBLT0ZaemRHc3JhVlZEVGpZdlFYaHJVRlpwUTAxRmVXUldOV3MzT0VkcGQxZzRjVzVuZFRkcVUzWkdlV3RqWlV4NVpWaDFTVFp6UW5jMFpXeEJVblJOYlROeU1VRTFiV1JVV0dWTWRrNW1TMGs0TTBKelVIWkZjbTFuWmk4eldWaHRRekl6UW1sMWF5OXlSRVpQZEUwd2FtdzRSRWRoTkM5TVpYSXlTV3BXT1dKUFdtcGhiVFprYUhWNE1tUlRTVFpzU0ZkcmFsZENSa0ZNUlVSMFVHNHdkMWRLUnpCVFRqbE9UWEZoWnk5UFRIaDJhWG94TUd0WGFFeG1UVEJXVlVwUGNtbzNMMFU0WVZWSFFYcGxPRFl5UVRCaE9XcFFSV0Z4YURKb1Z6SkdPVTk0ZGk4d01tVjJTR1Z3ZDBZd05GbGFhRFprVDFFMmFWSXdiSEZMTkhGUlRWZFpkWEZCZDFKSlpHWm1ZMk0xVjBwT1dsWjNNM1oxV0RGck5qUjJhWGQwVEZsbFYweGFkelZ1TTFVaUxDSnRZV01pT2lJek9EYzBNMkk1WXpBd05qRTNZekUzWmpnelptRXdZMk5oTldOaVlqVXdabUk0WTJNeE0yTmhNbU0yWkRFNE1UQmxNMkZqTXpJM1pEZzJORGsyTlRnMklpd2lkR0ZuSWpvaUluMD0=', 1756943913),
('1AGkoTfXPaxQoNoLup4a6IRb3c3cMm9mVib7KBrg', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJamN2WnpoNVZWUk1VRXM1UW1aUE5VRlNORU0wZVZFOVBTSXNJblpoYkhWbElqb2lha3RDVERabEx6RlJTbm8zZW1sSmMyOHlPVTVVVkZKT1VreHdWVWRaV2pOT0wwVjBTalpsZG1oM2MyRjJSRE51UzBkc0wwOXVaMHRJY1d4amIyTkhkMnh6ZDNONFIxQnVjSE5oTmtwVU9HeExibXh0VGxWcmFYZGFhV1JsTVZVcmJHMHZVRVp0WVZWWVRUaG1aV1Y1WVhGWlJ6Z3pjbkIzZWtZNE0yNVRLMjVCWVhOdFIyaERUSEZXUVZNdlVteGhSR1JSVkc4emRFZHBabk5DV0hKd01VcGxkRTVuUVVOWlVqQnlXV1pMVUVkSWFVVmFlVU5NWXpsRE5GY3JWWFp3VG5kRlZuZExPVk00TkU5ak1rWnhaV1Z0VWxWNlozaGtVMVI0U0RKM05sTlZNM1pyVTNWb2FrcEhkR2gwZFVWVVdITkVia1pMVlVwME5FRlplbXRSTUU1NlFYVTNkMFJWV1ZCT056Wm1ZVmRrVjFSMVNYYzlQU0lzSW0xaFl5STZJakV4T0RobVlqYzRPVGsxWmpBMU9EWXdZbVptTjJZNFpXWXlaakZrWlRRMk1qY3hORGcxWVRrNU1URTJaVGsyTnpGak4yRTNNREk0WVRjeVpUWTVNalVpTENKMFlXY2lPaUlpZlE9PQ==', 1756930952),
('1O0opOam2CjarsnVXmk0uH0xMKuteVK0PeZ81HDp', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa3d2WW1SNFdrTmphbUpRUVZRellrOXFWakJtTDJjOVBTSXNJblpoYkhWbElqb2lOSEo0Wmtaek1tcExkMlJLU0dSYWRGTjBNbFJXZGk5NlVrSmlVRVZNYUc5WlJ6RTVMM05wTVVwWFQzZFBRemhrVHpWNFNtUkxkWEJ0VGxwSFkxWldTRU5JVGpOcFJsWXhWVXhSWTBneE5VcDZZamhXZGt0VEt6Uk9TWEpRVGprNGVGVnFXVU5uVUhGRVdHdFJLM0ZUVVRWRVdIZGhVbEIzVFZablJrdHVURWRXVlc0MlIwSklVbkk0VW10cGIyTnNNbXBqVjBvM05XTXJlVkJPYzFKdmEzb3JTSHBXU2xacE5FNXBaREJyYXpKb1ZVUm1XbHBHV0doMk9XVTVWbFJDZUZKSlR6WkNabVZPVm5aMlUzcFRTekZqZFRaQk5FVk9la3QySzJaSU1tRjVjakpWYkM5UlV6SXJaV0pNY1VSTWVVUlFhWEkyVTJKVVVUaEliVmcyUkRrckszZDFUVEJ2YTJSTlIzUXdLMjVGWVRsT2FuYzlQU0lzSW0xaFl5STZJall4TmpBMU5HUXdNV1l4WlRNeE1EZ3pNREV6T1RNd1l6aGxNVEZqWlRVNFltWTJNamd6WkdObU1UaGlOalUyTURreE5EazBOVFkyT1daalpXSmtaVEFpTENKMFlXY2lPaUlpZlE9PQ==', 1756943908),
('1ud5CLdHrUHmrTOy5lvMYNGCiVAtGbxsKeJIzwkP', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJakpXVW1scFZtNVdla2g2YVc0clNsSm1jbkpzV21jOVBTSXNJblpoYkhWbElqb2lXbmwxVFc1T05IRjBlbVZrT1dWS2FUVjZUQzlSZUdSS2VrOVBlWFJoUjNCS1QzTkxRa281VlhONVp6UndZMHRDTVUwek5YcEpZME12U1dvdlNGbE5MMlJaTUd4VE5sWkNZbWROSzNRM00wMTFPVFU0WVV4MFJFZDJNbkpIUWtZclRqRnpPR3BEWjJaNVdHbDFjMmx5YTBsSGJtY3ZWV2M0Um14MmQyMXhXamt3YmxGcE1WcE5XVzU1YTNsNVJHcGlNVzVxY3pOSlpqUklPRGhrVVU5QlRYQjFPSGxhYWpndlNXdHZlVVZNVEZSQmREaGlVSEkwUVdvclFubHJabmxoVlVWMU9HNTZUaTk0YWpZNFUyOXhaSFIzUzBsMU1IcDZNa3hCUjNWQlVsa3ljWGN5TmpCVFVETkJPRkpvSzIxeWVVNWFURmR2TWtodlZFOWlVamxKWWpod1pIa3ZWM3BOYldkcGRGVTRUM1kwZUhkRFJHYzlQU0lzSW0xaFl5STZJbVprTUdSaE4yVmpZamd5TjJVNFlqRXpNekU0TldVMFl6Y3dPR1U0TldZeU1qVTNPVEV6Tm1aallUZ3lNVEU0TWpoaE16aGlPVFZqWTJOa1lUSXpNRE1pTENKMFlXY2lPaUlpZlE9PQ==', 1756941660),
('2efRjGqK5Vgc2JZL5nOH3RTTUjaaKQsRHQxKlarC', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa3A1VlU5dldVSTBWRThyZVhoSldqWTBkSGszV1hjOVBTSXNJblpoYkhWbElqb2lXWEoyTkhCdWNXeFdTMjlvUmxSdVdGcExlRzVGVnpCbFdVcG5UWGg1VFVSc1dtcFBNVUk1T1haeU4zQjZWMmxKVEZwc1VHTmlOemN6S3k5NVJEUkdiak0yZGtGMU4wazRjV1F2WWxWek1tcEpSMWQ2UW5sNVZubGlNa0pqUVVrMGRuRnpSMUZ6V21kdlVVTk1Na1JsU1ZWbk5sTmpjMFprY0ZsTU56Rk9XbkZyWWpSTFJrOUljaTkwV1ZaU05qbFNXSGQyV0dVeVJqUkdOQ3RKUm5GTVpqbHpSR0Y1Ym5VNFVEUnZNVTB5UjNkdVFqWnJTVzUzTnpVelNFSnpSVUpxT1RNcmFWaHlSbWhSWkUxRmVYRndUM1ZKZG1SNGNWSlBWRTh4YURWQmJFUllUVmhxTWtGM01GcE9la0l3T0dKaFIzTkJVekl2Y0N0SmEwazFLM3BpWmxBeFozTlpOMmRZUVVoellVeEdTbGhXZURCcFpuWlZUblpvVnpNMWEwOUhSblJvUVVJMGJYTlVlbGxxZUZWUmR6ZHpZa1ZWVGxGTWRrdzFlVWhQVEZRaUxDSnRZV01pT2lJeE1qZzNPV1kwWW1JM1ptWXpaalEyTVRNd1ptWmlNamhsTmpJNFlqWTJNalpqWm1FMU1qUmlNVEJsTVRFME4yTTVZakJsTkRVMU9UZ3pNamswTWprM0lpd2lkR0ZuSWpvaUluMD0=', 1756940483),
('34Jya2JitSfogpMKPgt8cyLBsShFlEnkNKNlbpCf', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbFJEYmxKV1ZXc3pUREozTkRnNU5FeExZVXROTmxFOVBTSXNJblpoYkhWbElqb2lWM1ExYkc5UmJqaEZNRU0xYlhveVNFVlRaMVJPZDNZNE5qa3ZMMDgxUzJZM1ZscFhabWs0TjFZeWQwcFJWbFF2Y0RrM1lraEJOMVY0YkN0eE1VcE9hbEEyWjNGd1pIQTJUVGRwZDAwdmJsaHZkekk1Ykc1WVl5OVNkRUZvUkdKM2QxaElSRmxJT0RSVlduTm9Na0pXVmxsTlRrUXZaM2t2YkVwMFdFWkhObVF2Wlc0MmVGSTBjMGhhVGtoSlprWTJTVGcwVFVocGNWZzBVM2RVTVdwTWR6azFNRzFzZFVkd01sZEljMVZKWkVOV1dXNU1TRGhaZVRrM1RrTjZNRVZ2VUNzd1RUVkNaRFo2VmpaRlNtdzBOWEV6ZG5CS2EyZDNabk4xTWxsb01VcEllVlo1TjBGWmExSm9lR0ZVWXpGaE1rNU5kR1EwY3psSE1qSjVORzlFU2tOb1pWQkhXa0ZoYkdGTE1HdDRZbG94UmpOeGF5OTZWVzFRUWtGbWJtMXhaVFk0TVdKUk1tMWplRGRCYlRsTmNHaE9jbmxaTWpGS1ZDdEVhV2hUT0VVaUxDSnRZV01pT2lJNE9UQmtObU15TkdGa1lXTmhaV1psTURrMFpUWTNOVFV6WVRKa09EWXpOVFZrTkRsa09HRmxORFk1T0RVeFlqVmtNR0l6TnpBeE1Ua3dZV1ptTlRJeklpd2lkR0ZuSWpvaUluMD0=', 1756936813),
('3bTODLdWvy37juztovDXSI4Egi7wGBKyjdkiW2rk', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa1pwYmpCcWVXOTNVV2h2VlRac01FWjVjM1JWY21jOVBTSXNJblpoYkhWbElqb2lhREJIYVZSYVJqQnBNVWhqTWtkeFUxaHVMM2RCZFdsQ01YRnBVRmhKWVRScmVEZHBRV2sxY0VwRlJIbFVRa3R5TW5odldFSkVTVEJPVVZWamNsRlBWRzV5TVhRemVISldVRXhpYXpsSVVEVmFjMDFGY1U1REsybEJNemxhVkdoMmIyZzVPRmhVUmxKWk5qRkZLMnBOWVRCWGJUUklMMWhOYUVadlpHVTFUalpCVURKcVREaFhkRTF2ZG5jMVUyOVZiRGgwV0hGUVJIQnJWVk5SWlUxNGFGZFRNVUpCV2tsdVMyRnlXbEI0ZFRkU2RYZzNUeTk2WkZrelVUWmFjREp3TlhJNU56ZFdiMVJPTkRoNlYxUXlkbE5QUldvNGVXVjZTRXRQYUZCT2NuSkxLMjR3UldzcmVuVjVVR3N4ZFRSdFVscEtTQ3MxVkVKSU16bHVWWE16UWpCRlIzZGpZMmd4UTFkU1lXcE9hSGR1UjJWM1VHbEdkR05KVWxWNkt6VktMM1pLVFVwNWFIZDRVbmxUYnpVMVlqWmtXRkpYUVRKSmVHSjVMMjl1Tm1RaUxDSnRZV01pT2lKak56WmpaVGN4WlRFeVltTm1OekF6WkRVME1EQXlabU16WVRZNE56aG1aV1F4WVRFeU0yRTBaV1ZsWkdFNU5Ua3hOakprWmpBNU1qaGhaRFUwT1dZM0lpd2lkR0ZuSWpvaUluMD0=', 1756937941),
('3IkzP7j4TnOMKcNqTnma8HxnfkmHeTUzs83k1HWA', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbTVWZVM5d1RqWlBSRzVKYjFWRlVUTm9UU3RoY0hjOVBTSXNJblpoYkhWbElqb2lkREZNZVhOR2FHdG5lR2xLVlhScWJFcE9kVzFETkhwTk16Qk5ZbXBuUVZabE1WSlFRVE5oUjJKU2RHdGpVVUZ5YjJsVmFYSnBWV2xqWWxGUGFtVlROVUZFUTBjdmVVWTBTamhtZW10V1MxQjZOMHBUWnpZd0syVlJWWE5aVUdGelkwOVBObGxWTkRJd05IUklhemRuVUdadGJWWTNXbVZJWWtWYWFGQnBVVXczV1ZoelNFbzNXa0YzVTFCT05XSlhiM28xTkhKRVRuQnRibkZxYURGMFNVZFNhVTVwVkhOdGFHcFliSG94U1V4R2FscExWRlZOUTFoNE9YVlJVbmRSU1VaTlN6Uk5aR1J2UmxGVk5USnpjbGw2VUVWaGRHUjFjMHd5YW1sdk0zRkZNMkowY1hGdGVUWm1VVVE0VlZoNmMyUkpiM0I0ZVd4NFUwWnhORTlPZDNGR1dtRjNWVVJ4TXk5a2QxbGthakJLV2xWM1dYYzlQU0lzSW0xaFl5STZJbVkxT0RVM1pqWTJaVGt4TlRrME1XVTJZbVJrTWpKbFlUWmlOMkZtWmpBeFpXTmlZbUZtWWpFNFlURXpORFkxTlRrek56QmpPRFJsTldSbVpqQmhNR1FpTENKMFlXY2lPaUlpZlE9PQ==', 1756930862),
('3QHEgna1M9LduCIXZw4FcLeD5jjP8p0iITWq5IZe', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbmhZYWtGVU5tMVNaRzV5VTJwMkswcHJTVGxZTm5jOVBTSXNJblpoYkhWbElqb2ljSG8xWXpkdk1GRk5MMkpHTlhSWU5rRlZPVGhzTlZwUFFVeE9TMnMwYXpZMk4wbGFWVE4yZUhscVJsaExNM0Y2TWpNelkwd3pRVE1yYjBwWlFreGlaMEZTWVcxTmRUTk5Ua3hIUTB4T1dFb3ZlblpwTmpSMGVIVlNkeXRFUXpOblF5dDNZa2xhWWt0NGVEazJXVzlYTUROdVMzZ3lTMU5FVTA5UUwyeEJMM1YwVVZjemVURndTRFpKUzNWdVp6QnlWU3REY0dobVNGZ3ZhVFZQVmxOblZrMTRXVEpTWVZWcVExSlVlbWhUWVdNM2IyWnhNbTU0TVVObUwwWkdObTF5VWpORlZqUnFURFpIUTJwTmREQnBTV1pVYTFsWmVHdE1SVmgyYVZkUmFHMUViekZzU21Vd1lYTmpZV2xVYkVaUFJrNDRka3BLVVhWSFFqUTRUMHhNVkdSelVsVlRibUZNVmtKa1JqUmlZbXA0WVZWdVNHYzlQU0lzSW0xaFl5STZJbVJsWm1WaU5HRmlZMk0xWWpOaU5XTXdaR05rTVdVeU1tTTJZMlJrWVRsaE16SmhOV1JpTkdReU5qTXdNbVEzTUdJME5qaG1PVGxrTXprNVl6ZzROVFFpTENKMFlXY2lPaUlpZlE9PQ==', 1756932034),
('45LHNS2fBOz25W9A5XiDkeNLB55K8kCSk7s4Vbi4', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbEp3YUV4eWVtbzVkSFF5Tnl0WWVVRXhSekZ1ZFVFOVBTSXNJblpoYkhWbElqb2lkbXBoY0hOMFRHZEVhR2xoYlhGRllsb3JUa2RxUlRZd1Z6QTFWU3R3UlRKalZEbHBaRTkxYTJZeVRtWnNOV2hsZVhsMmIxTnNOa3hQVW5SMVdHb3lUVU42Tm5OTGJsSkJLM1F4Y1dKb2NIUktaQzk0T1hSd1UyczRPWFZvSzB4VWQxWTBUalV5YTFCa09VVnJhRlYwV0VscWVEUm9RblJCWlZkWE4zUllNUzlXZGtwU1NqUkZkRE41V0RSUk5Yb3lNMWhPWm5acUwzRmtSbWRJT1hoNlp6UnpUbEpVVTJoc1JHcFZkMWRpUzNZd2NERXZTM1JEU1dSQ2JHNVBSaTl0WTFReFUybEtTazFsUzJkSVlWSnNkbFZaY1ROU1VuQkROSGswY2tKWlVHVkViRkZWYTBsbk5saGpNbXBwYjNseFFqSkxkVmRKT0c1bFVGSnJOSFowT1dzcmVtRkRMMlZwU0U1b1pqUnRPRUU0UWxGMGNFRTlQU0lzSW0xaFl5STZJbVE0TldRek5qTTJNMkkzWVRjME9EVmxZMlkxTVRaaE5UbG1NbU0yWldFNE5ESmpZalJpTWpabU16bGpNalV4TW1RME56UmlaRE5tTW1Ga1l6STJOalVpTENKMFlXY2lPaUlpZlE9PQ==', 1756941515),
('4jOQUPtL11Ba6XWtvG2jBS6C6ZnrD653sB8CTn0x', NULL, '161.123.206.23', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_6_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.5 Mobile/15E148 Safari/604.1', 'ZXlKcGRpSTZJbTh3TW1vcmNtRnhSVzlOU0hWRlN6STNSVVJrTTFFOVBTSXNJblpoYkhWbElqb2lZM2hQUzFwMVJIZDFSMVpQZG5BeGRpdFBVVE0wTjFOMGIxZDRkM0ZSV1c1Q1YyeGlMMjU0VEVGeFQzaHVlRXRFU0ZaQlZEQTFMMmR0VldadE9WUm1ZVXRMU0d4R2VIUjNSMDAyTVVoM1YyZExObWN3YW5Sd2RUbFZaMHBKZEhwSVRtRTBkVEEwVkdWMVEzZzJTbUV6Vmxsd1REbGliVk5ZUjBSbFVFNDNVR3d2WkRCT1ZWbDJaM015VjFJdlN6WkJTSEZyWVU4ek9WZFdkVVYwUzBwVmNYVXlNakJyVjNaWVRtZE1jVkZZTWtKWmNuUnBkR2szVFdoWVZFd3ljbmhGWW1oR1ZUWlRUM3BvVkcxcWQwTTRPR0ZJTDJwNWVqSmxXalEwTTNWVFRYTnJZVEpaVW1sdVYwTjRiekpaYWtOWU0zazFZMGRQUkU1blMxTXJNMk5oT1dOWGNURmxNbWQwWkM5blJsUTBUVUUzTTBZd1JXYzlQU0lzSW0xaFl5STZJakJpTWpnM1kyRTJaamd3TldNMVpqWmxNV1kzTkRnd1ptTmhOalUxWVRWalpETTRORGcwWkRVd1pqWTJNR1k1T1RNME9URTBZakppTldFMll6SmpOamtpTENKMFlXY2lPaUlpZlE9PQ==', 1756933914),
('5Asjhrp3xa25MTJUr8YiJzIkH7cVebqXghO69mwk', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbXBRVmtKcmFtSjNVRTFIUml0SEsydE5ibVV4UmxFOVBTSXNJblpoYkhWbElqb2liM0JCTURsdlIzbFVlRzlpTDNJclIwRlhSakV6TW1oeWVucHdkMnhTY0hoTlRYaFhaMFo0ZUVKbU4zTk9VSEJ6VmtsRlpXUjJkV1UzTWpBek9VbHplWGM0UmtvcmJUTkhWMjFaVFRjdk5YRklZVEp4U0VWUE5GUnJWbXMwY2paaFVHSlpRU3N4TTBkNmJHcGhLekYyT1hkRU4ybEVkVGh1Wkd4NFozZHJaWEoyYUZkT1UycEtTek4zVFVKTFRWQTFOREZuYlZsSlV6aElObWhhWlhwSllsVjZaVW94TVVWUmFYZHhhVkpSWlRkRmJFbFZhVTlSUTA1bU5GWjRkM2dyZWxkd0x6ZFVhbGxxVkVwMmExVktUVVk1WTNjNGMzRkVjVFpCVW0xTVZGRjVaelozYUVRMFMwNXNTV1V4UkVwTVVIQlFNelZXT0RCNmJscENiR1ZzUzFSa1UzbDNSMFJDVFdSM2IxcGFVbGxYWVZSeE5uYzlQU0lzSW0xaFl5STZJakF5WWpGaFptRXdNbUU0TW1ZeU1EQXlaak14Tm1Nd09HVTBPVEUwTlRZME5UZzVPRFkwTWpjek5tTTRObU5qT0RNMllqaGpNREZoWVRsa09EQmxPVFFpTENKMFlXY2lPaUlpZlE9PQ==', 1756941524),
('5gbwdBQcTG7alD4jEJvpQ1uYNK6x8R3vEq3UDNhM', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbW96WVd0b1kxSmxObEIxTUVJelRtWnlUR1F3TDFFOVBTSXNJblpoYkhWbElqb2lPRlU1TkdSSWEwZE9SRTV2TkVkV1NEWlpXRmR5VmpKMVJFZE1haTkzZG1FMVNYRXhZMGgwYVdSRGJtVjNNM1pHZEc1bGNXUXljR3g0WW0xTmVIRnBjRFJ2UjJ4dFdWSldUa3RPU2sxalZsQnRkVU5qVEVneVNGRkRkRTlpU1dWeVJXVkJRbkJRWldoalZ6Sm9XbUUzV1dOeldVTjNZemxRWTJaeGEyOW5hbWhoTkdreFNHZEVkM1JoY3pOTUsycERNVmgxY2tOS05XOXdValp0ZUVwNVlWcFNVMHd2ZUhWYWNEUmxXRTVXYkRoNldrbEpOMHQ2YWs5bE5ETXdORTU1ZVZjMlRIbFNWa3R3Umpsd1NWSm5ObFY0YnpaVWQyVjJNa1I0VG01VU1XTkhaVnBzY214RVlsSnBNMFp1VVdka2QxTklaV05ZWkUxSVlXdDJiblZaUWtKM1ZtOXdNR0ZzTVRoelZVNDRWa1JET0VoeFJ6UkxOV0ZuYW1zMmVUQnNkVFpwUlZWVVIyRjRkV3A0UnpZemVUQnljM3BMUjNWQmVtUXZZbWhFTHpFaUxDSnRZV01pT2lJd1ptVmpObVJtWmprME1EVm1OR1ZrTWpWaU1EQmxOVFkyT1Rka1lUVTVZMlU1TWpsaU5XTTVabU5rWWprM01ERmhZbVpsWkdZellUWmxNR1l3TkROaUlpd2lkR0ZuSWpvaUluMD0=', 1756939391),
('5kHUi1JAaWjomNrZDDPyf1XraiAFXQrOh2S5tk2N', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbmwxUTIweFZuZEpaa2R6YlROUFZGSnVSREJEVDFFOVBTSXNJblpoYkhWbElqb2lReTg0YVVSNGMwbFBXVUV3VDFaS01IRTBNVmx6VVhwRWRIcG5WbTFKWnpsbFNsZEZjRUZIVWpkcGJ6QndlbEl3TjFOVGFHbE1ZMGxFV0ZOdlYzTnBSMWNyZW1rcmJtaHdjMnh0UjNWUk1YcHhkMmRIZUZOQlFrZDJTalpYVld3MVQyaG5PSEJHZW1ad05VZFhTelpJVm1SWmVEaEpkSFowYUV4MU4zcGtMM2MwTTJ3eFowbE9ZVW94Tmxjd2RuUmxOVXhoYzNCdllUVlJOSG92VWpOS0swUlhXa1ZYUkRsbk9HUk9NbFY0VkRObEwxWmxOMHBtTmt4NFEwUnJWRU5TYUcxT1Ftd3hSR3BIVWt4a04zbEVTekpzYWxwNk1VODBjV3BSVDNGS1EyZHhMelp5WldOR2JEWnRSbTAyWVc1RGFHUkZhRk0yWkhNNFVDdGFTSFpaUTFOMVVXdHhabEJQWkVNMGRsTlZha1Z6U25oc2VIYzlQU0lzSW0xaFl5STZJakppT1dZMVl6Y3lORFEzT1RWaU5ESmhaV1JsWkRoak5ETmlaakZrWmpWaU1qWTROVEZoT1RFMFlqUTNaakU1TmpreU5EWTBZVGc0Wm1WbVlUWXpZak1pTENKMFlXY2lPaUlpZlE9PQ==', 1756942790),
('5XeDRawc01dqnE31ALbKXQ2ELlvZiTpbdurVyxCh', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbFl6U0ZoRU5qWlFjRzFUTDNKbVdHVTJUblpTWkVFOVBTSXNJblpoYkhWbElqb2lWMmcxV0hkUWFIcGpUbXRxY0d4WFUxQmxNWGMyVUZGQ1VGSkdNWEprTjJ4MGJteE1kMmxTY0hwVVVETkpabGdyUkRKVVRrTlZMMDVIYnpWU1NuSm9iSEpMVkd0RWNHWmtaR2hYWVZWRFQyUlJhRk5RVUVWVlkzRnZiMUphUkRsSlVFRjNRV1pRT1hselluaENOVmQxWXpoeFNVRm5jVmxpUmtaYWRpdHpTSGg1YW5NMlExa3ZRV1pMZVM5Sk55OXhhaXRoTDNOcmVXWlhiRU5LVjJWek9FWnJOMDByVjBKaWNVZG1iV3d5T1ZwUlRFOUJZVVE1WkVrelRUazRSRkJRU0VsaE56VnFRV2hxYVVwd1JqTXZPR1ptV1RZNU4wUjZWbVZzUW5WQlFVWjBNakZJYVRCbFl5dFZZa2xrTVhncllXRnJRamx6YmtRNVUyb3JVblo0TURCemNVdGpRV0kyYTNKNWNIaExXbEZSYzFSWlZubEVWM0JDVlZOVFlXZExjM1FyWTIxRmQzSjJkemczVGpVd2NYZG9WekI2UVRCM2IydE9kVlpuZUU0aUxDSnRZV01pT2lJeU16WTJObUU0WlRZM016VXdOamhsWkdObFltTTBNakF6T1Rkak5EVmtOR0U1Wm1WbE9HVmlOV1ptWlRBd00yTmpOVE5sWW1GallUQTVaV0V4TnpnM0lpd2lkR0ZuSWpvaUluMD0=', 1756930951),
('698Jhh758Fy47OSrD7McqLeXbhEIlKjw7Awnf4y7', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa0ZRZFdVNFVrWkliRVZWYjNKNVV6UjJkalZ6Vm5jOVBTSXNJblpoYkhWbElqb2lVWFJtVDJRNUsybHZRMDk1SzNoMFFTdDFjVFZ4T0RBd1YySlRLMUZSV0RKclV6bGlTVzVUZFhWbU5IRkNPR2RCZEdVMFdtOHhLMWRTVmtKTFltYzVXWFl2YVRoTWFXOHZTbTFRYXl0NE5IZDJNMVl4YTFZMUt6Vm5TeTl6ZEZFd01DdFdZa3gxWTJsc1JXWktZbFZIY1c5UmVubE1XRWR2TUZsRGJuaE1aVEpzTWtNNUx6ZHZkVmxZT0RCWVJtaHNjMmxXTnpab1dqZHhjVEZpTjAwMU1uVk5OREZOUzJKMFNHNDNabGRUU0hCdVVrVXlUM0ZMTURneVlrNUZUVkIwT0c5RmFFMTJkRXRFVVN0a2EyVXJiRkJNVVROeE0wVkdXR05TUmxoek5qQklVRzVFTVhwcmVtdFRiamxsTkcxbWNGbHBUVEZKTTBaNGFVaEhXVmcxTldGUFN6VlZWMkZKWTJscVpHMHpUSEZ1VlZOM1IwRTlQU0lzSW0xaFl5STZJamswWkdZME9EUmxNV1ZpTnpneE1tUXhOekJoWlRVNE9XVTJNRFEwWXpSbE5EVmhPRGMwWTJZeE5ESTJaakV5WmpZeE9USmpabVZrWlRNNE1XWTBaVGtpTENKMFlXY2lPaUlpZlE9PQ==', 1756934451),
('6nY7HMjZonfDTZQOqElx3fk7FQqnhzNvC49bRXe7', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJalZ4UzFjek4yMUpjeXRyZDNKMlRqTkZUMDkwWkVFOVBTSXNJblpoYkhWbElqb2labXRqWWpjMGRYUk1iRUpwTjJreE5uWnJNMlp0WlVsemNtMXNVR2RaZFV4eWVXTlNVVU16VFhFMWJuazVia2w2VVhsaVVUSlhjSEpRZWpNMVVuTnJaREpSV0RWTGRrdzVVbTlOZEd0eFFqRnhMME5NYUdaelptcG5iVzVpVTJwVGNrWlZWVnB3Vms1eVRscGtWRWQzU2pGdk9EazRRVkZzZVhGRFMxVllWVEpRU2tOTVl6UnFUekpFZWtSNFRYSk9XRGg1YjJkQk5raHJNVWg2WTIxM2MwRnBhVlp0YXpsbGJGTTFjRzVoYjB4clZXMXlWbWxNWW1OUFJGSmlNbkI0ZUhSR1pYRnlNVWxCYTNGNlZWTm9ObEpVSzB4d2RFeExLMjVCTms1WVozVXZUa3BFZVZSR2IzRnJjemxxYVROU1ozQllWM0ZtWjA1bVkwaEtObmhXYkVwR1R6bE9LM2R3ZWpSRFRHZENkREJFTkZBemVXYzlQU0lzSW0xaFl5STZJakkxWWpJMll6aGtOakl5TURkak9EY3dPR05sTW1VMU5XSXdOekk1T1RWbFltSTFZemxsTkRkbU16YzVZakUxWldRNU16TTBOV0l6T1RNME5EUmtOV1VpTENKMFlXY2lPaUlpZlE9PQ==', 1756936900),
('6PnwF3olJ9LObFm7xGuWnfqXjP3qoHPteO01lS5S', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbFJMVVZaWFNqTlBTbHBVYzJGd1pHTmhaVEJyU1djOVBTSXNJblpoYkhWbElqb2lWbTFxVUhwNE1FRkhVMUIzZDNsdFJteGpXamRvTlVKMFZucDNNbkEzWVhKWE15czFVM05hUzJGb2FGTk5iRGhRUTFwQ01HTlljbll4YmxGd2JuWTBhVmhFVUdZdlRXbDZiMU5SVVRJeWRWWjFRV1JRVWtndmRGZzBUVzFZVGpkME9HWm1RMkZrTkVkUlFWSkVTRlpYVmxSUWRYcG5RbXh2VGtWVGVGaEVlVU5UVFdjemFXOTVjVGQwZDFsaVIyeDBjM1J6ZFRjd1VYUlRaMXBZVGtSTWIwVm9jbWhFUW1kaVNWWkNSMVpZVm5ocFNXUnRhU3RMTm5sTFVYRjZaVmxXV0RGQ1dEVTNPSE5JUVdOSVpIWnlLMHhaUmxOdGJsUjZLMHgyUTNReWQyNWpVbTVUVms1a1FqRjJlbVZpTlZvNFQwYzFTVmd2VXpaeWEwMUNXWFF4WTNNMWNXaG1PVnB2VTB4NUwzSnJWV0VyVDNScGFuYzlQU0lzSW0xaFl5STZJbUU1TVRKaU9HTmpPV0pqTnpBMVlXVmhNamMxTldVME1EVTVObU16TkdJek5EYzBPVEZpWXpoaVl6RTJaV013T0RSa09UVTBOMkZtTlRnNU16RXdNbUlpTENKMFlXY2lPaUlpZlE9PQ==', 1756939303),
('6r9kpWa5GK9BkD5RMclZmhlN0VlKarDUUt5I8lOm', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa0pEUTBkMmFubEtRbXhUZWxsWE5FVXJSSG8zYUVFOVBTSXNJblpoYkhWbElqb2lTRFJxZERreFpHdFRWRlJtUTI4ck0yNHliSEZWT0VkMGEyZGhSV1prVEhwVWFuVklabmhDT0ZwSWVGQm9NRFV4TDJSRFNIUkRaMGN3Um5KRVdUTmlUbUpLVFZKME4wVTJSa3hyZEZoMllYYzBSVlV6YTIxdGREaGtkRlZaUzI1RVVERldXbWR4YkdoU1pqTkpZa2RIT0ROT2JESjNSbEI2YWxGS1JXaFhWVTlKZVdGSFdqRTVRbTVtVWl0NWVWVXdibFp4WmxGV01tbGliRWhqTVZGVU5uUnhXRWRhTldkaE0wcHJVazEyUTJKYVZVcHZWVTVKUTA1eVNXRkJlbTVKYW1aQ1NWTkViSFJyWmxnNE1tTTVNMjg0Tm5GdVRsTlVOUzlXT1ZBMVpFZGpWMVozVEZKc1FXSktkVTVPVmtwS0x6SkNiazU1ZW5KUVJXbzJUVXRHSzJwVVJWSkRSMEoxZWpoU04xWTFhWGRPT0ZaallVNDNUREJDYzFCa2VFdE5SbTk2Vkc5bWFUSmpkemxZZVhOTmFYSk9aMjh4YWtWa2VuTkJaRzVpVld3aUxDSnRZV01pT2lJek5HUmlOV1l5TWpVMVpUQTFaRFEwTUdNeVkyUm1ORGsyTm1aaVpqWXhOMk13WkdVeFlUbGlNakEwTm1WaVpHUXdPVE14TVRkbE5tVXhOREJsTVRJMElpd2lkR0ZuSWpvaUluMD0=', 1756926534),
('74fJrccvH7A7RHiP4g3HbvGBQQjCVgobLTxCsqZt', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbEZwYnl0a2RqQXdTR2RSUmtaRFdHZzNURGh2YkdjOVBTSXNJblpoYkhWbElqb2liMHgwUlc5WGVESkNVMU5rYkRsd1QzZFNhelI1T1RkTVZXdEhOVlo1YnpaTVN6azFkRnB4V21WUldETTBNbWc0TVZneVJHaG1XbVJ2ZVZSa1p5OWpjRkl4UkU5WlMxSnFUREI0YVVaalprNWlaaTlLVUZKcGRVbFpSRGRqTW0xaVdHeFZVa2R3VkZwaldHaDVaM1pYWmtZM2IwODVNRlZKVTBoVmJEaHZNVzFSUWxGVGNuWm9NaXN2VVdOd2RtWmtUSHBtZVVOdGJtbDFlWEJTZHpkaWJqRkNiMjlCZUd0alNHOHpVbHBDVXpOWlJ6aDJkRmwxYlRaNlFsaHpNREZsYUVsT1F6TktZVGRNU0VWcVZuWTRSbEprV2sxbVZpdFpObk5SZDBKalQwdHlXSFF4ZFcxek5rMWFSMUJoTVhOTlVFZEpjMkpwT1hGNlZYZFNUbEF3UWtoalJIRllUM2x2ZG0xclMzUlBUSE5FUjFkQ2VGcDNVMjlGY2xOTUszUnZXakJYZWxCa2FWcHBjVTFDZG5KcU5rWmlkRzVCYVhwNlJrbHpZMFl2VTJnaUxDSnRZV01pT2lJell6STFZekEwWWpOak1EYzRNMk01TURFeFpEUmlaVFUzTVdWalptVm1Zamt3WW1VNE0yUmxaVEF6T0RCa1pqRXdNek0wWlRsaU5tSTJOelJrWTJJeElpd2lkR0ZuSWpvaUluMD0=', 1756937953),
('8v1TP6h77eDCAun8R5XOMCDiPo4sF05hBcbugFcN', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJaXRrVlRoa1VWbHRUMmhzVVdsT2RHb3dXVzV1WW1jOVBTSXNJblpoYkhWbElqb2liRmhLVG5GelprZzRURVo2V1ZFNFRISmxRbHBpV0ZCM05VOWxabFpHY2k5YVVuWjJVa2RXV1RkSlRXMUZabWRxVm1KM1FrSlFUbWRKUkhob1kxWnBhWFk0VVRCSmFUaHBhRmxLTVVaaGQwaHJNRnBYYzJWTU9EWkVRVUZ2Vmt4aWJrMUVURmRKUVc1eFoydDFhMWN2Y2xSQlEycGpkeko0WVdRMFpITlhiVmR5Ym10S01FeHFiR3RhT1hwdFMxbE1hbkpPZUhJMlMwZzBVVmRKUlN0bWFteFZNelphTUVSVFdtNWlOR1ZoVjNoUlRUbEplR2wwZFZOMVlXSXpkMW8wUzJKM2RHOW1lRGxGV0M5Tk9VazFZek5HVFdOdmVUZDZiRU5GVm1sWlRIbEVWWGhKV1dJek1WbHpjRzQzY0RGRFIyRXhWV0pOYlVReVFra3plWFV2VkZkeFFWVjVjalZqZFRWUlYwRTNXRzVFTVVwRmFVRTlQU0lzSW0xaFl5STZJbVF6WWpSa01XUmtOalF6WkRVME0yTmhOakEzTnprek5XWTNaR1JrWm1VMFlXVmxOR1l3TXpnd1pqTXdZalppWWpVeU0yVmhNbU15TXpsak9XRTJNVGNpTENKMFlXY2lPaUlpZlE9PQ==', 1756926448),
('92L1fRVbvh9nGhJ6pSSxuYplkErHFazCnqbM2d5b', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJazR5VFVkb1VuWlZWMGh5U0ZWbk1EaDBVWEkxWmtFOVBTSXNJblpoYkhWbElqb2lUVUk1ZUM5SlQwWjRlWFk1UkVRMWQwTndObmhVYzBkdU1WTTJTM2RQVWt4WVJVRklNV1YzVjNSRVdrdHBZMW94Ukd0d1JFc3pXREUzY1hOYVoxZFNaRlJzU1RsRVVqUjJkVzFMVDJjNWFDdEdVM1JNZVhCS1ZXOUZOM3A2UWpoWGRFMTBVakZsY0ZkelZtMU1OalpPVDBOb1duWkRRM2N5ZGtkREwzYzRSR1EzY21remQwSTNhVFpOZDJJMWNYbERhVEZUWTFaVU56ZDJkbFZpWlVGYWJUZHhXVXN2UzNONmJWaFdNbGhDVlhKUE5TODRLemRuUTFVNFVXNHliRVJOUTJWeVQwSlNWMk5CVVdkbldIQlpWVEZpTm1zdlNHaG5XakpPVFhFd1kwRnlXbFZPWjB4NFdHRjBka2hvTkZsSVZtUnBMMU4yZDB4WVZFTjZhamhoYjBkR1UyOUhkVU5wU1NzMWRsQm9hblV3VUV0NU1XWm9NM2MzZWxJeFoyMTBaRFJMYlZReFppdG9WVmRHUVZwMVNuaG5lRXB6VEZZMFIyRlNla1YxZVhVaUxDSnRZV01pT2lKaU5EZGpNREpoT1dRNFkySmhOV1kwT0Raa1pXTTVPR1ZrWkRWaVl6TmxZVEU0TUdJNE5qQTBOVGxsWWpKbU1EYzBNalppWldVd1pUSTBNbUZsWW1Jd0lpd2lkR0ZuSWpvaUluMD0=', 1756934450),
('9b6hsa0AyWKWBOozTxilxrIq8MJsdZi4hADdm2i6', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbTFHZG0wMGJTOTVaVEUzVkRCUGNWWmhTR2x6VUZFOVBTSXNJblpoYkhWbElqb2ljMDVPY2pOclNFbFBOQ3N4TjBsalRsUXJhMVpxTDBZMk1qbGhPRmh1T0ZSdldFUTVUVTFrT1RSWWMxaHhiMnBWWWxKYVdVdzJRMVZpYjFFME9UZG5TV1JOUlcxNGFqRlRPRlpWUTNKSVJEQktSM3AxYkVOelNHRjJRbU56UjBWSU1VODJNMHczZVZOT2RHZFhkVkUxVkZoSlkxZDFOR1YxY2twWGQycERRbFpKWmxsMWVuWXJUaTlJUkZWc1lqUklaMHB5YjJGVlZsSkxiVlJ2T0hFMWJXaHBkMjkwYWtkVU9FVmFVMGRXZGxoeWRXMXlkMWxOYzJKbFJtY3hMMmQ1Y3pkdWNVUmpVRnByTVVkbE1XMURUVTEwUTNwV09XUjRWMVJKTUROdWRucElibUpPV0UwclkyNUpSSFZFYTFRMmFWTTRUVWxvTjNsWlptRlZUR054TjFoU1JERXJiQ3RDUzBreFp6bHRhamt6U2pSTVZtVjVRbGRTU3pCTWNtOUVaSHB4YzBweWQzSmtPR3BWV2paRlVqTXZNVU5MWkVONGVXeExNa2hVTDBVaUxDSnRZV01pT2lJNE1ETTVaVEJpTjJFell6Y3lPVEprWTJabE4yTTBNMkU0T0dJd01qSmxZalkxT1Rsa04ySTVOemN4T0Rsak1tUTVOR1kxTVRJME5qZ3pOalF4TTJJd0lpd2lkR0ZuSWpvaUluMD0=', 1756931978),
('9dv7W3ZrEFmpV5Vm6iKFOYYzdF60wWnVAPrzKvMo', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbFpPU0hsSWN6ZHhjM2xsVkRjdlJUWnhZVEpOYlVFOVBTSXNJblpoYkhWbElqb2lhaTlEVjBOUFdWQllTbmx4VDBwdkwwMUljM3BMVkdadGJtWTJjbTlWV1VOVmVXZFFjbHA0S3psbEswaDBNbk5WVDFkR0wwc3pkblZuVUhsQk9XaEVaM1JqWnpsTllYbHliMFZJUm5rd1FuSXJhMUJ5VEdSTGFqQmlLMHd3Y2tKdWNFUkJNVFJMTkVSbVZsQkdSa0ZaVlhNeWJra3JRekJVYkZNNGMyUTRaRTVLTkVGV2RWSnJRbnBJZFVrNWRYZzFLelJFYW5sWGFubE5PRVJqVGtselNYcFJRVk40TlV0U2NESXhiWGhOVXpGMFRrSldUaTg1WTJsc1JWQlViM0Z6VWtaUGJHWXdOR3hsUmpZeFJrSlJaVE5tT0dsSWNrRlVObnBaUjJoRVkzcDJWVXAwU1dsT1JUaHVMekpPTWpKcVQwdGFlazVMYTFCVVlXdGlOVUZPUWs1ME1GWk1kamhpVEVKeldqZFFTMVE1TmxFeVdYYzlQU0lzSW0xaFl5STZJall6TldZeFpXTTFaVGt3Tmpjd1lURTJORE0zTW1GbFpXWXdaVFE1T0RreU5qWm1ZMkZpTURKak5qQTFOMk5rWmpjM09EWm1NemhsWkdVd1l6ZGxabUlpTENKMFlXY2lPaUlpZlE9PQ==', 1756934564),
('aHqopmwQw4CZvwed2wLQ3duTY8slUc4PlL5ZD1Cw', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbEJzVG05dWMyUk5ZMWhEWml0NVVqRjZRVEptWm5jOVBTSXNJblpoYkhWbElqb2laamxNYVdNMk1XWXJia1pqY0VkUFRVOXhhRE52TDBKaFlYSlBPV0Y1YVc5WFkyTk5PR3h5ZUc1eFlYZ3lORmRSYVdGWE15dFVNWGhMWVcxQ2FrOVpkR2RLVHpCMFVXUmxTM1Y2ZFd4WFoySnBiMGxyWm14WVlpdDZRVGROYWk5VU56RkdVVU1yS3pGVE9HUjJRVGQwYnpkbmJFaHFUVzV3ZURKU1FWQlVNREJyVUU5RVJrTndTV2hHUlZReWFEWkpWRzFXTTNoQlFVOHZWWEZEZEhsUVp6VnNjV3B6YWl0M1FuUldZMWxrWmtKR1pETnZZa1ZoYmtSdmJFSklaM28yTUdreWJFVlNibm8yVEhWcmNuZ3hSSE42TTFSVFVHYzJZUzl1V1d4cU1GZEJhamcwYzNsVGVtVmlZbTF4TjNwQmVWTlhSMmtyUkRGTU5VWnBXa1pwZFc1TVRGcFBaSFE1VkhWTlFsZFFVVGxsTVhwM1UxYzFZa1Y2VW1KSE9GWnJOMWRuTURRek5tOUhXSFl3TDJWRlZYcDFhVmRrV0ZwVlNFTlJRV0pCTVZRaUxDSnRZV01pT2lKalptWm1NR05pWWpoa05ETmxaV1UwT0RBNFl6aG1ObUkzTWpOa056TmhNbVF3TURObVpqaG1NVEZqWlRsaE1USTJaVFU1TWpRNFpHRmpaamxrTUdVNElpd2lkR0ZuSWpvaUluMD0=', 1756932033),
('AieTARpEGACa2DYyJenzlQNxUi3d9vPXLDdq4q34', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbmhsTlhSd01ETjFObk5IYkNzNVkzUTBla2xhUjJjOVBTSXNJblpoYkhWbElqb2lXVlZxYnpWRVZpOW5VbU5RZVZOamVVdHdSVzVCYTI5TldYUXhlR0p2YVRkUFZGUmlOamQzTmtNMVZWQnVNRUZ2U2l0YVNGWnJWa2xvYTNaM2NEQmhZVFF2VWtkclNteE5kREpzTVVOUWVFMU1VWFZJWjNkSk9HSlNkbXB2U1dNMFEwOVFNa2RGVjJwYWJuQlFVRk16UkVOWFEzaGtOVVVyVkdKNlduRkpjR2hQVURRNE9WUmlVbTl0T1U0ME5VMUVhM1EzUkZjM1RrRjBTblptWmxvcmFtaGhPWGRXTkRjelMwaGlTVFp0TjJoaVNtTnpkVzFhUVhsQk5uaHpZMmh0ZHpadk4yTkRhbG8yVEhOdU9IWXpVbFJNTkZNNWNYTjNlRVUwZHpkVE9GZFllbTR5U3pWWGJVWXhPVkJZY1hSQ01IVjVWRmQzU0hGalUyMUhia0ZrU1hCMU1FTkRZM1pRZVVaM1MwTkhVV1V2WWt4M05GRTlQU0lzSW0xaFl5STZJamswWVRoak1XTTVaakkwTUdFNU5ERTRObU5rTnpZM00yTXdZVFE1TnpJM05qVTNPRGs0TURoall6SmhNek0wTURjeU5HRXhZVEpqWlRWbE0ySm1aVGtpTENKMFlXY2lPaUlpZlE9PQ==', 1756945297),
('aYFTZFZUgfjZT8vsz7cwBZQsLPPBl2q6YVXyL4w9', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJalU1VjNRNWJYZEthMWRYVFRSWGRGbHVURlY0TVhjOVBTSXNJblpoYkhWbElqb2lUa0ZNU3pWcGVrOVdVVUV2T1Zsc09DdFlUVlp1TDBaMmVFZDJhWHBqTjJGRFNGWXZhME5aY0VseWFYbFdaRUphTlhGNU9XVkhTVmxIZFdKS1NHOTNVamx6VERaV1p6TjBLMVppYlRKNVZVb3lXazVCVnpkRE1IaFZXRXMyVWpBd2NIZFNhMVkwUm1oUk4ydFVWR28yZGpCdmIwdzFWSEZPS3l0V1VIWjBaVUp2YkdKdGVIaHpXSGhWVkdOT2JqaDZTRGQyYTJwMmJ6bHdXVlJVVFhOTmJHRnBhMnA1TTJwNFoxWlhaek5pVkVsRVNrWjZabUZpYlV0dE5qWkxkV2s0UTNkYVNIbHhWemRtT1ZkNlpXWjNWMmMzYWxJelNXVmtLMWhuV0RCbWVtOHdNVnB5ZFZvNFVreEVNRXRFWlZaeFYxWnVNWGt2U25ZNFQwZzVTbGt5WW13MGJFNXhURTVLWkVKYVowcHBiWEI1T1U0MVNXYzlQU0lzSW0xaFl5STZJbUl3Wm1Zek1XTmlaR1UxWkdObE4yTXdPRE5sWkdNMVl6VXdaRE5pWXpZd09UY3hPRFEwWW1WbFpqUXhPVEl5WW1aalpqWTFZbUkzWmpJeE1ERXlOV1FpTENKMFlXY2lPaUlpZlE9PQ==', 1756933098),
('bJAHtBxhkv6DiNik0qGzkBT053Z3I6GmzI7pDL6M', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJakpDVVVJNFMxZzBaMGR0VVVWbWF6VmpTbmhsZVhjOVBTSXNJblpoYkhWbElqb2lOMmhxYzBsaVF6UkxkbkV2UjI5bFJVODBOWFI0ZG5SdmFFeEpRMmg1VEdwM0wzRjFVVE42U21weWJrVk5lbWQzVnpWdU4wbFZWazFrYzNRdllYZFhiamgwZDAxemQxUnRRMHRoU1VaU01XNUNSVTFFTkVSVU5uRXJabUoyV0daRmJtMURkak51U0hSRVdHSm5hamQwYjJ0a1R6UnJZM2M1WlZSaFRuQlZjalpCZEdoTU0zWktVRkU1VDJSWFozbGtVRTgxYldSdWFtMVJOVnBUTTBjd1VrRlJlVWRVUjI0MGNXc3haRFpvTlhsdU1FUjNTRWRHTmxWeE0zVjFUVE50TVZaV1NtSkxXbkZqYzNSeE9FWjNOQzlVZEROSE56RXJOekJqT1d4NVVUTndiMDAzYkRaS2JXeG5UbFJMVUZscmEzRk5TWGhqTVhWdFRtRnRaamxpZW5GWFowdENZelZ5WTBaVWRrMDRNelpSTTFObFpHYzlQU0lzSW0xaFl5STZJalJoTWpka1ltRXpOMlk1TkdKa1pHTTRZMlV6TURabFlqVmxZV1l3TURjeFl6VTVPV1k0TVRkaFkySmxNV1UxWldZME1ETXpPVFExWmpFNU5XWmpOekVpTENKMFlXY2lPaUlpZlE9PQ==', 1756925145),
('bUaSagXUrInWLhzkDtw4lTU2IRTeOgfche3mHzho', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbmxGZVdSQmFEZzRZa2hFVERWRVFtRlhaV2xEVTNjOVBTSXNJblpoYkhWbElqb2lVRFExYzNaTGFuWXhVVzVtUkRObk5UVjJRbU5FU3pSNVRFbDFiRUp3YjFaaE1UVnNSMGRXTUVocmRrNVhRekU1YkZOV1VISnhTbHBrVURKdk9EUmlkVWR0TmtJd2JEQTNlWEl4VUdoTlJUWnNLMFpxTDFCdWMzZFlaVzB2TDJ4Sk5ESjZXbk5VYmpKWmR5OXFPRE5XVDBSYVJsUm9WRTFuYkc5b1MzWTROM2RsVVU1UFdpdDZSRU5RWjA1Nk1ISkhWVzF6V2pkMFN6SXhRMHhtY1RCck5HVm5NbGxRV2xGTU5IVmxSVVJJV25WMVVVcERLemw2WXl0MmRFMWxaWEJxTlRaaWMycDJVRU15UzJOT1QxcDBkM2RLYTBKWU1EaFBZa2RMTlVWNmRGVldRa1F2UVRaU1pWRmhkVWRoYldSRmVXTXJSMnB2TUZWTlJUQk9lWGRxZDNORksxaGlSa2x5UjJvcmJVOVplbFp6Y1Rkb2RXYzlQU0lzSW0xaFl5STZJamhrTldZME56VTROakUzT1dNM09UYzVNbVZqTXpkaFlqazFaV1U1WmpOaE56RmlOalZoWVdaak56QTBPV0ptTm1JNE1EY3daV001TVRFNE9XWTJPRElpTENKMFlXY2lPaUlpZlE9PQ==', 1756931949),
('BzvrjgSJVOYE0IvRpn8nYHBrkGMGWolxwWG4bjhP', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbXhJZFZoa2VUbHRVVGxuWWxCUWNuRmlUamhYTmxFOVBTSXNJblpoYkhWbElqb2lVM05vV2lzNFRrWlNTRk5RVlRWU2VsZHhXak5rT1ZaQ1FrcHNiVTE0U2sxc1JrUjNOSEUyUlRSSE1HZHZNRWhCTUhkUWRFNVlhSE5KV1hvMFNsWjJlVmR4WkRGWVZsRlhkSFJ6TTBwaFN6aEZNREJxT0d0SVEzaG1UbUo2VkV0c2JVVm5TRk5tT0hGSVoyWkJSbkJ6YkZoSFNGcFFibGw2Vmt4NFFVTXhlVVJrTm1aUFRrUkJOMHMzWWtsU1JsUnZURFZ4TkVKU2FVbFdNaTkxY1cxUk5Ha3pjR05RUjFsbmNEWklSM3BHV1dOUE1reEtTWGd6ZURoQlZtaGxSMGMwYlVSSFRFVlJOV2hQUmxsSk1GRndkRFF5VWsxdWJsTkNZalJKTVRaUGQydENRa3h6Ykd4cGRqRnhUWEpHU0ZsRmRUSlBjME12Tmt0a1ZXMUhWSGhUU0ZObmJIUlJaRk50WTNaU01td3hVa1ZrVWpNcmFsRTlQU0lzSW0xaFl5STZJalV6WldKbE9UQTJZakJqTXpsaU1qVmlNV00yTVdRNU5HWmxOR001WVRneU5qTmxZV1poWWpkak1tUTFZMkZtTm1RMllUbGhZV00wTTJJM1pUWXlZV0lpTENKMFlXY2lPaUlpZlE9PQ==', 1756926535),
('c2T7u3ShOLAcRviQw482CXGglfdgwZplVRatzOkX', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbmxSVTJwMVNIbzNWbkZDWjJwek5uUTJORTgxYlVFOVBTSXNJblpoYkhWbElqb2lTV0l4YlVWVVJtdzBSMGg0TldSYVRIRm9aR1ZxVEVSVFpuWk1NMVEwVlZoVUwwOXFhbFl2U1RWRVozbFlhSE4yVURCa1NFcEtMMFpIYTFCNE9VMU5aM2xFZERCUFJrbEhRVFZhV21WbloyVktZbU5yTm5RclRXaDZXWG94VVd4M1VYSklja0p3VWpsWWVqUlFSa04wU0hCek1FbDFOQzlhVUc1T1ZqbHpaRmN6YkM5eU5VSk9SbWt5TjJSQ2VUQlJkbkJYTjFSQ1pDODNVV3h2ZVhKbE0zUTJiMVY0SzBOTFNsTnlXbEJQVFdWWGFrWkxOa2hpYXpSbmVVVnBTVzgwU1doMVVHNXFabnBJWjBaU05uUlhZM1JqZEVOdlMxVk5ZMUJMUzNrM1NYVTNia3BsU25weFlucGxXVE5qYUdwWGFVSlRlbFo1Tm5SVlNHNXdNbVJKUkRaV2QzUlFOaTlCT0haNVVrWTRkakZrYTB4bFNTOVBNVzlTVG14TFJVczNUR2xPSzJwRVpsSkJZa3hDZGtkbk9HUnNUWGxYTW1Vd1NtOHpjRFJVVFhFaUxDSnRZV01pT2lKa1kyVm1aVGMzWmpJeVpHRmlZbVF6Tm1FMFpUVTVZbVV5WmpZNE1qSm1ZMkV3TkRjeE1UUTFaRE13WkRnNE0yRXlOakZoTlRKbE9HSTRPREJsTlRRNUlpd2lkR0ZuSWpvaUluMD0=', 1756931948),
('C4veg1ha015l4xjsDu1CKlwhVqBmsZY3ZEG7Hz4h', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJaTlxTXk5Q1FVbDJaSHBxVjFsSWVHWlZNbVpYZDBFOVBTSXNJblpoYkhWbElqb2lZelptY0ZSTFZqTjZjbmt6Um5aQ1duVTJiV0kyVjBsS2IwOU1TbFZPU0dsdllWZ3JMMlZqY1UxSmFFazNNVVpGY25WU1VEUkhRamR5WjAwMVZpOXJUMXB6ZEhKWWFsaFJXakpQY1M4ME1FSkNhR2QwVVV4dFFXNU1NMjFzZVN0MFpXbFpkbWRYTlZSNVZGTkpSbkkwZWsxT2ExVk9WWFJsWVhrNFdXUmpkMkY0TjJNMVpYWjBVRFphYjBwak4wdDRVelZOVGxaVlozRmtaR2swSzJaeVJsQk9hbFpPY1VKcGNWSlliVzlEWldoaWVIaHpXRU5rVURScFZXeFVOMkpJVWtwcFZteEhhbVpoTW5GM1dXdGllbVpaUzNGU0x6SjBiWFpOVlNzMVVXOVZlVlJ0VW1kT1dtdEhMeXRMTnpGbWREbHlOV2dyY1hwM1FsSlpWV0kxT1RJM1VtcFpaa2hQVkVWRU4xZEdRMEZrUlVOV1RWRTlQU0lzSW0xaFl5STZJakkzTmpSak16TTFOMkpoWkRBeVltWXhORFZoT1RJNE1qQmpOekE1T0dVM01UTTRNak5pWWpRNU1tUm1NbUZtTVdGbE16bGhZV1E0TlRreE5qQXlOMk1pTENKMFlXY2lPaUlpZlE9PQ==', 1756933234),
('CabDaDGB4MjehKdO93Sa1Tgh6CaibbKomsYBU5Qk', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJamxtUVhsT1MzRldaVWhQVkhKelFVZDRXa1Y2ZW1jOVBTSXNJblpoYkhWbElqb2lUelZ5UkZObGJ6aEJVSHBUYkZrdlkzZGtSV2tyWkUxdFJFTjJjR2g2Y0RFMVJGUkxXbkpUWWxKSGRVeGxlV1JaVUVwNE1tMTVXa0Z6ZVVWRlRuQnFjaTlsUzBwVWRtMVNURGh1VWswellVcFlXWE5ZTjJkVmFtMUlWMVZGVXpCMmVUUjJlaXRXTjNCWWNFNDNkV1JFWkRneVZuSnZaRzBySzBJeWNrMXpRbXhpZEVaTllWSXlhRVJtZDFkVWJHMDBXbXR1TlU5SGVEbFlURE5aWm10dk9UUjJPVTQ1T1RsWVVsbGxiRUV4VWt4eU1rUkRNbkVyVDFsMGMzbEphVFoxTmtab1QwSlVia0k1YlN0MlFVMUdMMEZGWkZkdFZtNVdWRTAwTUN0eWJGZHhXa2RSZEcxQ2EyUlJWMGREVm1oc1lqRk1iRU01ZWpCMFJXTm9OaTh4V0hoS1JYaENZWGhhTHpOd04xbGplVXAzUldreE9TdENTWE52VEd4dFZUUkZWbUZpVDJSSVNuZFdka1l3Um1aQ2NpczRaemx4ZFdWMU5ta3JUMXBzY1ZJaUxDSnRZV01pT2lKaFptTTBNakE1TVRneE5XUmxORGRsTlRrek5UWXpORFk1Tm1JeE9EY3lNR1k1TldVNU5XRTJZbUpsWkRNd09XVTNObVZtTUdOa1pXUmtOVFkwWTJRMUlpd2lkR0ZuSWpvaUluMD0=', 1756931969),
('CavMS0zg9RSWaC9xsWUlRjWjIJGIpOAHTZLKbGjO', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbWh2T0dKRFkwOUplRmhZWW5wUU1FWlVWRmhFZFZFOVBTSXNJblpoYkhWbElqb2lOUzlIVEVveVpERjBPR2xDWmt0SVRTdFZUMjVXWmlzMFQyZHhSbEpwT0VKbFpIYzROMnhGUW1KeFNYRlBhbEpsZVZoM01YQk5NV2R1WmtSTlVrd3lNRGgzTjFsQ2RWVnROVkpOTjFkNmRGRnZRelJsTW1seldXNWFTa1I2V1dOUFdpOWpObFZ6VnpZNWJEQlRVSHBuU0RCcVpEZGtlVWxsUVVKMmRYY3hVRGRGVkZGRlJHNUJXbTQwUVU1NlkyTjZWSGRNWTBnd1puaEVMek5JVVZJcmNVMVNUa2xpY0ZWS1NrRkpWVUUwTkhsT2RUUTFkblpNUjNWS1VtUk9SMFZrZDFjd1JDdHpjbTVUZW5ab1EwczViamt2UjNaRFMybElVbWx6YVVWNVZYcFJXbGhOVUdORmRsaExkVlpCWVhadFZrVnJRVmRHVkhObmRrZzNXblZ4UWpVNFVGUlBSRzRyTUVWYVJXNDRZemxTYkRFMVRrOVhkMVZQZFZNd1QxTkxkSFpSTm5GR2NrWndkV013ZWt4NldIUnhVbk01TUdrMGQwb3hPSGRNT1c0aUxDSnRZV01pT2lKbE5EZzBPVGsxTW1aaE16TTJNRFkxWmpobU1EUTVOems0TnpBNFpXVmlPV1U1WkdFek1XWXdOVGN5TURFek1ESmhOalUxTWpJMll6SXlPVFpoTWpWbUlpd2lkR0ZuSWpvaUluMD0=', 1756925143),
('CFDLn6p6fp48EuXpXELWD7Zs8QCMtMsDPlFxxHT6', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbEpaVTJWblltZHdSemxaVUROMFZYZFNZbWxMVDFFOVBTSXNJblpoYkhWbElqb2lhMHRMUkN0TWJtTnBkVGg1UjBwV05HcEpSazR5YWpkQ2QzSlpiMXAxYkdrM1FrMXVZaXQ2V201SGNGUndiMk4zVGtwRlFVaDFTRkpRVmpRclJXZE1XRk5QZDNWS09HTktLMGgxUkhCMVpsTTRibTlwSzFwUFpXOXRWek53V2tWS1pGVlJLME5qV2t4cGJubE9WWFZFY2tFdlpVZFFObEZJYTNWM2JXaHZXa1I1VVVnMVMyaFdlVmx1SzJwd2RsRlNTVVZXZUdwMlVFMVdWVFpRTlZZMVVXb3JVblp6ZFc1TFJDOTBOa2xZTDJreWVEVnFTR3RRWVRObWNqa3lZMWx0VTBKcFZrUTVRVmR0YkVsbVZFbDVUMFJhTlVwVGJsRlhWRWxYT0RGeWIyNHZNblF6Y1VNMk5UZEpiR3B2YzNoQ1QzVlVaWElyVW5rMFFVWlhNRVZKSzJKWlMxRnpRMWxMUWpSeFYzZzJjR0pRY3pCb05WRTlQU0lzSW0xaFl5STZJbVJpTTJObU9HTTNPVEZtWVRnNFpqbGpaakJoTlRjell6RmlOalV6T0RNMVltTmtORGs1WkRBMU5ESTROVGN3TjJFell6UTFaVFJsTnpVNVpHRmxNV1lpTENKMFlXY2lPaUlpZlE9PQ==', 1756943914),
('CHV6uM4UdmFUW644oZOluzNRmGIW5wWmJTqrDqLw', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbGg0Y1VaWU9EUnliazF0ZHk4eVVqaHJOM2xDVTNjOVBTSXNJblpoYkhWbElqb2libkpsZWsxek1tUnpSSEo1ZUZKME1ISkhaVnBvTTBsT1JETk1hVWg2UjB4MVRHODROR3BTVkV4NVNYQlFkVkUwYVRFdldTdHVkMGRrUjIwMGQyRlhMMVY1Y2xKcE4xQnBOWE4yTWxSUGIyY3ZNa1owVkdOS1pIaGxRMDVpY2tnMGJIZDZTMFo0TUhwaVlVbDZOMGRpUlVGT2FFcGhSazVDZVZkWVRFNUVjalJPY1hWaVUzVmtLeTlDVHpjcmVDOUVPRnBUYVZKcGFWbGxSVVpFVGt3MVkwMWlXRzlRUzFkNWIwRlpSRnBFUXpoS2VFMUZNRFJpYXpkNVNsUnFjbEJyTldjd1VFbE1WR3hRT1VSV2VGSm1TMjFNWWxobllVMUhaSHB2YVZGV1UxQkJkV1owVWtGUVR6QmhjVXhYVjJRd1IyaDVjRmxIVDJGclkzcEZVa28yVFZsa09YQkpkRm80YmpocmVFYzFiVXhMUjBaRE0xbFVNa1JuWlM5M1ZrSkZiM1JRU2xSSGNWUnRXRnA0YkhNM1FqaDZNa2htVmxSTmRFNDFXamhvTHpZaUxDSnRZV01pT2lKak56bGpZbVZqWWpnMlpEaGxaVEUyWXpsaE9HRTFaakkwTUdJM05UQm1NakZpWTJJNU5EazJObUk0T1RFMk1qTmtPV1ZpTW1NME1tUmtPVGRpTmpJeUlpd2lkR0ZuSWpvaUluMD0=', 1756930856),
('CqyJqCQQvS4HvwtDofkbZUplQwMimwmDN2TQCK9d', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJazVyZG5SME1IaFFPR1YwYUhGSGRERTBNM2xoYkhjOVBTSXNJblpoYkhWbElqb2lSWFYwWTFCNlptWnhiSFZ6U2t4clVtUjJPVXRJTmxSSWJ6aFVObVZoSzBoVFVVRlRaVFp3SzNCSEwzTTVNVnBLSzI5UVMzRktSVU5QWmpJNFFUSmhSVU00U1VWdlNHTjBNVE40VWpoUk9IaGljMFpJVTJOQ2Izb3JTMEZ6YXpKcFIwUm1iVEl3TTNwMloyOUNibUZDVFhWSE5HRm9aM28xVG1kUmFtRnpVRkJLUlhOMVYxbEdWakZVUlVjMFNtdzBWMnQxUVZkR2RFMVlTekZ0THpkWmVHRkJVVVoxUmtOU1pEVlhRbXBUVjA1aWQwMXhaa3hhTWxaVU0zcFBNVGMwVVVJMmRGY3diR2hqUkUxQmFHTkZRa2xRYjFOM04ydDNUa2xYUTBKNFVGUnpaa3BqVFVGRFdsRktSRmhzWlZWdGRqRkNOVGRpUldsSWJ6bHhNVUpaTWpCVU1qWlpWaTlRU0RWeGFFOHljbnBSYlZoU0wwMWpkVzFrTldaS2FEZDBVbU5UZFdGT2IzZ3hhVXgyVWtOMFlsTTBTRWs1YUhkWmFsQnBWbkIzVEhvaUxDSnRZV01pT2lJNU5tTTBZV1poTXpsak5USmpOems0TUdZd1lUWTBZV1pqTkRsbE1USXhaR1ptTkRnMllUQXlNREZtTkRCaE5tSXpZMlpsWXpZd1lUTmlaVE5tWXpSaUlpd2lkR0ZuSWpvaUluMD0=', 1756929516),
('CrWsKlRfGbHEG9IYaPMOgEMglQh2yfqXo96EldpY', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJaXRCUjNGUlJ6ZFFPVmN5Y21Zd2JWRTVMMVE0VUhjOVBTSXNJblpoYkhWbElqb2liVkZCV1d4YWN6VnBRbGxIWTJwQ2MwdGlTRmhXT0hBNWRUZGFXbEpGU2pNeVVXSnRPRU5IV2tSNVJIRlFTRWhFTlVSUmEwNDBlRGxZYjNWT2VVVjRiMGxPZVhaV00wVTNlbTAzTmxWM2QzUTRZV05PY0N0NWFYUmxhRE5TTjNJM1FWZDBUM1p0VWs5c1NqQkRNbGgyY0ZOS09GSlJabTVITTNrNWIwc3pkbVJhT1RaVVpEQldhemQ2U2t0cFdHNVhPSEVyYVdwTk5ubDRhV0ZCVjFCNVUzWm9kV1ZtTkVGelJWRm9Ublp6WW0wemVYbHBNekZ2VjBNMGFrRXJiMkZJU0VOemNGSTNjRTQzWm5aTE1VdFdUR1JOVGxOdVF6Vm1VMjlIYW5OU2JpOW5jMjFQWTJSd2NrdExaWEpNUVZSNGJDdENaVzVHWjAxS05HNWxkV3B3UjI1aVlYY3hNWGw2Wmt0TE9XNWFTVFZYZUZwaWFISnVaM0p6VUZaVU9VdDRiR3RVV2xCU2RYZzRSM05LVDBRMVUyZG9hSFJ2TmxCeGFXSlhlVU5IUVM4aUxDSnRZV01pT2lJM05XTTBNVFl6TnprMk9ETTJZekEzTXpneU1qYzFPR1V5TTJNMlpqWXpNRGRoTmprME56UXhaakF6TXpaallXRXdNbVJsWVRNNVpHTmxPV1V4TTJNeElpd2lkR0ZuSWpvaUluMD0=', 1756925207),
('DBDrcn7m43Lcz7ND3h2hhzl0YIEBz38TlwODYJR6', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbnAzSzFob2FVUklTM05aZFZoc09XZE5ibk5xWW5jOVBTSXNJblpoYkhWbElqb2lhVUpEYkdkRllUVlZlV1J5YjBWVVdVc3pVbFl2VlVOMlNuY3ZjRWxDV2xrek5VSnViMEZCY1dKaU1IWnJUMFJ3YTJwRFZ6WXZkRUpVTlUxdU5WWXZhRWQxVDFacEsyeGtNR1JKVEdaMGFtaEJaMU52YjJZMlpEbHZjME00V2tKdk1Yb3ZaME5VYkM4MVlVVTBValJ0ZUdaSGREVlFMMUppVDJOSlJHMXNLMFpTTkUweVlsTjNaa3QyUlVod1VFNHZhRlExV0c0eVJHeHFOak5CV0ZWVlVUUm9WRnBhVkRSRlRqQkhWMGMxTlRJeFIxTnBSVTlxUVZwSU1tOU9NbWRUVFcweldFTllWMWhZYm5SSFlqTkZkMEZ1VkdabmJGZGFaRFE1U210RVZGZDBXRGxUWldWemRGRTBVazR5UVVGd1JISlVVMGgwU1d4cWVVVk1jamtyZURkYWRDOHJSamRMWkZSSlJqVk9lRlZxTjJkRGJYQnRNa2hFV1drclEwNHJiRUpGUlU5alYzVXlkVEZxY1hGTFJucHJTVVZUWTBRcmIyczBSa1pxUkRnaUxDSnRZV01pT2lJMVlqWm1NR1l3WkdJMk0yTmxOV0prWmpNellqUTVPVEF6TnpJMk9ETXhNVFV3TkdJMk9Ea3dNVEkzWmpnMk4yVmhORFUxTURVd1kyWm1PR1UwWW1abElpd2lkR0ZuSWpvaUluMD0=', 1756933110),
('DbkswsvihjyfTsAPV5ydhEyQI8KAruqNezUgVS4x', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa3B4TURZNVZtRnBRMWd3VUVOUFJUVmtiVGQyTDFFOVBTSXNJblpoYkhWbElqb2ljWEpFWWpRdmIzRTJabGxvWVRSTFNqUmtTRTF4TmpoQk9WZDJNallyVlVSdmNVNVJaamgzVUVVNVRqRmpWQ3MwT0dOaWJsQkVRV05qUlVVM2NGQXlNRW8wVG10YVdHMVZhRzEyVURCblpWTlJlRVZOYWtGM1RVZHdjbTEyVFdvM1YxTm1UMkpCZUd4WVlqQklXbkIyT1dWb1JWUkxXVkJZU2s0ckszb3dWVkZzVW1sUE1FSndjMjE1WjBFMVpqRXdOa3RPWTB4b1drcDBZM0JuVlVzMFdESnFkM2xyVmt0elNscFJUVzFQZFZCSGRtWTRjRGhuYzFsTlNHSm1kbmQ1WWxaUU1IbzNUMFlyZUZCWlNtOXhNRGxYTmtGR2RFUm1kMjVXT0dGSmVWbFJSREU1TjBoTWEyNWtZaTl3U1d0aVVGVXdVRXBJV2xkamVqWkpMMDk0TjBsbmRIZ3ljREJJY2tkaFNERkphVmdyYWpOVldYYzlQU0lzSW0xaFl5STZJbUZrTVRWaFlXWTRZV1JpTmpNMVpqY3lOekpqTVRCbFpqUTNORGM0TWpOalpEVmhNVFl4TlRsaVlUVTJOREl3TTJZMk1XUTBaRFUzTURabVpHSTFZVEFpTENKMFlXY2lPaUlpZlE9PQ==', 1756927689),
('dENXC6oiBVdRlxylyAe3pPuIPbAQZROerQSO5cVh', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbmRFVkdZek0wWmlOWHAzTmt0M1Z6aEpOVU40YTBFOVBTSXNJblpoYkhWbElqb2laV00yYzNGWFpteDZTU3QzV0d0U1EwUnpORWhGTW5GU05uWjViV1k1ZFVGT1EwbHphbGRyVDBSUVF6UlVUWGt4YkM5MVFuRmFXSGx2ZFdKcFV6SXdTV2cxWXl0Nk5HSXpPRmxhVlZwSE0yUnBRbmxVUkhCS1MyOXNNMDE2WTFKNk5qZFhibVEwTm5Ndk56ZDNNRVJoTW1SeWFtOXFkWGQ0UkZSQlJubHdVVE5UYUdvNFkzZEdPSFZHYUM5eVp6QllURmN2Y3pCUFRraHdVM2N4U0dOV1JHNUJUVkpYWVZOcVVYUk1TVW8zWXpkbWNUUXhjRXBISzJJNFQwbERXRXBvZDJKS1RIbElOaXQ2T1hCamRYVTFVbkZaTkdsVVYzWkxhMWRLY25aMmJHOTVUbTlFTnpNcmQyOVFNMmR1TjJrd0swVnRNSGczVjFSU2VsVjJPV1pvZFZsc2JtUlBWRTR5SzBadlRUaE5VMDVqYkdob01DdGlSMGxSYldaeGJVeE9lV00zZVUxNlQwZElkVW92ZWtKcFVIZFpSR0ZHWkd4aFUwMHliU3RyYUZnaUxDSnRZV01pT2lKaU9UVXdORGRtWkRGak5EZzRNamd6WkRsbFpqaGpOVE5sWlRVeVltTmlaRFkxWXpCaU5UYzJOVFZtT0dabE9URTJPRFExTW1ReU16ZGxObUkzT0RnNElpd2lkR0ZuSWpvaUluMD0=', 1756941514),
('DKqVWjZM8MEePOKgUfLGmqrYZ5uwjsG4i3OtpuWX', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJalJrUjBnclEycDBOa1V5VGxwS1VYTjZNM1ZvVDNjOVBTSXNJblpoYkhWbElqb2lha1Y0UmtWRllrZzVkV3RZUTFoSlIxaDBRbFF3VDNwTVpsZG9iMHRRTlZrd1ZXUkRZVFJIU21aSVMwTlJOekZ5VGpkSFYwMUtOV0p1YW5wVlVsUm1PRU5UV0RSTmVuZDNXWFl2VEZWbU9GWlJiek12TVRsa1FXZG5SSEJNVTFnMlZtdHJMMjFaYTJSYWIxZHNlV3BPYURKMlZ6RjZhekZ6WVVFNWMyaE5XVkpUWmpFM1dFbHBWVVJFUVhWM05UUmhiRU00WVdWS1kyWkpkRVJtWlRocmFGTm9Va1IxTWtWalRtZDVTak5NV1U5elVYSTNjREZMV1VvdmMxWnVka0Z4UlhaQlpUVlpRVUZvYTBsS1UzcDRSVWQ1Ynk5VVowSndRVzFwVFRkbkwxbG9RMDVpWm1GRldtVlJNUzlKWkRGT1ZGVnNNbUZaYURsb09FeEZURWwzWmsxaWJFc3lkRFZpWTJ4aVJFOXpSbTluUWtwcVVtYzlQU0lzSW0xaFl5STZJbUV3WlRBNU16VTVNVE0wWmpVd09XTmhOR1UxWldJMVpHTTNPREJtT1dWak1EQmlNek5oTURFNE1XUXhORFk0Wm1NNFlUZzRZbVU1TWpZM016WTBZemtpTENKMFlXY2lPaUlpZlE9PQ==', 1756942786),
('DmB2y8MqE2UI72CvIJ5DRmEGHgLxHKP41RfSMxNc', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbGcxZEdkNE1sTnhXSEZoV25Bd1NHSnFjRXAyWVVFOVBTSXNJblpoYkhWbElqb2lUelJFVUhSS00zVjZZMlpFZEdWUWFYWkZWM0psYmpWcVUxWndjRXhqU0VGeVpYQkxSa3czZVU4clIyZHVlVU0zVnpkMFNFeFVRekpOYnpSWmVUVnlSMlF2VTNSWE9XdHZjRWRoWVRkbFYxRnplSEZWYm5kVFRreDRRbXBaUTFWS1dXNHhlbnBXVlRKT1RVVXljRUZGTVRSaVMwUmhXR2hDYzBwbllYcFpWRUZXUm1WbVZFaHdNRUkxTVZsTlNYZFhSVGxtU21reloxWk9hWHBtYmxKellWUlZSazFDWjBGdVN6RllSbGszTDFSeGRrWkViV2hZTm1ReGVFSkNXak5tTlRCcWIyMXdPVmt4WjFWTmFIaEJjRU14Y210M2VUSkdTell2VjNSTmRUZHdibkl3VjI5dVMzTk1VSGRvVGlzMlRXSk1aVEJTTjJwd2NEZHNUVVUxSzFWeGMyUldkREJEYkdOWmEyMHlNazF3TVdkcFJrOUxZMmRGUjNsTlRIWjRVR05CWjBOSmIxWlVObUV5WVhCWFpHdE5jVXRyUkM5VlRUQjZVV0pNVjFVaUxDSnRZV01pT2lJMk9EYzBabU0wTXpRNVlUa3dPRFExTXpRM1pETTBZVGhpWmpFek1ETmtaVFZtT0dOa1pXRTVZemt5WW1VMk5UUm1OalF6TjJZeU5qbGlZMlE0TVdRMElpd2lkR0ZuSWpvaUluMD0=', 1756936721),
('dmDQgA21HC6VPaDOCJNdvEE60AcvuNU8gNOxlYGJ', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa05qT1ZkV05ESlNjWGsyYTNjeE0xTXdTbGxHTW5jOVBTSXNJblpoYkhWbElqb2lTV2c0VW1wbkwxbEdkVUlyV0hvMWQwdDRSV1JJTDJOTFltMXNkMDlZV1RoelFWRTBXbmswUXpWRVIxTjRLMjh6TkhabFoxcHRMMWhVVUZKMVV6UldTR00yWWpGMVprMURPR3R1VG1scmNFeFhTV1JzU21KeE9FcG9kbGhrVFVZclIyMXFheXRKWTFCTGVXdEhNVGxWYldOelUyMHpOSEJrYVhORE5rVjJiR2h0VlRseFpXSkZhRUZHYzB3eVpUVkRTMUowVWxwTFQzZDBjMGxLTm10WlprNWlUMWRKVEhvNFNtcERjeXQ0V2s5d1RFWTJhRzVJWjFOYWFFaG5SbFp5VUZWMFJDOHlabWwxYjI5TU1HbEhVM1J0TVRCUFlVeGlUbFpVYms5NWIzZDBSSEYyWTFkSksxTmtaRXd5Vm1GR1ZraHpMMmcwZEVOVmVVczVLMFp2ZDJwU1RuWTNWV3hIZDFnek5Va3pXU3R0SzJ4V1RrdEZRbmMxVDBGb1IwNTRWRmxRYkUxeGIxUjNZbU0xV0c4M2VXaGlRbUpxYXpKTFZrSlFjM2RTTmxNaUxDSnRZV01pT2lJNE1XRXlNamt5T1RFeFpXWXpaR1ZqTlRsa01EUXlPVFpoTmpCbU16TXdaalV5TW1ZMk1tUTVZalJtTmpZNVltWmlZelUyWlRRMk1qazVNelZsWldFNElpd2lkR0ZuSWpvaUluMD0=', 1756929405),
('DTYpaqWHM20p5P5C5voE4MfFwNsA9NQNIHTKMLY5', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbU5vVFhselUza3pUa0U1YW1aNFdXaFRWMnh0ZFVFOVBTSXNJblpoYkhWbElqb2lhbTlrZGl0dFUwSm1VM1YxYlNzMWNETTFObGhUTlhVd01FSnVZVFJsZW5GcE1ESkRlRFZWU1RCNFUyYzVPRlI1T0hWd2JVWkdNVUV3VGtKTk1VRlFaV0ZOYTBsTE9GVlRZblJIUmprM01IRmtPRlJaVlVob04zRk5RWFJZTTNCRGEyRlhlU3REVTNFMFVEZFNOMVI1ZHpVMkwzYzJOaTk1WkZGVGFEQXZNMU5vT1ZBd05IRjFkVFpYZEdGbWFqRkJTMkV2VGxSeGNsZFBiSHBvWTNsU05EQmlOVFJqWmxsc05GZDJhamh0UVhOV1JEZDFiMnd3Vm1KbGVscG5OVUY0WVRsWGJUTk9OV1ZsT1dOWFNUVTJia1Z0WWtaUFlrWllUVlExVTJobFlUUnJRbW95T0hwMlEyUjBTV3R0WTNjMlZHSXJXRlJHZHpoMmNsTm1SVlJQTlhKTVMzVXJOMDFqVG5KdGFrWkdTRlZUVUVscmJVZDFWa1ZIYm1Oc1FuYzFhbGhQZWxaV2JVRnhTVEZxUjBOdE1VTjNURWN4VFhOTVlXZFFZeTlhVVdzaUxDSnRZV01pT2lKbVpUWXdObUUxTnpSak9ESXpaVFV4WVdOaFpXUTVNRFV4WW1NNU1qQXpNRFUyWVdZNE1HUmhNVFZsTVdKbU1XRXlPR0kyWkdKa09HUmlOams0WXpjNUlpd2lkR0ZuSWpvaUluMD0=', 1756942785),
('dVp7L9OMT5Y0JVz7wlpyXBXhT534tLdR3mRwjJc9', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbkZ5WlRkRFdrNVNaM2xGUmxaMk0xTTBabUp5WTBFOVBTSXNJblpoYkhWbElqb2lSMlZoWkhGdGJUaEpZV2QzYkU0eFVYSlNNbWd4VkhKTlIyRklhekZPVWpkRFdHeG5ZM2hFUTNOTFlpOUVObnBVVXpoek5FaDVVbmxJU1hSVlRVcEllU3RJUlc4MFdTOUJjalJvWW5KclJsVktNV1JpVVdFeVkwTlhZVEpWUTJ0R01HazRiazVyUVV0alkyOUpRek5EZW5oNVlYWkRVa1ZXYkdOdGNFOUVPRkJHUWtOVE1DdExZVFpwUzBSaVRGTjBUVlZrWTBORFZHUkRTekJsTnpkU01teFdNRzFNV2xOU2IzaG5WVE5CWWxKeVRVTlhORFZwTDFNdmFHUkZTemR5UkVJM01qY3pkQ3R3VldOR2EyWlBielpwTVhsS05FYzBRMWhWYzJoNmFURkpjMHh6UTNwaFdIYzNibnByWkc5cU5pc3lURTFXVFZCeU0zQk5OekZxYXpKS2QyVnJibmhwWW5WTlVscE9iSHBPYURCMVNIYzlQU0lzSW0xaFl5STZJall6TWpBMFpEZzJNakl5WW1NM01UZzFaV05sTmpJNE1tWXdZV0V4T1RnNFptRmtOalV4TWpFNE1EYzRaRGMzTlRNellqZzBabUV5TlRFelpUQm1aaklpTENKMFlXY2lPaUlpZlE9PQ==', 1756943991),
('dYc8RAMC6vLDDhUsZHtHRILmNz3zRzbgouyAxn9U', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbTQzZW1zNWRXVTRNR3MzTTNwaVNIZFpWalUxV1djOVBTSXNJblpoYkhWbElqb2laWFZMUVRKSVJXWjJSeTlKVjB0dFp6WnFWazU1WXl0VFUwZHNiakZyTVhCRWMzRlRZMmRRUkhOblFXbHpVVzlFUkRJMU1ESXphbU5IYjNKRE5HdFRUMlowVTFVNE1VaFZWQzltUVVvM1JtRkdNRWxwWjBGRWNVUTFLME5IT0UwMVVXOUJZV1I1V1VJelRqSnVhRmhVWnpSWmJtdE9aVEIxYmxWdVVYZDFhbVpwVjNac1YzVlhOM2RWV0dkMFRXVlZaekYxY0RWTlVXUXpTMDlQZEZGeGEwZGtPWGxwUkRKMWIycERiMVJ6TXk5M2RXTjFlamRLYkhOaGRYbDVhR2xXUzNSbVQzVjZWWEZUS3pKQkswSlFObUpwSzJGMmNsaG5hMXBrVXpreE1tOXZkbkEyVFhSWVlXODNOVlpuYlZReU0yMVVUMmdyV21GeGVIbHFZMFZCY1hneE1rVmlNME5DTm1oeFYwMVFaMFozWkRGSVQySnBXVkZVZWxCalFWWkVaMEUwY2xaQ09HMWFOWEJPVDNoS2RGcFBaelZqWW1GRFlqbFNRbXByVWxNaUxDSnRZV01pT2lKa016RTRNVFZsTURrMFpXRTJNakV6WkROak9UVXhOelF4TXpreFpEWmlZamMxTVdJM1l6VmlOR1poTm1NeFpXUmpOVGRsWXpVd05qSTBOVFJpWXpVNElpd2lkR0ZuSWpvaUluMD0=', 1756927698),
('E5mo5Y3f11RSivKWwPWOhsiHJ18CF5ajh1tBzJua', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbWR1WmxSVVZUa3pVV1ZGZURkT1oySkZaRTU1TDBFOVBTSXNJblpoYkhWbElqb2lSblppTDJVMFl5OVpTR2QyWlUxR2MzZHhUREJzYjBGelNTdElOazF2TWpkc1VXWXlOU3RLV0d0cWRWQmpVR3gzVXpsUlRVd3ZNM1p4ZUhwTlZXVmFTMU5QS3psSFMyMWFXa1ZxVEZWNlMwTnFXU3R4ZWxOTU1rZGthRTlJV1M4MFJEZGxSelI0UXpnclZsUjROaXRuTUVkdFRTOU1iVUpHUkRsa00ycHRhRVptSzJKRlFYaDNjREZUTW5sQ1ZsSlBaRlJHVm5aVmJGazRWRVY1Y1ROU0szWmxUVTFTVGxWb1FsRjNjVTVIYUU1ck1EZzNVbloyVFM4dlFqbHRiV04xU0ZKVWRVUjNabUpXZEZoeVEyOXpiM1ppWTJZMVJrRlFWVVV5UkRkVFUzUlhPVFpOTjFCQk9YSmhUVGRPVDJKUWRsVlhiVzlOY2pKNk1GVnBZMFpqVTJSWVZuQm5hRTlFZUV0VGJqWk1hRm8xU1ZoRk5GWkhSbmw0TUZOM1VEVkdRekJqVVUxalJWWXlSV2hXY0dOT09XVlRjVk5qV25wQ2RDdElaa1U0Ums4aUxDSnRZV01pT2lJd09ESm1ZbVl5TmpCbVlUVTJNalF4TVRsaE1USXpOMkk0TldVeU5UZGxNVEF6Wmpsa01XUXhOVGd6WkdNME9ERmxPREpoTkRZME0yWTJZbVF3TkRObElpd2lkR0ZuSWpvaUluMD0=', 1756925247),
('ELOguGbEYwPPfYBnoGyYk7QRyfjrwr3rcvnrhBZz', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa3BzYzBKM1RqRkhiRGhwVGs5aFkzbHRjak1yUTNjOVBTSXNJblpoYkhWbElqb2lOVmRwV0dwU1NtUlRVbHB3VlZoWU9XcFVTRVlyUkZsMVQyWktObFp1YkVoUldqVjFjWE41UW1wR05ISkVaRUp1TTBwd09YSTBNbVkzWWpsVU5sTlViVFJFYjFKNlNqUjJNbUphU1ZCRmVVcGxWV1UyZFdoc1Z6aElSelZESzNnclpITkZjMDF4Y1hnMGJrdGhRVzUxTTJOTFFpOUpiWEZQV0dreVpGbFhaMVZIYTAxMEwzSkhhR2xIY2taUVlXSlFTMjUyVjI4elQxaE9lak5aZDBwaE1sRkhNSFJQYkRsMlVWbENTR05LU2pSTGJrSm9UelE1Y2sxMVNreFlNRGszY0doc1JuWkVZMlZvT1RsamJtUnZTaXQwY1VWTmVYaGFZMVJRWkdkWmFuVlJUMjVrZFc1VmFHdGpWV3hMZG5rclQwbEZiWFZJVEdGck1rZDNjbEJhV1ZKWE5XcFlSWE50VmtOaFJUUnNjMDh4V214WlZVczViREp0WmtzMFNHYzNkVEk0ZWtsVmRIQjJjMGcxZVc1UVZsaDJObTR2UzFjNFZqTnpPQ3R2VTI0aUxDSnRZV01pT2lKalpqUTRZVEJpTmprelltWmlOV1ZqTlRBNFkyWXlZakl4WldVeE9UTTBZVGs1WW1Gak1HTXdOVFkxTlRSbE5qSmhORFptWkdReU1tSTFObUUzTXpnNElpd2lkR0ZuSWpvaUluMD0=', 1756945410),
('ep25hhDJeD4m8xEjF1ykKGd7HpNgNAwizakdpk1U', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbE5DVW1GRFVXbEpPRFZuTkdvemVYQnVTQzlSTjNjOVBTSXNJblpoYkhWbElqb2lhMDVaSzFoNmVETlFRWHBxTHpjNFJrdzRPVzRyU0VSSU5uQnpUMHBVZVcxSFJWcEpUWFYwTmxwUk1YbHFkRXd2U1dONFZqUkJObVpWZEV0MmVqZEhha2x1VjFOMlZqQTBWbVozYlVKdldYWm5PSGxITVZKRU1UZENPVEZFVkhCb2RuRkxMMFEyWWxCc2NVZEROV0ZXT0UxWlIzZHBkMGxyZURoQk1HaG9jekI2S3pOeWFucDRRV2hRVGpVMldFeE1XWGxXVEdkSGRFeENXak5HWVdReU1GVlhWV3QxWlVsb2RuQkRXVEJEYTFsdEswVmpjMWhqV1N0U1ZDODNZamd6TnpOUFUyVjZOMnh4VjNCSVJsVTJURWRvTlVsS1RpOUJObGRYVldSdGRFTnNOQ3MyT1VoRWFVRldSamd5UzFsMWNqUjZkM05HV0dWclluWklPR0Z6ZGpJNGRGRlpibmhFWjFBeGJ6RXdaVk5xVG1GeFltYzRiMUYxTkV0RE9WTnZWa2szY1RKaVltcHJSRkZZVDJ0M1pUSkZkV1pYUVdWaFZUSkVZbkJ4UjNVaUxDSnRZV01pT2lJME5ESTNaamczT1RNMU1ERTVORGN6WlRSbE4yVTNZamMxTnpoalptRXlZbVJtTWpVeU16STNNVGhoTlRBME16SXlOV0ZoTnpNeU16bGtNbVU1WTJFM0lpd2lkR0ZuSWpvaUluMD0=', 1756942804),
('ep3E0ll9Ygw9Lr40Wt0ZdhO6AIWRZkfEwS3KA1Mt', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbWd4V2paMVFtbHNkM2RZZEV4UFRtRkdObU5sV0hjOVBTSXNJblpoYkhWbElqb2lVMnh3WkVGT1RqSnROWEk1WmsxTE5WUm1ka1pxY1hGdmF5ODJRbmR5Y0hGTVdFWTFVMlp4VUdsMlRUWmtObXB0TDBVMGQzUjRWVGt2VDNwYVNuSlZPSFpMWmxGTkwxZzVMMng0V1dkNFYxbFpUSE14YURSaVRFVlZRVU5HWWxjNU1VdEJPSEZSTkdkNVpEQXZibVI0T0VGb00xaFVjSHBJVEdkWGQwRjRNemt2Tnk5RllsbDFlSE5KVG1GT1drVnhiVWROWlVoeVNuTnFZbkkzYUZveGMxa3JkVW9yWlZGQlVsRkZPWFV5YVdGRVdXbDRNbkk0U1dGVFNVVnJXaTlrUzBaV00ySXZTeTlZTVZCa2NYaG1Za1F5ZFdSaUwySTRURkY2WkRocGJESldPRUZGZG05QlEyVmtNRlZ1V1hwSEwwTTFha0pvT1djeGJGUjRjVXBRVWtSNVZYb3JPRkppUzBJd1ZHaHFUMkZPUzNRclVXYzlQU0lzSW0xaFl5STZJak14TW1NeU5EWmtZVE5qT1dFME5qZzVNR1poWVRjM05XUXpNRGxtTXpWbVptRmhaREJtTVRreU1UVm1ZVEkxTWpVek4ySm1ORGRsTkRrMU5EbGtNRFVpTENKMFlXY2lPaUlpZlE9PQ==', 1756931970);
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('fBYWozatY19cUHQNAVeC6cbooqserz2irakRH8ME', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbUoxVFRRd01HWnpaREpMWVhkWGIyNDFWbFpZV2tFOVBTSXNJblpoYkhWbElqb2liREZ0VW1ZM1ExVmFhbVZqTmtGQ1YwNXpXWEZwZWpCcFVXRnNhblZEY0V4cEx6VjNhMDVEVEhORVFVSjBXVE5SV0hRNWFubHpZMkp5WlcxWVRFSjZNSFJNY0hwemNVSnZPVzVCU0RjMmFtVlBhV0pZVjBabE1HeHhjVkJFTjFkNVZEQndjV001SzBoTVJVY3lPRlpUTUUxQmMxVjRSR1ZWTXl0S1FuQnBOVXhJYzJRemR6bEdkR3hJV1d0VmMxTkhNSGRaU2tOMVltcGtTSE5ITHpscldqRnpOMnN4U1c1M2JXOVVPRGhOUmxkc1NVdFVNVWxuVm1WMmNUWTBPRXR5Ylc1MU1WbExRVEZuWlhaR2VHZHlOR014TWxoMldUZFBhbEpZT1hBeFlYSmtUVVp0VXpWMVJXYzJTRVF3TlhwTVpISkRhVGROY2t0UVdVcFdiSHBLZVZwVVZtUnFiR2xCUVc5MlJtdGhaRkpEYjJ4clIzYzlQU0lzSW0xaFl5STZJbU13WXprd05qaGxNVEF6TURRM1lUa3dNVEl4TjJZd05XSTNOV1ZsT0RKaE5UZzFObUZoWkRKa1lUSmtORE14T0RKallUVmtPVE5sWVROaVkySm1NV0lpTENKMFlXY2lPaUlpZlE9PQ==', 1756936722),
('FjC3t8IKGaVOgVLuBKVjRDfSVe7Ua65xk2pqch2E', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJaXRuWW5rNVNIbFRLMk42YVdoVmVGVkRSVVZvZFhjOVBTSXNJblpoYkhWbElqb2lkRFJaZEVWeVNUWlhTMHc0U0dnMVdqaHdjRXBOVmpKemVrMTRiWFk0Y1c5Rk5reHJLMEVyZUZsbmRuSmlTV3RHYlZCS2VtTm1aVEp5TmxCYWJXUlVTVGt4YkhsSVVVMWhZMWRMTURkakt6TkxibWxDTlRsRU9XUm1VMmxLWWt4d2JXSm1UMGx3Y1RKQmFqbHNkbE5tYVVremEzVktibTVzU0ZVeU9HeHlhRGxTVGxwM2NYVTVRMlJKVlM5TWFpOUZTbFJyV0hRclozbGxSbmRzUjIxWVMzbFhibmRsYmtKWldFMHlVVEZuUlROblJYSkhUemxqUlZKR0wwcEdiMWR1UWpOMFNYQnhUbkV2UVU5aFIwUjJla2xhTTJoT1JUQjVabWxLUkVaSlVGbHZXbmRHYUUxVGMyUTVLM1JrYTJsVk1HVkNXbk01WVVOdmMzWjBiamcwVkM5V1ptRjNNMkoyTldob2NYRTBibGx6U1hjNGVXYzlQU0lzSW0xaFl5STZJbUkwTnpaaU5UWTBZekl4T1dNM09EYzFPVGN4WXpJMU9HWTFObVl6WWpka05ESmtNVFUwTnpRd1pESTVaRFpoT1dKbE1XSm1ObUk0WmpOaU9HVTVNRFlpTENKMFlXY2lPaUlpZlE9PQ==', 1756940484),
('FPqjevKNLuMCrznKGvpr9Y55k90DV5yz37a6D43H', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbmRwVjJ0UVRXNVJTa05NWlVsTlNXeFZXRTlvYTFFOVBTSXNJblpoYkhWbElqb2lNVGN4UnpSTWIwOXlNSGxuS3l0RlFraE1TekoyV1ROVVEzaHFjVnB5V25wWVJVZHJlVmMyVEZvMVUydHZTRFZPTnpKYWJUZHVOVEpOTkVONFUySndkWFZoTjNCWVpWWm5hR1JRYzNZdk9GQjBlbGxsZW5aQkswVkVObGRhUkVRM04zQkNjMWhrTlZsSVRYRk1iMHB0YWtNMlExaDZkRzk1V1VkRVJqZG5WRXBZYVhGUVNIWTBVQ3N5YzJkR01WQjNhSHBKVUZkdkwxTkRVWFoxUm1FcmFEVndNbEZTUmxGQk4xZHVhVFZtV0RCdk0yOVRhMlEyU0hCWFVsWktZbE5uUzNCRE1WWXhNMmxOWVZwcmJrVlJSMVJaZFRaRGVYY3lkQ3RLT0UxaWNFMU1SMEZ3UTNodFVHWkNibFZxY1hrelkyUjZkbUYzVFZkNEwzRnlUak5CV0RVNFRqWkpZMk5JV25KbWN6ZDNMM2s1VlRONGMxcEViVlZ5V21jeWVsbDVSMjlXVGtwVE0wMUhaakJFUlRaYU5qVlVTa2d2Y1ZSeFJFazBkbWRwZHpNaUxDSnRZV01pT2lJM09EWTRNekUwTXpKbFpXTXhOMlE1TVRRNFlUbGxNV0ptTkdOa1l6RTVOamcyTkRaalpERTBOekpoTldNNU9EVm1PRGN4WkdFek9XWXlaVEpsWXpOaElpd2lkR0ZuSWpvaUluMD0=', 1756944086),
('fvSzw8AiEl0kiPSUboFkrOUwCmHKc3ma6FkjL6bO', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJaXRoV2pCU2FuVm1aU3N6VGtkS2NrTlFSRkpWVDJjOVBTSXNJblpoYkhWbElqb2lPVGRXWm5kcU0yVlJaSEpVVkVKakwzTXpNQzlsTDBnemNFOHhkMmg0YVVrM01XVkJjbk01Y0U5emJtUkNOMlpOU0M5MUwwNVNSMjVpTWt0NGNEVlhZMFp1Tm5kdlJURk9TUzgzTjBoU1VqRkNiREJrVDA4eFdreFNiVzlSVDBVeGJFOHdSWE5XV1dwRE9HdFFhekJUV1hSUVlUVm9WbU13ZGxScVdXWkdWR3hEUm1oaU5sTk1MM2hGU2twTldtOVlTSHBZYUVwUEwydGxXRzluY3pSSlUwSm1Ramd5Y0RSRVFUZzBjVXR1VUdWVFZrVktNbHBwTXlzcllXVkNNV3d3TkZWeFNuZGllRE0wZWpGdWJYUk9kVTVhVWtwWVdVWkNZMmxvTVZwVU9FRTRjV3AwZFRWcFptbG9OME5STUVoR1FXVmpVamhOYURseVlsRXpPSFJPZERCalJucFllazFoU0VodlkyMU5URGh1VGxRMWNWRTlQU0lzSW0xaFl5STZJakUyTkRsbU1XRTNZamxsTTJOaE4yWm1abUk1TW1Fd01tWTBOVEUyTXpRNFpEWm1aREJsWmpNMU9HUmxOREZrTldSbU1UQm1ZVE16WkdSaVlqTmxPVGtpTENKMFlXY2lPaUlpZlE9PQ==', 1756926319),
('gAzpbzcRoHzuX1T6NzcmSwU1xtk19tZxQSQkCLic', NULL, '44.202.119.89', 'okhttp/4.9.2', 'ZXlKcGRpSTZJbTVPU3pkaVJFSmhWVVV3Y0dOdk4xRmFUVVl3VDFFOVBTSXNJblpoYkhWbElqb2lURkV5Y2xaMWIzZFpaelYzYW5SRlJrMTZXV3ROTXpVMFVUVnRaVE5UTjJwR1NHdHJSR1V3YUUxUVEyVkRkR2x2Y0U1aVJHaFhlRTFKV0VKdFdHRmlLelZ0WkZORFZFTnpRMlZ1T1c1VlIyRlNZakp6WWpoUlMyMUpXR1JMZVZGblMydFRNbkpPY2pkWGJqSXJiRUZxWlc1dGEzbGpOQ3Q2V1hoR2NXNUZlRkpaVDBsM09HcFlPVzlYTjB4cmVESnVaRmwwUkVOUFNtaExhRFI0ZVRobFJtaDVaMjgyVERoQmVrdHZNalJLUlRGSFZEWm5Wa3BpUmxsQ2RHSm1XRmhrYUZkNEwzVTBWRVZuYjBOd2VtVkpOVVowYzI5SmVEaEJWeXRVVEhWVllTczBUMVl4WkVOQ1luaHlkVFYwTkV4MmFuWlJkRlJzVUN0RlNsbzNUM0E1UjFWUlJUUkhiMk5TYTJreFNYRjFkM2xNZUhObWRIYzlQU0lzSW0xaFl5STZJakZoWlRReVpqSmxNakUxTW1FNU5qazVaR0V6TnpBeFlUZ3lNV1F3WmpBNU1HWXdOamd6TW1FNFlqWXpPV1JoTXprMlpqQTJOalExWXpZd05EUXhaV1lpTENKMFlXY2lPaUlpZlE9PQ==', 1756925554),
('gfKxUDOexZLcZ6eCA9h0Wl9JhF9ZnwQ35d9deIhW', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbkZ3Vmt4NlJYaDBPREp3WkZSME4wWkdXbGwxVUZFOVBTSXNJblpoYkhWbElqb2lOMDFoVURGUWQzUmFVaXRRUWtwTGJ6RnBNbEJsUmt4SE5UWmhjRGhhV2pBM1lucEVUWG95YWl0T1JGZGxMekJhVTJGYVdXMTBLMlZrZGxKNlZWWlpRMDVXV1VWRU16bHRibGhwVFM5SllUQnBaQ3REUzJOWGNrTnpWVzFMUTNkNk9IVndXbmgxYUROek9WaHRlR3B5YUhJM1ZrVk1hR3RMY21sdVJYZEZZbXd5VkdSVFVVVXZiME5VUjI4dlVWYzFSMDRyTVdzck1uWlBTbVpWTnk5TVp6UmxTWEpyTnpCRFJ6SkxVbGxuTWxaMWVtbFpXRGRDVlRkUk0wdFRWV1JKVm1rck5UaENkak5UUTFoWFJsWkVkMFk0VjNsM09YSlBkSE4xVWxnNGIyWlVNM1V2TkdkeGVDdGlWMHR2VlZNd01uSjJRVU54YlVWblRWZENPVkY1VXpaMk1qWTJMMk4zTXpKb2JrOURTM2RDVVVnM1NXYzlQU0lzSW0xaFl5STZJbVF6Wm1JNFlqZzFOelptWlRaak9HWXdZV00yTnpZMlpqZ3hZMk5sWWpNNVltVTBNalUyT1Rka04yUXpNR0U1WlRReE9UTmhOekUzTlRZNE9HTTFNVFFpTENKMFlXY2lPaUlpZlE9PQ==', 1756944087),
('GGf3ezIIuUiIlynwQf18NS2Y5jYiXPOskZWPADxc', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJblF2WWxneWRsWjZTeXRwTmxKRU4yZFZNbHB4YWtFOVBTSXNJblpoYkhWbElqb2lWSEpwYlU0MWFYbEJUa3RWY1ZoM2VXTm1aSGhXSzNGa09HaG9iRzFpVW13NE5ETlhNVEV2U1RWMU5tdGlUVTQxUlRGcVUzVk5UbGszVmxOMFRVaFVRVlZ4YzJWclNTdFZhbGxRT1c1d2RUSXJTMjE1WlhSdWRVMUlSbEJZYUhKM01YVkpXVEJIZEdGRlFrVlpjbVkwY1VsWmNtMDFWVEpwZERoUVJrbFVhVUozTDFWdmFYRjNNRTFyWkRONVRVNDJkbUpYUlVKQlZHc3Zha3BuTm1oRmJYWlRSVk16VVVSRldqVnFkVWxoUjFFdk5rTTViWFY2VUdNdlZIaEtiRzFGVUZWUFRqRmllVUZ6YVd4eE1rcFhlVFZCWjBKek0zTmFSa050UVRSWmN6Z3hVRVpxT1hjek1HOTFjbEo0YkRCQmFYaFdkbEJQU1c1RVp6TTBUWE42TjAxSVowRXZja0pQVFhWSEx6bHhaa1Z5TkhsdFlsVkNjak5FYVRrNE1rSm5UMWgxVkVoRmEwVnJWWFZDU1VOc2VteFFhV2QwWVdwbllYSmhOMVZyVlZJaUxDSnRZV01pT2lJM1ptWmtOR0kxTUdOa1lXUmtPV1poTmpWbVlXSTNaV1ZsWmpRNFpUUm1ORGhpWVdZMVlUazBOek0zTW1Kak5tVmlNemRqTXpFME9XTTRORGN3T0RGbElpd2lkR0ZuSWpvaUluMD0=', 1756941684),
('gkAvcZL4wZablO2OBmjIWDcEgaAWaWP0plbK0WML', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJalp2VW5Gc09UQlNTblJHTnpSeWREWTBZWFYyTWtFOVBTSXNJblpoYkhWbElqb2lLelUzTVZrd09IZ3ZlRTlJWlZobFFtWTBkVVZMZVdsbVFuSm9WMGxZYkhoalMwSkJaVWMyTm5GMWJtZFZkMElyVUhCd1QzZ3lkV0ZMWkRselREVnNVRkJQY1ZsaFZ6WkhjMDhyYkUxUVJFMXRWRWRVWWtGblVuWmxWblVyTVhaVU9USkxWRGxJVTAxTlNISmFaRFp5Y0ZGWFEyTnJNa1JxTjFoUEx6WlFNRkJ3YmxCS1dHNUhVemt6YlVaQlQxSkxZVzVPVEVWemFVMTNiWFJCYTNaRk5WRXZSVXBaTkhSNmRXNTVLMmREVnprMmFGbGxiMnhsU2s5dWRUSkplazFUYTNGa1NrMTVWemRFWWpacU1qVllaR0pOT0RjdlJHRTVkblpUT1hCTWRUVk9ZMGhRU1c4NGFtTjJiVEJ0WkVkc1QxTnZMelJOWm1sb05tUjBjM0kzZG10SFdFOUVTVVpEYjBZMFFuTkdTakZuVERrek56WktkRVp3VW1nNVdqVndMMXBEVjNoRldsRTJTbTAxV0V4NlVsSmFkVFZzU0dkeVYzSkpTMHRNYkRBaUxDSnRZV01pT2lJMlpqQTJOV1JoTjJWbE5qWmhOVGRrTVRJM01qZGhPVEkyWVdSak4yUXhOamRoWldaak5HUmtaVFUxTVdFek1tUTBaVFEzTUdFeVpXWXpZMlU1TmpNeElpd2lkR0ZuSWpvaUluMD0=', 1756936899),
('gKNNYTtBfA85BWKgZlQWS3gSFFWBUd0cJ6MZq4Ai', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbEl2YVdGT05VNXJNek5yWnpWV1RGTjNUMVpNUzBFOVBTSXNJblpoYkhWbElqb2lSREIxVDBvNFJrVTRRME14Y0d0UGVFOXZPVTExY0ZWa1pEZEhhVzB4WTNkRGNVOWlkRVJvWVRCVU0yaFVWbkZVYlZORmQyVnZSVzVaUnpKc2J6WnhNM05JYlV4bWExY3ZiRUZMYVhwT1RqRmxSaTlPZFd0aWNtRmxSMmgzSzJ0VmJYcHpSamd5Y0U5RFFVeEhVVlJ0TDJsRGFXZE1SR3dyYlVsUVQxY3JVbk5qZFhSeE4wWjVRMVptWml0TVNVdzFlRmRuU210Q1RXSnVaSFZRU2t4VWVESktiV2Q2VDFWQ1IxaExNbEphZVhsVmVVVlVZMUkxTDFvd2JXUlJiM1JOYWtJeGJ5dDZNRmw1Um1kcVJETnlkMWhoUlVsb1VWVkhRelpPWjFGSVpuaHBRU3RzY0M5SlVVOXRZbEIzUTJGVE5qZHVTVTlWYVhVMFJUZGhNbTlITlRSUlEwbEJWRVo1UTNsMlMyUTNTbXhTU1ZSRWEwdFZUa1pVT1M5aVMzWnhkSE51ZGtWS1p5OVZkamsxWlZGUmRHMUtkVEJoVUZWS1YzWTFORkZ4WmtZaUxDSnRZV01pT2lJNU5XTTBNekEwWWpKak0yUTVNR1ZqWkRFMk5qTmlOVFV5TWpsbVpERXdaVEJtTW1KaE5qaGpZVEZqWXprNE1EVmpNak5sWTJFek5qRXhZVEJrTTJGaklpd2lkR0ZuSWpvaUluMD0=', 1756943989),
('Gu7F8Wc5PYhWYPEV2VGUrFHS3ecSNutpuRLLUUtL', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbk5pWjBWaGJIQkRZek54Y2pCNlkwNVFUMjgyV0djOVBTSXNJblpoYkhWbElqb2labXRNV2pSU1ltY3lTRGh4VjBabFZYTlhkbkZJVWtKME1HMXRhMk5vZFdkWmRUVnJlbFFyVjNKa1ZYWlBZVFV6T0VwS2FsTnlOVUpQUzNGeFZGVllaVGx1TUZOU2Fpc3dlak5MVDFSa1F6VklWR1F3T0daSFFWbFVRMGhrWWk5V2QyTk9PR3BsVkdwUmNHUXJRVFpwYUZGMlEzWkJkRTA1ZG5kYVMwcEhLMlFyVWtzNGJ6TTNVVkJxWmxoNGJIWkpMM3AzVTFCSk5uaGhTVlZtTmxwT0wwODBNRUpuUnpaelJXdE9aVVpXZGt4MllUUnJhRkpETW1SMVpFOXlPV2htWW5OVFowdEZhbVpoTkhJd1pXRktRM1J0UkZSdlZuTTBNWEoxTVV4bWIyc3JkbFpvSzBoeFluQnBLemd6VlN0Wk5DOHlhMVJzWW1GaGVEQkxXVGgyVFVzNGVtVlZSRmN5UW1vd1QzRk5RazVMWldOb1ExZFJaM295WW00MldqQkNjekpXVDJwa1VWVnlUMGhZUzNCaGRVbHNObkJLT1RGTlprMXpWa3RhTjFFaUxDSnRZV01pT2lKak1XUmpaRGcwWlRBME5tTTNaR1ptTXpVMU5EYzFZalkyWkROaE5EWmtaV1kxT0dVME5UYzRZVGRtWmpCbE9EUXlaak13TnpkbU1EQTVaRFZqTkRobElpd2lkR0ZuSWpvaUluMD0=', 1756930861),
('gxYXurl1W7Jvv0Jqg24pWMC6kw9mA66h6HHYDOSO', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbWt4YlU0NVdYUkVPRmxEVDJOSWRXNVJSakZZYTBFOVBTSXNJblpoYkhWbElqb2lMeXRSYUVKaEsySnhWalZJZDJKbkwwZG9SMUZZUlhwa1dtVktTbTkxVlU1bVdXdFpRMWd5T1M5WFVWTnBRbEp1V1VJdlYyRk5LMWxYV0ZsMmRFWk9TSEJVZEVGME1qVlhjalZLVUhGYVduTklUbTAyVEZZelIwUkJUMG94Y21sM05UVkNibXBSSzFCVUszbEtLM2s0ZFN0dGNrdGFNR2xaUWxOWmFIQjJXamg2YjFkdU9FTlJPVmhrUm1OTmFFY3hiMUF2VmtZdlVqWklabnBQWVVseE4ySnFlVXBJYW5sM1FYWmxjVGt6TVVaSWNYcFpXRWMzUnpWRGNrNU1TR3RVZVZGbmN5OHZVa0U1V0hWMWMwcFRNSGxPY1ZWcE1HOVNhVmRRWTJVNE56ZzBaMVJtTDJsa2FXOXhUV0Z3ZERGU1JFbHBUVUV6Y1U5TVdrZEVTWHAzV1ZGbmVHUklVakpFTUhvd1UwTlJUeXRKTjJNd1p6SkhaRGsxWkU1MmVsRnVjVGd2VWpKbFJFTlJTVGRYTkV4UFYwWmFaRFJVV2poM05uZGtUVmhWTW5jaUxDSnRZV01pT2lJMU9UWmtaVGMxWmpJMk56VTBaREkyWXpGbU1XWXlaRE0xTVRNNVltTmtOR0kxT0RFMU5EZ3daV1ppTVRZeE5qQmxORFUzT1dVd1pqVXpaVEF6TVRoaElpd2lkR0ZuSWpvaUluMD0=', 1756937991),
('h8ixDsTl9sZFISqide9b0fZqwCqcQpeGvyOklxO2', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbUkwZVRCWVQzWXpOV0pxTld4SlJXaEVRVU5zWmxFOVBTSXNJblpoYkhWbElqb2lTV0ZLUjJVelVsUlljMVJrUkdWMGRXTldSMDFHYkVkUmVYTkpTeXRoYkVSdFMxcEZhRmM1TTNOMlZUUlZhamd4WVZKbWNVMTVSME53TjIxbGNUQmpPVzUyTWpOaFNVUk1iR3RVVlNzMlZVbFpVekZyZFZWR1VrbFdjMlFyTWtSVWFYWTJWRTUxVlhsdVNFSmxSV3hZYUhWQ1R5dDZiRU5TUzBsakswbzJVVlZzVGpob2FXSnVSMnRQV0M5cVJHUkpjMGxHVlZOSVpWSnljRlpFU0U5MlFWWTNSVkJwU0d4MFZWTjFha1ZpYTJKR1lYQlFkazk0Wlc4NWVuTllOVmRLUkhwVmJ5czRkWEpsVTFZNU1sUnJPVTlCTkV3MmRFb3Jkbm95WWl0S1dXRllVMjk0V1RSblNtZGxjMHhwZFVwc2VrNHlhRlZvZURkeVJXNUVWRm8yZG5aTlFVRlVjSGQ2VkdWUGVqWkhUVmczTjIxNE9WRTlQU0lzSW0xaFl5STZJak5pWmpBeVpHWTNZamMwTkRFMk0yTXlOamsxTXpoak5HRTFNbUl5T1RrNE5EZzFPR05pTkRaak5HRTVaamcwWkRNNVpEYzNNR1psT1dOak9ETXhOMllpTENKMFlXY2lPaUlpZlE9PQ==', 1756933322),
('Hh2krZPHVB1q6xXGAyabkZhqbinPIXhJI8WaUqNq', NULL, '114.10.135.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbTF1YmpKakszVjVjbTVxWTNkR1NqQmFZalpqVUVFOVBTSXNJblpoYkhWbElqb2ljVXhLVVZWUUwwMVhlVFJ4VTNOdGFpOUViR1pVY0dOT2QyaHlXVUZqTDAxb01rRlpjVzlyTURsWWQwUnpRWGRCUTAxUFl6aGtjbU5vYUhoaU9EUnJPV1ZpYzNOTVVXVjBRalZqVFVjMFdEQkpURzFyZEZac2RqUklXRFIxYzA0NVEwWXllVGRzTldReFZXVlJaRFJ2Vm1aakwzSkVZMHRTVkhSUk9FNVFUMkZ6UjJWSmFWbEVPVzVtWlU0cmVUSTJNa1JvY1hRM2FFOVNZMk5GUTBoM0wxcG5NemRMTkcxNGNUaFZZWGhqWTJSSlRGTjZjMGh6VEVZclJYRkVaa281UkRSVGMzVmpkeTlHY0ZFNFVFbDZjRk52VWpWUU9HeFNSQzlxUzNOM01Xa3dZWEZpYkhCT1pHbHFRbXRsZFZSNGRIWkdkMkZ2VFUwMmMwdFplR0ZDTTAxbGRHSndhR05uVFU5aFF6VmxhMHQwTVVwWlNrRTlQU0lzSW0xaFl5STZJalF5TWpRNU5ERTNOemRpT1RFeE5ETXdOelkzWTJObE5XWTFNbUZpTm1ZNU1qSXlZemsxT0RkaE5ERTRZbUkzTjJZMFltWTJOVFJsTlRNek9HUmxNVFlpTENKMFlXY2lPaUlpZlE9PQ==', 1756945822),
('hvsYNzWHHj5jz3su0o78MGAqrxjGkoIDArpo6NFi', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbUYxY1dWVlZFaE5UM2xuWTJZemVYZGpTSGRXVldjOVBTSXNJblpoYkhWbElqb2lRV05qZUhwNWJUQXllbUpsTlZCMFVVRjNhSHBEU2t0b2JXaDBkbUYwVVRsU1JVYzJaQ3RXV0RFcmRucG5kREYxVkc0clkzZE5hbkUzUVVOa05FdEVaR1IzVWs1dVNHaE9XbUp1VjJNM1VqaGlWWGwzUnk5SWJIWXJZakUxVVdSTVpHUTJWbGhOVjJ0U1pYSlBabVZvTjJaTVozZGFRazVFTlRGcVJYZG5XRFJCZDBneWNqZHJNRUp5VTNOdFl6VmpSVEZZVDJsWlJrbExVRGR2TUVGc2JYSlFWVzVVY1U5b01Vc3haMjFpYXpjeVZ6WmphRkEzTlc1Q04yZEVObVZrWlRrek5uZzJZbTFzUTNOUVVHVkxLMlpTTjNWQ1FubFpTRWRtVUZGSU1tZzVNQzgwYVN0ek5FSnhlVzFPY1V0RloyRm5jbXgzVlRKc1VVdEVWVE14UW01RFRFdHRhamhpZFRNelJYWk5ZWGw1UkRKbUt6Qk1SRU0yUlhkeFFVeDRjbUoyVmxaaE1TdE5TemRhWVhoM1ZFMUZPRGhWWWpCbldXNVBhVnBzVDFNaUxDSnRZV01pT2lKa09EZzVaVEkzWmpkaU5HVXpOVFF4TWpnMU1tRmtOV1JrWkdZM05UZG1aV016TUROaVlqZGtOVE15Tm1ObU5HVmhOMkkzTkRBME5UQmtOR1JtTXpOaUlpd2lkR0ZuSWpvaUluMD0=', 1756927688),
('I7h2wAGsKSaSr4xginCmEQnPvAxlSUjzJSjyvSzt', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJamRFT0ZWblNuRXJjV1pSV1hsbU5UVnZlVTk1ZDNjOVBTSXNJblpoYkhWbElqb2lOVEpIWjB0QmNGVmpTa3QzYVM5eU1GZENNR3RzVGpadFExQm1jMEp3TVdOa1EwcFBaVTFqZUdwTlNETjJlRFl3ZDBwVVRESkJOek5pWVd4TlFsWm9OMFZuUjNwRFZtOVNjVFV3VFZKb01UUmlObkExVUVveFIxbFJLM1JVVlVaR2FucEdSVXhNZGxWMWRrbERPVmt5TW5oTFpDdFdXVkFyUjJ4RmQzSm5WbVEwY0hwbldFa3hlbFJyYldaMFEycFNUblJEYW10eGFXaG1iMHc0Ym5Jd1Z6TTBWV0pqZUVOWldGSjJibUYxV0ZkQ1IwZzJlRE5RYlhCbU0yMDJZMFp2T0U1dFFrcDRVRFpoS3pObU5tTmlRVnBpUzJselJtOU5kVkJ0TkN0bFdtOHZURUp4WlVOT2NIVk5UREJhWVRSQ1ZHSTFPVGRJWm1Sb2JpdGxiR2c1UzJsUVJqWk5jR2xPTlRGaVZUbEhjRWROYkU5Uk9WRTlQU0lzSW0xaFl5STZJakptWlRBek9URTNNV0V5TjJJMk9HVXdOVFJoWmpVeU56Y3dPREkyWTJWaU56aGlNRGN4TldOak5XWTFNekF4TURRM1ltTTFOVGhpT1RCbE5HWmlNMkVpTENKMFlXY2lPaUlpZlE9PQ==', 1756945338),
('iKQlfDGEKqAoHbDQBEJx17SnLdTWHwJ0piTCm61z', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbEJ0S3poa2MzQmxabTg1VTFKR2JFMXZTeTlTUWtFOVBTSXNJblpoYkhWbElqb2lRVzFIY25rMFEyZENOMnRUTTB0MlNFUmlTamxLYzBFM05FRm5NWFJPV1hwVGRXSnlWR1I2TmxwRWJUUkZkalJ6ZEhCd05DdE1XRmxoWTBoR2VWVXlNVkJEYm5oa09FaGFVRE5FTW1GU01HaElUVkJUTVVOTE4xaHFNVEZVYTFwR0sxRlBObVZyVWpOS2JuUnRLMWR0WkRoWFIwWkhUVmRLVUd0blMySnVVVU1yS3pBek5VSXhhWEZHU1hacGNXbG9PV2RKZDJkQ1pYazFRa05wTUhabmEwUXhlbWhtV0ZkU1ZHOXRORUYwU1UxTFEyaDBjV2RGVTNGUmRHaEtVbmhCYkVzM2QycEtNbTlEYlhNM1VGZEtlaXRJT1ZwMFZEWlRRMjVsV0ZKVFZVOWFVWGMyTUZsTU5Ha3lLeXRGY2twWGJsQnBMMUF3UVM5SVZIRnRMekp4WWpkU01tMDFURE41Wkc5cU9EVXZOMDFoTUd0UE5sWXhhR292T1VFeUszWkZjMmM0VG1GUllsWnFORFY0YjBKMlVuSnpLMjlESzNSSEsxUnpaMVJhVmlzaUxDSnRZV01pT2lJellqRTNNR013TXpabE9UVTROV1U0WlRneE5qWXlaR1ptT1daaE16RTNOVEppTUdNMU5UYzRaakU0TnpNME5ETmlaR1JoTldRM05EWmpaRGczT1RrMElpd2lkR0ZuSWpvaUluMD0=', 1756939193),
('IRq8fm0YWxB1vg9nKHnKKhgh0ArqIi5Xjw3AEuUS', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbFJGUzI1VVdGWk5PREpzUnpKSWRUSmpkbmhKUTBFOVBTSXNJblpoYkhWbElqb2lRMWhMWTBaU2JXNURXa05rWm5BNGNTOWhZMmMxWjBrMEwzcDFUamgxWkVsVWNFbFZWQ3N4T1ZjME1qUlRhWGswYkRaNlYzQkplWHAxZVVrMFRpOXRSRGsyTUZwb2VFOTFTRXg0YUhkNlNXVkVRekpGWldGcVMyMWpVRzVRY1c1dWJWSlVPREJFZEV4T1pqWnZRVGRTUmprd1YyODRWMDV4VjFZclVFZ3pXQ3N4V0dOd0wzWlBNRmxvT1M5YVdFbFlVa0ZuYkdVdmFGTkhTRkpLUmt4NU1UWXJMMWxaUm05TFNIUlJXVXBPWTBnelNYSmxOV1V2TkdVNVNpczJRVTk0U3k5d1NDOVFNRTVDVFRsRmVXSnVUM0JpU0U5RlNHOTRXR1ZFY21SeE9XaFpabTUyWmpOdWVGUkRNVVIzWkhCUU9YbENRa2RsUVhrNVYzZHpiek5VVDFWQ1MwWjNXVE12VG5KS1ZtcEVXVmhtVjBsdmFuQnhhV2h5UjFWcmVrUk1hRXBsV1RRMWFuRnpZVnBJS3pkSVVraFpVRVF5V0hGaE1EWmtUVGh6T1VzaUxDSnRZV01pT2lJeU1tSXhOalV6WW1ZME1XRmlZekZoWmpoaVltTTJNakJtTUdZeU4yUmlZVGN3WWpObE5HUmpaVFV4T0dVek1tRTJPRFEyTkdVNU9XUmtNRFEyTnpGa0lpd2lkR0ZuSWpvaUluMD0=', 1756942853),
('itCL3gNL4qAZ0HIzvoAlFH4Vod5rfbwok7N3TTSF', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbnBSV21kTFpFOXhORmhpV0dWQlpYVndWVXhGYmtFOVBTSXNJblpoYkhWbElqb2lSR0kzUlVoeFRsVm1VVFJHWVRoME5EUkxkbGsxUm1SWmVVTlhiR0Y1ZDBOSGFFUjNkREoxWjBOWVNuSlJhV3RzZVU1bE9EQmFOa2wzVGxScU1GZ3dZM0pUWTNkU0sycFdWM04wYm5oYVQxbG1aRE5aT0dSd2JuazFSalZ4WlZOWVVWbGxaRGhxUmpCS1lrVkNUV0o0THk5UllVcERjM2xrYkdWYWNUQkJiVlpMZFRWbk9EazBNbVpYTTJ0dU5rZHFRV2cxUVZWS1dIZFZNRk5sY2xKSVFqaGFRakF6TWxCc2JFYzVaR1ZST1VGMFFreE1iRGRXUkhWTmJ6ZDJMMEpWY25sbVJtUndSVzlrVlc5b2VVUkVVRXBIY0ZWVFVtNVRSVXRzU1RBeWNYUjNRMnBOWWt4aWExcHZkbU40TjI1cWQwUjBORTgwZWk5WUx6ZFBlRTlQS3pBME16SnhUMHBaU0ZSQmJrdzNiWGhYTnpKWFRYYzlQU0lzSW0xaFl5STZJakF5TnpBNE1XTTFPREl6TUdNM1pUSmhNemMxTmpnMllUWTBabVF5WkdRMk1EZ3lZVE15TmpnM05EVXpOR1E0WVdFNE5qYzJOVEZsWW1NeU5qZ3pPVFVpTENKMFlXY2lPaUlpZlE9PQ==', 1756939194),
('iUZqRnDxJ4u3Ftd5V9mozFxOJannBS7QnYD2ArgY', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJaXRpZVM5UGJqZEZaazFTVERsUU9FeHNZVFo0YVVFOVBTSXNJblpoYkhWbElqb2lMMjFpYWpGV1ZGaG1RbEkxUWtrdlIwY3pkRlpCY0RnM1ltUkJUbE4wWWl0Q1pYYzVjVkFyWlZONGRqbHhWM0JDYWxOUmVWSnJXRVoyUm5wSllVTXlTVm93Y0V0WVRqSkVjWGdyT0VkWlFYTkNlbk5xY0c1cE5qaEVTalIxU21VeVQzWnNTV3RsTjJ4NlZ6SkZXRFkyWjFKU01qUkRPRFl3UVU5YVYxY3ZXalkyWkN0R1ZraEhSMlJSVlc5blVreGFUa1ZDWjIweWMwSnNSbmhwYmxOUU9FeHhNVXhEWm1Sell6SjBaR2xvTldabldHNVBPRTV6TlZkck9UbEdjRlJyVVVKaE1sSm9UVEUyVml0S0sxbFhibUZGT1dsU2VTdG9ibmhYYURaRmVEZHZNVnBNYm1STGRrWk9NbFZMYkVWaGJGaDNXVkkxTHpJclpXZE9la2h2Uldab2NXTnJVRU5vVWpGTFVTOWpPSEpPY0ZaRU4ydFlaSGR6TkVWdFFXSlVTM2xCUmpGRFRrTnpibkp3YkVkUlVsbzJNSHByZDA1Rk9GaEJkVmsyVEU4aUxDSnRZV01pT2lKa1pHUXhaVFUxWldRNU5USXhZalJqTlRGbVlUSmtaRFEwTlRnd1l6TXlOR1k1WW1abU9XVXlOekE1TldJek1XRXpabVkxTVRKbE4yUTFaR014TWpKaUlpd2lkR0ZuSWpvaUluMD0=', 1756940419),
('IWj1Y9IZliFiAkGsETahP6Aw605YsjFn2dMxBkUC', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbEJKWjNkYVRIaEJTbUZpUzB4RU1UZE1lVWcyU2xFOVBTSXNJblpoYkhWbElqb2liSHBPZUZSUldFMU5hWEE0VlhKdWFFSTVNRFoxYUVSM2VWQkdiekZGYUhKcmJIbE9Sak5oZEd4TmFHWkJZVTQzY0hwMFFsZGxhamhCTDA5VFpEWk5RV3h0ZFM5SlRUVjRUMnRYVEVkNVprVnVZM28xV1dobVpWWjRjR1pTYkdaRVJFUk1SekJDWjNsWmMwZHBPWHAyZDFFck1GSnZibW8wTTNnNGFERkdaVTlJZURaSE1rZERSM28wWkhwNFoydE1iVmdyZEZwNmMyZEphMVZvY21adVdVSjJSWE53WTA1VWJFcEJkV3BKWnpSWlkzTXZSRTgyYVVkamJFMUpkMXBMVGt0YVNqZHRTelpUZURodFp6UmxWa0ZWY1ZObE1EZHNjR2xKT1daRVNrWjVXREl5Tmt0R2VYaEhiSFJzTjFkV1dGaHpNbkZ6VlZSSGIzaEpRM0IzVjBGNFpqZFpUemRzY3pKbGRGcE1SV0p1T1V0cmRrVlNXbTVJTTBneldYQlRRMU5ZSzFWWU1tUTNOVTFpWTFCRk5sSTNiRTlPZDNkS01HOVVVRTVYYzFnaUxDSnRZV01pT2lKa05tSTFPVE15TTJWbU9ERXdaR1JsTWpRMk5HUmlNMlJrTVdJMk9EWXhORFprWm1FM09HVTBNVFpqTm1OalltTmhOems1WXpreE9XVmlZMlk1TldVMUlpd2lkR0ZuSWpvaUluMD0=', 1756941523),
('jKzvhhhSMsY6px5yFRLX0BQIX3qaEVChdSZA0uK6', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbUZ0ZFdJMUsyOHJObFJwVkhrd1pUbFdMMUZKYzBFOVBTSXNJblpoYkhWbElqb2lXV1o2VFdwamEzQlVUbmhhVm1GcWJIWk1NVUZxYW5FNFozVnJkRXBGUVZoWk4xTlpXbW8wTkhGSVlrazNUMWx0ZEZOblpVbEdRMmhvVUhkSGJFYzFRMWhzV0dWdVVWTlNla0ZJY1ZrMlQwWXZTWGg1U0ZreE5FSXhlVGgxZURBdlNFZzRVVUZDZEdOSFRtaDRNR3R5T1VKMmVtcHpkMFJ3Um05c2QyUkhhR3R0YVc1MU5TdHZMMGwzVlVOQk16VkhaekV2Y0ZRd00wTjFPV05RVXpSck56aFlhRFV4YldwTVNrUXlaVTlqYm5sUVVrRnJPV1poYVZGcFdWUlJVMmh3TUV4VWJWVkJOWGxSVnl0RVRHaHpLMnhKWm1OU056UkRibU0xYnpObWIySnZVMGhIVDJaQmFqWkxXbVJtWjJjelVsZFBiSGRWVlVOWlN6TkxXVGt5THpoQ05FUk5NV2hJWVM5S1VtMTZjMFpxTlVkUVZVRTlQU0lzSW0xaFl5STZJalZrTkdRMFpqVXlNR05rTVdJM1ltWTFNREZqTVRBMU1EWmxaR0l5WVRNNU9URm1NRGc1Tm1JNE5qVmhZMlEwTm1Zek1USmpOelJpWVRZeE16QmhZbVFpTENKMFlXY2lPaUlpZlE9PQ==', 1756937942),
('JLIUX9R9F6qpF2ujYYqyH2YXQ2W2YpFqhe69WWg9', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbkl3T0Voc0wxcHhTbWRQUWtjMWR6Vm1hVWd4WVhjOVBTSXNJblpoYkhWbElqb2laRE5ZWVdWSGMyWkNkVk5WVEhvMVdGVTVRMFZPZDFoc1ppOVViV05QSzBaelpuRnZObVJsTjJkS2RqUnFRa1ZuVnpnMVVrOVFTM0poYW1GWVIxVnRNMUZCYmtWSFUyVnBWM2RIVWpsUVNUQkpiM1l6WkRnclRrdFJVblF5Tm1ONmRYbFhUMlJCY1VWelIybDVNMFJ6ZGxwNE9GbEtUVU14VEV4eGVEWTNaV295ZGtGclZEZEhNemhKWTBKblQyVk1TWFZsT1hSU2FrcE5NRU52TTJrelFuaHlaMlZTZEdjeGQyTjRTMlJNWVc5QlVEUXhTVGhxTUM5aVoydFpURWRvTVhneFJWUnJaVkJuZDFkMU5sTm5Sa1JNTmtkU09ERlpjMFI2THpaclJFUk9XVGxPYTNGMGFYaERaa05VU2s4NFVYQkxTa1p5V21zNWFYcDNWalpRVkhCNGJFcExia2R0VURWbFNETldNMk5rYzFkVE9XMHZNVnAxTlc1aVJTOHdlakJXVmpaTFEzaDFRbkpFUlhoeGFFTnZURWhRU2tGd1pVTXpWWFZuYWtjaUxDSnRZV01pT2lJek4yRXdaakk0TTJFd05URmtNbUV5TTJGalpETTVaakZsTm1SaE5USmpORGxsWVdWaVlqUTFOak5oTUdGaVlUbGpOMk01TW1Ga09UazROMk14WldOa0lpd2lkR0ZuSWpvaUluMD0=', 1756933234),
('JUXZxJlxNLkZ2p0WbFZIOHRiSXjDqaTI7mbGwxuQ', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa0ZoYTNnNWVsaHVPVGxrVjBkbGVESnFZbkZxWVhjOVBTSXNJblpoYkhWbElqb2lSMkkxUzNvelpDdE5WVzVUWm1oVEx6WXJOMjVVVUM5c2FqVTRPRlozT0VGU1ozRlBRMmg1Tm1ZcmNtZHRSVGQyVm5jeE9HRjJZa0pJY2pZeVkxVmhSM0JJUm13dlRucHpaekJ3UWxReEwweFFiMGh3ZDB0c2FHMVZWblpOY2xWNEszcGtURk12T1hSRWVpOXlRMDAzTkRFemJtRTVNMUk1UXpZNFkydDFaSE5oY1RkMVZVbGpiekZpU2taUU9FVXhjMHR4VW5jdmRUYzJhamxoWnpkdU16TTRLMFJGZUZGWlJtODNZVkpQWVVvM1EyZEJibUZ6TURWSlltNUJRVTR5VW1WcGQyUXJRbUZrV0dvdlNYazVaa3N4TkhCdlRURjFWakZFYTBwRlYya3lTVGg1U1c1TmNHcHhNRnA2WlZCbEx6QnRTRFp0VjFCTk1FMVpNVTVsVTBkWlJISnBSRTU2WkdGUVpEWmpORVE0UVRWRVVVOW9aRTlvU2xsT2NWWk1NRzlRTlVsUFJqTnRVR3RLU1ZCdU1TODFRazFRYkRKM1IzaFFRa0ZhVDJjaUxDSnRZV01pT2lJeU5XTmhNakZpWVRjNU5qRXlaVGd5T1RJd1pUVTFPVFppWXpobFpEWTFNR0ptWVdWaE9UWmpZekV3TTJFNE9HWmlOVEZtTmpZMVkyUmlNREV6T0Raa0lpd2lkR0ZuSWpvaUluMD0=', 1756942789),
('kOzGSOPnO9NOT7eO0o3mbgJ6hdgtIrU1B7gph9r9', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbFJaSzNCTVptVTVOMUYwWm1WSVdGaDVSMlZVYVVFOVBTSXNJblpoYkhWbElqb2lhSFIzVldOTlZHWk9RV3gzZERSUU9EY3JWMWs1WkROalZHSnlhazF0WjBOaUswSTJUVzlhZFZwaVVWRjRXVk5QZG5KWFdFZEtXVVJLZDNsUVVFdExaRkZMUVVFclMzY3lWVk5CYldGc05DdDViVGhvWmtoT1EwZDRkeTgwVm0xaE4zWkRha2x1UldwVVIwcGtWWEl4U0ZaWVUxSmhjMHAxUlVKaU5UWXpZbmxZYUVONWF6WllOUzk2YWt3dmVXeEROeTlxSzB4dlpXOHpXVFkwUlhsTFZrUjBWRmRwUzFWS2F5czFRa2hOYkZNemNXdFNTbW92VEV3NWRsQlFSMkpaTUcxelNGcHNTakpOVWxrcldGbGxOWEZxYWtKSk1sZHVOWEpYTmpCc1dHTjNOblV3WjI1NmRpOWxUbEJ4VWpWaFdIUjRTVFJ5VTNoeEswWmphWGh1VDBoblZsZHRNWFJvVDNGVlNrRTJTRzlRWTBSa04xUm1lbEpFTVhoSVZuZEtVbUo0TlRCWE1qaHRLM0EwTVdWNWMzUktOM1JpUTJsNGVXMWxha0ZIWVVnaUxDSnRZV01pT2lJME1XSTNZMk01WVdVeU9UbGhORFkzTmprMU4yVXdNVGhoWVRRd09ERm1ZemsyWXpJMlpXSTJaakJrT1RKaU1UZ3pZekk0TW1WbU1ETTJNRFU0TTJJMElpd2lkR0ZuSWpvaUluMD0=', 1756945296),
('KTS2jZJUCrcxlFzfjjp9ynZu2WCFfOHEVTUHgpG1', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbWRRZDNOelJuQkNUVWNyT0RKTU5tYzRTR1l3YlZFOVBTSXNJblpoYkhWbElqb2lZMFpxVlRCRk0zVXJLelkzTm5SM1RXeGpSMWQ2YURSeFpuTmphWFJqYld4SFZtOTNha0o0WW1KbmVEVkpRamc0WmxaSFpHaDFWRFZMYWs1Rll6ZFFURkZRVUdOSFpuWnZNVWxLYlhsQlEwdFdlREp6UTIxd1EwWnNRek5OSzNwMlZGSlRjbmhyZW14SFdEQjBUREpSYlVsQ09IRnpTR1IxVkVwTE1YSmpjelo2UjNWd2EyWk1lV3hqZUZNemJ6VkxORTEwYVhjeWRVVldhMHh4UzFscFIzVmlZbTluVDJwa2F5OTFSRmR5U25ORFpsZ3dUMlF2ZG1WbU1raFdWMGMwV0dReFZERXZNRVp3YWxOQ1VUQmhhREJhZEhWTVdteG5LMlZpZHpOb1ltUkxaUzkyYzBwQ2MwZzRORlJIZG5odmJUQlplRGhHYUhkMVZqSlZWbEIxTDFBME1HMWFSbVpwU2xWdk4yOTZjMkZoYld4TWFVdEpjbGh3UldOdlRuVktiSGcyYVRKSVFXWjJUakEwU0RaT01UZHViRkJ5Wm5oaFZIYzRPVk53YzJnaUxDSnRZV01pT2lJMFpqTm1aVGhsT0RnME1EUXhOR0U1WWpJeU5XTTVOalZsTmpGbE1HUm1NemxqT0RWaE5XWmxabVV5WldGbVpURTRORFV6TnpNMVpEVXlOekl6T1RJeklpd2lkR0ZuSWpvaUluMD0=', 1756933207),
('Kwgq5Goh7WCo19VMgcF7tyeSmFP69TZRNZnIeGet', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbkZEU0ZkNldVbEljbUUxYTBZdmVtUlFkMnA2VFVFOVBTSXNJblpoYkhWbElqb2lZamswVFc1SWVEUTRjbGhFUkZadFdrOUxVMnREU0RoWGJITmhOelIyYUhreFN6a3laVmg2T1U5eGJ6ZGpXV05IY0ZCdGFVbEtaMXBGVldKcVJWbDBaV292ZEdsSU1WUjNiR1pFU0ZKR2FWcG9jVEpaTldObFdWZDVOVTh4VUVJeWVucDZlbTFMUVdGQ2RHSm1OV2w1YjJ4d1VYbHBSek5RTm5kclYwRmxOMkZFTlN0dlZXdE9WRGwwVmxGMlYzTk9hMlpMU0ZkbVVIUXhWVkJpZDNJMmJXbzBhMEozYVc4eU1tRnRZVmt6VFVkcFExTm5WRWRTVVZOQk4zWkZRbFZGVTNadGFXbzJWelJCUkVOS1VqaGxVM1F6WW5CQlFtMUNNbFpNYm1wVFFXbDZRMDFoUXpadWMyaHRUVkYyWjNwdU0yNUpSVTVCTlZKU2IyeEJSbXRCYlVKMk1HRkJMM0pOZEc5SlZucENlazVXV0ZVMFlrRTlQU0lzSW0xaFl5STZJbVExTnpsbFpqbGxPR1JtT0dJNFpUY3dOMlkwWmpZeE1ESTNOekE1WVRRMFlXTm1NR0kzWlRWaE5qUmlabUV3TlRabFlqWmpNVFEyWVdRMFpUVmpOVFVpTENKMFlXY2lPaUlpZlE9PQ==', 1756934480),
('laZcrNHqA8YD0vEZkmBM3RJHu1K6RNLDGsKYJsQb', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa3R6WlVocFZrTXdZMHAzZURodFFqRmFXRGh3Y0djOVBTSXNJblpoYkhWbElqb2lSV2RtZWpkSWFWZGtlRVJ2ZUZSR1RqWjFjMFpFYTBaRk9IcGtjV3RHTUhoWk5HNUZWSFU0U2taemNqZGlVbmQxWkVkT1YwSkdXVUphYW5seFpWcEtRMXBDYm5aS1pEbHBNamRtYTFGS1MwWlJiVzlUZWxRd0t6RnFMMUpOYWxWVVpFSjZObmRvTm5oMmVtVlZjbFJ3VUN0a1dUZzVNbWM1TUhORFJsbzVTMjVSY1VwMU9YRnRhV2xuV2pWcWJtTmhSRFJhWTBsSFFXbENSRVF4UVhSV1JtNVFZVnBGVkc1WGVERXJTVTlJYXpGQ05qZ3JVMXBvYVZrMVdEVk5WbkJUTlV0Vk1UaFBaRXR1ZWs4M1p6aHRaMUJHYkVKRVNISTRla3hsYjBkVU0wMVBVR1ZUZFRkelJteFRhbEpqTDJVNGVuRkJOelJaUWxvNVdIcHVkRXM1TjJ0YWN6RmFNRkF2TVZsaVlrWjNTbWszYjFwYWFVRTlQU0lzSW0xaFl5STZJamN3TW1RNE5HSTBNV1l6WkdObE1XSTRNV1JpTmpGalpHWXhOR0ZqT0Raa1lXRmhNREJoT0RZd01EQmxPV1EzTTJNek16QXdNR0V5WTJKaVpEZzFOellpTENKMFlXY2lPaUlpZlE9PQ==', 1756939392),
('LcZaxoXWu3YbhM8mQ65ZCx0ardqOMfbEapqcaiNz', NULL, '114.10.135.196', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Mobile Safari/537.36', 'ZXlKcGRpSTZJbXQxV1VRdlJVNUZSRzQ0WjJGek1VMXJRMGxrUVZFOVBTSXNJblpoYkhWbElqb2lSazVLZWpWSFdrdDJlVUpIVGpFMU1ucDJUR3R5ZFRsRlZEVnpRakJHYjFGbk1ITjJZelJaTlZVM2VTdENkVU5JTUU1blJteENNbUZzUjJvMVUzbDJRV1IzTlN0TE1rUTFXUzlDVDIxaFkweFJNRUZpUTJzcldVeGFRbkJXU25ORlNWZFJUSFZ2VHpGc0wwNUhiVE5TVUZoMmF5dEhSVTg0WVVwNlJYWm5OMGxhU2xGSlRFWmtibVpxTVZsbE9IWmhhWEEyU2xCb09XeHlSRkp4TVZOM00yaHBOVUZyZFVsRmIzbGtlazVvVlU5T1dYcDBiRGd6TTBac1l6VlFlVmgwUzFsRlluWnJSVFE0VVdKYU56aEdTeTlYYkhsdlRVdzFhRFExY0hVd2NGTmtSRzQyVEcweGJESTFURFpSWkVsc1QzbDFWRGxFZUc1SE9Xb3JiMWt6UVhaSmRVWjRjMU5QZVdZd2FXVTJRa2RNYzFsS1VYYzlQU0lzSW0xaFl5STZJbUZqWm1NMU5tRTBaV0ZpTmpsaFpqUmpZbUUzTm1GaE0yTTBOalkxWVdJMU16VXlORGd3WkRZME5UZzVaVFZoTjJFNFpUSmtZV014TUdJNFptUm1ZV0lpTENKMFlXY2lPaUlpZlE9PQ==', 1756946044),
('le2ZiqMdHB1IqqgFDG9DmvKfYvcyd2FrS5TuxJHs', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJakF3WjBaS1UxTlZSMUJFTlVRcll6QmtXbXBPY1VFOVBTSXNJblpoYkhWbElqb2lSWFJMTTNCS1FsSkJhRFZYVlN0MFkyWndVVEo2UlhoMGJ5OHJNMm92UkhkUlRVNW5NM0p0VDNkSU1FZExWVmwwTVZveWJWVjZVRmhqTm5VMFNqZExWMk5vU3pGTUwwa3djVkJ2TWtsV1UyRnRTVXd6VjBzclJqY3paWFpKZWxwdWFYa3dMMlZpVTFwUlpXMVdkMXBFTDJWaVVFcFBNemt6WWs5U1UxWXdSbWhFYWpVemVtUkpkbFZHZDJsaWVDOVRjbnBhTVc1R2FXSmhZbU14ZUdWb1drSk9XazFRYWpBd2FFeFJhMUpoU0hsc00yWm9hM1pwY0ZsSFIwdFJialoyZFZSM1dIRnJhVWd2UmxsamJFRndTamxwUkdadGJFcHdNa2huTmtKTlFqVk9hVEJFU3pKdk5EWTFUMmxWVlZKcmJXVkVTbGRxZEdoRlptbDRaMFpEU1ZORVNWUkVUMnRvV1RGb0wzSlhWWFZrU0ZCbFIzYzlQU0lzSW0xaFl5STZJalUyWldReFlUZ3hOR0k1WldFMU56aGtNekV5TkdJeVpXVXdNakJpT1RrMlptVmhOR1F5WkRjeE1EazJObVV5WkdKaE1tVXlOMlE1WWpBNU5tWTFPR1VpTENKMFlXY2lPaUlpZlE9PQ==', 1756931979),
('LLl8VpljTSHTERBtWsvk0D9Zd9eHFr5lTwJlnk5h', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbnBGVDFKa1dVUllhbXQzV1hsRGMxaEJhbmRoYUVFOVBTSXNJblpoYkhWbElqb2lkVVZWZDNwUU5qQkxRa0ZVT1ZVeVdtcEtRV3BsUXpJM1EwUlFOak5vUXpaMFVsUmFkMnQxYURCbVV6VkRTelpXVUVJMmFtSkNkVk5uTW1sR1VUVnZRMFZEU1ZwTU9URlNRV0Z2WlZWTlRtcFFZa0l2WTBsc2NUWjBUV1JrTTJZMGFGTllabVJWUW01aVRrMU9lSHBzZUdWamVpdGpWa3BIYTNSRFZsZzFWMlYxZVVwbFJGVnphazEwWm5NdlNHdE9TazlMTTI5YU9VUXdNMDR5VlU5Q1dsQnllaXRQUlhKWVJqRkVVREpuZEd4c2RHODRSV3AzUVdsQk0zSlhVVnBJVldSbWEzZE9XVVZVUjBSdlRGRnRhak12UmxGRGRHMVdaMGxLVDFwSGRsRktTVzlyZW5CNmRWSXdZMGd4UVRBeFZqbFNMemsxZEdaUGRVMVVUVWRQZERGelVrSTNiblk0Y21kdWNUVjNaalpTV25selIwSllaVzlNYUhKRVR6QnlkV054UXpWUlFXdE5XV2R5ZUZGck5qZDBPV3A0YWtzdllXeFVOa2x6WjBZaUxDSnRZV01pT2lKaE56UXhORGsxTXpnek1UTmtNR1EyTWpsaE56RXpPV0l4WTJNMlpERmtOamMwWm1JNVlqUTJNekV4WXpaa016QXlNMkZqT1RabU9UTTROak16TVRjeklpd2lkR0ZuSWpvaUluMD0=', 1756940529),
('lOObFMdlG86AUTxCFLGUbKPFeXfJrvsTDW0EiG6B', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbXRrYUhGM05rUnVTVE5WUms5MWJXaFJVbXAyVTFFOVBTSXNJblpoYkhWbElqb2ljMFJOYWsxdVRWSTBhSG95WjFod1ZHaGtTMk5UUnpWS1lXZEJhU3RLTVVGTlJEbFNTRTFPY21wcU9HSkRWWHAzWkZKRWJVUkRXVVYzTTJOWGJYaFVaMFpzVjAxcFEyVXdlSFJGV1V4YVYwRk9hbFY1TTFOV056SlRSWG81WTJ3dlJEbE9RMUp3UmtwU2JFTkdUM3BqUVhoTFMwUk1TMVI2TVd4VVNqVnNZMWhITmxkNWFuaEhiM00zTTJoclIxRXZUMEpyV1RGc1JUQnFWVGxWVjNFNFV6VTNXVXcyVW1GTmMzbEZlakpwU0hwMGNsZFpWVEozV0ZkRE5VOXVTMVZOZFZwWlRGVnhUekZPYzBSTmRUbEljVTgxZG1aNE16QmxTVkZsWVdKb2NGQlVSMngxVXpRMU1FWk5VeXRDUnpoM1MyMXlNazVwYmt0WldFODJTSFZRTjNWNk1HYzRjR1ZUVWtwSWNGQmlURWszUkZka2VGQlFUbEFyV2pZeWRERlJLMUZ2VXpGdlJuWldVRXBNTm1sbWIxQlRjV3hVWjAxalkyWk1ZekYyU25JaUxDSnRZV01pT2lKa1pETXlZbVZoWVdVME5UUmtNV0ZtT1dZNE9XVm1NRFUxWW1Ka1lqRXhaalkwTmprME56TmtOVEZtTlRZM1pUUTJZemd4TldRM1pqQmlOamN3WW1abUlpd2lkR0ZuSWpvaUluMD0=', 1756936879),
('m6p1OCouBFVWWY07PYOKeheBzmkmi3065097pppg', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa3RLYUVGVlMzSjJZeTgyWmpSSGNFeFNlVUZrV21jOVBTSXNJblpoYkhWbElqb2liSGhKWm1wUmJHeFFTRll5V1RaUWVscG9TRXRIYnpkd1dESm5jVnBZUkZGbmFqZGtWMVJsV0ZwNlkzZFRTR3RNYTJSc05tNU1XVTVSVVVacGJsWTNRVFZFVGtwNU5XZFRhekkyUjJKMmVGVmxNRFp2U0hGc2RWZ3ZhMUZITkdJMlptZFhjVk5RY1dsT1F6ZFZiMmgyWTFSQmVVdGtjQ3Q0VUZSbGFUUlBiMnhZVUVWQ09EVk1NbWxhTDJsNGJuUkdlRlExTVVKMFZsUnlUemRFYVVsbmEzZFdWM0pIYkdFMWNGSjBiMHRHYVZKYU1VVXJXQ3RZVEVKWlZXRjJXRTlVTlVSTGQxaHZUbkF2VG5GMmRqYzBNVTFRVm1wdVJXTnhVRlZ6UWt4Q1QwdFFiRGRqYWsxVGEzRktkSEU1WVhSc1ZHODJTSFI2Y0dsTE1VZDVXalZUWm1GcVZFczFSVGswUzNkWmIwNHdkRGt5ZFdad1RHYzlQU0lzSW0xaFl5STZJamRpWkRRM01USTVObVUxWXpVME1tUXhZalUyTkdVek1UVXpNekZsWXpSbVl6RTBaRGc1T0RnM1kyTTNaVGsxTkdFd1pUSXhOVFZtTjJJeFlXSmpORFFpTENKMFlXY2lPaUlpZlE9PQ==', 1756945176),
('Mhk3uhzK1l4hEnU194rSF1GHNa6TfLRdCqI5IliV', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJazlMUkd4bWEybzNNUzkwTkRsd2JFMTRXbkpJVjBFOVBTSXNJblpoYkhWbElqb2lURTExT0ZSU1QzazVRa3BHU0ZoM1ZESnlUMjVuUlV4U2FHTnZRblJQY2taU1FuQjJNVmhtWlhGV2EyVjRNbU4xZERjMU9FWk9OVlZsVmpSemNESjZRemhDVWpRd1VVa3lXR1JyU0Vwc1VuZDNNREozVGtZeWJIYzJOSEJuVm5Rd09FY3pRMUIzYjJrMmJFUXdXRmxNY1ZScVN6ZFFMMlpzYTJkSldrUkRVM2gwYmt3MlUxZE5kMWh6YzFOU2FWVnVaazlIU21KSVZERkxSRTQ1VlZwNGNXbDBNRFp1SzJock0xRXlRVzFRT0dGMVJFbFpSWGh0TTFsYVFUZDVNakUxT1hSSmVWUkxaQ3R1UW1veVUzUmpOV2g2TUU1TlUyWlRjRVZ2T1ZaWWNUVktaRGg2ZVRoV1VpdG1lbmc0Wmk5VlZHZ3JVMFZMVTFaYU0wdHNiRXRTVGpCRFZHbG5kVXhGWTNwTVNGcGpTM1JOVWpaV1EwVkRVMmRyY1hKRVNWVXdOVlpLYTBkbVRtZDViRk54Y2xaNFUxUm9ZVTl5YkVGa1NqQktOREV3ZDJJaUxDSnRZV01pT2lKbVptTXpZMkU1WVdFM05EWTRNalptWmpFNE1qWmtaVFE0TVRKallUYzVNMlJtWldGbVl6UTVPVFpsWm1GaVpXWmxNamN4TlRBeVptSm1NekEzTVdZMUlpd2lkR0ZuSWpvaUluMD0=', 1756934489),
('MNpKGOmaPGNUU1BGXARkvqzV3CQjhNDjZ7O9rEVf', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbnAzWW1kclMwNUtiMk51ZGsxdGFXZGlVREpZY1hjOVBTSXNJblpoYkhWbElqb2ljbXd6VDBOeVFsRk9PVXBsT1doa1lYZ3phbWhhZEVGTFNVUlNkaXRZUldGWWRuSTBUbUZPWVUxTk1YZzRVMGNyWTBKSlpXVXhkVXhIVTI1NlNVWnJaelZPUTJGRFVWSlhkbkpDUlRad1NWUlliVFJ4Vm5wdVJ6ZFJUbXcwZEZkV2VYRllZVVUwYTI5a056RXlRblYyYm5SQllrVXhhamdyWkUweWRrUkhjWGh4ZWtkemFIbFRiazlQYTNaSGJsQTFVV2MyVEVrclEySkRVMU50THpVMloyOVRjR3RhVTI0ME1XRnRPRkJ1TjI1Nk9FeDBiRWwwWVZSV1VYTTJZV050V0dkRVVHaDNZMDQxU1VscUwxSnNTeTlGY0VwVUwzVlVOMnMxTHpKT1dGQktVakpDT1VkdFZYbFBPRUZzY1dOSFUyMU9lbGRRUTFob1UxRklNMEpvYzBkRlFVdFJTVzE2UVdvelRXVjBNamhFU2t0eFExZHFUalpuU204dmJubHNTbTVqUXpob2VHVk9SVlZyV21vck9XZHhja2RGYkN0VFRUZHhTMlUyU2xVaUxDSnRZV01pT2lKa09EaG1NRGxrWmpJME1qSTNPREkwWmpRMlkyTmpaVGd5WlRsak5XTm1aVGN4T1daa05HVTVORE0zT0dObU1HRXpPR1prTlRJNU16QXdPVGd6T1dOaUlpd2lkR0ZuSWpvaUluMD0=', 1756926319),
('MnqdYETtIpXd5pmG3XSsTcKUS2m4rYEVn55oSONS', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbGxVZEdaSFoybElaa3hrWlRKU2NXbDZSRUpSVTJjOVBTSXNJblpoYkhWbElqb2libmhET0dNelkwOWFSMVJuTVd3d1ozbDVZV3hOV2xoRlFqWk9hR2RWZVVFd2MzZzVaalJpU2s1emMxSmhUV1JTY1RSdFN6UTVhbGRuYTB4Rlp6SlRjelFyY2xJek5HZFlWaTlyTHpoeGNub3ZSbWQ1Y1ZKUWRrWk9RMDAxYmxwQ05tTkhSbVoxYTJ4bk0wZFdUbnBYYkdsQ1NEWkRNemxNVUhoWlNXMWliblZpUkRsalQxRTFibGRvTWtaSlJGaDBNbGxpZW01Wk4wbzRTVFpNVDJsMWRuaE9hMGMySzB3M1EwWnRja2xMYjJGYVZTOW1XVlE0ZVhNek5HRk5jRFJ6WlhSeWVVOWFlRlE1V1c5clRqSk9aUzl2U25VM01rVmlUVWhVUzFka2VpOHdWMGhvZVhVNGVISndabGM1YWxJMFIxZDBjbmc1Y0ZWMWFUWjFSVGhGYmtKa2VUY3JTWEF6UkhGdVpXbHlablZGWjNCeFNrRTlQU0lzSW0xaFl5STZJak01Wm1WaU16WTROalkyWVRGa016SXdNV1ZtTXpCaFptRXlNemRpWmpGaU9ETmtORGxqWTJKbU1qQTJOelJqTTJSbE5qUTBPR1JoTkdFNE4yUmtOMlVpTENKMFlXY2lPaUlpZlE9PQ==', 1756939163),
('n4pPlDfUdgKMLjUROOAvrrfWGeoQY3FoHIkLkcgl', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbEJrV2tGS1EyMU9OM2h1YWxseWFsUnJhRWs1YjBFOVBTSXNJblpoYkhWbElqb2lWR1k1ZGtwMVRIcEtNSE5OV1RKdGMwTm9OVXgwT1ZobFZqTnlNbms0THpBMU9VVm5jWHB2YlhJeGRYZzJVa3hITkdZNFdrUktlblI1VW14V1RVMVBkMFZDUWxJdldHbHVWekpLVXpOWmQyZFhhMFpLWmtzelRWWkJWR2xsVlRCa04wSnlVR1ZrU0hOdlZWWkxUUzlsYUhwNFdFMXhjRWt2WlZKT0wwSldhMmxwVVVOcFUzaFZUVm8wYVhsWFFta3dTbUpzUTFadE4xaE1WRlpTWm5WWVJ5OU9LMlZWTlc5QlNscG9NMGN6Yld4T1dGbG5jMWcxTWxGTU0wczFaSEUxTDJOblowOXFaR1F6Y21ZclNWWklNbUlyZW1SU2RYbG1RVXQwTmt4RGFuSXdlVmRoWkUxRllYYzFWVmxWVGtacFF5OTBTblpLTTAwM1NYUm5iRmxqVTJWd09HZzFWREJoVUROTlYzUmtNMjlwY1ZkVldrRTlQU0lzSW0xaFl5STZJbVZsWTJZek0ySmpOelF4Wm1SalpqSTBaV1V5TkdKbE5HVTBOREF6TUdGbVlUYzNZVGxrTW1Zelpqa3dOR0prTWpnM1lXUmlaV1E1TlRSaVlqWTFaR0lpTENKMFlXY2lPaUlpZlE9PQ==', 1756937955),
('nhozbSG0Mz19GHeeQwddR4jUXfnr7n46e6IN8ukU', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa2xaTUhaV2FGQlhhblJSVDNoYVpIcHVielpyWTFFOVBTSXNJblpoYkhWbElqb2lZVmQ0VWxoNlJVeERiMGhMWm5Wc2FqZ3ZkWFpGTW5RMFZDdG1Na05SUmpjemJYRlBXVTVMZWpjMFpURkxNSHBUWWxWMlVtMWtUbFJ4UjJzd1JWZzNWVTEwU1V4NlRERjBkVTlITkhJM1UwNDNkMVZYYVROM2RFOXROV2RFU25CVk9YY3ZWMnhuUkRVeWJ6RkVTRTlLTTNrelNrOTZjQzgwUVdzd09EQlVTalJ5Ym1wbU1HbE5NRWRHVm5WTVVHNVBWakkyVkVwT1prSnFVVXBDZFZSalozRXhUMWRJY2pCWGVYbEJTSGRrTWpOUFMzQnBXV1pRVGxsVVkzcHhRMUkyWWpaMGNUazNOMkl3VFRWRk4yVlNhVkp3Tkc1UWNqbFJVQ3QwVFdsVWEyODNUV1EyUWtkRFNYcEhiMnhFWmpkdmNuVXhUMU4xUlN0WlNUZGFWMVZtVDJkT2JXdFNZMFZzVEdSR1NHeEpZalZwVmtKSVQwRTlQU0lzSW0xaFl5STZJamRrT0dVM1pqQmpaRE5sWlRZNVpXTmpZekppTVRSbE1tWTVNR1JqWlRBMU56WmhOak16WXpCa056Um1NVGszTkRKbFpXVTBPVGcyTjJNNU5EQmpOamtpTENKMFlXY2lPaUlpZlE9PQ==', 1756929517),
('O0LidyeFT43zgYDqlddkpdf3mofxTEC1IVCsmM3F', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJakZSWnpGcWNTODBjMkY1YjBwUVRHRklXRUYyU0ZFOVBTSXNJblpoYkhWbElqb2lTM1Z4U1VwUlRrTjJXbGQ0V25sTFZucEpPREpuZDBKMU5rSm9jME5YY0V0U1ZrOVFTVzVvV2lzd09HZFdWVkJYY1VsTGJ6bEpiMWxZZW0xWVlrbzRWMEp5WVU5dFFXSm1LMnhEYzNJMlMwdG1iR1IwT1VsQmIzWXJVeXRuTVRKTVNEZFhWM2RrU25SRmRHUjRkVTFOV0U0NGJFNHpObkpOZW5wbWVUWkhLMFpXVldONU9YYzFUQzh6WWs0M1dYRk9WVUpNYVZod1RGbHRkalpCVVZGR1ZEVlJibUUwVEhOYVQzaEdOMVJKVFdsdE1HSTBaMVJaU1ZRNUsydHBUREJ0Ylc4clFrMXFWM0UxVDIwMlkwVmhXSHB2VURCc2RWQkdjVkJUUWxKcmRHSXhNVUZTWkVORGRUWnFPRGhsWjJaRFpuSXlNRmhMTmxkc00xUnpTVzA0VHk5UFVqRnJhbU5PZFZoNk9GQXphRXBQVlVzMk4zYzlQU0lzSW0xaFl5STZJakE1TTJNeVltRmhOek5tWmpobU9Ea3pNVE0xTTJZM05XWTRNR0l3WkdVeU9EZzBZamMyTkRFelpHWTJaR0UxWldRek5qZGxNRGcyTlRCbU5XTXdObUlpTENKMFlXY2lPaUlpZlE9PQ==', 1756929405),
('O6Y1LXCGuz42A9R0Trgm7uwyFfA6NLcPK5nYxfjq', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbE5OV1dOeFlVNVphSGs0YURFd05HdFRPRXRUYTJjOVBTSXNJblpoYkhWbElqb2lSa3c1VUdRdlpVTmxNMjVJZW5GdlRFdHVaalE0VG1vNE9GTlpiREIxVkZGcVVtZEdlRk4yU3psME5pODBRa3RyU0RkWlRpdEtNRkY0ZERoc01sVm5NM2xwWkRKTEszWjBXR1JvVFZObE4yZHNVRkZHT0ZaNFJsQnpNM2xrU1VOakszbG5iSGR0Wkhka0wxcFZjVzgwY1M5SGVtRmtZWFJFVVRsUE5uVk1la0kwYjA1UFJuWjZVa3R3VlN0UmJHZHNNVlJTTVZwRFRsQk5kRTVKUVRGNFdXMWhjSFpsZEhOUFZXWkNRbFpwYW5SWFdVcFFVVkZET0daRldYUjNiRmMwUzJoWk1rOUdVRVJLYVdsRmVGRnhUMWxFY1VaeFluVnBWWGN3TlRaMlYyRjNObkpOZEZsalUzcGxURkZIV1VwWGNHWnhWR05IU0daUVJFSnBWMUZNUTBwS1ZIUkpPVGRFWlZKemRYWmhkVWR4ZEd4MlVVNHljVGxEVTJsUU5FOTZlRXRuTWpod2RUTjRiSEkyZUZCc1lXMTZURzEyU0hkdU5qSmtkVE0zVTFvaUxDSnRZV01pT2lKaFltWTNPR0V6TkRabFpqazJNV0kxTldFek5tTTNabUUzT1ROak56Y3lNak5pWlRrNFlUVXlObUU0TVdOaU9XVmtaVEJpT1dGbE16Z3lOekZoTXpOaElpd2lkR0ZuSWpvaUluMD0=', 1756939162),
('oaYuutigYQmOgKkmKNZPYvoY3NqM7n3j7VUnZb1m', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJalJ2ZGtnd1IwbzJlVVV3Ym5sTFNVeFBXRlJzWm5jOVBTSXNJblpoYkhWbElqb2lLMFprTTI5d2JETklVa0ZZTkc1aWEwY3ZUMUZxYXpsVWMyRnpUMjA0VEZaRGJtSjNhMmRoZFhWWmVVTlphelV6TDFWeE5EQXdLeXRUUTI4MGQyRXlObVkyWTFkbVVrSTJhVGhKVVZkRGFXa3pMM2RSYmprdllqaHJiRVp6ZDBaSU9FZG1WRGd2TDBNdlNrTjBTM0ZPVUcxdmMyVnJRMEZxYjFneGEyTnNkMkpGU1RGUFJHMDFOMEZQUTFSVWMwbDRaamM1UnpSS09EUlNjemx2TVZnMFltcHdZVGxFUlVSMGIyOTJOV1ZzYkRKeFJHdHJaV1Z0TWpKMFdHa3diRWxhVTBsYVNuQkpUbVpZT1RWV01WQjNXazVpZVd4emNrMU1VRVJUZDNJdmJWQXZjMUphVm01TVpIRm1WV04wTm5jd01YZEthRGhqTURCclZqaE5ZV3hSYzJWamVVZGtRMDFqWVRCWlZqVlZkRXBxTnpsUlVVRTlQU0lzSW0xaFl5STZJalEwWXpjNVlUVXhNRE5oTXpka1lqTmhOR1EwWXpaa09Ea3dPR0ZtWlRVNE1EY3pOak01TXpnM1pXWTVOamd5T1dJeFl6WmlPR05rWkRnME5HUTFZV01pTENKMFlXY2lPaUlpZlE9PQ==', 1756945411),
('OsKMseTfO0RQtabGgsllEzJzvVGH6VbW469LJdgX', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbWh3VDNCUWRsaG1aV2t6ZW5Wc2QzSm9kbVpzYVhjOVBTSXNJblpoYkhWbElqb2llblpYUkc5R2NVNXFNRUV5U2xkWGVFcEdTV3cxTXpsMlpYQXJjbFkwY1d0VlVYcFZiVVJuZGxobmNqSnBlWGcyYUhaU2VsUlJSbVYySzB4YU5sUkxSVTVoVDJzck5rbEdjMmN4WVVGdkswcFNSM2xrYjBwVGNXeG5WMjA0VlhFclZ6ZGxSa1ZXYUd4RU9IVm5UMVkwY0hGclltSjJlazFJZW5aMVpsZzFjazU1ZGxweldEUnFWakZNYWtNNGRIcG5hbE5xWlM4d09WbHBkRXhLZVc5b1dFRmpjMk4xU1ZSdGJHMUJTRXdyTVVKSlJGSnBlR3g1ZUV0UFNVbDNiMFp0UkU5elVqQnhlR3cwYTJSWmRFNWFRV0ZUS3pobWVETTVRVEpETjB0SVZYcFpZM1pxYmtWcVN5OUdOa0paVmxWSWIyNXVWWGwzYkdkRlZGTnZNVVZXWlVKQ1lrRklZVkYzU201S2RrSlNjVWd6UVVVd01sRTlQU0lzSW0xaFl5STZJalkzTXprME56bG1Nakl3WVRNNVpXSXlObUk0TnpBME1XUmlOR1kxTWpBNU1UTXdZVFJpWTJZMVlqRTVNelUxTm1NMVpqQXpPRFJqWkRsallUSmpZemNpTENKMFlXY2lPaUlpZlE9PQ==', 1756935693),
('p51GmuwKFLzwrZQBZVeMvbs0UVGdm700U0pHtdSt', NULL, '66.249.70.36', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'ZXlKcGRpSTZJa2R3YTNjM1lWbGlaR2RCWmpSU1NsSnpNMmRuUTNjOVBTSXNJblpoYkhWbElqb2llR1JQT0VkTVVVOHZiRUU0T1hKeGJsWlBRekpQUnpRM1VtaEhOWFE0UlRkUGVtOW9WeTkzZVZwRlVHWlhkVlExT0ZkNmIzTmpiSEZCVW13M1EyUkpRa2dyT1ZKbVoyWXphakpVTkZCVlIyMVlPRXN3UTFNMWNtOURaVUZGUVZsQlMyMVVZMmxHY1N0bmJqaGlZVmxtZVhOMU0zQm5lbEk1UjNkMlZuUXZNMW8wUzBaS1NYbE5jMGt2WWxaeVRFeFlkRXd5UmpNeVkyWllRM0IwTDJneE56ZEJUVlJ3T1RaT1ZsaExXbEV2TTJnNVV6WTFlaTlOUTFKdk5YbEtiSFUzWjNJd2NqWnRTbFV6WkZORU5FdENabkZRZWxVMVNDdGpjbk5DZWxwNFJGRk1jbTAwY0VVd2RuQkZOWEkxVkROVmVISnBlblZDZDFaUWJGSkJNSFJ0UjNkdk5Ha3lVMDFzV1hSV05tMDFRVFJVVGxKVFdWRTlQU0lzSW0xaFl5STZJalV3WmpoaVl6VXlaRGMyTlRsbVlUa3dZVEUyWVRZek1qQXdOalV4WWpKaFptUXdaRFJtT0RZNE5UZzBaV1UzTm1ZMVpUSXlabU16TnpkbVpEa3hZak1pTENKMFlXY2lPaUlpZlE9PQ==', 1756928552),
('PEMXwxrjvv6KHV7pbGa2VG0KelENGgfrKIiMRTtP', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbko1ZGtOTmFrbFFlR0pIVTNwU1EybHFUazB2VWtFOVBTSXNJblpoYkhWbElqb2lWWFJYTlhGNFNUVnNWVEpNVVRKaFJFNVJVVEJtYWxOQ1ZITlRSV3hGZWpCMlVpdDNXVWhNTWtFeWNWVkRUVXBpVWt0RlkwZExZaXR0SzB4eFkzaHJVRmxIUm14eFVIWjZiM05pTldRNFVITmhiVzVMWkVselR6UjFZVVo1WjJSak1TdHpZMFZYVVhGR2RreFlkVmw0VDJJM1FtaFFkVWhYWkhCcFF6VjJZMFJWZUVkaldYZHpibFp2VW5jelQwZE5TVU15TldFd1dqUk1kR1pGVkZaTldETnphMFUxUjFGek9WSlZhM2wwZDBWcWNHRTJSVE5KT1VJeWFWSm1WMjQyVDNCbWVVMVNVa3hSZFROcE5HRTFkVXBHVG1SR1RXeEhSRlpUYm1kbk5GSnJNbU5PY2t4eWVWWjJiMWRCZDFSUWNqbGxWRXhtV2xrM1RXUk5jMjB4VGpWUGVrRlpTMVJtUnpsbFYzZzNaREZMY1doa2NIYzlQU0lzSW0xaFl5STZJakU1T0RGak1qZGlaR1EzWmpnNFpEUmlaRFJsTURReVpHSTVaakl4WVdOaVlqVTNNRE0zTjJaak5UUm1NR0l5WkdNd09HWTNaR014T1RWaVpUVTFZMlVpTENKMFlXY2lPaUlpZlE9PQ==', 1756925223),
('pGySRkjAi2SiSuQyNZEbElQSm3Ieid3phVClPhaJ', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbU15TlhSU0sycHJka0ZyZDNGRFVuaHhUVlI1YmxFOVBTSXNJblpoYkhWbElqb2lkbGhLUzA1M1RtMWFRbTF3T0RnNVJqSjFiMFpuVURFeFJsVnZNMlZTTVZOVmF6UlpUbmhrYzFCSllrNW1TWFp0Y1doNFZVeERZWE5tZW5GaFdteGFZMDVpVlVZMWJIVk9ha1p6TmtwU1VsY3hjWHB4VTA1V1kzWlRNM1JMVkROcFdUYzNSbWRwTDAxRmVrRlZkRUZwVmxSSVYwUlpTVXBSV0hkWVNGRTJTMjlDUm5kSVIyUmpjblIwUzFOa2NuSkxPRmwxVFM5a1prNTJhbEJ2TldoeFJWVm5VemgxUTFoeU0wRndTSFIzYm5OQlZ6QkVSbXRpZGtoWmJubHFSV1ZQT1ZJMWJrWjJURWRoZFdGalducG1kRlo1VDBFM2NtWnRjSGxRZHpKWVEyaE5SR3RUY0ZKMWVDdGhSbmhWWjBOdlJHOUtNWFUwVm5OR1JtZGhNRFp1U1hoWE9YaEhZa0ZHTWt4TFJsTllNRUZGWVRWU2QySXpjbWhsYUZwMGFubEtaa0ZwUW05T1QwdFhhaXR6U1hOclpXcHBPRGRNTjBWbldHMTNNamsyT0RNaUxDSnRZV01pT2lJM05qWmpaV1ZtWVdJMFltSmlNek5rTXpobE5EQXhZV0ptT1Rjd056Z3dOamMyT0RBM056YzRaRFJsTkRZME9ETmpZVEF4TmpGbU4yUTNaVEJoWmpOaklpd2lkR0ZuSWpvaUluMD0=', 1756935502),
('pHziBtBcWjakGw2w3Tevrwbyfv2XAVtblZ6K7Pcc', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJaTgzWW5OWmRsWnRXak0yT1V0ek5rMVJlVlIxY0djOVBTSXNJblpoYkhWbElqb2lSVlptYVZSWVVuZGxObVpWY1VoRE4weEJkRmhQYTFReVozVjJVVkprWjJzeFRuaHlZamREYmtad2RteFRaalF3UlRadWFWcGxVVzE0Y2xNMFFXSm9URUZUTVdzM1pITXpWWFJyV0hVekwyMWhRMUpYVGtaeVJpdFdVakprSzNsNVZXdFpOV3hTZUhkWGRrVlBNbE5CT0ZkV1pGVktWRVZCTVcwdlpsSnJNMEpGVjAxWVdrMXNVSFpuTm1wSlYyeExkVEY0YmtWYVlXTXZWV2hrYzFRM1NWYzFOa0YyTkhwNGFEQmxkbEJEUVZSdVZsaExkM001V0VGQk5WWjJPVzA1UlRNemVGTmxNa1ZRYlVKcVdTczJaRXRtZVhaV2FuVm5lalpaZWpVNWEwUkNWVFJYTmk4NWJIa3hhMDg1UVhwd2FqSk5TM0ozZVRsQmNWRlNUV3B2Y1ZGTFJubEdSVmxVWlVwWVVsRkhhWEkzT1VvdmVWRTlQU0lzSW0xaFl5STZJbVJtTVRkbU1USmtaVEl3WVRKbU56TmpNRFkyTVRRNFpHWTJNRFpqTmpReU5qUTNOalptTXpCak5XTmlNek00TmpVd1pXUXhORGRsTlRVNVpHUmxNV0VpTENKMFlXY2lPaUlpZlE9PQ==', 1756935659),
('pIOr42qfCWYWosbz4d2DfxWyEbpbwilDve2NfgDp', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbkIzTUROU1VEQlNjM00yWWxkd1dGWXhjakp0WW1jOVBTSXNJblpoYkhWbElqb2libHByY2sxNU9VUTNOR1pGYjFSdlQzbDJNMEpJTlZsWVNVUnBkVE5uU2l0eE0zTklXbkJCU3l0S1pUZElaVUl5Y2xSRlpHRlpZVTV4ZW5kTmRqUTNVRVkwVGs5MlluaHFObGRhVldSTWJWa3JhM2xvVm00eWEwcGhWVEZMV1ZJMmVHRnZUbGdyZUZWQmRtOHZXbWRxT1ZkVlVGRTBOSEJTSzBveGFrSmpkRFUwTjA1NldtWlhaR05wVlRReFFUTlNhVmgwYVZacU1GRlNlRGgzT1M5MFVXdHJURkIyU0hBMksxbE9OMkZDTVVWa2RISnZhQ3M0Um5Kd2VVZEVjMjF4SzA5VEsxaFhSRzlIY0dRM09VMVNTVXRFUkVSS1NUQnVObWQxY1dvMGJsVnVUMDEyYTFORll6aHJSemR3TDFsWGVUQXZhVmhwY21WRmJHaEtiMDFWVFRaMloweGFNeXRKVUd4WVZsZFZVa3BzUlV4TE5XNWxRbk5pV21SemRVWmFkemxQY3pkVFdsbzJaM1pyVmtsU2Iyc3dPV1E0WWpsb01qWm9kbVZSYkZRaUxDSnRZV01pT2lKa01UZGxOV0UzTXpWak1EVXhaR0V6WW1ZMlpHTm1abVJtTlRkbVkyTmxaVE0yTlRsaU9EWTBNR1kxT1RReU5UWXhNR0prWVdJNFlUTmpOakppWXpFNElpd2lkR0ZuSWpvaUluMD0=', 1756926447),
('pOrTLtvLiueMKmw6SOmQkY80xa5NOMD8siXh52e6', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbmR6VTNZeFRFWnliR2t4YzJFd2FIVnlVV3RVYzBFOVBTSXNJblpoYkhWbElqb2lOV05XVURCeWRIVkdObXRQVnpGM0wwMHdieTlTVWtaaFRETmpZemhSZVdoM2VUTllWM014UTBaMWJVbDFNSEpGVW5OMWFHWk1hbGh3T1d0bFZYUkZSSFUzUVhsUlZrSllTRmxoU0hSRldGSllWRzlSYkVwTWNFOTFWSE0wZWtOMlVXcG9VSHBhYXpOellYVmpVM0pwZGpBeFFrdHhPVFJXTldFM1pIaERTV0pGYW10bVltZFdSRlpKU0M5bmVUaEZSRGRJUTNwcldUSjRNV0pZVlcwelQzb3lUR3BwVnpadWRFRlVVbmQxWmtjNE5XOXRUekpQU21KUWRDOURNM2RIWXpreVNtWlZSVkJFYUhWWmJYUkVTalJzV0NzelFXd3hRVm94T1hkUGFUTnRkVmQyYWxKUGEyZGlURVJ5WlV3dlIzRnpOVlZWZVV0Uk1pOXpRVk5VWjFwalVsZG5TV3MxY1hWNlRsaHJUbEpOZVV0M0t5czROWGRSYVRodE1HcE9Wa2RPUmpCb2EzcFlTbGxSZVVrM2RWUTJTRzFEYW1SRGRFVjFOMjFEU0c0aUxDSnRZV01pT2lJNU1tWmpPV1ptTnpBeFptSTBOREkzWkRGak9EWXlaakkwTlRneE5ETXpaR1U1Tm1SaVpEazBaR0V4WXpCa05HUXpNR0kwTnpWaE1qZGxZemszTVdKa0lpd2lkR0ZuSWpvaUluMD0=', 1756929327),
('qaoEJJzO1FhgvVwkaKMkTW35q4y0hLTH9UdIqfyv', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa0UxTUZoTWNrbGFRMUZuVEhwWGVrcHFhMEpIYjBFOVBTSXNJblpoYkhWbElqb2lVM2szUTAxWGNWRlZWMGxqTkROMmVXOW5kM1F5VTNJdmIyOXBWek16VEU5TWJqVllZVEl6UlZsaldWcEZSM1ZXVW5BNU1YRkdlR052UmtablpGbHJNa0ZEYTA5NFltcEpaR2RhYURkTk1pdFJTRzlRUVZkRFNXYzNTWHB5ZW1kdFZUaE5kRlpvY1M5TlNHOHJkV1ZLTm1oQk5HOTVUVWt5YVdkMVRtWldZV1JKYlhjdlpsSmhVMHRsTWs5aFJtVXdjMnRhTVhOTFpsRTJSRGhDYmxBeWFqQTRaV1YxYW14RVIyRlFlaXRpT1RkQmFHNVBWbVJJVW1oa05uRnRNMU5aY21GUFVuVmFOVkExT1UxdWNXSnBVMnAzVURkRVZUQjZUR0p5WW5OS00yMXBXVEZ2YTBwTmNWTlVZVkJJVkhOYVUwcHFaMlpSV2pWb1FsWnZaa0pHUzJkS1lXRndhV2x6T1V4dGFrdzFXVkJPWTJ0NWJFZFlXRXhYV1RCaVJGSldVbXhOVkV0aVJGRkRXRlF2YzNsTkt6WjNhV1Z0V0RoeWF6aFFVRmRuVHpBaUxDSnRZV01pT2lJM1lqSXlNRFV6WVdaaVpEZzRaV1E1WVRFeVpEZG1OVGd3TWpRMk16RmhNR1UyTVRReU5HVTBZakpqTXpZelpEazRabUpsTWpZNFpqTTBOVGMyWXpNMElpd2lkR0ZuSWpvaUluMD0=', 1756933321),
('QIESBfWUncCVXK6bP8NXuSdXNNP5jJKJrBligngA', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbXB1V21kV1lTdHBXa1J1YVhvMVIwcFFRV2hCYUZFOVBTSXNJblpoYkhWbElqb2lla1UwYlhSTmExTm9PVmQ1Y0RKMVUzUjZibEpMTkVsclkzUmhUbU53VEZGS1p5c3JWMHhSVEVGeFRrdE9hbTFoY0hSc1pTOWhWalJhZEZGSmQyNVBRWGc1T1hoWmVsQlJWVGsyWjNaSWJEUndSSFJxV0Vkd2QzazNZMjVHT0c1VUswaDBZMVZ4YlhSNlJWcFBjbGRYU0Rad1JqSTBNRWRPZFdodFkwOUlTRm92VXpNNGFHc3ZaV3czV0ZwTE5VWjVObVpNZHprNUsySkliMHBXV0ZCUGRtd3dNbFIyY2tRemRrbEdlalJZYzFWSWNYRldUSGRJVkhKVmQxRkNOREZJYjFCUWFsaHZUM0l3U201c2VuaERWR2x5YURCMFVqQjVVRXRuYjJ0c2JqWTBSM1F2VDFOelYySXhlRUpKVmtWTmRWaHViR2xsWmxJcmJtTk9hVFY2WnpONU5XbHRVRVZLYkVodWVFTnZiVUZ2T1VwdVEzYzlQU0lzSW0xaFl5STZJbVl5Wm1ZeU1UVm1OVGsxWmprek1XSTNaakF6TkdZd01EUXpPV015TWpKaU5tUTFZV1l5WWpWaFl6STBNMlV5TkRsbU9EY3hORGxsT0RobE9EVTBZalFpTENKMFlXY2lPaUlpZlE9PQ==', 1756927811),
('qn7afUv8ALOlFagq4MqAr5qGi3XPcDb2QZysWsbm', NULL, '66.249.70.37', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'ZXlKcGRpSTZJbk5DTkVaUUszTkxibE5CZFRkWVJra3hOek5JSzBFOVBTSXNJblpoYkhWbElqb2lja28zYkhCcldGWlFaVnBzWkdsd1RFVTFZM1ZHYkZjd2FFVjVPSE0wY1cxbVNUTjZZMGx5V1hWakx6a3paMGhvWlc1YVpFWlJhQ3RXZFVFNFoxZ3diREZYZDAxa1JXSnpWVEp2WkZWTGVTOXpZMGt5TUhoTU4xbG9VR1UxSzJWVGExUnlOV2tyUzJoaFNsWklkbTA0Vkd4M1pYSjZabTlQZDJVMGNWTnJXbk5GU201NGMwbHVVbU0yU1U5Vk5XNHdWRlJZVVhoNlRscDBaMGd5TDBrM1pYUklMMHhyUlc5WVR6bGhWUzlqU2xJek9WbExhMGxNTm1wU1NteE1NVFE1UkU1VFozSlBRV0pqVlhsWWVuTnBTbUpvYkdwUFJHNXFkSEY0ZVVKWVVVUXllVzB2UWk4d2RGbHRjbVJRYURkek1UbExTamxSU1ZWbVNFbzNSa0k0Y25Oa1RVOWphemRrYVZRM2MwNWpNREoxUXpaM1ltaERNREJVZVU1M1NYUkdZWEYyWkdKcWFWUnpZMnM5SWl3aWJXRmpJam9pT0dZMVpqWXhPV1F3WkRrME1EWTRObVV6TjJZM09URTRPR0V6TW1Oak1HTmhOall3WkRKaE5qVTJNMkptWVRoallqQTBNelptTTJVeFpqY3lPVFJsTWlJc0luUmhaeUk2SWlKOQ==', 1756928092),
('QqKCR8fiM1UM5YOGqkEWp9jwhFM0HUd99ESpFpQ4', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbFZMTDJWcGRXMTNTR2hHZDB3cksxTkpUME16UTNjOVBTSXNJblpoYkhWbElqb2lTbFp2UWpsYWIwWm1abk5tVG5veVdXTTBTbk5HT0ZGcE5FaFVNVUpNTjJFMFlsTXpTVVZsV0hkUVFuWnFRMVEzVFRaRGRUbDFhRGx4S3pCdlIzWXdlbEJMZEdoMGNXMHhXRTFaVGtaVFdtWmFaVGt2U2t4MmJucFJiMXBoVlRCT05IaHNNelkyVVdSNlp6Uk5hVEJLWVVWSlFXWmlURkJoUVhSeWFVeFdjaXN3TWtSNU0wVkljbXAzWjNKek1WZEZWbFYyY0dod1RqZ3pPRFZXU1U1V01rVlFZMUpEVTFWek5qWmpiekk0Y0cwclVuTkljekk1VUZSR1ZYb3dhR0ZhY3k4d1lVUkVNR2gwZVRjNFJHTkJTVkZxY0hGT1ZqZENXR015T1M5V0szQlFabkl4TmxCU1ZtNURWRFJWTlc5QlFrRjZkMlZEYlZocldXVlNlR1JMVm05TWMwOHJlbGhQUVN0NFlsRlVPRVZUVjAxNGJYYzlQU0lzSW0xaFl5STZJamt6TjJNMVpUQm1NV0kyTnpJd1kySTRNRFUwTmpKaU0yTmpZVE5pWVRGak5EVmpZVGM1WkdJMU1EYzRNbUkyWlRFek5tRmxORGN6WVdKaVlUaG1aVFlpTENKMFlXY2lPaUlpZlE9PQ==', 1756935668);
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('QueaHb4u6CPsj483lz39QyMiHfgRDOPkmNhpN9HA', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa0ZSV0dGblEyZDZia3BhWjJoUlJXRjZiMWRLWmxFOVBTSXNJblpoYkhWbElqb2lSVFJTZEVZMlpHSldiMVZWU2pabllWYzVhamxqT1dwb00xTk5lV05yVWpCbWFrbHdXSFpVUjA5eVl6RkNRa0UxTUU0d05VUXhLMUJQY1VSQlpsYzVTMEoyZFVKd1dUQkZaMVZvUldOMU1FVlVTUzlTYlZGamRXWk9jM2h2VjNveFoyTjVPRVJNV0dGS1oyZExWVGxuUldac1VDOVJORWhHY2tKemJVcFJhWFZKVDNnMk5EUlRNbkpIWjNkRVIzSndVbk01YWsxUU9XNHpkMWRFYjI1UlNIUkpSSEF4YlhkMVdrWnVRbUZ1ZUdSRk9GWjVha3BIZDA5UFVFcE9UbEpvTDBjelUyZFBkR1J5TTNNd2NYQlBkamw0U1M5WmJrSjFiMDVTWkdWSldrTjVjMWQ0VDBsVVlWUnFSbmhXWkVaNmNTOVBRVkpoS3psMmJIZGpWMUZUYVZoMFpUSnlkakkxVmsxaWJqSjBRVUUyYjB4b1owOTRSVkZQYkRKMmNXSnlWamM1V1ZsR1UyNW5UemcxUm5wYWMyWm5hazQzYUZFNGMyWlVUSHBCWlZvaUxDSnRZV01pT2lKaE5EWTJaakZoWldSaE56bGxNR1F5T1RRNFpEVmlPRFk1TURSaU1USTVNVEF3Tmprd01UQTVOMkk1Wmpkak1USm1Nak0yTlRGa1l6TXlNek14T0RReElpd2lkR0ZuSWpvaUluMD0=', 1756934562),
('R3cZJ19C0yHD3EnBcc5UAQvlTlJFhSInd9mMfyNK', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbWRGY25oQ01tcHBlSGhZTjBSRWVYbEdhMWgzU25jOVBTSXNJblpoYkhWbElqb2lXalZwT1ZkbFUyZHBlbVpRUmxGWmFuUk1TazlDVXpSVVMyb3hZemRsTmpCSlFqQjZibkptV2tabVlqVXhjVnB5TjBWUmJFWjRVVmhDU0ZwbVUxaDVTVmhKVlZwTU5VY3dVakpLTWtFemF6RkxWMUl6V0M5YVdrbFlZakJWV0VkUlVWRllVRTFrYm1sblEzcEdZVmhzZFhWWWJsbFJRVEZyWVhJdlIwSmthV05oT0RNNE5HcERUR293Tkc4NFNsVjBSVzFoWXl0R1RubGplRTVXUmtwYVVIbEtPVzlIY1ZCbGRGRnpUelZXVVdod01WZFZSVEUyYkZNMGExbEZZMmN4WkRJeFJuRnpTM1Y2VFdOdWRtNVNlRzVPVFZsbVVHZHlVVXhSY21kblNGbHdTMFZHZERNcmQwRnVOV3haTnl0NU5FRm9RMnBpV1RFeVVUWm5jM2g1VW1KdWMzUXhiVEJRVEZOdlltRjJUVlpvU0dSb1ZIYzlQU0lzSW0xaFl5STZJalF3TURVNVlUVmhORE01T1RkaFptRXlORGd6WlRBMlpEZzFaVGt3TTJKbE5XSTNPVGxqTlRFd05EYzJZbVl6TnpCaFlUazJPRFZrWVRrek1qWXpOemNpTENKMFlXY2lPaUlpZlE9PQ==', 1756926467),
('R9CLJ73yeGP7muOhOoaJohUtrxLOrTdmVW5wwQ9g', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJako0VERKcFdtcHdRVUZRTmxSb2JYWkhiRGxUVTJjOVBTSXNJblpoYkhWbElqb2lVRWhvV2pSV2NrcFRZa1o0WkRsT1kyVk1WVk5pZVVvck56Rk1hMVYwTkZkdWRYQlhOWFp3UzFJd1Jtd3daRUppTTFjeFoxWXpaM1VyV2k5NE5HRlZaVmt4TmpkUlNsQkpWMDlPYjBsUk0zZEtlSGRqTUZWWmJGRmtPRGRXV0hvd2VERXpVRTFuZWl0ek1GTlJTVlpYUlZFM1JIUlBOM2t2VTFSemFraFpUM1pyVVROVWFtUlRhaTk2YjNsQ0x6QjZPVTVZVFdoRlJtNU5MMFF2T0VkeWFWQkVOR2gwTWpGQmJUSlFPV1ZxV2s5TVdqWldTV0pJZDNodlZYQjVOVEJtYlVoVmRrSlZjVTl5TUdac2VrTmhVakpWUmtaR1kxVXZWMnRaSzFKdVNYbFVUblphU1d4UEsyUm1RVmRaYlRWRU5UWnVUSGRJYVc1clVqTTRTM2hWWWsxM2NVcFRVelZoY0N0WU1EQTRjV0UwUVc4ck5FOWxORVI2YVV0ME1HVkpXU3RTZW1WMWVVNVlRalpzZEVkRmQyVjBVWGxxYkdGaldUVjJSR00zUW1NaUxDSnRZV01pT2lKbVlqTTBZV1ZqTURFM01EYzBORGsyWW1Ka1pqSmhOekF6T0dRek5EZGtPREUyWVdKaVlUY3haV0k1TmpBMk4yUTBNV0kyTW1aaE16VmxPRGsxT1RReElpd2lkR0ZuSWpvaUluMD0=', 1756935667),
('RbgKdWsrOOCUtFv1nJ5LK8EWsoiBMzQcxM00vksM', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbWMxSzB0S01ucG5aM2hUVEVzeVEzVnBUekZWTkhjOVBTSXNJblpoYkhWbElqb2lOQzlUVTFWeE56bG5hVk40U2tGR04yeFlWbVprTlhoRmNHOWlSMWhIZUVSMWFHbzNVV1kzVG1VNFRreDBiblJtTWs5elRYbHlXR2R2TlVsaE5VOURkMU5qVlVWbGMyOXhjM0pQYVhrd2ExTkxZV1ZEUzFVeGVuRm1kRVp3Y0doUWVqQmpiamMxVUZWaVNIRlJMMk5HTkVSdVVVZE5ZWGQwYkRJd2VtdEJXamxQY0dWMVkzSktXSEU1T1dsV1pXOVZPV2hXUVdoRGJtMUpXSFp3VjFWMk1VTlFhVVJFUmxRekt6SXlhVUkxZDNGWk9FTm5aREoxVURkbVZtZHVOblZXTmxWSFZUUmlTakJwUzBwNU5tWkdWVEJPVEZwUWRpOU9ZVVpQTTFWaVJYQnRiRkZVTVhnd1dteHVOMkZSZDB3clNsWTFWMFpNUW5ac2NFVjNVVll2ZFZwMVEzbFRjV2hpZG5kRmJESlJWM1J2VUhCemNtYzlQU0lzSW0xaFl5STZJbVl4TTJGbE9XVTBNVFEzT0RRd09HTTVPVEJpTldKaVpEVTRORFUwTjJKbE0yRmhNek0zTldSaU9HSTRNRFE1WTJVNE56UmhNVFJpTXpjM1pqSTFPVEFpTENKMFlXY2lPaUlpZlE9PQ==', 1756940530),
('Rla6EN7TVmQMHoG6fB2uLRA21tdrrqDusDky1z9U', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJamxXYVRseFdGVTBkREJCTDBjMWVFVkVRVEpwVUdjOVBTSXNJblpoYkhWbElqb2lSVUpwTlhCWVUzRXpSMlZrTjJsMmNIVkhWMnMwUkZnNGEyRlFZbWQ2YzFsNGFFMTZRblZ0WTFwMWNHRlRZVTVXUTNKTFV6WllhVGhaWms1SmRYSmxSWHB2UldneVRreG1WMm80TWt4VlVUSXZObU5RWkRObVEzRlFZMk42UzNaQ2JWVnBWa296SzBwaFdrMTJWa2g2TTJNNWMxbFFPWGQxWVhKVkwzQnVaMDV6ZUZOMlNIb3ZTMGMzYTB4UFRrbFRabGd3ZDJkTmRFbDJhak14YUZSa1pqZGlhREprT0M5akswbFJURmhzVms4eVRUWTBRMHhpY25SMlpVd3dRVFZCUkhJM1l6ZDNZVkpZVGtOc2R6TTBVemRKZDBKNmJYQjFaRlpJWjNoTUwweExhWHBMWWpKV2FIWlBaREp1Y2pOM1YwNHJUWE4xZFhVNFluQmxRbGwyV2pKWFdVTlFhVTl6YlROWldHcFZRazF6SzJoaGFXYzlQU0lzSW0xaFl5STZJakV6TVRaak5tSTVPRGxsTldJeE1qY3dZakExWm1KbFlqWmxNak0zWm1ZM04yWTNORGRsTWpsbVlqRTBNRFEyWWpWaU9UTmxObUl4TnpaaE16Y3pNamNpTENKMFlXY2lPaUlpZlE9PQ==', 1756938056),
('Rn9FgXib7eM9dGcp0EotLKNusJjWlK5aGcgKRXrz', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbTlNWld4dVNVNXdORUpSV0RWNFkzYzFibTAyVUVFOVBTSXNJblpoYkhWbElqb2ljblZLWlRkTVpXTnljRmc1U1M5SGJGTmlOa0pOWVM5dmJHbzNTVVF2UjJGRWFTOTJkbTlDYzFwdGRHcHhOak5ITmt3dlIwODNhWFUxWm1sSWRGZFVNRXBEZG1semJYbHNjMHhVYW1OVWNYUm9iemMyV1dObk5tWkJZMGRESzBGUFYzUmplbUU0V2paTVdHbzNRMkU1WlVOcGQzQnFRV3RvUml0c1FXTkhMM2MxWkU1dVpreHVhbVpWUkd0WlZEQnBWM05vWmxOWGVXNXliV2MwVVZwelJVaEJRMDFyT0U1SlQwOURibXN6YkdGdVNqbDNaMXBTV25wdFlYVmpjM0owYVc1NGJuTlBaRUZwUjFsdk1tRkRVbEpFUldNMlZFbE5hVkU0TTFoVWVtWmhjelYxTVRFeFIyMXNUelJGVUU5TmRrSXJZVXcyTDFCNVJtSlVLMlZ0Wm1sMU1GZFVRMkl6VTBvM1lpdGlja2wzZURGd1psRTlQU0lzSW0xaFl5STZJalEzTmpRMVltTmlObVpqWW1aallXVXlNelUyTmpNM05XTmxOR016WldNMk5HTm1OR05oWWpVeU5XVTRNbVJoT1Rnd1l6SmxPRE0xTTJNM00yRTBNVGNpTENKMFlXY2lPaUlpZlE9PQ==', 1756934490),
('RvZ44zJrKLrMnu11TfBW7JlW1g8tIuWqHtxJYz1z', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa2RKWW5FcmNFWm1kMDFqU21GUWJFUnBkMDFzV0djOVBTSXNJblpoYkhWbElqb2lha1l4WW1FMGFYcFJOMGRsUkdWVldrTjNSalpVTmpSd1Z6bGhOelp3YkdGMmNteGtOSHBJZGpCemREWTVOSFpVVGtOSGREQXdRMFZhYmxCMldXaHFlbkp2U3pGcFkwdFNhMGt2Y25ORFIwUk9hRUoyYXpGSVdsVTRjbWgzWkhCaGJsZ3pabGhyYVdSYVNIRkpMMGhrY2sxV2NsUldSVU5sYkRGUGJuZG5UV1ZxVW5oNk4wOUtXWFpNWTBoNVluWmxSV05CZW1SNWFsRnNiVW80VjJ3ck0ya3JkaTk1TmxOWE0yNUpSemRMTTNwaFZFSklTRUpFZW1Kd2RGRlVZVVU0UWxrNFNHTmpURFV3UnpnemJESkNRMGN6VTJaQmFscGxaMmhoV1VacFpVdHlTVTE0TWpObmFpczNhU3R1V0hnNEx5dENja1JHYVdVeWVFNVpTVTVPVTA1NVltRndSekZvYjB4eFdqVlphVlIxTVZWcVRubFlURWxaYzFBeVRYcERZbmd5TkRjNVRVSTBlR0pQU1VsalVEUlBZWEZvV1VWdFRrZDVTVzFTYVVvaUxDSnRZV01pT2lJek9UVXhZbUpsTWpGaFpHRXdPVFZtTWpVMU16Wm1PRE16TmpSak1ETTFZMkpqTWpGaFpHTmpPRFJsWVRGak5XVXhOV1l5TTJNME1HWmhZVEUwWVdNMElpd2lkR0ZuSWpvaUluMD0=', 1756940574),
('sbFT9frmG6gS3QBXPhbD9WNJEmRxjfdGPNTqYSrX', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbVpYV2xsb1FWcG9VVUpaVkhRellXOUpTVmwyZG1jOVBTSXNJblpoYkhWbElqb2lhMnBLZGk5UFJVTjVlV0phYkZkRFYyMVBlRFJSYlRkR1ZGSTFjVEJCYTNSNlRtbG5RakJMVWtKSUszUnVRVUpYUWxreVJURkNOR3hWVG1JME1rNXNWV29yVUZoT1kzaGFkbGM0VG5aaVltcERWVTF6VlUxQ1kzZExNbFl3TUZoUFNqZG5RekZpZW1SSVEzbDJkRVk0YmxaTWJGUldUVWRzYWk5b2FWaHlPVWR4ZDFnemFDOHZSbTR6V2l0ME5ESllSMDlOVlRsbWFVcFRWbEZqUWxacE16TkxObGhFUkRBMlprOVFXVVZtVGsxRGMxaGlURXBDTjBaS2N6bE1TMkZXYVhKQldIVk1NVlJZVTNKSmJWaHJUbFl6Yms1UU5VSkpSMVZhTUZwa1VXaGFPR2x0YW5WaWNqZGFNVEV2ZHpseU0wNUdXbVE0TjFRM2Exb3hXSE1yY0ZoNVZrRXpaMHBHVnpGaFRVcHdSVlUyWWxKQ1YwRTlQU0lzSW0xaFl5STZJak16WVdFNE1UUXdZV1l3TWpkak1qRTNPREk1TVdKa016VTFOakV5TjJJeFlUWXpOR1UzTldVNE5tWXdNVGM1TVRkaU5qa3pNakZrWVdKbU1qZzRaREFpTENKMFlXY2lPaUlpZlE9PQ==', 1756937992),
('SGOmenXSqN2wSgFsJh5ULMrFdOfvUZyUr9pt9bUa', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbkpLVG1WeFkwaGhiVmdyWjB4RWRuazVNWGxqTUVFOVBTSXNJblpoYkhWbElqb2lZbE5VTTBSM1kzTkxNakIzVGxCME5rMU5SMDFZUzJWMVZHRnBaazFPYXpaQlZtaGFhbU00VUdaaGFrMTNiblJQTDNRM1FrTklaU3NyVXpZelNXUmlSVzlUVlRkeGQxTTJRMFIwWW1kVldFaFhNbUZTTXpOb1dsRXlRMUJ4Vld4RmNUbFhVazlDUVVjNVJWSkdURTlSTjBaWVdIRkthWHBLTDBaamMwNHlORWRRU1U5TGFHSmpRWEJaTTFSWWREUlJaMmszTTA1cVkwNUVSSHBSYW1OclVsRmlUMUJJZVRGbEsxaHJhRk5xYjNsd1J6bHFlRWwyUmxaeFpXRkpPV2xNZDBveGIwSTBPVzFpVDJOWWVqY3JZalJ6TlVzMUwwWnZWRFZrSzNFMFIwYzJVWEoxVXpOR1RXbHJaRTV1ZFU0dlIwWmFaWFphWVUxbGJWcFBSR1ZXT0dOSVlXWXhSSGRIVlhsRWVtbFlVazEwWW1GalVVSjRiMnM1TjFGRFdXOW5jWGt6VUZkVFIwVndlSFJxU1haSE4wbFlRa1kxSzNWS1ptNURNRm81UjNjaUxDSnRZV01pT2lJME5UZGtPVGN3TkdObU5XWTVaVEJpWlRBM09USmlNakkxWW1JMllUQm1aRFJsTWpneU5Ea3lZakZqTVRobE56UTROVEl5T1RZek0yVmlNelZoTjJFMUlpd2lkR0ZuSWpvaUluMD0=', 1756927820),
('SUxqYQ6oyRvlz0HoK1G4mxWgx88p4hc0biePDz7s', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbVkwVlU1b1FWaHdVakpGY0dOR1VYVnBkRkpOVEZFOVBTSXNJblpoYkhWbElqb2lja1ZQYmxwSFFVRmpiSGRJWlRGcmJuQnRVazh3ZDBzeWJVSnlMMUpCYUZOSldVVjVXV1l4VkhVNGVGZHVTVXBNVVhjNU9GY3JUM2cxZDJGSlYyRjVVRk14WjFaNk4zSkNhMlJMY2pOUWF5OTJhVWhEZEU1R05FdHVTRXRxVlRoWmVsQmFRVkpVUXpkME5HRmFabXBEUkZCbmVHOHJNRTFUTm1oeU0xa3hhVWxvVUVvMFVVRjRaRXRTWmxscmVGa3JkU3RvY0RoU05UVk9NV3gzZDI5dVJ6bHhibXRUVVZVMloxSnBTamRLS3k4eFdXeGtiRlI0WjA4NU5EUm1lbU50UmpOWllpczVWRTFCVGxoWFpVVklWSEJ4TmpOM1UwNWlZeTlHTm1GTU0xWnFXamdyT0VkamFXcHpkMEZzZG1vM04yUlhUVzl3UkZwdWRUYzJlVGRUT0hGd1VpOTVhbEZJVW5ONlkzZEdaVUUzVkhJNFVXbG5VbGs0WVZsd2RqaEdaMUJTUkU1eFkwVkNlV05NYkhVM1kwVTVRVEpVV0hCd05HRnRUSEZwTDJVaUxDSnRZV01pT2lJME16STBNV1kzT1RoaFl6RXdPR1ZoWkRVMlpHRmxOR1JsWkRVeFlqZzNOR1UzTlRVeVl6WmpPV0l3WVRFd09USmtaRE01WkdZMFptWXdPVEptTnpSaklpd2lkR0ZuSWpvaUluMD0=', 1756927810),
('TLG3vMeKiaTKc3mO8CfYd8dPnveTX8N1q74E53aa', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJakpRUlRkdWJXVXdTakZPUzJOb2FUaG9iMDV4Y1VFOVBTSXNJblpoYkhWbElqb2lPRmx4V1ROR1ZHaFFVWEI2TWtaSVJsVm9lbTVhYlZCa09FVXZjV2d4ZUhGS1JHUjRNM2MyYmxSalJqRnRTa1ZTWkhCNk5GTkdkbTFuUVhkblozcDVWekJOU2xVNGRWbDJNa2RNTUdwQldESjRRbEo2UXpKSGNqWlJSM2xGZEcwdk9DOHhXbEJOV1ZnMGNETkdhMkZ6YkV4NlRsWmFNVEpFVVVrNVpucFdiR1V5Y1dkRlpHMVVSRlJ0YXpCRVNuSXZRM1J2TkRBM2FXVlpMeTl1ZVcweWFWSndkeXQ2V201RlFWbFRNREoxVUU1c1dtcFBVM2RYVDFaWkszQk1NRlpsVVRGVlUwWlFSRWR6UkVaNlFYaHJXa3cyUWtGV04yOW5kRXQwWjAxSE0zY3ZUazQwTlRsQ0wxRmxUazFTYkdoVmR6TjRPVFZsTVhJeGJDOW1abGhzTUZwaVZqbHNObTEyZG1GUVlrNXpSWFIyV2pOTUwyYzlQU0lzSW0xaFl5STZJak01Tm1NeVpEQmxOakk1TURVM01EQmtPV0l4WVdaak1Ua3lNRFZoT1dZMFlqWTRZbUpsWW1VeU56RTBOek5oTkRFNU5tVmxNMkkxWm1aaU1XWm1NbUlpTENKMFlXY2lPaUlpZlE9PQ==', 1756929378),
('tPdSQ5rQvVBlGXG4RhlGw3IP1nqMnhmh5cDi2RdS', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbTVWV2k5SFdFMUhTVWhFWkdod09UVlhVVEpwVjNjOVBTSXNJblpoYkhWbElqb2lURmxHYVd3clZFUlpaMmdyZUhaSlJreFRhRGhsUW1oTVozUTNjMVpKTTJkNlpFRm5TR3gzZVU5bFlsWllkVkoyYVdoSVYySm9hVGhsVVc5UFRpOVdWMk16VFRaamIzWTNRMmx2UmpWeFpqa3ZlRzExZFdwRlJFRlFWMlpyYlcxRVYweFdRMUZSUkVJeFRrUjZjMWRFV1VGQ1FWWTJSR1UzZDNaMmJXUlNWVlpuTTFCdWJGWk1XVWsyUzNwdFFXTkNMMDF3TjA1V1oyRmtlVTlOTmsxdGNGSjVaVEUyYUdsaVJIUkRiM0ZxUVVRNWRDczRUVFJ3TVdWTE4wTkhjRUprTlc1alNXRXZZbmRVU3pWQ1JGZEdURVJwZFZOUUwyb3djblZDVkVSRkwyTlFhVmcxWW1kRllVcFFVR2xYTTBKTFNrWTVlR3hEV1dKTFJXeE9kV1J4UmpGVlNsRlZOMVJtZDJRMVRHNXhTa1ozYzNZME5GRlJRWEJIVXpoTFV5dE1kbG8zTVRWMlJEVk5SVWxoUTNGck1qVnVNeTlZUlhOVlVHWlBNM1pNVG1ZaUxDSnRZV01pT2lJMU4yUTNZMkptTjJVM1pHWTBZemxoTldRek16TTBNbVJpWlRCak5XVTJZalpqWkRCa01EVmpOemhsWVRZMlpqWXpZVGswTkRWak9EUm1OMk5qWkRBeklpd2lkR0ZuSWpvaUluMD0=', 1756935692),
('tq3pfqSOEu9xfGWXCu3KTsGIdU3yHMKHuYQlKVvk', 3, '114.10.135.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa0pTZWxaUVFYUTJXWFUxSzBaSVVVNW1aMnB3VVdjOVBTSXNJblpoYkhWbElqb2llbG80WVhCbWN6SXZRMHRUVUc5SllYTmtlV2xVU25sRlMyaG9ZMVZsZWxKNWNFcE9hR1pZYTFScmFVVm5lV2RwT0c5UGJTdEZhVE53VmxoNVVrbFhLM3BZYm1Kd1ZFYzFOVFZPTUV3elJtaGFSRXRuYUZJeVpVbE9aMFZ2ZUM4ellYTXZUak5tU20xNk5tdERTMlpKVGtkTE5VeDNiMHhZV0VZd1MxRmlLemRySzJaNlpVbEZNSEpZUlZKR1pIcExTRU13YlRaaU56aFdOMngzY0hOalpqZ3pjV3MwU2tOSFRuaHJWWFV4VEVOTFVuWXJiMVE1Y2poT1RHVjFZVm9yTkVabmIxcDNia0pMUlZwa1JtSTVlWEpCWVVWSFJHMVlSMEZpUWpKNk56ZzNSVTlzZFhaMFF6QkdVRVkwTmpWemJWRmpWRE5pTUdKTVoyTnlZVXh1VjJVNVJqZDRaRGt4ZERjeGJUaG1aSGs1YTBsMWFteDBPVE41VW1ObVNGazBTVkpZV1ZsSmMwNUNMMXBTZEdsUGJ6TlRjR2hTYzNKeU9FdFpaREo2VDBkdE1FeHNSR3RyZUU5VmJXVm5URzUxVUdwMlFUWXhVRzlXU1VSSlJYaERZa3d6UkZCVGNWRTVUWEJSUFNJc0ltMWhZeUk2SWpBNE5ESTBaRGN4WWpZNFpERTBPR1U0WldSbE4yVTJNamM1WkdZM00yUTBaak5tTVRZeU1EZzROV1V6WTJRME5qWXdPV1ZpWkRSallqazBZak0wT1dJaUxDSjBZV2NpT2lJaWZRPT0=', 1756946032),
('tQeW39xsuUBmdMXCtWbbYThtvTF3tSkkBl2ahAya', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbWhUVmpsclVtNHJWbGxyVW00dmNYTkJVak56U1ZFOVBTSXNJblpoYkhWbElqb2lNblZsWmpKbWFHUnJWMUpTYldwelJFbHRWR1pMTWtaSGIwaGlPR1FyZGk4eFdGSTFjMFp0YUhKYVdVcFFTMk5MYjNBeE1YUXllVmR2YUZkMWFubGFVbGhsZG1kUkx6bERkVWhwZUZwYWRFaHpNVFZRY1VKT1IyTlZlVTlRZEdKMWNqbEtlRXhDYTFKU1NXTm9NVzVMZVhsWVRERjBZVzlJTTNkcE5qUjRWa3hDTURaSk9YWlFkWFZrUW5wNE5YSkZTRmhRUkRWMlJHSnBkMnBaTUVSdmVuSkVZMEowT0V0RWIzRlhlV3RCVUZsd1ZYRlJkWGRFUXpCVE1IUlJUVzFtYTJ0TGJXcHhOMmxyUTNKeEwySXhaMVZqTldwMllsbFdkM0p3TDI5b2VIZDJRVFZIT1ZsbWQzbzBlV1ZaZVdaSFdubGFNRlpMWjNWS1duQTVhU3N4YkVZeWMwbERZVlJUV1hGUlZsWkJTbEJaYm1sNWFrRTlQU0lzSW0xaFl5STZJalJrWm1JNFpEbGtNRFV3TnpZek9XVTBaR1l3WVdWbE9UVm1ObVpoTm1KaVpqaGlNR1V4TkRVeE1UQTVNRGt4WkRjNE16WmtNMlpqWmprM01HWXdPR1VpTENKMFlXY2lPaUlpZlE9PQ==', 1756942807),
('ts3KVRSVXh02DKIcUq8OZpb196SAz0WL83ZoD7Ez', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJaTgwZGpGMkwxbFRRMm95WkdveEwyaGxNbU5JZEdjOVBTSXNJblpoYkhWbElqb2llWHBKT0RWdWN5ODBLM1JtYlVRMWNEaFhTa2hMU1VKaU0wZHBlVmx1T1hVNGJHdERaVkZCSzBveVZucHhaWEJUTmxCemVFRnhWM1J3TjFkRGFIWlRNR3h1U1dGdlFVZHNhRWhLUnpJNU1GaGpkM0o2YTFNek5YaG1SbFI1T0ZwMFIxQXpjamgxU2tJclFrOUxLMU5IWTFNclJIbGhWbE0yZWpKRVVrUkpWRlZtZDNkWU4xRXpWbUlyWWl0ak9HZFBaMlJ0TDBSbk5HWjVRVVpWYkhKeWFEa3lZV281WTAxRVVFbE9WMHB3YkdWUFJFUndNMWR5Tkdvck1UbFJiRTFJVUZwTGEyUlVWRFpDZVZBeEswd3diRXhVWWk5eFJYaFlPR3g2TWpOaFduaHFhWG93YVhGblFsWjFTV28wYWxBNWIyOVphMWhpTm5NM2NWQnBXWE5WU1doa1oxWTBOaXRvZFVFd2RrRlBXVzlwVkRKTllXYzlQU0lzSW0xaFl5STZJbVV4TldabE1tTXlNakl4TlRFNE9Ea3hZbUl5WVRnMU1tVTJNRFJrWVRnMVpqYzNaREEzWlRNMU56ZGxZbVJpTldReU9EUmhNelpsWVRobVpEUTNaV1VpTENKMFlXY2lPaUlpZlE9PQ==', 1756935503),
('u4rocSYDRwI5bZQ5E72eCZ0uWlcOwnUjccRH12kE', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbTlIZVdNck5HeFFaV04zWm1veVFqSnRjekZTV0VFOVBTSXNJblpoYkhWbElqb2lWbWxDY1ZCTlVXOVpSbWxSYW01cE5tZ3ZaMWhYVjBKSlRISkpNMkZoWVZKaGVGcGlPVVl6ZFU1QlNUQnlXVGxCZVc5RGRYSmpSbGxITUZWMGVETkpjbGRLWVZsVlQyOVNlV00wTjBOdGFGUkZjak5yU2tWdFpIQlBRbVZXTlVOQlMzVkJlVWRVY2xSb1lqRk9TazhyVlhkRGFFUXljR0V6ZW5Gb2JFUk5ha2hGWmpCTU5IWmxTMUZZWTFkemNFTlFRMUp0Y1VkbFVuZ3lXRmsyY1M5WllsZE5WbVpJTlN0UU4yWnllR1FyYm14dFdrWjNlUzkzZGxacmJWWXJaMHc1V21SemEwTmxSVlJuYlhKbmNFazJiMmczTldsdFVsVk9abFpPVlU5UE9XbEphMlpDYVZWeFIzbHBia1p2VDBseGJYTm1NMVZuT1dWbksyUmhhR3RqVldwaU1sTTBSVWxtZFRGemJuWmFjRWxtVDNCeWJVUkpia292ZWpWVk1YRlFaMjEwWTNZdk9ESnRZVk4zVVU1Vk4ybEJlR0YwVDJzeVdVdHNTM2hyY0RRaUxDSnRZV01pT2lJeFlqUTFNbVZqTURsbVlUSXpOek5qWVdabE16bGhObUprTkdVM1pqSmhOVE13TjJFNE5HUXdNMkZoTXpFME1UQXhNRGM1WlRRME1UbGtPVGRtTm1NeElpd2lkR0ZuSWpvaUluMD0=', 1756933097),
('u4zqoyy48ET6LPgmQV7yTNamGGaDzbCqdyBqRThd', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbEZzY2pCd00wOTNkRlZoZEVkSVVub3hSMGRRT0djOVBTSXNJblpoYkhWbElqb2lkbVJyTlM4dlVTOU9Sa1o0YlVkdmEwMXFjMjV1UTJaSVpIWkZPRTlvVG5kTVNGVkZlRWd2VTBwUVluTnFWR1I0UlhGdE1IQnVWMkp5Y0RZdlNUVkdPRzk2VGk5d2RXRjZRWGxGV1VSa05FUnRaSFJoZEZFcldtVkhkVTV5YlVvNWEyNU1abWR6TVZGWFFVUkpSVkpXYlRSWlJUTXhOSGh2UkRCV01YaEhXV05FUWpOUVJEWnFVRnBqYVZkdllrMUtaMnRYUzBkNE9UWllNMnhTUTBsS2NrdFFUR280VW10SE5HdHBjbk5oZVhZdmNrNUdURnAzWmxOSmREQmhRbWxqTDJGSk1uQkRkalF2VldoT1RVaDZXRmRKTW5oVVVHdEZkaXRVT1RGS09GZEhOVlV6UjNadVlrY3JNMVo0ZDFaSWRFNVpVRGRsWmt4cGJUbEtVazlGVm1remNGTkNUMUZRWXl0WmRFbEdLMUpoU1VObGJWRTlQU0lzSW0xaFl5STZJakF3WXpZM05EaGhNMkU1WTJJMU9UQmxZMlEyTWpWbU5qZ3daakUwTURoaE1tSXlNelE1WkRFMVlUazJNbVl4TWpKa056aG1Nek0yWTJSa1ltUmpaVEVpTENKMFlXY2lPaUlpZlE9PQ==', 1756929328),
('uEiHXD9F6n2lBBrIaehNNBVraRcsotx9Tbp3IQj1', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbko2Tkhka1FtOVJSR1JuWmsxbVEzUmFUSE5HUjFFOVBTSXNJblpoYkhWbElqb2lOWE5FT1dkUWFIaHVZVXBTYUZrcmMxUnBXVnB3YlVaUFdubFNWMmhrTVVSRU1HcHNlbTlVYVZOeGJGRmtabVUyTDFoeVJUbHJVM0JGVDAxWVNGVldSemR4ZERkSFZGSk9jelZpTXpSV2RrZGxSVmgwV0ZGVldVNUhVREZJVlZocE1YUjVNblE0V0hNclpYSnZjRmszUWt0MFNqZEVVR1pCVlhBNGMyOHpUbGR5VGxaVVNGQlRaV2hRUkdoNlRVNVNTa2R0TjBSWldXVktVR1JhY0ZSTVRUSkdlRGxSWW1GTGVrTnBXaXRtV1d4eVpGazVjM3BNUm5OQlJuSmFSRlY0VDJOWVZGbGtMMnBFVG1aWWFsZHlhMmQzWjI5bU9UQXlWVTFqVHpKV1lYTnFiazFwYVRORVQyNVNNWFpPTWprM2NHUklaV292UkdsV1pIcHVVR1pqUVc5VWFGTXJhVWx0Y25oWEwyNVRWa3BTWjJKVFFWbHRkMVpOYkVjNVZHWjFSM05yUTA1M1MxRkNaVkZWU25GVFpVbHVSMnhtYzBWUGEwSTBjeklyVVhZaUxDSnRZV01pT2lJM09UWmlNV1U1WXpRME56RTVaR1prTVdNNVpqSmtORGRsTkRObFlXWTJOMkl3TlRrM04yTmpZbVUxWm1FNFpUWXdNbUZtTWpObE5XRTJOemcxT0RKaUlpd2lkR0ZuSWpvaUluMD0=', 1756939302),
('uRUkgdTezDOGMxv9B3CO6oMzLVoerhNt8d807XtZ', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbVZxUWs1c1ZHWnlOM2QwSzNORE16azBWakZGWW1jOVBTSXNJblpoYkhWbElqb2lhV05PTjJNclVFODFlRVZwV2paT1NFeEdiVnBFYmxodlRVOXVOWHBaVlZwWVJUVXlSVU5PVERRMlptdDFSVGhwVmxKWFNIVXJLM2QwTW5oc2RGaFJNMDl3ZEVJM1lrOU1OM1ZzWkZwdVIzTm9RVkkzYUZWd1lrNDFNRkpSTWt3MmJHRnVORTFoZW1kU0syUTJaMnhxYUUxT2JtNDVPRnBsZERkNFNUbDVlREk0TkZOcFZsUkllV1pNZVhvd1JVSTJOR1JHVXpKRWIwNHhibVJtVUU0M2MyZDZaVFV4TVhNellqZDZUSFl4VUhwbWJ6a3lZVGgzTDJWeVMwUm9lV0pWUVZKeFRWVnZSbWR1T0VkVFIyRndSak01V1RKMGJVbzBTVkVyU1RWcUsybGtOek4yT0dVclVtdHVOelE0TjNBeU1uZHhablJhS3pSeWRrbGpORmhxZG5GdGRFWkRZbVJzYWxaVVFVRm5PR0o1WlZOd09GTjRVVkJKYjI5RWFGWlVVRXRhT0RsMVJ6UXpRVEp0VERCbk5qRnZOelZLT0hWR2QyZGhka0ZvTUNzaUxDSnRZV01pT2lJeU4yWTJNek5pT1RVeE9HUmxaRGRqT1dNeE9XVmpNV1V4TUdKa01XUTVNMkZqWlRGaU1USTNaV1EzWkRRd1lUTmpNelZtWXpGbVpqWmhZMkZoTm1SbElpd2lkR0ZuSWpvaUluMD0=', 1756934480),
('uT7rd0qz0CyYXSJNNR7CJQr1npznM6ZO6rmfyxJ8', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa1ZSYWt4akwydEVPSGxtY1ZGc2EzQnROemxYT1hjOVBTSXNJblpoYkhWbElqb2libEJEUjFJeFpVOHJRMmhEVWxaSFdIaGhaVFJTZDFCRWFqa3JjVlZYY3pjMFMxSXZUalpwYW5sMFJEQktiV1YwT0dwUE1EWllZMjQ1YlVGMmRYUmlObFJoY21aMVpXSTFiWEZLUnlzMmRVVjJPVkIzWW1KTlJFOHZSRkY1SzBaR055OVBORXBLSzB0YVJVOWhXVXBxTkhabVFUSk1jMFEyTkc5bGFsa3dhRnBXZDFGU1ZFOW5OR3B1YTJSYVFUQlNNSFpVTjNoSmJEaEVTeTlEYW1SUVMyTjFaMVJST0dwWU5USlZlR2hrTURaUFlWbHlaMDlHYXpsQlpGUlVibXgzYzJKTGF6bFpjbmd3UkUwMmJWVm5ka2RrTURCa1JtUkJRaXQ0SzFGTEt6VmxkRW94VjFoRGQxbENZM05NYlhCMlQxTlNNMjh4WjB4UmNFaHRSVWxXY21oaVZGYzFhMnRYUzBrd1ZsazJaVUpCVXpaMFRYYzlQU0lzSW0xaFl5STZJakZoTkdWbU5EQmxPVFkyTmpWaFpqUTVaVGM1TWpVd1ltRTFaVE0yWVdNM09XTTNOak0zWWpnMU1XUTFaR0prTXpnNU56WTBaVEEyWWpSak4yVXhaR1lpTENKMFlXY2lPaUlpZlE9PQ==', 1756925248),
('v71lgc7l4uj7jX2rID6E3WHCHjDDbXMZAoOZZ16W', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbXhZVUdnMFYxSktiR2xJVEhWT1NESkJVSFYzWTFFOVBTSXNJblpoYkhWbElqb2lSRU54YkVKaGExUlVWQzlyZUZkNlQzcGFXa05LVG1oeWVIVmlMMEpuY1ZoRGRuZzJTa1ZzUW01VmJEbEVWbGN3YkVack0ySnBTM1U1UkhCTGVGUkVkaTlsWlc4elQzbDBWV041UW1sVFVUaDZSV2RhT1ZobVdETTFhbEJZVkRkcGJYTjZTRFpRVXk5b2FIb3dRV055VkVoNGRuUk1SMmhhVFRRNVIwRTJUa0ZvUmpGSGQyVnlNazF5ZW5sVVJYbEpia2RuVWtoS1UyVnhRM0JYZFZoMlNsYzBhVGR2ZVhFMlduWk9aRloxZDB3M1NUVkZVazl1WTFOS1JFVjVPSGRQZGxjemVXeHlablV2U1U5SWVUSXZjamh4Vlc1eGMzQmpNM0p4TmxodGNESkVZVU5tVjBZeFNFVlViMnR5Ukc4MFJ5ODJTbXBNTkRkVGR6VkxSbWRSWmpCeU1IcEZjbW93VkRkRGFrWTVXVkJVVVVKc2JVRTlQU0lzSW0xaFl5STZJbUUzTURSbFpEUXhORGc0TkRaaU5UQTRaRFEzT0dVMk16ZG1aR013WkdWa05qaGtPVFppWmpabFpUZ3laak01TURBMU5ETTBZelpqTUdRMU56azFaRGNpTENKMFlXY2lPaUlpZlE9PQ==', 1756930912),
('v99tCCIkrcPF0Wnxr98xI2QW2p4ow1fQtU62FPNt', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa1ZtZVZGRFZ6aHJVWGxGV1hwVVRGVjZiWEE0V1djOVBTSXNJblpoYkhWbElqb2lTWGRVY2sxd2JWZGhUVWt4UjNWTmEwVlNOM0ZxVkZScGNYSmxRbGhUV1ZKR1RYcG9hWFZSVW5relRtSnFjVzExV0UxV1MwdFNjR3RaYTJabWNFbEVVVGQwTjFsbVdsWjZPV3BNTDBSc1JITkhjamRTTlc5TlZHWXdiRnA0UTFSaGVuSXdlbm8yZEVWS1prSkpXQzltTm1odmRrTlNaMVZuY0ZrekwwRlVkVTh2WVZsTVRXZENjME5vWkZoME1GaEROMGRRY0VSTFpEZDJiMUZzVUhZMWJYbFRXa2QzUVdka1QxaHZOVEJIZDBsaWRGWjJjVGhVVkdneFZtSkVkMVYxZDA0eWFIWmFNMlpZVDNSdGRGZHVVRVZpWlZWUU5FNDBTMlUxVG1oU2JHbzVRMUJ1Y1UxbVVrRlJOemR4UjFKR1JFRnVUM00yVFdsSlZsTkZVbVY0Tnk5c1JEVjBZbWsxZGtSNVkxWm1lbWxpYWsxcE1uYzlQU0lzSW0xaFl5STZJamhsTm1ZNFpEVmhNRGczWVRsaE1UQmhPVGMxTWpFNE4yUmhNamxqTVdJNVptVmxOMlprTnpoaE1HUTBZVGt5TkdVeU1qazFZakk1TkRRM05XSXdNR01pTENKMFlXY2lPaUlpZlE9PQ==', 1756936880),
('vbiNtcbDzKgZYGYiMKFghYmg5qZXNK1BOkiuPrct', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa2x6U1U4MVdpdFpPVmRWVUc5SVVERTFUM051TWtFOVBTSXNJblpoYkhWbElqb2lhMDFMWms5SGRIcFViMHAySzBFd1JFNXlhRVI1TUVoclp6UTBNRlp6WVVGQ2EzcG1jMDlSTURReFNDOVBMMmd6WkhKamRVTlVZMFpqYkd0QmRHNXpUR2sxZURVclRWSmtMMGxaTjNkUVpuQmFjVmRZWVhOcE4zaHdjbkF5SzI1NlpWa3ZPRmswZFV0WFNsbHJUbWhQV25aTE56VlFZek53YjJ0NWFXUlJjaXRSYUM5WlZVOWhkVE5CUzAxWlpYRnJVVzh3VjIxSEwyOW1kRE51Tm5OQlFuVk9VMlZITTBoelIyUlFTM1ZTYlZFNFJWWnlWM1p3VlZWaldESnhNbGxVYkdrd1ZVRkZhR3BSY2s5NlNuUlRNR1JvUzNWbFUwbzJTa0ptYlhKNmRrbFhiSE54UVRSMlp6ZGtkME5KVmxWa2RqUTJNM2x3ZDJJNFpGZ3hja0pCTlZVdlVVdzNaVm94WTNSTFQyTmthRVZhWVdSdFduRnllVzAxUldvNFlrcFVUMXBMZEdreVNXWndVbXR3V21oTFRrNW1RMmx3WkRBNU5XbDFWM3BvVVhVaUxDSnRZV01pT2lKbU56UmlOMlJoTldReU9EQTVPVEZpTWpnNE56WmtOemMwT1dWaU9HWmxPR1ZoTWpabE1EZ3haakJoTVRjeE1UTTRaVGxtT1dObU16VXdZVFF6TjJGaUlpd2lkR0ZuSWpvaUluMD0=', 1756945174),
('Vc9muJdjdBEUgdigtxvZApH4ov0pSzfhckkcQxvz', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJaXRZVDJ4MmFrNXVhRlJqVkdVeVdXWkNTV1UwZGtFOVBTSXNJblpoYkhWbElqb2lkREJvV204emR6QTVUakZyZGxrclpuUm9VMHB2T1RoV1pTdFZXVzVUU1ZkeFUxUlNSMG93U2tGNlVHbHJlV1l4ZFc4d1RqSjJia3h5YVd3clUweDFjSFJoUW1wblNEbFNja3hOVW5wUWMzTTNORGR3WVc1MlpHMWxNREJUZDBaRWVHZ3ZaVzU2YVdKalozbDJSelZvT1ZweU4wNVVTWFV6Wm5ORVl6Vm9jWFE1TkZKWGNqRkxTVEJZZW1kdlVqVXZNVmc0UkZReFVWVlVjSFEzVVZkNVRIQlJUbUpHVVdObVJDdFVSR3h1U1hWVFdXcElUMXBPZEZCYVFraExZa3AyYTJodVVUbHBkMWxQTVc4NE1pOUtOVUZoVURjNFdVbDVlRGhVYm5kdGRrOUZXa3h4VG0xNU5EUXpia1F5VlVWWVZHZGlXbkpVWTBGRWNFczJlbmg2ZEZselJYRkRPVUpQYzFWelZIZDVabEpDWVVVeFJYVk9kQ3QzYVZSbk1VeFdTbVpVYkM5QlJGTTJlREozUjFKUmRXbEJZazFtZW1aWmNrcEpjM1pXV1dRaUxDSnRZV01pT2lJMlltWTNOalkwTm1RMk5UTmlZalUyT0dFd016RmlPRGsyTm1Rek1ERXpaR05qTnpNd016QTVNVFV6T0RJNE5UaGlZekpqTkRKak5qVmlaV1E1TXpVMElpd2lkR0ZuSWpvaUluMD0=', 1756938055),
('vccDSDvg6tZoeMsNe3Qo5SnDYAiVBuylM5pV2N7p', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbmQwTlZKUFdsQk1RUzgyWjJwNlQzZEphM1ZUUlVFOVBTSXNJblpoYkhWbElqb2llRFpXTlZKVUwyWTFXRTE0TjJ3MlpqZEpkMVpxWjNOamIwWktTRFY1ZUdaaGNqZG1iVmx1UjFOTWFsbG9TbU5KV1hkeE1VdFRXV2hyVEVGQ1VpOUdjR3hQYXlzM2EwdFhTa2RRUzJ4Nk1VZ3JhbmhqZVRObGRXbE9XSEo1YkhacWExWnZPV3BHWkVGdVprUmxkREl2Y0M4cloxbFpObkpEWkRRck9FdE9OVWxoZFVKT2IxaFRNU3RQUWxwVFZETTNWbUZETDFVMGRYZDRSMXBxTldZeVNrRnJkVms1Y1VNdk1XOXVlWHBKZFZkd05FTXhWMHQ0TjA1c1J5ODNaek5tUW5wMk9ISXhjM1o1WVdOQmVDOUthRFZ0UjBsV09Fa3liazU2VlU0NVdtVTBiMkZtUlUxdGJEZDJhRTk0YTBWWlNUZzNaMkpOUW5CRFp6ZHRPVzEzY2pKQkt6Z3ZiMUpDZWxSc09WRlhTV1JNT1hkUE1EaFFkWGw1Vm05Uk1rSnNUVWhuYkdSdmFGUnlOWE5yWW1OeE56RTJUR1J1VHpWVGFsTkhNMHB1T0U0aUxDSnRZV01pT2lJeE4yTTRZamczWW1Kak1UVmxaVGRpT1RjeE5qWXdaVFJsWVdZMU1tUTBaVGM0TURjd01ESXlOelF3TmpBd1ltRXhNak5tTm1OalpXTm1NV0V5WXpneElpd2lkR0ZuSWpvaUluMD0=', 1756941659),
('vOx4WoHBdjXRHxF1USssJYjJLAW2bTH371l0H1Hj', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJblJJYkc5bldXTkNaRTlUZUVoWGQwTlpWbU5pWTJjOVBTSXNJblpoYkhWbElqb2lPRW80VVcweVNrOVJiSFZUTm1VcmJEQjFSMkpEUTA0NWFtVjRha2hCZERaaWJVRk9hbVppYVRBMFRsbEhjV0UwUkVWR2FVZEdialUzZURreFRDdFliemRuUVdOcE1FNW9VbVEwVlhCVmMwdEJNVTFVWVdsdVpYZzVZM3BxY2sweVdrY3ZOREZTTVZaVGIxcDViMGh2VUhOcGNISndaelk1UTNseFZsQXpNeTh3UzNKS1VFaEhVRUZTTW1GMWJYWkxiSFoxUkRWVlJUUlNaWFZSYzNoTVNXSkZUVzVuY0RsS01rUjJSMWhoY2tRdllqRTFUblJDV1ZWUGRreG5XWGhLVmxNelMzbFJkR1JYZFZsUWNrazVPRTFOUWpSNk5TdEhZbGx3T0hGTFdraHRNMDF2YmpNMFNXcHZXR1EyY1U1QmIwVmpLMUpPWmtaM1RqZHhNRVJQUldzMlRVMVpSQ3R5TVZKT2MwZENVMlIzUkM5c01FRTlQU0lzSW0xaFl5STZJak15Wmpoak9ESXdaRGxsTUdJM09UWmxPR1UwT1dRME1ESTNPV015WldNd1pHSTVPV1U0TVRBelpEVmlNMlV4TVdWak0yRmhNbVF3WVRFNU5tTm1NV0VpTENKMFlXY2lPaUlpZlE9PQ==', 1756925208),
('vrJvYd1FfQEo1v2cDah0eNK5XJwSpbWLrhWSdHMV', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa0Z0VEhaTVFYZEtUR2xwTUZOaFUxUnZaamx6ZUZFOVBTSXNJblpoYkhWbElqb2llRXRrVjA4MWJtTmhMMmMzVVN0Q2RrWjNZV3RQTm5OaWJqSmhXVGc0Y0d0WE1VSjBkMFZ2UVZFNE4xZG5hMlpRUkVWbVVEQTVSVk5TZVhCSUwyaFJSVVV5Y1daaFZWRnNRM2xxT0M5SU1rTlVWRUl4VjNkSFIyVkpjM3BQT1hkWWEyVkZOM3BaZGxsc1NtNVViRXBPYjFSa1luTmhOVWszYW5kUlkxZFJWWFo2SzFWbVRYVTVkVEZ1ZUZWVlkyUjZjMEp0YW5aMmRHZHhWa2s0YlVwdWRtdEdTbTVSWkhOdUx6RTRNVVZCZVdoRGVrRldjVTAxWlRWUWRFeEtWVFpuV0UxaWJIVTRkVTVVY2toNldETnROWGRyWkM5Qk4xQjBTMmhFWkVFM00zVXhkWEZLTTBSWFZUaHpORXRXT1ZaRlJGZFVjalJRTlhReVpWQlZTR05GY0M4eWNHbGlOalIxUWxOS1ptOU1UMDR3YUZsSGFGRTlQU0lzSW0xaFl5STZJbVpsTldOa09UY3hOMkV6TUdOaFpqVXpaV1l3T1RZeE5qSmpNRFl4Tm1Zek1HWTVOak5rWWpWak1qZzJZVFk1TkRjMVltVm1NRGhtTnpKa09ETXhOMklpTENKMFlXY2lPaUlpZlE9PQ==', 1756933111),
('WqfcRIKsHvjTVUaKLnxu902AFxPhDV1S2YkTEcPG', NULL, '17.241.219.4', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.4 Safari/605.1.15 (Applebot/0.1; +http://www.apple.com/go/applebot)', 'ZXlKcGRpSTZJalZYY0U4NVRscE1UMEY0YUdSa09XeE5RalZxYVdjOVBTSXNJblpoYkhWbElqb2lXR3AwTldWeU5WcGxiVzlNTTI5R2ExTmFXVkpJTVhGbE9YQkhhamd3ZUUwclZFMWFVMnBOVDFsWVJsUTRibTFrVjIxdVIzbGtUa1JoUjFsRWJVaEdNbGRKV1RFNWMwZENOMnRvTTJKa2VXSm1SMGhKZERndldtWnZka2tyYUZCd1JsTjVkRXdyTUZoVGJuY3ZVR2RPVmpZMVZsWkNVVU50VXpsNGEyWnpiSE5XSzIxMlFrMVVTV2xNVkRSSVluTlFMMHhHWXpWRmIyUnBTMkZHZUU4NGEyWndTbXRTZDJZeVRqVkhlVWhHZEhrd1pHWlpSMDl4YlZGb1psWm1VME52VkdwclkwZHpkeTlMV1VnelpYRlFhbVZYYmt0alYwVm9WRWhsYzJWQ1VEWlRRbk5GYlZaeE5GUjZaRmQyWWpoV2FYaFdhRXAxUjBoRE4wNXlNbTlDTTBnNVNVOW1VRlEzTmxFd01uZFNVWHBSUmpod01Ea3JMMnhhV1Rsb2NpdDJPRGxHTWxGNE5YQldWM0J3WjFaS05VdGtjVXR0WTBVd1pFWjRRVkJWVlRKNlZFMTBWMmxMVkZwT1kyeDJjM1IwSzFwSFF6ZDNQVDBpTENKdFlXTWlPaUptWmpka01EazRNMlJrT0RJNE5UTmpOV1UyTVdSbU1qWmpOekUxWWpBME9EZGpNalF4Tm1GbFpqVTFObUppWmpnMU9UY3laalprWXpobFlUZG1ZbUV5SWl3aWRHRm5Jam9pSW4wPQ==', 1756935542),
('wTn93ueDQRk2TCk24a2S23t7UR7GdUWG31fchua2', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa3hTUWxwc1dGVjVUR2xOV0dsV1IxTnVXa1JsYldjOVBTSXNJblpoYkhWbElqb2lZelEwVjFOUVlVdE5XbWhzU2toNlEzRkplRmQzY2s1S2JUQlNNMnBETkV4aldsTTFTVkJ5UjBoNU5GZzFRV3R1TlVoTk5VMHhSRFZYVldGaE1FRkhZa0pGTjJ4bGRqUlFORzFFYkZSUVYyOUtVM2xVV2tzckt5OWtiR05PTjFNNGFWWnhiMWRoVkVkTFdUbHlPVkZrUkdZMVNrczVSRnAzWmpoV1luRTBhMHQwTjFseVpHVlFTVzFDUlRsMVowSlpOMWhqTjFKblRIRmhkSFJ3TUVabWF6UnZSMDAwVWsxWkswUnphR2hMYlc1SWJYSlFTMVZqVUdNeVJUUlhPV2xvVVZONWVsRk9XWFYzZFhCR05FWjNiazVrZGxvNWNFNUtRMlkyVVU0Mk9FZDBiV3c1UmxVM1RXaGlXVzVQZW5OYVRXTkpXSGhXWjFkUlJuSjRkbVpyVFdRM1RVVlFWQ3MyYkdSWlpYbGlLMWdyT1V4Vk9VUnRVMEpLVDNSUE4wdHhWMEpKU0ZaT1JtUnRjRGhwTDI1UlZuaGhWemQzVjJobmFYVlFjSEZ1UjNVaUxDSnRZV01pT2lJek1HRXdNVE15WVdOa01XSXlPRGd5WTJVNE56UmtOemMxTURaaU5qWmlOakJoWW1Wa1lUY3paREJqWldReFpURTJNRGN3T1RObU56RmpOalZqTWpKaklpd2lkR0ZuSWpvaUluMD0=', 1756930911),
('wuugbRB1y0ROXBylbcWu6hdlfGls7HqMtF4PnrSU', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbkZsTm5VMGFVZFhUbk5yWjFGTmFHRmlSMDlKZDNjOVBTSXNJblpoYkhWbElqb2lha296UjFweFNWTXhUV1pRWm5OblQxRTBNazlCTldjNFNpdHNWekZQVG5kalIyWXhhSEZDTDNwTFRsaHFUR2QwT1RWWk9YaHBWVE5NVUcxNlRtUkxRbVk1U3pJNVJGTktWbmg1TVRVNFVXcEhhRnBVUWl0d09VbHhZbTFJWlZCWmJWRmFNWGxqUzNKVlpsa3dSMHhqT1U1SWVUUm5kRlpZVm5aUVRXdFhWbWtyWmxKWVdDdDJkVzl5WWtwTFJrVTBhMWN3Ym1WVFNUVjFTbG8wY0dsMFNFSjVVVVowV2tkRE9Hc3daRTFNYUdsU2NYQlViRTEwUldKaGF6SmhRVUV5UzFneFptVTNUR3ROYUhab2FubERNbTVIZFhkQ2FtZGlOamRtVXpJMlNHNTZkVlpsT0RCdFJ5OXBjMDFNUW1aMU5YUnlTRTVMTVhCNlVVNURURlUzV1ZwMFdYaHhZMkpMZDJSNVpIVkJhVTlZVjBsQlRIQlpibGhIYWxOUVVEVmlhMlZ6YjJkMFIyZFpiVFYyYUZGaWNFeEZSR2hyT1RWalpHOVdhV2c0YXpjaUxDSnRZV01pT2lKaU1qQXdPRFprT1RCaVltUTJaak5rTTJNM05EWmtZekE1TkRJek56ZG1ZelkxWVRNNE4yWmxOMlZoTXpZek1XVTJNV0l3WkdSaFlqVTNZMlkwTURNeElpd2lkR0ZuSWpvaUluMD0=', 1756926466),
('XfLn6xHwPFjiwhkjb0h3anP8g1gZGd6DaxCZuEjP', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJamhCU2tWcWVXaEpUV3hRV0dFdmNYTnJRWE5sVUZFOVBTSXNJblpoYkhWbElqb2lhazVsUXpoamFEUTVaemhJWTJkSlRteG5VMDQ0VFRWRVdqQjNaV3hqYWtSNU1uUk5iRXhtV25CdVEyVXhaMGw2WkdsUlJVbHdWRzR5WW5Jd1lVVlZlRVJTVVZadVRGZHdVbmxrU0hSSWEwSnNNM0V3TjNsaVIxcEhRMnhYWlVWUGFHVkVVQ3M0ZEdOWWQxUlFWR1p3UjBzMVdVMDBWbFp4U21aS0x6azFRemxaSzBkTk9VbGFiRzlyZW05R1kwVk5Xa2RJUTJWNWJERldUMkpuUW13eE1HWk1WR2x4Y2psSFV6UldXQzl1TWt0UFUwVXlXVWR1VjBOak0yUkJVVVJxYjFnNE5uVkJZVEJIU0doTmNXaGxUaTltUXk5VGQwRm5iVWRKY0Zrck5GVlhXVk5UWWxrd04zSmFkM0EyTlZWVE1FdExSVzVSZDJNeWJHMWllVmh4Vm1wUmNVMVpSalZIYVdWTEwxSkNRV2hhYzBadWJrRTlQU0lzSW0xaFl5STZJakExTW1KaFlXRTJOMk16WTJZME56WTVOR0k0TVRObE56VmpZbUpqTTJGaFlqSXpZakk0WlRBeFpHSXdPR1UzTWpKbU5tUmtZVEZpWVRZNFpHSmlORGdpTENKMFlXY2lPaUlpZlE9PQ==', 1756927699),
('xrb7z2AKNbdFHUPYlFzwIl4SH5A2NZRDgWvtFoue', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbHBIYkhoNVRWcHBNVUZCTm1wRk0wRmpkVWxKWW5jOVBTSXNJblpoYkhWbElqb2llVzU1WTFNeWIzcG1TQ3M1V21aQk4zRnNZV1JuYm5KdGRqbENPVmNyTTBsSk4zSndOQ3RCWVZwbGN6UlBZUzlZZFVRMVdFTm9WRzU1TVVWa2JHUlVNemtyU1hsT1RsaHRjbWx2VjJOaWMyUjROVVJJY0d3emQyRkhhMU5MVWxGU1ZWWTVVSEZLVjJkRGNUVmthalZhVTJkM01FUTJkMlZQVGxOa1draDJNRVpDWjJkNFlsaFVUelZWY2pacVRVNUJhSEJqSzFKQ2JYUTJWSGxJY0haQ2VFUnZUREpaUjJwVVpuZ3ZOV3Q1Tm1oTFVtMXFUVUV4VDIwemRGWjFUVzl0VEdOWGFXSkRaRVpUZGt3Mk9WY3ZTRmhEWjBsU01uaHFWV01yYkZKNU1FSnRLM0J3UjNSMFUxVnBOMkZHUzA1UldsaFpjMlZpU25CdGJHRlROM3BDYTA4M0x6VnFSREJ5WkM4eE1uUkhURVk0T0RWQmRXOU9kRFJ6Y2xoTE0yTlJUbms0VFU1a1QwZDJWVkF4V2sxTFExQlZNbkk1Tm5oSVYzRkVSbXhxYzBnaUxDSnRZV01pT2lKbU16VTBZVFl4T1RVNU5qVXhNalExTldaa016TTRZamM1TURsaVlUbGpORFUzWXpobE16UmhOVEkzT1RrNFlUVmtOV0UxTkRaa1lqWXhNRFEzT1dGbElpd2lkR0ZuSWpvaUluMD0=', 1756925221),
('xyF9cxh3DgK264ZU0qot9OT7sVlgPly0IUWftDck', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbmxKV2s1NWVtYzVaWFJFY2s1RE5qUTBNVW8zZDFFOVBTSXNJblpoYkhWbElqb2laako2VGt0d2RqbFBjVFI2Y0dOaVJWRjBOVnBUTURjd1dtSXZhbHBMTTA0ck1HODBNa0pHY0hGTk9TdFJaUzlOU2pCaFlrdDNhaTlPVEhoUmIzcGtXa3RJUkZCb09XRnBMMUUyYVdob1puazViazFMWTIxSFJEUjFZMjh4ZDJRMVkxbDVhazFKUjBVNGRFeHdaa0ZPUTJOdWF5OVlWR0V6Tm5KQ2VXaHdkblV3V0ZwclUyWjRUVk0xVVVnM1VFY3JTVEIyUWs1bldHdHFXRE5hTVdGallUSTRORFoxWVZGTll6a3dlakZCVG1JM1RVbHFla2hEVldremFVVjJjMlptVlVjMVQxUk1NSFEzYTJ4cE9FdExhbUZ4Wml0Q1kxWlFRVEpwYlVac04wOURPRTQ1UjBsdmNFTldSWGxQUjJkVU1XNVNjR3gyYkZWUGRFcEZTalZUWkU5UldtbE1ZVFJITVc1YWN5dFlTbEZIZFhad2FtWlJTRTQ0YTJONVdtNDBVMjlVZEd0dE9XUndiV1ppT0ZsaFUxaFdaelpGSzFCcGRVbHBTSFJMV2xZaUxDSnRZV01pT2lKalkyWm1PR1E0TnpneU9UUmlNV1U0TURFMlkyRXlORFl4T0RnNFpqSmlaRFV5TURZeE1EbGpOR1ExWkRBNE9HTXhPV05qTVRCa1pqZG1aR0psTldJMklpd2lkR0ZuSWpvaUluMD0=', 1756943907),
('YB1VVvTHnMaBtvepeWkJ8Rholwp64g8zZyIPy8Db', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbk52WTFFdlVGaEVXbUpPWVRJeGFXNUpPU3RTT1ZFOVBTSXNJblpoYkhWbElqb2ljMU1yVkVNMmJqQjJSbWh6V0hRdmNVTlFiR1UwVFdSWlZWQTBRa3hTZFdkNVVUVnRZVFZOUm1sSmRWVjNlbVZTTm10aVMxWkJkMjVzTDNoUlVIUTFiR3RXUVRnMWQwZ3hVM0kxVjBwSmNHVlpaVVV3V2pRelRreFdTMFIxUVVwUVJHcDZaV3BDYkU5TFNraDVTMXB5ZDJaTVl5czBlVUpGWm5ORFIwZDZWWGxMZVZobVZXbEhURlJSZWxaRmVqRk9WVVJEY0NzclZVNVhla3A1U21aQlN6SnlZMWMzYTJSVk1EVXhObkl4WjFvM0syeHVZbU00V1dGUGQwUk1UMnhwYlU4d04xTm1VVmt5YmxKS1IxQXdibEJJUjNkWlMwSmxSMlZLVFRGYWVGSk9jbVJWUVhSaWExSTJTamN3U21SRlJXRlhiVGgwTW1SVlVEbHVOMGxqZFVOTk1tVTFNM2RtV200MGQyVktVVE56Wldwa05uYzlQU0lzSW0xaFl5STZJalZsTmpVeU1HUmxaakUxWWpNMk5tWTFPRGswTnpVMk1USXpNekkyWkdNME1UZzVObUUzTjJNM1pUUXpNekkzTkRZNVl6STBPVGcwTjJZeE1UYzNOak1pTENKMFlXY2lPaUlpZlE9PQ==', 1756927821),
('yh0aReioPPK4C4qrAuTLkmMnDf3G0KniixJ9dLue', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbHBZVTNOVlQwaHJaVzlRSzFCaGQwRkZhVzkxYm1jOVBTSXNJblpoYkhWbElqb2lVMU5vYjJWMGJrSldSRTVLWVZKS01taHZVblIzU3pKRlZVNURSbnAwYjFZNGRIUm9TbUZ2WW0xM056UnhNMklyZDJJdmJHcDFiWE5RUkdsdE9ETjVWR0ZQYkdNNVdXbFJRME5OY1ZSb01uVmtZbGhST0VOTlRrVlhXalJyT1hoMk5UZDRTbmRrWkhadlFtVkdWRzByUVV0MFlYRjJUWEJoV1ZaQ1Uzb3hkWFZhTjBSS1RTdGFUVGRZYkc0clVsSXpPVEZzWkRCcEwweGhUM0E1YzFwTFdUbFRSRlpGVlc5aFNuQnFXa3czY0V3NFFXWjRjeTlFY0hwMGVXNUJVMHRZUW5sd2MyNWFZamc0VXpNNFJuVlBibkJJTTFSa1VrMTBZM0F4ZFVOQk5YUk5iMEUyYlV4NGRreFZXWGR1ZW5WYVVEQkNWbGxETVhGVVIwVmplRkJ6ZFZGRFlWRjVlU3QzVkRjMWVIRXlTRnBDY0VaR1RVUjNjMGx3YjI1SWJHTnNhM0l2ZVhWNmRXVkNTbXhhUWs1SGRFOWtRVWxIWlRkM2RIVlZOV3hVTkdVaUxDSnRZV01pT2lJeE1qZGpNbUkzTkRWaE9UTmhNMll6TW1FMk4yVXlaR00xT0RJeE5tSmtOREkxTURkak5EWTBOR0ZpTmpaaE1EYzBNbVF5TkdSak5HWmlObUl5T1RGaElpd2lkR0ZuSWpvaUluMD0=', 1756929376),
('yhBndIdDYvpalrC540unbfU4xsgN23VDj6ETUEXr', NULL, '154.223.139.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/94.0.4606.61 Safari/537.36', 'ZXlKcGRpSTZJbVZMVGtjMVNGaDViM2wwY2xBMlprNVBTekJwVUdjOVBTSXNJblpoYkhWbElqb2lSVVozZVZwb2FFczNhMmxoZFdsQldUWTNhMXB6UkUxNVpUUmtlR28xVG5wbFowaGpOVUppT0NzelJFeDJOMWxFYUUxNWIxY3hiRlJNZDJkdGVYUklaVVZJTm0wMVpUQmFPRTVXTmtsVVZVSnlPVGhGTmxCemVXRjBORE14TmxZM1luRTRXa3hxY2s1bGFqVjRPWEUzYm5Sa09URnpRM2htZW5GSGVHVk9NU3QzUkZoaVRVRjZZMU5IYURWVE5qRkZTMkl6YzNSaGEwdENZbGxSYnk5Q1dqUlpjVVl2V1dSdFduTlNPRzlKZWxoWE5tUjNOVGRzTlRKUlNDOVJSblVyUmxaM1NVZzFOMUpQVlVsSWNVNUZlRXR4UjI5MmRYUnhaMFpMU1N0MlpIRmhNVnA0UkdneFIyWnJkbFJ0WjJSVlEweHlWMWMyWW04cmFURnBOa0ZFUWtsVlZVUkdSVFpPUVZwclJVdHliWFpwYzBaSGQwRTlQU0lzSW0xaFl5STZJbVF3T0dFek5EVmlORGN6WXpSbU9XTmxaRGMwT0daaVpEazNaR1ptWkRBd056QTBZVGxqWVRKaU9EQTRNRGRpT1dVME5EUmtOVGRqTVdabVl6UTVORGdpTENKMFlXY2lPaUlpZlE9PQ==', 1756945896),
('yuBy3XaKRORUsxcnoY7x8S6sEbpbPRzZfWXPlIHf', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJaTlMVmxvMWJHeEZiamhVSzAxellWSnFNalp2V1ZFOVBTSXNJblpoYkhWbElqb2lUbUZzZVhCeGREQTNUak5YVjI5elIwaFhiRFpoZGtnd2F5OW9WbFpMVURRNE5sbDJhV2hhVnpSRFpVOHJVVFp6VEV0emVEbHNjbTV4UWs1M1kxZFZlSFZtT0M4MFpHeExXR0ZEVFdWdVVuWmtjRTlLY1dRNU4zUnhka1owTlhsblltMUdOalpuT1dGWFVHUXhjV2hJTjFoQ1luVjBTbHBHU0hkRFpXdEhPV1pEVUZaUFJTOU9VWG8xU0dNelZtOUpURlpvYVVveVNrbHpRMnA2VmxsQlZHSjBLMGhWTjB4aU4yaHJURFZ3WlRKeU1GaEplVzAwYVVwRFVtZG1UblpuWWk5U2ExRjFWMk5ITVVFeWJHaEpiSEpGVEdjMFVsaExXRTVhVW5kVllVSlZiVkYzWjJ0RVNVWkZWMEpqVkdGaVFscFJSbGxWY21kd1FWQk9hbGw1UjNGNFpEaEtiR1JTUkhvM05taEVSa2x3WTBKQ1FYYzlQU0lzSW0xaFl5STZJbVppTVRJek5EQTBNRFpqTldZME5tSXlNbVZoTXpRNE1XSTNaakUxWVRFMk16UTVPRGs0WTJRMVlUTXhNbUpsTjJZM01UQTRPVFkzWkdVMU1XTmtOREFpTENKMFlXY2lPaUlpZlE9PQ==', 1756941685),
('z2al1qZgFDR2qNJBXHwJ2ScZnSzd60a7ZiI0xztN', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbWxuVGtWdWJ6RnZaVmRvWldRcmVWaFdVR3hIWldjOVBTSXNJblpoYkhWbElqb2lSMjFLWWxoUFQxVm1TQzlJVG01dGVVSjBOa2MwZVhWSVNFSnJjVmRzU0ZoTllWTmpZVFJGYVRSc1NYRkZWVEE1SzNGd09VRk9lVXR0U0Zob04yaFViR3hqUVU5bVNGTlBjVzB4UzJ0NWNXNTJjSGwyUzA5aGVUSjFabkpCYTNKSmFFSlFURFZyVERCTlRsbDVVWE14VjNCc2NEQnNWVTl5VTB0cFVDdGFaVVpsT0VaSFRsbEdLMDFtWkdJNFVsaE9VR2N6ZEdORVJ6WlZhak5IWlhOVmJqRXZUMmc0Y0V0YVFtaHphMFJQUnl0MFZuUkNWbUZrTUVVNFFWbE5NSEZhSzJ0eWFuWmtNM1JCYTA4eUsxTlpWWEZHS3pkMWExTktaa2h3Y0ZSUVQzRmxZekpZWVZaMVZ5OTFRMjFXYkhreVIxUmpNbXhIY0dwWGFrNU1aVUYwYW5sQlYyd3hNVFkyWkN0dFZqTkNTRWt4Y0dkdk9FVnVWVkp3VVdWeWRHeDBURmhGVEZvck5XNU1ibTltZGxsamJTOWxabGdyT1dkM1RHZE1RVE5CVFRraUxDSnRZV01pT2lJNE5qRTVObVJpTUdVeE9Ua3daV1ZoTVRVeE4yTXdNVEpsT1RRNU1EWmpZak01TTJGak5tSmtZMk0xT0RVME16WmtaV0ZpTXpNeU1qbGpaV0ptTlRCaElpd2lkR0ZuSWpvaUluMD0=', 1756935658),
('ZFOfvLlwAAyPCqUknaGmz8WD1gUfzyQS62n4AviB', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbXRtYlRaWWJISnNNM3BsWkVsMGFEWjVaVE5FU0ZFOVBTSXNJblpoYkhWbElqb2laMFUwTVRreU1VbzFTMHBuTTBST2NEazRkMnBCZFZSVVZVTkZPRnA0YzNSblZHTm9SSFpUTVZWVWJGaE1TSE15VjBJMGRVSkZWeXN3TjA1cWJIZ3ZTVmM1YkZCTVdUbGxMMnhCUjJOQ0szWXlPVzVTTVcwcldVbzVibmhVTDI5dk5UWlZVbTlqUW1WR0x6TjZaVGhXVmpsVGJHNVBjeXRhTUdaSFVpc3paUzlNU0hoUmREWXdVR3hMV0M5RlRrOTVhVXB5WlhCUWJXYzVNVTVVTWtSTU5YY3ZUalZCWlZKd1MxSTNOamQ0UVZvelprdDJSVXBxY1U5a1lWTnFaRzVGYkRSemNUWlpWRkp0UmtoM1VWaGlZMWQzWW14MVpqbERWSE5xT0Zka1JtOXZRa2szTld4dGRIWTNNbkp4YjNaTVkxZFdla2xGVGxCakwxZEhZblJVUlhGUFlqVktaeTlQVWpkUlZWTk5kRUUyVjFaMWFrRTlQU0lzSW0xaFl5STZJakF4TnpFM00yWXhNekZqWlRsa1ltTXpZemN5WVRKbE5HUTNZMkl3T0RWaE0yRmtOV0ptTmpZMU1EQXdaREkxWVdVek5UWm1Zek16Tnprd04yRTBPV1lpTENKMFlXY2lPaUlpZlE9PQ==', 1756936814),
('zjzZ2eHp50dmFzHoSRENsY96QwPeNuXABgHM4K07', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbUUxSzJocGVGUlZjbGxVVVdJMWNVRk9hbXR6VFdjOVBTSXNJblpoYkhWbElqb2lPRlIwWkdkSFVVeDJaRlJQUTJaRGRtSjFOMFZKYlZWWmRVRTRWWFFyZVdkdlJHSTBNMFEwYkhsdVdYcHFUMEZPU205V09ITkRUbkIzY1ZkWmVtdG9WMlpNVFZwWmVHZDBLelp1TUdWclkzVlJVa3hIY0VsVlMxRnRZWGhWV0haNkszRlVRbVZLV25CWWFraHhTMFZyTDNrNVRuSTFTVnB5VGxwbFowNUJOMUpTV1c1NlV6STNOVXBwUWxWUlRrUmFkRkoyVkhkU1oyeHNRamhJVlRGTGFVVk1kbVJhSzI5SWFUZDJibGNySzNWSGRURnFTSFkyZVRaNGIwOXVlbWxsT0VaME56QXpNbkozTTFSeEswMUJhblJFYmxSSGVuRktZMHBFZUZCNE5GcFpWbTlHZVZOeldHaE5aV1kxUzJoTlZHMVNTMjFoUjJKWFVYRXZTU3R5UTJ4R1NWazBjWFJwWWxBMFptcDVWME5UVUU5WmNtYzlQU0lzSW0xaFl5STZJall3TVRoaFkySmpObVExTURnNFltVXhOVGhrTnpSaU5qRXhNMk0zWVRCbVpXRXpPV0ZsT0Rkak1tTmpZakJqTTJZM04yVTBNVFJrTVRsbU5qTTJOekVpTENKMFlXY2lPaUlpZlE9PQ==', 1756940420),
('zMrGIoO9VC07MINtSy7WFD2aKAzrWByT5Jca5mb0', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbWRMZEVWelpYcFZSVFZpUjBJclJFVndVWEY0VEdjOVBTSXNJblpoYkhWbElqb2lURU13TkVob1VrMUpLME5tVkd0RlRHczVRa1ZKYUdWRVJWVnlOWEJPZEVaRlkxbHZiQ3RUUlhncmFuQTRaakpGVkc1Sk5VTXJTM2gxYkVjeVdIaFVZV0ZoT0dweFpUSTFVRzF3ZGxac1QxUnpaRmQ2VVRKMFpUaDJUa0Y2VVdkNVdsWlRabU5FWkV0Uk4yWTNUVkl5VUVSQlJrdzBaVU15YjJkeFZVVnFjMUJyZGpSMlVreFRObEUzV1ZCNUszTmtkM3BUVm1GWFREQkdSSGR4ZHpoV01uRmhjVzFsYjJjNWQxWkNTVzlKWlUxVlozQTNNalZMUVdOYVVIbGhOblpwUzNsbFRWaEJVVXc1TUVJeU9XSjNhMWRLZDA4MldtTnFWWFpVVWtjMVRrcEdiRTVwT0ZORVFrZExUVEpaYmpadFl6QnNPVXQ0YzJoNVF6QkhhRFExY1RVeWNURXpPV05pS3pCdlpHOVFXRFZ6YWtaVGRtaExVVVl3Y2xOclltOTRWelFyWjFKdE5sbE1UbFkyYUZsWVRVSXdlbWQzVGxKSGFIUnFjM05OVEdRaUxDSnRZV01pT2lKbU5tUmhZbU16TWpJNVlUUmhZakUzTnpJek9XVmtORFF5WldRd05UYzNPV05tT0RSaU1HWmpZVFJrTnpVeE5HSTVZV0l6WVRZMk9HUmlNVFE0WmpGbUlpd2lkR0ZuSWpvaUluMD0=', 1756945336),
('ZTvWNDTMokU6frUGAC3gwEVWDufYOdmQMjAxHdVZ', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJamRhWXpZeloyWmFVMEpWY21aT2NVSnJXa3B2VG1jOVBTSXNJblpoYkhWbElqb2lTVlZRZW5aRGRUZElOVEJEWlVwYVJrZFpOVU5GZUZKeGNsVmpTRlZoTVVOamVtZHNkV2g0Vm05dFJrZDZTMmRtV1RGVVlYSndLMmh1SzI1VldqUlJhbFYzVXpaVVQyWnFiMnhhV2tkMk5FdFFUbmswVGxSQ01GSnpSa2RaUlVwMVRWZHVMMnRQYTBkNVNpODFOVTlSYTBSbFl6ZzFWakJSTkRablpqRTRTVU50UW5JNVVVeGhibmhzY2l0dmJVUm1iME5CZUN0a2RtODRNWGxwZVZVdlozRnJSREl5YVVOWVZFdHljRXRrVXpGSGMwTXdha1pIWm1OWmFrZFpSSE5TZERZclUxbFBhM1l6VnlzeGJsQnhUM2xLVm1WbFNTdElhak5SVkU1UFZHUm9aM1UwVVRGeGFVMTNURzFOUkd4eloxQkJlVkZuTDIxSFVsQnFUVlZ1ZVZaVVRFUTFTQ3Q0Um5KUmNGRTJhR1F3ZEZSWmJHYzlQU0lzSW0xaFl5STZJbUU0WkRNek9HSmpOR0kxWVRjd01tTmpPVEZoT0dGbE5HUmtOMk0zTURJeE5tWTJZbVJrT0RReU5qRTNNekV5T1dKa1lXVTVOV0UyTXpnNE5UbGhaalVpTENKMFlXY2lPaUlpZlE9PQ==', 1756930857),
('ZugsflyILnovpHyuXvRISfrgHLnwDioOSdZXkfdn', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbk5NVEdwR1JIUXZkRmxUTDFkQ1RuQm1UR1JITTBFOVBTSXNJblpoYkhWbElqb2ljRTE1VVhGUFdWVjBTalJUUW1NeE9FeFpkREpxTWtaaWJEUmpUV2hJZGtsSWNrMUZiVWw0VVRZM2JVeFdhMElyZFRjM2JtcDNhazQzTURGaVpXbGhVa05IVWpWNlYyVkxVbk5pZWxkblptOUplbTlCSzIwd1VUQlFhVVIyVlRaQldtODJVbEk1Tldac1FtUTRMeXMwTXpGUlIyWTBSbm8xUzB4TFNtRkxiVWRZVlRoRWNtd3pXa2R3YTJaSGRVUTNlRTV1ZGxNck9YaDRkRVY2TWpKRk4xa3ZNMFlyTDBNeFJsUjFSbGRMTlVWeWJGVTViV05oWjA1QmFVdHRUSE5qYzNObGJFVlFkV3RaVERSUWFIWnJVbTFuV0UxWU9VSmtVR3hTVTBWRFdsUjNjWGwwYkVad1JUSk9hMGhzVFhsalJFVm5RbTlFVkVWVldFNDNSbkpOZWl0NGVERjBkMGhpWkRCNU4wczNZMFZrTVRSRFpHYzlQU0lzSW0xaFl5STZJbU13TUdJM1pqTTBOREl4TlRVeE5tWXhZelExTm1JelpUQXdZakUyTW1WbFpETTROVEU1WWpCa1lUZzRPR1F5WkRrd05URTRZMlF3WXpRNE9ETTJabVFpTENKMFlXY2lPaUlpZlE9PQ==', 1756942854);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `button_text` varchar(255) NOT NULL,
  `button_url` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `background_color` varchar(255) NOT NULL DEFAULT '#f59e0b',
  `text_color` varchar(255) NOT NULL DEFAULT '#ffffff',
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `description`, `button_text`, `button_url`, `image`, `background_color`, `text_color`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Nikmatin diskon pengguna baru', 'Dapatkan diskon khusus untuk pengguna baru', 'Belanja Sekarang', '/products', 'sliders/K2r1cmkEPfLdvcxDUbjIVslThy1MdBAzreWffo2o.jpg', '#f59e0b', '#ffffff', 4, 1, '2025-08-28 14:22:33', '2025-09-02 01:20:29'),
(2, 'Flash Sale', 'Berbagai produk dengan harga terbaik', 'Lihat Promo', '/promo', 'sliders/TPeMoTzzKwRkvDgDhJfa2U7KiIdTeauuaaU64Jhb.jpg', '#ef4444', '#ffffff', 2, 1, '2025-08-28 14:22:33', '2025-09-02 01:20:42'),
(3, 'Gratis Ongkir', 'Gratis ongkir untuk pembelian minimal Rp 100.000', 'Mulai Belanja', '/products', 'sliders/EFoeVALrSCdEkhxHzILeak3dsWvcO6aACtDOFA6P.jpg', '#10b981', '#ffffff', 3, 1, '2025-08-28 14:22:33', '2025-09-02 01:20:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `store_couriers`
--

CREATE TABLE `store_couriers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `base_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `price_per_kg` decimal(10,2) NOT NULL DEFAULT 0.00,
  `min_weight` decimal(8,2) NOT NULL DEFAULT 0.00,
  `max_weight` decimal(8,2) NOT NULL DEFAULT 100.00,
  `estimated_days` varchar(255) NOT NULL DEFAULT '2-3',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `logo` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `avatar`, `is_admin`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', NULL, NULL, 0, '2025-08-28 14:18:07', '$2y$12$0EEEYNUszacRopXObFFCNeuoxL8yGKL7yP5/iTVJqilm/vIKQv7wu', 'GDYG13WwxB', '2025-08-28 14:18:08', '2025-08-28 14:18:08'),
(3, 'Admin', 'admin@toko.com', NULL, NULL, 1, NULL, '$2y$12$xvzDjvbGiGlS/PNslXIPu.HlbYvZCflb1ODg7zb6Q3wDpDfhBQyvm', 'ZG9IJ7xVx9pPU1l9DiDSeKxpBpYBw3lJJOcSv16BE1ZT9ABiIZEVtcNPJx98', '2025-08-28 14:20:57', '2025-08-28 14:20:57');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `bank_accounts`
--
ALTER TABLE `bank_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`),
  ADD KEY `blogs_author_id_foreign` (`author_id`),
  ADD KEY `blogs_category_id_foreign` (`category_id`),
  ADD KEY `blogs_status_published_at_index` (`status`,`published_at`),
  ADD KEY `blogs_is_featured_published_at_index` (`is_featured`,`published_at`),
  ADD KEY `blogs_slug_index` (`slug`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carts_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indeks untuk tabel `digital_downloads`
--
ALTER TABLE `digital_downloads`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `digital_downloads_download_token_unique` (`download_token`),
  ADD KEY `digital_downloads_user_id_foreign` (`user_id`),
  ADD KEY `digital_downloads_product_id_foreign` (`product_id`),
  ADD KEY `digital_downloads_order_id_foreign` (`order_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `flash_sales`
--
ALTER TABLE `flash_sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `flash_sales_product_id_foreign` (`product_id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indeks untuk tabel `product_field_templates`
--
ALTER TABLE `product_field_templates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_field_templates_category_id_foreign` (`category_id`);

--
-- Indeks untuk tabel `product_likes`
--
ALTER TABLE `product_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_likes_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `product_likes_product_id_foreign` (`product_id`);

--
-- Indeks untuk tabel `promos`
--
ALTER TABLE `promos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `promos_code_unique` (`code`);

--
-- Indeks untuk tabel `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ratings_user_id_order_id_unique` (`user_id`,`order_id`),
  ADD KEY `ratings_order_id_foreign` (`order_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `store_couriers`
--
ALTER TABLE `store_couriers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `store_couriers_code_unique` (`code`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `bank_accounts`
--
ALTER TABLE `bank_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `digital_downloads`
--
ALTER TABLE `digital_downloads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `flash_sales`
--
ALTER TABLE `flash_sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `product_field_templates`
--
ALTER TABLE `product_field_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `product_likes`
--
ALTER TABLE `product_likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `promos`
--
ALTER TABLE `promos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `store_couriers`
--
ALTER TABLE `store_couriers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blogs_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `digital_downloads`
--
ALTER TABLE `digital_downloads`
  ADD CONSTRAINT `digital_downloads_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `digital_downloads_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `digital_downloads_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `flash_sales`
--
ALTER TABLE `flash_sales`
  ADD CONSTRAINT `flash_sales_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `product_field_templates`
--
ALTER TABLE `product_field_templates`
  ADD CONSTRAINT `product_field_templates_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `product_likes`
--
ALTER TABLE `product_likes`
  ADD CONSTRAINT `product_likes_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
