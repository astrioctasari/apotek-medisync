<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin', function (Blueprint $table) {
            $table->string('id_admin', 5)->primary();
            $table->string('nama_admin', 25)->nullable();
            $table->string('password', 255)->nullable(); // diperbesar untuk bcrypt
            $table->timestamp('created_at')->useCurrent()->nullable();
            $table->string('remember_token', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin');
    }
};
