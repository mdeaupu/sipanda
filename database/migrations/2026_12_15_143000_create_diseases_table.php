<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diseases', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name', 180);
            $table->text('affected_part')->nullable();
            $table->text('causes')->nullable();
            $table->text('description')->nullable();
            $table->text('general_handling')->nullable();
            $table->string('urgency_level', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_red_flag')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diseases');
    }
};
