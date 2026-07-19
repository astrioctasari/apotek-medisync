<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Customer;
use App\Models\Distributor;
use App\Models\Edukasi;
use App\Models\Kategori;
use App\Models\Obat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===========================
        // KATEGORI
        // ===========================
        $kategoris = [
            ['id_kategori' => 'K001', 'nama_kategori' => 'Analgesik'],
            ['id_kategori' => 'K002', 'nama_kategori' => 'Antibiotik'],
            ['id_kategori' => 'K003', 'nama_kategori' => 'Antasida'],
            ['id_kategori' => 'K004', 'nama_kategori' => 'Antihistamin'],
            ['id_kategori' => 'K005', 'nama_kategori' => 'Vitamin'],
            ['id_kategori' => 'K006', 'nama_kategori' => 'Herbal'],
            ['id_kategori' => 'K007', 'nama_kategori' => 'Penenang'],
        ];
        foreach ($kategoris as $k) {
            Kategori::updateOrCreate(['id_kategori' => $k['id_kategori']], $k);
        }

        // ===========================
        // ADMIN
        // ===========================
        Admin::updateOrCreate(
            ['id_admin' => 'A0001'],
            ['nama_admin' => 'Admin Medisync', 'password' => Hash::make('admin123')]
        );

        // ===========================
        // DISTRIBUTOR
        // ===========================
        $distributors = [
            ['id_distributor' => 'D0001', 'nama_company' => 'Kimia Farma Trading', 'alamat' => 'Jl. Budi Utomo No. 1, Jakarta', 'no_hp' => '0212345001'],
            ['id_distributor' => 'D0002', 'nama_company' => 'Kalbe Farma Tbk.', 'alamat' => 'Jl. Letjen Suprapto, Jakarta', 'no_hp' => '0212345002'],
            ['id_distributor' => 'D0003', 'nama_company' => 'Pharos Indonesia', 'alamat' => 'Jl. Limo No. 40, Depok', 'no_hp' => '0212345003'],
        ];
        foreach ($distributors as $d) {
            Distributor::updateOrCreate(['id_distributor' => $d['id_distributor']], $d);
        }

        // ===========================
        // CUSTOMER CONTOH (untuk login & testing)
        // ===========================
        Customer::updateOrCreate(
            ['email' => 'customer@medisync.test'],
            [
                'nama_customer' => 'Astril Pratama',
                'password'      => Hash::make('customer123'),
                'tanggal_lahir' => '1998-05-14',
                'no_hp'         => '081234567890',
                'jenis_kelamin' => 'laki-laki',
                'alamat'        => 'Jl. Kebayoran Baru No.12, Jakarta Selatan',
            ]
        );

        // ===========================
        // OBAT
        // ===========================
        $obats = [
            ['id_obat' => 'O0001', 'batch' => 'KF07-3AM', 'id_kategori' => 'K002', 'nama_obat' => 'Amoxicillin 500mg', 'harga' => 15000, 'stok' => 12, 'stok_minimum' => 15, 'perlu_resep' => 'ya', 'peringatan' => 'keras', 'tanggal_expired' => '2026-10-24', 'deskripsi' => 'Antibiotik broad-spectrum golongan penisilin. Wajib resep dokter, tidak untuk infeksi virus.'],
            ['id_obat' => 'O0002', 'batch' => 'PC05-1AM', 'id_kategori' => 'K001', 'nama_obat' => 'Paracetamol 500mg', 'harga' => 8000, 'stok' => 142, 'stok_minimum' => 20, 'perlu_resep' => 'tidak', 'peringatan' => 'aman', 'tanggal_expired' => '2026-12-01', 'deskripsi' => 'Pereda nyeri dan penurun demam untuk seluruh keluarga.'],
            ['id_obat' => 'O0003', 'batch' => 'CT10-2AM', 'id_kategori' => 'K004', 'nama_obat' => 'Cetirizine 10mg', 'harga' => 4500, 'stok' => 95, 'stok_minimum' => 10, 'perlu_resep' => 'tidak', 'peringatan' => 'aman', 'tanggal_expired' => '2026-09-15', 'deskripsi' => 'Antihistamin untuk meredakan gejala alergi dan rinitis.'],
            ['id_obat' => 'O0004', 'batch' => 'VT01-3AM', 'id_kategori' => 'K005', 'nama_obat' => 'Vitamin C 1000mg', 'harga' => 45000, 'stok' => 180, 'stok_minimum' => 30, 'perlu_resep' => 'tidak', 'peringatan' => 'aman', 'tanggal_expired' => '2027-03-01', 'deskripsi' => 'Suplemen imunitas harian dengan formula prolonged release.'],
            ['id_obat' => 'O0005', 'batch' => 'AD02-1AM', 'id_kategori' => 'K003', 'nama_obat' => 'Antasida Doen', 'harga' => 4500, 'stok' => 60, 'stok_minimum' => 15, 'perlu_resep' => 'tidak', 'peringatan' => 'aman', 'tanggal_expired' => '2026-11-10', 'deskripsi' => 'Tablet kunyah pereda maag dan asam lambung berlebih.'],
            ['id_obat' => 'O0006', 'batch' => 'LR03-2AM', 'id_kategori' => 'K004', 'nama_obat' => 'Loratadin 10mg', 'harga' => 12000, 'stok' => 70, 'stok_minimum' => 10, 'perlu_resep' => 'tidak', 'peringatan' => 'aman', 'tanggal_expired' => '2026-08-20', 'deskripsi' => 'Obat alergi generasi kedua yang tidak menyebabkan kantuk.'],
            ['id_obat' => 'O0007', 'batch' => 'VD04-3AM', 'id_kategori' => 'K005', 'nama_obat' => 'Vitamin D3 5000IU', 'harga' => 55000, 'stok' => 40, 'stok_minimum' => 10, 'perlu_resep' => 'tidak', 'peringatan' => 'aman', 'tanggal_expired' => '2027-01-15', 'deskripsi' => 'Suplemen untuk kesehatan tulang dan sistem imun.'],
            ['id_obat' => 'O0008', 'batch' => 'TL05-1AM', 'id_kategori' => 'K006', 'nama_obat' => 'Temulawak Kapsul', 'harga' => 22000, 'stok' => 50, 'stok_minimum' => 10, 'perlu_resep' => 'tidak', 'peringatan' => 'aman', 'tanggal_expired' => '2026-07-30', 'deskripsi' => 'Herbal alami untuk menjaga kesehatan hati dan pencernaan.'],
            ['id_obat' => 'O0009', 'batch' => 'JM06-1AM', 'id_kategori' => 'K006', 'nama_obat' => 'Jahe Merah Kapsul', 'harga' => 19000, 'stok' => 45, 'stok_minimum' => 10, 'perlu_resep' => 'tidak', 'peringatan' => 'aman', 'tanggal_expired' => '2026-07-30', 'deskripsi' => 'Herbal tradisional untuk stamina dan daya tahan tubuh.'],
            ['id_obat' => 'O0010', 'batch' => 'DZ07-4AM', 'id_kategori' => 'K007', 'nama_obat' => 'Diazepam 5mg', 'harga' => 28000, 'stok' => 8, 'stok_minimum' => 10, 'perlu_resep' => 'ya', 'peringatan' => 'keras', 'tanggal_expired' => '2026-06-05', 'deskripsi' => 'Obat penenang golongan keras. Wajib resep dokter.'],
        ];
        foreach ($obats as $o) {
            Obat::updateOrCreate(['id_obat' => $o['id_obat']], $o);
        }

        // ===========================
        // EDUKASI
        // ===========================
        $artikels = [
            ['id_edukasi' => 'E0001', 'judul' => 'Demam', 'icon' => '🌡️', 'kategori' => 'Penyakit Umum', 'konten' => 'Demam adalah kondisi ketika suhu tubuh meningkat melebihi batas normal (di atas 37.5°C). Ini merupakan respons alami sistem imun tubuh terhadap infeksi. Penyebab utama demam antara lain infeksi virus seperti flu, infeksi bakteri, hingga efek samping vaksinasi.'],
            ['id_edukasi' => 'E0002', 'judul' => 'Flu & Pilek', 'icon' => '🤧', 'kategori' => 'Virus & Infeksi', 'konten' => 'Flu dan pilek disebabkan oleh infeksi virus pada saluran pernapasan atas. Gejala umum meliputi hidung tersumbat, bersin, dan sakit tenggorokan. Istirahat cukup dan minum air putih membantu mempercepat pemulihan.'],
            ['id_edukasi' => 'E0003', 'judul' => 'Hipertensi', 'icon' => '❤️', 'kategori' => 'Penyakit Kronis', 'konten' => 'Hipertensi atau tekanan darah tinggi adalah kondisi kronis yang bisa memicu komplikasi serius seperti stroke dan penyakit jantung. Pengelolaan meliputi pola makan rendah garam, olahraga teratur, dan pemantauan tekanan darah rutin.'],
            ['id_edukasi' => 'E0004', 'judul' => 'Diabetes', 'icon' => '💉', 'kategori' => 'Penyakit Kronis', 'konten' => 'Diabetes adalah kondisi di mana kadar gula darah terlalu tinggi. Ada dua tipe utama: Tipe 1 (autoimun) dan Tipe 2 (gaya hidup). Pengelolaan meliputi diet, olahraga, dan obat-obatan seperti metformin atau insulin.'],
            ['id_edukasi' => 'E0005', 'judul' => 'Asma', 'icon' => '🫁', 'kategori' => 'Penyakit Kronis', 'konten' => 'Asma adalah peradangan kronis saluran napas yang menyebabkan sesak, mengi, dan batuk. Penggunaan inhaler yang benar dan menghindari pemicu (alergen, asap rokok) penting untuk mengendalikan gejala.'],
            ['id_edukasi' => 'E0006', 'judul' => 'Maag / GERD', 'icon' => '🫄', 'kategori' => 'Penyakit Umum', 'konten' => 'Maag dan GERD terjadi akibat naiknya asam lambung ke kerongkongan. Gejalanya meliputi nyeri ulu hati dan rasa terbakar di dada. Hindari makanan pedas/asam dan makan dengan porsi kecil namun sering.'],
        ];
        foreach ($artikels as $a) {
            Edukasi::updateOrCreate(['id_edukasi' => $a['id_edukasi']], $a + ['id_admin' => 'A0001']);
        }
    }
}
