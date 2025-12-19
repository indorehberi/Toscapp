@extends('layouts.app')
@section('title', 'Manajemen Guru')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')
        
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Manajemen Guru</h3>
                    <p class="text-muted mb-0">Kelola data guru bimbingan belajar</p>
                </div>
                <a href="{{ route('admin.guru.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-1"></i>Tambah Guru
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-info">
                        <div class="card-body py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Total Guru</h6>
                                    <h4 class="mb-0">{{ $guru->count() }}</h4>
                                </div>
                                <i class="fas fa-chalkboard-teacher fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-success">
                        <div class="card-body py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Aktif</h6>
                                    <h4 class="mb-0">{{ $guru->where('is_active', true)->count() }}</h4>
                                </div>
                                <i class="fas fa-user-check fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0" width="50">#</th>
                                    <th class="border-0">Nama Guru</th>
                                    <th class="border-0">Email</th>
                                    <th class="border-0">Pendidikan</th>
                                    <th class="border-0">Mapel</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0 text-center" width="180">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($guru as $item)
                                @php
                                    $mapelNames = $item->mapelBisaDiajar()->pluck('nama')->toArray();
                                    $jenjangNames = $item->jenjangBisaDiajar()->pluck('nama')->toArray();
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <i class="fas fa-user-tie"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $item->name }}</strong>
                                                <div class="text-muted small">
                                                    {{ $item->pekerjaan }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->pendidikan_terakhir ?? '-' }}</td>
                                    <td>
                                        @if(count($mapelNames) > 0)
                                            @foreach(array_slice($mapelNames, 0, 2) as $mapel)
                                                <span class="badge bg-info mb-1">{{ $mapel }}</span>
                                            @endforeach
                                            @if(count($mapelNames) > 2)
                                                <span class="badge bg-secondary">+{{ count($mapelNames) - 2 }}</span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">Belum ditentukan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-warning">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.guru.show', $item->id) }}" class="btn btn-sm btn-outline-info me-1" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.guru.edit', $item->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.guru.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus guru {{ $item->name }}?')">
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
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada data guru.</p>
                                        <a href="{{ route('admin.guru.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus-circle me-1"></i>Tambah Guru Pertama
                                        </a>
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
