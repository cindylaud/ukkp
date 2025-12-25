<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('khotbahs')) {
            // Ensure existing NULLs are set to 0 where strict mode may complain
            DB::table('khotbahs')->whereNull('estimasi')->update(['estimasi' => 0]);
            // Apply DB-level default and allow NULL (for flexibility)
            DB::statement('ALTER TABLE khotbahs MODIFY estimasi INT NULL DEFAULT 0');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('khotbahs')) {
            // Remove default; keep column nullable
            DB::statement('ALTER TABLE khotbahs MODIFY estimasi INT NULL');
        }
    }
};
