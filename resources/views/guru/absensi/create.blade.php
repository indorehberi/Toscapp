@extends('layouts.app')
@section('title', 'Ambil Absensi - ' . $kelas->nama_kelas)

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
                            <a class="nav-link" href="{{ route('guru.absensi.index') }}">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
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
                    <h3 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Ambil Absensi</h3>
                    <p class="text-muted mb-0">{{ $kelas->nama_kelas }} - {{ $pertemuanAktif->tanggal->translatedFormat('l, d F Y') }}</p>
                </div>
                <div>
                    <span class="badge bg-primary me-2">{{ $kelas->mapel->nama }}</span>
                    <span class="badge bg-secondary">{{ $kelas->jenjang->nama }}</span>
                </div>
            </div>

            <!-- Info Kelas -->
            <div class="card border-primary mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Informasi Kelas</h5>
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-2">
                                        <strong>Jadwal:</strong>
                                        <div class="text-muted small">
                                            {{ $kelas->hari }}, {{ date('H:i', strtotime($kelas->jam_mulai)) }} - {{ date('H:i', strtotime($kelas->jam_selesai)) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-2">
                                        <strong>Lokasi:</strong>
                                        <div class="text-muted small">
                                            {{ $kelas->ruangKelas->nama }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-3">Pertemuan #{{ $pertemuanAktif->id }}</h5>
                            <form id="formAbsensi" action="{{ route('guru.absensi.store', $kelas->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="pertemuan_id" value="{{ $pertemuanAktif->id }}">
                                
                                <div class="mb-3">
                                    <label for="jam_mulai_aktual" class="form-label fw-semibold">Jam Mulai Aktual <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control" 
                                           id="jam_mulai_aktual" name="jam_mulai_aktual" 
                                           value="{{ old('jam_mulai_aktual', now()->format('H:i')) }}" required>
                                    <div class="form-text">Jam mulai sebenarnya pertemuan ini</div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Siswa -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Daftar Siswa ({{ $kelas->siswa->count() }})</h5>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="checkAll">
                            <label class="form-check-label" for="checkAll">
                                Centang Semua
                            </label>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form id="formAbsensi">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th width="50">No</th>
                                        <th width="60">Hadir</th>
                                        <th>Nama Siswa</th>
                                        <th>Asal Sekolah</th>
                                        <th>Jam Datang</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kelas->siswa as $index => $siswa)
                                    @php
                                        $absensi = $pertemuanAktif->absensi->where('siswa_id', $siswa->id)->first();
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input absensi-checkbox" 
                                                       type="checkbox" 
                                                       name="absensi[{{ $siswa->id }}][hadir]" 
                                                       value="1" 
                                                       id="hadir_{{ $siswa->id }}"
                                                       {{ $absensi && $absensi->hadir ? 'checked' : '' }}>
                                            </div>
                                        </td>
                                        <td>
                                            <label for="hadir_{{ $siswa->id }}" class="form-check-label mb-0">
                                                <strong>{{ $siswa->name }}</strong>
                                            </label>
                                        </td>
                                        <td>{{ $siswa->asal_sekolah ?? '-' }}</td>
                                        <td width="150">
                                            <input type="time" 
                                                   class="form-control form-control-sm jam-datang" 
                                                   name="absensi[{{ $siswa->id }}][jam_datang]"
                                                   value="{{ $absensi && $absensi->jam_datang ? date('H:i', strtotime($absensi->jam_datang)) : '' }}"
                                                   data-siswa-id="{{ $siswa->id }}">
                                        </td>
                                        <td>
                                            <input type="text" 
                                                   class="form-control form-control-sm" 
                                                   name="absensi[{{ $siswa->id }}][keterangan]"
                                                   value="{{ $absensi->keterangan ?? '' }}"
                                                   placeholder="Opsional">
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="d-flex justify-content-between mb-5">
                <a href="{{ route('guru.absensi.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="fas fa-times me-1"></i>Batal
                </a>
                <button type="button" class="btn btn-primary px-4" onclick="submitAbsensi()">
                    <i class="fas fa-save me-1"></i>Simpan Absensi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check all functionality
    const checkAll = document.getElementById('checkAll');
    const checkboxes = document.querySelectorAll('.absensi-checkbox');
    
    checkAll.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
    
    // Auto-set waktu untuk yang dicentang
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const siswaId = this.id.replace('hadir_', '');
            const jamInput = document.querySelector(`.jam-datang[data-siswa-id="${siswaId}"]`);
            
            if (this.checked && !jamInput.value) {
                // Set waktu sekarang jika kosong
                const now = new Date();
                const hours = now.getHours().toString().padStart(2, '0');
                const minutes = now.getMinutes().toString().padStart(2, '0');
                jamInput.value = `${hours}:${minutes}`;
            } else if (!this.checked) {
                jamInput.value = '';
            }
        });
    });
});

function submitAbsensi() {
    // Validasi minimal satu siswa hadir
    const checkedCount = document.querySelectorAll('.absensi-checkbox:checked').length;
    if (checkedCount === 0) {
        if (!confirm('Tidak ada siswa yang dicentang hadir. Apakah Anda yakin ingin melanjutkan?')) {
            return;
        }
    }
    
    // Submit form
    document.getElementById('formAbsensi').submit();
}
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
.table th {
    background-color: #f8f9fa;
}
</style>
@endsection
