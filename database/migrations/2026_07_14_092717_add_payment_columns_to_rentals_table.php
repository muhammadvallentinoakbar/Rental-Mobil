<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->string('invoice_number')->nullable()->after('notes');
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->default('belum_bayar');
            $table->string('payment_proof')->nullable();
            $table->timestamp('paid_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn([
                'invoice_number',
                'payment_method',
                'payment_status',
                'payment_proof',
                'paid_at',
            ]);
        });
    }
};