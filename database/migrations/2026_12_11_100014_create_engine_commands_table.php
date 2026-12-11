<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('engine_commands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->foreignId('gps_device_id')->constrained()->restrictOnDelete();
            $table->enum('command', ['immobilise', 'restore']);
            $table->string('reason', 255);
            $table->foreignId('issued_by')->constrained('users')->restrictOnDelete();
            $table->enum('status', ['queued', 'sent', 'confirmed', 'failed'])->default('queued');
            $table->dateTime('sent_at')->nullable();
            $table->dateTime('confirmed_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('engine_commands');
    }
};
