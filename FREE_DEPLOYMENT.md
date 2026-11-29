# Deployment Gratis

## Pilihan 1: GitHub Pages — gratis tanpa kartu

1. Buat repository GitHub dan unggah folder proyek.
2. Aktifkan Settings → Pages → Source: GitHub Actions.
3. Push ke branch `main`.
4. Situs statis tersedia melalui URL `https://USERNAME.github.io/REPOSITORY/`.

Catatan: versi ini menampilkan company profile statis dan demo CMS. Form login Laravel tidak berjalan pada GitHub Pages.

## Pilihan 2: Render Free — Laravel + SQLite

1. Buat akun gratis di Render.
2. Pilih New → Blueprint dan hubungkan repository GitHub.
3. Render membaca `render.yaml` dan membangun folder `laravel` menggunakan Docker.
4. Gunakan URL HTTPS yang diberikan Render.

Database SQLite bersifat ephemeral pada paket gratis. Untuk konten permanen, gunakan MySQL eksternal berlapis gratis atau migrasi ke paket berbayar setelah UAT.

## Pilihan 3: Vercel — situs statis

1. Impor repository GitHub ke Vercel.
2. Gunakan direktori root repository, tanpa build command dan tanpa framework preset.
3. Deploy. Vercel menyajikan `index.html` dan halaman statis lainnya.

Konfigurasi `vercel.json` menerapkan header keamanan. Berkas `.vercelignore` mengecualikan aplikasi Laravel, sehingga login dan CMS backend tidak berjalan pada deployment ini; `admin.html` hanya demo frontend.

## Jalankan Lokal

```powershell
cd C:\Users\Lenovo\Documents\pkl\laravel
C:\tools\php84\php.exe -S 127.0.0.1:8085 -t public
```

Akun demo:
- admin@ditpolairud.go.id
- UbahPasswordSegera
