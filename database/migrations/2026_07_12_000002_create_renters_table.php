<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration - membuat tabel renters (penyewa).
     */
    public function up(): void
    {
        Schema::create('renters', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Nama penyewa
            $table->string('email');          // Email
            $table->string('phone');          // Nomor HP
            $table->text('address');          // Alamat
            $table->date('registered_at')->nullable(); // Tanggal daftar
            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration - drop tabel renters.
     */
    public function down(): void
    {
        Schema::dropIfExists('renters');
    }
};
