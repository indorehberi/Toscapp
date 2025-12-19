@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        @include('admin.partials.sidebar')

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</h3>
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary me-3">
                        <i class="fas fa-user me-1"></i> {{ auth()->user()->name }}
                    </span>
                    <span class="badge bg-success">
                        <i class="fas fa-user-tag me-1"></i> {{ strtoupper(auth()->user()->role) }}
                    </span>
                </div>
            </div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card border-success border-2">
            <div class="card-body text-center">
                <i class="fas fa-users fa-3x text-success mb-3"></i>
                <h5>Total Siswa</h5>
                <h2 class="text-success">{{ \App\Models\User::where('role', 'siswa')->count() }}</h2>
                <small class="text-muted">
                    Aktif: {{ \App\Models\User::where('role', 'siswa')->where('is_active', true)->count() }}
                </small>
            </div>
        </div>
    </div>
    
<!-- Statistik Siswa per Jenjang -->

    
    
    <div class="col-md-3 mb-3">
        <div class="card border-info border-2">
            <div class="card-body text-center">
                <i class="fas fa-chalkboard-teacher fa-3x text-info mb-3"></i>
                <h5>Total Guru</h5>
                <h2 class="text-info">{{ \App\Models\User::where('role', 'guru')->count() }}</h2>
                <small class="text-muted">
                    Aktif: {{ \App\Models\User::where('role', 'guru')->where('is_active', true)->count() }}
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-warning border-2">
            <div class="card-body text-center">
                <i class="fas fa-school fa-3x text-warning mb-3"></i>
                <h5>Total Kelas</h5>
                <h2 class="text-warning">{{ \App\Models\Kelas::count() }}</h2>
                <small class="text-muted">
                    Aktif: {{ \App\Models\Kelas::where('is_active', true)->count() }}
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-primary border-2">
            <div class="card-body text-center">
                <i class="fas fa-map-marker-alt fa-3x text-primary mb-3"></i>
                <h5>Total Cabang</h5>
                <h2 class="text-primary">{{ \App\Models\Cabang::count() }}</h2>
                <small class="text-muted">
                    Gedung: {{ \App\Models\Gedung::count() }} | Ruang: {{ \App\Models\RuangKelas::count() }}
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-2">
                <a href="{{ route('admin.siswa.create') }}" class="btn btn-outline-primary w-100">
                    <i class="fas fa-plus-circle me-1"></i>Tambah Siswa
                </a>
            </div>
            <div class="col-md-3 mb-2">
                <a href="{{ route('admin.guru.create') }}" class="btn btn-outline-success w-100">
                    <i class="fas fa-plus-circle me-1"></i>Tambah Guru
                </a>
            </div>
            <div class="col-md-3 mb-2">
                <a href="{{ route('admin.kelas.create') }}" class="btn btn-outline-info w-100">
                    <i class="fas fa-plus-circle me-1"></i>Buat Kelas Baru
                </a>
            </div>
            <div class="col-md-3 mb-2">
                <a href="{{ route('admin.cabang.create') }}" class="btn btn-outline-warning w-100">
                    <i class="fas fa-plus-circle me-1"></i>Tambah Cabang
                </a>
            </div>
        </div>
    </div>
</div>

            <!-- Recent Activity -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Aktivitas Terbaru</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Belum ada aktivitas. Sistem siap digunakan.</p>
                    <ul>
                        <li>✅ Database master sudah terinstall</li>
                        <li>✅ Authentication system berjalan</li>
                        <li>✅ Role-based dashboard aktif</li>
                        <li>📌 Selanjutnya: Buat CRUD untuk manajemen data</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-link {
        color: #495057;
        border-radius: 8px;
        padding: 10px 15px;
        transition: all 0.2s;
    }
    .nav-link:hover {
        background-color: #f8f9fa;
        color: #0d6efd;
    }
    .nav-link.active {
        background-color: #e7f1ff;
        color: #0d6efd;
        font-weight: 600;
    }
    .card {
        border-radius: 12px;
    }
</style>
@endsection