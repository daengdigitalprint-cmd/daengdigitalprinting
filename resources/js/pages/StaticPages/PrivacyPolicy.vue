<script setup lang="ts">
import PolicyPage, { type PolicySection } from '@/components/PolicyPage.vue';

defineProps<{
    contact?: { whatsapp?: string | null; email?: string | null; address?: string | null; hours?: string | null };
}>();

const sections: PolicySection[] = [
    {
        id: 'ruang-lingkup',
        title: 'Ruang Lingkup',
        html: `<p>Kebijakan ini menjelaskan data pribadi apa yang dikumpulkan Daeng Digital Printing saat Anda mengunjungi situs dan memesan, untuk apa data itu digunakan, dan bagaimana kami melindunginya, sesuai Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.</p>`,
    },
    {
        id: 'data-dikumpulkan',
        title: 'Data yang Kami Kumpulkan',
        html: `<h3>Data yang Anda berikan</h3><ul><li>Nama, nomor WhatsApp/telepon, dan email.</li><li>Alamat pengiriman, termasuk kecamatan dan kelurahan untuk menghitung ongkos kirim.</li><li>Isi pesanan, catatan pesanan, bukti transfer bila Anda mengirimkannya, dan file desain yang Anda kirim kepada kami lewat WhatsApp atau email.</li><li>Data akun (bila mendaftar): email dan kata sandi yang kami simpan dalam bentuk terenkripsi (hash).</li></ul><h3>Data yang tercatat otomatis</h3><ul><li>Alamat IP, jenis peramban, dan waktu akses untuk keamanan dan pencatatan kesalahan.</li><li>Cookie sesi untuk menjaga keranjang belanja dan status login.</li></ul><p>Kami <strong>tidak menyimpan</strong> nomor kartu atau data rekening Anda. Pembayaran Virtual Account dan QRIS diproses langsung oleh Midtrans.</p>`,
    },
    {
        id: 'penggunaan',
        title: 'Cara Kami Menggunakan Data',
        html: `<ul><li>Memproses pesanan, memeriksa desain, dan mengonfirmasi pembayaran.</li><li>Menghitung ongkos kirim dan mengirim pesanan.</li><li>Menghubungi Anda tentang status pesanan atau bila ada kendala produksi.</li><li>Menangani keluhan, cetak ulang, dan pengembalian dana.</li><li>Menjaga keamanan situs dan mencegah penipuan.</li></ul><p>Kami tidak mengirim promosi lewat WhatsApp atau email tanpa persetujuan Anda.</p>`,
    },
    {
        id: 'pihak-ketiga',
        title: 'Pihak yang Menerima Data',
        html: `<p>Kami <strong>tidak menjual</strong> data pribadi Anda. Data hanya kami bagikan seperlunya kepada:</p><ul><li><strong>Midtrans</strong>, untuk memproses pembayaran Virtual Account dan QRIS.</li><li><strong>Kurir toko dan jasa ekspedisi</strong> (misalnya JNE, J&amp;T, SiCepat), berupa nama, nomor telepon, dan alamat penerima untuk pengiriman.</li><li><strong>Layanan cek ongkir</strong>, yang hanya menerima kode wilayah dan berat paket, tanpa nama atau nomor telepon.</li><li><strong>Penyedia server</strong> tempat situs dan data kami disimpan.</li><li>Instansi berwenang bila diwajibkan oleh hukum.</li></ul>`,
    },
    {
        id: 'cookie',
        title: 'Cookie',
        html: `<p>Kami memakai cookie yang diperlukan agar situs berfungsi: sesi login, keranjang belanja, dan perlindungan formulir (CSRF). Anda dapat menghapus atau memblokir cookie di pengaturan peramban, tetapi fitur keranjang dan login mungkin tidak berjalan.</p>`,
    },
    {
        id: 'keamanan',
        title: 'Keamanan Data',
        html: `<ul><li>Seluruh halaman dilayani melalui koneksi terenkripsi (HTTPS).</li><li>Kata sandi disimpan dalam bentuk hash dan tidak dapat dibaca oleh siapa pun, termasuk admin.</li><li>Akses ke data pesanan hanya diberikan kepada admin yang menangani pesanan.</li></ul><p>Tidak ada sistem yang sepenuhnya kebal. Bila terjadi kebocoran data yang berdampak pada Anda, kami akan memberi tahu sesuai ketentuan hukum yang berlaku.</p>`,
    },
    {
        id: 'penyimpanan',
        title: 'Lama Penyimpanan',
        html: `<p>Data pesanan kami simpan selama diperlukan untuk layanan purnajual dan pencatatan transaksi sesuai kewajiban hukum. Data akun disimpan selama akun aktif. Anda dapat meminta penghapusan data yang tidak lagi wajib kami simpan.</p>`,
    },
    {
        id: 'hak-anda',
        title: 'Hak Anda',
        html: `<p>Sesuai UU Pelindungan Data Pribadi, Anda berhak:</p><ul><li>Meminta salinan data pribadi Anda yang kami simpan.</li><li>Memperbaiki data yang salah. Sebagian data dapat diubah sendiri di halaman Akun.</li><li>Meminta penghapusan data atau akun.</li><li>Menarik persetujuan untuk pemrosesan yang berdasarkan persetujuan.</li></ul><p>Ajukan permintaan lewat WhatsApp atau email di bawah. Kami menanggapinya paling lambat 3 × 24 jam, dan dapat meminta verifikasi identitas lebih dulu.</p>`,
    },
    {
        id: 'anak',
        title: 'Data Anak',
        html: `<p>Layanan kami ditujukan untuk pengguna dewasa. Anak di bawah 17 tahun sebaiknya memesan dengan pendampingan orang tua atau wali.</p>`,
    },
    {
        id: 'perubahan',
        title: 'Perubahan Kebijakan',
        html: `<p>Kami dapat memperbarui kebijakan ini sewaktu-waktu. Perubahan penting akan kami tampilkan di halaman ini beserta tanggal pembaruannya.</p>`,
    },
];
</script>

<template>
    <PolicyPage
        title="Kebijakan Privasi"
        seo-title="Kebijakan Privasi & Perlindungan Data"
        description="Kebijakan privasi Daeng Digital Printing Makassar: data yang kami kumpulkan saat Anda memesan, cara kami memakai dan melindunginya, dan hak Anda sesuai UU PDP."
        intro="Kami hanya meminta data yang diperlukan untuk mencetak dan mengirim pesanan Anda. Halaman ini menjelaskan bagaimana data tersebut digunakan dan dilindungi."
        path="/privacy-policy"
        updated="2026-12-16"
        :sections="sections"
        :contact="contact"
    />
</template>
