<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnosis_evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_result_id')->constrained('diagnosis_results');
            $table->foreignId('symptom_id')->nullable()->constrained('symptoms');
            $table->string('symptom_code_snapshot', 10);
            $table->string('symptom_name_snapshot', 180);
            $table->decimal('cf_user', 4, 3);
            $table->decimal('cf_rule_snapshot', 4, 3);
            $table->decimal('cf_evidence', 8, 6);
            $table->unsignedSmallInteger('combine_position');
            $table->decimal('combined_cf_after', 8, 6)->nullable();
            $table->string('evidence_type', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnosis_evidences');
    }
};
