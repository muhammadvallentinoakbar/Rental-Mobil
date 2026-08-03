<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration - membuat tabel rentals (transaksi penyewaan).
     */
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();

            // Relasi ke penyewa & mobil dengan foreign key
            $table->foreignId('renter_id')->constrained('renters')->cascadeOnDelete();
            $table->foreignId('car_id')->constrained('cars')->cascadeOnDelete();

            $table->date('start_date');        // Tanggal mulai sewa
            $table->date('end_date');          // Tanggal selesai sewa
            $table->unsignedInteger('duration_days'); // Lama sewa (hari), dihitung otomatis
            $table->decimal('price_per_day', 12, 2);  // Snapshot harga per hari saat transaksi
            $table->decimal('total_price', 14, 2);    // Total harga

            $table->enum('status', [
                'menunggu',
                'diproses',
                'sedang_disewa',
                'selesai',
                'dibatalkan',
            ])->default('menunggu');

            $table->text('notes')->nullable(); // Catatan tambahan
            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration - drop tabel rentals.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
