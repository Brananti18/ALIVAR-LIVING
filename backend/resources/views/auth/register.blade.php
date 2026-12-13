<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Penyewa — ALIVARE</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #1e40af;
            --primary-hover: #1e3a8a;
            --primary-focus: rgba(30, 64, 175, 0.25);
            --bg-color: #f1f5f9;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #cbd5e1;
            --input-focus: #3b82f6;
            --error-bg: #fef2f2;
            --error-text: #b91c1c;
            --error-border: #f87171;
            --info-bg: #eff6ff;
            --info-text: #1e40af;
            --info-border: #bfdbfe;
            --radius-md: 8px;
            --radius-lg: 16px;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background-color: #eef5fc;
            background-image:
                linear-gradient(rgba(238, 245, 252, 0.20), rgba(238, 245, 252, 0.20)),
                url('/images/login-background.png');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        .register-page {
            min-height: 100vh;
            min-height: 100dvh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .register-card {
            width: 100%;
            max-width: 460px;
            padding: 40px 40px 36px;
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.06), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .brand {
            text-align: center;
            margin-bottom: 18px;
        }

        .brand-icon {
            height: 70px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-icon img {
            height: 100%;
            width: auto;
            object-fit: contain;
        }

        .heading {
            text-align: center;
            margin-bottom: 22px;
        }

        .heading h2 {
            margin: 0 0 6px;
            font-size: 23px;
            font-weight: 700;
            color: var(--text-main);
        }

        .heading p {
            margin: 0;
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .role-notice {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 0 0 20px;
            padding: 11px 14px;
            border: 1px solid var(--info-border);
            border-radius: var(--radius-md);
            background: var(--info-bg);
            color: var(--info-text);
            font-size: 12.5px;
            line-height: 1.5;
        }

        .role-notice svg {
            flex-shrink: 0;
            margin-top: 1px;
        }

        .error-message {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0 0 20px;
            padding: 12px 16px;
            border: 1px solid var(--error-border);
            border-radius: var(--radius-md);
            background: var(--error-bg);
            color: var(--error-text);
            font-size: 14px;
            font-weight: 500;
        }

        .error-message svg {
            flex-shrink: 0;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
        }

        .form-group input.form-control {
            display: block;
            width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            background: var(--card-bg);
            color: var(--text-main);
            font-size: 15px;
            transition: all 0.2s ease-in-out;
            outline: none;
        }

        .form-group input.form-control.is-invalid {
            border-color: var(--error-border);
        }

        .form-group input.form-control::placeholder {
            color: #94a3b8;
        }

        .form-group input.form-control:focus {
            border-color: var(--input-focus);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }

        .field-hint {
            margin-top: 5px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .field-error {
            margin-top: 5px;
            font-size: 12.5px;
            color: var(--error-text);
            font-weight: 500;
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 46px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 6px;
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            transition: color 0.2s, background 0.2s;
        }

        .toggle-password:hover {
            color: var(--text-main);
            background: #f1f5f9;
        }

        .toggle-password:focus-visible {
            outline: 2px solid var(--input-focus);
            outline-offset: 1px;
            background: #f1f5f9;
        }

        .submit-button {
            width: 100%;
            margin-top: 6px;
            padding: 13px;
            border: none;
            border-radius: var(--radius-md);
            background: var(--primary);
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 4px 6px -1px rgba(30, 64, 175, 0.2), 0 2px 4px -1px rgba(30, 64, 175, 0.1);
        }

        .submit-button:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 10px -1px rgba(30, 64, 175, 0.25), 0 4px 6px -1px rgba(30, 64, 175, 0.15);
        }

        .submit-button:active {
            transform: translateY(0);
        }

        .submit-button:focus-visible {
            outline: none;
            box-shadow: 0 0 0 4px var(--primary-focus);
        }

        .login-link {
            margin-top: 24px;
            text-align: center;
            color: var(--text-muted);
            font-size: 14px;
        }

        .login-link a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            margin-left: 4px;
        }

        .login-link a:hover {
            text-decoration: underline;
            color: var(--primary-hover);
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 28px 22px;
                border-radius: 12px;
            }

            .heading h2 {
                font-size: 21px;
            }
        }
    </style>
</head>
<body>
    <main class="register-page">
        <section class="register-card">

            <header class="brand">
                <div class="brand-icon">
                    <img src="{{ asset('images/alivare-logo.png') }}" alt="Logo ALIVARE">
                </div>
            </header>

            <div class="heading">
                <h2>Daftar Akun Penyewa</h2>
                <p>Buat akun mandiri sebelum menempati kamar kos.</p>
            </div>

            <div class="role-notice" role="note">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <span>
                    Pendaftaran ini khusus untuk <strong>Penyewa</strong> (1 email untuk 1 akun).
                    Akun Admin dan Pemilik disediakan oleh pengelola sistem.
                </span>
            </div>

            <form method="POST" action="{{ route('register.process') }}">
                @csrf

                @if ($errors->any())
                    <div class="error-message" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        maxlength="255"
                        required
                        autofocus
                    >
                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        maxlength="255"
                        required
                    >
                    <div class="field-hint">Gunakan email aktif yang sama saat didaftarkan oleh pemilik kos.</div>
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password_confirmation"
                            aria-label="Tampilkan konfirmasi password"
                            aria-pressed="false"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-button">
                    Daftar sebagai Penyewa
                </button>
            </form>

            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a>
            </div>

            <footer class="footer">
                &copy; {{ date('Y') }} ALIVARE. All rights reserved.
            </footer>

        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const eyeOpenPaths = `
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            `;
            const eyeClosedPaths = `
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
            `;

            document.querySelectorAll('.toggle-password').forEach(function (button) {
                button.addEventListener('click', function () {
                    const input = document.getElementById(button.dataset.target);
                    const svg = button.querySelector('svg');
                    if (!input || !svg) return;

                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    button.setAttribute('aria-pressed', String(isHidden));
                    svg.innerHTML = isHidden ? eyeClosedPaths : eyeOpenPaths;
                });
            });
        });
    </script>
</body>
</html>
