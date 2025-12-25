<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('khotbahs')) {
            // Restore AUTO_INCREMENT on primary key id_khotbah (don't redefine PRIMARY KEY)
            DB::statement('ALTER TABLE khotbahs MODIFY id_khotbah BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        }
    }

    public function down(): void
    {
        // No need to rollback
    }
};
