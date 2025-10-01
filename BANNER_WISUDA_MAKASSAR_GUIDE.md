# Banner Wisuda Makassar - Panduan Implementasi

## Deskripsi
Halaman khusus untuk layanan banner wisuda Makassar dengan fitur template pilihan, harga, dan integrasi WhatsApp.

## URL
- **Route**: `/banner-wisuda-makassar`
- **File**: `resources/js/pages/BannerWisudaMakassar.vue`

## Fitur Utama

### 1. SEO Optimization
- **Title**: "Banner Wisuda Makassar Murah & Unik - Template Terbaik"
- **Meta Description**: Optimized untuk kata kunci target
- **Keywords**: banner wisuda makassar, banner wisuda makassar murah, banner makassar unik
- **Open Graph**: Meta tags untuk social media sharing

### 2. Template Selection
6 template banner wisuda dengan variasi:
- **Template Elegant Gold** - Rp 150.000 (Premium)
- **Template Modern Blue** - Rp 120.000 (Populer)
- **Template Classic White** - Rp 100.000 (Ekonomis)
- **Template Gradient Purple** - Rp 180.000 (Premium)
- **Template Minimalist** - Rp 110.000 (Populer)
- **Template Luxury Black** - Rp 200.000 (Luxury)

### 3. Fitur Template
Setiap template menampilkan:
- Gambar preview
- Nama dan deskripsi
- Harga dengan format Rupiah
- Ukuran banner
- Kategori (Premium/Populer/Ekonomis/Luxury)
- Fitur-fitur yang disediakan
- Tombol "Pesan Sekarang" yang mengarah ke WhatsApp

### 4. Integrasi WhatsApp
- Tombol pesan untuk setiap template
- Tombol kontak umum di bagian bawah
- Pesan otomatis dengan detail template yang dipilih
- Nomor WhatsApp: `6281234567890` (perlu disesuaikan)

### 5. Konten SEO
- Heading H1 dengan kata kunci utama
- Deskripsi yang menjelaskan layanan
- Section "Mengapa Memilih Kami" dengan 3 poin utama:
  - Kualitas Premium
  - Harga Terjangkau
  - Pengerjaan Cepat
- Call-to-action yang kuat

## Struktur File

### Gambar Template
```
public/images/banner-wisuda/
├── template-1.jpg (Elegant Gold)
├── template-2.jpg (Modern Blue)
├── template-3.jpg (Classic White)
├── template-4.jpg (Gradient Purple)
├── template-5.jpg (Minimalist)
├── template-6.jpg (Luxury Black)
└── README.md
```

### Spesifikasi Gambar
- Format: JPG
- Resolusi: Minimal 800x600px
- Ukuran file: Maksimal 2MB per gambar
- Rasio aspek: 5:3 (sesuai dengan ukuran banner 100x60cm)

## Navigasi
Halaman telah ditambahkan ke navigasi utama di sidebar dengan:
- **Title**: "Banner Wisuda Makassar"
- **Icon**: Image (lucide-vue-next)
- **Position**: Setelah Dashboard, sebelum Flash Sale

## Sitemap
Halaman telah ditambahkan ke sitemap dengan:
- **Priority**: 0.8 (tinggi)
- **Change Frequency**: Weekly
- **Last Modified**: Auto-updated

## Customization

### Mengubah Nomor WhatsApp
Edit di file `BannerWisudaMakassar.vue`:
```javascript
const whatsappUrl = `https://wa.me/6281234567890?text=${encodeURIComponent(message)}`
```

### Menambah Template Baru
1. Upload gambar ke `public/images/banner-wisuda/`
2. Tambahkan objek baru ke array `templates` di `BannerWisudaMakassar.vue`
3. Sesuaikan nama file dengan yang didefinisikan

### Mengubah Harga
Edit property `price` pada setiap template di array `templates`

## Testing
1. Akses `/banner-wisuda-makassar`
2. Verifikasi semua template tampil dengan benar
3. Test tombol WhatsApp untuk setiap template
4. Verifikasi SEO meta tags di browser
5. Test responsive design di mobile

## Maintenance
- Update gambar template secara berkala
- Monitor performa halaman di Google Search Console
- Update harga sesuai kebutuhan bisnis
- Backup gambar template sebelum update
