# Perbaikan Redirect Autentikasi

## Masalah
Saat user customer mendaftar atau login, sistem mencoba redirect ke route `dashboard` yang hanya tersedia untuk admin, menyebabkan error:
```
Route [dashboard] not defined.
```

## Solusi
Mengubah semua redirect untuk user customer dari `dashboard` ke `home` (halaman utama).

## File yang Diperbaiki

### 1. Controllers Auth
- `app/Http/Controllers/Auth/RegisteredUserController.php` - Redirect setelah registrasi
- `app/Http/Controllers/Auth/AuthenticatedSessionController.php` - Redirect setelah login
- `app/Http/Controllers/Auth/VerifyEmailController.php` - Redirect setelah verifikasi email
- `app/Http/Controllers/Auth/EmailVerificationPromptController.php` - Redirect untuk user yang sudah verifikasi
- `app/Http/Controllers/Auth/EmailVerificationNotificationController.php` - Redirect setelah kirim notifikasi verifikasi
- `app/Http/Controllers/Auth/ConfirmablePasswordController.php` - Redirect setelah konfirmasi password

### 2. Tests
- `tests/Feature/Auth/RegistrationTest.php` - Test assertion untuk registrasi
- `tests/Feature/Auth/AuthenticationTest.php` - Test assertion untuk login
- `tests/Feature/Auth/EmailVerificationTest.php` - Test assertion untuk verifikasi email

## Perubahan yang Dilakukan

### Sebelum:
```php
return to_route('dashboard');
return redirect()->intended(route('dashboard', absolute: false));
```

### Sesudah:
```php
return to_route('home');
return redirect()->intended(route('home', absolute: false));
```

## Logika Redirect

### User Customer (is_admin = false)
- Setelah registrasi → `home`
- Setelah login → `home`
- Setelah verifikasi email → `home`
- Setelah konfirmasi password → `home`

### User Admin (is_admin = true)
- Setelah login → `admin.dashboard` (tidak berubah)

## Route yang Digunakan

- `home` → `Route::get('/', [HomeController::class, 'index'])->name('home');`
- `admin.dashboard` → `Route::get('/', [DashboardController::class, 'index'])->name('dashboard');` (di routes/admin.php)

## Testing
Semua test autentikasi telah diperbarui untuk menggunakan route `home` sebagai assertion redirect.


