# 🏥 MediSync Apotek

Aplikasi apotek online (customer-facing shop + admin panel) dibangun dengan **Laravel** (REST API) sebagai backend, dan halaman customer/admin sebagai frontend yang terhubung ke API tersebut lewat `fetch()`.

Fitur yang sudah berfungsi penuh (bukan mockup):

**Sisi Customer** (`/` atau `/shop`)
- Register & login (token berbasis Laravel Sanctum)
- Katalog obat + kategori dari database, pencarian & filter kategori
- Keranjang belanja tersimpan di server
- Checkout → membuat transaksi asli, otomatis mengurangi stok, hitung pajak 10%
- Upload resep dokter (untuk obat golongan keras)
- Artikel edukasi kesehatan
- Profil akun

**Sisi Admin** (`/admin`)
- Login admin (token terpisah dari customer)
- CRUD obat (tambah/edit/hapus, termasuk upload foto obat)
- Kelola transaksi (lihat daftar, update status pesanan)
- Verifikasi resep (approve/reject)
- Kelola artikel edukasi
- Dashboard statistik (total pendapatan, stok menipis, obat terlaris, dsb — data asli dari database)

## 🧱 Tech Stack

- **Backend:** Laravel 12, Laravel Sanctum (auth token)
- **Database:** SQLite secara default (portabel, tidak perlu setup server DB) — bisa diganti ke MySQL/PostgreSQL lewat `.env`
- **Frontend:** Blade view + vanilla JavaScript (`fetch` API), tanpa build step

## 🚀 Instalasi & Menjalankan Secara Lokal

Prasyarat: PHP 8.2+, Composer.

```bash
# 1. Clone repo
git clone <url-repo-kamu>
cd apotek

# 2. Install dependency PHP
composer install

# 3. Salin file environment
cp .env.example .env
php artisan key:generate

# 4. Siapkan database SQLite
touch database/database.sqlite
php artisan migrate --seed

# 5. Jalankan server
php artisan serve
```

Buka `http://127.0.0.1:8000` untuk halaman customer, dan `http://127.0.0.1:8000/admin` untuk panel admin.

> Semua langkah di atas juga bisa dijalankan otomatis dengan `composer run setup`.

### 🔑 Akun Demo (hasil seeder)

Data obat & kategori di seeder ini **persis** dari database asli kamu (`apotek_final`): kategori Tablet/Kapsul/Sirup/Salep/Vitamin/Antibiotik, dan obat Bodrex + Amoxicillin 500mg.

Tabel `admin` dan `customer` di file SQL asli kamu masih kosong (belum ada akun), jadi saya tambahkan 1 akun masing-masing supaya bisa langsung dites — silakan hapus/ganti lewat database kapan saja:

| Peran    | ID / Email                  | Password      |
|----------|------------------------------|---------------|
| Admin    | `A0001`                      | `admin123`    |
| Customer | `customer@apotek.test`       | `customer123` |

### 🐬 Pakai MySQL (seperti setup phpMyAdmin/XAMPP kamu)

Secara default project ini pakai SQLite (tanpa setup apa pun). Kalau kamu mau tetap pakai MySQL persis seperti database `apotek_final` di phpMyAdmin kamu:

1. Buat database kosong bernama `apotek_final` di MySQL (lewat phpMyAdmin atau `CREATE DATABASE apotek_final;`).
2. **Jangan** import file `.sql` lama secara langsung — struktur tabel `admin`/`customer` di sana kolom `password`-nya cuma `varchar(20)`, terlalu pendek untuk password yang di-hash Laravel (hasilnya 60 karakter, jadi akan terpotong dan login gagal terus). Biarkan Laravel yang membuat tabelnya lewat migration (sudah saya perbaiki panjang kolomnya, sisanya identik).
3. Edit `.env`, ganti bagian database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=apotek_final
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Jalankan `php artisan migrate --seed` — ini akan membuat semua tabel (identik dengan punya kamu, plus tabel `personal_access_tokens` untuk sistem login) dan mengisi data kategori & obat yang sama seperti file SQL kamu.

## 📁 Struktur Penting

```
app/Http/Controllers/API/   → seluruh REST API (Obat, Kategori, Keranjang, Transaksi, Resep, Edukasi, Admin*)
app/Models/                 → satu file per model (Obat, Kategori, Customer, Admin, Keranjang, Transaksi, dst)
database/migrations/        → skema tabel
database/seeders/           → data awal (kategori, admin, obat, customer, edukasi)
resources/views/shop.blade.php   → halaman customer
resources/views/admin.blade.php  → panel admin
routes/api.php               → semua endpoint /api/*
routes/web.php                → hanya 2 halaman: shop & admin
```

## 🔌 Ringkasan Endpoint API

Publik (tanpa login):
- `GET /api/obat`, `GET /api/obat/{id}`, `GET /api/obat/{id}/foto`
- `GET /api/kategori`
- `GET /api/edukasi`, `GET /api/edukasi/{id}`

Customer (butuh token, header `Authorization: Bearer <token>`):
- `POST /api/customer/register`, `POST /api/customer/login`, `POST /api/customer/logout`
- `GET/PUT /api/customer/profile`
- `GET/POST/PUT/DELETE /api/keranjang`
- `POST /api/transaksi/checkout`, `GET /api/transaksi`
- `POST /api/resep`, `GET /api/resep`

Admin (butuh token admin):
- `POST /api/admin/login`, `POST /api/admin/logout`
- `POST/PUT/DELETE /api/admin/obat/{id}`
- `GET /api/admin/transaksi`, `PUT /api/admin/transaksi/{id}`
- `GET /api/admin/resep`, `POST /api/admin/resep/{id}/verifikasi`
- `POST/PUT/DELETE /api/admin/edukasi/{id}`
- `GET /api/admin/statistik`

## 📤 Publish ke GitHub

Repo ini belum terhubung ke GitHub mana pun — kamu yang push dari akunmu sendiri:

```bash
cd apotek
git init                                   # kalau belum ada .git
git add .
git commit -m "Initial commit: MediSync Apotek"

# Buat repo baru KOSONG di github.com (jangan centang "Add README"),
# lalu ganti URL di bawah ini dengan URL repo kamu:
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
git push -u origin main
```

Repo publik di GitHub berarti **kode sumbernya** bisa diakses semua orang (untuk dilihat/di-clone) — itu bukan hal yang sama dengan situs yang bisa diakses lewat browser. Untuk itu, project perlu di-*deploy* (lihat bagian selanjutnya).

## 🌐 Deploy Supaya Bisa Diakses Publik (Live di Internet)

**Penting:** Netlify **tidak bisa** menjalankan aplikasi ini. Netlify dirancang untuk situs statis/JAMstack (HTML/CSS/JS murni atau frontend seperti React/Next.js) — bukan untuk backend PHP dengan database seperti Laravel. Kalau MediSync Apotek di-deploy ke Netlify, halaman akan tampil tapi seluruh fitur API (login, keranjang, checkout, dll) tidak akan berfungsi karena Netlify tidak menjalankan PHP.

Pilihan hosting yang cocok untuk Laravel:

1. **Railway** atau **Render** — paling mudah untuk pemula, mendukung PHP + database, ada free/trial tier, deploy langsung dari repo GitHub.
2. **Laravel Cloud** / **Laravel Forge** — dikelola langsung oleh tim Laravel, cocok untuk produksi.
3. **Hosting shared PHP** (Niagahoster, Hostinger, dll) — asal mendukung PHP 8.2+ dan Composer, umum dipakai di Indonesia untuk project skripsi/portofolio.
4. **VPS** (DigitalOcean, dsb) — paling fleksibel, tapi butuh setup manual (Nginx/Apache, PHP-FPM, database server).

Langkah umum di semua platform tersebut kurang lebih sama:
1. Hubungkan platform ke repo GitHub kamu.
2. Set environment variable sesuai `.env.example` (terutama `APP_KEY`, `DB_CONNECTION`, dan kredensial database kalau pakai MySQL/PostgreSQL — kalau tetap pakai SQLite, cukup pastikan foldernya writable).
3. Jalankan `composer install --no-dev --optimize-autoloader` lalu `php artisan migrate --seed --force` saat deploy pertama.
4. Arahkan document root ke folder `public/`.

## ⚠️ Catatan & Batasan

- Modul **Distributor / Pembelian Obat (stok masuk)** sudah punya API lengkap (`/api/admin/distributor`, `/api/admin/pembelian`) tapi belum ada tampilan UI-nya di panel admin — bisa dikembangkan lebih lanjut kalau dibutuhkan.
- Halaman detail transaksi & detail obat versi "kartu besar" di admin panel masih tampilan contoh (belum ditarik dari data asli); aksi-aksi penting (ubah status transaksi, approve/reject resep, edit/hapus obat) sudah sepenuhnya real lewat tombol di tabel.
