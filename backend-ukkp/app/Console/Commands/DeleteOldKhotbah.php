<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DeleteOldKhotbah extends Command
{
    protected $signature = 'delete:old-khotbah {--ids=}';
    protected $description = 'Delete old khotbah by IDs including their pivot relations';

    public function handle(): int
    {
        $idsInput = $this->option('ids');
        if (!$idsInput) {
            $this->error('Please provide --ids parameter (comma-separated)');
            return Command::FAILURE;
        }

        $ids = array_map('intval', explode(',', $idsInput));
        
        // Show khotbah to be deleted
        $khotbahs = DB::table('khotbahs')->whereIn('id_khotbah', $ids)->get(['id_khotbah', 'judul']);
        
        if ($khotbahs->isEmpty()) {
            $this->info('No khotbah found with those IDs.');
            return Command::SUCCESS;
        }

        $this->info('Khotbah to be deleted:');
        foreach ($khotbahs as $k) {
            $this->line("- ID {$k->id_khotbah}: {$k->judul}");
        }

        if (!$this->confirm('Are you sure you want to delete these khotbah?')) {
            $this->info('Deletion cancelled.');
            return Command::SUCCESS;
        }

        // Delete pivot relations first
        DB::table('khotbah_topiks')->whereIn('id_khotbah', $ids)->delete();
        DB::table('ayat_referensi_khotbahs')->whereIn('id_khotbah', $ids)->delete();
        
        // Delete related activities
        DB::table('refleksis')->whereIn('id_khotbah', $ids)->delete();
        DB::table('suka_khotbahs')->whereIn('id_khotbah', $ids)->delete();
        DB::table('simpan_khotbahs')->whereIn('id_khotbah', $ids)->delete();
        DB::table('selesai_khotbahs')->whereIn('id_khotbah', $ids)->delete();
        
        // Finally delete khotbah
        $deleted = DB::table('khotbahs')->whereIn('id_khotbah', $ids)->delete();

        $this->info("Successfully deleted {$deleted} khotbah and their relations.");
        
        return Command::SUCCESS;
    }
}
