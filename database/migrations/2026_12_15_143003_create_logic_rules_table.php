<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logic_rules', function (Blueprint $table) {
            $table->id();
            $table->string('rule_code', 20)->unique();
            $table->string('rule_type', 20);
            $table->foreignId('disease_id')->constrained('diseases');
            $table->boolean('consequent_is_negated')->default(false);
            $table->decimal('cf_rule', 4, 3)->nullable();
            $table->text('description')->nullable();
            $table->string('source_reference', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logic_rules');
    }
};
