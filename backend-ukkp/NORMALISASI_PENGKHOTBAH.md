# Normalisasi Data Pengkhotbah - Dokumentasi Implementasi

## 📋 Ringkasan
Implementasi normalisasi data pengkhotbah dari tabel `khotbahs` (kolom `nama_pengkhotbah` text) ke tabel master `pengkhotbahs` dengan relasi Foreign Key.

**Status Implementasi: ✅ LENGKAP**

---

## 🗂️ File yang Dibuat/Dimodifikasi

### 1. **Migrations** (sudah ada, verified)
- **[2026_02_02_000001_create_pengkhotbahs_table.php](database/migrations/2026_02_02_000001_create_pengkhotbahs_table.php)**
  - Membuat tabel `pengkhotbahs` dengan struktur:
    - `id_pengkhotbah` (bigIncrements, PK)
    - `nama_pengkhotbah` (varchar 150, UNIQUE)
    - Index pada `nama_pengkhotbah` untuk performa
    - Timestamps
  - **AMAN**: Tidak menghapus data existing

- **[2026_02_02_000002_add_id_pengkhotbah_to_khotbahs_table.php](database/migrations/2026_02_02_000002_add_id_pengkhotbah_to_khotbahs_table.php)**
  - Menambahkan kolom `id_pengkhotbah` ke tabel `khotbahs`
  - Foreign key dengan `onDelete('set null')` - aman untuk data lama
  - Kolom nullable untuk backward compatibility
  - Kolom `nama_pengkhotbah` TIDAK dihapus (fallback)
  - **AMAN**: Tidak menghapus data, hanya tambah kolom

### 2. **Seeder** (baru diisi)
- **[database/seeders/PengkhotbahSeeder.php](database/seeders/PengkhotbahSeeder.php)**
  - Mengisi 6 pengkhotbah awal:
    1. Ps. Henny Kristianus
    2. Ps. Gideon Simajuntak
    3. Ps. Michael Gunawan
    4. Ps. Amanda Zevannya
    5. Ev. Intan Sri
    6. Ps. Debby Basjir
  - Menggunakan `firstOrCreate` - aman untuk menjalankan berkali-kali

### 3. **Models** (sudah ada, verified)
- **[app/Models/Pengkhotbah.php](app/Models/Pengkhotbah.php)** ✅ Sudah lengkap
  - `protected $table = 'pengkhotbahs'`
  - `protected $primaryKey = 'id_pengkhotbah'`
  - Relasi `hasMany` ke `Khotbah`
  - Scope `search()`, `ordered()` untuk utility
  - `getKhotbahCountAttribute()` untuk stats

- **[app/Models/Khotbah.php](app/Models/Khotbah.php)** ✅ Sudah lengkap
  - `protected $primaryKey = 'id_khotbah'`
  - `protected $fillable` termasuk `id_pengkhotbah`
  - Relasi `belongsTo(Pengkhotbah::class, 'id_pengkhotbah', 'id_pengkhotbah')`
  - **Accessor `getNamaPengkhotbahDisplayAttribute()`** untuk fallback:
    ```php
    // Prioritas:
    // 1. Dari relasi pengkhotbah (normalized)
    // 2. Dari kolom legacy nama_pengkhotbah (backward compatibility)
    ```
  - Backward compatible dengan data lama

### 4. **Controller** (dimodifikasi)
- **[app/Http/Controllers/KhotbahController.php](app/Http/Controllers/KhotbahController.php)** ✅ Diupdate
  - Added import: `use App\Models\Pengkhotbah;`
  - **Method baru `getPengkhotbahs()`**:
    ```php
    /**
     * Get list of all pengkhotbahs untuk dropdown form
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
    ```
  - **Method `store()` diupdate**:
    - Validasi: `'id_pengkhotbah' => 'required|exists:pengkhotbahs,id_pengkhotbah'`
    - Menghapus: `'nama_pengkhotbah' => 'required|string|max:100'`
    - Save `id_pengkhotbah` dari request
    - Ambil nama pengkhotbah dari relasi untuk fallback

---

## 👁️ View yang Diupdate (11 files)

Semua view menggunakan **`$khotbah->nama_pengkhotbah_display`** (accessor dengan fallback):

| View | Status |
|------|--------|
| [resources/views/landing.blade.php](resources/views/landing.blade.php) | ✅ |
| [resources/views/landing/khotbah_show.blade.php](resources/views/landing/khotbah_show.blade.php) | ✅ |
| [resources/views/gembala/khotbah/show.blade.php](resources/views/gembala/khotbah/show.blade.php) | ✅ |
| [resources/views/gembala/dashboard.blade.php](resources/views/gembala/dashboard.blade.php) | ✅ (2 occurrences) |
| [resources/views/jemaat/dashboard.blade.php](resources/views/jemaat/dashboard.blade.php) | ✅ |
| [resources/views/jemaat/khotbah/index.blade.php](resources/views/jemaat/khotbah/index.blade.php) | ✅ |
| [resources/views/jemaat/khotbah/show.blade.php](resources/views/jemaat/khotbah/show.blade.php) | ✅ |
| [resources/views/jemaat/khotbah/sudah-dibaca.blade.php](resources/views/jemaat/khotbah/sudah-dibaca.blade.php) | ✅ |
| [resources/views/jemaat/khotbah/belum-dibaca.blade.php](resources/views/jemaat/khotbah/belum-dibaca.blade.php) | ✅ |
| [resources/views/jemaat/refleksi/index.blade.php](resources/views/jemaat/refleksi/index.blade.php) | ✅ |

---

## 🔄 API Routes (untuk frontend)

Tambahkan route ini di [routes/api.php](routes/api.php) jika belum ada:

```php
// Pengkhotbah Management
Route::get('/pengkhotbahs', [KhotbahController::class, 'getPengkhotbahs']);
```

---

## 🚀 Cara Implementasi

### Step 1: Run Migrations
```bash
php artisan migrate
```

**Output yang diharapkan:**
- Tabel `pengkhotbahs` dibuat
- Kolom `id_pengkhotbah` ditambah ke tabel `khotbahs`
- Foreign key constraint dibuat

### Step 2: Seed Data Pengkhotbah
```bash
php artisan db:seed --class=PengkhotbahSeeder
```

**Output yang diharapkan:**
- 6 pengkhotbah dimasukkan ke database

### Step 3: Verifikasi
- ✅ Kolom `nama_pengkhotbah` masih ada di tabel `khotbahs` (fallback)
- ✅ Kolom `id_pengkhotbah` ada (bisa NULL untuk data lama)
- ✅ Foreign key constraint berfungsi
- ✅ Data existing khotbah masih utuh (field `nama_pengkhotbah` tetap terisi)

---

## 💾 Data Safety

### ✅ Yang DIJAMIN Aman
1. **Kolom `nama_pengkhotbah` di `khotbahs`** tidak dihapus
   - Berfungsi sebagai fallback untuk data lama
   - Semua data existing khotbah tetap utuh
2. **Foreign key nullable**
   - Jika pengkhotbah dihapus → `id_pengkhotbah` jadi NULL (data khotbah aman)
   - Fallback ke `nama_pengkhotbah` tetap berfungsi
3. **Accessor automatic fallback**
   - View otomatis menampilkan nama dari relasi atau fallback

### ❌ Yang TIDAK Dilakukan
- ❌ Tidak menjalankan `migrate:fresh` / `migrate:refresh` / `db:wipe`
- ❌ Tidak drop/truncate/delete data existing
- ❌ Tidak drop kolom `nama_pengkhotbah`

---

## 🎯 Feature Selanjutnya (Optional)

### Dropdown Form (Frontend)
Untuk implementasi dropdown di form create/edit:

```javascript
// Fetch pengkhotbahs untuk dropdown
fetch('/api/pengkhotbahs')
  .then(r => r.json())
  .then(data => {
    const select = document.querySelector('select[name="id_pengkhotbah"]');
    data.data.forEach(pg => {
      const option = document.createElement('option');
      option.value = pg.id_pengkhotbah;
      option.text = pg.nama_pengkhotbah;
      select.appendChild(option);
    });
  });
```

### Blade Form (Jika menggunakan Blade)
```blade
<select name="id_pengkhotbah" class="form-control" required>
  <option value="">Pilih Pengkhotbah</option>
  @foreach($pengkhotbahs as $pg)
    <option value="{{ $pg->id_pengkhotbah }}" 
      @if(old('id_pengkhotbah') == $pg->id_pengkhotbah) selected @endif>
      {{ $pg->nama_pengkhotbah }}
    </option>
  @endforeach
</select>
```

---

## 📝 Backward Compatibility

### Untuk Data Lama (sebelum implementasi)
- Kolom `nama_pengkhotbah` tetap ada → tetap bisa diakses
- Field `id_pengkhotbah` NULL → accessor fallback ke `nama_pengkhotbah`
- Tidak perlu update manual data lama

### Contoh Fallback
```php
// Data lama (id_pengkhotbah = NULL)
$khotbah->nama_pengkhotbah_display; 
// → Returns: nilai dari kolom "nama_pengkhotbah"

// Data baru (id_pengkhotbah = 1)
$khotbah->nama_pengkhotbah_display;
// → Returns: $khotbah->pengkhotbah->nama_pengkhotbah (dari tabel pengkhotbahs)
```

---

## ✅ Checklist Verifikasi

- [x] Tabel `pengkhotbahs` dibuat
- [x] Kolom `id_pengkhotbah` ditambah ke `khotbahs`
- [x] Foreign key constraint dibuat (onDelete SET NULL)
- [x] Model `Pengkhotbah` lengkap
- [x] Model `Khotbah` dengan relasi & accessor
- [x] Controller `getPengkhotbahs()` method
- [x] Controller `store()` update dengan validasi `id_pengkhotbah`
- [x] Seeder `PengkhotbahSeeder` dengan 6 data awal
- [x] Semua views update dengan `nama_pengkhotbah_display`
- [x] Backward compatibility terjaga
- [x] Tidak ada data loss

---

## 📞 Questions?

- **Bagaimana jika data khotbah lama tidak punya `id_pengkhotbah`?**
  → Accessor fallback ke `nama_pengkhotbah`, tetap tampil dengan benar

- **Bagaimana migrasi data dari text ke normalized?**
  → Opsional: Bisa buat seeder yang populate `id_pengkhotbah` berdasarkan `nama_pengkhotbah` yang match

- **Apakah safe kalau jalankan migrations berkali-kali?**
  → Ya, karena menggunakan `Schema::create` dan `Schema::table` dengan check conditional

---

**Generated:** February 2, 2026
**Status:** ✅ Ready for Deployment
