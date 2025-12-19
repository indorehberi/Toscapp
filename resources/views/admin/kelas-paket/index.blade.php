@extends('layouts.app')
@section('title', 'Manajemen Kelas Paket')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')
        
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-school me-2"></i>Manajemen Kelas Paket</h3>
                    <p class="text-muted mb-0">Kelola paket kelas per jenjang (Kls 4, Kls 5, dll)</p>
                </div>
                <a href="{{ route('admin.kelas-paket.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-1"></i>Tambah Paket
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
                                    <th class="border-0">Nama Paket</th>
                                    <th class="border-0">Jenjang</th>
                                    <th class="border-0">Dibuat</th>
                                    <th class="border-0 text-center" width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kelasPaket as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <i class="fas fa-chalkboard"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $item->nama }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $item->jenjang->nama }}</span>
                                    </td>
                                    <td>{{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.kelas-paket.edit', $item->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.kelas-paket.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus {{ $item->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-school fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada data kelas paket.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
