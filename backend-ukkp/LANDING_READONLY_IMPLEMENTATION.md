# Landing Page Read-Only Implementation - Guest Access

## Overview
Halaman detail untuk **Kesaksian** (Testimony) dan **Khotbah** (Sermon) kini dapat diakses oleh **guest users** (belum login) dengan tampilan yang **IDENTIK** dengan halaman jemaat.

## Implementation Details

### 1. New Layout: `layouts/landing_readonly.blade.php`
- **Tujuan**: Layout khusus untuk guest pages tanpa sidebar
- **CSS**: Reuses ALL styling dari jemaat dengan variable yang sama
- **Struktur**: 
  - Navbar fixed (logo + menu + tombol Masuk)
  - Content area tanpa sidebar (full width)
  - Footer
  - Auth Required Modal interceptor

### 2. Conditional Layout Switching
Kedua show pages sekarang menggunakan conditional extends:

```php
@extends(auth()->check() ? 'layouts.jemaat' : 'layouts.landing_readonly')
```

**Files:**
- [resources/views/jemaat/kesaksian/show.blade.php](resources/views/jemaat/kesaksian/show.blade.php)
- [resources/views/jemaat/khotbah/show.blade.php](resources/views/jemaat/khotbah/show.blade.php)

### 3. Guest vs Auth Action Buttons

#### Action Bar Partials dengan @auth/@else
```php
@auth
  {{-- Button with actual functionality --}}
  <button class="btn-action-kesaksian" data-action="like">Like</button>
@else
  {{-- Button requires auth modal --}}
  <button class="btn-action-kesaksian" data-auth-required="1">Like</button>
@endauth
```

**Files:**
- [resources/views/kesaksian/partials/actionbar.blade.php](resources/views/kesaksian/partials/actionbar.blade.php)
- [resources/views/khotbah/partials/actionbar.blade.php](resources/views/khotbah/partials/actionbar.blade.php)

### 4. Auth Required Modal
Modal login yang ditampilkan ketika guest mengklik action button.

**File:** [resources/views/components/auth-required-modal.blade.php](resources/views/components/auth-required-modal.blade.php)

**Features:**
- Gradient header dengan LoG colors (#FFD93D → #FFA07A)
- 3 buttons: Masuk, Daftar, Nanti saja
- Event listener untuk `data-auth-required="1"` buttons
- Capture phase to intercept clicks early

### 5. CSS Color Palette (Reused from Jemaat)

```css
:root {
  --jemaat-primary: #F4C430;           /* Golden Yellow */
  --jemaat-primary-dark: #D4A500;
  --jemaat-surface: #FFFFFF;           /* Card background */
  --jemaat-bg: #FDFCF6;                /* Page background */
  --jemaat-accent: #4ECDC4;            /* Teal */
  --jemaat-text-main: #2D3436;         /* Dark text */
  --jemaat-text-muted: #6B7280;        /* Muted text */
  --jemaat-border: #E5E7EB;
  --jemaat-border-light: rgba(0,0,0,0.06);
}
```

### 6. Card & Component Styles

All card and badge styles are included in `landing_readonly.blade.php`:

- ✅ `.faith-card` - Kesaksian main card with gradient top bar
- ✅ `.badge-faith` - Category/tag badges
- ✅ `.khotbah-hero` - Sermon main card
- ✅ `.topic-pill` - Topic badges (khotbah)
- ✅ `.content-card` - Section content cards
- ✅ `.section-header` - Section titles (Pesan, Firman, Refleksi, Ayat)
- ✅ `.ayat-box` / `.ayat-card` - Bible verse boxes
- ✅ `.action-btn` - Action buttons with active states
- ✅ `.btn-action-kesaksian` / `.btn-action-khotbah` - Action bar buttons

### 7. Layout Comparison

#### When User is Authenticated
- Uses `layouts.jemaat` 
- Shows sidebar
- Action buttons are functional (Like, Report, Share, etc.)
- Direct actions without modal

#### When User is Guest
- Uses `layouts.landing_readonly`
- NO sidebar
- Full-width content
- Action buttons show auth modal on click
- Same styling, colors, typography, spacing as jemaat

## Visual Consistency

✅ **Typography** - Same fonts, sizes, line-heights
✅ **Colors** - Same LoG palette
✅ **Spacing** - Same padding, margins, gaps
✅ **Cards** - Same shadows, borders, gradients
✅ **Badges** - Same styling and colors
✅ **Buttons** - Same button styles and hover effects
❌ **Sidebar** - Removed for guest pages (intended)

## File Changes Summary

### New Files Created
1. [resources/views/layouts/landing_readonly.blade.php](resources/views/layouts/landing_readonly.blade.php) - Guest layout with full jemaat CSS

### Files Modified
1. [resources/views/jemaat/kesaksian/show.blade.php](resources/views/jemaat/kesaksian/show.blade.php)
   - Changed: `@extends(auth()->check() ? ... : 'layouts.guest')` → `... : 'layouts.landing_readonly'`
   
2. [resources/views/jemaat/khotbah/show.blade.php](resources/views/jemaat/khotbah/show.blade.php)
   - Changed: `@extends(auth()->check() ? ... : 'layouts.guest')` → `... : 'layouts.landing_readonly'`

3. [resources/views/kesaksian/partials/actionbar.blade.php](resources/views/kesaksian/partials/actionbar.blade.php)
   - Already had @auth/@else blocks with data-auth-required="1" for guest buttons

4. [resources/views/khotbah/partials/actionbar.blade.php](resources/views/khotbah/partials/actionbar.blade.php)
   - Already had @auth/@else blocks with data-auth-required="1" for guest buttons

## Routes (No Changes Needed)
- GET `/kesaksian/{id}` - Public route (no middleware)
- GET `/khotbah/{id}` - Public route (no middleware)
- POST actions - Still protected with auth middleware

## Testing Checklist

- [ ] Visit `/kesaksian/1` without login → Shows landing_readonly layout
- [ ] Visit `/khotbah/1` without login → Shows landing_readonly layout
- [ ] Check styling matches jemaat exactly
- [ ] Click action buttons (Like, Bookmark, etc.) → Shows auth modal
- [ ] Modal has Masuk/Daftar/Nanti buttons → Click works
- [ ] Login → Redirect to jemaat layout with sidebar
- [ ] Verify no ParseErrors in console
- [ ] Test on mobile → Responsive layout works

## Migration Notes

If you have existing guest layout (`layouts/guest.blade.php`), you can safely delete it:
- It's replaced by `layouts/landing_readonly.blade.php`
- All references updated in show pages

## Performance Impact

✅ No additional database queries (same controller logic)
✅ CSS is inline (no extra HTTP requests)
✅ Modal loads only when needed
✅ Event delegation is efficient

## Future Enhancements

- [ ] Add analytics for guest interactions (clicks on action buttons)
- [ ] Create guest-only comment sections (read-only)
- [ ] Add "encourage_login" elements strategically
- [ ] Track which pages guest users view before login
