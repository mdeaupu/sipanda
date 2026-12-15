<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disease_symptom_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disease_id')->constrained('diseases');
            $table->foreignId('symptom_id')->constrained('symptoms');
            $table->decimal('cf_rule', 4, 3);
            $table->string('source_note', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['disease_id', 'symptom_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disease_symptom_rules');
    }
};
