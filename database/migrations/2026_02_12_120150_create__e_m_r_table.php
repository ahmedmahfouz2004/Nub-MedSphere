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
        Schema::create('emr', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('record_id')->unique();
            $table->date('visit_date');
            $table->text('diagnosis')->nullable();
            $table->text('prescription')->nullable();
            $table->string('attached_files')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->foreignUuid('patient_id')->constrained('patient')->cascadeOnDelete();
            $table->foreignUuid('doctor_id')->constrained('doctor')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emr');
    }
};
