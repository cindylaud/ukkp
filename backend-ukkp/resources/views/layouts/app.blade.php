<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Light of Generation - @yield('title')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Stack untuk CSS dari view -->
    @stack('styles')
    
    <!-- Custom CSS -->
    <style>
        /* Use global UKKP palette */
        :root {
            --bg-page: var(--ukkp-light, #F8F9FA);
            --text-primary: var(--ukkp-dark, #2D3436);
            --text-muted: #6B7280;
            --border-soft: color-mix(in oklab, var(--ukkp-dark, #2D3436), white 92%);
            --primary-gradient: var(--primary-gradient, linear-gradient(135deg, #FFD93D 0%, #FFA07A 100%));
        }

        body {
            background-color: var(--bg-page);
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--text-primary);
        }

        .navbar {
            background: #FFFFFF;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            border-bottom: 1px solid var(--border-soft);
        }

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--text-primary) !important;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-gradient);
            color: var(--ukkp-dark, #2D3436);
            font-size: 18px;
            box-shadow: 0 8px 20px rgba(255, 217, 61, 0.22);
        }

        .nav-link {
            color: var(--text-primary) !important;
            font-weight: 600;
            padding: 0.5rem 0.9rem;
            border-radius: 8px;
            transition: color 0.2s ease, background 0.2s ease;
        }

        .nav-link:hover {
            color: var(--ukkp-secondary, #FF6B9D) !important;
            background: rgba(255, 217, 61, 0.12);
        }

        .navbar-toggler {
            border: none;
            box-shadow: none;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            color: var(--ukkp-dark, #2D3436);
            font-weight: 700;
        }

        .btn-primary:hover {
            filter: brightness(0.97);
        }

        .card {
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        }

        .sidebar {
            background-color: #FFFFFF;
            min-height: 100vh;
            padding: 20px;
            border-right: 1px solid var(--border-soft);
        }

        .content {
            padding: 20px;
        }
        
        @yield('custom-css')
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            @yield('content')
        </div>
    </div>

    @yield('scripts')
    
    <!-- Stack untuk JavaScript dari view -->
    @stack('scripts')
</body>
</html>