@extends('layouts.app')
@section('title', 'Tambah Jenjang Baru')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('admin.partials.sidebar')
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 px-4">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Jenjang Baru</h3>
                    <p class="text-muted mb-0">Tambah jenjang pendidikan baru ke sistem</p>
                </div>
                <a href="{{ route('admin.jenjang.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>

            <!-- Form -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.jenjang.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="nama" class="form-label fw-semibold">Nama Jenjang <span 
class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('nama') is-invalid 
@enderror" 
                                   id="nama" name="nama" value="{{ old('nama') }}" 
                                   placeholder="Contoh: SD, SMP, SMA, Calistung" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Masukkan nama jenjang pendidikan.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.jenjang.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i>Simpan Jenjang
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Contoh Jenjang -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Contoh Jenjang</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="border rounded p-3 text-center">
                                <i class="fas fa-child fa-2x text-primary mb-2"></i>
                                <h6>SD</h6>
                                <small class="text-muted">Sekolah Dasar</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 text-center">
                                <i class="fas fa-user-graduate fa-2x text-success mb-2"></i>
                                <h6>SMP</h6>
                                <small class="text-muted">Sekolah Menengah Pertama</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 text-center">
                                <i class="fas fa-user-tie fa-2x text-info mb-2"></i>
                                <h6>SMA</h6>
                                <small class="text-muted">Sekolah Menengah Atas</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 text-center">
                                <i class="fas fa-book-reader fa-2x text-warning mb-2"></i>
                                <h6>Calistung</h6>
                                <small class="text-muted">Baca Tulis Hitung</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

