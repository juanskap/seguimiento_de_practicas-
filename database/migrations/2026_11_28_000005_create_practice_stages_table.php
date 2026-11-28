<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('practice_id')->constrained()->cascadeOnDelete();
            $table->enum('stage', ['primera', 'segunda']);
            $table->unsignedSmallInteger('required_hours'); // 96 u 144
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['pendiente', 'en_curso', 'completada'])->default('pendiente');
            $table->timestamps();

            $table->unique(['practice_id', 'stage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_stages');
    }
};
