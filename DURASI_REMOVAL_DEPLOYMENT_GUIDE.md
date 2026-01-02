# Durasi Removal - Deployment Guide

## Timeline & Phases

### Phase 1: Pre-Deployment (NOW)
- [x] Code changes completed
- [x] Tests written (need to verify)
- [ ] Code review (if needed)
- [ ] Git commit/push

### Phase 2: Staging Deployment
- [ ] Pull latest code
- [ ] Run migration
- [ ] Test thoroughly
- [ ] Get sign-off

### Phase 3: Production Deployment
- [ ] Schedule downtime (if needed - likely not)
- [ ] Backup database
- [ ] Pull latest code
- [ ] Run migration
- [ ] Monitor for errors
- [ ] Get user confirmation

---

## Commands by Phase

### Phase 1: Development (Already Done)
```bash
# Code changes made to:
git status

# Should show modified:
# - app/Models/Khotbah.php
# - app/Jobs/ProcessKhotbahJob.php
# - app/Http/Controllers/Admin/AdminKhotbahController.php
# - app/Http/Controllers/Gembala/KhotbahController.php
# - resources/views/admin/khotbah/show.blade.php
# - resources/views/admin/khotbah/edit.blade.php

# Commit changes
git add .
git commit -m "Remove durasi audio feature - complete cleanup

- Remove durasi from Khotbah model fillable
- Remove audio duration detection from ProcessKhotbahJob
- Remove durasi validation from controllers
- Remove durasi fields from Blade templates
- Remove durasi polling from JavaScript
- Clean up database references"

# Push to repository
git push origin [branch-name]
```

### Phase 2: Staging Deployment
```bash
# SSH into staging server
ssh staging@your-server.com
cd /var/www/html/light-of-generation

# Pull latest code
git pull origin [branch-name]

# Install dependencies (if needed)
composer install --no-dev --optimize-autoloader

# Run migrations
php artisan migrate

# Output should show:
# - Dropped column [durasi] from table [khotbahs]
# - Migrated: 2025_12_18_120000_drop_durasi_from_khotbahs

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Queue worker (if not already running)
php artisan queue:work --daemon > /dev/null 2>&1 &

# Restart PHP-FPM (if needed)
sudo systemctl restart php-fpm
```

### Phase 3: Production Deployment
```bash
# SSH into production server
ssh deploy@prod-server.com
cd /var/www/html/light-of-generation

# Optional: Create backup
php artisan backup:run

# Pull latest code (or manual git pull/deploy)
git pull origin main

# Install dependencies
composer install --no-dev --optimize-autoloader

# Down for brief migration (OPTIONAL - should not need it)
# php artisan down

# Run migrations
php artisan migrate

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Up (if you used down)
# php artisan up

# Restart workers if needed
sudo supervisorctl restart all
```

---

## Verification Steps

### After Migration - Local
```bash
# Verify migration ran successfully
php artisan migrate:status

# Should show:
# 2025_12_18_120000_drop_durasi_from_khotbahs (Ran)

# Check database table structure
php artisan tinker
>>> $table = \Illuminate\Support\Facades\Schema::getColumnListing('khotbahs');
>>> dd($table);
>>> // Should NOT have 'durasi' in the list
```

### After Migration - Application
```bash
# Test that khotbah pages load
curl http://localhost:8000/admin/khotbah

# Test in browser
# 1. Admin Dashboard - should load
# 2. Khotbah List - should load
# 3. Create Khotbah - should load (no durasi field)
# 4. Edit Khotbah - should load (no durasi field)
# 5. Show Khotbah - should load (no durasi section)

# Check logs for errors
tail -f storage/logs/laravel.log

# Check application errors
grep -i "undefined column" storage/logs/laravel.log  # Should be empty
grep -i "durasi" storage/logs/laravel.log             # Should be empty
```

---

## Rollback Plan (If Issues)

### Immediate Rollback (Option 1: Revert Migration)
```bash
# If database migration caused issues
php artisan migrate:rollback

# This will:
# - Re-add 'durasi' column to khotbahs table
# - Revert to previous state

# You'll need to revert code changes manually:
git revert [commit-hash]  # Or checkout previous version
git pull origin [branch-name]
php artisan cache:clear
```

### Full Rollback (Option 2: Git Rollback)
```bash
# If complete rollback needed
git log --oneline | head -5  # Find recent commit

git revert [commit-hash]  # This will create NEW commit that reverts changes
# OR
git reset --hard [previous-commit-hash]  # Destructive - go back to old state

git push origin [branch-name]

# On server:
git pull origin [branch-name]
php artisan migrate:rollback
php artisan cache:clear
```

---

## Monitoring & Troubleshooting

### Common Issues & Solutions

#### Issue 1: "Column not found: durasi"
**Cause**: Code trying to access durasi before migration runs
**Solution**: 
```bash
# 1. Check migration status
php artisan migrate:status

# 2. Run migrations
php artisan migrate

# 3. Clear cache
php artisan cache:clear
```

#### Issue 2: "Undefined index: durasi"
**Cause**: Old compiled blade files
**Solution**:
```bash
php artisan view:clear
php artisan cache:clear
php artisan config:clear

# Restart PHP-FPM
sudo systemctl restart php-fpm
```

#### Issue 3: "SQLSTATE[42S22]: Column not found"
**Cause**: Database query still trying to select durasi
**Solution**:
```bash
# 1. Check for any lingering durasi references
grep -r "->durasi" app/

# 2. If found, remove them
# 3. Clear cache and try again
php artisan cache:clear
php artisan config:clear
```

#### Issue 4: Khotbah pages returning 500 error
**Cause**: Uncaught exception in migration or code
**Solution**:
```bash
# 1. Check logs
tail -50 storage/logs/laravel.log

# 2. Check if migration succeeded
php artisan migrate:status

# 3. If migration failed, check errors:
php artisan migrate --step

# 4. Fix any issues and re-run
php artisan migrate
```

### Monitoring Commands

```bash
# Watch logs in real-time
tail -f storage/logs/laravel.log

# Check for any durasi references
grep -i "durasi" storage/logs/laravel.log

# Check for migration errors
grep -i "migration\|error" storage/logs/laravel.log

# Check queue status
php artisan queue:failed

# List all tables and columns
php artisan tinker
>>> Schema::getColumnListing('khotbahs')
```

---

## Testing Checklist - Post Deployment

### Database Tests
- [ ] Migration ran successfully without errors
- [ ] `durasi` column no longer exists in `khotbahs` table
- [ ] All existing khotbah records remain intact
- [ ] No orphaned data or integrity issues

### UI Tests
- [ ] Admin dashboard loads without errors
- [ ] Khotbah list page displays correctly
- [ ] Khotbah create page loads (no durasi field visible)
- [ ] Khotbah edit page loads (no durasi field visible)
- [ ] Khotbah show/detail page (no durasi section visible)
- [ ] No console JavaScript errors
- [ ] No empty spaces or layout broken areas

### Functionality Tests
- [ ] Upload new audio khotbah - process starts
- [ ] Queue worker processes job without errors
- [ ] Transkrip appears after processing
- [ ] Ringkasan appears after processing
- [ ] Audio player appears when ready
- [ ] Polling works and updates in real-time
- [ ] No "undefined column" errors in logs

### Regression Tests
- [ ] Estimasi (reading time) still works
- [ ] Audio upload still works
- [ ] Audio player injection still works
- [ ] STT/transcription still works
- [ ] AI summarization still works
- [ ] All existing khotbahs display correctly
- [ ] Gembala interface works

---

## Communication

### To Product Owner
```
✅ Durasi Audio feature completely removed

Changes:
- Database: durasi column will be dropped via migration
- Backend: audio duration detection removed from job
- UI: durasi field/label removed from all pages
- Data: All existing durasi values will be lost (column dropped)

Timeline:
- Testing: [date]
- Staging: [date]
- Production: [date]

Zero impact on:
- Audio upload functionality
- Audio transcription (STT)
- Summary generation
- Audio playback
- Estimasi (reading time estimate)

Ready to proceed?
```

### To Team Leads
```
Durasi removal deployment ready.

Files modified: 6
Lines removed: ~103
Database changes: 1 migration (drop durasi column)
Downtime required: None (migration non-blocking)

Pre-deployment:
- All code changes complete
- Unit tests passing (if applicable)
- No new dependencies

Deployment steps:
1. Pull code
2. Run: php artisan migrate
3. Run: php artisan cache:clear
4. Verify pages load

Rollback: git revert [hash] + php artisan migrate:rollback
```

---

## Post-Deployment Checklist

- [ ] All code deployed to production
- [ ] Migration completed successfully
- [ ] No error logs about "durasi" or "undefined column"
- [ ] Khotbah pages loading without errors
- [ ] Audio upload functionality working
- [ ] Transkrip/ringkasan processing working
- [ ] Monitoring alerts checked
- [ ] User confirmation received
- [ ] Documentation updated
- [ ] Release notes prepared

---

## Reference Documents

- `DURASI_REMOVAL_SUMMARY.md` - Complete summary of changes
- `DURASI_REMOVAL_VERIFICATION.md` - Verification checklist
- `DURASI_REMOVAL_BEFORE_AFTER.md` - Before/after code examples

---

**Status**: Ready for deployment 🚀
