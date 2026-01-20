<aside id="sidebar-wrapper">
    <div class="sidebar-brand">
        <a href="{{ url('/') }}">
            <span class="text-primary font-weight-bold">SIM</span>SARPRAS
        </a>
    </div>

    <div class="sidebar-brand sidebar-brand-sm">
        <a href="{{ url('/') }}">SS</a>
    </div>

    <ul class="sidebar-menu">

        {{-- ================= ADMIN ================= --}}
        @if(session('role') === 'admin')

            <li class="menu-header">Admin Panel</li>

            <li>
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fire"></i> <span>Dashboard</span>
                </a>
            </li>

            <li class="dropdown">
                <a href="#" class="nav-link has-dropdown">
                    <i class="fas fa-tags"></i> <span>Kategori</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('admin.kategori.index') }}">Data Kategori</a></li>
                    <li><a href="{{ route('admin.kategori.create') }}">Tambah Kategori</a></li>
                </ul>
            </li>

            <li>
                <a class="nav-link" href="{{ route('admin.siswa.index') }}">
                    <i class="fas fa-users"></i> <span>Data Siswa</span>
                </a>
            </li>

            <li>
                <a class="nav-link" href="{{ route('admin.users.index') }}">
                    <i class="fas fa-users-cog"></i> <span>Data User</span>
                </a>
            </li>

            <li class="dropdown">
                <a href="#" class="nav-link has-dropdown">
                    <i class="fas fa-inbox"></i> <span>Aspirasi</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('admin.aspirasi-status.index') }}">Status Aspirasi</a></li>
                    <li><a href="#">Aspirasi Selesai</a></li>
                </ul>
            </li>

            <li>
                <a class="nav-link" href="#">
                    <i class="fas fa-file-alt"></i> <span>Laporan</span>
                </a>
            </li>

        @endif
        {{-- ================= END ADMIN ================= --}}

        {{-- ================= SISWA ================= --}}
         @if(session('role') === 'siswa')

            <li class="menu-header">Siswa</li>

            <li>
                <a class="nav-link" href="{{ route('siswa.dashboard') }}">
                    <i class="fas fa-home"></i> <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a class="nav-link" href="{{ route('siswa.input-aspirasi.create') }}">
                    <i class="fas fa-edit"></i> <span>Input Aspirasi</span>
                </a>
            </li>

            <li>
                <a class="nav-link" href="{{ route('siswa.aspirasi.index') }}">
                    <i class="fas fa-info-circle"></i> <span>Status Aspirasi</span>
                </a>
            </li>

        @endif
        {{-- ================= END SISWA ================= --}}

    </ul>

    {{-- LOGOUT --}}
    <div class="mt-4 px-4 hide-sidebar-mini">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-logout btn-block">
                <i class="fas fa-sign-out-alt mr-2"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>

    <style>
        .btn-logout {
            background: #f8f9fa;
            color: #6c757d;
            border: 1px solid #e4e6fc;
            padding: 10px 14px;
            font-size: 14px;
            border-radius: 10px;
            text-align: left;
            transition: all 0.25s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.04);
        }

        .btn-logout i {
            width: 20px;
            text-align: center;
        }

        .btn-logout:hover {
            background: #fff;
            color: #e3342f;
            border-color: #e3342f;
            box-shadow: 0 6px 16px rgba(227,52,47,0.15);
        }
    </style>
</aside>
