<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->char('public_id', 36)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('session_token_hash', 255)->nullable();
            $table->string('display_name', 150)->nullable();
            $table->unsignedSmallInteger('age')->nullable();
            $table->string('status', 20);
            $table->json('knowledge_base_snapshot')->nullable();
            $table->timestamp('consulted_at')->nullable();
            $table->timestamps();

            $table->index('consulted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
