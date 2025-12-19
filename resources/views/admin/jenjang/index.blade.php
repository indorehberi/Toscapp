@extends('layouts.app')
@section('title', 'Manajemen Jenjang')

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
                    <h3 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Manajemen Jenjang</h3>
                    <p class="text-muted mb-0">Kelola jenjang pendidikan (SD, SMP, SMA, Calistung)</p>
                </div>
                <a href="{{ route('admin.jenjang.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-1"></i>Tambah Jenjang
                </a>
            </div>

            <!-- Alert Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0" width="50">#</th>
                                    <th class="border-0">Nama Jenjang</th>
                                    <th class="border-0">Dibuat</th>
                                    <th class="border-0 text-center" width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jenjang as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <i class="fas fa-graduation-cap"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $item->nama }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.jenjang.edit', $item->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.jenjang.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jenjang {{ $item->nama }}?')">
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
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada data jenjang.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Info -->
            <div class="alert alert-info mt-4">
                <h6><i class="fas fa-info-circle me-2"></i>Informasi</h6>
                <p class="mb-0">Jenjang adalah tingkat pendidikan seperti SD, SMP, SMA, dan Calistung. Setiap jenjang dapat memiliki beberapa paket kelas (contoh: SD memiliki paket Kelas 4, Kelas 5, Kelas 6).</p>
            </div>
        </div>
    </div>
</div>
@endsection