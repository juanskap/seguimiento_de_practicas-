<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('practices', function (Blueprint $table) {
            $table->timestamp('print_approved_at')->nullable()->after('approved_at');
            $table->foreignId('print_approved_by')->nullable()->constrained('users')->nullOnDelete()->after('print_approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('practices', function (Blueprint $table) {
            $table->dropColumn(['print_approved_by', 'print_approved_at']);
        });
    }
};
