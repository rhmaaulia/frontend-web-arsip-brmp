<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Arsip BRMP Agroklimat</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/page1/bf2eb.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="auth-shell" style="--auth-bg-image: url('{{ asset('assets/auth/login-bg.jpg') }}');">
        <section class="card auth-card" aria-label="Form login arsip">
            <header class="auth-header">
                <img
                    src="{{ asset('assets/page1/bf2eb.svg') }}"
                    alt="Logo BRMP Agroklimat"
                    class="auth-header__logo"
                    width="56"
                    height="58"
                >
                <h1 class="auth-header__title">ARSIP BRMP AGROKLIMAT</h1>
                <p class="auth-header__subtitle">Masuk untuk melanjutkan</p>
            </header>

            <div class="auth-body">
                <form id="loginForm" data-dashboard-url="{{ route('dashboard') }}">
                    <div class="form-rows">
                        <div class="form-group">
                            <label class="form-label" for="username">Username</label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="form-control"
                                placeholder="Masukkan username"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-inline-unit">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                >
                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="input-toggle-btn"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    title="Tampilkan password"
                                >
                                    <img src="{{ asset('assets/input-data/f5c86.svg') }}" alt="" width="16" height="16">
                                </button>
                            </div>
                        </div>

                        <div style="margin-top: var(--space-2);">
                            <button type="submit" class="btn btn--primary btn--block">MASUK</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const loginForm = document.getElementById('loginForm');
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.getElementById('togglePassword');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', () => {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                toggleBtn.title = isPassword ? 'Sembunyikan password' : 'Tampilkan password';
            });
        }

        if (loginForm) {
            loginForm.addEventListener('submit', (event) => {
                event.preventDefault();
                if (loginForm.reportValidity()) {
                    window.location.href = loginForm.dataset.dashboardUrl;
                }
            });
        }
    });
    </script>
</body>
</html>
