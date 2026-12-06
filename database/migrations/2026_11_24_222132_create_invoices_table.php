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
        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('invoice_id')->primary();
            $table->foreignUuid('vehicle_id')->constrained('vehicle', 'vehicle_id')->onDelete('cascade');
            $table->foreignUuid('client_id')->constrained('client', 'client_id')->onDelete('cascade');
            $table->foreignUuid('user_id')->constrained('users', 'user_id')->onDelete('cascade');
            $table->date('invoice_date');
            $table->text('description');
            $table->decimal('amount', 10, 2);
            $table->enum('document_format', ['pdf', 'docx'])->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
