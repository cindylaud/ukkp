<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kesaksian_panduans', function (Blueprint $table) {
            $table->id('id_panduan');
            $table->string('judul', 200);
            $table->text('isi_panduan');
            $table->timestamp('tanggal_upload')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kesaksian_panduans');
    }
};
