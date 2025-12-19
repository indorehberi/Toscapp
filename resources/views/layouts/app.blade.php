<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tosca Bimbel')</title>
    
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Custom Styles -->
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .dashboard-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        .role-badge {
            font-size: 0.8rem;
            padding: 4px 12px;
            border-radius: 20px;
        }
        .badge-admin { background-color: #dc3545; }
        .badge-guru { background-color: #0d6efd; }
        .badge-siswa { background-color: #198754; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="https://bimbeltosca.depokkita.id">
                <i class="fas fa-graduation-cap me-2"></i>Tosca Bimbel
            </a>
            
            @auth
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Selamat datang, {{ auth()->user()->name }}</span>
                <span class="badge role-badge 
                    @if(auth()->user()->role === 'admin') badge-admin
                    @elseif(auth()->user()->role === 'guru') badge-guru
                    @else badge-siswa @endif">
                    {{ strtoupper(auth()->user()->role) }}
                </span>
            </div>
            @endauth
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-5 py-4 text-center text-muted border-top">
        <div class="container">
            <small>&copy; {{ date('Y') }} Tosca Bimbel. Sistem Informasi Bimbingan Belajar.</small>
        </div>
    </footer>
</body>
</html>
