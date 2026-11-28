<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tutors', function (Blueprint $table) {
            $table->string('name')->nullable()->after('user_id');
        });

        DB::table('tutors')->orderBy('id')->get()->each(function ($tutor) {
            $user = $tutor->user_id ? DB::table('users')->find($tutor->user_id) : null;

            DB::table('tutors')->where('id', $tutor->id)->update([
                'name' => $tutor->name ?: ($user->name ?? null),
                'email' => $tutor->email ?: ($user->email ?? null),
            ]);
        });

        // El supervisor empresarial es un contacto, no una cuenta de acceso.
        DB::statement('ALTER TABLE tutors MODIFY user_id BIGINT UNSIGNED NULL');

        $legacyUserIds = DB::table('tutors')
            ->where('tutor_type', 'empresarial')
            ->whereNotNull('user_id')
            ->pluck('user_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        DB::table('tutors')
            ->where('tutor_type', 'empresarial')
            ->update(['user_id' => null, 'can_tutor' => false]);

        $replacementUserId = DB::table('users')
            ->whereIn('role', ['admin', 'coordinador'])
            ->orderBy('id')
            ->value('id');

        $references = [
            ['advances', 'approved_by'],
            ['advances', 'user_id'],
            ['certificates', 'issued_by'],
            ['documents', 'uploaded_by'],
            ['generated_documents', 'approved_by'],
            ['generated_documents', 'observed_by'],
            ['generated_documents', 'reviewed_by'],
            ['generated_documents', 'submitted_by'],
            ['practices', 'print_approved_by'],
            ['students', 'user_id'],
        ];

        foreach ($legacyUserIds as $legacyUserId) {
            if ($replacementUserId && (int) $legacyUserId === (int) $replacementUserId) {
                continue;
            }

            if (DB::table('tutors')->where('user_id', $legacyUserId)->exists()
                || DB::table('students')->where('user_id', $legacyUserId)->exists()) {
                continue;
            }

            foreach ($references as [$table, $column]) {
                DB::table($table)
                    ->where($column, $legacyUserId)
                    ->update([$column => $replacementUserId]);
            }

            DB::table('users')->where('id', $legacyUserId)->delete();
        }
    }

    public function down(): void
    {
        Schema::table('tutors', function (Blueprint $table) {
            $table->dropColumn('name');
        });
    }
};
