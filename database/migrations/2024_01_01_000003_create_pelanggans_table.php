<?php
// database/migrations/2024_01_01_000003_create_pelanggans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nomor_hp')->unique();
            $table->string('email')->nullable();
            $table->text('alamat')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->date('tanggal_bergabung')->nullable();
            $table->timestamps();
            $table->softDeletes(); // SOAL 01: soft delete
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};
