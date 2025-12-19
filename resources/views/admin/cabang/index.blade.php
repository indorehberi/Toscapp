@extends('layouts.app')
@section('title', 'Manajemen Cabang & Gedung')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')
        
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Manajemen Cabang & Gedung</h3>
                    <p class="text-muted mb-0">Kelola cabang, gedung, dan ruang kelas</p>
                </div>
                <a href="{{ route('admin.cabang.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-1"></i>Tambah Cabang
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0" width="50">#</th>
                                    <th class="border-0">Nama Cabang</th>
                                    <th class="border-0">Penanggung Jawab</th>
                                    <th class="border-0">Jumlah Gedung</th>
                                    <th class="border-0">Alamat</th>
                                    <th class="border-0 text-center" width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cabang as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <i class="fas fa-building"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $item->nama }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item->penanggung_jawab }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $item->gedung_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ Str::limit($item->alamat, 50) }}</small>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.cabang.show', $item->id) }}" class="btn btn-sm btn-outline-info me-1" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.cabang.edit', $item->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.cabang.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus cabang {{ $item->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada data cabang.</p>
                                        <a href="{{ route('admin.cabang.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus-circle me-1"></i>Tambah Cabang Pertama
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Info Data Awal -->
            <div class="alert alert-info mt-4">
                <h6><i class="fas fa-info-circle me-2"></i>Data Awal dari Migration</h6>
                <p class="mb-0">Sistem sudah memiliki 1 cabang default "Cabang Depok Utara" dengan 2 gedung dan 3 ruang kelas. Data ini dibuat otomatis saat migration dijalankan.</p>
            </div>
        </div>
    </div>
</div>
@endsection
