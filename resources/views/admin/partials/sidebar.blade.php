<div class="col-md-3 col-lg-2 px-0">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
            <h6 class="text-muted mb-3">MENU ADMIN</h6>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ 
route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.jenjang.*') ? 'active' : '' }}" href="{{ 
route('admin.jenjang.index') }}">
                        <i class="fas fa-graduation-cap me-2"></i>Jenjang
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.mapel.*') ? 'active' : '' }}" href="{{ route('admin.mapel.index') }}">
                        <i class="fas fa-book me-2"></i>Mata Pelajaran
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.cabang.*') ? 'active' : '' }}" href="{{ route('admin.cabang.index') }}">
                        <i class="fas fa-map-marker-alt me-2"></i>Cabang & Gedung
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.kelas-paket.*') ? 'active' : '' }}" 
href="{{ route('admin.kelas-paket.index') }}">
                        <i class="fas fa-school me-2"></i>Kelas Paket
                    </a>
                </li>
                
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}" href="{{ route('admin.siswa.index') }}">
                        <i class="fas fa-users me-2"></i>Manajemen Siswa
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}" href="{{ route('admin.guru.index') }}">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Manajemen Guru
                    </a>
                </li>
                
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}" href="{{ route('admin.kelas.index') }}">
                        <i class="fas fa-school me-2"></i>Manajemen Kelas
                    </a>
                </li>
                
                <hr>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
