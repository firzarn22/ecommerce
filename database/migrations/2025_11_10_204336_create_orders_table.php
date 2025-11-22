<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique(); // e.g. ORD-20251111-0001
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // status pesanan
            $table->enum('status', [
                'pending','processing','shipped','delivered','cancelled'
            ])->default('pending');

            // status pembayaran
            $table->enum('payment_status', [
                'unpaid','paid','failed','refunded'
            ])->default('unpaid');

            // ringkasan biaya
            $table->unsignedBigInteger('items_total')->default(0);
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->unsignedBigInteger('grand_total')->default(0);

            // metode pembayaran (midtrans/manual/transfer/cod/ewallet/cc)
            $table->string('payment_method', 30)->nullable();
            $table->timestamp('paid_at')->nullable();

            // alamat pengiriman (disimpan snapshot di order)
            $table->string('shipping_name', 120);
            $table->string('shipping_phone', 30);
            $table->string('shipping_address');
            $table->string('shipping_city', 120);
            $table->string('shipping_postal', 20);

            // tracking pengiriman sederhana
            // $table->string('shipping_courier', 50)->nullable();
            // $table->string('shipping_tracking_no', 80)->nullable();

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