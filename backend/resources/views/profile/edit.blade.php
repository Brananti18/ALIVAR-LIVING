<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - ALIVARE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eff6ff;
            --navy: #0f172a;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-500: #64748b;
            --slate-800: #1e293b;
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
            --success: #10b981;
            --success-bg: #ecfdf5;
            --danger: #ef4444;
            --danger-bg: #fef2f2;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg-body);
            color: var(--navy);
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .topbar {
            min-height: 70px;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            background: var(--card-bg);
            border-bottom: 1px solid var(--slate-200);
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            width: 170px;
            flex-shrink: 0;
        }

        .brand img {
            height: 44px !important;
            width: auto !important;
            max-width: 100% !important;
            object-fit: contain;
        }

        .layout {
            display: flex;
            min-height: calc(100vh - 70px);
        }

        .sidebar {
            width: 220px;
            padding: 24px 16px;
            background: var(--card-bg);
            border-right: 1px solid var(--slate-200);
            flex-shrink: 0;
        }

        .main {
            flex: 1;
            min-width: 0;
            max-width: 1280px;
            margin: 0 auto;
            padding: 32px;
        }

        @media (max-width: 768px) {
            .topbar { padding: 0 16px; }
            .sidebar { display: none; }
            .main { padding: 20px 16px 80px; }
        }
    </style>
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ auth()->user()->role === 'user' ? route('penghuni.kamar') : route('dashboard.pemilik') }}">
        <img src="{{ asset('images/alivare-logo.png') }}" alt="Logo Alivare">
    </a>
    @include('components.topbar-actions')
</header>

<div class="layout">
    <aside class="sidebar">
        @if (auth()->user()->role === 'user')
            @include('components.sidebar-penghuni')
        @else
            @include('components.sidebar-menu')
        @endif
    </aside>

    <main class="main">
        {{-- Pertahankan seluruh konten Profil Saya (Informasi Pribadi, Keamanan Akun, Sesi Akun/Logout) yang sudah ada di sini --}}
        @yield('profile-content')
    </main>
</div>
</body>
</html>