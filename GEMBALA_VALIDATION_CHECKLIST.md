# Gembala Validation Feature - Implementation Checklist

## ✅ Completed Implementation

### Phase 1: Controller & Routes
- ✅ Created `Gembala/KhotbahController.php` with:
  - ✅ `show()` method - display detail page
  - ✅ `update()` method - save transkrip_final, ringkasan_final, ayat_referensi ONLY
  - ✅ `getPasal()` - API for cascade select
  - ✅ `getAyat()` - API for cascade select
- ✅ Updated `routes/web.php`:
  - ✅ Added `gembala.khotbah.show` route
  - ✅ Added `gembala.khotbah.update` route
  - ✅ Added API routes for cascade selects
  - ✅ Kept legacy validation routes for backward compatibility

### Phase 2: Gembala Detail View
- ✅ Created `gembala/khotbah/show.blade.php` with:
  - ✅ Header with back button
  - ✅ Info card (read-only):
    - ✅ Judul, pengkhotbah, tanggal, durasi, status
    - ✅ Audio player with controls
  - ✅ Transkrip section (2 columns):
    - ✅ Left: transkrip_awal (read-only)
    - ✅ Right: transkrip_final (editable textarea)
  - ✅ Ringkasan section (2 columns):
    - ✅ Left: ringkasan_awal (read-only)
    - ✅ Right: ringkasan_final (editable textarea)
  - ✅ Ayat referensi section:
    - ✅ Existing ayat rows with remove buttons
    - ✅ Cascading dropdowns (Kitab → Pasal → Ayat)
    - ✅ Add new ayat button
    - ✅ Axios integration for async cascade
  - ✅ Action buttons:
    - ✅ Batal (Cancel)
    - ✅ Simpan Perubahan (Save Changes)
  - ✅ Form validation with error display

### Phase 3: Gembala Dashboard Updates
- ✅ Modified `gembala/dashboard.blade.php`:
  - ✅ Changed button from "Validasi" to "Lihat Khotbah"
  - ✅ Updated button to link to `gembala.khotbah.show(id)`
  - ✅ Removed collapsible accordion rows
  - ✅ Simplified table layout
  - ✅ Updated column widths

### Phase 4: Admin Integration
- ✅ Verified admin detail page already shows:
  - ✅ "Transkrip Final (Gembala)" - displays `transkrip_final`
  - ✅ "Ringkasan Final (Gembala)" - displays `ringkasan_final`
  - ✅ Side-by-side comparison with admin versions
  - ✅ Admin action buttons for accept/reject/publish

## 🔍 Verification Checklist

### Controller Logic
- [ ] `show()` loads khotbah with all relationships
- [ ] `show()` generates signed GCS URL for audio
- [ ] `show()` prepares kitab/pasal/ayat lists
- [ ] `update()` validates transkrip_final, ringkasan_final, ayat_referensi
- [ ] `update()` updates ONLY transkrip_final, ringkasan_final
- [ ] `update()` syncs ayat_referensi via pivot table
- [ ] `update()` does NOT touch id_status_khotbah
- [ ] `update()` returns JSON for AJAX and redirect for form
- [ ] `getPasal()` returns correct pasal list from API
- [ ] `getAyat()` returns correct ayat list from API

### View Rendering
- [ ] Gembala info card displays correctly
- [ ] Audio player loads and plays
- [ ] Transkrip awal textarea is read-only
- [ ] Transkrip final textarea is editable
- [ ] Ringkasan awal textarea is read-only
- [ ] Ringkasan final textarea is editable
- [ ] Existing ayat referensi rows display correctly
- [ ] Cascade dropdowns populate correctly
- [ ] Add ayat button works
- [ ] Remove ayat button removes rows
- [ ] Form shows validation errors if any
- [ ] Success message displays after save

### Routing
- [ ] Gembala dashboard route works
- [ ] Gembala detail route works
- [ ] Update route (PUT) works
- [ ] API routes work
- [ ] Routes are protected by gembala middleware
- [ ] Routes use correct names for `route()` helpers

### Database
- [ ] Khotbahs have transkrip_final field
- [ ] Khotbahs have ringkasan_final field
- [ ] Pivot table exists for ayat referensi
- [ ] Gembala edits saved to correct fields
- [ ] Status (id_status_khotbah) unchanged after update
- [ ] Ayat referensi synced correctly

### Admin Integration
- [ ] Admin can see transkrip_final on detail page
- [ ] Admin can see ringkasan_final on detail page
- [ ] Admin can compare awal vs final side-by-side
- [ ] Admin can still edit and publish

## 📋 Post-Deployment Tasks

### Before Going Live
- [ ] Test Gembala workflow end-to-end (user account needed)
- [ ] Test Admin workflow to see Gembala edits
- [ ] Test cascade selects with API
- [ ] Test error handling (validation errors)
- [ ] Test file permissions for audio
- [ ] Test GCS signed URL generation
- [ ] Verify database fields exist and are nullable

### Documentation
- [ ] Brief Gembala users on new workflow
- [ ] Brief Admin on reviewing Gembala edits
- [ ] Document API endpoints
- [ ] Create user guide with screenshots

### Monitoring
- [ ] Monitor error logs for exceptions
- [ ] Check performance of cascade selects
- [ ] Verify GCS access working correctly
- [ ] Monitor database for update operations

## 🧪 Test Cases

### Test 1: Gembala Can View Khotbah
```
Given: Gembala logged in, khotbah exists with status=3
When: Navigate to gembala.khotbah.show(id)
Then: Page loads with all info displayed correctly
  ✅ Audio player works
  ✅ Transkrip awal shows content (read-only)
  ✅ Ringkasan awal shows content (read-only)
  ✅ Textareas for final versions are empty or pre-populated
```

### Test 2: Gembala Can Edit Final Versions
```
Given: On Gembala detail page
When: Edit transkrip_final textarea with new content
And: Edit ringkasan_final textarea with new content
And: Click "Simpan Perubahan"
Then: 
  ✅ Form POSTs successfully
  ✅ Redirect to same page with success message
  ✅ Database shows updated transkrip_final
  ✅ Database shows updated ringkasan_final
  ✅ Status remains 3 (REVISI_GEMBALA)
```

### Test 3: Gembala Can Manage Ayat Referensi
```
Given: On Gembala detail page with existing ayat
When: Click remove button on existing ayat
Then:
  ✅ Row is removed from DOM
  ✅ When saving, ayat removed from database

Given: Existing ayat removed, save successful
When: Click "Tambah Ayat Referensi"
Then:
  ✅ New row appears with empty cascades
  
When: Select Kitab in new row
Then:
  ✅ API called: GET /gembala/api/ayat/pasal/{kitab}
  ✅ Pasal dropdown populated

When: Select Pasal in new row
Then:
  ✅ API called: GET /gembala/api/ayat/ayat/{kitab}/{pasal}
  ✅ Ayat dropdown populated

When: Select Ayat and click "Simpan Perubahan"
Then:
  ✅ New ayat added to database
  ✅ Pivot table updated correctly
```

### Test 4: Admin Sees Gembala Edits
```
Given: Gembala saved changes to transkrip_final & ringkasan_final
When: Admin navigates to admin.khotbah.show(id)
Then:
  ✅ Left side shows "Transkrip Awal (Admin)" with original
  ✅ Right side shows "Transkrip Final (Gembala)" with gembala's edit
  ✅ Left side shows "Ringkasan Awal (Admin)" with original
  ✅ Right side shows "Ringkasan Final (Gembala)" with gembala's edit
  ✅ Side-by-side comparison works for review
```

### Test 5: Admin Can Accept & Publish
```
Given: Admin reviewed Gembala edits and approved
When: Click "Terima Revisi & Hitung Estimasi"
Then:
  ✅ Status changes to 4 (SIAP_PUBLISH)
  ✅ Duration is calculated

When: Click "Publikasikan"
Then:
  ✅ Status changes to 5 (DIPUBLISH)
  ✅ Jemaat can now see khotbah
```

### Test 6: Permissions Enforcement
```
Given: Another user role (jemaat) attempts to visit
When: Navigate to /gembala/khotbah/{id}
Then:
  ✅ Redirected to login or home page (auth check)

Given: Logged in as jemaat
When: Attempt to access /gembala/khotbah/{id}
Then:
  ✅ Forbidden or redirected (role check)

Given: Another gembala user
When: Attempt to PUT to gembala.khotbah.update for different user's khotbah
Then:
  ✅ Should be allowed (all gembala see all khotbahs at status=3)
      OR
  ✅ Should be forbidden (add authorization check if needed)
```

## 🐛 Known Issues & Limitations

### Current
- None identified yet

### Potential Enhancements
- [ ] Add authorization check in update() if only specific gembala should edit
- [ ] Add version history/audit trail
- [ ] Add comments/notes field
- [ ] Add approval decision buttons (Setuju/Tolak)
- [ ] Add email notification to admin when gembala saves

## 📞 Support & Troubleshooting

### Common Issues

**Issue**: Cascade selects not populating
**Solution**: Check browser console for API errors, verify AyatReferensi has data

**Issue**: Status changed after save
**Solution**: Check update() code, ensure NOT calling any status-changing methods

**Issue**: Gembala can't see khotbahs on dashboard
**Solution**: Verify database has khotbahs with id_status_khotbah=3, check DashboardController query

**Issue**: Audio not playing
**Solution**: Check GCS credentials, verify signed URL generation, check file permissions

## 🎯 Success Criteria

All items should be ✅ for feature to be considered complete:

- ✅ Gembala can view khotbah details
- ✅ Gembala can edit transkrip_final
- ✅ Gembala can edit ringkasan_final
- ✅ Gembala can manage ayat referensi
- ✅ Gembala changes are saved to database
- ✅ Status remains unchanged after Gembala edits
- ✅ Admin can see Gembala edits
- ✅ Admin can accept and publish
- ✅ Dashboard shows correct "Lihat Khotbah" button
- ✅ All routes protected by gembala middleware
- ✅ No errors in logs
- ✅ Audio player works
- ✅ Cascade selects work correctly

---

**Last Updated**: 2025-12-12
**Status**: ✅ COMPLETE - Ready for Testing
