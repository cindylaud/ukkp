<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rename table kesaksian_kategori ke kesaksian_kategoris
        Schema::rename('kesaksian_kategori', 'kesaksian_kategoris');
    }

    public function down(): void
    {
        // Rename kembali kesaksian_kategoris ke kesaksian_kategori
        Schema::rename('kesaksian_kategoris', 'kesaksian_kategori');
    }
};
