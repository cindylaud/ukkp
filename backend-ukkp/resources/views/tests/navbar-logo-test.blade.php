@php
/**
 * TEST HELPER - NAVBAR & LOGO VERIFICATION
 * 
 * Paste ini ke blade template untuk test:
 * @include('tests.navbar-logo-test')
 * 
 * Atau akses langsung: http://127.0.0.1:8000?debug=navbar
 */

// ===== LOGO TEST =====
$logoPath = 'images/Logo_LG.png';
$logoAbsPath = public_path($logoPath);
$logoExists = file_exists($logoAbsPath);
$logoUrl = $logoExists ? asset($logoPath) . '?v=' . filemtime($logoAbsPath) : null;
$logoFilesize = $logoExists ? filesize($logoAbsPath) : 0;
$logoModified = $logoExists ? date('Y-m-d H:i:s', filemtime($logoAbsPath)) : 'N/A';

// ===== NAVBAR FILES CHECK =====
$layoutFile = resource_path('views/layouts/landing_readonly.blade.php');
$landingFile = resource_path('views/landing.blade.php');
$layoutExists = file_exists($layoutFile);
$landingExists = file_exists($landingFile);

// ===== CHECK @stack presence =====
$layoutContent = $layoutExists ? file_get_contents($layoutFile) : '';
$hasStackStyles = strpos($layoutContent, "@stack('styles')") !== false;
$hasStackScripts = strpos($layoutContent, "@stack('scripts')") !== false;

// ===== CHECK navbar-toggler presence =====
$hasToggler = strpos($layoutContent, 'navbar-toggler') !== false;

?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: monospace; background: #f5f5f5; margin: 20px; }
        .test-box { background: white; border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin: 10px 0; }
        .pass { color: green; font-weight: bold; }
        .fail { color: red; font-weight: bold; }
        .info { color: blue; font-size: 0.9em; }
        code { background: #eee; padding: 2px 4px; border-radius: 3px; }
        h2 { color: #333; border-bottom: 2px solid #4ECDC4; padding-bottom: 10px; }
    </style>
</head>
<body>

<h1>🔧 NAVBAR & LOGO VERIFICATION TEST</h1>

<div class="test-box">
    <h2>📁 FILE CHECKS</h2>
    <p>Landing Layout: <span class="{{ $layoutExists ? 'pass' : 'fail' }}">{{ $layoutExists ? '✓ FOUND' : '✗ NOT FOUND' }}</span> - {{ $layoutFile }}</p>
    <p>Landing Page: <span class="{{ $landingExists ? 'pass' : 'fail' }}">{{ $landingExists ? '✓ FOUND' : '✗ NOT FOUND' }}</span> - {{ $landingFile }}</p>
</div>

<div class="test-box">
    <h2>🖼️ LOGO FILE CHECK</h2>
    <p>Path: <code>{{ $logoPath }}</code></p>
    <p>Absolute: <code>{{ $logoAbsPath }}</code></p>
    <p>Status: <span class="{{ $logoExists ? 'pass' : 'fail' }}">{{ $logoExists ? '✓ EXISTS' : '✗ NOT FOUND' }}</span></p>
    @if($logoExists)
        <p>Size: {{ $logoFilesize }} bytes</p>
        <p>Modified: {{ $logoModified }}</p>
        <p>URL: <code>{{ $logoUrl }}</code></p>
        <p>Test URL: <a href="{{ asset('images/Logo_LG.png') }}" target="_blank">Direct Access</a></p>
    @endif
</div>

<div class="test-box">
    <h2>📋 LAYOUT CHECKS</h2>
    <p>Has @stack('styles'): <span class="{{ $hasStackStyles ? 'pass' : 'fail' }}">{{ $hasStackStyles ? '✓ YES' : '✗ NO' }}</span></p>
    <p>Has @stack('scripts'): <span class="{{ $hasStackScripts ? 'pass' : 'fail' }}">{{ $hasStackScripts ? '✓ YES' : '✗ NO' }}</span></p>
    <p>Has navbar-toggler: <span class="{{ $hasToggler ? 'fail' : 'pass' }}">{{ $hasToggler ? '✗ YES (should be removed)' : '✓ NO (correct)' }}</span></p>
</div>

<div class="test-box">
    <h2>🌐 NAVBAR PREVIEW</h2>
    <div style="background: linear-gradient(135deg, #F4C430, #FFE9A8); padding: 15px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
        @if($logoExists)
            <img src="{{ $logoUrl }}" alt="Logo" style="width: 36px; height: 36px; border-radius: 8px; background: white; padding: 4px;" onerror="this.parentElement.innerHTML='<i class=\"bi bi-lightbulb-fill\" style=\"font-size:24px;color:#F4C430;\"></i>';">
        @else
            <div style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; font-size: 24px;">💡</div>
        @endif
        <span style="font-weight: 800; color: #2D3436;">Light of Generation</span>
    </div>
</div>

<div class="test-box">
    <h2>✅ SUMMARY</h2>
    @php
        $allPass = $layoutExists && $landingExists && $logoExists && $hasStackStyles && $hasStackScripts && !$hasToggler;
    @endphp
    <p style="font-size: 1.2em;">
        Status: <span class="{{ $allPass ? 'pass' : 'fail' }}">{{ $allPass ? '✓ ALL TESTS PASS' : '✗ SOME ISSUES FOUND' }}</span>
    </p>
    @if(!$allPass)
        <div style="background: #fff3cd; padding: 10px; border-radius: 5px; margin-top: 10px;">
            <p><strong>Issues:</strong></p>
            <ul>
                @if(!$layoutExists) <li>Landing readonly layout not found</li> @endif
                @if(!$landingExists) <li>Landing page not found</li> @endif
                @if(!$logoExists) <li>Logo file not found at {{ $logoAbsPath }}</li> @endif
                @if(!$hasStackStyles) <li>@stack('styles') missing from layout</li> @endif
                @if(!$hasStackScripts) <li>@stack('scripts') missing from layout</li> @endif
                @if($hasToggler) <li>navbar-toggler still present (should be removed)</li> @endif
            </ul>
        </div>
    @endif
</div>

<div class="test-box" style="background: #e8f5e9; border-color: #4caf50;">
    <h2>📝 NEXT STEPS</h2>
    <ol>
        <li>Clear Laravel cache: <code>php artisan view:cache</code></li>
        <li>Visit guest landing page: <a href="{{ route('landing') }}">{{ route('landing') }}</a></li>
        <li>Check guest khotbah: <a href="{{ route('khotbah.show', 1) }}">Khotbah #1</a></li>
        <li>Check guest kesaksian: <a href="{{ route('kesaksian.show', 1) }}">Kesaksian #1</a></li>
    </ol>
</div>

</body>
</html>
