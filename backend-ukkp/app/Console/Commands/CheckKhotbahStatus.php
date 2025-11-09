<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckKhotbahStatus extends Command
{
    protected $signature = 'check:khotbah-status';
    protected $description = 'Check latest khotbah entries and their status';

    public function handle(): int
    {
        $khotbahs = DB::table('khotbahs as k')
            ->leftJoin('status_khotbahs as s', 'k.id_status_khotbah', '=', 's.id_status_khotbah')
            ->select('k.id_khotbah', 'k.judul', 'k.tanggal_khotbah', 'k.id_status_khotbah', 's.nama_status')
            ->orderBy('k.id_khotbah', 'desc')
            ->limit(10)
            ->get();

        $this->info('Latest 10 Khotbah in database:');
        $this->newLine();

        foreach ($khotbahs as $k) {
            $this->line("ID: {$k->id_khotbah}");
            $this->line("Judul: {$k->judul}");
            $this->line("Tanggal: {$k->tanggal_khotbah}");
            $this->line("Status ID: {$k->id_status_khotbah} ({$k->nama_status})");
            $this->newLine();
        }

        return Command::SUCCESS;
    }
}
