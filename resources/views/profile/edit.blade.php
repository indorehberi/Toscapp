@extends('layouts.app')
@section('title', 'Edit Profil')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar sesuai role -->
        @if(auth()->user()->role === 'admin')
            @include('admin.partials.sidebar')
        @elseif(auth()->user()->role === 'siswa')
            <!-- Untuk siswa, kita gunakan sidebar dari dashboard siswa -->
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
                                <a class="nav-link" href="{{ route('siswa.dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a>
                            </li>
                            <li class="nav-item mb-2">
                                <a class="nav-link active" href="{{ route('profile.edit') }}">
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
        @elseif(auth()->user()->role === 'guru')
            @include('guru.partials.sidebar') <!-- Buat file ini jika perlu -->
        @endif
        
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-user-edit me-2"></i>Edit Profil</h3>
                    <p class="text-muted mb-0">Perbarui informasi akun Anda</p>
                </div>
                <!-- Tombol kembali sesuai role -->
                @if(auth()->user()->role === 'siswa')
                    <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                    </a>
                @elseif(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                    </a>
                @elseif(auth()->user()->role === 'guru')
                    <a href="{{ route('guru.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                    </a>
                @endif
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('status') === 'profile-updated')
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Profil berhasil diperbarui.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if($user->role === 'siswa')
                            <div class="col-md-6 mb-3">
                                <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                                <input type="text" class="form-control @error('asal_sekolah') is-invalid @enderror" 
                                       id="asal_sekolah" name="asal_sekolah" 
                                       value="{{ old('asal_sekolah', $user->asal_sekolah) }}">
                                @error('asal_sekolah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="kelas" class="form-label">Kelas</label>
                                <input type="text" class="form-control @error('kelas') is-invalid @enderror" 
                                       id="kelas" name="kelas" 
                                       value="{{ old('kelas', $user->kelas) }}" 
                                       placeholder="Contoh: 7A, 8B, 9C">
                                @error('kelas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="no_telp_siswa" class="form-label">No. Telepon Siswa</label>
                                <input type="text" class="form-control @error('no_telp_siswa') is-invalid @enderror" 
                                       id="no_telp_siswa" name="no_telp_siswa" 
                                       value="{{ old('no_telp_siswa', $user->no_telp_siswa) }}"
                                       placeholder="Contoh: 081234567890">
                                @error('no_telp_siswa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="no_telp_ortu" class="form-label">No. Telepon Orang Tua</label>
                                <input type="text" class="form-control @error('no_telp_ortu') is-invalid @enderror" 
                                       id="no_telp_ortu" name="no_telp_ortu" 
                                       value="{{ old('no_telp_ortu', $user->no_telp_ortu) }}"
                                       placeholder="Contoh: 081234567890">
                                @error('no_telp_ortu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label for="alamat" class="form-label">Alamat Lengkap</label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                          id="alamat" name="alamat" rows="3"
                                          placeholder="Alamat rumah lengkap">{{ old('alamat', $user->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="pilihan_jenjang" class="form-label">Pilihan Jenjang</label>
<select class="form-select @error('pilihan_jenjang') is-invalid @enderror" 
        id="pilihan_jenjang" name="pilihan_jenjang" required>
    <option value="" disabled {{ !$user->pilihan_jenjang ? 'selected' : '' }}>-- Pilih Jenjang --</option>
    <option value="SD" {{ old('pilihan_jenjang', $user->pilihan_jenjang) == 'SD' ? 'selected' : '' }}>SD</option>
    <option value="SMP" {{ old('pilihan_jenjang', $user->pilihan_jenjang) == 'SMP' ? 'selected' : '' }}>SMP</option>
    <option value="SMA" {{ old('pilihan_jenjang', $user->pilihan_jenjang) == 'SMA' ? 'selected' : '' }}>SMA</option>
    <option value="Calistung" {{ old('pilihan_jenjang', $user->pilihan_jenjang) == 'Calistung' ? 'selected' : '' }}>Calistung</option>
</select>

                                @error('pilihan_jenjang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif

                            @if($user->role === 'guru')
                            <div class="col-md-6 mb-3">
                                <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
                                <input type="text" class="form-control @error('pendidikan_terakhir') is-invalid @enderror" 
                                       id="pendidikan_terakhir" name="pendidikan_terakhir" 
                                       value="{{ old('pendidikan_terakhir', $user->pendidikan_terakhir) }}"
                                       placeholder="Contoh: S1 Pendidikan Matematika">
                                @error('pendidikan_terakhir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="pekerjaan" class="form-label">Pekerjaan</label>
                                <input type="text" class="form-control @error('pekerjaan') is-invalid @enderror" 
                                       id="pekerjaan" name="pekerjaan" 
                                       value="{{ old('pekerjaan', $user->pekerjaan) }}"
                                       placeholder="Contoh: Guru Matematika">
                                @error('pekerjaan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="mapel_bisa_diajar" class="form-label">Mata Pelajaran yang Bisa Diajar</label>
                                <input type="text" class="form-control @error('mapel_bisa_diajar') is-invalid @enderror" 
                                       id="mapel_bisa_diajar" name="mapel_bisa_diajar" 
                                       value="{{ old('mapel_bisa_diajar', $user->mapel_bisa_diajar) }}"
                                       placeholder="Contoh: Matematika, Fisika">
                                @error('mapel_bisa_diajar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Pisahkan dengan koma jika lebih dari satu</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="jenjang_bisa_diajar" class="form-label">Jenjang yang Bisa Diajar</label>
                                <input type="text" class="form-control @error('jenjang_bisa_diajar') is-invalid @enderror" 
                                       id="jenjang_bisa_diajar" name="jenjang_bisa_diajar" 
                                       value="{{ old('jenjang_bisa_diajar', $user->jenjang_bisa_diajar) }}"
                                       placeholder="Contoh: SD, SMP, SMA">
                                @error('jenjang_bisa_diajar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Pisahkan dengan koma jika lebih dari satu</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="no_telp" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control @error('no_telp') is-invalid @enderror" 
                                       id="no_telp" name="no_telp" 
                                       value="{{ old('no_telp', $user->no_telp) }}"
                                       placeholder="Contoh: 081234567890">
                                @error('no_telp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif

                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <!-- Tombol batal sesuai role -->
                            @if($user->role === 'siswa')
                                <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-secondary me-3">
                                    Batal
                                </a>
                            @elseif($user->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary me-3">
                                    Batal
                                </a>
                            @elseif($user->role === 'guru')
                                <a href="{{ route('guru.dashboard') }}" class="btn btn-outline-secondary me-3">
                                    Batal
                                </a>
                            @endif
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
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
</style>
@endsection