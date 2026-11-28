<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tutors', function (Blueprint $table) {
            $table->enum('tutor_type', ['academico', 'empresarial'])
                ->default('empresarial')
                ->after('position');
            $table->string('email')->nullable()->after('tutor_type');
        });

        Schema::table('practices', function (Blueprint $table) {
            $table->foreignId('academic_tutor_id')->nullable()->after('tutor_id')->constrained('tutors')->nullOnDelete();
            $table->string('practice_code')->nullable()->after('code')->comment('ej. CPP-OS-DS-2026-024');
        });
    }

    public function down(): void
    {
        Schema::table('practices', function (Blueprint $table) {
            $table->dropForeign(['academic_tutor_id']);
            $table->dropColumn(['academic_tutor_id', 'practice_code']);
        });

        Schema::table('tutors', function (Blueprint $table) {
            $table->dropColumn(['tutor_type', 'email']);
        });
    }
};
