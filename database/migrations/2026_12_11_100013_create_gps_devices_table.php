<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gps_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('imei', 20)->unique();
            $table->string('model', 50);
            $table->string('sim_number', 20);
            $table->unsignedBigInteger('traccar_device_id')->nullable()->index();
            $table->enum('status', ['active', 'inactive', 'faulty'])->default('active');
            $table->dateTime('last_seen_at')->nullable();
            $table->date('installed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gps_devices');
    }
};
