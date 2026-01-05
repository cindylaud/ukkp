<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('refleksis', function (Blueprint $table) {
            // Drop tanggal_refleksi column as it's no longer needed
            // created_at is the single source of truth for reflection timestamp
            if (Schema::hasColumn('refleksis', 'tanggal_refleksi')) {
                $table->dropColumn('tanggal_refleksi');
            }
            
            // Drop updated_at as we only track created_at for reflections
            if (Schema::hasColumn('refleksis', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('refleksis', function (Blueprint $table) {
            if (!Schema::hasColumn('refleksis', 'tanggal_refleksi')) {
                $table->timestamp('tanggal_refleksi')->useCurrent();
            }
            if (!Schema::hasColumn('refleksis', 'updated_at')) {
                $table->timestamp('updated_at')->useCurrent();
            }
        });
    }
};
