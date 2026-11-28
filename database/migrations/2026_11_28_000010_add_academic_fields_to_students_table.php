<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('career')->nullable()->after('student_code')->comment('Carrera, ej. Desarrollo de Software');
            $table->string('period')->nullable()->after('career')->comment('ej. I PAO 2026');
            $table->string('parallel', 10)->nullable()->after('period');
            $table->string('cycle', 20)->nullable()->after('parallel');
            $table->string('institutional_email')->nullable()->after('document_number');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['career', 'period', 'parallel', 'cycle', 'institutional_email']);
        });
    }
};
