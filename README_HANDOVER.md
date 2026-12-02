# Panduan Serah Terima — Firnas Tech School

Dokumen ini merangkum cara menjalankan, merilis, dan mengelola website profil sekolah serta sistem SPMB Firnas Tech School.

## 1. Ringkasan teknis

- **Backend dan halaman publik:** PHP 8.3+ dan Laravel 13. Halaman publik dirender dengan Blade agar konten utama dapat dibaca mesin pencari.
- **Interaksi:** React 19 dipasang sebagai komponen interaktif melalui Vite; halaman yang tidak membutuhkan interaksi tetap dirender di server.
- **CSS:** Tailwind CSS 4.
- **Database:** MySQL/MariaDB direkomendasikan untuk hosting produksi. SQLite dapat digunakan untuk pengembangan lokal.
- **Autentikasi:** Laravel Session Auth untuk admin internal; tidak ada pendaftaran akun publik untuk siswa, orang tua, atau guru.
- **Media:** Foto berita, galeri, dan logo menggunakan Laravel public storage. Atur disk cloud seperti S3 bila hosting tidak menyediakan penyimpanan persisten.

## 2. Struktur data

| Tabel | Penggunaan dan kolom utama |
| --- | --- |
| `users` | Akun admin Laravel; memuat nama, email, password terenkripsi, dan role. Seeder awal membuat/memperbarui satu admin dari konfigurasi `ADMIN_*`. |
| `school_profiles` | Konten profil tunggal: `about`, `vision`, `mission`, `curriculum`, `logo_path`, serta JSON `education_programs`, `contact_info`, dan `spmb_info`. |
| `posts` | Berita: `title`, `slug` unik, `category`, `content`, `thumbnail`, `is_published`, `published_at`, dan timestamps. |
| `galleries` | Dokumentasi foto: `title`, `category`, `image_path`, `caption`, dan timestamps. |
| `registrations` | Pendaftar SPMB: kode unik, jenjang, identitas dan data siswa, orang tua/wali, kontak, alamat, sekolah sebelumnya, status, catatan admin, dan timestamps. `student_identifier` bersifat opsional. |

Nilai `education_level` yang didukung adalah `Preschool`, `SD`, `SMP`, dan `SMA`. Status pendaftaran: `pending`, `verified`, atau `rejected`. Struktur database versi terbaru ada di `database/migrations`; gunakan migrasi untuk setiap perubahan skema dan hindari perubahan manual pada database produksi.

## 3. Menjalankan secara lokal

Pastikan PHP, Composer, Node.js, dan npm sudah terpasang.

1. Pasang dependency PHP dan JavaScript:

   ```powershell
   composer install
   npm install
   ```

2. Siapkan konfigurasi:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

   Atur `DB_*`, `APP_URL`, serta `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` di `.env`. Password admin minimal 8 karakter; gunakan password yang lebih panjang dan unik. Jangan menyimpan `.env` atau kredensial di repository.

3. Jalankan migrasi dan buat akun admin:

   ```powershell
   php artisan migrate --seed
   ```

4. Siapkan tautan media dan kompilasi aset:

   ```powershell
   php artisan storage:link
   npm run build
   ```

5. Jalankan aplikasi:

   ```powershell
   php artisan serve
   ```

   Buka halaman publik di alamat lokal Laravel dan login admin melalui `/admin/login`.

Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah. Untuk verifikasi proyek, gunakan `php artisan test --compact` dan `npm run build`.

## 4. Deploy ke hosting

1. Siapkan PHP yang kompatibel dengan `composer.json`, Composer, Node.js/npm untuk proses build, database MySQL/MariaDB, HTTPS, dan storage yang persisten.
2. Atur environment produksi di panel hosting atau secret manager: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` HTTPS, `APP_KEY` unik, koneksi database produksi, dan kredensial admin. Jangan menyalin `.env` lokal ke repository atau membagikannya.
3. Pasang dependency dan buat build:

   ```sh
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```

4. Arahkan document root web server ke folder `public/`, bukan root repository. Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis oleh proses PHP.
5. Jalankan migrasi tanpa menghapus data, buat akun admin, dan buat symbolic link storage:

   ```sh
   php artisan migrate --force
   php artisan db:seed --class=AdminSeeder --force
   php artisan storage:link
   ```

   `AdminSeeder` menggunakan `updateOrCreate`; menjalankannya kembali memperbarui detail akun sesuai konfigurasi `ADMIN_*`. Jangan gunakan `migrate:fresh` atau menghapus database produksi.
6. Setelah konfigurasi environment berubah, jalankan:

   ```sh
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

7. Pastikan HTTPS aktif, backup database dan media, serta uji halaman publik, formulir SPMB, login admin, upload media, dan perubahan status pendaftar setelah rilis. Untuk server yang merilis ulang aplikasi, simpan `storage/app/public` di volume persisten atau pindahkan disk `public` ke object storage.

## 5. Panduan Dashboard Admin

1. Buka `/admin/login`, lalu masuk menggunakan email dan password admin yang diberikan secara aman oleh pengelola teknis.
2. **Dashboard Ringkasan** menampilkan statistik pendaftar dan konten.
3. **Data Pendaftar SPMB** menyediakan pencarian, filter jenjang/status, rincian biodata, perubahan status, catatan admin, dan ekspor CSV. Verifikasi data sebelum mengubah status.
4. **Kelola Berita**: buat atau edit judul, kategori, konten teks, thumbnail, tanggal publikasi (waktu WIB), dan status draft/publish. Berita draft atau terjadwal tidak tampil di halaman publik sebelum waktunya. Mengganti thumbnail atau menghapus berita juga membersihkan file lama yang dikelola aplikasi.
5. **Kelola Galeri**: isi judul, kategori, keterangan, lalu unggah JPG, PNG, atau WebP maksimal 2 MB. Foto dapat dihapus dari halaman yang sama. Tidak ada kompresi otomatis; kecilkan ukuran foto sebelum unggah bila perlu.
6. **Pengaturan Konten Sekolah** memiliki tab Profil Sekolah, Program & Kurikulum, dan Informasi SPMB. Perubahan disimpan melalui tombol **Simpan pengaturan**. Logo baru mengganti logo sebelumnya. Alur, persyaratan, dan jadwal SPMB diisi satu item per baris.
7. Gunakan **Logout** setelah selesai. Semua halaman dan aksi `/admin/*` dilindungi autentikasi sesi Laravel dan form web memakai perlindungan CSRF.

Konten berita dirender sebagai teks biasa yang di-escape, bukan HTML. Gunakan baris baru untuk memisahkan paragraf.

## 6. Titik integrasi API dan sistem akademik

- Formulir publik mengirim pendaftaran ke `POST /api/pendaftaran` dengan CSRF Laravel. Respons sukses `201` berisi kode pendaftaran, nama siswa, jenjang, dan status.
- Endpoint admin tersedia di bawah `/admin/api/pendaftaran`: `GET` untuk daftar dan detail, `GET .../export` untuk CSV, serta `PATCH /admin/api/pendaftaran/{registration}` untuk perubahan status/catatan. Endpoint ini memerlukan sesi admin.
- `registrations.registration_code` adalah pengenal pendaftaran unik yang cocok dipakai sebagai referensi eksternal. `student_identifier` opsional dapat menyimpan NIK/NISN, tetapi jangan menjadikannya kunci utama integrasi.
- Untuk integrasi akademik di masa depan, buat API versi baru yang terautentikasi untuk sistem-ke-sistem, tetapkan kontrak payload dan pemetaan ID siswa, lakukan sinkronisasi idempoten, dan catat kegagalan/retry. Jangan memberikan akses database langsung atau kredensial admin website ke sistem lain.
- Tambahkan migration dan tes kompatibilitas sebelum menambah tabel akademik seperti siswa, wali, kelas, atau tahun ajaran. Tentukan sumber data utama dan aturan persetujuan terlebih dahulu agar pembaruan tidak menimpa data yang dikelola staf.

