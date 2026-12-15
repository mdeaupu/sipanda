<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnosis_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations');
            $table->foreignId('disease_id')->constrained('diseases');
            $table->string('disease_code_snapshot', 10);
            $table->string('disease_name_snapshot', 180);
            $table->decimal('final_cf', 8, 6);
            $table->unsignedSmallInteger('ranking');
            $table->string('result_status', 30);
            $table->timestamps();

            $table->unique(['consultation_id', 'disease_id']);
            $table->index('consultation_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnosis_results');
    }
};
