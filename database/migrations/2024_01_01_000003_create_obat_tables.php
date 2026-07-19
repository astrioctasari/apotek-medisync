<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->string('id_kategori', 5)->primary();
            $table->string('nama_kategori', 20)->nullable();
            $table->timestamp('created_at')->useCurrent()->nullable();
        });

        Schema::create('distributor', function (Blueprint $table) {
            $table->string('id_distributor', 5)->primary();
            $table->string('nama_company', 25)->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp', 15)->nullable();
        });

        Schema::create('obat', function (Blueprint $table) {
            $table->string('id_obat', 5)->primary();
            $table->string('batch', 10)->nullable();
            $table->string('id_kategori', 5)->nullable();
            $table->string('nama_obat', 20)->nullable();
            $table->double('harga')->nullable();
            $table->integer('stok')->nullable();
            $table->integer('stok_minimum')->nullable();
            $table->enum('perlu_resep', ['ya', 'tidak'])->nullable();
            $table->enum('peringatan', ['aman', 'keras', 'alergi'])->nullable();
            $table->date('tanggal_expired')->nullable();
            $table->text('deskripsi')->nullable();
            $table->binary('foto_obat')->nullable();
            $table->timestamp('created_at')->useCurrent()->nullable();

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obat');
        Schema::dropIfExists('distributor');
        Schema::dropIfExists('kategori');
    }
};
