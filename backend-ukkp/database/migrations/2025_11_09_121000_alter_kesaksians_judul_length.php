<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Use raw SQL to avoid requiring doctrine/dbal for change()
        DB::statement("ALTER TABLE `kesaksians` MODIFY `judul` VARCHAR(100) NOT NULL");
    }

    public function down(): void
    {
        // Revert to 20 if needed
        DB::statement("ALTER TABLE `kesaksians` MODIFY `judul` VARCHAR(20) NOT NULL");
    }
};
