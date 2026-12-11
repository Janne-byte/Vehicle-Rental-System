<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('registration_number', 20)->unique();
            $table->string('make', 50);
            $table->string('model', 50);
            $table->year('year');
            $table->string('colour', 30);
            $table->unsignedTinyInteger('seats');
            $table->enum('fuel_type', ['petrol', 'diesel', 'electric']);
            $table->enum('transmission', ['manual', 'automatic'])->nullable();
            $table->unsignedInteger('mileage')->default(0);
            $table->enum('status', ['available', 'reserved', 'rented', 'maintenance', 'retired'])->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
