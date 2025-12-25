<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Khotbah;
use App\Models\User;

class TestKhotbahActions extends Command
{
    protected $signature = 'test:khotbah-actions {user_id} {khotbah_id}';
    protected $description = 'Test like/bookmark/done actions for debugging';

    public function handle(): int
    {
        $userId = $this->argument('user_id');
        $khotbahId = $this->argument('khotbah_id');

        $user = User::find($userId);
        if (!$user) {
            $this->error("User {$userId} not found");
            return Command::FAILURE;
        }

        $khotbah = Khotbah::find($khotbahId);
        if (!$khotbah) {
            $this->error("Khotbah {$khotbahId} not found");
            return Command::FAILURE;
        }

        $this->info("Testing for User: {$user->nama} (ID: {$userId})");
        $this->info("Khotbah: {$khotbah->judul} (ID: {$khotbahId})");
        $this->newLine();

        // Test Like
        try {
            $like = $user->likeKhotbahs()->create(['id_khotbah' => $khotbahId]);
            $this->info("✓ Like created: ID {$like->id_suka_khotbah}");
        } catch (\Exception $e) {
            $this->error("✗ Like failed: " . $e->getMessage());
        }

        // Test Bookmark
        try {
            $bookmark = $user->bookmarkKhotbahs()->create(['id_khotbah' => $khotbahId]);
            $this->info("✓ Bookmark created: ID {$bookmark->id_simpan}");
        } catch (\Exception $e) {
            $this->error("✗ Bookmark failed: " . $e->getMessage());
        }

        // Test Done
        try {
            $done = $user->doneKhotbahs()->create(['id_khotbah' => $khotbahId]);
            $this->info("✓ Done created: ID {$done->id_selesai}");
        } catch (\Exception $e) {
            $this->error("✗ Done failed: " . $e->getMessage());
        }

        $this->newLine();
        $this->info('Test completed. Check results above.');

        return Command::SUCCESS;
    }
}
