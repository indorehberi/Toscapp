@extends('layouts.app')
@section('title', 'Absensi Siswa')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Guru -->
        <div class="col-md-3 col-lg-2 px-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-chalkboard-teacher fa-2x"></i>
                        </div>
                        <h6 class="mb-1">{{ auth()->user()->name }}</h6>
                        <span class="badge bg-info">GURU</span>
                    </div>
                    
                    <h6 class="text-muted mb-3">MENU ABSENSI</h6>
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="{{ route('guru.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link active" href="{{ route('guru.absensi.index') }}">
                                <i class="fas fa-calendar-check me-2"></i>Ambil Absensi
                            </a>
                        </li>
                        <hr>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="{{ route('logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Absensi Siswa</h3>
                    <p class="text-muted mb-0">Pilih kelas untuk mengambil absensi</p>
                </div>
                <span class="badge bg-info">
                    <i class="fas fa-clock me-1"></i>{{ now()->format('H:i') }}
                </span>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Info Hari Ini -->
            <div class="card border-primary mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="mb-2"><i class="fas fa-info-circle me-2"></i>Hari Ini: {{ now()->translatedFormat('l, d F Y') }}</h5>
                            <p class="text-muted mb-0">Pilih kelas yang akan Anda absensi. Sistem akan membuat pertemuan otomatis jika belum ada.</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-clipboard-check fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Kelas -->
            <div class="row">
                @forelse($kelas as $item)
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="mb-1">{{ $item->nama_kelas }}</h5>
                                    <div class="mb-2">
                                        <span class="badge bg-primary">{{ $item->mapel->nama }}</span>
                                        <span class="badge bg-secondary">{{ $item->jenjang->nama }}</span>
                                    </div>
                                </div>
                                <span class="badge bg-info">{{ $item->siswa->count() }} siswa</span>
                            </div>
                            
                            <div class="mb-3">
                                <div class="small text-muted">
                                    <div><i class="fas fa-calendar me-1"></i>{{ $item->hari }}</div>
                                    <div><i class="fas fa-clock me-1"></i>{{ date('H:i', strtotime($item->jam_mulai)) }} - {{ date('H:i', strtotime($item->jam_selesai)) }}</div>
                                    <div><i class="fas fa-map-marker-alt me-1"></i>{{ $item->ruangKelas->nama }}</div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="{{ route('guru.absensi.create', $item->id) }}" class="btn btn-primary">
                                    <i class="fas fa-clipboard-check me-1"></i>Ambil Absensi
                                </a>
                                <a href="{{ route('guru.absensi.riwayat', $item->id) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-history me-1"></i>Lihat Riwayat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-school fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum Ada Kelas</h5>
                            <p class="text-muted">Anda belum ditugaskan ke kelas manapun.</p>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Hubungi admin untuk ditugaskan ke kelas.
                            </div>
                        </div>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Panduan -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-question-circle me-2"></i>Cara Mengambil Absensi</h5>
                </div>
                <div class="card-body">
                    <ol>
                        <li>Pilih kelas yang akan di-absensi</li>
                        <li>Checklist siswa yang hadir</li>
                        <li>Input jam datang untuk setiap siswa (opsional)</li>
                        <li>Sistem otomatis menghitung keterlambatan</li>
                        <li>Simpan absensi</li>
                    </ol>
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Absensi yang sudah disimpan tidak dapat diubah. Pastikan data benar sebelum menyimpan.
                    </div>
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
