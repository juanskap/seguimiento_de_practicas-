<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('certificates', 'practice_stage_id')) {
            Schema::table('certificates', function (Blueprint $table) {
                $table->foreignId('practice_stage_id')->nullable()->after('practice_id')->constrained()->cascadeOnDelete();
                $table->enum('stage', ['primera', 'segunda'])->nullable()->after('practice_stage_id');
                $table->unsignedSmallInteger('hours')->nullable()->after('stage');
                $table->string('student_name')->nullable()->after('institute_text');
                $table->string('student_document')->nullable()->after('student_name');
                $table->string('career')->nullable()->after('student_document');
                $table->string('company_name')->nullable()->after('career');
                $table->string('position')->nullable()->after('company_name');
                $table->date('start_date')->nullable()->after('position');
                $table->date('end_date')->nullable()->after('start_date');
                $table->string('academic_tutor_name')->nullable()->after('end_date');
                $table->string('company_tutor_name')->nullable()->after('academic_tutor_name');
                $table->string('issuer_name')->nullable()->after('company_tutor_name');
                $table->string('issuer_position')->nullable()->after('issuer_name');
            });
        }

        Schema::table('certificates', function (Blueprint $table) {
            if ($this->hasIndex('certificates_practice_id_unique')) {
                if ($this->hasConstraint('certificates_practice_id_foreign')) {
                    $table->dropForeign(['practice_id']);
                }
                $table->dropUnique('certificates_practice_id_unique');
            }
            if (! $this->hasIndex('certificates_practice_stage_id_unique')) {
                $table->unique('practice_stage_id');
            }
            if (! $this->hasConstraint('certificates_practice_id_foreign')) {
                $table->foreign('practice_id')->references('id')->on('practices')->cascadeOnDelete();
            }
        });

        foreach (DB::table('certificates')->whereNull('stage')->get(['id', 'practice_id']) as $certificate) {
            $stageId = DB::table('practice_stages')
                ->where('practice_id', $certificate->practice_id)
                ->where('stage', 'segunda')
                ->value('id');

            DB::table('certificates')->where('id', $certificate->id)->update([
                'stage' => 'segunda',
                'hours' => 144,
                'practice_stage_id' => $stageId,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            if ($this->hasIndex('certificates_practice_stage_id_unique')) {
                $table->dropUnique(['practice_stage_id']);
            }
            if ($this->hasIndex('certificates_practice_stage_id_foreign')) {
                $table->dropForeign(['practice_stage_id']);
            }
            $table->dropColumn([
                'practice_stage_id', 'stage', 'hours', 'student_name', 'student_document',
                'career', 'company_name', 'position', 'start_date', 'end_date',
                'academic_tutor_name', 'company_tutor_name', 'issuer_name', 'issuer_position',
            ]);
            $table->unique('practice_id');
        });
    }

    private function hasIndex(string $name): bool
    {
        return DB::select('SHOW INDEX FROM certificates WHERE Key_name = ?', [$name]) !== [];
    }

    private function hasConstraint(string $name): bool
    {
        return DB::select(
            "SELECT 1 FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'certificates' AND CONSTRAINT_NAME = ?",
            [$name]
        ) !== [];
    }
};
