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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();

            $table->string('provider', 40)->nullable();     // midtrans/manual
            $table->string('method', 40)->nullable();       // bank_transfer, ewallet, cod
            $table->unsignedBigInteger('amount');
            $table->enum('status', ['pending','paid','failed','refunded'])->default('pending');
            $table->string('proof_path')->nullable();

            // $table->string('transaction_id')->nullable();   // dari gateway
            // $table->json('payload')->nullable();            // raw response/callback

            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            // $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};