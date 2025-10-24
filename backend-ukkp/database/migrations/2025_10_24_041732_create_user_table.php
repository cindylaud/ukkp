<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('no_telp', 45)->nullable();
            $table->string('username', 50)->unique();
            $table->string('password', 200);
            $table->enum('role', ['admin', 'gembala', 'jemaat']);
            $table->timestamp('tanggal_join')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
