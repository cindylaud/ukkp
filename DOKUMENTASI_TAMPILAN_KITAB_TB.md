# DOKUMENTASI FIX: TAMPILAN KITAB ALKITAB TB (Dropdown Admin & Gembala)

## 📋 RINGKASAN PERBAIKAN

Telah memperbaiki tampilan dropdown Kitab di halaman Admin Edit Khotbah dan Gembala Show Khotbah agar menampilkan nama lengkap Alkitab Terjemahan Baru (TB) dengan urutan kanonik yang benar.

---

## 🔧 IMPLEMENTASI

### 1. Model Kitab (`app/Models/Kitab.php`)
- **Mapping**: Array `$namaLengkapMap` yang memetakan kode internal database ke nama lengkap TB
  - Contoh: `'Mat' → 'Matius'`, `'1Te' → '1 Tesalonika'`, dll
- **Canonical Order**: Array `$canonicalOrder` mendefinisikan urutan 66 kitab sesuai kanonik Alkitab
- **Accessor**: `namaLengkap()` - mengembalikan nama lengkap dari accessor
- **Accessor**: `canonicalOrder()` - mengembalikan urutan kanonik (1-66)
- **Scope**: `scopeOrderedCanonically()` - mengembalikan Collection kitab yang sudah diurutkan canonical

### 2. Controller Admin (`app/Http/Controllers/Admin/AdminKhotbahController.php`)
Update 3 method:
- `create()` - menggunakan `Kitab::orderedCanonically()`
- `process()` - menggunakan `Kitab::orderedCanonically()`
- `edit()` - menggunakan `Kitab::orderedCanonically()`

### 3. Controller Gembala (`app/Http/Controllers/Gembala/KhotbahController.php`)
Update method:
- `show()` - menggunakan `Kitab::orderedCanonically()`

### 4. Views (Blade)
- **Admin** (`resources/views/admin/khotbah/edit.blade.php`):
  - JavaScript menampilkan `k.nama_lengkap` pada dropdown option
- **Gembala** (`resources/views/gembala/khotbah/show.blade.php`):
  - Blade template menampilkan `$kitab->nama_lengkap` pada existing dan new rows

---

## 📊 MAPPING KODE → NAMA LENGKAP

| Kode | Nama Lengkap (TB) |
|------|------------------|
| **PERJANJIAN LAMA** | |
| Kej | Kejadian |
| Kel | Keluaran |
| Ima | Imamat |
| Bil | Bilangan |
| Ula | Ulangan |
| Yos | Yosua |
| Hak | Hakim-hakim |
| Rut | Rut |
| 1Sa | 1 Samuel |
| 2Sa | 2 Samuel |
| 1Ra | 1 Raja-raja |
| 2Ra | 2 Raja-raja |
| 1Ta | 1 Tawarikh |
| 2Ta | 2 Tawarikh |
| Ezr | Ezra |
| Neh | Nehemia |
| Est | Ester |
| Ayb | Ayub |
| Mzm | Mazmur |
| Ams | Amsal |
| Pkh | Pengkhotbah |
| Kid | Kidung Agung |
| Yes | Yesaya |
| Yer | Yeremia |
| Rat | Ratapan |
| Yeh | Yehezkiel |
| Dan | Daniel |
| Hos | Hosea |
| Yoe | Yoel |
| Amo | Amos |
| Oba | Obaja |
| Yun | Yunus |
| Mik | Mikha |
| Nah | Nahum |
| Hab | Habakuk |
| Zef | Zefanya |
| Hag | Hagai |
| Zak | Zakharia |
| Mal | Maleakhi |
| **PERJANJIAN BARU** | |
| Mat | Matius |
| Mrk | Markus |
| Luk | Lukas |
| Yoh | Yohanes |
| Kis | Kisah Para Rasul |
| Rom | Roma |
| 1Ko | 1 Korintus |
| 2Ko | 2 Korintus |
| Gal | Galatia |
| Efe | Efesus |
| Flp | Filipi |
| Kol | Kolose |
| 1Te | 1 Tesalonika |
| 2Te | 2 Tesalonika |
| 1Ti | 1 Timotius |
| 2Ti | 2 Timotius |
| Tit | Titus |
| Flm | Filemon |
| Ibr | Ibrani |
| Yak | Yakobus |
| 1Pt | 1 Petrus |
| 2Pt | 2 Petrus |
| 1Yo | 1 Yohanes |
| 2Yo | 2 Yohanes |
| 3Yo | 3 Yohanes |
| Yud | Yudas |
| Why | Wahyu |

---

## ✅ HASIL

✓ **Admin & Gembala** melihat dropdown kitab dengan nama lengkap TB  
✓ **Urutan** sesuai kanonik Alkitab (Perjanjian Lama → Perjanjian Baru)  
✓ **Database** tetap tidak berubah (backward compatible)  
✓ **Konsistensi** - Sama untuk Admin dan Gembala  
✓ **Reusable** - Accessor bisa digunakan di tempat lain  

---

## 🧪 TEST HASIL

```
PREVIEW 10 PERTAMA:
No    Kode       Nama Lengkap (TB)              Order
1     Kej        Kejadian                       1
2     Kel        Keluaran                       2
3     Ima        Imamat                         3
4     Bil        Bilangan                       4
5     Ula        Ulangan                        5
6     Yos        Yosua                          6
7     Hak        Hakim-hakim                    7
8     Rut        Rut                            8
9     1Sa        1 Samuel                       9
10    2Sa        2 Samuel                       10

PREVIEW 5 TERAKHIR (Perjanjian Baru):
No    Kode       Nama Lengkap (TB)              Order
62    1Yo        1 Yohanes                      62
63    2Yo        2 Yohanes                      63
64    3Yo        3 Yohanes                      64
65    Yud        Yudas                          65
66    Why        Wahyu                          66
```

---

## 📝 CATATAN

- **Tidak ada migration baru** - Hanya update data existing di `nama_lengkap`
- **Database aman** - Kode internal (Kej, Mat, dll) tetap digunakan di backend
- **UI user-friendly** - Admin & Gembala lihat nama lengkap (Kejadian, Matius, dll)
- **Teologi benar** - Sesuai urutan resmi Alkitab TB dan nama standar

