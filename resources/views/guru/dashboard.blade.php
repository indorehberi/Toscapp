@extends('layouts.app')
@section('title', 'Dashboard Guru')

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
                    
                    <h6 class="text-muted mb-3">MENU GURU</h6>
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a class="nav-link active" href="{{ route('guru.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="#">
                                <i class="fas fa-calendar-check me-2"></i>Absensi Siswa
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="#">
                                <i class="fas fa-tasks me-2"></i>Latihan Soal
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="#">
                                <i class="fas fa-comment-alt me-2"></i>Pesan ke Siswa
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="#">
                                <i class="fas fa-money-bill-wave me-2"></i>Honor & Transport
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
                <h3 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Dashboard Guru</h3>
                <div class="d-flex align-items-center">
                    <span class="badge bg-info me-3">
                        <i class="fas fa-user-tie me-1"></i> {{ auth()->user()->name }}
                    </span>
                    <button class="btn btn-sm btn-outline-primary" id="toggleKeuangan">
                        <i class="fas fa-eye me-1"></i>Tampilkan Honor
                    </button>
                </div>
            </div>

            <!-- Welcome Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="mb-2">Selamat datang, Guru {{ auth()->user()->name }}!</h4>
                            <p class="text-muted mb-0">
                                Anda mengajar {{ auth()->user()->mapelBisaDiajar()->count() }} mata pelajaran 
                                untuk {{ auth()->user()->jenjangBisaDiajar()->count() }} jenjang.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <i class="fas fa-chalkboard-teacher fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kelas yang Diampu -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-school me-2"></i>Kelas yang Diampu</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Kelas</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Jenjang</th>
                                    <th>Jadwal</th>
                                    <th>Jumlah Siswa</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
 // Untuk testing, kita ambil 2 kelas contoh
                                    $kelasContoh = [
                                        (object)['nama' => 'Matematika SD 4A', 'mapel' => 'Matematika', 'jenjang' => 'SD', 
                                                'hari' => 'Senin', 'jam' => '14:00-16:00', 'siswa' => 8],
                                        (object)['nama' => 'Fisika SMP 8B', 'mapel' => 'Fisika', 'jenjang' => 'SMP', 
                                                'hari' => 'Rabu', 'jam' => '16:00-18:00', 'siswa' => 6],
                                    ];
                                @endphp
                                
                                @foreach($kelasContoh as $kelas)
                                <tr>
                                    <td>
                                        <strong>{{ $kelas->nama }}</strong>
                                        <div class="text-muted small">
                                            <i class="fas fa-map-marker-alt me-1"></i>Ruang 101
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $kelas->mapel }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $kelas->jenjang }}</span>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div><i class="fas fa-calendar me-1"></i>{{ $kelas->hari }}</div>
                                            <div><i class="fas fa-clock me-1"></i>{{ $kelas->jam }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $kelas->siswa }} siswa</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-clipboard-check me-1"></i>Absensi
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                                
                                <tr>
                                    <td colspan="6" class="text-center py-3">
                                        <div class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Data kelas akan muncul setelah admin menugaskan Anda ke kelas.
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Absensi Hari Ini -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Absensi Hari Ini</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-success mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Hadir Hari Ini</h6>
                                            <h2 class="mb-0 text-success">0</h2>
                                        </div>
                                        <i class="fas fa-user-check fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-warning mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Belum Absen</h6>
                                            <h2 class="mb-0 text-warning">0</h2>
                                        </div>
                                        <i class="fas fa-user-clock fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Cara Menggunakan Fitur Absensi:</h6>
                        <ol class="mb-0">
                            <li>Pilih kelas yang akan di-absensi</li>
                            <li>Checklist siswa yang hadir</li>
                            <li>Input jam datang untuk menghitung keterlambatan</li>
                            <li>Sistem otomatis hitung telat dan simpan ke database</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Keuangan (Sembunyikan/Tampilkan) -->
            <div class="card border-0 shadow-sm mb-4" id="cardKeuangan" style="display: none;">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Informasi Keuangan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-primary mb-3">
                                <div class="card-body">
                                    <h6 class="mb-2">Honor Mengajar per Kelas</h6>
                                    <h3 class="mb-0 text-primary" id="honorText">Rp 50.000</h3>
                                    <small class="text-muted">Per pertemuan per kelas</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-success mb-3">
                                <div class="card-body">
                                    <h6 class="mb-2">Transport Harian</h6>
                                    <h3 class="mb-0 text-success" id="transportText">Rp 20.000</h3>
                                    <small class="text-muted">Sekali per hari mengajar</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-calendar-alt me-2"></i>Perhitungan Bulan Ini (27-30):</h6>
                        <p class="mb-0">
                            Total honor: <strong>Rp 0</strong> | Total transport: <strong>Rp 0</strong>
                            <br>
                            <small>Perhitungan otomatis berdasarkan absensi yang tercatat</small>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body">
                            <i class="fas fa-clipboard-check fa-3x text-primary mb-3"></i>
                            <h5>Ambil Absensi</h5>
                            <p class="text-muted small">Absensi siswa per kelas</p>
                            <button class="btn btn-outline-primary w-100">Mulai Absensi</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body">
                            <i class="fas fa-tasks fa-3x text-success mb-3"></i>
                            <h5>Upload Soal</h5>
                            <p class="text-muted small">Upload latihan soal</p>
                            <button class="btn btn-outline-success w-100">Upload Soal</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body">
                            <i class="fas fa-comment-alt fa-3x text-info mb-3"></i>
                            <h5>Kirim Pesan</h5>
                            <p class="text-muted small">Pesan ke siswa/admin</p>
                            <button class="btn btn-outline-info w-100">Kirim Pesan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk toggle keuangan -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggleKeuangan');
    const cardKeuangan = document.getElementById('cardKeuangan');
    const honorText = document.getElementById('honorText');
    const transportText = document.getElementById('transportText');
    
    let isVisible = false;
    
    toggleBtn.addEventListener('click', function() {
        isVisible = !isVisible;
        
        if (isVisible) {
            cardKeuangan.style.display = 'block';
            toggleBtn.innerHTML = '<i class="fas fa-eye-slash me-1"></i>Sembunyikan Honor';
            toggleBtn.classList.remove('btn-outline-primary');
            toggleBtn.classList.add('btn-primary');
            
            // Simulasi angka acak untuk demo
            honorText.textContent = 'Rp ' + Math.floor(Math.random() * 100000).toLocaleString('id-ID');
            transportText.textContent = 'Rp ' + Math.floor(Math.random() * 50000).toLocaleString('id-ID');
        } else {
            cardKeuangan.style.display = 'none';
            toggleBtn.innerHTML = '<i class="fas fa-eye me-1"></i>Tampilkan Honor';
            toggleBtn.classList.remove('btn-primary');
            toggleBtn.classList.add('btn-outline-primary');
        }
    });
});
</script>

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
EOF