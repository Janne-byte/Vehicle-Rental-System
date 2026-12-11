<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->restrictOnDelete();
            $table->enum('type', ['pickup', 'return']);
            $table->unsignedInteger('mileage');
            $table->unsignedTinyInteger('fuel_level');
            $table->text('condition_notes')->nullable();
            $table->foreignId('inspected_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('inspected_at');

            // The ERD allows 0..2 inspections per booking: one pickup and one return.
            $table->unique(['booking_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_inspections');
    }
};
