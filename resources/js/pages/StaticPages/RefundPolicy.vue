<script setup lang="ts">
import PolicyPage, { type PolicySection } from '@/components/PolicyPage.vue';

const props = defineProps<{
    contact?: { whatsapp?: string | null; email?: string | null; address?: string | null; hours?: string | null };
    unpaidHours: { bank_transfer: number; midtrans: number };
}>();

const sections: PolicySection[] = [
    {
        id: 'ketentuan-umum',
        title: 'Ketentuan Umum',
        html: `<p>Sebagian besar produk kami dicetak khusus sesuai desain, ukuran, dan teks pesanan Anda. Karena itu, pesanan yang sudah masuk produksi tidak dapat dibatalkan atau dikembalikan hanya karena berubah pikiran.</p><p>Kami tetap bertanggung jawab penuh bila hasil cetak tidak sesuai pesanan atau rusak karena kesalahan kami. Kebijakan ini menjelaskan kapan dan bagaimana Anda bisa mengajukan cetak ulang atau pengembalian dana.</p>`,
    },
    {
        id: 'pembatalan',
        title: 'Pembatalan Pesanan',
        html: `<ul><li><strong>Belum dibayar:</strong> tidak perlu melakukan apa pun. Pesanan transfer manual batal otomatis setelah ${props.unpaidHours.bank_transfer} jam, dan pesanan Virtual Account/QRIS setelah ${props.unpaidHours.midtrans} jam.</li><li><strong>Sudah dibayar, belum diproduksi:</strong> hubungi kami lewat WhatsApp dengan nomor pesanan. Dana dikembalikan penuh.</li><li><strong>Sudah diproduksi:</strong> pesanan tidak dapat dibatalkan karena bahan dan tinta sudah terpakai untuk desain Anda.</li></ul>`,
    },
    {
        id: 'kelayakan',
        title: 'Keluhan yang Dapat Diajukan',
        html: `<p>Anda dapat mengajukan cetak ulang atau pengembalian dana bila:</p><ul><li>Produk, bahan, atau ukuran berbeda dari yang tertulis di pesanan.</li><li>Hasil cetak cacat karena produksi, misalnya tinta luntur, garis, belang, atau potongan miring.</li><li>Jumlah barang kurang dari pesanan.</li><li>Barang rusak saat pengiriman.</li><li>Pesanan sudah dibayar tetapi tidak dapat kami produksi atau kirim.</li></ul>`,
    },
    {
        id: 'pengecualian',
        title: 'Yang Tidak Termasuk',
        html: `<ul><li>Salah ketik, salah nama, atau salah tanggal pada desain yang sudah Anda kirim atau setujui.</li><li>Gambar pecah atau buram karena file dari Anda beresolusi rendah, setelah kami beri tahu sebelum produksi.</li><li>Perbedaan warna yang wajar antara layar dan hasil cetak, atau selisih ukuran kecil akibat proses potong.</li><li>Keterlambatan atau kegagalan kirim karena alamat atau nomor penerima yang Anda isi salah atau tidak dapat dihubungi.</li><li>Berubah pikiran setelah pesanan diproduksi.</li><li>Produk digital yang sudah diunduh, kecuali filenya rusak dan tidak dapat kami gantikan.</li></ul>`,
    },
    {
        id: 'cara-mengajukan',
        title: 'Cara Mengajukan Keluhan',
        html: `<ol><li>Hubungi kami lewat WhatsApp paling lambat <strong>2 × 24 jam</strong> setelah pesanan Anda terima.</li><li>Sertakan nomor pesanan, penjelasan singkat masalahnya, serta foto yang jelas. Untuk barang rusak atau kurang, sertakan juga video saat paket dibuka.</li><li>Simpan barang dan kemasannya sampai keluhan selesai diproses.</li></ol>`,
    },
    {
        id: 'penyelesaian',
        title: 'Bentuk Penyelesaian',
        html: `<p>Setelah keluhan kami nyatakan valid, Anda dapat memilih:</p><ul><li><strong>Cetak ulang</strong> tanpa biaya untuk barang yang bermasalah, atau</li><li><strong>Pengembalian dana</strong> sebagian atau penuh, sesuai jumlah barang yang bermasalah.</li></ul><p>Bila barang perlu dikirim kembali kepada kami, ongkos kirimnya kami tanggung untuk keluhan yang disebabkan oleh kesalahan kami.</p>`,
    },
    {
        id: 'durasi',
        title: 'Lama Proses',
        html: `<ul><li>Pemeriksaan keluhan: 1–2 hari kerja setelah data lengkap kami terima.</li><li>Pengembalian dana: paling lama 7 hari kerja setelah disetujui, ditransfer ke rekening atas nama pemesan yang Anda berikan.</li><li>Cetak ulang: mengikuti waktu produksi normal produk tersebut, lalu dikirim ulang ke alamat Anda.</li></ul>`,
    },
    {
        id: 'sengketa',
        title: 'Penyelesaian Perselisihan',
        html: `<p>Jika Anda tidak setuju dengan hasil pemeriksaan kami, hubungi kami kembali agar dapat dicari jalan keluar bersama. Perselisihan yang tidak selesai secara musyawarah mengikuti bagian Hukum yang Berlaku di <a href="/syarat-ketentuan">Syarat &amp; Ketentuan</a>.</p>`,
    },
    {
        id: 'perubahan',
        title: 'Perubahan Kebijakan',
        html: `<p>Kebijakan ini dapat diperbarui sewaktu-waktu. Pesanan yang sudah dibuat mengikuti kebijakan yang berlaku saat pesanan dibuat.</p>`,
    },
];
</script>

<template>
    <PolicyPage
        title="Kebijakan Refund"
        seo-title="Kebijakan Refund, Pembatalan & Cetak Ulang"
        description="Kebijakan refund Daeng Digital Printing Makassar: pembatalan pesanan, keluhan hasil cetak, cetak ulang gratis, syarat pengajuan, dan lama pengembalian dana."
        intro="Halaman ini menjelaskan kapan pesanan bisa dibatalkan, keluhan apa yang bisa diajukan, dan bagaimana kami mengganti atau mengembalikan dana Anda."
        path="/kebijakan-refund"
        updated="2026-12-16"
        :sections="sections"
        :contact="contact"
    />
</template>
