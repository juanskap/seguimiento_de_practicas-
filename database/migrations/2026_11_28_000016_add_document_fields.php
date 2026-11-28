<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->text('economic_activity')->nullable()->after('province');
            $table->string('legal_representative')->nullable()->after('economic_activity');
        });

        Schema::table('practices', function (Blueprint $table) {
            $table->time('schedule_entry')->nullable()->after('practice_code');
            $table->time('schedule_exit')->nullable()->after('schedule_entry');
            $table->string('responsible_name')->nullable()->after('notes');
            $table->text('conclusions')->nullable()->after('responsible_name');
            $table->text('recommendations')->nullable()->after('conclusions');
        });
    }

    public function down(): void
    {
        Schema::table('practices', function (Blueprint $table) {
            $table->dropColumn(['schedule_entry', 'schedule_exit', 'responsible_name', 'conclusions', 'recommendations']);
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['economic_activity', 'legal_representative']);
        });
    }
};
