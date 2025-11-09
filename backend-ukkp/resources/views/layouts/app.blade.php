<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Light of Generation - @yield('title')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #F8F8E1;
            --secondary-color: #FF90BB;
            --accent-color: #FFC1DA;
            --highlight-color: #8ACCD5;
        }

        body {
            background-color: var(--primary-color);
            font-family: 'Arial', sans-serif;
        }

        .navbar {
            background-color: var(--secondary-color);
        }

        .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: bold;
        }

        .nav-link {
            color: var(--primary-color) !important;
        }

        .btn-primary {
            background-color: var(--highlight-color);
            border-color: var(--highlight-color);
        }

        .btn-primary:hover {
            background-color: #7ab8c0;
            border-color: #7ab8c0;
        }

        .card {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .sidebar {
            background-color: var(--accent-color);
            min-height: 100vh;
            padding: 20px;
        }

        .content {
            padding: 20px;
        }
        
        @yield('custom-css')
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Light of Generation</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                @auth
                    <ul class="navbar-nav ms-auto">
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.khotbah.index') }}">Khotbah</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.kesaksian.index') }}">Kesaksian</a>
                            </li>
                        @elseif(auth()->user()->role === 'gembala')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('gembala.dashboard') }}">Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('jemaat.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('khotbah.index') }}">Khotbah</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('kesaksian.index') }}">Kesaksian</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">Logout</button>
                            </form>
                        </li>
                    </ul>
                @else
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                    </ul>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            @yield('content')
        </div>
    </div>

    @yield('scripts')
</body>
</html>