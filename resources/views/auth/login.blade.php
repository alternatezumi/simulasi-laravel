@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

    .pt-login-shell,
    .pt-login-shell *,
    .pt-login-shell *::before,
    .pt-login-shell *::after {
        box-sizing: border-box;
    }

    .pt-login-shell {
        width: 100%;
        min-height: calc(100vh - 110px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1.25rem;
        border-radius: 1rem;
        background:
            radial-gradient(circle at 18% 20%, rgba(6, 182, 212, 0.14), transparent 38%),
            radial-gradient(circle at 82% 80%, rgba(99, 102, 241, 0.16), transparent 40%),
            #090d16;
        color: #f1f5f9;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    .pt-login-card {
        width: 100%;
        max-width: 460px;
        padding: 2.25rem 2rem;
        background: rgba(17, 24, 39, 0.75);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 1.25rem;
        box-shadow: 0 24px 60px -15px rgba(0, 0, 0, 0.65), 0 0 32px -12px rgba(6, 182, 212, 0.18);
        position: relative;
        overflow: hidden;
    }

    .pt-login-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #06b6d4, #6366f1);
    }

    .pt-login-header {
        text-align: center;
        margin-bottom: 1.75rem;
    }

    .pt-team-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.32rem 0.85rem;
        margin-bottom: 0.9rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #67e8f9;
        background: rgba(6, 182, 212, 0.12);
        border: 1px solid rgba(6, 182, 212, 0.3);
    }

    .pt-brand-title {
        margin: 0 0 0.4rem 0;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.45rem;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.02em;
        background: linear-gradient(90deg, #22d3ee, #818cf8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .pt-subtitle {
        margin: 0;
        color: rgba(226, 232, 240, 0.65);
        font-size: 0.875rem;
        line-height: 1.45;
    }

    .pt-alert {
        padding: 0.7rem 0.9rem;
        border-radius: 0.75rem;
        font-size: 0.82rem;
        margin-bottom: 1rem;
    }

    .pt-alert-error {
        background: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.38);
        color: #fca5a5;
    }

    .pt-alert-success {
        background: rgba(16, 185, 129, 0.14);
        border: 1px solid rgba(16, 185, 129, 0.38);
        color: #6ee7b7;
    }

    .pt-field {
        margin-bottom: 1.1rem;
    }

    .pt-label {
        display: block;
        width: 100%;
        font-size: 0.82rem;
        font-weight: 600;
        color: #cbd5e1;
        margin-bottom: 0.45rem;
    }

    .pt-input {
        display: block;
        width: 100%;
        background: rgba(9, 13, 22, 0.78);
        border: 1px solid rgba(255, 255, 255, 0.11);
        color: #f8fafc;
        border-radius: 0.75rem;
        padding: 0.72rem 0.95rem;
        font-size: 0.92rem;
        line-height: 1.4;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .pt-input::placeholder {
        color: rgba(148, 163, 184, 0.55);
    }

    .pt-input:focus {
        border-color: rgba(6, 182, 212, 0.75);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.18);
        outline: none;
    }

    .pt-input.is-invalid {
        border-color: rgba(239, 68, 68, 0.7);
    }

    .pt-error-text {
        margin-top: 0.35rem;
        font-size: 0.78rem;
        color: #fda4af;
    }

    .pt-input-group {
        display: flex;
        align-items: stretch;
        width: 100%;
    }

    .pt-input-group .pt-input {
        flex: 1 1 auto;
        min-width: 0;
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .pt-toggle-pw {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(9, 13, 22, 0.78);
        border: 1px solid rgba(255, 255, 255, 0.11);
        border-left: none;
        color: #94a3b8;
        border-radius: 0 0.75rem 0.75rem 0;
        padding: 0 0.9rem;
        cursor: pointer;
        font-size: 0.95rem;
        transition: color 0.18s ease;
    }

    .pt-toggle-pw:hover {
        color: #22d3ee;
    }

    .pt-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        margin-top: 0.35rem;
        background: linear-gradient(135deg, #06b6d4 0%, #6366f1 100%);
        border: none;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.94rem;
        border-radius: 0.75rem;
        padding: 0.78rem 1.25rem;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .pt-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -6px rgba(6, 182, 212, 0.45), 0 4px 14px -4px rgba(99, 102, 241, 0.45);
    }

    .pt-ready-indicator {
        display: none;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.9rem;
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.38);
        color: #6ee7b7;
        border-radius: 0.68rem;
        padding: 0.55rem 0.8rem;
        font-size: 0.8rem;
    }

    .pt-ready-indicator.show {
        display: flex;
    }

    .pt-divider {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin: 1.35rem 0 0.9rem 0;
        color: rgba(148, 163, 184, 0.75);
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .pt-divider::before,
    .pt-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: rgba(255, 255, 255, 0.08);
    }

    .pt-quick-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.65rem;
    }

    .pt-quick-pill {
        width: 100%;
        background: rgba(15, 23, 42, 0.78);
        border: 1px solid rgba(255, 255, 255, 0.09);
        color: #cbd5e1;
        border-radius: 0.75rem;
        padding: 0.65rem 0.8rem;
        text-align: left;
        cursor: pointer;
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .pt-quick-pill:hover {
        transform: translateY(-2px);
        border-color: rgba(6, 182, 212, 0.48);
        box-shadow: 0 6px 18px -6px rgba(6, 182, 212, 0.35);
        color: #ffffff;
    }

    .pt-quick-pill.is-active {
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.18), rgba(99, 102, 241, 0.2));
        border-color: rgba(6, 182, 212, 0.7);
        box-shadow: 0 0 16px -4px rgba(6, 182, 212, 0.42);
        color: #ffffff;
    }

    .pt-quick-role {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        line-height: 1.25;
    }

    .pt-quick-email {
        display: block;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.7rem;
        color: #67e8f9;
        margin-top: 0.2rem;
        word-break: break-all;
    }

    @media (max-width: 480px) {
        .pt-login-card {
            padding: 1.65rem 1.25rem;
        }
        .pt-quick-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="pt-login-shell">
    <div class="pt-login-card">
        <div class="pt-login-header">
            <span class="pt-team-chip">● Tim Vectora • Pekanbaru</span>
            <h1 class="pt-brand-title">ParkirTertib — Portal Operasional</h1>
            <p class="pt-subtitle">
                Sistem Manajemen Perizinan &amp; Retribusi Parkir Terpadu
            </p>
        </div>

        @if ($errors->any())
            <div class="pt-alert pt-alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="pt-alert pt-alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="ptLoginForm" novalidate>
            @csrf

            <div class="pt-field">
                <label for="email" class="pt-label">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="pt-input @error('email') is-invalid @enderror"
                    placeholder="nama@test.com"
                    required
                    autofocus
                >
                @error('email')
                    <div class="pt-error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="pt-field">
                <label for="password" class="pt-label">Kata Sandi</label>
                <div class="pt-input-group">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="pt-input @error('password') is-invalid @enderror"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                    <button type="button" class="pt-toggle-pw" id="ptTogglePassword" title="Tampilkan / Sembunyikan">
                        👁
                    </button>
                </div>
                @error('password')
                    <div class="pt-error-text">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="pt-btn-primary">
                Masuk ke Portal
            </button>
        </form>

        <div id="ptReadyIndicator" class="pt-ready-indicator" role="status" aria-live="polite">
            <span>✓</span>
            <span id="ptReadyText">Akun siap di-login.</span>
        </div>

        <div class="pt-divider">Quick-Fill Akun Simulasi (1 Klik)</div>

        <div class="pt-quick-grid">
            <button
                type="button"
                class="pt-quick-pill"
                data-role="Juru Parkir"
                data-email="jukir@test.com"
                data-password="password"
            >
                <span class="pt-quick-role">Juru Parkir</span>
                <span class="pt-quick-email">jukir@test.com</span>
            </button>

            <button
                type="button"
                class="pt-quick-pill"
                data-role="Korwil"
                data-email="korwil@test.com"
                data-password="password"
            >
                <span class="pt-quick-role">Korwil</span>
                <span class="pt-quick-email">korwil@test.com</span>
            </button>

            <button
                type="button"
                class="pt-quick-pill"
                data-role="Verifikator Dishub"
                data-email="verif@test.com"
                data-password="password"
            >
                <span class="pt-quick-role">Verifikator Dishub</span>
                <span class="pt-quick-email">verif@test.com</span>
            </button>

            <button
                type="button"
                class="pt-quick-pill"
                data-role="Petugas Retribusi"
                data-email="retribusi@test.com"
                data-password="password"
            >
                <span class="pt-quick-role">Petugas Retribusi</span>
                <span class="pt-quick-email">retribusi@test.com</span>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('ptTogglePassword');
    const indicator = document.getElementById('ptReadyIndicator');
    const indicatorText = document.getElementById('ptReadyText');
    const quickButtons = document.querySelectorAll('.pt-quick-pill');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleBtn.textContent = isHidden ? '🙈' : '👁';
        });
    }

    quickButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const email = btn.getAttribute('data-email');
            const password = btn.getAttribute('data-password');
            const role = btn.getAttribute('data-role');

            emailInput.value = email;
            passwordInput.value = password;

            quickButtons.forEach(function (b) {
                b.classList.remove('is-active');
            });
            btn.classList.add('is-active');

            indicatorText.textContent = 'Akun ' + role + ' (' + email + ') siap di-login.';
            indicator.classList.add('show');
        });
    });
});
</script>
@endsection