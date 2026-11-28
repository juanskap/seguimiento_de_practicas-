<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'coordinador', 'estudiante', 'tutor') NOT NULL DEFAULT 'estudiante'");

        Schema::table('tutors', function (Blueprint $table) {
            $table->string('career')->nullable()->after('email');
            $table->boolean('can_tutor')->default(false)->after('career');
            $table->unique('document_number');
        });

        DB::table('tutors')->where('tutor_type', 'academico')->update(['can_tutor' => true]);
    }

    public function down(): void
    {
        Schema::table('tutors', function (Blueprint $table) {
            $table->dropUnique(['document_number']);
            $table->dropColumn(['career', 'can_tutor']);
        });

        DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'estudiante', 'tutor') NOT NULL DEFAULT 'estudiante'");
    }
};
