<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->enum('agreement_status', ['firmado', 'en_proceso', 'sin_convenio'])
                ->default('sin_convenio')
                ->after('legal_representative');
            $table->string('agreement_number')->nullable()->after('agreement_status');
            $table->date('agreement_date')->nullable()->after('agreement_number');
            $table->text('agreement_notes')->nullable()->after('agreement_date');
        });

        DB::table('companies')
            ->whereIn('id', DB::table('practices')->select('company_id'))
            ->update(['agreement_status' => 'firmado']);
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['agreement_status', 'agreement_number', 'agreement_date', 'agreement_notes']);
        });
    }
};
