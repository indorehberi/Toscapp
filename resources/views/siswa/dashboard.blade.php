@extends('layouts.app')
@section('title', 'Dashboard Siswa')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Siswa -->
        <div class="col-md-3 col-lg-2 px-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                        <h6 class="mb-1">{{ auth()->user()->name }}</h6>
                        <span class="badge bg-success">SISWA</span>
                        <div class="text-muted small mt-1">
                            {{ auth()->user()->asal_sekolah ?? '-' }}
                        </div>
                    </div>
                    
                    <h6 class="text-muted mb-3">MENU SISWA</h6>
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a class="nav-link active" href="{{ route('siswa.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        
    {{-- SEMENTARA NONAKTIF --}}
    {{--                        
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="#">
                                <i class="fas fa-calendar-alt me-2"></i>Jadwal Kelas
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="#">
                                <i class="fas fa-clipboard-list me-2"></i>Absensi Saya
                            </a>
                        </li>
    --}}                        
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="#">
                                <i class="fas fa-book me-2"></i>Modul & Soal
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="#">
                                <i class="fas fa-chart-line me-2"></i>Nilai & Progress
                            </a>
                        </li>
                        
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user-edit me-2"></i>Edit Profil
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
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
<h3 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Dashboard Siswa</h3>
<div class="d-flex align-items-center">
    <span class="badge bg-success me-3">
        <i class="fas fa-user me-1"></i> {{ $user->name }}
    </span>
    <span class="badge bg-primary">
        <i class="fas fa-school me-1"></i> {{ $kelasCount }} Kelas
    </span>
</div>
</div>


            <!-- Welcome Card -->
            <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-2">Halo, {{ $user->name }}!</h4>
                <p class="text-muted mb-0">
                    Selamat datang di sistem bimbingan belajar Tosca. 
                    @if($kelasCount > 0)
                        Anda terdaftar di <strong>{{ $kelasCount }} kelas</strong>.
                    @else
                        Anda belum terdaftar di kelas manapun.
                    @endif
                </p>
            </div>
            <div class="col-md-4 text-end">
                <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                    <i class="fas fa-user-graduate fa-3x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

            <!-- Statistik -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card border-primary">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-school fa-3x text-primary mb-3"></i>
                            <h5>Kelas Diikuti</h5>
                            <h2 class="text-primary">{{ $kelasCount }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-success">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-clipboard-check fa-3x text-success mb-3"></i>
                            <h5>Kehadiran</h5>
                            <h2 class="text-success">0%</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-info">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-tasks fa-3x text-info mb-3"></i>
                            <h5>Soal Dikerjakan</h5>
                            <h2 class="text-info">0</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-warning">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-chart-line fa-3x text-warning mb-3"></i>
                            <h5>Rata-rata Nilai</h5>
                            <h2 class="text-warning">-</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kelas Saya -->
            @if($kelasCount > 0)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-school me-2"></i>Kelas Saya</h5>
                        <span class="badge bg-primary">{{ $kelasCount }} Kelas</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($kelasSiswa as $kelas)
                        <div class="col-md-4 mb-3">
                            <div class="card border h-100">
                                <div class="card-header bg-{{ $kelas->is_active ? 'success' : 'secondary' }} text-white">
                                    <h6 class="mb-0">{{ $kelas->nama_kelas }}</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <small class="text-muted">Mata Pelajaran:</small>
                                        <div>
                                            @foreach($kelas->mapel as $mapel)
                                                <span class="badge bg-primary mb-1">{{ $mapel->nama }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Jadwal:</small>
                                        <div>
                                            @if(is_array($kelas->hari))
                                                <span class="badge bg-info">{{ implode(', ', $kelas->hari) }}</span>
                                            @else
                                                <span class="badge bg-info">{{ $kelas->hari }}</span>
                                            @endif
                                            <br>
                                            <small>{{ date('H:i', strtotime($kelas->jam_mulai)) }} - {{ date('H:i', strtotime($kelas->jam_selesai)) }}</small>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Lokasi:</small>
                                        <div>{{ $kelas->ruangKelas->nama ?? '-' }}, {{ $kelas->cabang->nama ?? '-' }}</div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Guru:</small>
                                        <div>
                                            @foreach($kelas->guru as $guru)
                                                <small class="d-block">{{ $guru->name }}</small>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a href="{{ route('admin.kelas.show', $kelas->id) }}" class="btn btn-sm btn-outline-primary w-100">
                                            <i class="fas fa-info-circle me-1"></i>Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

<!-- Jadwal Hari Ini -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-calendar-day me-2"></i>Kelas Hari Ini</h5>
            <span class="badge bg-primary">{{ date('l, d F Y') }}</span>
        </div>
    </div>
    <div class="card-body">
        @if($kelasHariIni->count() > 0)  <!-- Pakai $kelasHariIni dari controller -->
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Jam</th>
                        <th>Lokasi</th>
                        <th>Guru</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelasHariIni as $kelas)  <!-- Pakai $kelasHariIni -->
                    <tr>
                        <td>
                            @foreach($kelas->mapel as $mapel)
                                <div>{{ $mapel->nama }}</div>
                            @endforeach
                        </td>
                        <td>{{ date('H:i', strtotime($kelas->jam_mulai)) }} - {{ date('H:i', strtotime($kelas->jam_selesai)) }}</td>
                        <td>{{ $kelas->ruangKelas->nama ?? '-' }}</td>
                        <td>
                            @foreach($kelas->guru as $guru)
                                <div>{{ $guru->name }}</div>
                            @endforeach
                        </td>
                        <td>
                            @if($kelas->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.kelas.show', $kelas->id) }}" class="btn btn-sm btn-outline-info">
                                <i class="fas fa-info-circle"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
            <p class="text-muted">Tidak ada kelas hari ini.</p>
            @if($kelasCount == 0)
                <small class="text-muted">
                    Anda belum terdaftar di kelas manapun.
                </small>
            @endif
        </div>
        @endif
    </div>
</div>
            <!-- Pesan dari Guru/Admin -->
{{-- SEMENTARA NONAKTIF SAMPAI FITUR SIAP --}}
{{--            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-comment-alt me-2"></i>Pesan dari Guru</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <div>
                                    <strong>Bpk. Andi</strong>
                                    <div class="text-muted small">Guru Matematika</div>
                                    <p class="mb-0 mt-1">Jangan lupa kerjakan PR halaman 45-46.</p>
                                    <small class="text-muted">2 jam yang lalu</small>
                                </div>
                            </div>
                            <div class="text-center">
                                <a href="#" class="btn btn-outline-info btn-sm">Lihat Semua Pesan</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-warning text-white">
                            <h5 class="mb-0"><i class="fas fa-bullhorn me-2"></i>Pengumuman Admin</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning mb-3">
                                <h6><i class="fas fa-exclamation-circle me-2"></i>Libur Nasional</h6>
                                <p class="mb-0 small">Kelas diliburkan pada tanggal 25 Desember 2024.</p>
                            </div>
                            <div class="text-center">
                                <a href="#" class="btn btn-outline-warning btn-sm">Lihat Semua Pengumuman</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
--}}            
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