<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resep', function (Blueprint $table) {
            $table->string('id_resep', 5)->primary();
            $table->string('email_customer', 50)->nullable();
            $table->binary('foto_resep')->nullable();
            $table->timestamp('tanggal_upload')->useCurrent()->nullable();
            $table->text('catatan')->nullable();
            $table->string('nama_dokter', 25)->nullable();
            $table->string('no_sip', 25)->nullable();
            $table->string('nama_rs', 25)->nullable();
            $table->enum('status_verifikasi', ['pending', 'diterima', 'ditolak'])->nullable();

            $table->foreign('email_customer')->references('email')->on('customer')
                  ->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::create('keranjang', function (Blueprint $table) {
            $table->string('id_keranjang', 5)->primary();
            $table->string('email_customer', 50)->nullable();
            $table->string('id_obat', 5)->nullable();
            $table->integer('qty')->nullable();
            $table->double('subtotal')->nullable();
            $table->text('catatan')->nullable();

            $table->foreign('email_customer')->references('email')->on('customer')
                  ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_obat')->references('id_obat')->on('obat')
                  ->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('id_transaksi', 5)->primary();
            $table->string('kode_transaksi', 20)->nullable();
            $table->string('email_customer', 50)->nullable();
            $table->string('id_resep', 5)->nullable();
            $table->enum('metode_pembayaran', ['tunai', 'qris', 'debit', 'e-wallet'])->nullable();
            $table->enum('status_pesanan', ['menunggu pembayaran', 'di proses', 'di kirim', 'selesai'])->nullable();
            $table->enum('status_pembayaran', ['belum bayar', 'lunas'])->nullable();
            $table->double('total')->nullable();
            $table->timestamp('tanggal_transaksi')->useCurrent()->nullable();

            $table->foreign('email_customer')->references('email')->on('customer')
                  ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_resep')->references('id_resep')->on('resep')
                  ->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->string('id_detail_transaksi', 5)->primary();
            $table->string('id_transaksi', 5)->nullable();
            $table->string('id_obat', 5)->nullable();
            $table->integer('qty')->nullable();
            $table->double('subtotal')->nullable();

            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')
                  ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_obat')->references('id_obat')->on('obat')
                  ->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::create('pembelian_obat', function (Blueprint $table) {
            $table->string('id_pembelian', 5)->primary();
            $table->string('id_distributor', 5)->nullable();
            $table->string('id_obat', 5)->nullable();
            $table->double('harga_beli')->nullable();
            $table->double('total_harga')->nullable();
            $table->integer('jumlah_diterima')->nullable();
            $table->string('diterima_oleh', 25)->nullable();
            $table->date('tanggal_expired')->nullable();
            $table->date('tanggal_pembelian')->nullable();
            $table->date('tanggal_diterima')->nullable();
            $table->timestamp('created_at')->useCurrent()->nullable();

            $table->foreign('id_distributor')->references('id_distributor')->on('distributor')
                  ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_obat')->references('id_obat')->on('obat')
                  ->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::create('edukasi', function (Blueprint $table) {
            $table->string('id_edukasi', 5)->primary();
            $table->string('judul', 100)->nullable();
            $table->text('konten')->nullable();
            $table->string('icon', 10)->nullable();
            $table->string('kategori', 30)->nullable();
            $table->string('id_admin', 5)->nullable();
            $table->timestamp('created_at')->useCurrent()->nullable();

            $table->foreign('id_admin')->references('id_admin')->on('admin')
                  ->onDelete('set null')->onUpdate('cascade');
        });

        Schema::create('verifikasi_resep', function (Blueprint $table) {
            $table->string('id_verifikasi', 5)->primary();
            $table->string('id_resep', 5)->nullable();
            $table->string('id_admin', 5)->nullable();
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->text('catatan')->nullable();

            $table->foreign('id_resep')->references('id_resep')->on('resep')
                  ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_admin')->references('id_admin')->on('admin')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_resep');
        Schema::dropIfExists('edukasi');
        Schema::dropIfExists('pembelian_obat');
        Schema::dropIfExists('detail_transaksi');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('keranjang');
        Schema::dropIfExists('resep');
    }
};
