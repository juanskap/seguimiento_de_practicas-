<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_periods', function (Blueprint $table) {
            $table->enum('semester', ['tercero', 'cuarto'])->nullable()->after('label');
        });

        Schema::table('practices', function (Blueprint $table) {
            $table->enum('semester', ['tercero', 'cuarto'])->nullable()->after('practice_code');
            $table->index('semester');
        });

        // El periodo existente se convierte en tercer semestre y se agrega el cuarto.
        DB::table('academic_periods')
            ->whereNull('semester')
            ->update([
                'semester' => 'tercero',
                'label' => 'Tercer semestre 2026',
                'start_date' => '2026-09-29',
                'end_date' => '2026-12-18',
                'is_active' => true,
            ]);

        DB::table('academic_periods')->insert([
            'label' => 'Cuarto semestre 2026',
            'semester' => 'cuarto',
            'start_date' => '2026-11-28',
            'end_date' => '2027-01-27',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('practices', function (Blueprint $table) {
            $table->dropIndex(['semester']);
            $table->dropColumn('semester');
        });

        Schema::table('academic_periods', function (Blueprint $table) {
            $table->dropColumn('semester');
        });
    }
};
