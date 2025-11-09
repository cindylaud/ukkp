<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Turn off FK checks to allow remapping primary keys safely
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        $pubId = DB::table('status_kesaksians')->where('nama_status', 'Dipublikasikan')->value('id_status_kesaksian');
        $dilId = DB::table('status_kesaksians')->where('nama_status', 'Dilaporkan')->value('id_status_kesaksian');

        // If rows exist, remap to canonical IDs
        if ($pubId && $pubId != 1) {
            // Update parent PK first
            DB::table('status_kesaksians')->where('id_status_kesaksian', $pubId)->update(['id_status_kesaksian' => 1]);
            // Then update children FKs
            DB::table('kesaksians')->where('id_status_kesaksian', $pubId)->update(['id_status_kesaksian' => 1]);
        }

        if ($dilId && $dilId != 2) {
            DB::table('status_kesaksians')->where('id_status_kesaksian', $dilId)->update(['id_status_kesaksian' => 2]);
            DB::table('kesaksians')->where('id_status_kesaksian', $dilId)->update(['id_status_kesaksian' => 2]);
        }

        // Normalize AUTO_INCREMENT
        DB::statement('ALTER TABLE status_kesaksians AUTO_INCREMENT = 3');

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        // Intentionally left blank: we don't know prior IDs deterministically.
        // If needed, you can manually map back by editing this migration.
    }
};
