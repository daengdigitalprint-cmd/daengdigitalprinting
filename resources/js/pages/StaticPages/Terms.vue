<script setup lang="ts">
import PolicyPage, { type PolicySection } from '@/components/PolicyPage.vue';

const props = defineProps<{
    contact?: { whatsapp?: string | null; email?: string | null; address?: string | null; hours?: string | null };
    unpaidHours: { bank_transfer: number; midtrans: number };
}>();

const sections: PolicySection[] = [
    {
        id: 'penerimaan',
        title: 'Penerimaan Ketentuan',
        html: `<p>Syarat &amp; Ketentuan ini berlaku untuk setiap kunjungan dan pemesanan di situs Daeng Digital Printing. Dengan membuat akun, memesan sebagai tamu, atau melakukan pembayaran, Anda dianggap telah membaca dan menyetujui ketentuan ini, termasuk <a href="/privacy-policy">Kebijakan Privasi</a> dan <a href="/kebijakan-refund">Kebijakan Refund</a>.</p><p>Jika Anda tidak setuju dengan sebagian atau seluruh ketentuan, mohon tidak melanjutkan pemesanan.</p>`,
    },
    {
        id: 'layanan',
        title: 'Layanan Kami',
        html: `<p>Daeng Digital Printing adalah usaha percetakan digital di Makassar. Kami melayani cetak spanduk, banner, X-banner, stiker, brosur, kalender, kartu nama, dan media promosi lain, serta menjual produk digital seperti template desain.</p><p>Foto, ukuran, bahan, dan harga setiap produk tercantum di halaman produk. Jika ada perbedaan antara foto dan keterangan tertulis, keterangan tertulis yang berlaku.</p>`,
    },
    {
        id: 'akun',
        title: 'Akun dan Pemesanan Tamu',
        html: `<ul><li>Anda dapat memesan dengan akun atau sebagai tamu tanpa mendaftar.</li><li>Pastikan nama, nomor WhatsApp, email, dan alamat yang Anda isi benar dan aktif. Kami memakai data ini untuk konfirmasi desain, pembayaran, dan pengiriman.</li><li>Anda bertanggung jawab menjaga kerahasiaan kata sandi akun dan atas semua aktivitas yang terjadi melalui akun Anda.</li></ul>`,
    },
    {
        id: 'pemesanan',
        title: 'Pemesanan dan Konfirmasi',
        html: `<p>Pesanan dianggap sah setelah Anda menekan tombol <strong>Buat Pesanan</strong> dan menerima nomor pesanan. Kami dapat menghubungi Anda lewat WhatsApp untuk memastikan desain, ukuran, atau jumlah sebelum produksi.</p><p>Kami berhak menolak atau membatalkan pesanan, dengan pengembalian dana penuh bila sudah dibayar, apabila stok bahan tidak tersedia, terjadi kesalahan harga yang jelas, atau isi desain melanggar ketentuan pada bagian berikutnya.</p>`,
    },
    {
        id: 'file-desain',
        title: 'File Desain dan Hak Cipta',
        html: `<ul><li>Anda menjamin bahwa file, foto, logo, dan teks yang dikirim untuk dicetak adalah milik Anda atau sudah mendapat izin pemiliknya.</li><li>Kami tidak mencetak materi yang melanggar hukum Indonesia, mengandung unsur SARA, pornografi, ujaran kebencian, atau melanggar hak cipta dan merek pihak lain.</li><li>Periksa kembali ejaan, nama, tanggal, dan nomor telepon pada desain. Desain yang sudah Anda setujui dicetak sesuai apa adanya.</li><li>Desain yang dibuat oleh tim kami untuk pesanan Anda boleh Anda gunakan untuk keperluan Anda. Template di katalog kami tetap menjadi hak kami dan tidak boleh dijual ulang sebagai file.</li></ul>`,
    },
    {
        id: 'hasil-cetak',
        title: 'Warna, Ukuran, dan Hasil Cetak',
        html: `<ul><li>Warna di layar ponsel atau komputer bisa berbeda dengan hasil cetak karena perbedaan layar, bahan, dan tinta. Perbedaan warna yang wajar bukan termasuk cacat produksi.</li><li>Untuk cetak ukuran besar seperti spanduk dan banner, selisih ukuran kecil akibat proses potong dan finishing termasuk wajar.</li><li>File beresolusi rendah dapat menghasilkan cetakan yang pecah atau buram. Kami akan memberi tahu bila menemukan hal ini sebelum produksi.</li></ul>`,
    },
    {
        id: 'harga-pembayaran',
        title: 'Harga dan Pembayaran',
        html: `<ul><li>Semua harga dalam Rupiah (IDR). Total yang harus dibayar, termasuk ongkos kirim dan potongan voucher, tampil di halaman checkout sebelum Anda membuat pesanan.</li><li>Pembayaran dapat dilakukan melalui Virtual Account bank dan QRIS yang diproses oleh Midtrans, atau transfer manual ke rekening resmi atas nama toko yang tertera di halaman pembayaran.</li><li>Pesanan dengan transfer manual yang belum dibayar dalam <strong>${props.unpaidHours.bank_transfer} jam</strong>, dan pesanan Virtual Account/QRIS yang belum dibayar dalam <strong>${props.unpaidHours.midtrans} jam</strong>, dibatalkan otomatis.</li><li>Kami tidak pernah meminta pembayaran ke rekening pribadi atau melalui pesan dari nomor selain nomor WhatsApp resmi kami.</li></ul>`,
    },
    {
        id: 'produksi-pengiriman',
        title: 'Produksi dan Pengiriman',
        html: `<p>Produksi dimulai setelah pembayaran diterima dan desain disetujui. Estimasi waktu produksi tercantum di halaman produk atau kami sampaikan lewat WhatsApp.</p><p>Pesanan dapat dikirim dengan kurir toko untuk area Makassar, diambil sendiri di toko, atau dikirim melalui jasa ekspedisi ke seluruh Indonesia. Estimasi waktu kirim berasal dari ekspedisi dan dapat berubah. Rincian lengkap ada di halaman <a href="/shipping-info">Informasi Pengiriman</a>.</p>`,
    },
    {
        id: 'produk-digital',
        title: 'Produk Digital',
        html: `<p>Produk digital (misalnya template desain) dapat diunduh setelah pembayaran terkonfirmasi, sesuai batas unduhan dan masa berlaku yang tertulis di halaman produk. File hanya untuk penggunaan pembeli dan tidak boleh dibagikan atau dijual kembali.</p>`,
    },
    {
        id: 'pembatalan',
        title: 'Pembatalan dan Pengembalian Dana',
        html: `<p>Ketentuan pembatalan pesanan, keluhan hasil cetak, cetak ulang, dan pengembalian dana dijelaskan di <a href="/kebijakan-refund">Kebijakan Refund</a>.</p>`,
    },
    {
        id: 'tanggung-jawab',
        title: 'Batasan Tanggung Jawab',
        html: `<p>Tanggung jawab kami atas suatu pesanan paling besar sebesar nilai pesanan tersebut. Kami tidak bertanggung jawab atas kerugian tidak langsung, misalnya acara yang tertunda karena keterlambatan ekspedisi atau keadaan di luar kendali kami seperti bencana alam, gangguan listrik, dan gangguan jaringan.</p>`,
    },
    {
        id: 'hukum',
        title: 'Hukum yang Berlaku',
        html: `<p>Ketentuan ini tunduk pada hukum Republik Indonesia. Setiap perselisihan akan kami selesaikan lebih dulu secara musyawarah. Jika tidak tercapai kesepakatan, perselisihan diselesaikan melalui jalur hukum yang berlaku di wilayah Kota Makassar.</p>`,
    },
    {
        id: 'perubahan',
        title: 'Perubahan Ketentuan',
        html: `<p>Kami dapat memperbarui ketentuan ini sewaktu-waktu. Tanggal pembaruan terakhir tercantum di bagian atas halaman. Pesanan yang sudah dibuat tetap mengikuti ketentuan yang berlaku saat pesanan dibuat.</p>`,
    },
    {
        id: 'kontak',
        title: 'Kontak Kami',
        html: `<p>Pertanyaan tentang ketentuan ini dapat dikirim lewat WhatsApp atau email yang tercantum di bawah halaman ini.</p>`,
    },
];
</script>

<template>
    <PolicyPage
        title="Syarat & Ketentuan"
        seo-title="Syarat & Ketentuan Pemesanan Cetak"
        description="Syarat & ketentuan pemesanan di Daeng Digital Printing Makassar: file desain, warna dan ukuran cetak, pembayaran, produksi, pengiriman, dan produk digital."
        intro="Ketentuan ini menjelaskan hak dan kewajiban Anda serta Daeng Digital Printing saat memesan jasa cetak dan produk di situs ini."
        path="/syarat-ketentuan"
        updated="2026-12-16"
        :sections="sections"
        :contact="contact"
    />
</template>
