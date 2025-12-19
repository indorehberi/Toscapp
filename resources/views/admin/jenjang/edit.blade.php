@extends('layouts.app')
@section('title', 'Edit Jenjang')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')
        
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Jenjang</h3>
                    <p class="text-muted mb-0">Edit data jenjang {{ $jenjang->nama }}</p>
                </div>
                <a href="{{ route('admin.jenjang.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.jenjang.update', $jenjang->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="nama" class="form-label fw-semibold">Nama Jenjang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" value="{{ old('nama', $jenjang->nama) }}" 
                                   placeholder="Contoh: SD, SMP, SMA, Calistung" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.jenjang.index') }}" class="btn btn-outline-secondary px-4">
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
    </div>
</div>
@endsection
