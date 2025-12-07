#!/bin/bash
# VERIFICATION SCRIPT - Check all deliverables are present

echo "╔════════════════════════════════════════════════════════════╗"
echo "║  BAGIAN 1 & 2 DELIVERABLES VERIFICATION                   ║"
echo "║  Checking all files are present and ready                 ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo ""

# Track results
TOTAL=0
FOUND=0
MISSING=0

# Function to check file
check_file() {
    TOTAL=$((TOTAL + 1))
    FILE=$1
    DESCRIPTION=$2
    
    if [ -f "$FILE" ]; then
        FOUND=$((FOUND + 1))
        echo "✅ FOUND: $DESCRIPTION"
        echo "   └─ $FILE"
        SIZE=$(wc -c < "$FILE")
        LINES=$(wc -l < "$FILE" 2>/dev/null || echo "N/A")
        echo "   └─ Size: $SIZE bytes, Lines: $LINES"
    else
        MISSING=$((MISSING + 1))
        echo "❌ MISSING: $DESCRIPTION"
        echo "   └─ $FILE"
    fi
    echo ""
}

# Root directory
ROOT="/mnt/c/Users/Cindy/ukkp"
if [ ! -d "$ROOT" ]; then
    ROOT="c:\Users\Cindy\ukkp"
fi

echo "📁 Checking in: $ROOT"
echo ""

# ============================================
# DOCUMENTATION FILES
# ============================================
echo "═══════════════════════════════════════════════════════════"
echo "📚 DOCUMENTATION FILES"
echo "═══════════════════════════════════════════════════════════"
echo ""

check_file "$ROOT/README.md" "README - Start here guide"
check_file "$ROOT/FINAL_DELIVERY_SUMMARY.md" "Final delivery summary (15 min read)"
check_file "$ROOT/PRINT_CHECKLIST.md" "Print checklist (45 min implementation)"
check_file "$ROOT/QUICK_IMPLEMENTATION_CHECKLIST.md" "Quick implementation checklist"
check_file "$ROOT/BAGIAN_1_2_IMPLEMENTATION_GUIDE.md" "Detailed implementation guide"
check_file "$ROOT/COMMAND_REFERENCE.sh" "Command reference script"
check_file "$ROOT/FILE_INVENTORY.md" "File inventory & locations"
check_file "$ROOT/BAGIAN_1_2_STATUS.md" "Project status report"

# ============================================
# FASTAPI / PYTHON FILES
# ============================================
echo "═══════════════════════════════════════════════════════════"
echo "🐍 FASTAPI / PYTHON FILES"
echo "═══════════════════════════════════════════════════════════"
echo ""

check_file "$ROOT/ml-ukkp/transcript_formatter.py" "Transcript formatter (BAGIAN 1)"
check_file "$ROOT/ml-ukkp/main.py" "FastAPI main (should have formatter import)"
check_file "$ROOT/ml-ukkp/sermon_cleaner.py" "Sermon cleaner (prerequisite)"
check_file "$ROOT/ml-ukkp/FASTAPI_SUMMARIZE_ENDPOINT.py" "FastAPI summarize endpoint (to copy)"
check_file "$ROOT/ml-ukkp/requirements.txt" "Python requirements"

# ============================================
# LARAVEL / PHP FILES
# ============================================
echo "═══════════════════════════════════════════════════════════"
echo "🔷 LARAVEL / PHP FILES"
echo "═══════════════════════════════════════════════════════════"
echo ""

check_file "$ROOT/backend-ukkp/LARAVEL_SUMMARIZE_SNIPPET.php" "Laravel summarize snippet (to copy)"
check_file "$ROOT/backend-ukkp/resources/views/components/summary-section.blade.php" "Summary Blade component (BAGIAN 2)"
check_file "$ROOT/backend-ukkp/routes/web.php" "Routes file (TO MODIFY)"
check_file "$ROOT/backend-ukkp/app/Http/Controllers/Admin/AdminKhotbahController.php" "Admin controller (TO MODIFY)"

# ============================================
# SUMMARY
# ============================================
echo "═══════════════════════════════════════════════════════════"
echo "📊 VERIFICATION SUMMARY"
echo "═══════════════════════════════════════════════════════════"
echo ""

echo "Total files checked: $TOTAL"
echo "Files found: ✅ $FOUND"
echo "Files missing: ❌ $MISSING"
echo ""

if [ $MISSING -eq 0 ]; then
    echo "🎉 ALL FILES PRESENT!"
    echo ""
    echo "✅ READY FOR DEPLOYMENT"
    echo ""
    echo "Next steps:"
    echo "1. Read: README.md (2 min)"
    echo "2. Read: FINAL_DELIVERY_SUMMARY.md (15 min)"
    echo "3. Follow: PRINT_CHECKLIST.md (45 min)"
    echo "4. Test: Upload khotbah and verify (15 min)"
    echo ""
    echo "Total time: ~1 hour"
else
    echo "⚠️  SOME FILES MISSING!"
    echo ""
    echo "Missing $MISSING files. Please:"
    echo "1. Check file paths are correct"
    echo "2. Verify directory structure"
    echo "3. Recreate missing documentation files"
fi

echo ""
echo "═══════════════════════════════════════════════════════════"
echo "Verification complete!"
echo "═══════════════════════════════════════════════════════════"
