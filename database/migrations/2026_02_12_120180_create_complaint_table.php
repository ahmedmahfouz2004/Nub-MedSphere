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
        Schema::create('complaint', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->text('content');
            $table->date('date');
            $table->text('response')->nullable();
            $table->enum('status', ['open','in_progress','closed'])->default('open');

            $table->foreignUuid('patient_id')->constrained('patient')->cascadeOnDelete();
            $table->foreignUuid('assigned_department')->constrained('department')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaint');
    }
};
