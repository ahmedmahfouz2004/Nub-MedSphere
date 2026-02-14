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
        Schema::create('lap_tests', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('lab_test_id')->unique();
            $table->string('test_type');
            $table->text('test_data')->nullable();
            $table->string('result_file')->nullable();
            $table->enum('status', ['pending','completed'])->default('pending');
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
        Schema::dropIfExists('lap_tests');
    }
};
