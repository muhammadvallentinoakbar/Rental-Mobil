<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('rentals', function (Blueprint $table) {

        $table->date('actual_return_date')->nullable();

        $table->timestamp('returned_at')->nullable();

        $table->unsignedInteger('late_days')->default(0);

        $table->decimal('fine_per_day',12,2)->default(0);

        $table->decimal('total_fine',12,2)->default(0);

        $table->enum('kondisi_kendaraan',[
            'baik',
            'lecet',
            'rusak_ringan',
            'rusak_berat'
        ])->nullable();

        $table->decimal('damage_fee',12,2)->default(0);

        $table->string('foto_kembali')->nullable();

        $table->text('catatan_admin')->nullable();

        $table->decimal('grand_total',12,2)->default(0);

    });
}

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn([
                'actual_return_date', 'returned_at', 'late_days', 'fine_per_day',
                'total_fine', 'kondisi_kendaraan', 'damage_fee', 'foto_kembali',
                'catatan_admin', 'grand_total', 'extend_count',
            ]);
        });
    }
};