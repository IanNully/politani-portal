<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publikasi', function (Blueprint $table) {
            $table->id('id_publikasi');

            // Penulis. Nama FK = nama PK yang diacu.
            $table->foreignId('id_pengguna')->nullable()
                ->constrained('users', 'id_pengguna')->nullOnDelete();

            $table->string('jenis', 20)->index();   // news / announcement (PHP Enum PostType)
            $table->string('judul', 180);
            $table->string('slug', 200)->unique();
            $table->text('isi');
            $table->timestamp('terbit_pada')->nullable(); // NULL = belum terbit
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publikasi');
    }
};
