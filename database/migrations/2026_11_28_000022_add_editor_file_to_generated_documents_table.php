<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('generated_documents', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('coordinator_observations');
            $table->unsignedInteger('file_version')->default(0)->after('file_path');
            $table->timestamp('file_updated_at')->nullable()->after('file_version');
        });
    }

    public function down(): void
    {
        Schema::table('generated_documents', function (Blueprint $table) {
            $table->dropColumn(['file_updated_at', 'file_version', 'file_path']);
        });
    }
};
