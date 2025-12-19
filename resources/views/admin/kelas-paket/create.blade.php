@extends('layouts.app')
@section('title', 'Tambah Kelas Paket')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')
        
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Kelas Paket</h3>
                    <p class="text-muted mb-0">Tambah paket kelas baru per jenjang</p>
                </div>
                <a href="{{ route('admin.kelas-paket.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.kelas-paket.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Paket <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama" name="nama" value="{{ old('nama') }}" 
                                       placeholder="Contoh: Kelas 4, Kelas 5, Calistung Dasar" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Nama paket kelas yang akan ditawarkan.</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="jenjang_id" class="form-label fw-semibold">Jenjang <span class="text-danger">*</span></label>
                                <select class="form-select @error('jenjang_id') is-invalid @enderror" 
                                        id="jenjang_id" name="jenjang_id" required>
                                    <option value="" disabled selected>-- Pilih Jenjang --</option>
                                    @foreach($jenjang as $j)
                                        <option value="{{ $j->id }}" {{ old('jenjang_id') == $j->id ? 'selected' : '' }}>
                                            {{ $j->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jenjang_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Pilih jenjang pendidikan.</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.kelas-paket.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i>Simpan Paket
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
