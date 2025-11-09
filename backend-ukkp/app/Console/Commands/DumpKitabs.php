<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DumpKitabs extends Command
{
    protected $signature = 'dump:kitabs {--limit=50}';
    protected $description = 'Dump distinct kitab values from ayat_referensis table.';

    public function handle(): int
    {
        $limit = (int)$this->option('limit');
        $kitabs = DB::table('ayat_referensis')->select('kitab')->distinct()->orderBy('kitab')->limit($limit)->pluck('kitab')->all();
        $this->info('Distinct kitab values (limit '.$limit.'):');
        foreach ($kitabs as $k) {
            $this->line('- '.$k);
        }
        return Command::SUCCESS;
    }
}
