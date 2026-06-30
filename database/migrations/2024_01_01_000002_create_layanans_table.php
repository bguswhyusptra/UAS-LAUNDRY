<?php
// database/migrations/2024_01_01_000002_create_layanans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');
            $table->string('kategori'); // cuci, cuci_setrika, setrika, dry_clean
            $table->decimal('harga_per_kg', 10, 2)->nullable();
            $table->decimal('harga_satuan', 10, 2)->nullable();
            $table->string('satuan')->default('kg'); // kg, pcs
            $table->integer('estimasi_hari')->default(2);
            $table->text('keterangan')->nullable();
            $table->boolean('tersedia')->default(true);
            $table->timestamps();
            $table->softDeletes(); // SOAL 01: soft delete
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
