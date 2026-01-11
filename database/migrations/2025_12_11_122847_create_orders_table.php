<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('pending');
            $table->decimal('total_price', 10, 2);
            $table->string('payment_receipt')->nullable();

            // --- KOLOM BARU ---
            $table->text('address')->nullable(); // Alamat pengiriman
            $table->string('phone')->nullable();   // Nomor WA/HP
            $table->text('note')->nullable();      // Catatan (misal: jangan pedas)
            $table->string('payment_method')->default('cod'); // cod, transfer, qris
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
