@extends('layouts.app')
@section('title', 'Manajemen Kelas')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')
        
        <div class="col-md-9 col-lg-10 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0"><i class="fas fa-school me-2"></i>Manajemen Kelas</h3>
                    <p class="text-muted mb-0">Kelola kelas bimbingan belajar</p>
                </div>
                <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-1"></i>Buat Kelas Baru
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card border-primary">
                        <div class="card-body py-3 text-center">
                            <i class="fas fa-school fa-2x text-primary mb-2"></i>
                            <h5>Total Kelas</h5>
                            <h2 class="text-primary">{{ $kelas->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-success">
                        <div class="card-body py-3 text-center">
                            <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                            <h5>Aktif</h5>
                            <h2 class="text-success">{{ $kelas->where('is_active', true)->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-info">
                        <div class="card-body py-3 text-center">
                            <i class="fas fa-users fa-2x text-info mb-2"></i>
                            <h5>Total Siswa</h5>
                            <h2 class="text-info">{{ $kelas->sum(function($k) { return $k->siswa->count(); }) }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-warning">
                        <div class="card-body py-3 text-center">
                            <i class="fas fa-chalkboard-teacher fa-2x text-warning mb-2"></i>
                            <h5>Total Guru</h5>
                            <h2 class="text-warning">{{ $kelas->sum(function($k) { return $k->guru->count(); }) }}</h2>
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
                                    <th class="border-0">Nama Kelas</th>
                                    <th class="border-0">Lokasi</th>
                                    <th class="border-0">Mapel & Jenjang</th>
                                    <th class="border-0">Jadwal</th>
                                    <th class="border-0">Siswa/Guru</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0 text-center" width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kelas as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $item->nama_kelas }}</strong>
                                        <div class="text-muted small">
                                            {{ Str::limit($item->deskripsi, 50) }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div><i class="fas fa-building me-1"></i>{{ $item->cabang->nama }}</div>
                                            <div><i class="fas fa-door-open me-1"></i>{{ $item->ruangKelas->nama }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <!-- PERBAIKAN: Loop mapel karena multiple -->
                                        @foreach($item->mapel as $mapel)
                                            <span class="badge bg-primary mb-1">{{ $mapel->nama }}</span>
                                        @endforeach
                                        <br>
                                        <span class="badge bg-secondary">{{ $item->jenjang->nama }}</span>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <!-- PERBAIKAN: Tampilkan array hari -->
                                            <div><i class="fas fa-calendar me-1"></i>
                                                @if(is_array($item->hari))
                                                    {{ implode(', ', $item->hari) }}
                                                @else
                                                    {{ $item->hari }}
                                                @endif
                                            </div>
                                            <div><i class="fas fa-clock me-1"></i>{{ date('H:i', strtotime($item->jam_mulai)) }} - {{ date('H:i', strtotime($item->jam_selesai)) }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div><i class="fas fa-users me-1"></i>{{ $item->siswa->count() }} / {{ $item->max_siswa }} siswa</div>
                                            <div><i class="fas fa-user-tie me-1"></i>{{ $item->guru->count() }} guru</div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.kelas.show', $item->id) }}" class="btn btn-sm btn-outline-info me-1" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.kelas.edit', $item->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.kelas.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kelas {{ $item->nama_kelas }}?')">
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
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-school fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada data kelas.</p>
                                        <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus-circle me-1"></i>Buat Kelas Pertama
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