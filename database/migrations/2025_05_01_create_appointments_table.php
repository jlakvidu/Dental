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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('patient_id')->nullable()->constrained()->onDelete('cascade'); // Allow null values
            $table->date('appointment_date');
            $table->time('appointment_time')->nullable(); // Allow null values // Ensure appointment_time is required
            $table->text('notes')->nullable();
            $table->string('status')->default('pending');
            $table->text('otherNote')->nullable(); // Ensure this exists
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
