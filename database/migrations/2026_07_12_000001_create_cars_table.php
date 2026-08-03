<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration - membuat tabel cars.
     */
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('name');                  // Nama mobil
            $table->string('brand');                  // Merek
            $table->year('year');                     // Tahun
            $table->string('license_plate')->unique(); // Nomor polisi
            $table->enum('transmission', ['manual', 'automatic']); // Transmisi
            $table->enum('fuel_type', ['bensin', 'diesel', 'electric', 'hybrid']); // Bahan bakar
            $table->unsignedTinyInteger('capacity');   // Kapasitas penumpang
            $table->decimal('price_per_day', 12, 2);   // Harga per hari
            $table->enum('status', ['tersedia', 'disewa', 'maintenance'])->default('tersedia');
            $table->text('description')->nullable();   // Deskripsi
            $table->string('photo')->nullable();        // Foto utama
            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration - drop tabel cars.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
