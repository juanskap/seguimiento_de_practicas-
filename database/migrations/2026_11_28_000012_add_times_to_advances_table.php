<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('advances', function (Blueprint $table) {
            $table->time('entry_time')->nullable()->after('date');
            $table->time('exit_time')->nullable()->after('entry_time');
            $table->string('student_signature')->nullable()->after('notes');
            $table->string('tutor_signature')->nullable()->after('student_signature');
        });
    }

    public function down(): void
    {
        Schema::table('advances', function (Blueprint $table) {
            $table->dropColumn(['entry_time', 'exit_time', 'student_signature', 'tutor_signature']);
        });
    }
};
