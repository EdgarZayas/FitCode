<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            ALTER TABLE user_membresias
            MODIFY estado ENUM('activa','inactiva','vencida')
            NOT NULL DEFAULT 'activa'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE user_membresias
            MODIFY estado ENUM('activa','inactiva')
            NOT NULL DEFAULT 'activa'
        ");
    }
};
