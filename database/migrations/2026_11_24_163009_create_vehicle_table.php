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
        Schema::create('vehicle', function (Blueprint $table) {
            $table->uuid('vehicle_id')->primary();
            $table->foreignUuid('client_id')->constrained('client', 'client_id')
                ->restrictOnDelete();
            $table->string('brand', 100);
            $table->string('model', 100);
            $table->integer('year');
            $table->string('license_plate', 20)->unique();
            $table->string('chassis_number', 50)->unique();
            $table->string('color', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle');
    }
};
