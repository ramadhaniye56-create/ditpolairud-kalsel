# Laravel Backend Ditpolairud

Fondasi backend Laravel 12 untuk website dan CMS Ditpolairud Polda Kalimantan Selatan.

## Isi

- Migration: pengguna, role, sesi, kategori, berita, portofolio, media, dokumen, dan audit log
- Model Eloquent untuk seluruh entitas konten
- Middleware role untuk lima jenis hak akses
- Controller CRUD berita, media, dokumen, dan pengguna
- Seeder administrator dan kategori awal
- Konfigurasi environment untuk MySQL

## Instalasi

1. Jalankan `laravel/setup.ps1` untuk menyiapkan PHP dan Composer.
2. Buat database MySQL bernama `ditpolairud_kalsel`.
3. Salin `.env.example` menjadi `.env` dan sesuaikan kredensial.
4. Jalankan `& C:\tools\php84\php.exe artisan migrate --seed`.
5. Jalankan `& C:\tools\php84\php.exe artisan serve`.

## Status Implementasi

Backend Laravel 12 telah terpasang, migration dijalankan, seeder dijalankan, dan Pint formatting telah diterapkan.

## Menjalankan

```powershell
cd C:\Users\Lenovo\Documents\pkl\laravel
C:\tools\php84\php.exe -S 127.0.0.1:8082 -t public
```

Akses:

- Website: http://127.0.0.1:8082
- Login CMS: http://127.0.0.1:8082/login

Akun awal:
- Email: admin@ditpolairud.go.id
- Password: UbahPasswordSegera

Wajib mengganti password sebelum penggunaan produksi.

## Checklist Produksi

1. Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL=https://domain-resmi.go.id`.
2. Konfigurasikan MySQL dan jalankan `php artisan migrate --seed --force`.
3. Jalankan `php artisan optimize`, `storage:link`, dan `view:cache`.
4. Ganti akun administrator awal sebelum UAT.
5. Aktifkan HTTPS, backup database harian, dan monitoring uptime.
6. Batasi pengunggahan, gunakan Object Storage bila tersedia, dan aktifkan WAF/firewall.

## Pengujian

```powershell
php artisan migrate:fresh --seed --env=testing
php vendor/bin/pint --test
php vendor/bin/phpunit
php artisan route:list
```

## Backup

Cadangkan database, folder `storage/app/public`, dan file `.env` secara terpisah. Simpan backup terenkripsi dan uji pemulihan secara berkala.
