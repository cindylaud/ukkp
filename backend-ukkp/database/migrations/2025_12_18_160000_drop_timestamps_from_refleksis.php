<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('refleksis', function (Blueprint $table) {
            if (Schema::hasColumn('refleksis', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('refleksis', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('refleksis', function (Blueprint $table) {
            if (!Schema::hasColumn('refleksis', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('refleksis', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }
};
