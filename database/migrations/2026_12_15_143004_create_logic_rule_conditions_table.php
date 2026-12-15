<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logic_rule_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('logic_rule_id')->constrained('logic_rules');
            $table->foreignId('symptom_id')->constrained('symptoms');
            $table->unsignedSmallInteger('position');
            $table->string('operator', 5)->default('AND');
            $table->timestamps();

            $table->unique(['logic_rule_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logic_rule_conditions');
    }
};
