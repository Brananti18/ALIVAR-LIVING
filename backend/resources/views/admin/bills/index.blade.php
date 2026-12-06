
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tagihan | ALIVARE</title>

    <style>
        :root {
            --navy: #0f172a;
            --navy-light: #1e293b;
            --blue: #2563eb;
            --blue-hover: #1d4ed8;
            --blue-soft: #eff6ff;
            --blue-border: #bfdbfe;
            --bg-body: #f8fafc;
            --white: #ffffff;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-300: #cbd5e1;
            --slate-400: #94a3b8;
            --slate-500: #64748b;
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-800: #1e293b;
            --green: #16a34a;
            --green-soft: #f0fdf4;
            --green-border: #bbf7d0;
            --orange: #ea580c;
            --orange-soft: #fff7ed;
            --orange-border: #fed7aa;
            --red: #dc2626;
            --red-soft: #fef2f2;
            --red-border: #fecaca;
            --radius-sm: 8px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --radius-xl: 16px;
            --shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px -1px rgba(15, 23, 42, 0.03);
            --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.07), 0 4px 10px -6px rgba(15, 23, 42, 0.04);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg-body);
            color: var(--navy);
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select {
            font: inherit;
        }

        /* ====== MAIN LAYOUT ====== */
        .app {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /*
         * Sidebar menggunakan komponen bersama:
         * components/admin-sidebar.blade.php
         */

        .main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* ====== TOPBAR ====== */
        .topbar {
            height: 64px;
            min-height: 64px;
            background: var(--white);
            border-bottom: 1px solid var(--slate-200);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-left: auto;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border: 1.5px solid var(--blue-border);
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(37, 99, 235, 0.12);
        }

        .avatar:hover {
            background: #bfdbfe;
            border-color: #93c5fd;
            color: #1e40af;
        }

        .account-menu {
            position: relative;
        }

        .account-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 240px;
            padding: 8px;
            background: var(--white);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12);
            z-index: 1000;
        }

        .account-dropdown[hidden] {
            display: none;
        }

        .account-info {
            padding: 8px 12px;
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        .account-info strong {
            font-size: 14px;
            color: var(--navy);
        }

        .account-info small {
            color: var(--slate-500);
            font-size: 12px;
        }

        .account-divider {
            height: 1px;
            background: var(--slate-200);
            margin: 6px 0;
        }

        .account-item {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--slate-800);
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
            cursor: pointer;
        }

        .account-item:hover {
            background: var(--slate-100);
            color: var(--blue);
        }

        .account-icon {
            width: 18px;
            height: 18px;
            color: var(--slate-500);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .account-item:hover .account-icon {
            color: var(--blue);
        }

        .account-icon svg {
            width: 16px;
            height: 16px;
        }

        .account-logout {
            color: var(--red);
        }

        .account-logout:hover {
            background: var(--red-soft);
            color: var(--red);
        }

        .account-logout .account-icon {
            color: var(--red);
        }

        /* ====== CONTENT CONTAINER ====== */
        .content {
            max-width: 1560px;
            width: 100%;
            margin: 0 auto;
            padding: 28px 32px 36px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* ====== 1. PAGE HEADER ====== */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.025em;
            line-height: 1.25;
            margin-bottom: 6px;
        }

        .page-description {
            color: var(--slate-500);
            font-size: 14px;
            line-height: 1.5;
        }

        .header-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            background: var(--white);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            font-size: 12.5px;
            font-weight: 600;
            color: var(--slate-700);
            box-shadow: var(--shadow-xs);
        }

        .header-meta-pill svg {
            width: 15px;
            height: 15px;
            color: var(--blue);
        }

        /* ====== 2. STATISTIC CARDS ====== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            position: relative;
            background: var(--white);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            opacity: 0.85;
            transition: opacity 0.2s ease;
        }

        .stat-card.accent-blue::before { background: var(--blue); }
        .stat-card.accent-orange::before { background: var(--orange); }
        .stat-card.accent-green::before { background: var(--green); }
        .stat-card.accent-red::before { background: var(--red); }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--slate-300);
        }

        .stat-body {
            min-width: 0;
        }

        .stat-label {
            display: block;
            color: var(--slate-500);
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.025em;
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
        }

        .stat-note {
            font-size: 12px;
            color: var(--slate-400);
            margin-top: 6px;
            line-height: 1.4;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .stat-icon svg {
            width: 21px;
            height: 21px;
        }

        .stat-icon.blue {
            background: var(--blue-soft);
            color: var(--blue);
            border: 1px solid var(--blue-border);
        }

        .stat-icon.orange {
            background: var(--orange-soft);
            color: var(--orange);
            border: 1px solid var(--orange-border);
        }

        .stat-icon.green {
            background: var(--green-soft);
            color: var(--green);
            border: 1px solid var(--green-border);
        }

        .stat-icon.red {
            background: var(--red-soft);
            color: var(--red);
            border: 1px solid var(--red-border);
        }

        /* ====== 3. TABLE PANEL & FILTER TOOLBAR ====== */
        .panel {
            background: var(--white);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .panel-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--slate-100);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .panel-title-group h2 {
            font-size: 16.5px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 3px;
        }

        .panel-description {
            color: var(--slate-500);
            font-size: 13px;
        }

        .panel-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 99px;
            background: var(--slate-100);
            color: var(--slate-700);
            font-size: 12px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        /* Filter Bar */
        .filter-bar {
            padding: 16px 24px;
            background: var(--slate-50);
            border-bottom: 1px solid var(--slate-200);
        }

        .filter-form {
            display: grid;
            grid-template-columns: minmax(260px, 1.6fr) minmax(190px, 0.7fr) auto auto;
            align-items: center;
            gap: 12px;
        }

        .search-field {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-field svg {
            position: absolute;
            left: 13px;
            width: 16px;
            height: 16px;
            color: var(--slate-400);
            pointer-events: none;
        }

        .filter-input,
        .filter-select {
            width: 100%;
            height: 40px;
            border: 1px solid var(--slate-300);
            border-radius: var(--radius-md);
            padding: 0 13px;
            background: var(--white);
            color: var(--navy);
            font-size: 13.5px;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .search-field .filter-input {
            padding-left: 38px;
        }

        .filter-input::placeholder {
            color: var(--slate-400);
        }

        .filter-input:focus,
        .filter-select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .btn {
            height: 40px;
            padding: 0 18px;
            border: 1px solid transparent;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            white-space: nowrap;
            transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease, transform 0.12s ease, box-shadow 0.18s ease;
        }

        .btn svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .btn-primary {
            background: var(--blue);
            color: var(--white);
            box-shadow: 0 2px 5px rgba(37, 99, 235, 0.2);
        }

        .btn-primary:hover {
            background: var(--blue-hover);
            transform: translateY(-1px);
            box-shadow: 0 5px 12px rgba(37, 99, 235, 0.24);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-reset {
            background: var(--white);
            color: var(--slate-700);
            border-color: var(--slate-300);
        }

        .btn-reset:hover {
            background: var(--slate-100);
            border-color: var(--slate-400);
            color: var(--navy);
        }

        /* ====== 4. DATA TABLE ====== */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13.5px;
            min-width: 980px;
        }

        thead th {
            background: var(--white);
            color: var(--slate-500);
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 14px 18px;
            border-bottom: 1px solid var(--slate-200);
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--slate-100);
            transition: background-color 0.16s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child {
            border-bottom: 0;
        }

        tbody td {
            padding: 16px 18px;
            vertical-align: middle;
            color: var(--slate-700);
        }

        .col-no {
            width: 56px;
            color: var(--slate-400);
            font-weight: 600;
            font-size: 12.5px;
            font-variant-numeric: tabular-nums;
        }

        /* Informasi Tagihan */
        .bill-info-title {
            display: block;
            font-weight: 700;
            font-size: 13.5px;
            color: var(--navy);
            line-height: 1.35;
        }

        .bill-info-id {
            display: inline-flex;
            align-items: center;
            margin-top: 4px;
            padding: 2px 7px;
            border-radius: 5px;
            background: var(--slate-100);
            color: var(--slate-600);
            font-size: 11px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        /* Penyewa Cell */
        .tenant-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tenant-avatar {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--blue);
            font-size: 12px;
            font-weight: 700;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .primary-text {
            display: block;
            font-weight: 600;
            color: var(--navy);
            font-size: 13.5px;
            line-height: 1.35;
        }

        .secondary-text {
            display: block;
            color: var(--slate-500);
            font-size: 12px;
            margin-top: 2px;
        }

        /* Properti Cell */
        .property-room-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 4px;
            font-size: 11.5px;
            font-weight: 500;
            color: var(--slate-600);
        }

        /* Pemilik Cell */
        .owner-text {
            font-weight: 500;
            color: var(--slate-700);
            font-size: 13px;
        }

        /* Nominal Tagihan */
        .amount-cell {
            font-weight: 700;
            font-size: 14px;
            color: var(--navy);
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        /* Jatuh Tempo */
        .due-date-cell {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
            color: var(--slate-700);
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .due-date-cell svg {
            width: 14px;
            height: 14px;
            color: var(--slate-400);
            flex-shrink: 0;
        }

        .due-date-cell.is-overdue {
            color: var(--red);
            font-weight: 600;
        }

        .due-date-cell.is-overdue svg {
            color: var(--red);
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            flex-shrink: 0;
        }

        .status-unpaid {
            background: var(--orange-soft);
            color: #c2410c;
            border: 1px solid var(--orange-border);
        }

        .status-paid {
            background: var(--green-soft);
            color: #15803d;
            border: 1px solid var(--green-border);
        }

        .status-overdue {
            background: var(--red-soft);
            color: #b91c1c;
            border: 1px solid var(--red-border);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 52px 24px;
        }

        .empty-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 12px;
            border-radius: 12px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--blue);
            display: grid;
            place-items: center;
        }

        .empty-icon svg {
            width: 22px;
            height: 22px;
        }

        .empty-state h3 {
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 4px;
        }

        .empty-state p {
            font-size: 13px;
            color: var(--slate-500);
        }

        /* Panel Footer & Pagination */
        .panel-footer {
            padding: 15px 24px;
            border-top: 1px solid var(--slate-100);
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .pagination-summary {
            font-size: 12.5px;
            color: var(--slate-500);
            font-variant-numeric: tabular-nums;
        }

        .pagination {
            display: flex;
            justify-content: flex-end;
            font-size: 13px;
        }

        .pagination nav p {
            display: none;
        }

        .pagination nav div {
            display: flex;
            gap: 4px;
        }

        .pagination nav a,
        .pagination nav span span {
            padding: 6px 12px;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-sm);
            color: var(--navy);
            background: var(--white);
            font-size: 12.5px;
            font-weight: 500;
            transition: all 0.15s ease;
        }

        .pagination nav a:hover {
            border-color: var(--blue);
            color: var(--blue);
            background: var(--blue-soft);
        }

        .pagination nav span[aria-current="page"] span {
            background: var(--blue);
            color: var(--white);
            border-color: var(--blue);
            font-weight: 600;
        }

        /* ====== FOOTER ====== */
        .footer {
            padding-top: 20px;
            color: var(--slate-400);
            font-size: 12px;
            text-align: center;
            margin-top: auto;
            border-top: 1px solid var(--slate-200);
        }

        /* ====== RESPONSIVE ====== */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-form {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .app {
                flex-direction: column;
            }

            .main {
                width: 100%;
            }

            .topbar {
                padding: 0 16px;
            }

            .content {
                padding: 20px 16px 28px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .panel-header,
            .filter-bar,
            .panel-footer {
                padding: 16px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
<div class="app">

    <!-- SIDEBAR -->
    @include('components.admin-sidebar')

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="topbar">
            <div class="top-actions">
                <div class="account-menu">
                    <button class="avatar" id="accountMenuButton" type="button" aria-expanded="false" aria-controls="accountDropdown">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </button>
                    <div class="account-dropdown" id="accountDropdown" hidden>
                        <div class="account-info">
                            <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                            <small>{{ auth()->user()->email ?? 'admin@alivare.com' }}</small>
                        </div>

                        <div class="account-divider"></div>

                        <a href="{{ route('profile.edit') }}" class="account-item">
                            <span class="account-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </span>
                            <span>Profil Saya</span>
                        </a>

                        <div class="account-divider"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="account-item account-logout">
                                <span class="account-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                </span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="content">

            <!-- 1. PAGE HEADER -->
            <section class="page-header">
                <div>
                    <h1 class="page-title">Manajemen Tagihan</h1>
                    <p class="page-description">
                        Monitoring seluruh tagihan sewa, nominal pembayaran, dan status pelunasan penyewa di seluruh properti ALIVARE.
                    </p>
                </div>

                <div class="header-meta-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span>{{ now()->translatedFormat('d F Y') }}</span>
                </div>
            </section>

            <!-- 2. STATISTIC CARDS -->
            <section class="stats-grid" aria-label="Ringkasan Statistik Tagihan">

                <article class="stat-card accent-blue">
                    <div class="stat-body">
                        <span class="stat-label">Total Tagihan</span>
                        <div class="stat-value">
                            {{ number_format($stats['total'], 0, ',', '.') }}
                        </div>
                        <div class="stat-note">Seluruh tagihan terdaftar</div>
                    </div>
                    <div class="stat-icon blue" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18"/>
                            <path d="M8 14h3M8 17h7"/>
                        </svg>
                    </div>
                </article>

                <article class="stat-card accent-orange">
                    <div class="stat-body">
                        <span class="stat-label">Belum Dibayar</span>
                        <div class="stat-value">
                            {{ number_format($stats['unpaid'], 0, ',', '.') }}
                        </div>
                        <div class="stat-note">Menunggu pembayaran</div>
                    </div>
                    <div class="stat-icon orange" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                </article>

                <article class="stat-card accent-green">
                    <div class="stat-body">
                        <span class="stat-label">Sudah Dibayar</span>
                        <div class="stat-value">
                            {{ number_format($stats['paid'], 0, ',', '.') }}
                        </div>
                        <div class="stat-note">Pembayaran tercatat lunas</div>
                    </div>
                    <div class="stat-icon green" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                    </div>
                </article>

                <article class="stat-card accent-red">
                    <div class="stat-body">
                        <span class="stat-label">Terlambat</span>
                        <div class="stat-value">
                            {{ number_format($stats['overdue'], 0, ',', '.') }}
                        </div>
                        <div class="stat-note">Tagihan berstatus terlambat</div>
                    </div>
                    <div class="stat-icon red" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                </article>

            </section>

            <!-- 3. PANEL DAFTAR TAGIHAN -->
            <section class="panel">

                <div class="panel-header">
                    <div class="panel-title-group">
                        <h2>Daftar Seluruh Tagihan</h2>
                        <p class="panel-description">
                            Data tagihan sewa dari seluruh pemilik properti dan unit hunian terdaftar.
                        </p>
                    </div>

                    <span class="panel-badge">
                        Menampilkan {{ $bills->count() }} dari {{ number_format($bills->total(), 0, ',', '.') }} tagihan
                    </span>
                </div>

                <!-- FILTER & PENCARIAN -->
                <div class="filter-bar">
                    <form action="{{ route('admin.bills.index') }}"
                          method="GET"
                          class="filter-form">

                        <div class="search-field">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <input
                                type="text"
                                name="search"
                                class="filter-input"
                                value="{{ request('search') }}"
                                placeholder="Cari judul tagihan, nama penyewa, atau pemilik properti..."
                            >
                        </div>

                        <select name="status" class="filter-select" aria-label="Filter Status Tagihan">
                            <option value="">Semua Status</option>

                            <option value="belum_dibayar"
                                {{ request('status') === 'belum_dibayar' ? 'selected' : '' }}>
                                Belum Dibayar
                            </option>

                            <option value="dibayar"
                                {{ request('status') === 'dibayar' ? 'selected' : '' }}>
                                Dibayar
                            </option>

                            <option value="terlambat"
                                {{ request('status') === 'terlambat' ? 'selected' : '' }}>
                                Terlambat
                            </option>
                        </select>

                        <button type="submit" class="btn btn-primary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <span>Cari</span>
                        </button>

                        <a href="{{ route('admin.bills.index') }}"
                           class="btn btn-reset">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                                <path d="M3 3v5h5"/>
                            </svg>
                            <span>Reset</span>
                        </a>
                    </form>
                </div>

                <!-- TABEL TAGIHAN -->
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th class="col-no">No.</th>
                                <th>Informasi Tagihan</th>
                                <th>Penyewa</th>
                                <th>Properti</th>
                                <th>Pemilik</th>
                                <th>Nominal</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($bills as $index => $bill)

                                @php
                                    $statusLabels = [
                                        'belum_dibayar' => 'Belum Dibayar',
                                        'dibayar' => 'Dibayar',
                                        'terlambat' => 'Terlambat',
                                    ];

                                    $statusClasses = [
                                        'belum_dibayar' => 'status-unpaid',
                                        'dibayar' => 'status-paid',
                                        'terlambat' => 'status-overdue',
                                    ];

                                    $tenantName = $bill->tenant->name ?? 'Penyewa tidak tersedia';
                                    $nameParts = preg_split('/\s+/', trim($tenantName));
                                    $tenantInitials = strtoupper(
                                        substr($nameParts[0] ?? 'P', 0, 1) .
                                        (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : '')
                                    );
                                @endphp

                                <tr>
                                    <td class="col-no">
                                        {{ $bills->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <span class="bill-info-title">
                                            {{ $bill->title }}
                                        </span>

                                        <span class="bill-info-id">
                                            ID Tagihan #{{ $bill->id }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="tenant-cell">
                                            <div class="tenant-avatar" aria-hidden="true">
                                                {{ $tenantInitials }}
                                            </div>
                                            <div>
                                                <span class="primary-text">
                                                    {{ $tenantName }}
                                                </span>

                                                <span class="secondary-text">
                                                    {{ $bill->tenant->user->email ?? '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="primary-text">
                                            {{ $bill->tenant->room->property->name ?? '-' }}
                                        </span>

                                        <span class="property-room-tag">
                                            Kamar {{ $bill->tenant->room->room_number ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="owner-text">
                                            {{ $bill->user->name ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="amount-cell">
                                        Rp{{ number_format($bill->amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="due-date-cell {{ $bill->status === 'terlambat' ? 'is-overdue' : '' }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                                <line x1="16" y1="2" x2="16" y2="6"/>
                                                <line x1="8" y1="2" x2="8" y2="6"/>
                                                <line x1="3" y1="10" x2="21" y2="10"/>
                                            </svg>
                                            <span>{{ $bill->due_date?->format('d/m/Y') ?? '-' }}</span>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status-badge {{ $statusClasses[$bill->status] ?? 'status-unpaid' }}">
                                            <span class="status-dot" aria-hidden="true"></span>
                                            <span>{{ $statusLabels[$bill->status] ?? ucfirst(str_replace('_', ' ', $bill->status)) }}</span>
                                        </span>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-icon" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                                                    <path d="M16 2v4M8 2v4M3 10h18"/>
                                                </svg>
                                            </div>
                                            <h3>Belum ada data tagihan yang ditemukan</h3>
                                            <p>Coba ubah kata kunci pencarian atau pilih filter status pembayaran lainnya.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($bills->total() > 0)
                    <div class="panel-footer">
                        <span class="pagination-summary">
                            Menampilkan {{ $bills->firstItem() ?? 0 }} – {{ $bills->lastItem() ?? 0 }} dari {{ number_format($bills->total(), 0, ',', '.') }} tagihan
                        </span>

                        @if($bills->hasPages())
                            <div class="pagination">
                                {{ $bills->links() }}
                            </div>
                        @endif
                    </div>
                @endif

            </section>

            <footer class="footer">
                © {{ date('Y') }} ALIVARE Living. All rights reserved.
            </footer>

        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const accBtn = document.getElementById('accountMenuButton');
    const accDrop = document.getElementById('accountDropdown');

    if (!accBtn || !accDrop) return;

    accBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        accDrop.hidden = !accDrop.hidden;
        accBtn.setAttribute('aria-expanded', String(!accDrop.hidden));
    });

    accDrop.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    document.addEventListener('click', function () {
        accDrop.hidden = true;
        accBtn.setAttribute('aria-expanded', 'false');
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            accDrop.hidden = true;
            accBtn.setAttribute('aria-expanded', 'false');
        }
    });
});
</script>

</body>
</html>

```