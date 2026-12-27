<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');

            // FK bernama sama dengan PK yang diacu (users.id_pengguna).
            // nullOnDelete: menghapus admin tidak ikut menghapus produk.
            $table->foreignId('id_pengguna')->nullable()
                ->constrained('users', 'id_pengguna')->nullOnDelete();

            $table->string('nama', 150);
            $table->string('slug', 170)->unique();
            // Kategori & status disimpan sebagai string (bukan ENUM database);
            // nilainya dibatasi PHP Enum dan validasi Laravel.
            $table->string('kategori', 40)->index();
            $table->string('nama_unit', 120);
            $table->unsignedBigInteger('harga');
            $table->string('satuan', 30);
            $table->unsignedInteger('stok')->default(0);
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('unggulan')->default(false)->index();
            $table->text('deskripsi');
            $table->string('path_gambar')->nullable();
            $table->string('kontak_wa', 20);
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
