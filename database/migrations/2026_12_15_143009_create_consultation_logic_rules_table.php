<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_logic_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations');
            $table->foreignId('logic_rule_id')->nullable()->constrained('logic_rules');
            $table->string('rule_code_snapshot', 20);
            $table->string('rule_type_snapshot', 20);
            $table->boolean('matched');
            $table->json('trace_snapshot');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_logic_rules');
    }
};
