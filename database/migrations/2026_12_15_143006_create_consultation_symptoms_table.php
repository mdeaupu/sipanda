<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_symptoms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations');
            $table->foreignId('symptom_id')->constrained('symptoms');
            $table->decimal('user_cf', 4, 3);
            $table->string('symptom_code_snapshot', 10);
            $table->string('symptom_name_snapshot', 180);
            $table->timestamps();

            $table->unique(['consultation_id', 'symptom_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_symptoms');
    }
};
