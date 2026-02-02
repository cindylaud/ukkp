# Kode Lengkap - Normalisasi Pengkhotbah

## 1. Database Seeder (PengkhotbahSeeder.php)

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengkhotbah;

class PengkhotbahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Seed data awal pengkhotbah yang sering memberikan khotbah
     */
    public function run(): void
    {
        $pengkhotbahs = [
            'Ps. Henny Kristianus',
            'Ps. Gideon Simajuntak',
            'Ps. Michael Gunawan',
            'Ps. Amanda Zevannya',
            'Ev. Intan Sri',
            'Ps. Debby Basjir',
        ];

        foreach ($pengkhotbahs as $nama) {
            Pengkhotbah::firstOrCreate(
                ['nama_pengkhotbah' => $nama],
                ['nama_pengkhotbah' => $nama]
            );
        }
    }
}
```

---

## 2. Model: Pengkhotbah

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengkhotbah extends Model
{
    protected $table = 'pengkhotbahs';
    protected $primaryKey = 'id_pengkhotbah';
    protected $guarded = [];
    
    protected $fillable = [
        'nama_pengkhotbah',
    ];

    /**
     * Relasi ke khotbah (one to many)
     * Satu pengkhotbah bisa memiliki banyak khotbah
     */
    public function khotbahs(): HasMany
    {
        return $this->hasMany(Khotbah::class, 'id_pengkhotbah', 'id_pengkhotbah');
    }

    /**
     * Get khotbah count untuk statistik
     */
    public function getKhotbahCountAttribute(): int
    {
        return $this->khotbahs()->count();
    }

    /**
     * Scope untuk pencarian nama pengkhotbah
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where('nama_pengkhotbah', 'like', "%{$keyword}%");
    }

    /**
     * Order by nama secara default
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('nama_pengkhotbah');
    }
}
```

---

## 3. Model: Khotbah (Relevant Parts)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Khotbah extends Model
{
    protected $table = 'khotbahs';
    protected $primaryKey = 'id_khotbah';
    protected $guarded = [];
    
    protected $fillable = [
        'judul',
        'nama_pengkhotbah',
        'id_pengkhotbah',  // NEW: FK ke tabel pengkhotbahs
        'tanggal_khotbah',
        'audio_file',
        // ... other fields
    ];

    // ... other relations

    /**
     * Relasi ke pengkhotbah (many to one)
     * NEW: Untuk normalisasi data pengkhotbah
     */
    public function pengkhotbah(): BelongsTo
    {
        return $this->belongsTo(Pengkhotbah::class, 'id_pengkhotbah', 'id_pengkhotbah');
    }

    /**
     * Accessor untuk mendapatkan nama pengkhotbah dengan fallback
     * Prioritas:
     * 1. Dari relasi pengkhotbah (normalized)
     * 2. Dari kolom legacy nama_pengkhotbah (backward compatibility)
     */
    public function getNamaPengkhotbahDisplayAttribute(): string
    {
        // Jika ada relasi pengkhotbah, gunakan nama dari sana
        if ($this->pengkhotbah) {
            return $this->pengkhotbah->nama_pengkhotbah;
        }

        // Fallback ke kolom legacy untuk data lama
        return $this->nama_pengkhotbah ?? 'Tidak diketahui';
    }
}
```

---

## 4. Controller: KhotbahController (Updated Methods)

```php
<?php

namespace App\Http\Controllers;

use App\Models\Khotbah;
use App\Models\Pengkhotbah;  // NEW
use App\Models\TopikKhotbah;
use App\Models\AyatReferensi;
use App\Models\StatusKhotbah;
use App\Models\DoneKhotbah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class KhotbahController extends Controller
{
    /**
     * Get list of all topics
     */
    public function getTopics()
    {
        $topics = TopikKhotbah::all();
        return response()->json([
            'status' => 'success',
            'data' => $topics
        ]);
    }

    /**
     * NEW METHOD: Get list of all pengkhotbahs untuk dropdown form
     * Digunakan di form create/edit khotbah
     */
    public function getPengkhotbahs()
    {
        $pengkhotbahs = Pengkhotbah::orderBy('nama_pengkhotbah')->get();
        return response()->json([
            'status' => 'success',
            'data' => $pengkhotbahs
        ]);
    }

    /**
     * UPDATED: Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:200',
            'id_pengkhotbah' => 'required|exists:pengkhotbahs,id_pengkhotbah',  // NEW
            'audio_file' => 'required|file|mimes:mp3,wav|max:51200', // max 50MB
            'tanggal' => 'required|date',
            'topik_khotbah' => 'required|array',
            'topik_khotbah.*' => 'exists:topik_khotbahs,id_topik_khotbah',
            'ayat_referensi' => 'required|array',
            'ayat_referensi.*.kitab' => 'required|string',
            'ayat_referensi.*.pasal' => 'required|string',
            'ayat_referensi.*.ayat' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Upload audio file
            $audioPath = $request->file('audio_file')->store('khotbah/audio');

            // NEW: Get pengkhotbah untuk ambil nama_pengkhotbah (fallback)
            $pengkhotbah = Pengkhotbah::findOrFail($request->id_pengkhotbah);

            // Buat record khotbah
            $khotbah = new Khotbah();
            $khotbah->judul = $request->judul;
            $khotbah->id_pengkhotbah = $request->id_pengkhotbah;  // NEW
            // NEW: Set nama_pengkhotbah untuk backward compatibility/fallback
            $khotbah->nama_pengkhotbah = $pengkhotbah->nama_pengkhotbah;
            $khotbah->audio_file = $audioPath;
            $khotbah->tanggal = $request->tanggal;
            $khotbah->id_user = Auth::id();
            $khotbah->id_status_khotbah = \App\Models\StatusKhotbah::DRAFT;
            $khotbah->save();

            // Simpan topik khotbah
            $khotbah->topiks()->attach($request->topik_khotbah);

            // Simpan ayat referensi
            foreach ($request->ayat_referensi as $ayat) {
                $ayatRef = AyatReferensi::firstOrCreate([
                    'kitab' => $ayat['kitab'],
                    'pasal' => $ayat['pasal'],
                    'ayat' => $ayat['ayat']
                ]);
                $khotbah->ayatReferensis()->attach($ayatRef->id_ayat_referensi);
            }

            // Proses Speech-to-Text (akan diimplementasikan)
            $this->prosesTranskrip($khotbah);

            return response()->json([
                'status' => 'success',
                'message' => 'Khotbah berhasil diunggah dan sedang diproses',
                'data' => $khotbah
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Method lainnya tetap sama...
}
```

---

## 5. Migrations (Reference)

### Migration 1: Create Pengkhotbahs Table
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Membuat tabel master pengkhotbahs untuk normalisasi data
     */
    public function up(): void
    {
        Schema::create('pengkhotbahs', function (Blueprint $table) {
            $table->id('id_pengkhotbah');
            $table->string('nama_pengkhotbah', 150)->unique();
            $table->timestamps();
            
            // Index untuk performa pencarian
            $table->index('nama_pengkhotbah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengkhotbahs');
    }
};
```

### Migration 2: Add FK to Khotbahs Table
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom id_pengkhotbah sebagai FK ke tabel pengkhotbahs
     * AMAN: Tidak menghapus kolom nama_pengkhotbah lama (untuk fallback)
     */
    public function up(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            // Tambah kolom id_pengkhotbah setelah nama_pengkhotbah
            // nullable = true agar data lama tidak error
            $table->unsignedBigInteger('id_pengkhotbah')->nullable()->after('nama_pengkhotbah');
            
            // Foreign key dengan onDelete SET NULL
            // Jika pengkhotbah dihapus, khotbah tidak ikut terhapus, hanya FK-nya jadi NULL
            $table->foreign('id_pengkhotbah')
                  ->references('id_pengkhotbah')
                  ->on('pengkhotbahs')
                  ->onDelete('set null');
            
            // Index untuk performa query
            $table->index('id_pengkhotbah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            // Drop foreign key dulu sebelum drop column
            $table->dropForeign(['id_pengkhotbah']);
            $table->dropColumn('id_pengkhotbah');
        });
    }
};
```

---

## 6. Blade View Examples

### Example 1: Display with Fallback
```blade
<!-- Before -->
<span><i class="bi bi-person"></i> {{ $khotbah->nama_pengkhotbah }}</span>

<!-- After (with automatic fallback) -->
<span><i class="bi bi-person"></i> {{ $khotbah->nama_pengkhotbah_display }}</span>
```

### Example 2: Form Dropdown (Frontend - Vue/JS)
```html
<div class="form-group">
  <label for="id_pengkhotbah">Pengkhotbah</label>
  <select id="id_pengkhotbah" name="id_pengkhotbah" class="form-control" required>
    <option value="">-- Pilih Pengkhotbah --</option>
    <option v-for="pg in pengkhotbahs" :key="pg.id_pengkhotbah" :value="pg.id_pengkhotbah">
      {{ pg.nama_pengkhotbah }}
    </option>
  </select>
</div>

<script>
// Fetch pengkhotbahs
fetch('/api/pengkhotbahs')
  .then(r => r.json())
  .then(data => {
    this.pengkhotbahs = data.data;
  });
</script>
```

### Example 3: Form Dropdown (Blade)
```blade
<div class="form-group">
  <label for="id_pengkhotbah">Pengkhotbah *</label>
  <select 
    id="id_pengkhotbah" 
    name="id_pengkhotbah" 
    class="form-control @error('id_pengkhotbah') is-invalid @enderror"
    required>
    <option value="">-- Pilih Pengkhotbah --</option>
    @foreach($pengkhotbahs as $pg)
      <option 
        value="{{ $pg->id_pengkhotbah }}" 
        @if(old('id_pengkhotbah') == $pg->id_pengkhotbah) selected @endif>
        {{ $pg->nama_pengkhotbah }}
      </option>
    @endforeach
  </select>
  @error('id_pengkhotbah')
    <span class="invalid-feedback">{{ $message }}</span>
  @enderror
</div>
```

---

## 7. API Routes (Tambahkan ke routes/api.php)

```php
// Get semua pengkhotbahs untuk dropdown
Route::get('/pengkhotbahs', [KhotbahController::class, 'getPengkhotbahs']);

// atau dalam middleware auth:api jika diperlukan
Route::middleware('auth:api')->group(function () {
    Route::post('/khotbah', [KhotbahController::class, 'store']);
    // ... routes lainnya
});
```

---

## 8. Backward Compatibility - Usage Examples

### Case 1: Data Lama (id_pengkhotbah = NULL)
```php
$khotbah = Khotbah::first(); // Data dari sebelum implementasi
// $khotbah->id_pengkhotbah = NULL
// $khotbah->nama_pengkhotbah = "Ps. Henny Kristianus"

// Accessor fallback:
echo $khotbah->nama_pengkhotbah_display;
// Output: "Ps. Henny Kristianus" (dari kolom legacy)
```

### Case 2: Data Baru (id_pengkhotbah = 1)
```php
$khotbah = Khotbah::latest()->first(); // Data setelah implementasi
// $khotbah->id_pengkhotbah = 1
// $khotbah->nama_pengkhotbah = "Ps. Henny Kristianus" (copy dari relasi)

// Accessor menggunakan relasi:
echo $khotbah->nama_pengkhotbah_display;
// Output: "Ps. Henny Kristianus" (dari Pengkhotbah::find(1))
```

---

## 9. Testing Commands

```bash
# Check migration status
php artisan migrate:status

# Run migrations
php artisan migrate

# Seed pengkhotbahs
php artisan db:seed --class=PengkhotbahSeeder

# Test API endpoint
curl http://localhost:8000/api/pengkhotbahs

# Test in tinker
php artisan tinker
>>> $pg = Pengkhotbah::first();
>>> $pg->nama_pengkhotbah;
>>> $pg->khotbahs()->count();

# Check relations
>>> $khotbah = Khotbah::with('pengkhotbah')->first();
>>> $khotbah->pengkhotbah->nama_pengkhotbah;
>>> $khotbah->nama_pengkhotbah_display;
```

---

**Status:** Ready for Production  
**Last Updated:** February 2, 2026
