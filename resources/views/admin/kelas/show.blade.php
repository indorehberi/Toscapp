@extends('layouts.app')
@section('title', 'Detail Kelas: ' . $kelas->nama_kelas)

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')
        
        <div class="col-md-9 col-lg-10 px-4">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0">
                        <i class="fas fa-school me-2"></i>Detail Kelas
                    </h3>
                    <p class="text-muted mb-0">{{ $kelas->nama_kelas }}</p>
                </div>
                <div>
                    <!-- Tombol Kembali menyesuaikan role -->
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar Kelas
                        </a>
                        <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                    @elseif(auth()->user()->role === 'siswa')
                        <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                        </a>
                    @endif
                </div>
            </div>

            <!-- Info Status -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert {{ $kelas->is_active ? 'alert-success' : 'alert-secondary' }} d-flex align-items-center">
                        <i class="fas {{ $kelas->is_active ? 'fa-check-circle' : 'fa-pause-circle' }} fa-2x me-3"></i>
                        <div class="flex-grow-1">
                            <h5 class="mb-1">Status: {{ $kelas->is_active ? 'AKTIF' : 'NONAKTIF' }}</h5>
                            <p class="mb-0">
                                Kelas ini {{ $kelas->is_active ? 'sedang berjalan dan menerima siswa baru' : 'sedang tidak aktif' }}
                            </p>
                        </div>
                        <!-- TOMBOL HAPUS HANYA UNTUK ADMIN -->
                        @if(auth()->user()->role === 'admin')
                        <div>
                            <form action="{{ route('admin.kelas.destroy', $kelas->id) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('Hapus kelas {{ $kelas->nama_kelas }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-trash me-1"></i>Hapus Kelas
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="row">
                <!-- Kolom Kiri: Informasi Dasar -->
                <div class="col-lg-8 mb-4">
                    <!-- Card Informasi Kelas -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Kelas</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Nama Kelas</label>
                                    <p class="fw-semibold">{{ $kelas->nama_kelas }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Jenjang</label>
                                    <p class="fw-semibold">
                                        <span class="badge bg-secondary">{{ $kelas->jenjang->nama }}</span>
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Maksimum Siswa</label>
                                    <p class="fw-semibold">{{ $kelas->max_siswa }} siswa</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Sisa Kuota</label>
                                    <p class="fw-semibold">
                                        <span class="badge {{ $kelas->sisaKuota() > 0 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $kelas->sisaKuota() }} kursi tersedia
                                        </span>
                                    </p>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label text-muted">Deskripsi</label>
                                    <p class="fw-semibold">{{ $kelas->deskripsi ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Mata Pelajaran -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-book me-2"></i>Mata Pelajaran</h5>
                        </div>
                        <div class="card-body">
                            @if($kelas->mapel->count() > 0)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($kelas->mapel as $mapel)
                                        <span class="badge bg-primary py-2 px-3" style="font-size: 1em">
                                            <i class="fas fa-book-open me-1"></i>{{ $mapel->nama }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <i class="fas fa-book fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada mata pelajaran</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Card Jadwal -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Jadwal Kelas</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Hari</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        @if(is_array($kelas->hari))
                                            @foreach($kelas->hari as $hari)
                                                <span class="badge bg-info py-2 px-3">
                                                    <i class="fas fa-calendar-day me-1"></i>{{ $hari }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="badge bg-info py-2 px-3">
                                                <i class="fas fa-calendar-day me-1"></i>{{ $kelas->hari }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Jam</label>
                                    <p class="fw-semibold">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ date('H:i', strtotime($kelas->jam_mulai)) }} - {{ date('H:i', strtotime($kelas->jam_selesai)) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Lokasi & Pengajar -->
                <div class="col-lg-4 mb-4">
                    <!-- Card Lokasi -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Lokasi</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label text-muted">Cabang</label>
                                <p class="fw-semibold">
                                    <i class="fas fa-building me-1"></i>{{ $kelas->cabang->nama }}
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Gedung</label>
                                <p class="fw-semibold">
                                    <i class="fas fa-home me-1"></i>{{ $kelas->gedung->nama }}
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Ruang Kelas</label>
                                <p class="fw-semibold">
                                    <i class="fas fa-door-open me-1"></i>{{ $kelas->ruangKelas->nama }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Pengajar -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Pengajar</h5>
                        </div>
                        <div class="card-body">
                            @if($kelas->guru->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($kelas->guru as $guru)
                                        <div class="list-group-item d-flex align-items-center px-0 border-0">
                                            <div class="flex-shrink-0">
                                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                                                    {{ substr($guru->name, 0, 1) }}
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0">{{ $guru->name }}</h6>
                                                <small class="text-muted">{{ $guru->pendidikan_terakhir ?? '-' }}</small>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <i class="fas fa-user-tie fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada pengajar</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Card Siswa - HANYA UNTUK ADMIN -->
                    @if(auth()->user()->role === 'admin')
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-users me-2"></i>Siswa</span>
                                <span class="badge bg-primary">{{ $kelas->siswa->count() }}/{{ $kelas->max_siswa }}</span>
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($kelas->siswa->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($kelas->siswa as $siswa)
                                        <div class="list-group-item d-flex align-items-center px-0 border-0">
                                            <div class="flex-shrink-0">
                                                <div class="avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center">
                                                    {{ substr($siswa->name, 0, 1) }}
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0">{{ $siswa->name }}</h6>
                                                <small class="text-muted">
                                                    {{ $siswa->asal_sekolah ?? '-' }} • {{ $siswa->kelas ?? '-' }}
                                                </small>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada siswa</p>
                                    <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-user-plus me-1"></i>Tambah Siswa
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Progress Bar Kuota - HANYA UNTUK ADMIN -->
            @if(auth()->user()->role === 'admin')
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistik Kuota Kelas</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Kapasitas Kelas</span>
                            <span>{{ $kelas->siswa->count() }} / {{ $kelas->max_siswa }}</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            @php
                                $percentage = ($kelas->siswa->count() / $kelas->max_siswa) * 100;
                                $color = $percentage < 70 ? 'bg-success' : ($percentage < 90 ? 'bg-warning' : 'bg-danger');
                            @endphp
                            <div class="progress-bar {{ $color }} progress-bar-striped progress-bar-animated" 
                                 role="progressbar" 
                                 style="width: {{ $percentage }}%" 
                                 aria-valuenow="{{ $percentage }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                {{ round($percentage, 1) }}%
                            </div>
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <h4 class="text-primary">{{ $kelas->siswa->count() }}</h4>
                                <p class="mb-0 text-muted">Siswa Terdaftar</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <h4 class="text-success">{{ $kelas->sisaKuota() }}</h4>
                                <p class="mb-0 text-muted">Kursi Tersedia</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <h4 class="text-warning">{{ $kelas->guru->count() }}</h4>
                                <p class="mb-0 text-muted">Pengajar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-weight: bold;
}
.progress-bar {
    transition: width 1s ease-in-out;
}
.list-group-item:hover {
    background-color: #f8f9fa;
}
</style>
@endsection