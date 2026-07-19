<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Customer;
use App\Models\Kategori;
use App\Models\Obat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===========================
        // KATEGORI — persis dari apotek_final(5).sql
        // ===========================
        $kategoris = [
            ['id_kategori' => 'K001', 'nama_kategori' => 'Tablet'],
            ['id_kategori' => 'K002', 'nama_kategori' => 'Kapsul'],
            ['id_kategori' => 'K003', 'nama_kategori' => 'Sirup'],
            ['id_kategori' => 'K004', 'nama_kategori' => 'Salep'],
            ['id_kategori' => 'K005', 'nama_kategori' => 'Vitamin'],
            ['id_kategori' => 'K006', 'nama_kategori' => 'Antibiotik'],
        ];
        foreach ($kategoris as $k) {
            Kategori::updateOrCreate(['id_kategori' => $k['id_kategori']], $k);
        }

        // ===========================
        // OBAT — persis dari apotek_final(5).sql
        // ===========================
        $obats = [
            [
                'id_obat'         => '00001',
                'batch'           => null,
                'id_kategori'     => 'K001',
                'nama_obat'       => 'Bodrex',
                'harga'           => 5000,
                'stok'            => 100,
                'stok_minimum'    => 5,
                'perlu_resep'     => 'tidak',
                'peringatan'      => 'aman',
                'tanggal_expired' => '2026-07-11',
                'deskripsi'       => 'pusing',
            ],
            [
                'id_obat'         => 'O0001',
                'batch'           => 'KF07-3AM',
                'id_kategori'     => 'K006',
                'nama_obat'       => 'Amoxicillin 500mg',
                'harga'           => 15000,
                'stok'            => 12,
                'stok_minimum'    => 5,
                'perlu_resep'     => 'ya',
                'peringatan'      => 'keras',
                'tanggal_expired' => '2025-10-24',
                'deskripsi'       => 'Antibiotik',
            ],
        ];
        foreach ($obats as $o) {
            Obat::updateOrCreate(['id_obat' => $o['id_obat']], $o);
        }

        // ===========================
        // ADMIN — TIDAK ADA di file SQL kamu (tabelnya kosong).
        // Saya tambahkan 1 akun supaya panel admin bisa langsung dites.
        // Silakan ganti/hapus lewat database kalau tidak mau dipakai.
        // ===========================
        Admin::updateOrCreate(
            ['id_admin' => 'A0001'],
            ['nama_admin' => 'Admin Apotek', 'password' => Hash::make('admin123')]
        );

        // ===========================
        // CUSTOMER — TIDAK ADA di file SQL kamu (tabelnya kosong).
        // Saya tambahkan 1 akun contoh untuk testing sisi customer.
        // Customer baru juga bisa daftar sendiri lewat halaman register.
        // ===========================
        Customer::updateOrCreate(
            ['email' => 'customer@apotek.test'],
            [
                'nama_customer' => 'Customer Test',
                'password'      => Hash::make('customer123'),
            ]
        );

        // Catatan: tabel distributor & edukasi memang kosong di file SQL kamu,
        // jadi sengaja tidak saya isi apa pun (biar persis sama data aslinya).
    }
}
