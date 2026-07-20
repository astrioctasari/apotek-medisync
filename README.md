# 🏥 MediSync Apotek
🔗 Demo: apotek-medisync-production.up.railway.app

Halaman customer (shop, keranjang, checkout, upload resep): buka link di atas ( https://apotek-medisync-production.up.railway.app)

Panel admin (kelola obat, transaksi, verifikasi resep): tambahkan /admin di belakang link →( https://apotek-medisync-production.up.railway.app/admin)

Akun demo admin: A0001 / admin123

Akun demo customer: customer@apotek.test / customer123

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

## Tech Stack

- **Backend:** Laravel 12, Laravel Sanctum (auth token)
- **Database:** SQLite secara default (portabel, tidak perlu setup server DB) — bisa diganti ke MySQL/PostgreSQL lewat `.env`
- **Frontend:** Blade view + vanilla JavaScript (`fetch` API), tanpa build step
