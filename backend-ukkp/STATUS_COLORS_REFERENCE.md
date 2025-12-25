# Status Khotbah - Single Source of Truth

## 📋 Tabel Warna Status (FINAL)

| ID | Status             | Warna UI      | Hex Code  | Text Color |
|----|--------------------|---------------|-----------|------------|
| 1  | Draft              | Abu muda      | #E5E7EB   | #374151    |
| 2  | Edit Admin         | Biru muda     | #BFDBFE   | #1E3A8A    |
| 3  | Validasi Gembala   | Ungu muda     | #E9D5FF   | #6B21A8    |
| 4  | Siap Publish       | Kuning lembut | #FEF3C7   | #92400E    |
| 5  | Dipublish          | Biru tua      | #1E3A8A   | #FFFFFF    |

## 🎯 Single Source of Truth

**Lokasi:** `app/Models/Khotbah.php` → method `getStatusDisplay()`

```php
public function getStatusDisplay(): array
{
    $statusId = $this->id_status_khotbah;
    $statusLabel = $this->statusKhotbah->nama_status ?? 'Draft';

    return match($statusId) {
        StatusKhotbah::DRAFT => [
            'label' => $statusLabel,
            'bg' => '#E5E7EB',
            'text' => '#374151'
        ],
        StatusKhotbah::EDIT_ADMIN => [
            'label' => $statusLabel,
            'bg' => '#BFDBFE',
            'text' => '#1E3A8A'
        ],
        StatusKhotbah::REVISI_GEMBALA => [
            'label' => $statusLabel,
            'bg' => '#E9D5FF',
            'text' => '#6B21A8'
        ],
        StatusKhotbah::SIAP_DIPUBLIKASI => [
            'label' => $statusLabel,
            'bg' => '#FEF3C7',
            'text' => '#92400E'
        ],
        StatusKhotbah::DIPUBLIKASI => [
            'label' => $statusLabel,
            'bg' => '#1E3A8A',
            'text' => '#FFFFFF'
        ],
        default => [
            'label' => $statusLabel,
            'bg' => '#E5E7EB',
            'text' => '#374151'
        ]
    };
}
```

## 📝 Cara Pakai di Blade

### ✅ BENAR - Gunakan getStatusDisplay()

```blade
@php
    $statusDisplay = $khotbah->getStatusDisplay();
@endphp

<span class="badge" style="background-color: {{ $statusDisplay['bg'] }}; color: {{ $statusDisplay['text'] }}; border: none;">
    {{ $statusDisplay['label'] }}
</span>
```

### ❌ SALAH - Jangan hardcode warna

```blade
{{-- JANGAN SEPERTI INI --}}
@php
    $statusBadge = match($khotbah->statusKhotbah->nama_status) {
        'Draft' => 'secondary',
        'Edit Admin' => 'warning',
        // ...
    };
@endphp
<span class="badge bg-{{ $statusBadge }}">...</span>
```

## 📄 File yang Sudah Refactored

✅ **Admin Pages:**
- `resources/views/admin/khotbah/index.blade.php` - List khotbah
- `resources/views/admin/khotbah/show.blade.php` - Detail khotbah
- `resources/views/admin/khotbah/edit.blade.php` - Edit khotbah
- `resources/views/admin/dashboard.blade.php` - Dashboard pending khotbah

✅ **Gembala Pages:**
- `resources/views/gembala/khotbah/show.blade.php` - Detail & revisi khotbah

## 🎨 Konsistensi Warna

**Status 1-4:** Text gelap (#374151, #1E3A8A, #6B21A8, #92400E)  
**Status 5:** Text putih (#FFFFFF) karena background gelap

## 🚀 Keuntungan Pendekatan Ini

1. **Single Source of Truth** - Semua warna di satu tempat
2. **Consistency** - Warna sama di semua halaman (admin & gembala)
3. **Easy Maintenance** - Ubah sekali, apply di mana-mana
4. **No Bootstrap Dependencies** - Tidak tergantung bg-primary, bg-success, dll
5. **Accessible** - Kontras warna sudah diatur optimal

## 🔧 Cara Update Warna

**Jika ingin ganti warna status:**

1. Edit HANYA file `app/Models/Khotbah.php`
2. Ubah hex code di method `getStatusDisplay()`
3. Simpan & refresh browser
4. ✅ Semua halaman otomatis update!

**JANGAN** edit warna di Blade files secara manual.
