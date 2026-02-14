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
        Schema::create('radiology', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('radiology_id')->unique();
            $table->text('report')->nullable();
            $table->date('date');
            $table->foreignUuid('patient_id')->constrained('patient')->cascadeOnDelete();
            $table->foreignUuid('doctor_id')->constrained('doctor')->cascadeOnDelete();
            $table->foreignUuid('HandledBy')->constrained('staff')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('radiology');
    }
};
