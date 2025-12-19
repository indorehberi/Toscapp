@extends('layouts.app')
@section('title', 'Tambah Guru Baru')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')
        
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-user-plus me-2"></i>Tambah Guru Baru</h3>
                    <p class="text-muted mb-0">Isi data lengkap guru sesuai blueprint</p>
                </div>
                <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>

            <form action="{{ route('admin.guru.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Card 1: Identitas Guru -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Identitas Guru</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Email akan digunakan sebagai username login</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Data Akademik & Pekerjaan -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-briefcase me-2"></i>Data Akademik & Pekerjaan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="pendidikan_terakhir" class="form-label fw-semibold">Pendidikan Terakhir <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('pendidikan_terakhir') is-invalid @enderror" 
                                       id="pendidikan_terakhir" name="pendidikan_terakhir" 
                                       value="{{ old('pendidikan_terakhir') }}" 
                                       placeholder="Contoh: S1 Matematika, S2 Pendidikan" required>
                                @error('pendidikan_terakhir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="pekerjaan" class="form-label fw-semibold">Pekerjaan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('pekerjaan') is-invalid @enderror" 
                                       id="pekerjaan" name="pekerjaan" value="{{ old('pekerjaan') }}" 
                                       placeholder="Contoh: Guru Honorer, Dosen, dll" required>
                                @error('pekerjaan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="pengalaman_kerja" class="form-label fw-semibold">Pengalaman Kerja</label>
                            <textarea class="form-control" id="pengalaman_kerja" name="pengalaman_kerja" 
                                      rows="2" placeholder="Deskripsi pengalaman kerja">{{ old('pengalaman_kerja') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Kemampuan Mengajar -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-chalkboard me-2"></i>Kemampuan Mengajar</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Mata Pelajaran yang Bisa Diajar <span class="text-danger">*</span></label>
                                <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                    @foreach($mapel as $m)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="mapel_{{ $m->id }}" name="mapel_bisa_diajar[]" 
                                               value="{{ $m->id }}" {{ in_array($m->id, old('mapel_bisa_diajar', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="mapel_{{ $m->id }}">
                                            {{ $m->nama }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                @error('mapel_bisa_diajar')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Pilih minimal 1 mata pelajaran</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Jenjang yang Bisa Diajar <span class="text-danger">*</span></label>
                                <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                    @foreach($jenjang as $j)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="jenjang_{{ $j->id }}" name="jenjang_bisa_diajar[]" 
                                               value="{{ $j->id }}" {{ in_array($j->id, old('jenjang_bisa_diajar', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="jenjang_{{ $j->id }}">
                                            {{ $j->nama }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                @error('jenjang_bisa_diajar')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Pilih minimal 1 jenjang</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Kontak & Alamat -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-address-book me-2"></i>Kontak & Alamat</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Telepon/HP</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="is_active" class="form-label fw-semibold">Status Akun</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           id="is_active" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Aktifkan akun guru
                                    </label>
                                </div>
                                <div class="form-text">Jika dicentang, guru bisa langsung login</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label fw-semibold">Alamat Lengkap</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" name="address" rows="3">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="cv" class="form-label fw-semibold">CV (Opsional)</label>
                            <textarea class="form-control" id="cv" name="cv" 
                                      rows="2" placeholder="Ringkasan CV atau kualifikasi">{{ old('cv') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="d-flex justify-content-end gap-2 mb-5">
                    <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-times me-1"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-1"></i>Simpan Data Guru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
