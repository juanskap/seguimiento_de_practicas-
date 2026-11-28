<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            "ALTER TABLE `advances` MODIFY COLUMN `status` "
            . "ENUM('pendiente', 'registrado', 'aprobado', 'rechazado') "
            . "NOT NULL DEFAULT 'pendiente'"
        );
    }

    public function down(): void
    {
        DB::table('advances')->where('status', 'registrado')->update(['status' => 'pendiente']);

        DB::statement(
            "ALTER TABLE `advances` MODIFY COLUMN `status` "
            . "ENUM('pendiente', 'aprobado', 'rechazado') "
            . "NOT NULL DEFAULT 'pendiente'"
        );
    }
};
