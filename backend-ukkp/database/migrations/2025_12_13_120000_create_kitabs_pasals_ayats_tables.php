<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kitabs')) {
            Schema::create('kitabs', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100)->unique();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pasals')) {
            Schema::create('pasals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kitab_id')->constrained('kitabs')->cascadeOnDelete();
                $table->unsignedSmallInteger('nomor');
                $table->timestamps();
                $table->unique(['kitab_id', 'nomor']);
            });
        }

        if (!Schema::hasTable('ayats')) {
            Schema::create('ayats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pasal_id')->constrained('pasals')->cascadeOnDelete();
                $table->string('ayat', 20);
                $table->text('firman')->nullable();
                // Link back to legacy ayat_referensis (if exists) for pivot sync
                $table->unsignedBigInteger('ayat_referensi_id')->nullable()->unique();
                $table->timestamps();
                $table->unique(['pasal_id', 'ayat']);
            });
        }

        // Backfill from existing ayat_referensis if available
        if (Schema::hasTable('ayat_referensis')) {
            $kitabMap = [];
            $pasalMap = [];

            // Insert kitabs (distinct)
            $kitabNames = DB::table('ayat_referensis')->select('kitab')->distinct()->get();
            foreach ($kitabNames as $row) {
                $kitabName = trim($row->kitab);
                if (!$kitabName) continue;
                $kitabId = DB::table('kitabs')->where('nama', $kitabName)->value('id');
                if (!$kitabId) {
                    $kitabId = DB::table('kitabs')->insertGetId([
                        'nama' => $kitabName,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                $kitabMap[$kitabName] = $kitabId;
            }

            // Insert pasals per kitab
            $pasalRows = DB::table('ayat_referensis')->select('kitab', 'pasal')->distinct()->get();
            foreach ($pasalRows as $row) {
                $kitabName = trim($row->kitab);
                $pasalNum = is_numeric($row->pasal) ? (int)$row->pasal : (int)preg_replace('/\D+/', '', $row->pasal);
                if (!$kitabName || !$pasalNum) continue;
                $kitabId = $kitabMap[$kitabName] ?? null;
                if (!$kitabId) continue;
                $existing = DB::table('pasals')->where(['kitab_id' => $kitabId, 'nomor' => $pasalNum])->value('id');
                if (!$existing) {
                    $existing = DB::table('pasals')->insertGetId([
                        'kitab_id' => $kitabId,
                        'nomor' => $pasalNum,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                $pasalMap[$kitabName][$row->pasal] = $existing;
            }

            // Insert ayats with mapping to legacy id
            $ayatRows = DB::table('ayat_referensis')->select('id_ayat_referensi', 'kitab', 'pasal', 'ayat', 'firman')->get();
            foreach ($ayatRows as $row) {
                $kitabName = trim($row->kitab);
                $pasalKey = $row->pasal;
                $pasalId = $pasalMap[$kitabName][$pasalKey] ?? null;
                if (!$pasalId) continue;
                $ayatNum = $row->ayat;
                $existing = DB::table('ayats')->where(['pasal_id' => $pasalId, 'ayat' => $ayatNum])->value('id');
                if ($existing) {
                    DB::table('ayats')->where('id', $existing)->update([
                        'ayat_referensi_id' => $row->id_ayat_referensi,
                        'firman' => $row->firman,
                        'updated_at' => now(),
                    ]);
                    continue;
                }
                DB::table('ayats')->insert([
                    'pasal_id' => $pasalId,
                    'ayat' => $ayatNum,
                    'firman' => $row->firman,
                    'ayat_referensi_id' => $row->id_ayat_referensi,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ayats')) {
            Schema::dropIfExists('ayats');
        }
        if (Schema::hasTable('pasals')) {
            Schema::dropIfExists('pasals');
        }
        if (Schema::hasTable('kitabs')) {
            Schema::dropIfExists('kitabs');
        }
    }
};
