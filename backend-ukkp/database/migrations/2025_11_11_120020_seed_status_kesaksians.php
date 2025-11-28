<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
	public function up(): void
	{
		$statuses = [
			'pending',
			'approved',
			'rejected',
			'Dipublikasikan',
			'Dilaporkan',
			'Dihapus',
		];

		foreach ($statuses as $name) {
			$exists = DB::table('status_kesaksians')->where('nama_status', $name)->exists();
			if (!$exists) {
				DB::table('status_kesaksians')->insert([
					'nama_status' => $name,
					'created_at' => now(),
					'updated_at' => now(),
				]);
			}
		}
	}

	public function down(): void
	{
		$statuses = [
			'pending',
			'approved',
			'rejected',
			'Dipublikasikan',
			'Dilaporkan',
			'Dihapus',
		];

		DB::table('status_kesaksians')->whereIn('nama_status', $statuses)->delete();
	}
};

