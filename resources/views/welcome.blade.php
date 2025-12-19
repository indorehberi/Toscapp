<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tosca Bimbel - Sistem Bimbingan Belajar</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <style>
            .hero-section {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                color: white;
            }
            .feature-card {
                transition: transform 0.3s;
                border-radius: 15px;
                overflow: hidden;
            }
            .feature-card:hover {
                transform: translateY(-10px);
            }
            .role-card {
                border-radius: 15px;
                padding: 30px;
                text-align: center;
                transition: all 0.3s;
            }
            .role-card:hover {
                transform: scale(1.05);
            }
            .btn-register {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                color: white;
                padding: 12px 30px;
                font-weight: 600;
                border-radius: 10px;
            }
        </style>
    </head>
    <body>
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="mb-4">
                            <i class="fas fa-graduation-cap fa-4x mb-3"></i>
                            <h1 class="display-4 fw-bold">Tosca Bimbel</h1>
                            <p class="lead mb-4">Sistem Informasi Bimbingan Belajar Terpadu</p>
                        </div>
                        
                        <div class="row mb-5">
                            <div class="col-md-6 mb-3">
                                <div class="role-card bg-white text-dark">
                                    <i class="fas fa-user-graduate fa-3x text-primary mb-3"></i>
                                    <h4>Untuk Siswa</h4>
                                    <p class="text-muted">Akses modul, absensi, dan latihan soal</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="role-card bg-white text-dark">
                                    <i class="fas fa-chalkboard-teacher fa-3x text-success mb-3"></i>
                                    <h4>Untuk Guru</h4>
                                    <p class="text-muted">Kelola kelas, absensi, dan materi</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            @if (Route::has('login'))
                                @auth
                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-lg px-4">
                                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin
                                        </a>
                                    @elseif(auth()->user()->role === 'guru')
                                        <a href="{{ route('guru.dashboard') }}" class="btn btn-light btn-lg px-4">
                                            <i class="fas fa-chalkboard-teacher me-2"></i>Dashboard Guru
                                        </a>
                                    @elseif(auth()->user()->role === 'siswa')
                                        <a href="{{ route('siswa.dashboard') }}" class="btn btn-light btn-lg px-4">
                                            <i class="fas fa-user-graduate me-2"></i>Dashboard Siswa
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login
                                    </a>
                                    
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4">
                                            <i class="fas fa-user-plus me-2"></i>Register
                                        </a>
                                    @endif
                                @endauth
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="card feature-card border-0 shadow-lg">
                            <div class="card-body p-5">
                                <h3 class="mb-4 text-center">Fitur Utama Sistem</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="text-center">
                                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                                <i class="fas fa-users fa-2x"></i>
                                            </div>
                                            <h5>Manajemen Siswa</h5>
                                            <p class="text-muted small">Data lengkap siswa dan orang tua</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="text-center">
                                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                                <i class="fas fa-chalkboard-teacher fa-2x"></i>
                                            </div>
                                            <h5>Manajemen Guru</h5>
                                            <p class="text-muted small">Data guru dan kemampuan mengajar</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="text-center">
                                            <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                                <i class="fas fa-school fa-2x"></i>
                                            </div>
                                            <h5>Manajemen Kelas</h5>
                                            <p class="text-muted small">Kelas, jadwal, dan ruangan</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="text-center">
                                            <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                                <i class="fas fa-clipboard-check fa-2x"></i>
                                            </div>
                                            <h5>Sistem Absensi</h5>
                                            <p class="text-muted small">Absensi otomatis dengan hitung telat</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="row text-center mb-5">
                    <div class="col">
                        <h2 class="fw-bold">Mengapa Memilih Tosca Bimbel?</h2>
                        <p class="text-muted">Sistem terintegrasi untuk manajemen bimbingan belajar yang modern</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-mobile-alt fa-3x text-primary mb-3"></i>
                                <h5>Akses Mobile Friendly</h5>
                                <p class="text-muted">Akses dari smartphone, tablet, atau komputer</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                                <h5>Keamanan Data</h5>
                                <p class="text-muted">Data terlindungi dengan sistem keamanan terbaik</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-chart-line fa-3x text-warning mb-3"></i>
                                <h5>Laporan Real-time</h5>
                                <p class="text-muted">Statistik dan laporan update real-time</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-dark text-white py-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-graduation-cap me-2"></i>Tosca Bimbel</h5>
                        <p class="text-muted">Sistem Informasi Bimbingan Belajar Terpadu</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <p class="mb-0">
                            &copy; {{ date('Y') }} Tosca Bimbel. All rights reserved.<br>
                            <small>v1.0.0</small>
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
