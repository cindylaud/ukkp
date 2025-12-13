# Ayat Referensi Range - Quick Reference Card

## 🎯 What It Does
Adds support for selecting a **range of ayats** (e.g., Mat 1:15-17) with preview and duplicate prevention.

## 🔧 Key Components

| Component | File | Purpose |
|-----------|------|---------|
| Service | `app/Services/AyatReferensiService.php` | Business logic for range operations |
| API | `app/Http/Controllers/Api/AlkitabController.php` | REST endpoints for alkitab data |
| Admin Controller | `app/Http/Controllers/Admin/AdminKhotbahController.php` | AJAX endpoints for admin |
| Gembala Controller | `app/Http/Controllers/Gembala/KhotbahController.php` | AJAX endpoints for gembala |
| Routes | `routes/web.php` | Maps endpoints to controllers |
| View | `resources/views/admin/khotbah/edit.blade.php` | Form UI + JavaScript |

## 📡 API Endpoints

### Public API
| Method | Endpoint | Purpose |
|--------|----------|---------|
| GET | `/api/alkitab/pasal?kitab=Mat` | List of pasal numbers |
| GET | `/api/alkitab/ayat?kitab=Mat&pasal=1` | List of ayat numbers |
| GET | `/api/alkitab/firman?...&ayat_mulai=1&ayat_selesai=5` | Concatenated firman text |

### Admin AJAX
| Method | Endpoint | Purpose |
|--------|----------|---------|
| POST | `/admin/khotbah/{id}/ayat-range` | Add ayat range |
| DELETE | `/admin/khotbah/{id}/ayat` | Remove single ayat |
| GET | `/admin/khotbah/{id}/ayat-list` | Load existing ayats |

### Gembala AJAX (same, different prefix)
| Method | Endpoint | Purpose |
|--------|----------|---------|
| POST | `/gembala/khotbah/{id}/ayat-range` | Add ayat range |
| DELETE | `/gembala/khotbah/{id}/ayat` | Remove single ayat |
| GET | `/gembala/khotbah/{id}/ayat-list` | Load existing ayats |

## 🔄 Main Flow

```
1. User selects Kitab (shows nama_lengkap: "Matius")
   ↓
2. User enters Pasal number (e.g., 1)
   ↓
3. User enters Ayat Mulai (e.g., 15)
   ↓
4. User enters Ayat Selesai - OPTIONAL (e.g., 17)
   ↓
5. User clicks "Preview"
   ↓ (Fetches /api/alkitab/firman)
   ↓
6. Yellow section shows firman text
   ↓
7. User clicks "Tambah Ayat"
   ↓ (POST to /admin/khotbah/{id}/ayat-range)
   ↓
8. Badge appears: "Mat 1:15–17"
   ↓
9. Form clears, repeat or submit form
```

## 🗂️ Database Tables

| Table | Purpose | Operations |
|-------|---------|------------|
| `ayat_referensis` | Verse data source | SELECT only |
| `ayat_referensi_khotbahs` | Many-to-many pivot | INSERT, DELETE |

When adding range 1:15-17:
- Finds 3 rows in `ayat_referensis`
- Creates 3 pivot records in `ayat_referensi_khotbahs`

## ✅ Validation

**Frontend**:
- Kitab: required (dropdown)
- Pasal: required (number ≥ 1)
- Ayat Mulai: required (number ≥ 1)
- Ayat Selesai: optional (defaults to ayat_mulai)
- Duplicate check: prevent same range twice

**Backend**:
- Same validation as frontend
- Also checks: ayat exists in DB
- Counts: duplicates, not found

## 📦 Response Examples

### Add Ayat Success
```json
{
  "success": true,
  "message": "Berhasil menyimpan 3 ayat",
  "count": 3,
  "duplicates": 0,
  "notFound": 0
}
```

### Firman Preview
```json
{
  "firman": "[15] Text...\n\n[16] Text...\n\n[17] Text...",
  "range": "15–17",
  "count": 3
}
```

## 🚀 Quick Test

1. Go to: `http://localhost:8000/admin/khotbah/{id}/edit`
2. Scroll to "Ayat Referensi" section
3. Fill form:
   - Kitab: Select "Matius"
   - Pasal: 1
   - Ayat Mulai: 1
   - Ayat Selesai: (empty for single)
4. Click "Preview"
5. Yellow box appears with text
6. Click "Tambah Ayat"
7. Badge appears: "Mat 1:1"

## 🔧 Common Issues & Fixes

| Issue | Cause | Solution |
|-------|-------|----------|
| Preview empty | API error | Check `/api/alkitab/firman` endpoint |
| Can't add ayat | Duplicate | Try different range |
| List doesn't load | Fetch error | Check browser console |
| Kitab empty | No data | Check Kitab model & DB |

## 💾 How Data Is Saved

When clicking "Kirim ke Gembala":
- ✅ Ayats already saved via AJAX (no form submission needed)
- ✅ Text fields (transkrip, ringkasan) saved with form POST
- ✅ All operations use transactions (if applicable)

## 🧠 Key Design Decisions

1. **Separate fields for ayat preview** - Don't mix dropdown with text
2. **API returns numbers only** - Keeps dropdown clean
3. **Range stored as individual pivots** - Easier to query/delete
4. **Duplicate prevention at 2 levels** - Frontend + backend
5. **Service layer** - Reusable logic for both Admin & Gembala

## 📚 Documentation Files

| File | Contents |
|------|----------|
| `AYAT_REFERENSI_IMPLEMENTATION.md` | Complete technical guide |
| `AYAT_REFERENSI_SUMMARY.md` | What was implemented |
| `AYAT_REFERENSI_VERIFICATION.md` | Verification checklist |
| `CODE_CHANGES_DETAILED.md` | Detailed code changes |
| `AYAT_REFERENSI_QUICK_REFERENCE.md` | This file |

## 🎓 Learning Path

1. **Start here**: `AYAT_REFERENSI_SUMMARY.md`
2. **Then read**: `AYAT_REFERENSI_IMPLEMENTATION.md`
3. **For coding**: `CODE_CHANGES_DETAILED.md`
4. **To test**: `AYAT_REFERENSI_VERIFICATION.md`
5. **When stuck**: Search this quick ref

## ⚡ Pro Tips

### Debugging API
```bash
# Test firman endpoint
curl "http://localhost:8000/api/alkitab/firman?kitab=Mat&pasal=1&ayat_mulai=15&ayat_selesai=17"

# Check if returns proper JSON
```

### Check Service
```php
// In tinker or code
use App\Services\AyatReferensiService;
use App\Models\Khotbah;

$khotbah = Khotbah::find(42);
$result = AyatReferensiService::addRange($khotbah, 'Mat', 1, 15, 17);
dd($result);
```

### Clear Cache
```bash
php artisan cache:clear
php artisan route:cache
```

## 🚦 Status Indicators

✅ = Complete
🔄 = In progress
⏳ = TODO
❌ = Blocked

**Current Status**: ✅ Complete, ready for testing

## 📞 Support Queries

**Q: How do I add a single ayat?**
A: Leave "Ayat Selesai" empty. It defaults to "Ayat Mulai".

**Q: Can I add same range twice?**
A: No. Frontend checks and shows alert. Backend also prevents.

**Q: Where is data stored?**
A: In `ayat_referensi_khotbahs` pivot table. One row per ayat.

**Q: How do I delete an ayat?**
A: Click the red "Hapus" button on the badge.

**Q: Does it work for both Admin and Gembala?**
A: Yes. Both have identical forms and logic.

**Q: Can I preview before adding?**
A: Yes. Click "Preview" button first to see the text.

---

**Version**: 1.0  
**Last Updated**: 2024  
**Maintained By**: Development Team  
**Status**: ✅ Production Ready
