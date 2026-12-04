<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Peta Parkir Tertib') — Sistem Informasi Parkir Tertib Kota Pekanbaru</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Leaflet.js CSS (untuk Peta Publik & Mini Map Detail Lapak) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
          crossorigin="" />

    <!-- Custom App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body class="app-body @yield('body_class')">

    <div class="app-wrapper" id="appWrapper">
        {{-- Sidebar Dinamis --}}
        @include('layouts.partials.sidebar')

        {{-- Overlay untuk Sidebar Mobile --}}
        <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

        {{-- Area Konten Utama --}}
        <div class="main-container">
            {{-- Navbar Dinamis --}}
            @include('layouts.partials.navbar')

            {{-- Konten Halaman --}}
            <main class="main-content" id="mainContent">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="app-footer">
                <div class="footer-left">
                    <span>&copy; {{ date('Y') }} <strong>Parkir Tertib Pekanbaru</strong> — Dishub &amp; Tata Kota Pekanbaru</span>
                </div>
                <div class="footer-right">
                    <span class="footer-badge"><i class="bi bi-shield-check"></i> Data Publik Terverifikasi</span>
                </div>
            </footer>
        </div>
    </div>

    <!-- Leaflet.js JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""></script>

    <!-- Core Layout JS (Navbar & Sidebar Dinamis) -->
    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')
</body>
</html>