<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->restrictOnDelete();
            $table->foreignId('booking_extension_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('penalty_id')->nullable()->constrained()->restrictOnDelete();
            $table->enum('payment_type', ['rental', 'deposit', 'extension', 'penalty']);
            $table->decimal('amount', 12, 2);
            $table->char('currency', 3)->default('MWK');
            $table->enum('method', ['airtel_money', 'tnm_mpamba', 'card', 'cash']);
            $table->string('phone_number', 20)->nullable();
            $table->string('gateway', 30);
            // Unique so a repeated webhook can never record the same payment twice.
            $table->string('gateway_reference', 100)->nullable()->unique();
            $table->enum('status', ['pending', 'successful', 'failed', 'refunded'])->default('pending');
            $table->dateTime('paid_at')->nullable();
            $table->json('gateway_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
