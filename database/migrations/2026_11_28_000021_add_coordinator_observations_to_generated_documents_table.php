<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('generated_documents', function (Blueprint $table) {
            $table->text('flagged_text')->nullable()->after('observations');
            $table->text('coordinator_observations')->nullable()->after('flagged_text');
            $table->foreignId('observed_by')->nullable()->constrained('users')->nullOnDelete()->after('approved_by');
            $table->timestamp('observed_at')->nullable()->after('observed_by');
        });
    }

    public function down(): void
    {
        Schema::table('generated_documents', function (Blueprint $table) {
            $table->dropForeign(['observed_by']);
            $table->dropColumn(['observed_at', 'observed_by', 'coordinator_observations', 'flagged_text']);
        });
    }
};
