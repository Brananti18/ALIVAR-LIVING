<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Penyewa | ALIVARE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eff6ff;
            --primary-border: #bfdbfe;
            --navy: #0f172a;
            --navy-light: #1e293b;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-300: #cbd5e1;
            --slate-500: #64748b;
            --slate-600: #475569;
            --slate-800: #1e293b;
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
            --success: #059669;
            --success-bg: #ecfdf5;
            --success-border: #a7f3d0;
            --warning: #b45309;
            --warning-bg: #fffbeb;
            --warning-border: #fde68a;
            --purple: #6d28d9;
            --purple-bg: #f5f3ff;
            --purple-border: #ddd6fe;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 14px;
            --shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
            --shadow-drawer: -12px 0 36px -8px rgba(15, 23, 42, 0.18);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg-body);
            color: var(--navy);
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input, select, textarea {
            font: inherit;
        }

        /* =========================================================
           1. TOPBAR & SIDEBAR (IDENTIK DENGAN HALAMAN PEMILIK LAINNYA)
           ========================================================= */
        .topbar {
            min-height: 70px;
            height: 70px;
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

        .topbar-left {
            display: flex;
            align-items: center;
            height: 100%;
        }

        .mobile-menu-btn {
            display: none;
            width: 38px;
            height: 38px;
            margin-right: 12px;
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            background: var(--card-bg);
            color: var(--navy);
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            width: 170px;
            flex-shrink: 0;
            text-decoration: none;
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

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.4);
            z-index: 35;
        }

        .main {
            flex: 1;
            min-width: 0;
            max-width: 1400px;
            margin: 0 auto;
            padding: 32px;
            width: 100%;
        }

        /* =========================================================
           2. PAGE HEADER
           ========================================================= */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .page-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 5px;
        }

        .page-header h1 {
            margin: 0;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--navy);
            line-height: 1.25;
        }

        .header-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            background: var(--primary-soft);
            color: var(--primary);
            border: 1px solid var(--primary-border);
        }

        .header-chip.urgent {
            background: var(--warning-bg);
            color: var(--warning);
            border-color: var(--warning-border);
        }

        .header-chip-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .subtitle {
            margin: 0;
            color: var(--slate-500);
            font-size: 13.5px;
            line-height: 1.45;
        }

        .date-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--slate-600);
            box-shadow: var(--shadow-xs);
            white-space: nowrap;
        }

        .date-badge svg {
            width: 15px;
            height: 15px;
            color: var(--primary);
        }

        /* =========================================================
           3. FLASH ALERTS
           ========================================================= */
        .alert {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13.5px;
            line-height: 1.5;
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
            background: var(--success-bg);
            color: #065f46;
            border: 1px solid var(--success-border);
        }

        .alert-error {
            background: var(--danger-bg);
            color: #991b1b;
            border: 1px solid var(--danger-border);
        }

        .alert-close {
            background: transparent;
            border: 0;
            color: inherit;
            opacity: 0.65;
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
            padding: 0 4px;
        }

        .alert-close:hover {
            opacity: 1;
        }

        /* =========================================================
           4. STAT CARDS (4 KARTU STATISTIK)
           ========================================================= */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            box-shadow: var(--shadow-xs);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
            border-color: var(--primary-border);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .stat-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--slate-500);
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .stat-icon svg {
            width: 18px;
            height: 18px;
        }

        .stat-icon.slate {
            background: var(--slate-100);
            color: var(--navy);
            border: 1px solid var(--slate-200);
        }

        .stat-icon.amber {
            background: var(--warning-bg);
            color: var(--warning);
            border: 1px solid var(--warning-border);
        }

        .stat-icon.blue {
            background: var(--primary-soft);
            color: var(--primary);
            border: 1px solid var(--primary-border);
        }

        .stat-icon.purple {
            background: var(--purple-bg);
            color: var(--purple);
            border: 1px solid var(--purple-border);
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.02em;
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
        }

        .stat-footer {
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 11.5px;
            color: var(--slate-500);
        }

        .stat-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 99px;
            font-weight: 600;
            font-size: 11px;
        }

        .stat-pill.amber {
            background: var(--warning-bg);
            color: var(--warning);
        }

        .stat-pill.blue {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .stat-pill.purple {
            background: var(--purple-bg);
            color: var(--purple);
        }

        .stat-pill.green {
            background: var(--success-bg);
            color: var(--success);
        }

        /* =========================================================
           5. MAIN PANEL, TOOLBAR FILTER & TABLE
           ========================================================= */
        .panel {
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xs);
            overflow: hidden;
        }

        .panel-head {
            padding: 20px 24px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .panel-head h2 {
            font-size: 16.5px;
            font-weight: 700;
            margin: 0;
            color: var(--navy);
        }

        .panel-count {
            font-size: 12.5px;
            font-weight: 500;
            color: var(--slate-500);
        }

        .toolbar {
            padding: 0 24px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-wrap {
            position: relative;
            flex: 1;
            min-width: 240px;
        }

        .search-wrap svg {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: var(--slate-500);
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            height: 40px;
            padding: 0 14px 0 38px;
            border: 1px solid var(--slate-200);
            border-radius: 9px;
            background: var(--card-bg);
            color: var(--navy);
            font-size: 13px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .filter-select {
            height: 40px;
            min-width: 175px;
            padding: 0 34px 0 13px;
            border: 1px solid var(--slate-200);
            border-radius: 9px;
            background-color: var(--card-bg);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='15' height='15' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 11px center;
            appearance: none;
            color: var(--navy);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .filter-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .table-wrap {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1140px;
        }

        th {
            background: var(--bg-body);
            color: var(--slate-500);
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            padding: 13px 18px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-top: 1px solid var(--slate-200);
            border-bottom: 1px solid var(--slate-200);
            white-space: nowrap;
        }

        td {
            padding: 16px 18px;
            border-bottom: 1px solid var(--slate-200);
            font-size: 13.5px;
            vertical-align: middle;
            color: var(--navy);
        }

        tbody tr {
            transition: background-color 0.15s ease;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .tenant-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }

        .tenant-mini-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary);
            border: 1px solid var(--primary-border);
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .tenant-name {
            font-weight: 600;
            color: var(--navy);
        }

        .room-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 7px;
            background: var(--slate-100);
            color: var(--navy);
            font-weight: 600;
            font-size: 12.5px;
            white-space: nowrap;
        }

        .property-name {
            color: var(--slate-600);
            font-weight: 500;
            white-space: nowrap;
        }

        .title-cell {
            max-width: 260px;
        }

        .complaint-title {
            font-weight: 600;
            color: var(--navy);
            display: block;
            margin-bottom: 3px;
            line-height: 1.4;
        }

        .complaint-excerpt {
            font-size: 12px;
            color: var(--slate-500);
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .replied-indicator {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 5px;
            font-size: 11px;
            font-weight: 600;
            color: var(--primary);
        }

        .category-tag {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 7px;
            background: var(--slate-100);
            color: var(--slate-800);
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .date-cell {
            white-space: nowrap;
        }

        .date-main {
            font-weight: 600;
            color: var(--navy);
            font-size: 13px;
            display: block;
        }

        .date-time {
            font-size: 11.5px;
            color: var(--slate-500);
        }

        .photo-thumb-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            overflow: hidden;
            background: var(--slate-100);
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .photo-thumb-btn:hover {
            transform: scale(1.04);
            box-shadow: var(--shadow-sm);
        }

        .photo-thumb {
            display: block;
            width: 64px;
            height: 48px;
            object-fit: cover;
        }

        .no-photo-text {
            font-size: 12px;
            color: var(--slate-500);
            font-style: italic;
            white-space: nowrap;
        }

        /* Status Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 99px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .badge.pending {
            background: var(--warning-bg);
            color: var(--warning);
            border: 1px solid var(--warning-border);
        }

        .badge.progress {
            background: var(--primary-soft);
            color: var(--primary);
            border: 1px solid var(--primary-border);
        }

        .badge.waiting {
            background: var(--purple-bg);
            color: var(--purple);
            border: 1px solid var(--purple-border);
        }

        .badge.done {
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid var(--success-border);
        }

        .badge.rejected {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid var(--danger-border);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .btn svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
            box-shadow: var(--shadow-xs);
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-secondary {
            background: var(--card-bg);
            color: var(--navy);
            border-color: var(--slate-200);
        }

        .btn-secondary:hover {
            background: var(--slate-100);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 56px 24px;
        }

        .empty-icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: var(--primary-soft);
            border: 1px solid var(--primary-border);
            color: var(--primary);
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
        }

        .empty-icon svg {
            width: 26px;
            height: 26px;
        }

        .empty-title {
            margin: 0 0 6px;
            font-size: 16px;
            font-weight: 700;
            color: var(--navy);
        }

        .empty-desc {
            margin: 0 auto;
            max-width: 420px;
            font-size: 13.5px;
            color: var(--slate-500);
            line-height: 1.5;
        }

        .pagination-wrap {
            padding: 16px 24px;
            border-top: 1px solid var(--slate-200);
            background: #fcfdfd;
        }

        /* =========================================================
           6. SLIDE-OVER DETAIL DRAWER & ACTION FORM
           ========================================================= */
        .drawer-overlay {
            position: fixed;
            inset: 0;
            z-index: 90;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .drawer-overlay.open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .drawer-panel {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            z-index: 95;
            width: 100%;
            max-width: 560px;
            background: var(--card-bg);
            border-left: 1px solid var(--slate-200);
            box-shadow: var(--shadow-drawer);
            display: flex;
            flex-direction: column;
            transform: translateX(100%);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .drawer-panel.open {
            transform: translateX(0);
        }

        .drawer-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--slate-200);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            background: var(--card-bg);
        }

        .drawer-header h3 {
            margin: 0 0 4px;
            font-size: 17px;
            font-weight: 700;
            color: var(--navy);
        }

        .drawer-header p {
            margin: 0;
            font-size: 12.5px;
            color: var(--slate-500);
        }

        .drawer-close {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid var(--slate-200);
            background: var(--card-bg);
            color: var(--slate-500);
            display: grid;
            place-items: center;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
        }

        .drawer-close:hover {
            background: var(--slate-100);
            color: var(--navy);
        }

        .drawer-body {
            flex: 1;
            overflow-y: auto;
            padding: 22px 24px 32px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            padding: 16px;
            background: var(--bg-body);
            border: 1px solid var(--slate-200);
            border-radius: 10px;
        }

        .info-item span {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--slate-500);
            margin-bottom: 4px;
        }

        .info-item strong {
            font-size: 13.5px;
            color: var(--navy);
            font-weight: 600;
        }

        .drawer-section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--slate-500);
            margin: 0 0 8px;
        }

        .desc-box {
            padding: 14px 16px;
            background: var(--bg-body);
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            font-size: 13.5px;
            line-height: 1.6;
            color: var(--slate-800);
            white-space: pre-line;
        }

        .drawer-photo-card {
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            overflow: hidden;
            background: var(--bg-body);
        }

        .drawer-photo-card img {
            display: block;
            width: 100%;
            max-height: 240px;
            object-fit: cover;
            cursor: zoom-in;
        }

        .drawer-photo-bar {
            padding: 10px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: var(--slate-500);
            background: var(--card-bg);
            border-top: 1px solid var(--slate-200);
        }

        /* Timeline Riwayat Penanganan */
        .timeline {
            list-style: none;
            margin: 0;
            padding: 0 0 0 18px;
            border-left: 2px solid var(--slate-200);
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .timeline-item {
            position: relative;
        }

        .timeline-item::before {
            content: "";
            position: absolute;
            left: -24px;
            top: 4px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--primary);
            border: 2px solid var(--card-bg);
            box-shadow: 0 0 0 2px var(--primary-border);
        }

        .timeline-item.done::before {
            background: var(--success);
            box-shadow: 0 0 0 2px var(--success-border);
        }

        .timeline-item.rejected::before {
            background: var(--danger);
            box-shadow: 0 0 0 2px var(--danger-border);
        }

        .timeline-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--navy);
        }

        .timeline-time {
            font-size: 11.5px;
            color: var(--slate-500);
            margin-top: 2px;
        }

        .timeline-note {
            margin-top: 6px;
            padding: 9px 12px;
            border-radius: 8px;
            background: var(--primary-soft);
            border: 1px solid var(--primary-border);
            color: var(--navy);
            font-size: 12.5px;
            line-height: 1.5;
        }

        .timeline-note.rejected {
            background: var(--danger-bg);
            border-color: var(--danger-border);
            color: #991b1b;
        }

        /* Action Form inside Drawer */
        .action-card {
            padding: 18px;
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            background: #fcfdfd;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }

        .field label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--navy);
        }

        .field select,
        .field textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--slate-300);
            border-radius: 8px;
            background: var(--card-bg);
            color: var(--navy);
            font-size: 13px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field select:focus,
        .field textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .field textarea {
            min-height: 88px;
            resize: vertical;
            line-height: 1.5;
        }

        .field-hint {
            font-size: 11.5px;
            color: var(--slate-500);
        }

        .error-text {
            color: var(--danger);
            font-size: 12px;
            font-weight: 500;
        }

        .completed-banner {
            padding: 14px 16px;
            border-radius: 10px;
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: #065f46;
            font-size: 13px;
            line-height: 1.5;
        }

        /* =========================================================
           7. CONFIRMATION MODAL & LIGHTBOX MODAL
           ========================================================= */
        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 120;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }

        .modal-overlay.show {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .modal-box {
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-xl);
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.25);
            overflow: hidden;
        }

        .modal-box.lightbox {
            max-width: 680px;
        }

        .modal-head {
            padding: 16px 20px;
            border-bottom: 1px solid var(--slate-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-head h4 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: var(--navy);
        }

        .modal-body {
            padding: 20px;
            font-size: 13.5px;
            color: var(--slate-600);
            line-height: 1.5;
        }

        .modal-foot {
            padding: 14px 20px;
            background: var(--bg-body);
            border-top: 1px solid var(--slate-200);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .lightbox-canvas {
            background: var(--navy);
            border-radius: 10px;
            padding: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            max-height: 65vh;
            overflow: auto;
        }

        .lightbox-canvas img {
            max-width: 100%;
            max-height: 60vh;
            border-radius: 6px;
            object-fit: contain;
        }

        /* =========================================================
           8. RESPONSIVE
           ========================================================= */
        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .topbar {
                padding: 0 16px;
            }

            .mobile-menu-btn {
                display: inline-flex;
            }

            .brand {
                width: auto;
            }

            .sidebar {
                position: fixed;
                top: 70px;
                left: 0;
                bottom: 0;
                z-index: 40;
                transform: translateX(-100%);
                transition: transform 0.22s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-backdrop.show {
                display: block;
            }

            .main {
                padding: 20px 16px 40px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        /* DESAIN KARTU TEKNISI */
.technician-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 10px;
}

.technician-option {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #fff;
    cursor: pointer;
    transition: all .2s ease;
}

.technician-option:hover {
    border-color: #93baff;
    background: #f8fbff;
}

.technician-option.selected {
    border-color: #2563eb;
    background: #eff6ff;
}

.technician-option input {
    width: 17px;
    height: 17px;
    margin-top: 3px;
    accent-color: #2563eb;
    flex-shrink: 0;
}

.technician-info {
    min-width: 0;
    flex: 1;
}

.technician-name {
    font-weight: 700;
    font-size: 14px;
    color: #1e293b;
}

.technician-specialization {
    font-size: 12px;
    color: #64748b;
    margin-top: 5px;
}

.technician-phone {
    font-size: 12px;
    color: #64748b;
    margin-top: 7px;
}

.technician-selected-count {
    margin-top: 10px;
    font-size: 12px;
    color: #64748b;
}

@media (max-width: 600px) {
    .technician-list {
        grid-template-columns: 1fr;
    }
}
    </style>
</head>
<body>
@php
    $total = $stats['total'] ?? 0;
    $pending = $stats['pending'] ?? 0;
    $processing = $stats['processing'] ?? 0;
    $waiting = $stats['waiting'] ?? 0;
    $completed = $stats['completed'] ?? 0;
    $rejected = $stats['rejected'] ?? 0;
    $activeToHandle = $pending + $processing;

    $statusLabels = [
        'pending' => 'Baru Masuk',
        'diproses' => 'Sedang Diproses',
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    $statusClasses = [
        'pending' => 'pending',
        'diproses' => 'progress',
        'menunggu_konfirmasi' => 'waiting',
        'selesai' => 'done',
        'ditolak' => 'rejected',
    ];

    $categories = $complaints->pluck('category')->filter()->unique()->values();
@endphp

<!-- TOPBAR -->
<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="mobile-menu-btn" id="mobileSidebarToggle" aria-label="Buka Menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>

        <a class="brand" href="{{ route('dashboard.pemilik') }}">
            <img src="{{ asset('images/alivare-logo.png') }}" alt="Logo Alivare">
        </a>
    </div>

    @include('components.topbar-actions')
</header>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="layout">
    <!-- SIDEBAR -->
    <aside class="sidebar" id="ownerSidebar">
        @include('components.sidebar-menu')
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">
        <!-- HEADER HALAMAN -->
        <section class="page-header">
            <div>
                <div class="page-title-row">
                    <h1>Pengaduan Penyewa</h1>
                    <span class="header-chip">{{ $total }} total pengaduan</span>
                    @if($activeToHandle > 0)
                        <span class="header-chip urgent">
                            <span class="header-chip-dot"></span>
                            {{ $activeToHandle }} perlu ditangani
                        </span>
                    @endif
                </div>
                <p class="subtitle">Kelola, balas, dan tindak lanjuti laporan keluhan dari penyewa pada seluruh properti Anda.</p>
            </div>

            <div class="date-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span>{{ now()->translatedFormat('d F Y') }}</span>
            </div>
        </section>

        <!-- ALERTS -->
        @if(session('success'))
            <div class="alert alert-success" role="alert">
                <div class="alert-body">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <div>{{ session('success') }}</div>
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
                        <strong>Periksa kembali data yang Anda masukkan:</strong>
                        <ul style="margin: 4px 0 0; padding-left: 18px;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
            </div>
        @endif

        <!-- 4 KARTU STATISTIK -->
        <section class="stats-grid">
            <div class="stat-card" onclick="quickFilterStatus('')">
                <div class="stat-top">
                    <span class="stat-label">Total Pengaduan</span>
                    <div class="stat-icon slate" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-value">{{ number_format($total, 0, ',', '.') }}</div>
                <div class="stat-footer">
                    <span>Seluruh laporan masuk</span>
                    <span class="stat-pill green">{{ $completed }} selesai</span>
                </div>
            </div>

            <div class="stat-card" onclick="quickFilterStatus('pending')">
                <div class="stat-top">
                    <span class="stat-label">Baru Masuk</span>
                    <div class="stat-icon amber" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-value">{{ number_format($pending, 0, ',', '.') }}</div>
                <div class="stat-footer">
                    <span>Belum direspons</span>
                    <span class="stat-pill amber">Perlu tinjauan</span>
                </div>
            </div>

            <div class="stat-card" onclick="quickFilterStatus('diproses')">
                <div class="stat-top">
                    <span class="stat-label">Sedang Diproses</span>
                    <div class="stat-icon blue" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-value">{{ number_format($processing, 0, ',', '.') }}</div>
                <div class="stat-footer">
                    <span>Dalam perbaikan</span>
                    <span class="stat-pill blue">Aktif ditangani</span>
                </div>
            </div>

            <div class="stat-card" onclick="quickFilterStatus('menunggu_konfirmasi')">
                <div class="stat-top">
                    <span class="stat-label">Menunggu Konfirmasi</span>
                    <div class="stat-icon purple" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-value">{{ number_format($waiting, 0, ',', '.') }}</div>
                <div class="stat-footer">
                    <span>Selesai ditangani</span>
                    <span class="stat-pill purple">Menunggu penyewa</span>
                </div>
            </div>
        </section>

        <!-- DAFTAR PENGADUAN -->
        <section class="panel">
            <div class="panel-head">
                <h2>Daftar Pengaduan</h2>
                <span class="panel-count" id="visibleComplaintCount">{{ $complaints->count() }} dari {{ $total }} pengaduan tercatat</span>
            </div>

            @if($complaints->count() > 0)
                <div class="toolbar">
                    <div class="search-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="search" id="complaintSearch" class="search-input" placeholder="Cari nama penyewa, nomor kamar, properti, atau judul pengaduan...">
                    </div>

                    <select id="filterStatus" class="filter-select" aria-label="Filter berdasarkan status">
                        <option value="">Semua Status</option>
                        <option value="pending">Baru Masuk</option>
                        <option value="diproses">Sedang Diproses</option>
                        <option value="menunggu_konfirmasi">Menunggu Konfirmasi</option>
                        <option value="selesai">Selesai</option>
                        <option value="ditolak">Ditolak</option>
                    </select>

                    <select id="filterCategory" class="filter-select" aria-label="Filter berdasarkan kategori">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ strtolower($cat) }}">{{ ucfirst($cat) }}</option>
                        @endforeach
                    </select>

                    <select id="sortDate" class="filter-select" aria-label="Urutkan berdasarkan tanggal">
                        <option value="newest">Terbaru Lebih Dulu</option>
                        <option value="oldest">Terlama Lebih Dulu</option>
                    </select>
                </div>
            @endif

            <div class="table-wrap">
                <table id="complaintsTable">
                    <thead>
                        <tr>
                            <th>Nama Penyewa</th>
                            <th>Nomor Kamar</th>
                            <th>Nama Properti</th>
                            <th>Judul Pengaduan</th>
                            <th>Kategori</th>
                            <th>Tanggal Pengaduan</th>
                            <th>Foto</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="complaintsTableBody">
                    @forelse($complaints as $complaint)
                        @php
                           $tenantName = $complaint->tenant?->name ?? $complaint->tenant?->user?->name ?? 'Tenant tidak tersedia';
                            $roomNumber = $complaint->room->room_number ?? 'Tanpa kamar';
                            $propertyName = $complaint->room?->property?->name ?? 'Properti tidak tersedia';
                            $createdDate = $complaint->created_at?->format('d/m/Y') ?? '-';
                            $createdTime = $complaint->created_at?->format('H:i') ?? '';
                            $timestamp = $complaint->created_at?->timestamp ?? 0;
                            $photoUrl = $complaint->photo_path ? asset('storage/' . $complaint->photo_path) : '';
                            $statusLabel = $statusLabels[$complaint->status] ?? $complaint->status;
                            $statusClass = $statusClasses[$complaint->status] ?? '';

                            $payload = [
                                'id' => $complaint->id,
                                'action' => route('owner.complaints.update', $complaint),
                                'technician_action' => route('owner.complaints.assign-technicians', $complaint),
'technicians' => $technicians->map(function ($technician) use ($complaint) {
    return [
        'id' => $technician->id,
        'name' => $technician->name,
        'phone' => $technician->phone,
        'specialization' => $technician->specialization,
        'selected' => $complaint->technicians->contains('id', $technician->id),
    ];
})->values(),
                                'tenant_name' => $tenantName,
                                'room_number' => $roomNumber,
                                'property_name' => $propertyName,
                                'title' => $complaint->title,
                                'category' => ucfirst($complaint->category ?? '-'),
                                'description' => $complaint->description,
                                'created_at' => $complaint->created_at?->translatedFormat('d F Y, H:i') . ' WIB',
                                'photo_url' => $photoUrl,
                                'status' => $complaint->status,
                                'status_label' => $statusLabel,
                                'status_class' => $statusClass,
                                'admin_note' => $complaint->admin_note ?? '',
'forwarded_at' => $complaint->forwarded_at?->translatedFormat('d F Y, H:i') . ' WIB',
                                'owner_reply' => $complaint->owner_reply ?? '',
                                'owner_replied_at' => $complaint->owner_replied_at?->translatedFormat('d F Y, H:i') . ' WIB',
                                'has_replied' => (bool) $complaint->owner_replied_at,
                                'rejection_reason' => $complaint->rejection_reason ?? '',
                                'tenant_confirmed_at' => $complaint->tenant_confirmed_at?->translatedFormat('d F Y, H:i') . ' WIB',
                                'has_confirmed' => (bool) $complaint->tenant_confirmed_at,
                            ];
                        @endphp
                        <tr
                            data-search="{{ strtolower($tenantName . ' ' . $roomNumber . ' ' . $propertyName . ' ' . $complaint->title . ' ' . $complaint->description) }}"
                            data-status="{{ $complaint->status }}"
                            data-category="{{ strtolower($complaint->category ?? '') }}"
                            data-timestamp="{{ $timestamp }}"
                        >
                            <!-- Nama Penyewa -->
                            <td>
                                <div class="tenant-cell">
                                    <span class="tenant-mini-avatar">{{ strtoupper(substr($tenantName, 0, 1)) }}</span>
                                    <span class="tenant-name">{{ $tenantName }}</span>
                                </div>
                            </td>

                            <!-- Nomor Kamar -->
                            <td>
                                <span class="room-pill">{{ $roomNumber }}</span>
                            </td>

                            <!-- Nama Properti -->
                            <td>
                                <span class="property-name">{{ $propertyName }}</span>
                            </td>

                            <!-- Judul Pengaduan -->
                            <td>
                                <div class="title-cell">
                                    <span class="complaint-title">{{ $complaint->title }}</span>
                                    <span class="complaint-excerpt">{{ $complaint->description }}</span>
                                    @if($complaint->owner_reply)
                                        <span class="replied-indicator">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="9 14 4 9 9 4"/>
                                                <path d="M20 20v-7a4 4 0 0 0-4-4H4"/>
                                            </svg>
                                            Sudah dibalas pemilik
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Kategori -->
                            <td>
                                <span class="category-tag">{{ ucfirst($complaint->category) }}</span>
                            </td>

                            <!-- Tanggal Pengaduan -->
                            <td>
                                <div class="date-cell">
                                    <span class="date-main">{{ $createdDate }}</span>
                                    @if($createdTime)
                                        <span class="date-time">{{ $createdTime }} WIB</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Foto / Lampiran -->
                            <td>
                                @if($photoUrl)
                                    <button
                                        type="button"
                                        class="photo-thumb-btn"
                                        onclick="openPhotoModal('{{ $photoUrl }}', @js($complaint->title))"
                                        title="Perbesar foto bukti"
                                    >
                                        <img class="photo-thumb" src="{{ $photoUrl }}" alt="Foto pengaduan">
                                    </button>
                                @else
                                    <span class="no-photo-text">Tidak ada foto</span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td>
                                <span class="badge {{ $statusClass }}">
                                    <span class="badge-dot"></span>
                                    <span>{{ $statusLabel }}</span>
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td>
                                <button
                                    type="button"
                                    class="btn {{ in_array($complaint->status, ['pending', 'diproses']) ? 'btn-primary' : 'btn-secondary' }}"
                                    onclick='openComplaintDrawer(@json($payload))'
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <span>{{ in_array($complaint->status, ['pending', 'diproses']) ? 'Tangani' : 'Detail' }}</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                        </svg>
                                    </div>
                                    <h3 class="empty-title">Belum Ada Pengaduan Penyewa</h3>
                                   <p class="empty-desc">
    Pengaduan akan tampil di sini setelah diperiksa dan diteruskan oleh Admin kepada Pemilik Properti.
</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Empty state saat filter tidak menemukan hasil -->
            <div id="filterEmptyState" class="empty-state" style="display: none;">
                <div class="empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </div>
                <h3 class="empty-title">Pengaduan Tidak Ditemukan</h3>
                <p class="empty-desc">Tidak ada pengaduan yang sesuai dengan kata kunci pencarian atau filter status yang dipilih.</p>
            </div>

            @if($complaints->hasPages())
                <div class="pagination-wrap">
                    {{ $complaints->links() }}
                </div>
            @endif
        </section>
    </main>
</div>

<!-- =========================================================
     SLIDE-OVER DRAWER DETAIL & TINDAKAN PEMILIK
     ========================================================= -->
<div class="drawer-overlay" id="complaintDrawerOverlay" onclick="closeComplaintDrawer()"></div>

<aside class="drawer-panel" id="complaintDrawer" aria-hidden="true">
    <div class="drawer-header">
        <div>
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px; flex-wrap:wrap;">
                <h3 id="drawerTitle">Detail Pengaduan</h3>
                <span id="drawerStatusBadge" class="badge pending">
                    <span class="badge-dot"></span>
                    <span id="drawerStatusText">Baru Masuk</span>
                </span>
            </div>
            <p id="drawerDate">-</p>
        </div>
        <button type="button" class="drawer-close" onclick="closeComplaintDrawer()" aria-label="Tutup">&times;</button>
    </div>

    <div class="drawer-body">
        <!-- Informasi Penyewa, Kamar & Properti -->
        <div class="info-grid">
            <div class="info-item">
                <span>Nama Penyewa</span>
                <strong id="drawerTenant">-</strong>
            </div>
            <div class="info-item">
                <span>Kamar &amp; Properti</span>
                <strong id="drawerRoomProperty">-</strong>
            </div>
            <div class="info-item">
                <span>Kategori Pengaduan</span>
                <strong id="drawerCategory">-</strong>
            </div>
            <div class="info-item">
                <span>Status Saat Ini</span>
                <strong id="drawerStatusSummary">-</strong>
            </div>
        </div>

        <!-- Deskripsi Lengkap -->
        <div>
            <h4 class="drawer-section-title">Deskripsi Pengaduan</h4>
            <div class="desc-box" id="drawerDescription">-</div>
        </div>

        <!-- Foto Bukti -->
        <div id="drawerPhotoSection" style="display: none;">
            <h4 class="drawer-section-title">Foto Bukti Lampiran</h4>
            <div class="drawer-photo-card">
                <img id="drawerPhotoImg" src="" alt="Foto bukti pengaduan" onclick="openPhotoModal(this.src, document.getElementById('drawerTitle').textContent)">
                <div class="drawer-photo-bar">
                    <span>Klik gambar untuk memperbesar</span>
                    <a id="drawerPhotoLink" href="#" target="_blank" rel="noopener" style="color: var(--primary); font-weight: 600;">Buka tab baru</a>
                </div>
            </div>
        </div>

        <!-- Riwayat Penanganan & Balasan -->
        <div>
            <h4 class="drawer-section-title">Riwayat Penanganan</h4>
            <ul class="timeline" id="drawerTimeline"></ul>
        </div>

        <!-- Form Tindakan Pemilik -->
        <div id="drawerActionSection">
            <h4 class="drawer-section-title">Tindakan Pemilik</h4>
            <div class="action-card">
                <form id="drawerActionForm" method="POST" action="">
                    @csrf
                    @method('PATCH')

                    <div class="field">
                        <label for="drawerStatusSelect">Ubah Status Pengaduan</label>
                        <select name="status" id="drawerStatusSelect" required onchange="toggleRejectionField()">
                            <option value="diproses">Sedang Diproses (Sedang Ditangani)</option>
                            <option value="menunggu_konfirmasi">Menunggu Konfirmasi Penyewa</option>
                            <option value="ditolak">Ditolak dengan Alasan</option>
                        </select>
                        <span class="field-hint">Pilih <strong>Menunggu Konfirmasi Penyewa</strong> jika perbaikan telah selesai dikerjakan.</span>
                    </div>

                    <div class="field">
                        <label for="drawerOwnerReply">Balasan untuk Penyewa <span style="color:var(--danger)">*</span></label>
                        <textarea
                            name="owner_reply"
                            id="drawerOwnerReply"
                            required
                            maxlength="2000"
                            placeholder="Tulis keterangan tindak lanjut, jadwal teknisi, atau informasi penyelesaian untuk penyewa..."
                        ></textarea>
                    </div>

                    <div class="field" id="drawerRejectionGroup" style="display: none;">
                        <label for="drawerRejectionReason">Alasan Penolakan <span style="color:var(--danger)">*</span></label>
                        <textarea
                            name="rejection_reason"
                            id="drawerRejectionReason"
                            maxlength="2000"
                            placeholder="Jelaskan alasan mengapa pengaduan ini tidak dapat diproses..."
                        ></textarea>
                    </div>

                    <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:6px;">
                        <button type="button" class="btn btn-secondary" onclick="closeComplaintDrawer()">Batal</button>
                        <button type="button" class="btn btn-primary" onclick="requestConfirmSubmit()">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>


        <!-- Form Penugasan Teknisi -->
        <div id="drawerTechnicianSection" style="margin-top: 20px; display: none;">
            <h4 class="drawer-section-title">Penugasan Teknisi</h4>
            <div class="action-card">
                <form id="drawerTechnicianForm" method="POST" action="">
                    @csrf

                    <div class="field">
                        <label>Pilih Teknisi</label>
                        <div id="drawerTechnicianList" class="technician-list"></div>
                        <div id="technicianSelectedCount" class="technician-selected-count">
                            Belum ada teknisi dipilih
                        </div>
                    </div>

                    <div class="field">
                        <label for="drawerTechnicianNotes">Catatan Penugasan</label>
                        <textarea
                            name="technician_notes"
                            id="drawerTechnicianNotes"
                            maxlength="2000"
                            placeholder="Contoh: Mohon melakukan pemeriksaan instalasi dan peralatan di kamar penyewa..."
                        ></textarea>
                    </div>

                    <div style="display:flex; justify-content:flex-end; margin-top:6px;">
                        <button type="submit" class="btn btn-primary">
                            Simpan Penugasan Teknisi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info jika sudah Selesai -->
        <div id="drawerCompletedSection" class="completed-banner" style="display: none;">
            <strong>Pengaduan Telah Selesai.</strong> Penyewa sudah mengonfirmasi bahwa permasalahan telah diselesaikan.
        </div>
    </div>
</aside>

<!-- =========================================================
     MODAL KONFIRMASI TINDAKAN PEMILIK
     ========================================================= -->
<div class="modal-overlay" id="confirmActionModal" aria-hidden="true">
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
        <div class="modal-head">
            <h4 id="confirmModalTitle">Konfirmasi Pembaruan Pengaduan</h4>
            <button type="button" class="drawer-close" onclick="closeModal('confirmActionModal')" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body">
            <p style="margin: 0 0 12px;">
                Anda akan memperbarui status pengaduan ini menjadi <strong id="confirmStatusPreview" style="color: var(--primary);">-</strong> dan mengirimkan balasan ke penyewa.
            </p>
            <p style="margin: 0; font-size: 12.5px; color: var(--slate-500);">
                Pastikan isi balasan sudah jelas agar penyewa dapat menindaklanjuti atau mengonfirmasi penyelesaian.
            </p>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn btn-secondary" onclick="closeModal('confirmActionModal')">Periksa Kembali</button>
            <button type="button" class="btn btn-primary" onclick="submitDrawerForm()">Ya, Simpan Perubahan</button>
        </div>
    </div>
</div>

<!-- =========================================================
     MODAL LIGHTBOX FOTO BUKTI
     ========================================================= -->
<div class="modal-overlay" id="photoLightboxModal" aria-hidden="true">
    <div class="modal-box lightbox" role="dialog" aria-modal="true" aria-labelledby="photoModalTitle">
        <div class="modal-head">
            <h4 id="photoModalTitle">Foto Bukti Pengaduan</h4>
            <button type="button" class="drawer-close" onclick="closeModal('photoLightboxModal')" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body">
            <div class="lightbox-canvas">
                <img id="photoLightboxImg" src="" alt="Foto bukti pengaduan">
            </div>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn btn-secondary" onclick="closeModal('photoLightboxModal')">Tutup</button>
            <a id="photoLightboxExternal" href="#" target="_blank" rel="noopener" class="btn btn-primary">Buka Ukuran Penuh</a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Mobile Sidebar Drawer
        const sidebar = document.getElementById('ownerSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const mobileToggle = document.getElementById('mobileSidebarToggle');

        if (mobileToggle && sidebar && backdrop) {
            mobileToggle.addEventListener('click', function () {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('show');
            });
            backdrop.addEventListener('click', function () {
                sidebar.classList.remove('open');
                backdrop.classList.remove('show');
            });
        }

        // Validasi minimal satu teknisi sebelum form penugasan dikirim.
        const technicianForm = document.getElementById('drawerTechnicianForm');
        if (technicianForm) {
            technicianForm.addEventListener('submit', function (event) {
                const selected = technicianForm.querySelectorAll('input[name="technician_ids[]"]:checked');
                if (selected.length === 0) {
                    event.preventDefault();
                    alert('Silakan pilih minimal satu teknisi.');
                }
            });
        }

        // 2. Search, Filter & Sort Client-Side pada Halaman Aktif
        const searchInput = document.getElementById('complaintSearch');
        const filterStatus = document.getElementById('filterStatus');
        const filterCategory = document.getElementById('filterCategory');
        const sortDate = document.getElementById('sortDate');
        const tbody = document.getElementById('complaintsTableBody');
        const countLabel = document.getElementById('visibleComplaintCount');
        const filterEmpty = document.getElementById('filterEmptyState');
        const totalAll = {{ (int) $total }};

        function updateTableView() {
            if (!tbody) return;
            const query = (searchInput ? searchInput.value : '').toLowerCase().trim();
            const statusVal = filterStatus ? filterStatus.value : '';
            const categoryVal = filterCategory ? filterCategory.value : '';
            const sortVal = sortDate ? sortDate.value : 'newest';

            const rows = Array.from(tbody.querySelectorAll('tr[data-search]'));
            if (rows.length === 0) return;

            // Sorting tanggal
            rows.sort(function (a, b) {
                const ta = parseInt(a.dataset.timestamp || '0', 10);
                const tb = parseInt(b.dataset.timestamp || '0', 10);
                return sortVal === 'oldest' ? ta - tb : tb - ta;
            });

            let visible = 0;
            rows.forEach(function (row) {
                tbody.appendChild(row);
                const matchText = !query || row.dataset.search.includes(query);
                const matchStatus = !statusVal || row.dataset.status === statusVal;
                const matchCat = !categoryVal || row.dataset.category === categoryVal;

                const show = matchText && matchStatus && matchCat;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            if (countLabel) {
                countLabel.textContent = visible + ' dari ' + totalAll + ' pengaduan tercatat';
            }

            if (filterEmpty) {
                filterEmpty.style.display = visible === 0 ? 'block' : 'none';
            }
        }

        if (searchInput) searchInput.addEventListener('input', updateTableView);
        if (filterStatus) filterStatus.addEventListener('change', updateTableView);
        if (filterCategory) filterCategory.addEventListener('change', updateTableView);
        if (sortDate) sortDate.addEventListener('change', updateTableView);
    });

    function quickFilterStatus(status) {
        const filterStatus = document.getElementById('filterStatus');
        if (!filterStatus) return;
        filterStatus.value = status;
        filterStatus.dispatchEvent(new Event('change'));
    }

    // =========================================================
    // DRAWER DETAIL & TINDAKAN
    // =========================================================
    function openComplaintDrawer(data) {
        document.getElementById('drawerTitle').textContent = data.title || 'Detail Pengaduan';
        document.getElementById('drawerDate').textContent = 'Diajukan pada ' + (data.created_at || '-');
        document.getElementById('drawerTenant').textContent = data.tenant_name || '-';
        document.getElementById('drawerRoomProperty').textContent = (data.room_number || '-') + ' • ' + (data.property_name || '-');
        document.getElementById('drawerCategory').textContent = data.category || '-';
        document.getElementById('drawerStatusSummary').textContent = data.status_label || '-';
        document.getElementById('drawerDescription').textContent = data.description || '-';

        const badge = document.getElementById('drawerStatusBadge');
        badge.className = 'badge ' + (data.status_class || 'pending');
        document.getElementById('drawerStatusText').textContent = data.status_label || '-';

        // Foto bukti
        const photoSec = document.getElementById('drawerPhotoSection');
        if (data.photo_url) {
            document.getElementById('drawerPhotoImg').src = data.photo_url;
            document.getElementById('drawerPhotoLink').href = data.photo_url;
            photoSec.style.display = 'block';
        } else {
            photoSec.style.display = 'none';
        }

        // Bangun timeline riwayat penanganan
        const timeline = document.getElementById('drawerTimeline');
        timeline.innerHTML = '';

        // Catatan dan penerusan dari Admin
if (data.forwarded_at) {
    const itemAdmin = document.createElement('li');
    itemAdmin.className = 'timeline-item done';

    let adminHtml =
        '<div class="timeline-title">Pengaduan diperiksa dan diteruskan oleh Admin</div>' +
        '<div class="timeline-time">' + escapeHtml(data.forwarded_at) + '</div>';

    if (data.admin_note) {
        adminHtml +=
            '<div class="timeline-note">' +
            '<strong>Catatan Admin:</strong><br>' +
            escapeHtml(data.admin_note) +
            '</div>';
    }

    itemAdmin.innerHTML = adminHtml;
    timeline.appendChild(itemAdmin);
}

        const itemSubmitted = document.createElement('li');
        itemSubmitted.className = 'timeline-item';
        itemSubmitted.innerHTML =
            '<div class="timeline-title">Pengaduan dikirim oleh ' + escapeHtml(data.tenant_name) + '</div>' +
            '<div class="timeline-time">' + escapeHtml(data.created_at) + '</div>';
        timeline.appendChild(itemSubmitted);

        if (data.owner_reply) {
            const itemReply = document.createElement('li');
            itemReply.className = 'timeline-item' + (data.status === 'ditolak' ? ' rejected' : '');
            let replyHtml =
                '<div class="timeline-title">Tanggapan Pemilik (' + escapeHtml(data.status_label) + ')</div>' +
                '<div class="timeline-time">' + (data.has_replied ? escapeHtml(data.owner_replied_at) : 'Diperbarui oleh pemilik') + '</div>' +
                '<div class="timeline-note">' + escapeHtml(data.owner_reply) + '</div>';

            if (data.rejection_reason) {
                replyHtml += '<div class="timeline-note rejected"><strong>Alasan Penolakan:</strong> ' + escapeHtml(data.rejection_reason) + '</div>';
            }
            itemReply.innerHTML = replyHtml;
            timeline.appendChild(itemReply);
        }

        if (data.status === 'selesai') {
            const itemDone = document.createElement('li');
            itemDone.className = 'timeline-item done';
            itemDone.innerHTML =
                '<div class="timeline-title">Dikonfirmasi selesai oleh penyewa</div>' +
                '<div class="timeline-time">' + (data.has_confirmed ? escapeHtml(data.tenant_confirmed_at) : 'Status Selesai') + '</div>';
            timeline.appendChild(itemDone);
        }

        // Form tindakan vs banner selesai
      
const actionSec = document.getElementById('drawerActionSection');
const completedSec = document.getElementById('drawerCompletedSection');
const technicianSec = document.getElementById('drawerTechnicianSection');
const technicianForm = document.getElementById('drawerTechnicianForm');
const technicianList = document.getElementById('drawerTechnicianList');
const technicianSelectedCount = document.getElementById('technicianSelectedCount');
const technicianNotes = document.getElementById('drawerTechnicianNotes');

const allowedToEdit = ['pending', 'diproses', 'menunggu_konfirmasi', 'ditolak'].includes(data.status);
const canAssignTechnicians = ['pending', 'diproses', 'menunggu_konfirmasi'].includes(data.status);

// Form penugasan hanya tersedia untuk pengaduan yang masih dapat ditangani.
technicianSec.style.display = canAssignTechnicians ? 'block' : 'none';

if (canAssignTechnicians) {
    technicianForm.action = data.technician_action;
    technicianList.innerHTML = '';

    (data.technicians || []).forEach(function (technician) {
        const card = document.createElement('label');
        card.className = 'technician-option';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.name = 'technician_ids[]';
        checkbox.value = technician.id;
        checkbox.checked = Boolean(technician.selected);

        const info = document.createElement('div');
        info.className = 'technician-info';

        const name = document.createElement('div');
        name.className = 'technician-name';
        name.textContent = technician.name || 'Teknisi';

        const specialization = document.createElement('div');
        specialization.className = 'technician-specialization';
        specialization.textContent = 'Spesialisasi: ' + (technician.specialization || '-');

        const phone = document.createElement('div');
        phone.className = 'technician-phone';
        phone.textContent = 'Telepon: ' + (technician.phone || '-');

        info.appendChild(name);
        info.appendChild(specialization);
        info.appendChild(phone);
        card.appendChild(checkbox);
        card.appendChild(info);
        technicianList.appendChild(card);

        function updateCard() {
            card.classList.toggle('selected', checkbox.checked);
            const selectedCount = technicianList.querySelectorAll('input[name="technician_ids[]"]:checked').length;
            technicianSelectedCount.textContent = selectedCount > 0
                ? selectedCount + ' teknisi dipilih'
                : 'Belum ada teknisi dipilih';
        }

        checkbox.addEventListener('change', updateCard);
        updateCard();
    });

    technicianNotes.value = '';
}


        if (allowedToEdit) {
            actionSec.style.display = 'block';
            completedSec.style.display = 'none';

            const form = document.getElementById('drawerActionForm');
            form.action = data.action;

            const statusSelect = document.getElementById('drawerStatusSelect');
            if (['diproses', 'menunggu_konfirmasi', 'ditolak'].includes(data.status)) {
                statusSelect.value = data.status;
            } else {
                statusSelect.value = 'diproses';
            }

            document.getElementById('drawerOwnerReply').value = data.owner_reply || '';
            document.getElementById('drawerRejectionReason').value = data.rejection_reason || '';
            toggleRejectionField();
        } else {
            actionSec.style.display = 'none';
            completedSec.style.display = 'block';
        }

        document.getElementById('complaintDrawerOverlay').classList.add('open');
        const drawer = document.getElementById('complaintDrawer');
        drawer.classList.add('open');
        drawer.setAttribute('aria-hidden', 'false');
    }

    function closeComplaintDrawer() {
        document.getElementById('complaintDrawerOverlay').classList.remove('open');
        const drawer = document.getElementById('complaintDrawer');
        drawer.classList.remove('open');
        drawer.setAttribute('aria-hidden', 'true');
    }

    function toggleRejectionField() {
        const statusSelect = document.getElementById('drawerStatusSelect');
        const group = document.getElementById('drawerRejectionGroup');
        const input = document.getElementById('drawerRejectionReason');
        if (!statusSelect || !group || !input) return;

        if (statusSelect.value === 'ditolak') {
            group.style.display = 'flex';
            input.required = true;
        } else {
            group.style.display = 'none';
            input.required = false;
        }
    }

    function requestConfirmSubmit() {
        const form = document.getElementById('drawerActionForm');
        if (!form.reportValidity()) {
            return;
        }
        const statusSelect = document.getElementById('drawerStatusSelect');
        const selectedLabel = statusSelect.options[statusSelect.selectedIndex].text;
        document.getElementById('confirmStatusPreview').textContent = selectedLabel;
        openModal('confirmActionModal');
    }

    function submitDrawerForm() {
        closeModal('confirmActionModal');
        document.getElementById('drawerActionForm').submit();
    }

    // =========================================================
    // MODALS (LIGHTBOX & CONFIRM)
    // =========================================================
    function openPhotoModal(url, title) {
        document.getElementById('photoLightboxImg').src = url;
        document.getElementById('photoLightboxExternal').href = url;
        document.getElementById('photoModalTitle').textContent = title ? 'Foto Bukti — ' + title : 'Foto Bukti Pengaduan';
        openModal('photoLightboxModal');
    }

    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('show');
        el.setAttribute('aria-hidden', 'false');
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('show');
        el.setAttribute('aria-hidden', 'true');
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) closeModal(overlay.id);
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeModal('confirmActionModal');
            closeModal('photoLightboxModal');
            closeComplaintDrawer();
        }
    });
</script>
</body>
</html>