<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE restaurant_tables MODIFY COLUMN status ENUM('disponible','ocupada','reservada','mantenimiento') NOT NULL DEFAULT 'disponible'");
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE restaurant_tables MODIFY COLUMN status ENUM('disponible','ocupada','reservada') NOT NULL DEFAULT 'disponible'");
        }
    }
};
