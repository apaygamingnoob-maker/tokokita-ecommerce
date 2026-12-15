<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            // Metode pembayaran
            $table->string('payment_method', 30)
                ->nullable()
                ->after('notes');

            // Status pembayaran
            $table->string('payment_status', 30)
                ->default('unpaid')
                ->after('payment_method')
                ->index();

            // Lokasi file bukti pembayaran
            $table->string('payment_proof')
                ->nullable()
                ->after('payment_status');

            // Waktu pembayaran diverifikasi
            $table->timestamp('payment_verified_at')
                ->nullable()
                ->after('payment_proof');

            // Waktu pembayaran diterima
            $table->timestamp('paid_at')
                ->nullable()
                ->after('payment_verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->dropIndex(['payment_status']);

            $table->dropColumn([
                'payment_method',
                'payment_status',
                'payment_proof',
                'payment_verified_at',
                'paid_at',
            ]);
        });
    }
};
