@php
    // Konfigurasi menu sidebar dinamis berdasarkan role pada tabel users:
    // jukir, korwil, dishub_verif, dishub_retribusi
    $currentRoute = request()->route() ? request()->route()->getName() : '';
    $userRole = auth()->check() ? (auth()->user()->role ?? '') : '';

    $menus = [
        [
            'section' => 'Peta & Informasi Publik',
            'items' => [
                [
                    'label'  => 'Peta Parkir Tertib',
                    'icon'   => 'bi-map-fill',
                    'url'    => Route::has('peta.index') ? route('peta.index') : url('/peta'),
                    'active' => request()->is('peta') || request()->is('/') || $currentRoute === 'peta.index',
                    'badge'  => 'Live',
                    'badge_type' => 'success',
                ],
                [
                    'label'  => 'Direktori Titik Parkir',
                    'icon'   => 'bi-geo-alt-fill',
                    'url'    => Route::has('peta.index') ? route('peta.index') . '#daftar-titik' : url('/peta#daftar-titik'),
                    'active' => request()->is('peta/titik/*') || $currentRoute === 'peta.detail',
                ],
                [
                    'label'  => 'Informasi Tarif Retribusi',
                    'icon'   => 'bi-cash-coin',
                    'url'    => Route::has('peta.index') ? route('peta.index') . '#info-tarif' : url('/peta#info-tarif'),
                    'active' => false,
                ],
            ],
        ],
    ];

    // Menu dinamis berdasarkan role akun (users.role)
    if (auth()->check()) {
        if ($userRole === 'jukir') {
            $menus[] = [
                'section' => 'Menu Juru Parkir',
                'items' => [
                    [
                        'label'  => 'Titik Parkir Saya',
                        'icon'   => 'bi-pin-map-fill',
                        'url'    => Route::has('jukir.titik.index') ? route('jukir.titik.index') : url('/jukir/titik'),
                        'active' => request()->is('jukir/titik*'),
                    ],
                    [
                        'label'  => 'Status Perizinan',
                        'icon'   => 'bi-file-earmark-check',
                        'url'    => Route::has('jukir.perizinan.index') ? route('jukir.perizinan.index') : url('/jukir/perizinan'),
                        'active' => request()->is('jukir/perizinan*'),
                    ],
                    [
                        'label'  => 'Tagihan Retribusi',
                        'icon'   => 'bi-receipt',
                        'url'    => Route::has('jukir.retribusi.index') ? route('jukir.retribusi.index') : url('/jukir/retribusi'),
                        'active' => request()->is('jukir/retribusi*'),
                    ],
                ],
            ];
        } elseif ($userRole === 'korwil') {
            $menus[] = [
                'section' => 'Menu Korwil',
                'items' => [
                    [
                        'label'  => 'Dashboard Korwil',
                        'icon'   => 'bi-speedometer2',
                        'url'    => Route::has('korwil.dashboard') ? route('korwil.dashboard') : url('/korwil/dashboard'),
                        'active' => request()->is('korwil/dashboard*'),
                    ],
                    [
                        'label'  => 'Titik Wilayah Binaan',
                        'icon'   => 'bi-pin-map-fill',
                        'url'    => Route::has('korwil.titik.index') ? route('korwil.titik.index') : url('/korwil/titik'),
                        'active' => request()->is('korwil/titik*'),
                    ],
                ],
            ];
        } elseif ($userRole === 'dishub_verif') {
            $menus[] = [
                'section' => 'Verifikator Dishub',
                'items' => [
                    [
                        'label'  => 'Antrean Verifikasi Izin',
                        'icon'   => 'bi-clipboard2-check-fill',
                        'url'    => Route::has('verif.perizinan.index') ? route('verif.perizinan.index') : url('/verif/perizinan'),
                        'active' => request()->is('verif/perizinan*'),
                        'badge'  => 'Verif',
                        'badge_type' => 'warning',
                    ],
                    [
                        'label'  => 'Data Zona & Ruas Jalan',
                        'icon'   => 'bi-layers-fill',
                        'url'    => Route::has('verif.zona.index') ? route('verif.zona.index') : url('/verif/zona'),
                        'active' => request()->is('verif/zona*'),
                    ],
                ],
            ];
        } elseif ($userRole === 'dishub_retribusi') {
            $menus[] = [
                'section' => 'Retribusi Dishub',
                'items' => [
                    [
                        'label'  => 'Tagihan & Pembayaran',
                        'icon'   => 'bi-wallet2',
                        'url'    => Route::has('retribusi.tagihan.index') ? route('retribusi.tagihan.index') : url('/retribusi/tagihan'),
                        'active' => request()->is('retribusi/tagihan*'),
                    ],
                    [
                        'label'  => 'Log Audit Retribusi',
                        'icon'   => 'bi-journal-text',
                        'url'    => Route::has('retribusi.audit.index') ? route('retribusi.audit.index') : url('/retribusi/audit'),
                        'active' => request()->is('retribusi/audit*'),
                    ],
                ],
            ];
        }
    }

    if (isset($sidebarMenus) && is_array($sidebarMenus)) {
        $menus = $sidebarMenus;
    }
@endphp

<aside class="app-sidebar" id="appSidebar" aria-label="Navigasi Utama">
    {{-- Brand Header --}}
    <div class="sidebar-header">
        <a href="{{ Route::has('peta.index') ? route('peta.index') : url('/') }}" class="sidebar-brand">
            <div class="brand-logo">
                <i class="bi bi-p-square-fill"></i>
            </div>
            <div class="brand-text">
                <span class="brand-title">ParkirTertib</span>
                <span class="brand-subtitle">Kota Pekanbaru</span>
            </div>
        </a>
        <button type="button" class="btn-icon sidebar-close-mobile" id="sidebarCloseMobile" aria-label="Tutup Menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    {{-- Menu List Dinamis --}}
    <nav class="sidebar-nav">
        @foreach ($menus as $group)
            <div class="nav-section">
                <div class="nav-section-title">{{ $group['section'] }}</div>
                <ul class="nav-list">
                    @foreach ($group['items'] as $item)
                        <li class="nav-item">
                            <a href="{{ $item['url'] }}"
                               class="nav-link {{ !empty($item['active']) ? 'is-active' : '' }}"
                               title="{{ $item['label'] }}">
                                <i class="bi {{ $item['icon'] }} nav-icon"></i>
                                <span class="nav-label">{{ $item['label'] }}</span>
                                @if (!empty($item['badge']))
                                    <span class="nav-badge badge-{{ $item['badge_type'] ?? 'primary' }}">
                                        {{ $item['badge'] }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    {{-- Legenda Ringkas di Bawah Sidebar --}}
    <div class="sidebar-footer">
        <div class="sidebar-status-card">
            <div class="status-card-title">
                <i class="bi bi-info-circle"></i>
                <span>Status Peta (`status_peta`)</span>
            </div>
            <div class="status-legend-mini">
                <span class="legend-dot dot-green"></span> Hijau
                <span class="legend-dot dot-yellow"></span> Kuning
                <span class="legend-dot dot-red"></span> Merah
            </div>
        </div>
    </div>
</aside>