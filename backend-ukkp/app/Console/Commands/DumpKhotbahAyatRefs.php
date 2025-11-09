<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DumpKhotbahAyatRefs extends Command
{
    protected $signature = 'dump:khotbah-ayat-refs';
    protected $description = 'List khotbah judul and attached ayat referensi (kitab pasal:ayat).';

    public function handle(): int
    {
        $rows = DB::table('khotbahs')->select('id_khotbah','judul')->whereIn('judul', [
            'Kerendahan Hati yang Mengangkat Hidup',
            'Ketekunan dalam Doa yang Mengubahkan',
            'Pengampunan yang Membebaskan Hati',
        ])->get();
        foreach ($rows as $r) {
            $ayatList = DB::table('ayat_referensi_khotbahs as ark')
                ->join('ayat_referensis as ar','ar.id_ayat_referensi','=','ark.id_ayat_referensi')
                ->where('ark.id_khotbah',$r->id_khotbah)
                ->select('ar.kitab','ar.pasal','ar.ayat')
                ->orderBy('ar.kitab')
                ->orderBy('ar.pasal')
                ->orderBy('ar.ayat')
                ->get();
            $this->info('Khotbah: '.$r->judul.' ('.$ayatList->count().' ayat)');
            foreach ($ayatList as $a) {
                $this->line('  - '.$a->kitab.' '.$a->pasal.':'.$a->ayat);
            }
        }
        return Command::SUCCESS;
    }
}
