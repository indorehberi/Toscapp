@extends('layouts.app')
@section('title', 'Edit Kelas')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')
        
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Kelas</h3>
                    <p class="text-muted mb-0">Edit data {{ $kelas->nama_kelas }}</p>
                </div>
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST" id="formKelas">
                @csrf
                @method('PUT')
                
                <!-- Card 1: Informasi Dasar Kelas -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Dasar Kelas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_kelas" class="form-label fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_kelas') is-invalid @enderror" 
                                       id="nama_kelas" name="nama_kelas" 
                                       value="{{ old('nama_kelas', $kelas->nama_kelas) }}" 
                                       placeholder="Contoh: Kelas Matematika SD 4A" required>
                                @error('nama_kelas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="max_siswa" class="form-label fw-semibold">Max Siswa <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('max_siswa') is-invalid @enderror" 
                                       id="max_siswa" name="max_siswa" 
                                       value="{{ old('max_siswa', $kelas->max_siswa) }}" 
                                       min="1" max="20" required>
                                @error('max_siswa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Maksimal 10 siswa per kelas (sesuai blueprint)</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Kelas</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" name="deskripsi" rows="2" 
                                      placeholder="Deskripsi singkat tentang kelas">{{ old('deskripsi', $kelas->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Card 2: Lokasi Kelas -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Lokasi Kelas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="cabang_id" class="form-label fw-semibold">Cabang <span class="text-danger">*</span></label>
                                <select class="form-select @error('cabang_id') is-invalid @enderror" 
                                        id="cabang_id" name="cabang_id" required>
                                    <option value="" disabled {{ !old('cabang_id') && !$kelas->cabang_id ? 'selected' : '' }}>-- Pilih Cabang --</option>
                                    @foreach($cabang as $c)
                                        <option value="{{ $c->id }}" 
                                            {{ old('cabang_id', $kelas->cabang_id) == $c->id ? 'selected' : '' }}>
                                            {{ $c->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('cabang_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="gedung_id" class="form-label fw-semibold">Gedung <span class="text-danger">*</span></label>
                                <select class="form-select @error('gedung_id') is-invalid @enderror" 
                                        id="gedung_id" name="gedung_id" required disabled>
                                    <option value="" disabled selected>-- Pilih Gedung --</option>
                                </select>
                                @error('gedung_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="ruang_kelas_id" class="form-label fw-semibold">Ruang Kelas <span class="text-danger">*</span></label>
                                <select class="form-select @error('ruang_kelas_id') is-invalid @enderror" 
                                        id="ruang_kelas_id" name="ruang_kelas_id" required disabled>
                                    <option value="" disabled selected>-- Pilih Ruang --</option>
                                </select>
                                @error('ruang_kelas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Akademik -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Data Akademik</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jenjang_id" class="form-label fw-semibold">Jenjang <span class="text-danger">*</span></label>
                                <select class="form-select @error('jenjang_id') is-invalid @enderror" 
                                        id="jenjang_id" name="jenjang_id" required>
                                    <option value="" disabled {{ !old('jenjang_id') && !$kelas->jenjang_id ? 'selected' : '' }}>-- Pilih Jenjang --</option>
                                    @foreach($jenjang as $j)
                                        <option value="{{ $j->id }}" 
                                            {{ old('jenjang_id', $kelas->jenjang_id) == $j->id ? 'selected' : '' }}>
                                            {{ $j->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jenjang_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="mapel_id" class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select class="form-control @error('mapel_id') is-invalid @enderror" 
                                        id="mapel_id" name="mapel_id[]" multiple size="5" required>
                                    @php
                                        // ✅ PERBAIKAN: Ambil dari relationship, bukan column
                                        $selectedMapel = old('mapel_id', $kelas->mapel->pluck('id')->toArray() ?? []);
                                    @endphp
                                    @foreach($mapel as $m)
                                        <option value="{{ $m->id }}" 
                                            {{ in_array($m->id, $selectedMapel) ? 'selected' : '' }}>
                                            {{ $m->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('mapel_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Tahan Ctrl (atau Cmd di Mac) untuk memilih lebih dari satu</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Jadwal -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Jadwal Kelas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="hari" class="form-label fw-semibold">Hari <span class="text-danger">*</span></label>
                                <select class="form-control @error('hari') is-invalid @enderror" 
                                        id="hari" name="hari[]" multiple size="5" required>
                                    @php
                                        $oldHari = old('hari', $kelas->hari ?? []);
                                        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                                    @endphp
                                    @foreach($hariOptions as $hariOpt)
                                        <option value="{{ $hariOpt }}" 
                                            {{ in_array($hariOpt, $oldHari) ? 'selected' : '' }}>
                                            {{ $hariOpt }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('hari')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Tahan Ctrl (atau Cmd di Mac) untuk memilih lebih dari satu</div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('jam_mulai') is-invalid @enderror" 
                                       id="jam_mulai" name="jam_mulai" 
                                       value="{{ old('jam_mulai', date('H:i', strtotime($kelas->jam_mulai))) }}" required>
                                @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="jam_selesai" class="form-label fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('jam_selesai') is-invalid @enderror" 
                                       id="jam_selesai" name="jam_selesai" 
                                       value="{{ old('jam_selesai', date('H:i', strtotime($kelas->jam_selesai))) }}" required>
                                @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 5: Pengajar -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Pengajar</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Guru <span class="text-danger">*</span></label>
                            <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                @forelse($guru as $g)
                                <div class="form-check mb-2">
                                    @php
                                        // ✅ PERBAIKAN: Ambil dari relationship
                                        $oldGuru = old('guru_id', $kelas->guru->pluck('id')->toArray() ?? []);
                                    @endphp
                                    <input class="form-check-input" type="checkbox" 
                                           id="guru_{{ $g->id }}" name="guru_id[]" 
                                           value="{{ $g->id }}" 
                                           {{ in_array($g->id, $oldGuru) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="guru_{{ $g->id }}">
                                        {{ $g->name }} 
                                        <small class="text-muted">({{ $g->pendidikan_terakhir }})</small>
                                    </label>
                                </div>
                                @empty
                                <p class="text-muted mb-0">Belum ada guru yang tersedia.</p>
                                <a href="{{ route('admin.guru.create') }}" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="fas fa-plus me-1"></i>Tambah Guru
                                </a>
                                @endforelse
                            </div>
                            @error('guru_id')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Pilih minimal 1 guru untuk mengajar kelas ini</div>
                        </div>
                    </div>
                </div>

                <!-- Card 6: Siswa -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Siswa</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Siswa 
                                @if($kelas->jenjang)
                                    <span class="badge bg-info">(Jenjang: {{ $kelas->jenjang->nama }})</span>
                                @endif
                            </label>
                            
                            @if($kelas->jenjang)
                            <div class="alert alert-info mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                Hanya menampilkan siswa dengan jenjang <strong>{{ $kelas->jenjang->nama }}</strong>.
                                Siswa dapat mengubah jenjang di menu "Edit Profil" mereka.
                            </div>
                            @endif
                            
                            <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto;" id="siswa-container">
                                @php
                                    // ✅ Ambil siswa yang sudah dipilih
                                    $selectedSiswa = old('siswa_id', $kelas->siswa->pluck('id')->toArray() ?? []);
                                @endphp
                                
                                @forelse($siswa as $s)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" 
                                           id="siswa_{{ $s->id }}" name="siswa_id[]" 
                                           value="{{ $s->id }}" 
                                           {{ in_array($s->id, $selectedSiswa) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="siswa_{{ $s->id }}">
                                        {{ $s->name }} 
                                        <small class="text-muted">
                                            ({{ $s->asal_sekolah ?? '-' }} • {{ $s->kelas ?? '-' }})
                                            @if($s->pilihan_jenjang)
                                                <span class="badge bg-success ms-2">{{ $s->pilihan_jenjang }}</span>
                                            @endif
                                        </small>
                                    </label>
                                </div>
                                @empty
                                <div class="text-center py-3">
                                    <i class="fas fa-users-slash fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-1">
                                        @if($kelas->jenjang)
                                            Tidak ada siswa dengan jenjang <strong>{{ $kelas->jenjang->nama }}</strong>.
                                        @else
                                            Kelas belum memiliki jenjang. Pilih jenjang terlebih dahulu.
                                        @endif
                                    </p>
                                    <small class="text-muted">
                                        Siswa harus memilih jenjang di menu "Edit Profil" mereka.
                                    </small>
                                </div>
                                @endforelse
                            </div>
                            @error('siswa_id')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Card 7: Status -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-toggle-on me-2"></i>Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" 
                                   id="is_active" name="is_active" value="1" 
                                   {{ old('is_active', $kelas->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">
                                Aktifkan Kelas
                            </label>
                        </div>
                        <div class="form-text">Jika dinonaktifkan, kelas tidak akan muncul di pilihan.</div>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="d-flex justify-content-end gap-2 mb-5">
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-times me-1"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cabangSelect = document.getElementById('cabang_id');
    const gedungSelect = document.getElementById('gedung_id');
    const ruangSelect = document.getElementById('ruang_kelas_id');
    
    // Buat data struktur dari PHP
    const gedungData = {};
    const ruangData = {};
    
    // Isi data dari PHP ke JavaScript
    @foreach($cabang as $cabangItem)
        gedungData[{{ $cabangItem->id }}] = [
            @foreach($cabangItem->gedung as $gedungItem)
            {
                id: {{ $gedungItem->id }},
                nama: '{{ addslashes($gedungItem->nama) }}'
            },
            @endforeach
        ];
        
        @foreach($cabangItem->gedung as $gedungItem)
            ruangData[{{ $gedungItem->id }}] = [
                @foreach($gedungItem->ruangKelas as $ruangItem)
                {
                    id: {{ $ruangItem->id }},
                    nama: '{{ addslashes($ruangItem->nama) }}',
                    kapasitas: {{ $ruangItem->kapasitas }}
                },
                @endforeach
            ];
        @endforeach
    @endforeach
    
    // Handler perubahan cabang
    cabangSelect.addEventListener('change', function() {
        const cabangId = this.value;
        
        // Reset gedung
        gedungSelect.innerHTML = '<option value="" disabled selected>-- Pilih Gedung --</option>';
        gedungSelect.disabled = !cabangId;
        
        // Reset ruang
        ruangSelect.innerHTML = '<option value="" disabled selected>-- Pilih Ruang --</option>';
        ruangSelect.disabled = true;
        
        if (cabangId && gedungData[cabangId]) {
            if (gedungData[cabangId].length > 0) {
                gedungData[cabangId].forEach(gedung => {
                    const option = document.createElement('option');
                    option.value = gedung.id;
                    option.textContent = gedung.nama;
                    gedungSelect.appendChild(option);
                });
                gedungSelect.disabled = false;
            } else {
                gedungSelect.innerHTML = `
                    <option value="" disabled selected>
                        ⚠️ Cabang ini belum memiliki gedung
                    </option>
                    <option value="" disabled>
                        Silakan tambah gedung terlebih dahulu
                    </option>
                `;
                gedungSelect.disabled = false;
            }
        }
    });
    
    // Handler perubahan gedung
    gedungSelect.addEventListener('change', function() {
        const gedungId = this.value;
        
        // Reset ruang
        ruangSelect.innerHTML = '<option value="" disabled selected>-- Pilih Ruang --</option>';
        ruangSelect.disabled = !gedungId;
        
        if (gedungId && ruangData[gedungId]) {
            if (ruangData[gedungId].length > 0) {
                ruangData[gedungId].forEach(ruang => {
                    const option = document.createElement('option');
                    option.value = ruang.id;
                    option.textContent = ruang.nama + ' (Kapasitas: ' + ruang.kapasitas + ')';
                    ruangSelect.appendChild(option);
                });
                ruangSelect.disabled = false;
            } else {
                ruangSelect.innerHTML = `
                    <option value="" disabled selected>
                        ⚠️ Gedung ini belum memiliki ruang kelas
                    </option>
                    <option value="" disabled>
                        Silakan tambah ruang kelas terlebih dahulu
                    </option>
                `;
                ruangSelect.disabled = false;
            }
        }
    });
    
    // Inisialisasi berdasarkan data yang ada
    function initializeDropdowns() {
        const cabangId = '{{ old("cabang_id", $kelas->cabang_id) }}';
        const gedungId = '{{ old("gedung_id", $kelas->gedung_id) }}';
        const ruangId = '{{ old("ruang_kelas_id", $kelas->ruang_kelas_id) }}';
        
        if (cabangId) {
            cabangSelect.value = cabangId;
            cabangSelect.dispatchEvent(new Event('change'));
            
            // Tunggu sedikit untuk dropdown terisi
            setTimeout(() => {
                if (gedungId) {
                    gedungSelect.value = gedungId;
                    gedungSelect.dispatchEvent(new Event('change'));
                    
                    setTimeout(() => {
                        if (ruangId) {
                            ruangSelect.value = ruangId;
                        }
                    }, 100);
                }
            }, 100);
        }
    }
    
    // Panggil inisialisasi
    initializeDropdowns();
});
</script>

<!-- Include Bootstrap 5 untuk multiple select styling -->
<style>
select[multiple] {
    height: auto;
    min-height: 100px;
}
select[multiple] option {
    padding: 8px 12px;
    border-bottom: 1px solid #eee;
}
select[multiple] option:checked {
    background-color: #007bff;
    color: white;
}

select[multiple] {
    min-height: 150px;
    padding: 8px;
}
select[multiple] option {
    padding: 8px 12px;
    margin: 2px 0;
    border-radius: 4px;
}
select[multiple] option:checked {
    background-color: #007bff !important;
    color: white;
}
select[multiple] option:hover {
    background-color: #f8f9fa;
}
select option[disabled]:first-child {
    color: #dc3545 !important;
    font-weight: bold;
}
select option[disabled]:not(:first-child) {
    color: #6c757d !important;
    font-style: italic;
}
</style>
@endsection