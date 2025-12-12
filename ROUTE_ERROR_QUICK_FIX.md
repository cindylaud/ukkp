# 🆘 Route Not Found Error - Quick Fix Guide

## ❌ The Error
```
Route [gembala.khotbah.show] not defined
```

## ✅ The Solution (Run These Commands)

### Option 1: Quick Fix (Try First)
```bash
cd c:\Users\Cindy\ukkp\backend-ukkp
php artisan route:clear
php artisan route:cache
php artisan serve
```

### Option 2: Nuclear Option (Clear Everything)
```bash
cd c:\Users\Cindy\ukkp\backend-ukkp
php artisan optimize:clear
php artisan cache:clear
php artisan route:clear
php artisan config:clear
php artisan view:clear
php artisan route:cache
php artisan config:cache
php artisan serve
```

### Option 3: Verify It Works
```bash
cd c:\Users\Cindy\ukkp\backend-ukkp
php artisan route:list --name=gembala.khotbah.show
```

You should see:
```
GET|HEAD  gembala/khotbah/{khotbah}  gembala.khotbah.show
```

---

## 🔍 What to Check

### 1. Routes File
**File**: `routes/web.php`  
**Should have**:
```php
Route::middleware(['auth', 'roles:gembala'])->prefix('gembala')->name('gembala.')->group(function () {
    Route::get('/khotbah/{khotbah}', [\App\Http\Controllers\Gembala\KhotbahController::class, 'show'])->name('khotbah.show');
    Route::put('/khotbah/{khotbah}', [\App\Http\Controllers\Gembala\KhotbahController::class, 'update'])->name('khotbah.update');
    // ... other routes
});
```

### 2. Controller File
**File**: `app/Http/Controllers/Gembala/KhotbahController.php`  
**Should exist**: Yes ✅

### 3. View File
**File**: `resources/views/gembala/khotbah/show.blade.php`  
**Should exist**: Yes ✅

---

## 🛠️ If Still Error After Clear Cache

### Step 1: Check Syntax
```bash
php -l routes/web.php
```
Should say: `No syntax errors detected`

### Step 2: Check Import
**Top of routes/web.php should have**:
```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KhotbahController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminKhotbahController;
// ... other imports
```

### Step 3: Verify Controller Import
In `routes/web.php`, make sure line with KhotbahController has:
```php
[\App\Http\Controllers\Gembala\KhotbahController::class, 'show']
```
NOT:
```php
'Gembala\KhotbahController@show'  // ❌ Old syntax (still works but not best practice)
```

### Step 4: Tinker Test
```bash
php artisan tinker
>>> route('gembala.khotbah.show', 1)
=> "http://localhost:8000/gembala/khotbah/1"
```

If returns URL → ✅ Routes are registered!  
If throws error → ❌ Route not found, check file syntax

---

## 🎯 Most Common Causes

| Cause | Solution |
|-------|----------|
| Route cache not cleared | `php artisan route:clear` |
| Config cache | `php artisan config:clear` |
| View cache | `php artisan view:clear` |
| Syntax error in web.php | `php -l routes/web.php` |
| Controller class missing | Check file exists |
| Method name typo | Check method spelled correctly |
| Route name typo | Check `.name('khotbah.show')` |
| Wrong middleware | Check `middleware(['auth', 'roles:gembala'])` |

---

## ⚡ ONE LINER FIX

```bash
php artisan optimize:clear && php artisan cache:clear && php artisan route:clear && php artisan route:cache && php artisan serve
```

---

## 📊 Status Check Command

```bash
php artisan route:list --name=gembala | grep -E "(show|update)"
```

Expected output:
```
GET|HEAD  gembala/khotbah/{khotbah}  gembala.khotbah.show  Gembala\KhotbahController@show
PUT       gembala/khotbah/{khotbah}  gembala.khotbah.update  Gembala\KhotbahController@update
```

---

## 🔄 Full Diagnosis Process

Run these in order:

```bash
# 1. Check syntax
php -l routes/web.php

# 2. Clear all caches
php artisan optimize:clear

# 3. Rebuild cache
php artisan route:cache

# 4. List routes
php artisan route:list --name=gembala

# 5. Test in tinker
php artisan tinker
>>> route('gembala.khotbah.show', 1)
>>> exit

# 6. Serve
php artisan serve
```

---

## 🎯 Files That MUST Exist

```
✅ routes/web.php
   - Has: route('gembala.khotbah.show')
   - Has: route('gembala.khotbah.update')

✅ app/Http/Controllers/Gembala/KhotbahController.php
   - Method: show()
   - Method: update()

✅ resources/views/gembala/khotbah/show.blade.php
   - Template: rendered by show()
```

All three must exist and be correct!

---

## 💡 Pro Tips

1. **Always clear cache after modifying routes**
   ```bash
   php artisan route:clear
   ```

2. **Use class syntax, not string syntax**
   ```php
   ✅ [KhotbahController::class, 'show']
   ❌ 'KhotbahController@show'
   ```

3. **Verify route name matches Blade helper**
   ```blade
   route('gembala.khotbah.show', $id)  // ✅ Matches
   route('gembala.show', $id)          // ❌ Different name!
   ```

4. **Use parameter name in route definition**
   ```php
   Route::get('/khotbah/{khotbah}', ...) // khotbah = parameter name
   ```
   But in Blade:
   ```blade
   route('gembala.khotbah.show', $khotbah->id_khotbah)
   // OR
   route('gembala.khotbah.show', $khotbah)  // Implicit binding
   ```

5. **Check server logs**
   ```bash
   tail -f storage/logs/laravel.log
   ```

---

**When in doubt**: Run `php artisan route:clear && php artisan route:cache` 🚀
