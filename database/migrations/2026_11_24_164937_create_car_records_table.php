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
        Schema::create('car_records', function (Blueprint $table) {
            $table->uuid('record_id')->primary();
            $table->foreignUuid('vehicle_id')->constrained('vehicle', 'vehicle_id')->restrictOnDelete();
            $table->dateTime('entry_time');
            $table->dateTime('exit_time')->nullable();
            $table->text('issue_description')->nullable();
            $table->text('repair_description')->nullable();
            $table->text('additional_notes')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_records');
    }
};
