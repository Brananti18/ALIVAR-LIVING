<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Teknisi | ALIVARE</title>

    <style>
        :root {
            --navy: #0f172a;
            --navy-light: #1e293b;
            --blue: #2563eb;
            --blue-hover: #1d4ed8;
            --blue-soft: #eff6ff;
            --blue-border: #bfdbfe;
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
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
            --red: #dc2626;
            --red-hover: #b91c1c;
            --red-soft: #fef2f2;
            --red-border: #fecaca;
            --amber: #d97706;
            --amber-soft: #fffbeb;
            --amber-border: #fde68a;
            --radius-sm: 8px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --radius-xl: 16px;
            --shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px -1px rgba(15, 23, 42, 0.03);
            --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 4px 10px -6px rgba(15, 23, 42, 0.04);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg-body);
            color: var(--navy);
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        .app { display: flex; min-height: 100vh; }

        /* ====== SIDEBAR (KONSISTEN DENGAN DASHBOARD ADMIN ALIVARE) ====== */
        .sidebar {
            width: 240px;
            flex-shrink: 0;
            background: var(--navy);
            color: #ffffff;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            padding: 8px 12px;
            border-radius: var(--radius-sm);
            margin-bottom: 24px;
            width: 100%;
        }

        .brand img {
            height: 44px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
        }

        .menu-label {
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 16px 8px 8px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            margin-bottom: 4px;
            border-radius: var(--radius-sm);
            color: #94a3b8;
            font-size: 13px;
            font-weight: 500;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .menu-item:hover {
            background: var(--navy-light);
            color: #ffffff;
        }

        .menu-item.active {
            background: var(--blue);
            color: #ffffff;
            font-weight: 600;
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .menu-icon svg {
            width: 18px;
            height: 18px;
        }

        /* ====== MAIN & TOPBAR ====== */
        .main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 64px;
            background: var(--card-bg);
            border-bottom: 1px solid var(--slate-200);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            position: sticky;
            top: 0;
            z-index: 25;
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

        .account-menu { position: relative; }

        .account-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 240px;
            padding: 8px;
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12);
            z-index: 100;
        }

        .account-dropdown[hidden] { display: none; }

        .account-info {
            padding: 8px 12px;
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        .account-info strong { font-size: 14px; color: var(--navy); }
        .account-info small { color: var(--slate-500); font-size: 12px; }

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
            border-radius: var(--radius-sm);
            background: transparent;
            color: var(--slate-800);
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
            cursor: pointer;
        }

        .account-item:hover { background: var(--slate-100); color: var(--blue); }
        .account-icon { color: var(--slate-500); display: flex; }
        .account-item:hover .account-icon { color: var(--blue); }
        .account-icon svg { width: 16px; height: 16px; }
        .account-logout { color: var(--red); }
        .account-logout:hover { background: var(--red-soft); color: var(--red); }
        .account-logout .account-icon { color: var(--red); }

        /* ====== CONTENT CONTAINER ====== */
        .content {
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            padding: 28px 32px 48px;
            flex: 1;
        }

        /* ====== 1. HEADER HALAMAN ====== */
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

        .page-subtitle {
            font-size: 14px;
            color: var(--slate-500);
            line-height: 1.5;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease, transform 0.12s ease, box-shadow 0.18s ease;
            white-space: nowrap;
        }

        .btn svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .btn-primary {
            background: var(--blue);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.22);
        }

        .btn-primary:hover:not(:disabled) {
            background: var(--blue-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(37, 99, 235, 0.26);
        }

        .btn-primary:active:not(:disabled) {
            transform: translateY(0) scale(0.98);
        }

        .btn-secondary {
            background: #ffffff;
            color: var(--slate-700);
            border-color: var(--slate-300);
        }

        .btn-secondary:hover:not(:disabled) {
            background: var(--slate-50);
            border-color: var(--slate-400);
            color: var(--navy);
        }

        .btn-danger {
            background: var(--red);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.22);
        }

        .btn-danger:hover:not(:disabled) {
            background: var(--red-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(220, 38, 38, 0.26);
        }

        .btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* ====== ALERTS / NOTIFICATIONS ====== */
        .alert {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-radius: var(--radius-lg);
            margin-bottom: 22px;
            font-size: 13.5px;
            line-height: 1.5;
            box-shadow: var(--shadow-xs);
            animation: alertEnter 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .alert-body {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .alert-body svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .alert-success {
            background: var(--green-soft);
            border: 1px solid var(--green-border);
            color: #14532d;
        }

        .alert-error {
            background: var(--red-soft);
            border: 1px solid var(--red-border);
            color: #7f1d1d;
        }

        .alert-close {
            background: transparent;
            border: 0;
            color: inherit;
            opacity: 0.65;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
            padding: 2px;
        }

        .alert-close:hover { opacity: 1; }

        @keyframes alertEnter {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ====== 2. RINGKASAN STATISTIK TEKNISI (4 COMPACT CARDS) ====== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--slate-300);
        }

        .stat-info {
            min-width: 0;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--slate-500);
            margin-bottom: 6px;
            display: block;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        .stat-sub {
            font-size: 11.5px;
            color: var(--slate-400);
            margin-top: 4px;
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
            width: 20px;
            height: 20px;
        }

        .stat-icon.blue {
            background: var(--blue-soft);
            color: var(--blue);
            border: 1px solid var(--blue-border);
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

        .stat-icon.slate {
            background: var(--slate-100);
            color: var(--slate-700);
            border: 1px solid var(--slate-200);
        }

        /* ====== 3. PANEL DAFTAR TEKNISI & FILTER BAR ====== */
        .panel-card {
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .panel-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--slate-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .panel-title-wrap h2 {
            font-size: 16.5px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 3px;
        }

        .panel-title-wrap p {
            font-size: 12.5px;
            color: var(--slate-500);
        }

        .panel-count-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 99px;
            background: var(--slate-100);
            color: var(--slate-700);
            font-size: 12px;
            font-weight: 600;
        }

        /* Toolbar Pencarian & Filter */
        .filter-toolbar {
            padding: 16px 24px;
            background: var(--slate-50);
            border-bottom: 1px solid var(--slate-200);
            display: grid;
            grid-template-columns: minmax(220px, 1.4fr) repeat(3, minmax(150px, 1fr)) auto;
            gap: 12px;
            align-items: center;
        }

        .search-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-box svg {
            position: absolute;
            left: 12px;
            width: 16px;
            height: 16px;
            color: var(--slate-400);
            pointer-events: none;
        }

        .filter-control {
            width: 100%;
            height: 38px;
            padding: 0 12px;
            border: 1px solid var(--slate-300);
            border-radius: var(--radius-sm);
            background: #ffffff;
            color: var(--navy);
            font-size: 13px;
            transition: border-color 0.16s ease, box-shadow 0.16s ease;
        }

        .search-box .filter-control {
            padding-left: 36px;
        }

        .filter-control:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .btn-reset-filter {
            height: 38px;
            padding: 0 14px;
            border: 1px solid var(--slate-300);
            border-radius: var(--radius-sm);
            background: #ffffff;
            color: var(--slate-600);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .btn-reset-filter:hover {
            background: var(--slate-100);
            color: var(--navy);
        }

        /* ====== TABEL MODERN ====== */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 860px;
        }

        thead th {
            background: #ffffff;
            color: var(--slate-500);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: left;
            padding: 14px 18px;
            border-bottom: 1px solid var(--slate-200);
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--slate-100);
            transition: background-color 0.15s ease;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody td {
            padding: 15px 18px;
            font-size: 13px;
            color: var(--slate-700);
            vertical-align: middle;
        }

        .col-no {
            color: var(--slate-400);
            font-weight: 600;
            font-size: 12.5px;
            width: 54px;
        }

        /* Cell Profil Teknisi + Avatar Inisial */
        .tech-profile {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .tech-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--blue);
            display: grid;
            place-items: center;
            font-size: 13.5px;
            font-weight: 700;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .tech-details {
            min-width: 0;
        }

        .tech-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 3px;
            line-height: 1.3;
        }

        .tech-address {
            font-size: 12px;
            color: var(--slate-500);
            line-height: 1.4;
            max-width: 290px;
        }

        .tech-note {
            font-size: 11.5px;
            color: var(--slate-400);
            margin-top: 3px;
            font-style: italic;
        }

        /* Cell Kontak Interaktif (WhatsApp & Telepon) */
        .contact-cell {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .phone-number-text {
            font-weight: 600;
            color: var(--navy);
            font-size: 13px;
            font-variant-numeric: tabular-nums;
        }

        .contact-links {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .contact-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            transition: all 0.16s ease;
        }

        .contact-chip svg {
            width: 12px;
            height: 12px;
        }

        .contact-chip.wa {
            background: var(--green-soft);
            color: #15803d;
            border: 1px solid var(--green-border);
        }

        .contact-chip.wa:hover {
            background: #dcfce7;
        }

        .contact-chip.tel {
            background: var(--blue-soft);
            color: var(--blue);
            border: 1px solid var(--blue-border);
        }

        .contact-chip.tel:hover {
            background: #dbeafe;
        }

        /* Badge Spesialisasi */
        .spec-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 8px;
            background: var(--slate-100);
            border: 1px solid var(--slate-200);
            color: var(--slate-700);
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* Indikator Ketersediaan */
        .avail-indicator {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 11px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .avail-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .avail-indicator.available {
            background: var(--green-soft);
            color: #15803d;
            border: 1px solid var(--green-border);
        }

        .avail-indicator.unavailable {
            background: var(--red-soft);
            color: #b91c1c;
            border: 1px solid var(--red-border);
        }

        /* Status Aktif Badge */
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

        .status-badge.active {
            background: var(--blue-soft);
            color: var(--blue);
            border: 1px solid var(--blue-border);
        }

        .status-badge.inactive {
            background: var(--slate-100);
            color: var(--slate-500);
            border: 1px solid var(--slate-200);
        }

        /* Tombol Aksi Tabel */
        .action-group {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            height: 32px;
            padding: 0 11px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.16s ease;
            border: 1px solid transparent;
        }

        .btn-action svg {
            width: 13.5px;
            height: 13.5px;
        }

        .btn-action.edit {
            background: var(--blue-soft);
            color: var(--blue);
            border-color: var(--blue-border);
        }

        .btn-action.edit:hover {
            background: #dbeafe;
            border-color: #93c5fd;
        }

        .btn-action.delete {
            background: var(--red-soft);
            color: var(--red);
            border-color: var(--red-border);
        }

        .btn-action.delete:hover {
            background: #fee2e2;
            border-color: #fca5a5;
        }

        /* Empty State */
        .empty-state-box {
            padding: 52px 24px;
            text-align: center;
        }

        .empty-state-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 14px;
            border-radius: 14px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--blue);
            display: grid;
            place-items: center;
        }

        .empty-state-icon svg {
            width: 24px;
            height: 24px;
        }

        .empty-state-box h3 {
            font-size: 15.5px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .empty-state-box p {
            font-size: 13px;
            color: var(--slate-500);
            max-width: 400px;
            margin: 0 auto 18px;
            line-height: 1.5;
        }

        /* Pagination Footer */
        .panel-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--slate-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            font-size: 12.5px;
            color: var(--slate-500);
        }

        .panel-footer nav p { display: none; }
        .panel-footer nav div { display: flex; gap: 4px; }
        .panel-footer nav a,
        .panel-footer nav span span {
            padding: 6px 12px;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-sm);
            color: var(--navy);
            background: #ffffff;
            font-size: 12px;
            font-weight: 500;
        }
        .panel-footer nav span[aria-current="page"] span {
            background: var(--blue);
            color: #ffffff;
            border-color: var(--blue);
        }

        /* ====== 4. MODAL SYSTEM (TAMBAH, EDIT, & KONFIRMASI HAPUS) ====== */

        /* MODAL BACKDROP (FADE IN / FADE OUT) */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition:
                opacity 0.28s cubic-bezier(0.16, 1, 0.3, 1),
                visibility 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modal-backdrop.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        /* KOTAK MODAL (POP-IN SAAT BUKA & POP-OUT SAAT TUTUP) */
        .modal-dialog {
            width: 100%;
            max-width: 620px;
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 18px;
            box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.22);
            overflow: hidden;
            opacity: 0;
            transform: scale(0.88) translateY(16px);
            transition:
                transform 0.28s cubic-bezier(0.16, 1, 0.3, 1),
                opacity 0.24s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: transform, opacity;
            max-height: 92vh;
            display: flex;
            flex-direction: column;
        }

        .modal-dialog.modal-sm {
            max-width: 420px;
        }

        .modal-backdrop.is-open .modal-dialog {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        .modal-head {
            padding: 20px 24px;
            border-bottom: 1px solid var(--slate-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .modal-head-title {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .modal-head-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--blue);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .modal-head-icon svg {
            width: 18px;
            height: 18px;
        }

        .modal-head h3 {
            font-size: 16.5px;
            font-weight: 700;
            color: var(--navy);
        }

        .modal-head p {
            font-size: 12px;
            color: var(--slate-500);
            margin-top: 2px;
        }

        .modal-close-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 0;
            background: transparent;
            color: var(--slate-400);
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .modal-close-btn:hover {
            background: var(--slate-100);
            color: var(--navy);
        }

        .modal-body {
            padding: 22px 24px;
            overflow-y: auto;
        }

        .modal-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-field.full {
            grid-column: 1 / -1;
        }

        .form-field label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--slate-700);
        }

        .form-field label span.req {
            color: var(--red);
        }

        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-with-icon svg {
            position: absolute;
            left: 12px;
            width: 16px;
            height: 16px;
            color: var(--slate-400);
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 41px;
            padding: 0 13px;
            border: 1px solid var(--slate-300);
            border-radius: var(--radius-md);
            background: #ffffff;
            color: var(--navy);
            font-size: 13.5px;
            transition: border-color 0.16s ease, box-shadow 0.16s ease;
        }

        .input-with-icon .form-control {
            padding-left: 36px;
        }

        textarea.form-control {
            height: auto;
            min-height: 78px;
            padding: 10px 13px;
            resize: vertical;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .field-hint {
            font-size: 11.5px;
            color: var(--slate-400);
        }

        .modal-foot {
            padding: 16px 24px;
            background: var(--slate-50);
            border-top: 1px solid var(--slate-100);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Delete Confirmation Dialog Body & Animated Trash Icon */
        .delete-confirm-body {
            padding: 28px 24px 22px;
            text-align: center;
        }

        .delete-icon-circle {
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: var(--red-soft);
            border: 1.5px solid var(--red-border);
            color: var(--red);
            display: grid;
            place-items: center;
            will-change: transform, opacity;
        }

        .delete-icon-circle svg {
            width: 26px;
            height: 26px;
            overflow: visible;
            transform-origin: center center;
            will-change: transform, opacity;
        }

        .delete-icon-circle .trash-lid {
            transform-box: fill-box;
            transform-origin: 15% 85%;
            will-change: transform;
        }

        .delete-icon-circle .trash-bin {
            transform-box: fill-box;
            transform-origin: 50% 25%;
            will-change: transform;
        }

        /* Animasi masuk ikon tempat sampah saat kelas .is-animating dipicu */
        .delete-icon-circle.is-animating {
            animation: techDeleteBadgePop 0.45s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.06s both;
        }

        .delete-icon-circle.is-animating svg {
            animation: techDeleteSvgPop 0.48s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.1s both;
        }

        .delete-icon-circle.is-animating .trash-lid {
            animation: techDeleteLidSwing 0.56s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        .delete-icon-circle.is-animating .trash-bin {
            animation: techDeleteBinSway 0.56s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        @keyframes techDeleteBadgePop {
            0% {
                transform: scale(0.35) rotate(-12deg);
                opacity: 0;
            }
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }

        @keyframes techDeleteSvgPop {
            0% {
                transform: scale(0.5) rotate(-10deg);
                opacity: 0;
            }
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }

        @keyframes techDeleteLidSwing {
            0% {
                transform: translateY(0) rotate(0deg);
            }
            40% {
                transform: translateY(-3.5px) rotate(-18deg);
            }
            75% {
                transform: translateY(-0.5px) rotate(4deg);
            }
            100% {
                transform: translateY(0) rotate(0deg);
            }
        }

        @keyframes techDeleteBinSway {
            0% {
                transform: rotate(0deg);
            }
            40% {
                transform: rotate(5deg);
            }
            75% {
                transform: rotate(-3deg);
            }
            100% {
                transform: rotate(0deg);
            }
        }

        .delete-confirm-body h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .delete-confirm-body p {
            font-size: 13.5px;
            color: var(--slate-500);
            line-height: 1.55;
        }

        .delete-confirm-actions {
            padding: 0 24px 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .spinner {
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-top-color: #ffffff;
            border-radius: 50%;
            display: none;
            animation: spin 0.65s linear infinite;
        }

        .is-loading .spinner {
            display: inline-block;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ====== RESPONSIVE ====== */
        @media (max-width: 1120px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-toolbar {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .app { flex-direction: column; }
            .sidebar { width: 100%; padding: 16px; }
            .topbar { padding: 0 16px; }
            .content { padding: 20px 16px 40px; }
            .stats-grid { grid-template-columns: 1fr; }
            .filter-toolbar { grid-template-columns: 1fr; }
            .modal-form-grid { grid-template-columns: 1fr; }
            .form-field.full { grid-column: auto; }
            .delete-confirm-actions { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
@php
    // Hitung statistik dinamis dari database (tetap akurat meskipun $technicians dipaginasi)
    $totalTechniciansCount = \App\Models\Technician::count();
    $availableTechniciansCount = \App\Models\Technician::where('availability', 'available')->count();
    $unavailableTechniciansCount = \App\Models\Technician::where('availability', 'unavailable')->count();
    $activeTechniciansCount = \App\Models\Technician::where('is_active', true)->count();

   // Daftar kategori spesialisasi teknisi
$specializationOptions = [
    'Listrik',
    'AC',
    'Air & Sanitasi',
    'Plumbing',
    'Furnitur',
    'Elektronik',
    'Perawatan Umum',
    'Air',
    'Teknisi Listrik',
];
@endphp

<div class="app">

  <!-- SIDEBAR ADMIN -->
@include('components.admin-sidebar')

    {{-- MAIN CONTENT --}}
    <main class="main">

        {{-- TOPBAR --}}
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

        <section class="content">

            {{-- 1. HEADER HALAMAN + TOMBOL TAMBAH TEKNISI --}}
            <div class="page-header">
                <div>
                    <h1 class="page-title">Manajemen Teknisi</h1>
                    <p class="page-subtitle">
                        Kelola mitra teknisi, spesialisasi keahlian, dan status ketersediaan untuk penanganan pengaduan hunian.
                    </p>
                </div>

                <button type="button" class="btn btn-primary" onclick="openCreateModal()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>Tambah Teknisi</span>
                </button>
            </div>

            {{-- NOTIFIKASI FEEDBACK --}}
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    <div class="alert-body">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error" role="alert">
                    <div class="alert-body">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error" role="alert">
                    <div class="alert-body">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <div>
                            <strong>Periksa kembali data yang dimasukkan:</strong>
                            <ul style="margin:6px 0 0 18px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
                </div>
            @endif

            {{-- 2. RINGKASAN STATISTIK TEKNISI (4 COMPACT CARDS) --}}
            <section class="stats-grid" aria-label="Statistik Teknisi">
                <article class="stat-card">
                    <div class="stat-info">
                        <span class="stat-label">Total Teknisi</span>
                        <div class="stat-value">{{ number_format($totalTechniciansCount, 0, ',', '.') }}</div>
                        <div class="stat-sub">Seluruh teknisi terdaftar</div>
                    </div>
                    <div class="stat-icon blue" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-info">
                        <span class="stat-label">Teknisi Tersedia</span>
                        <div class="stat-value">{{ number_format($availableTechniciansCount, 0, ',', '.') }}</div>
                        <div class="stat-sub">Siap ditugaskan Owner</div>
                    </div>
                    <div class="stat-icon green" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-info">
                        <span class="stat-label">Teknisi Tidak Tersedia</span>
                        <div class="stat-value">{{ number_format($unavailableTechniciansCount, 0, ',', '.') }}</div>
                        <div class="stat-sub">Sedang bertugas / penuh</div>
                    </div>
                    <div class="stat-icon red" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-info">
                        <span class="stat-label">Teknisi Aktif</span>
                        <div class="stat-value">{{ number_format($activeTechniciansCount, 0, ',', '.') }}</div>
                        <div class="stat-sub">Status akun operasional</div>
                    </div>
                    <div class="stat-icon slate" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4L14 12l-2-2z"/>
                        </svg>
                    </div>
                </article>
            </section>

            {{-- 3. PANEL DAFTAR TEKNISI --}}
            <section class="panel-card">
                <div class="panel-header">
                    <div class="panel-title-wrap">
                        <h2>Daftar Teknisi</h2>
                        <p>Data teknisi di bawah ini tersedia untuk dipilih pemilik properti saat menangani pengaduan.</p>
                    </div>

                    <span class="panel-count-pill" id="visibleCountBadge">
                        Menampilkan {{ $technicians->count() }} dari {{ $technicians->total() }} teknisi
                    </span>
                </div>

                {{-- SEARCH & FILTER BAR --}}
                <div class="filter-toolbar" aria-label="Pencarian dan Filter Teknisi">
                    <div class="search-box">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="text"
                               id="searchTechnicianInput"
                               class="filter-control"
                               placeholder="Cari nama teknisi, nomor telepon, atau alamat...">
                    </div>

                  <select id="filterSpecialization" class="filter-control" aria-label="Filter Spesialisasi">
    <option value="">Semua Spesialisasi</option>
    @foreach($specializationOptions as $spec)
        <option value="{{ strtolower($spec) }}">{{ $spec }}</option>
    @endforeach
</select>

                    <select id="filterAvailability" class="filter-control" aria-label="Filter Ketersediaan">
                        <option value="">Semua Ketersediaan</option>
                        <option value="available">Tersedia</option>
                        <option value="unavailable">Tidak tersedia</option>
                    </select>

                    <select id="filterStatus" class="filter-control" aria-label="Filter Status Aktif">
                        <option value="">Semua Status</option>
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>

                    <button type="button" id="resetFilterBtn" class="btn-reset-filter">
                        Reset
                    </button>
                </div>

                {{-- TABEL TEKNISI --}}
                <div class="table-wrap">
                    <table id="techniciansTable">
                        <thead>
                            <tr>
                                <th class="col-no">No.</th>
                                <th>Nama Teknisi</th>
                                <th>Kontak</th>
                                <th>Spesialisasi</th>
                                <th>Ketersediaan</th>
                                <th>Status</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="techniciansTableBody">
                        @forelse($technicians as $technician)
                            @php
                                $words = preg_split('/\s+/', trim($technician->name));
                                $initials = strtoupper(
                                    substr($words[0] ?? 'T', 0, 1) .
                                    (isset($words[1]) ? substr($words[1], 0, 1) : '')
                                );

                                $cleanPhone = preg_replace('/[^0-9]/', '', $technician->phone);
                                $waPhone = str_starts_with($cleanPhone, '0')
                                    ? '62' . substr($cleanPhone, 1)
                                    : $cleanPhone;
                            @endphp

                            <tr class="tech-row"
                                data-name="{{ strtolower($technician->name . ' ' . $technician->phone . ' ' . ($technician->address ?? '')) }}"
                                data-specialization="{{ strtolower($technician->specialization) }}"
                                data-availability="{{ $technician->availability }}"
                                data-status="{{ $technician->is_active ? '1' : '0' }}">

                                <td class="col-no">
                                    {{ $loop->iteration + ($technicians->currentPage() - 1) * $technicians->perPage() }}
                                </td>

                                <td>
                                    <div class="tech-profile">
                                        <div class="tech-avatar" aria-hidden="true">{{ $initials }}</div>
                                        <div class="tech-details">
                                            <div class="tech-name">{{ $technician->name }}</div>
                                            <div class="tech-address">{{ $technician->address ?: 'Alamat belum diisi' }}</div>
                                            @if($technician->description)
                                                <div class="tech-note">{{ $technician->description }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="contact-cell">
                                        <span class="phone-number-text">{{ $technician->phone }}</span>
                                        @if($cleanPhone)
                                            <div class="contact-links">
                                                <a href="https://wa.me/{{ $waPhone }}"
                                                   target="_blank"
                                                   rel="noopener"
                                                   class="contact-chip wa"
                                                   title="Hubungi via WhatsApp">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                                                    <span>WhatsApp</span>
                                                </a>
                                                <a href="tel:{{ $cleanPhone }}"
                                                   class="contact-chip tel"
                                                   title="Panggil Nomor Telepon">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                                    <span>Telepon</span>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <span class="spec-badge">{{ $technician->specialization }}</span>
                                </td>

                                <td>
                                    <span class="avail-indicator {{ $technician->availability === 'available' ? 'available' : 'unavailable' }}">
                                        <span class="avail-dot" aria-hidden="true"></span>
                                        <span>{{ $technician->availability === 'available' ? 'Tersedia' : 'Tidak tersedia' }}</span>
                                    </span>
                                </td>

                                <td>
                                    <span class="status-badge {{ $technician->is_active ? 'active' : 'inactive' }}">
                                        {{ $technician->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>

                                <td style="text-align:right;">
                                    <div class="action-group">
                                        <button type="button"
                                                class="btn-action edit"
                                                onclick="openEditModal(this)"
                                                data-action="{{ route('admin.technicians.update', $technician) }}"
                                                data-name="{{ $technician->name }}"
                                                data-phone="{{ $technician->phone }}"
                                                data-specialization="{{ $technician->specialization }}"
                                                data-availability="{{ $technician->availability }}"
                                                data-address="{{ $technician->address }}"
                                                data-description="{{ $technician->description }}"
                                                data-active="{{ $technician->is_active ? '1' : '0' }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                            <span>Edit</span>
                                        </button>

                                        <button type="button"
                                                class="btn-action delete"
                                                onclick="openDeleteModal('{{ route('admin.technicians.destroy', $technician) }}', '{{ addslashes($technician->name) }}')">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="initialEmptyRow">
                                <td colspan="7">
                                    <div class="empty-state-box">
                                        <div class="empty-state-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4L14 12l-2-2z"/>
                                            </svg>
                                        </div>
                                        <h3>Belum ada data teknisi</h3>
                                        <p>Tambahkan mitra teknisi pertama Anda agar pemilik properti dapat memilih teknisi saat menangani pengaduan.</p>
                                        <button type="button" class="btn btn-primary" onclick="openCreateModal()">
                                            + Tambah Teknisi Baru
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                        {{-- Empty state hasil pencarian/filter client-side --}}
                        <tr id="filterEmptyRow" style="display:none;">
                            <td colspan="7">
                                <div class="empty-state-box">
                                    <div class="empty-state-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8"/>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                        </svg>
                                    </div>
                                    <h3>Tidak ada teknisi yang sesuai filter</h3>
                                    <p>Coba ubah kata kunci pencarian atau atur ulang filter spesialisasi, ketersediaan, dan status aktif.</p>
                                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('resetFilterBtn').click()">
                                        Reset Pencarian &amp; Filter
                                    </button>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                @if($technicians->total() > 0)
                    <div class="panel-footer">
                        <span>
                            Menampilkan {{ $technicians->firstItem() ?? 0 }} – {{ $technicians->lastItem() ?? 0 }} dari {{ number_format($technicians->total(), 0, ',', '.') }} teknisi
                        </span>
                        <div>
                            {{ $technicians->links() }}
                        </div>
                    </div>
                @endif
            </section>

        </section>
    </main>
</div>

{{-- =========================================================
     DATALIST REKOMENDASI SPESIALISASI (MENDUKUNG INPUT BEBAS & DROPDOWN)
     ========================================================= --}}
<datalist id="specializationSuggestions">
    @foreach($specializationOptions as $spec)
        <option value="{{ $spec }}">
    @endforeach
</datalist>

{{-- =========================================================
     MODAL 1: TAMBAH TEKNISI BARU
     ========================================================= --}}
<div id="createTechnicianModal"
     class="modal-backdrop"
     role="dialog"
     aria-modal="true"
     aria-labelledby="createModalTitle"
     aria-hidden="true">

    <div class="modal-dialog" onclick="event.stopPropagation()">
        <div class="modal-head">
            <div class="modal-head-title">
                <div class="modal-head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="8.5" cy="7" r="4"/>
                        <line x1="20" y1="8" x2="20" y2="14"/>
                        <line x1="23" y1="11" x2="17" y2="11"/>
                    </svg>
                </div>
                <div>
                    <h3 id="createModalTitle">Tambah Teknisi Baru</h3>
                    <p>Lengkapi profil teknisi untuk terdaftar di sistem ALIVARE Living.</p>
                </div>
            </div>

            <button type="button" class="modal-close-btn" onclick="closeModal('createTechnicianModal')" aria-label="Tutup modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <form id="createTechnicianForm" action="{{ route('admin.technicians.store') }}" method="POST">
            @csrf

            <div class="modal-body">
                <div class="modal-form-grid">
                    <div class="form-field">
                        <label for="create_name">Nama Teknisi <span class="req">*</span></label>
                        <div class="input-with-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <input type="text"
                                   id="create_name"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: Budi Santoso"
                                   required>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="create_phone">Nomor Telepon / WhatsApp <span class="req">*</span></label>
                        <div class="input-with-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <input type="tel"
                                   id="create_phone"
                                   name="phone"
                                   class="form-control js-phone-input"
                                   value="{{ old('phone') }}"
                                   placeholder="08xxxxxxxxxx"
                                   maxlength="30"
                                   required>
                        </div>
                    </div>

                   <div class="form-field">
    <label for="create_specialization">
        Spesialisasi <span class="req">*</span>
    </label>

    <select
        id="create_specialization"
        name="specialization"
        class="form-control"
        required
    >
        <option value="">Pilih Spesialisasi</option>

        @foreach($specializationOptions as $spec)
            <option value="{{ $spec }}"
                @selected(old('specialization') === $spec)>
                {{ $spec }}
            </option>
        @endforeach
    </select>
</div>

                    <div class="form-field">
                        <label for="create_availability">Ketersediaan <span class="req">*</span></label>
                        <select id="create_availability" name="availability" class="form-control" required>
                            <option value="available" @selected(old('availability', 'available') === 'available')>Tersedia</option>
                            <option value="unavailable" @selected(old('availability') === 'unavailable')>Tidak tersedia</option>
                        </select>
                    </div>

                    <div class="form-field full">
                        <label for="create_address">Alamat</label>
                        <textarea id="create_address"
                                  name="address"
                                  class="form-control"
                                  placeholder="Alamat domisili atau area operasional teknisi">{{ old('address') }}</textarea>
                    </div>

                    <div class="form-field full">
                        <label for="create_description">Keterangan</label>
                        <textarea id="create_description"
                                  name="description"
                                  class="form-control"
                                  placeholder="Catatan tambahan, jam kerja, atau keahlian spesifik lainnya">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="modal-foot">
                <button type="reset" class="btn btn-secondary">Reset</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('createTechnicianModal')">Batal</button>
                <button type="submit" class="btn btn-primary js-submit-btn">
                    <span class="spinner" aria-hidden="true"></span>
                    <span class="btn-label-text">Simpan Teknisi</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =========================================================
     MODAL 2: EDIT DATA TEKNISI
     ========================================================= --}}
<div id="editTechnicianModal"
     class="modal-backdrop"
     role="dialog"
     aria-modal="true"
     aria-labelledby="editModalTitle"
     aria-hidden="true">

    <div class="modal-dialog" onclick="event.stopPropagation()">
        <div class="modal-head">
            <div class="modal-head-title">
                <div class="modal-head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </div>
                <div>
                    <h3 id="editModalTitle">Edit Informasi Teknisi</h3>
                    <p>Perbarui kontak, spesialisasi, ketersediaan, maupun status aktif teknisi.</p>
                </div>
            </div>

            <button type="button" class="modal-close-btn" onclick="closeModal('editTechnicianModal')" aria-label="Tutup modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <form id="editTechnicianForm" action="" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-body">
                <div class="modal-form-grid">
                    <div class="form-field">
                        <label for="edit_name">Nama Teknisi <span class="req">*</span></label>
                        <input type="text" id="edit_name" name="name" class="form-control" required>
                    </div>

                    <div class="form-field">
                        <label for="edit_phone">Nomor Telepon / WhatsApp <span class="req">*</span></label>
                        <input type="tel" id="edit_phone" name="phone" class="form-control js-phone-input" maxlength="30" required>
                    </div>

                    <div class="form-field">
                        <label for="edit_specialization">Spesialisasi <span class="req">*</span></label>
                        <input type="text" id="edit_specialization" name="specialization" list="specializationSuggestions" class="form-control" required>
                    </div>

                    <div class="form-field">
                        <label for="edit_availability">Ketersediaan <span class="req">*</span></label>
                        <select id="edit_availability" name="availability" class="form-control" required>
                            <option value="available">Tersedia</option>
                            <option value="unavailable">Tidak tersedia</option>
                        </select>
                    </div>

                    <div class="form-field full">
                        <label for="edit_is_active">Status Operasional Teknisi <span class="req">*</span></label>
                        <select id="edit_is_active" name="is_active" class="form-control" required>
                            <option value="1">Aktif (Dapat dipilih Owner untuk pengaduan)</option>
                            <option value="0">Nonaktif (Disembunyikan dari penugasan baru)</option>
                        </select>
                    </div>

                    <div class="form-field full">
                        <label for="edit_address">Alamat</label>
                        <textarea id="edit_address" name="address" class="form-control"></textarea>
                    </div>

                    <div class="form-field full">
                        <label for="edit_description">Keterangan</label>
                        <textarea id="edit_description" name="description" class="form-control"></textarea>
                    </div>
                </div>
            </div>

            <div class="modal-foot">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editTechnicianModal')">Batal</button>
                <button type="submit" class="btn btn-primary js-submit-btn">
                    <span class="spinner" aria-hidden="true"></span>
                    <span class="btn-label-text">Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =========================================================
     MODAL 3: KONFIRMASI HAPUS TEKNISI (POP-IN / POP-OUT & ANIMASI IKON)
     ========================================================= --}}
<div id="deleteTechnicianModal"
     class="modal-backdrop"
     role="dialog"
     aria-modal="true"
     aria-labelledby="deleteModalTitle"
     aria-hidden="true">

    <div class="modal-dialog modal-sm" onclick="event.stopPropagation()">
        <div class="delete-confirm-body">
            <div class="delete-icon-circle" id="deleteIconStage" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <g class="trash-lid">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </g>
                    <g class="trash-bin">
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/>
                        <line x1="10" y1="11" x2="10" y2="17"/>
                        <line x1="14" y1="11" x2="14" y2="17"/>
                    </g>
                </svg>
            </div>
            <h3 id="deleteModalTitle">Hapus Teknisi?</h3>
            <p>
                Apakah Anda yakin ingin menghapus <strong id="deleteTechName" style="color:#0f172a;">teknisi ini</strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <form id="deleteTechnicianForm" action="" method="POST">
            @csrf
            @method('DELETE')

            <div class="delete-confirm-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('deleteTechnicianModal')">
                    Batal
                </button>
                <button type="submit" class="btn btn-danger js-submit-btn">
                    <span class="spinner" aria-hidden="true"></span>
                    <span class="btn-label-text">Ya, Hapus</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Dropdown Akun Topbar
    const accBtn = document.getElementById('accountMenuButton');
    const accDrop = document.getElementById('accountDropdown');
    if (accBtn && accDrop) {
        accBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            accDrop.hidden = !accDrop.hidden;
            accBtn.setAttribute('aria-expanded', String(!accDrop.hidden));
        });
        accDrop.addEventListener('click', function (e) {
            e.stopPropagation();
        });
        document.addEventListener('click', function () {
            accDrop.hidden = true;
            accBtn.setAttribute('aria-expanded', 'false');
        });
    }

    // 2. Sanitasi Input Nomor Telepon agar rapi & mudah diketik
    document.querySelectorAll('.js-phone-input').forEach(function (input) {
        input.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9+\-\s]/g, '');
        });
    });

    // 3. Loading State pada Form Submit (Tambah, Edit, Hapus)
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('.js-submit-btn');
            if (!btn) return;
            btn.disabled = true;
            btn.classList.add('is-loading');
            const label = btn.querySelector('.btn-label-text');
            if (label) label.textContent = 'Memproses...';
        });
    });

    // 4. Search & Multi-Filter Tabel Teknisi
    const searchInput = document.getElementById('searchTechnicianInput');
    const specSelect = document.getElementById('filterSpecialization');
    const availSelect = document.getElementById('filterAvailability');
    const statusSelect = document.getElementById('filterStatus');
    const resetBtn = document.getElementById('resetFilterBtn');
    const rows = Array.from(document.querySelectorAll('.tech-row'));
    const filterEmptyRow = document.getElementById('filterEmptyRow');
    const visibleCountBadge = document.getElementById('visibleCountBadge');
    const totalRecords = {{ $technicians->total() }};

    function applyTechnicianFilters() {
        if (!rows.length) return;

        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const spec = (specSelect?.value || '').trim().toLowerCase();
        const avail = (availSelect?.value || '').trim();
        const status = (statusSelect?.value || '').trim();

        let visibleCount = 0;

        rows.forEach(function (row) {
            const matchName = !keyword || row.dataset.name.includes(keyword);
            const matchSpec = !spec || row.dataset.specialization === spec;
            const matchAvail = !avail || row.dataset.availability === avail;
            const matchStatus = !status || row.dataset.status === status;

            const isMatch = matchName && matchSpec && matchAvail && matchStatus;
            row.style.display = isMatch ? '' : 'none';
            if (isMatch) visibleCount++;
        });

        if (filterEmptyRow) {
            filterEmptyRow.style.display = visibleCount === 0 ? '' : 'none';
        }

        if (visibleCountBadge) {
            visibleCountBadge.textContent = 'Menampilkan ' + visibleCount + ' dari ' + totalRecords + ' teknisi';
        }
    }

    [searchInput, specSelect, availSelect, statusSelect].forEach(function (el) {
        if (el) {
            el.addEventListener('input', applyTechnicianFilters);
            el.addEventListener('change', applyTechnicianFilters);
        }
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (specSelect) specSelect.value = '';
            if (availSelect) availSelect.value = '';
            if (statusSelect) statusSelect.value = '';
            applyTechnicianFilters();
        });
    }

    // 5. Modal Controller
    let deleteIconCleanupTimer = null;

    window.openModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    };

    window.closeModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        if (modalId === 'deleteTechnicianModal') {
            const iconStage = document.getElementById('deleteIconStage');
            if (iconStage) {
                clearTimeout(deleteIconCleanupTimer);
                deleteIconCleanupTimer = setTimeout(function () {
                    iconStage.classList.remove('is-animating');
                }, 300);
            }
        }
    };

    window.openCreateModal = function () {
        openModal('createTechnicianModal');
        setTimeout(function () {
            document.getElementById('create_name')?.focus();
        }, 120);
    };

    window.openEditModal = function (button) {
        const form = document.getElementById('editTechnicianForm');
        if (!form) return;

        form.action = button.dataset.action || '';
        document.getElementById('edit_name').value = button.dataset.name || '';
        document.getElementById('edit_phone').value = button.dataset.phone || '';
        document.getElementById('edit_specialization').value = button.dataset.specialization || '';
        document.getElementById('edit_availability').value = button.dataset.availability || 'available';
        document.getElementById('edit_is_active').value = button.dataset.active || '1';
        document.getElementById('edit_address').value = button.dataset.address || '';
        document.getElementById('edit_description').value = button.dataset.description || '';

        openModal('editTechnicianModal');
    };

    window.openDeleteModal = function (actionUrl, techName) {
        const form = document.getElementById('deleteTechnicianForm');
        const nameEl = document.getElementById('deleteTechName');
        const iconStage = document.getElementById('deleteIconStage');
        if (!form) return;

        form.action = actionUrl;
        if (nameEl) nameEl.textContent = techName;

        clearTimeout(deleteIconCleanupTimer);
        openModal('deleteTechnicianModal');

        // Putar ulang animasi ikon tempat sampah setiap kali popup dibuka
        if (iconStage) {
            iconStage.classList.remove('is-animating');
            void iconStage.offsetWidth;
            requestAnimationFrame(function () {
                iconStage.classList.add('is-animating');
            });
        }
    };

    // Tutup modal saat klik backdrop atau tekan Escape
    document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) {
                closeModal(backdrop.id);
            }
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-backdrop.is-open').forEach(function (modal) {
                closeModal(modal.id);
            });
        }
    });

    // Buka otomatis modal tambah jika terjadi validasi error dari Laravel
    @if($errors->any())
        openCreateModal();
    @endif
});
</script>
</body>
</html>