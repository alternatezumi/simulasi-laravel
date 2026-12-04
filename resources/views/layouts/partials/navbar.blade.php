<header class="app-navbar" id="appNavbar">
    <div class="navbar-left">
        {{-- Tombol Toggle Sidebar (Desktop & Mobile) --}}
        <button type="button" class="btn-icon navbar-toggle-btn" id="sidebarToggleBtn" aria-label="Toggle Sidebar">
            <i class="bi bi-list"></i>
        </button>

        {{-- Breadcrumb / Judul Halaman Dinamis --}}
        <div class="navbar-page-info">
            <div class="page-breadcrumb">
                <span>Pekanbaru</span>
                <i class="bi bi-chevron-right"></i>
                <span class="breadcrumb-current">@yield('breadcrumb', 'Peta Publik')</span>
            </div>
            <h1 class="navbar-page-title">@yield('page_title', 'Peta Parkir Tertib Kota Pekanbaru')</h1>
        </div>
    </div>

    <div class="navbar-right">
        {{-- Search Bar Cepat (terhubung ke peta jika berada di halaman peta) --}}
        @hasSection('navbar_search')
            @yield('navbar_search')
        @else
            <div class="navbar-search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="globalQuickSearch"
                       class="navbar-search-input"
                       placeholder="Cari jalan, kecamatan, atau kode titik parkir..."
                       aria-label="Cari titik parkir">
                <kbd class="search-shortcut">/</kbd>
            </div>
        @endif

        {{-- Indikator Kota Pekanbaru --}}
        <div class="navbar-city-pill" title="Cakupan Wilayah Kota Pekanbaru">
            <i class="bi bi-geo-fill"></i>
            <span>Kota Pekanbaru</span>
        </div>

        {{-- Aksi Dinamis Auth / Tamu --}}
        @auth
            @php
                $roleLabels = [
                    'jukir'            => 'Juru Parkir',
                    'korwil'           => 'Koordinator Wilayah',
                    'dishub_verif'     => 'Verifikator Dishub',
                    'dishub_retribusi' => 'Petugas Retribusi Dishub',
                ];
                $userRoleKey = auth()->user()->role ?? '';
                $userRoleText = $roleLabels[$userRoleKey] ?? 'Pengguna';
            @endphp
            <div class="navbar-user-dropdown" id="userDropdown">
                <button type="button" class="user-dropdown-trigger" id="userDropdownBtn" aria-expanded="false">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                    </div>
                    <div class="user-meta">
                        <span class="user-name">{{ auth()->user()->name ?? 'Pengguna' }}</span>
                        <span class="user-role">{{ $userRoleText }}</span>
                    </div>
                    <i class="bi bi-chevron-down"></i>
                </button>
                <div class="dropdown-menu" id="userDropdownMenu">
                    <a href="{{ Route::has('peta.index') ? route('peta.index') : url('/peta') }}" class="dropdown-item">
                        <i class="bi bi-map"></i> Peta Publik
                    </a>
                    <div class="dropdown-divider"></div>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @else
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-person-badge"></i>
                    <span>Masuk</span>
                </a>
            @endif
        @endauth
    </div>
</header>