@extends('layouts.app')
@section('title', 'Edit Siswa')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')
        
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Siswa</h3>
                    <p class="text-muted mb-0">Edit data {{ $siswa->name }}</p>
                </div>
                <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>

            <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <!-- Card 1: Identitas Siswa -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Identitas Siswa</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $siswa->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $siswa->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Kosongkan jika tidak ingin mengubah password</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Data Akademik -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Data Akademik</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="asal_sekolah" class="form-label fw-semibold">Asal Sekolah <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('asal_sekolah') is-invalid @enderror" 
                                       id="asal_sekolah" name="asal_sekolah" 
                                       value="{{ old('asal_sekolah', $siswa->asal_sekolah) }}" required>
                                @error('asal_sekolah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="kelas" class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kelas') is-invalid @enderror" 
                                       id="kelas" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" 
                                       placeholder="Contoh: 4A, 5B" required>
                                @error('kelas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="kelas_paket_id" class="form-label fw-semibold">Paket Kelas</label>
                                <select class="form-select @error('kelas_paket_id') is-invalid @enderror" 
                                        id="kelas_paket_id" name="kelas_paket_id">
                                    <option value="">-- Pilih Paket --</option>
                                    @foreach($kelasPaket as $paket)
                                        <option value="{{ $paket->id }}" 
                                            {{ old('kelas_paket_id', $siswa->kelas_paket_id) == $paket->id ? 'selected' : '' }}>
                                            {{ $paket->jenjang->nama }} - {{ $paket->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelas_paket_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Kontak & Alamat -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-address-book me-2"></i>Kontak & Alamat</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Telepon/HP Siswa</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" 
                                       value="{{ old('phone', $siswa->profile->phone ?? '') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            @php
                                $extraData = $siswa->profile && $siswa->profile->extra_data 
                                    ? json_decode($siswa->profile->extra_data, true) 
                                    : [];
                            @endphp
                            
                            <div class="col-md-6 mb-3">
                                <label for="nama_ortu" class="form-label fw-semibold">Nama Orang Tua</label>
                                <input type="text" class="form-control" 
                                       id="nama_ortu" name="nama_ortu" 
                                       value="{{ old('nama_ortu', $extraData['nama_ortu'] ?? '') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label fw-semibold">Alamat Lengkap</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" name="address" rows="3">{{ old('address', $siswa->profile->address ?? '') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone_ortu" class="form-label fw-semibold">Telepon Orang Tua</label>
                                <input type="text" class="form-control" 
                                       id="phone_ortu" name="phone_ortu" 
                                       value="{{ old('phone_ortu', $extraData['phone_ortu'] ?? '') }}">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="is_active" class="form-label fw-semibold">Status Akun</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           id="is_active" name="is_active" value="1" 
                                           {{ old('is_active', $siswa->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Aktifkan akun siswa
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="d-flex justify-content-end gap-2 mb-5">
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary px-4">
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
@endsection
