# Instruksi Perbaikan Error Ziggy di Hosting

## Masalah yang Ditemukan

Berdasarkan error yang terjadi di hosting `https://daengdigitalprinting.com`, ada beberapa masalah:

1. **Error JavaScript**: `Cannot read properties of undefined (reading 'startsWith')` - ✅ **SUDAH DIPERBAIKI**
2. **Error JavaScript**: `Cannot read properties of undefined (reading 'auth')` - ✅ **SUDAH DIPERBAIKI**  
3. **Error JavaScript**: `ReferenceError: route is not defined` - ✅ **SUDAH DIPERBAIKI**
4. **CORS Error**: Aplikasi mencoba mengakses `https://toko.test` dari domain production
5. **Network Error**: Route tidak bisa diakses karena URL yang salah

## Solusi yang Sudah Diterapkan

### 1. Perbaikan AdminLayout.vue ✅
- Menambahkan null check untuk `page.url` di fungsi `isActive`
- Menambahkan null check untuk `page.props.auth` di computed properties
- Menambahkan loading state untuk memastikan Ziggy sudah di-load

### 2. Perbaikan ZiggyLoader.vue ✅
- Memperbaiki loading Ziggy routes dengan fallback yang lebih baik
- Menambahkan dummy route function untuk mencegah error
- Menggunakan type assertion yang tepat untuk TypeScript

## Langkah-langkah Perbaikan di Hosting

### Langkah 1: Update Environment Variables
Pastikan file `.env` di hosting memiliki konfigurasi yang benar:

```bash
APP_ENV=production
APP_URL=https://daengdigitalprinting.com
APP_DEBUG=false
```

### Langkah 2: Clear Laravel Caches
Jalankan perintah berikut di terminal hosting:

```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan view:clear
```

### Langkah 3: Regenerate Ziggy Routes
Jalankan perintah untuk regenerate Ziggy routes:

```bash
php artisan ziggy:generate
```

### Langkah 4: Alternative - Manual Fix
Jika command `ziggy:generate` tidak tersedia, gunakan script `regenerate_ziggy.php`:

```bash
php regenerate_ziggy.php
```

Script ini akan:
- Clear semua cache Laravel
- Set environment variables yang benar
- Generate Ziggy routes dengan URL production
- Buat file `public/ziggy.js` yang benar

### Langkah 5: Rebuild Assets (Jika Diperlukan)
Jika menggunakan Vite/Laravel Mix:

```bash
npm run build
# atau
npm run build:production
```

## Verifikasi Perbaikan

Setelah melakukan langkah-langkah di atas:

1. **Check Console Browser**: Tidak ada error JavaScript
2. **Check Network Tab**: Request ke route admin berhasil
3. **Test Edit Banner**: Bisa mengakses halaman edit banner
4. **Check Ziggy Routes**: File `public/ziggy.js` menggunakan URL production

## Troubleshooting

### Jika Masih Ada Error:

1. **Check File ziggy.js**:
   - Pastikan URL di file `public/ziggy.js` adalah `https://daengdigitalprinting.com`
   - Bukan `https://toko.test`

2. **Check Laravel Logs**:
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. **Check File Permissions**:
   ```bash
   chmod -R 755 storage/
   chmod -R 755 bootstrap/cache/
   ```

4. **Restart Web Server**:
   ```bash
   sudo systemctl restart apache2
   # atau
   sudo systemctl restart nginx
   ```

## File yang Telah Diperbaiki

1. `resources/js/layouts/AdminLayout.vue` - ✅ Fixed
2. `resources/js/components/ZiggyLoader.vue` - ✅ Fixed  
3. `config/ziggy.php` - ✅ Created
4. `regenerate_ziggy.php` - ✅ Created

## Kesimpulan

Masalah utama adalah konfigurasi URL yang masih menggunakan development URL (`toko.test`) di production. Setelah mengupdate environment variables dan regenerate Ziggy routes, aplikasi seharusnya berfungsi normal di hosting.

Jika masih ada masalah, pastikan semua cache sudah di-clear dan web server sudah di-restart.
