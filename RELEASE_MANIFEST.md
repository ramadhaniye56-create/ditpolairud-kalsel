# Release Manifest - Website Ditpolairud Polda Kalsel

## Versi

- Versi dokumen: 1.0
- Status: Siap UAT / Pra-Produksi
- Tanggal: 28 November 2026

## Komponen Selesai

- Website company profile responsif
- Berita publik dan detail berita
- Digital portofolio dan detail portofolio
- Modul PPID dan pencarian dokumen
- Pencarian berita dan portofolio
- CMS berita, portofolio, galeri, dokumen, dan pengguna
- Hak akses berbasis role
- Audit log dan login throttling
- Security headers, robots.txt, dan sitemap.xml
- Backup dan deployment scripts

## Akun dan Kredensial

Akun awal:
- Email: admin@ditpolairud.go.id
- Password: UbahPasswordSegera

Akun tersebut wajib diganti sebelum penyetoran production.

## Lingkungan

- PHP: 8.4.28
- Laravel: 12
- Database lokal: SQLite
- Database production target: MySQL
- Preview: http://127.0.0.1:8085

## Berkas Utama

- laravel/
- laravel/deploy.ps1
- laravel/backup.ps1
- laravel/.env.production.example
- laravel/UAT.md
- laravel/README.md

## Tindakan Sebelum Domain Resmi Aktif

1. Konfirmasi nama domain dan SSL.
2. Masukkan konfigurasi MySQL production.
3. Ganti APP_KEY, password admin, dan secret environment.
4. Unggah aset foto, logo, dan identitas pejabat resmi.
5. Jalankan UAT bersama Ditpolairud Polda Kalimantan Selatan.
6. Konfigurasikan backup harian dan monitoring uptime.
