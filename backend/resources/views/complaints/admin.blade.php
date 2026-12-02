<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Penyewa | ALIVARE</title>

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
            --success: #059669;
            --success-bg: #ecfdf5;
            --success-border: #a7f3d0;
            --warning: #b45309;
            --warning-bg: #fffbeb;
            --warning-border: #fde68a;
            --orange: #c2410c;
            --orange-bg: #fff7ed;
            --orange-border: #fed7aa;
            --purple: #6d28d9;
            --purple-bg: #f5f3ff;
            --purple-border: #ddd6fe;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
            --shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
            --shadow-drawer: -12px 0 36px -8px rgba(15, 23, 42, 0.18);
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
        button { cursor: pointer; }

        .app { display: flex; min-height: 100vh; }

        /* ====== SIDEBAR (IDENTIK DENGAN DASHBOARD ADMIN) ====== */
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
            border-radius: var(--radius-md);
            margin-bottom: 24px;
            width: 100%;
        }
        .brand img {
            height: 44px !important;
            width: auto !important;
            max-width: 100% !important;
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
            border-radius: var(--radius-md);
            color: #94a3b8;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .menu-item:hover { background: var(--navy-light); color: #ffffff; }
        .menu-item.active { background: var(--blue); color: #ffffff; font-weight: 600; }
        .menu-icon { width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .menu-icon svg { width: 18px; height: 18px; }

        /* ====== MAIN & TOPBAR ====== */
        .main { flex: 1; min-width: 0; display: flex; flex-direction: column; }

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

        .top-actions { display: flex; align-items: center; gap: 16px; }
        .icon-button {
            width: 38px; height: 38px; display: grid; place-items: center;
            border: 0; border-radius: 50%; background: transparent; color: var(--slate-500); transition: 0.2s;
        }
        .icon-button:hover { background: var(--slate-100); color: var(--navy); }
        .icon-button svg { width: 20px; height: 20px; }

        .avatar {
            width: 38px;
            height: 38px;
            border: 1.5px solid #bfdbfe;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 15px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(37, 99, 235, 0.12);
        }
        .avatar:hover { background: #bfdbfe; border-color: #93c5fd; color: #1e40af; }

        .account-menu { position: relative; }
        .account-dropdown {
            position: absolute; top: calc(100% + 8px); right: 0; width: 240px; padding: 8px;
            background: var(--card-bg); border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); z-index: 100;
        }
        .account-dropdown[hidden] { display: none; }
        .account-info { padding: 8px 12px; display: flex; flex-direction: column; text-align: left; }
        .account-info strong { font-size: 14px; color: var(--navy); }
        .account-info small { color: var(--slate-500); font-size: 12px; }
        .account-divider { height: 1px; background: var(--slate-200); margin: 6px 0; }
        .account-item {
            width: 100%; display: flex; align-items: center; gap: 10px; padding: 10px 12px;
            border: 0; border-radius: var(--radius-md); background: transparent;
            color: var(--slate-800); font-size: 13px; font-weight: 500; transition: 0.2s;
        }
        .account-item:hover { background: var(--slate-100); color: var(--blue); }
        .account-icon { color: var(--slate-500); display: flex; }
        .account-item:hover .account-icon { color: var(--blue); }
        .account-icon svg { width: 16px; height: 16px; }
        .account-logout { color: #ef4444; }
        .account-logout:hover { background: #fef2f2; color: #ef4444; }
        .account-logout .account-icon { color: #ef4444; }

        /* ====== CONTENT ====== */
        .content { max-width: 1480px; width: 100%; margin: 0 auto; padding: 28px 32px 40px; flex: 1; }

        /* Breadcrumb & Page Header */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--slate-500);
            margin-bottom: 10px;
        }
        .breadcrumb a:hover { color: var(--blue); }
        .breadcrumb span.current { color: var(--navy); font-weight: 600; }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .page-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 6px;
        }
        .page-heading h1 {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: var(--navy);
        }
        .header-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            background: var(--warning-bg);
            color: var(--warning);
            border: 1px solid var(--warning-border);
        }
        .header-pill-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .page-heading p { color: var(--slate-500); font-size: 14px; line-height: 1.5; }

        .header-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
        }
        .date-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            font-size: 12.5px;
            font-weight: 600;
            color: var(--slate-800);
            box-shadow: var(--shadow-xs);
        }
        .date-badge svg { width: 15px; height: 15px; color: var(--blue); }
        .meta-updated { font-size: 11.5px; color: var(--slate-500); }

        /* ====== ALERTS ====== */
        .alert {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-radius: var(--radius-lg);
            margin-bottom: 20px;
            font-size: 13.5px;
            line-height: 1.5;
            box-shadow: var(--shadow-xs);
        }
        .alert-body { display: flex; align-items: flex-start; gap: 10px; }
        .alert-body svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 2px; }
        .alert-success { background: var(--success-bg); color: #065f46; border: 1px solid var(--success-border); }
        .alert-error { background: var(--danger-bg); color: #991b1b; border: 1px solid var(--danger-border); }
        .alert-close { background: transparent; border: 0; color: inherit; opacity: 0.65; font-size: 18px; line-height: 1; padding: 0 4px; }
        .alert-close:hover { opacity: 1; }

        /* ====== 7 STAT CARDS ====== */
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
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
            border-color: var(--blue-border);
        }
        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }
        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--slate-500);
            line-height: 1.35;
        }
        .stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }
        .stat-icon svg { width: 18px; height: 18px; }
        .stat-icon.slate { background: var(--slate-100); color: var(--navy); border: 1px solid var(--slate-200); }
        .stat-icon.amber { background: var(--warning-bg); color: var(--warning); border: 1px solid var(--warning-border); }
        .stat-icon.blue { background: var(--blue-soft); color: var(--blue); border: 1px solid var(--blue-border); }
        .stat-icon.purple { background: var(--purple-bg); color: var(--purple); border: 1px solid var(--purple-border); }
        .stat-icon.orange { background: var(--orange-bg); color: var(--orange); border: 1px solid var(--orange-border); }
        .stat-icon.green { background: var(--success-bg); color: var(--success); border: 1px solid var(--success-border); }
        .stat-icon.red { background: var(--danger-bg); color: var(--danger); border: 1px solid var(--danger-border); }

        .stat-value {
            font-size: 26px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.02em;
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
        }
        .stat-note {
            margin-top: 6px;
            font-size: 11.5px;
            color: var(--slate-500);
        }

        /* ====== PANEL & TOOLBAR ====== */
        .panel {
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xs);
            overflow: hidden;
        }
        .panel-head {
            padding: 20px 24px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .panel-head h2 { font-size: 16.5px; font-weight: 700; color: var(--navy); margin-bottom: 3px; }
        .panel-head p { font-size: 12.5px; color: var(--slate-500); }
        .result-badge {
            padding: 5px 12px;
            background: var(--slate-100);
            color: var(--slate-700);
            border: 1px solid var(--slate-200);
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .toolbar {
            padding: 0 24px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .search-wrap { position: relative; flex: 1; min-width: 240px; }
        .search-wrap svg {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: var(--slate-400);
            pointer-events: none;
        }
        .search-input {
            width: 100%;
            height: 39px;
            padding: 0 14px 0 38px;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            background: var(--card-bg);
            color: var(--navy);
            font-size: 13px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .search-input:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }

        .filter-select {
            height: 39px;
            min-width: 160px;
            padding: 0 32px 0 12px;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            background-color: var(--card-bg);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='15' height='15' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            appearance: none;
            color: var(--navy);
            font-size: 13px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .filter-select:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }

        /* ====== TABLE ====== */
        .table-wrapper { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 1220px; }

        th {
            background: var(--slate-50);
            color: var(--slate-500);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            text-align: left;
            padding: 13px 16px;
            border-top: 1px solid var(--slate-200);
            border-bottom: 1px solid var(--slate-200);
            white-space: nowrap;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid var(--slate-200);
            vertical-align: middle;
            font-size: 13px;
            color: var(--navy);
        }
        tbody tr { transition: background-color 0.15s ease; }
        tbody tr:hover { background: #f8fafc; }
        tbody tr:last-child td { border-bottom: none; }

        .col-no { font-weight: 600; color: var(--slate-500); width: 48px; }

        .info-cell { max-width: 280px; }
        .complaint-title { font-weight: 700; color: var(--navy); margin-bottom: 4px; line-height: 1.4; }
        .complaint-excerpt {
            font-size: 12px;
            color: var(--slate-500);
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 6px;
        }
        .info-tags { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .category-tag {
            display: inline-flex;
            align-items: center;
            padding: 3px 8px;
            border-radius: 6px;
            background: var(--slate-100);
            color: var(--slate-700);
            font-size: 11px;
            font-weight: 600;
        }
        .photo-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 6px;
            background: var(--blue-soft);
            color: var(--blue);
            font-size: 11px;
            font-weight: 600;
            border: 0;
        }
        .photo-tag:hover { background: #dbeafe; }
        .photo-tag svg { width: 12px; height: 12px; }

        .tenant-cell { display: flex; align-items: center; gap: 10px; }
        .tenant-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--blue-soft);
            color: var(--blue);
            border: 1px solid var(--blue-border);
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .tenant-name { font-weight: 600; color: var(--navy); display: block; }
        .tenant-email { font-size: 11.5px; color: var(--slate-500); }

        .prop-name { font-weight: 600; color: var(--navy); display: block; margin-bottom: 3px; }
        .prop-meta { font-size: 12px; color: var(--slate-500); line-height: 1.45; }

        .date-cell { white-space: nowrap; }
        .date-main { font-weight: 600; color: var(--navy); display: block; }
        .date-time { font-size: 11.5px; color: var(--slate-500); }

        /* ====== BADGES (STATUS PENGADUAN & PENERUSAN TERPISAH) ====== */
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
        .badge::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

        /* Status Pengaduan */
        .badge-pending { background: var(--warning-bg); color: var(--warning); border: 1px solid var(--warning-border); }
        .badge-forwarded { background: var(--blue-soft); color: var(--blue); border: 1px solid var(--blue-border); }
        .badge-processing { background: var(--purple-bg); color: var(--purple); border: 1px solid var(--purple-border); }
        .badge-waiting { background: var(--orange-bg); color: var(--orange); border: 1px solid var(--orange-border); }
        .badge-completed { background: var(--success-bg); color: var(--success); border: 1px solid var(--success-border); }
        .badge-rejected { background: var(--danger-bg); color: var(--danger); border: 1px solid var(--danger-border); }

        /* Status Penerusan ke Pemilik */
        .forward-status-box { display: flex; flex-direction: column; align-items: flex-start; gap: 4px; }
        .forward-time { font-size: 11px; color: var(--slate-500); }
        .forward-note-preview {
            font-size: 11.5px;
            color: var(--slate-600);
            max-width: 190px;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* ====== BUTTONS ====== */
        .action-group { display: flex; align-items: center; gap: 8px; white-space: nowrap; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border-radius: var(--radius-md);
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.15s ease;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .btn svg { width: 14px; height: 14px; flex-shrink: 0; }
        .btn-primary { background: var(--blue); color: #ffffff; }
        .btn-primary:hover { background: var(--blue-hover); }
        .btn-secondary { background: #ffffff; color: var(--navy); border-color: var(--slate-200); }
        .btn-secondary:hover { background: var(--slate-100); border-color: var(--slate-300); }

        /* ====== EMPTY STATE & PAGINATION ====== */
        .empty-state { text-align: center; padding: 56px 20px; color: var(--slate-500); }
        .empty-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--blue);
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
        }
        .empty-icon svg { width: 24px; height: 24px; }
        .empty-state strong { display: block; color: var(--navy); margin-bottom: 6px; font-size: 15.5px; }
        .empty-state p { font-size: 13px; max-width: 400px; margin: 0 auto 16px; line-height: 1.5; }

        .pagination-wrapper { padding: 16px 24px; border-top: 1px solid var(--slate-200); background: #fcfdfd; }
        .pagination-wrapper nav { display: flex; justify-content: flex-end; }
        .pagination-wrapper svg { width: 18px; }
        .pagination-wrapper span, .pagination-wrapper a { font-size: 12px; }

        .footer {
            padding-top: 20px;
            color: var(--slate-500);
            font-size: 12px;
            text-align: center;
            border-top: 1px solid var(--slate-200);
            margin-top: 32px;
        }

        /* ====== SLIDE-OVER DETAIL DRAWER ====== */
        .drawer-overlay {
            position: fixed;
            inset: 0;
            z-index: 90;
            background: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(2px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }
        .drawer-overlay.open { opacity: 1; visibility: visible; pointer-events: auto; }

        .drawer-panel {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            z-index: 95;
            width: 100%;
            max-width: 600px;
            background: var(--card-bg);
            border-left: 1px solid var(--slate-200);
            box-shadow: var(--shadow-drawer);
            display: flex;
            flex-direction: column;
            transform: translateX(100%);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .drawer-panel.open { transform: translateX(0); }

        .drawer-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--slate-200);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }
        .drawer-header h3 { font-size: 17px; font-weight: 700; color: var(--navy); margin-bottom: 4px; }
        .drawer-header p { font-size: 12.5px; color: var(--slate-500); }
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
            flex-shrink: 0;
        }
        .drawer-close:hover { background: var(--slate-100); color: var(--navy); }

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
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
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
        .info-item strong { font-size: 13.5px; color: var(--navy); font-weight: 600; }

        .drawer-section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--slate-500);
            margin-bottom: 8px;
        }

        .desc-box {
            padding: 14px 16px;
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            line-height: 1.6;
            color: var(--slate-800);
            white-space: pre-line;
        }

        .drawer-photo-card {
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            overflow: hidden;
            background: var(--slate-50);
        }
        .drawer-photo-card img { display: block; width: 100%; max-height: 240px; object-fit: cover; cursor: zoom-in; }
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

        /* Timeline Riwayat Status */
        .timeline {
            list-style: none;
            padding-left: 18px;
            border-left: 2px solid var(--slate-200);
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .timeline-item { position: relative; }
        .timeline-item::before {
            content: "";
            position: absolute;
            left: -24px;
            top: 4px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--blue);
            border: 2px solid var(--card-bg);
            box-shadow: 0 0 0 2px var(--blue-border);
        }
        .timeline-item.done::before { background: var(--success); box-shadow: 0 0 0 2px var(--success-border); }
        .timeline-item.rejected::before { background: var(--danger); box-shadow: 0 0 0 2px var(--danger-border); }
        .timeline-title { font-size: 13px; font-weight: 600; color: var(--navy); }
        .timeline-time { font-size: 11.5px; color: var(--slate-500); margin-top: 2px; }
        .timeline-note {
            margin-top: 6px;
            padding: 10px 12px;
            border-radius: 8px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--navy);
            font-size: 12.5px;
            line-height: 1.5;
        }
        .timeline-note.owner { background: var(--purple-bg); border-color: var(--purple-border); }
        .timeline-note.rejected { background: var(--danger-bg); border-color: var(--danger-border); color: #991b1b; }

        /* Action Forward Box inside Drawer */
        .forward-box {
            padding: 18px;
            border: 1px solid var(--blue-border);
            border-radius: var(--radius-lg);
            background: #fafcff;
        }
        .forward-box label { display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px; }
        .forward-box textarea {
            width: 100%;
            min-height: 90px;
            resize: vertical;
            padding: 10px 12px;
            border: 1px solid var(--slate-300);
            border-radius: var(--radius-md);
            font-size: 13px;
            background: #ffffff;
            outline: none;
            margin-bottom: 12px;
        }
        .forward-box textarea:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }

        .status-info-banner {
            padding: 14px 16px;
            border-radius: var(--radius-md);
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: #1e40af;
            font-size: 13px;
            line-height: 1.5;
        }
        .status-info-banner.done { background: var(--success-bg); border-color: var(--success-border); color: #065f46; }
        .status-info-banner.rejected { background: var(--danger-bg); border-color: var(--danger-border); color: #991b1b; }

        /* ====== MODALS (KONFIRMASI PENERUSAN & LIGHTBOX) ====== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 120;
            background: rgba(15, 23, 42, 0.58);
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
        .modal-overlay.show { opacity: 1; visibility: visible; pointer-events: auto; }

        .modal-box {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            border-radius: var(--radius-xl);
            border: 1px solid var(--slate-200);
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
            overflow: hidden;
        }
        .modal-box.lightbox { max-width: 680px; }

        .modal-head {
            padding: 18px 22px;
            border-bottom: 1px solid var(--slate-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-head h3 { font-size: 16px; font-weight: 700; color: var(--navy); }

        .modal-body { padding: 20px 22px; font-size: 13.5px; color: var(--slate-600); line-height: 1.6; }
        .modal-summary-box {
            padding: 12px 14px;
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            margin-bottom: 14px;
            font-size: 13px;
            color: var(--navy);
        }
        .modal-foot {
            padding: 14px 22px;
            background: var(--slate-50);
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
        .lightbox-canvas img { max-width: 100%; max-height: 60vh; border-radius: 6px; object-fit: contain; }

        /* ====== RESPONSIVE ====== */
        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 900px) {
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 768px) {
            .app { flex-direction: column; }
            .sidebar { width: 100%; padding: 16px; }
            .topbar { padding: 0 16px; }
            .content { padding: 20px 16px 40px; }
            .header-meta { align-items: flex-start; }
            .stats-grid { grid-template-columns: 1fr; }
            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
@php
    $collection = $complaints->getCollection();
    $totalAll = $stats['total'] ?? $complaints->total();
    $unforwardedCount = $stats['unforwarded'] ?? $collection->filter(fn($c) => is_null($c->forwarded_at) && !in_array($c->status, ['selesai', 'ditolak']))->count();
    $forwardedCount = $stats['forwarded'] ?? $collection->filter(fn($c) => !is_null($c->forwarded_at))->count();
    $processingCount = $stats['processing'] ?? $collection->where('status', 'diproses')->count();
    $waitingCount = $stats['waiting'] ?? $collection->where('status', 'menunggu_konfirmasi')->count();
    $completedCount = $stats['completed'] ?? $collection->where('status', 'selesai')->count();
    $rejectedCount = $stats['rejected'] ?? $collection->where('status', 'ditolak')->count();

    $statusLabels = [
        'pending' => 'Menunggu',
        'diproses' => 'Diproses',
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    $statusClasses = [
        'pending' => 'badge-pending',
        'diproses' => 'badge-processing',
        'menunggu_konfirmasi' => 'badge-waiting',
        'selesai' => 'badge-completed',
        'ditolak' => 'badge-rejected',
    ];

    $categories = $collection->pluck('category')->filter()->unique()->values();
    $propertiesList = $collection->map(fn($c) => $c->room?->property?->name ?? $c->room?->property?->nama_properti)->filter()->unique()->values();
@endphp

<div class="app">

    {{-- SIDEBAR ADMIN ALIVARE --}}
    <aside class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/alivare-logo.png') }}" alt="Logo Alivare">
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('dashboard.admin') }}"
           class="menu-item {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"/>
                    <rect x="14" y="3" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/>
                    <rect x="3" y="14" width="7" height="7"/>
                </svg>
            </span>
            <span>Dashboard</span>
        </a>

        <div class="menu-label">MONITORING</div>

        <a href="{{ route('admin.users') }}"
           class="menu-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </span>
            <span>Ringkasan Pengguna</span>
        </a>

        <a href="{{ route('admin.monitoring') }}"
           class="menu-item {{ request()->routeIs('admin.monitoring*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21V7l9-4 9 4v14"/>
                    <path d="M7 21v-4h4v4M7 9h2m6 0h2m-10 4h2m6 0h2"/>
                </svg>
            </span>
            <span>Monitoring Data</span>
        </a>

        <a href="{{ route('admin.announcements') }}"
           class="menu-item {{ request()->routeIs('admin.announcements*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 11v2a1 1 0 0 0 1 1h2l11 5V5L6 10H4a1 1 0 0 0-1 1z"/>
                    <path d="M6 14l2 6h4l-3-7"/>
                    <path d="M20 9a4 4 0 0 1 0 6"/>
                </svg>
            </span>
            <span>Pengumuman</span>
        </a>

         <a href="{{ route('admin.reimbursements.index') }}"
   class="menu-item {{ request()->routeIs('admin.reimbursements.*') ? 'active' : '' }}">
    <span class="menu-icon">
        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="16" rx="2"/>
            <path d="M7 9h10M7 13h6M7 17h4"/>
        </svg>
    </span>
    <span>Reimbursement</span>
</a>

        <a href="{{ route('admin.complaints.index') }}"
           class="menu-item {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a4 4 0 0 1-4 4H7l-4 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/>
                    <path d="M8 10h8M8 14h5"/>
                </svg>
            </span>
            <span>Pengaduan</span>
        </a>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="main">

        {{-- TOPBAR ADMIN --}}
        <header class="topbar">
            <div class="top-actions">
                <a href="{{ route('admin.announcements') }}" class="icon-button" aria-label="Notifikasi" title="Pengumuman">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                </a>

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
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                        <polyline points="16 17 21 12 16 7"/>
                                        <line x1="21" y1="12" x2="9" y2="12"/>
                                    </svg>
                                </span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <section class="content">

            {{-- BREADCRUMB & PAGE HEADING --}}
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('dashboard.admin') }}">Dashboard</a>
                <span>/</span>
                <span class="current">Pengaduan</span>
            </nav>

            <div class="page-heading">
                <div>
                    <div class="page-title-row">
                        <h1>Pengaduan Penyewa</h1>
                        @if($unforwardedCount > 0)
                            <span class="header-pill">
                                <span class="header-pill-dot"></span>
                                {{ $unforwardedCount }} menunggu tindakan Admin
                            </span>
                        @endif
                    </div>
                    <p>Periksa laporan keluhan penyewa, tambahkan catatan verifikasi, teruskan ke Pemilik Properti, dan pantau progres hingga selesai.</p>
                </div>

                <div class="header-meta">
                    <div class="date-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        <span>{{ now()->translatedFormat('d F Y') }}</span>
                    </div>
                    <span class="meta-updated">Pembaruan terakhir: {{ now()->format('H:i') }} WIB</span>
                </div>
            </div>

            {{-- ALERTS --}}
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

            @if(session('error'))
                <div class="alert alert-error" role="alert">
                    <div class="alert-body">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <div>{{ session('error') }}</div>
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
                        <div>{{ $errors->first() }}</div>
                    </div>
                    <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
                </div>
            @endif

            {{-- 7 KARTU STATISTIK PENGADUAN --}}
            <section class="stats-grid">
                <article class="stat-card" onclick="applyQuickFilter('all')">
                    <div class="stat-top">
                        <span class="stat-label">Total Pengaduan</span>
                        <div class="stat-icon slate">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a4 4 0 0 1-4 4H7l-4 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ number_format($totalAll, 0, ',', '.') }}</div>
                    <div class="stat-note">Seluruh laporan masuk sistem</div>
                </article>

                <article class="stat-card" onclick="applyQuickFilter('unforwarded')">
                    <div class="stat-top">
                        <span class="stat-label">Menunggu Tindakan Admin</span>
                        <div class="stat-icon amber">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ number_format($unforwardedCount, 0, ',', '.') }}</div>
                    <div class="stat-note">Belum diteruskan ke Pemilik</div>
                </article>

                <article class="stat-card" onclick="applyQuickFilter('forwarded')">
                    <div class="stat-top">
                        <span class="stat-label">Sudah Diteruskan ke Pemilik</span>
                        <div class="stat-icon blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"/>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ number_format($forwardedCount, 0, ',', '.') }}</div>
                    <div class="stat-note">Telah dikirim ke Pemilik Properti</div>
                </article>

                <article class="stat-card" onclick="applyQuickFilter('diproses')">
                    <div class="stat-top">
                        <span class="stat-label">Sedang Diproses</span>
                        <div class="stat-icon purple">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ number_format($processingCount, 0, ',', '.') }}</div>
                    <div class="stat-note">Dalam tahap perbaikan Pemilik</div>
                </article>

                <article class="stat-card" onclick="applyQuickFilter('menunggu_konfirmasi')">
                    <div class="stat-top">
                        <span class="stat-label">Menunggu Konfirmasi Penyewa</span>
                        <div class="stat-icon orange">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ number_format($waitingCount, 0, ',', '.') }}</div>
                    <div class="stat-note">Menunggu verifikasi penyewa</div>
                </article>

                <article class="stat-card" onclick="applyQuickFilter('selesai')">
                    <div class="stat-top">
                        <span class="stat-label">Selesai</span>
                        <div class="stat-icon green">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <polyline points="22 4 12 14.01 9 11.01"/>
                            </svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ number_format($completedCount, 0, ',', '.') }}</div>
                    <div class="stat-note">Telah dikonfirmasi selesai</div>
                </article>

                <article class="stat-card" onclick="applyQuickFilter('ditolak')">
                    <div class="stat-top">
                        <span class="stat-label">Ditolak</span>
                        <div class="stat-icon red">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="15" y1="9" x2="9" y2="15"/>
                                <line x1="9" y1="9" x2="15" y2="15"/>
                            </svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ number_format($rejectedCount, 0, ',', '.') }}</div>
                    <div class="stat-note">Laporan tidak dapat diproses</div>
                </article>
            </section>

            {{-- PANEL DAFTAR PENGADUAN --}}
            <section class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Daftar Pengaduan</h2>
                        <p>Pantau seluruh pengaduan penyewa, status penanganan, serta penerusan kepada Pemilik Properti.</p>
                    </div>
                    <span class="result-badge" id="visibleCountBadge">{{ $complaints->count() }} dari {{ $complaints->total() }} pengaduan</span>
                </div>

                @if($complaints->count() > 0)
                    <div class="toolbar">
                        <div class="search-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"/>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <input type="search" id="searchInput" class="search-input" placeholder="Cari judul, deskripsi, nama penyewa, kamar, atau properti...">
                        </div>

                        <select id="statusFilter" class="filter-select" aria-label="Filter Status">
                            <option value="">Semua Status</option>
                            <option value="unforwarded">Menunggu Tindakan Admin</option>
                            <option value="forwarded">Sudah Diteruskan</option>
                            <option value="pending">Status: Menunggu</option>
                            <option value="diproses">Status: Diproses</option>
                            <option value="menunggu_konfirmasi">Status: Menunggu Konfirmasi</option>
                            <option value="selesai">Status: Selesai</option>
                            <option value="ditolak">Status: Ditolak</option>
                        </select>

                        <select id="categoryFilter" class="filter-select" aria-label="Filter Kategori">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ strtolower($category) }}">{{ ucfirst($category) }}</option>
                            @endforeach
                        </select>

                        <select id="propertyFilter" class="filter-select" aria-label="Filter Properti">
                            <option value="">Semua Properti</option>
                            @foreach($propertiesList as $prop)
                                <option value="{{ strtolower($prop) }}">{{ $prop }}</option>
                            @endforeach
                        </select>

                        <select id="sortDateSelect" class="filter-select" aria-label="Urutkan Tanggal">
                            <option value="newest">Terbaru Lebih Dulu</option>
                            <option value="oldest">Terlama Lebih Dulu</option>
                        </select>
                    </div>
                @endif

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Informasi Pengaduan</th>
                                <th>Penyewa</th>
                                <th>Properti / Kamar</th>
                                <th>Tanggal Pengaduan</th>
                                <th>Status Pengaduan</th>
                                <th>Status Penerusan ke Pemilik</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="complaintsTableBody">
                        @forelse($complaints as $complaint)
                            @php
                                $tenantName = $complaint->tenant->name ?? $complaint->tenant->user->name ?? 'Penyewa';
                                $tenantEmail = $complaint->tenant->email ?? $complaint->tenant->user->email ?? '-';
                                $propertyName = $complaint->room->property->name ?? $complaint->room->property->nama_properti ?? '-';
                                $roomNumber = $complaint->room->room_number ?? $complaint->room->name ?? $complaint->room->nama_kamar ?? '-';
                                $ownerName = $complaint->room->property->user->name ?? '-';
                                $photoUrl = $complaint->photo_path ? asset('storage/' . $complaint->photo_path) : '';
                                $statusLabel = $statusLabels[$complaint->status] ?? ucfirst($complaint->status);
                                $statusClass = $statusClasses[$complaint->status] ?? 'badge-pending';
                                $isForwarded = !is_null($complaint->forwarded_at);
                                $canForward = !$isForwarded && !in_array($complaint->status, ['selesai', 'ditolak'], true);

                                $detailPayload = [
                                    'id' => $complaint->id,
                                    'forward_url' => route('admin.complaints.forward', $complaint),
                                    'can_forward' => $canForward,
                                    'is_forwarded' => $isForwarded,
                                    'title' => $complaint->title,
                                    'category' => ucfirst($complaint->category ?? 'Umum'),
                                    'description' => $complaint->description,
                                    'photo_url' => $photoUrl,
                                    'tenant_name' => $tenantName,
                                    'tenant_email' => $tenantEmail,
                                    'property_name' => $propertyName,
                                    'room_number' => $roomNumber,
                                    'owner_name' => $ownerName,
                                    'created_at' => $complaint->created_at?->translatedFormat('d F Y, H:i') . ' WIB',
                                    'status' => $complaint->status,
                                    'status_label' => $statusLabel,
                                    'status_class' => $statusClass,
                                    'admin_note' => $complaint->admin_note ?? '',
                                    'forwarded_at' => $complaint->forwarded_at?->translatedFormat('d F Y, H:i') . ' WIB',
                                    'owner_reply' => $complaint->owner_reply ?? '',
                                    'owner_replied_at' => $complaint->owner_replied_at?->translatedFormat('d F Y, H:i') . ' WIB',
                                    'rejection_reason' => $complaint->rejection_reason ?? '',
                                    'tenant_confirmed_at' => $complaint->tenant_confirmed_at?->translatedFormat('d F Y, H:i') . ' WIB',
                                ];
                            @endphp

                            <tr
                                data-search="{{ strtolower($complaint->title . ' ' . $complaint->description . ' ' . $tenantName . ' ' . $tenantEmail . ' ' . $propertyName . ' ' . $roomNumber . ' ' . $ownerName) }}"
                                data-status="{{ $complaint->status }}"
                                data-forwarded="{{ $isForwarded ? '1' : '0' }}"
                                data-can-forward="{{ $canForward ? '1' : '0' }}"
                                data-category="{{ strtolower($complaint->category ?? '') }}"
                                data-property="{{ strtolower($propertyName) }}"
                                data-timestamp="{{ $complaint->created_at?->timestamp ?? 0 }}"
                            >
                                {{-- 1. NOMOR --}}
                                <td class="col-no">
                                    {{ $complaints->firstItem() + $loop->index }}
                                </td>

                                {{-- 2. INFORMASI PENGADUAN --}}
                                <td>
                                    <div class="info-cell">
                                        <div class="complaint-title">{{ $complaint->title }}</div>
                                        <div class="complaint-excerpt">{{ $complaint->description }}</div>
                                        <div class="info-tags">
                                            <span class="category-tag">{{ ucfirst($complaint->category ?? 'Umum') }}</span>
                                            @if($photoUrl)
                                                <button type="button" class="photo-tag" onclick="openPhotoModal('{{ $photoUrl }}', @js($complaint->title))">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                                        <polyline points="21 15 16 10 5 21"/>
                                                    </svg>
                                                    <span>Foto Bukti</span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- 3. PENYEWA --}}
                                <td>
                                    <div class="tenant-cell">
                                        <span class="tenant-avatar">{{ strtoupper(substr($tenantName, 0, 1)) }}</span>
                                        <div>
                                            <span class="tenant-name">{{ $tenantName }}</span>
                                            <span class="tenant-email">{{ $tenantEmail }}</span>
                                        </div>
                                    </div>
                                </td>

                                {{-- 4. PROPERTI / KAMAR --}}
                                <td>
                                    <span class="prop-name">{{ $propertyName }}</span>
                                    <div class="prop-meta">
                                        Kamar: <strong>{{ $roomNumber }}</strong><br>
                                        Pemilik: {{ $ownerName }}
                                    </div>
                                </td>

                                {{-- 5. TANGGAL PENGADUAN --}}
                                <td>
                                    <div class="date-cell">
                                        <span class="date-main">{{ $complaint->created_at?->format('d/m/Y') ?? '-' }}</span>
                                        <span class="date-time">{{ $complaint->created_at?->format('H:i') ?? '' }} WIB</span>
                                    </div>
                                </td>

                                {{-- 6. STATUS PENGADUAN --}}
                                <td>
                                    <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                </td>

                                {{-- 7. STATUS PENERUSAN KE PEMILIK --}}
                                <td>
                                    <div class="forward-status-box">
                                        @if($isForwarded)
                                            <span class="badge badge-forwarded">Sudah Diteruskan</span>
                                            <span class="forward-time">{{ $complaint->forwarded_at->format('d/m/Y H:i') }} WIB</span>
                                            @if($complaint->admin_note)
                                                <span class="forward-note-preview" title="{{ $complaint->admin_note }}">
                                                    Catatan: {{ $complaint->admin_note }}
                                                </span>
                                            @endif
                                        @elseif(in_array($complaint->status, ['selesai', 'ditolak'], true))
                                            <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                        @else
                                            <span class="badge badge-pending">Belum Diteruskan</span>
                                            <span class="forward-time">Menunggu verifikasi Admin</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- 8. AKSI --}}
                                <td>
                                    <div class="action-group">
                                        <button type="button" class="btn btn-secondary" onclick='openDetailDrawer(@json($detailPayload))'>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            <span>Lihat Detail</span>
                                        </button>

                                        @if($canForward)
                                            <button type="button" class="btn btn-primary" onclick='openDetailDrawer(@json($detailPayload), true)'>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <line x1="22" y1="2" x2="11" y2="13"/>
                                                    <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                                                </svg>
                                                <span>Teruskan</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15a4 4 0 0 1-4 4H7l-4 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/>
                                            </svg>
                                        </div>
                                        <strong>Belum Ada Pengaduan</strong>
                                        <p>Saat ini belum terdapat pengaduan yang disampaikan oleh Penyewa.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- EMPTY STATE HASIL FILTER --}}
                <div id="filterEmptyState" class="empty-state" style="display: none;">
                    <div class="empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </div>
                    <strong>Pengaduan Tidak Ditemukan</strong>
                    <p>Tidak ada pengaduan yang sesuai dengan kata kunci pencarian atau filter yang dipilih.</p>
                    <button type="button" class="btn btn-secondary" onclick="resetFilters()">Reset Filter</button>
                </div>

                {{-- PAGINATION --}}
                @if($complaints->hasPages())
                    <div class="pagination-wrapper">
                        {{ $complaints->links() }}
                    </div>
                @endif
            </section>

            <footer class="footer">
                ALIVARE &copy; {{ now()->year }} — Panel Administrasi
            </footer>
        </section>
    </main>
</div>

{{-- =========================================================
     SLIDE-OVER DRAWER DETAIL PENGADUAN & PENERUSAN KE PEMILIK
     ========================================================= --}}
<div class="drawer-overlay" id="detailDrawerOverlay" onclick="closeDetailDrawer()"></div>

<aside class="drawer-panel" id="detailDrawer" aria-hidden="true">
    <div class="drawer-header">
        <div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
                <h3 id="drawerTitle">Detail Pengaduan</h3>
                <span id="drawerStatusBadge" class="badge badge-pending">Menunggu</span>
            </div>
            <p id="drawerSubmittedAt">-</p>
        </div>
        <button type="button" class="drawer-close" onclick="closeDetailDrawer()" aria-label="Tutup">&times;</button>
    </div>

    <div class="drawer-body">
        {{-- Ringkasan Informasi --}}
        <div class="info-grid">
            <div class="info-item">
                <span>Nama Penyewa</span>
                <strong id="drawerTenant">-</strong>
            </div>
            <div class="info-item">
                <span>Properti &amp; Nomor Kamar</span>
                <strong id="drawerPropertyRoom">-</strong>
            </div>
            <div class="info-item">
                <span>Pemilik Properti</span>
                <strong id="drawerOwner">-</strong>
            </div>
            <div class="info-item">
                <span>Kategori Pengaduan</span>
                <strong id="drawerCategory">-</strong>
            </div>
            <div class="info-item">
                <span>Status Pengaduan</span>
                <strong id="drawerStatusText">-</strong>
            </div>
            <div class="info-item">
                <span>Status Penerusan</span>
                <strong id="drawerForwardText">-</strong>
            </div>
        </div>

        {{-- Deskripsi Lengkap --}}
        <div>
            <h4 class="drawer-section-title">Deskripsi Lengkap Pengaduan</h4>
            <div class="desc-box" id="drawerDescription">-</div>
        </div>

        {{-- Foto Bukti --}}
        <div id="drawerPhotoSection" style="display: none;">
            <h4 class="drawer-section-title">Foto Bukti</h4>
            <div class="drawer-photo-card">
                <img id="drawerPhotoImg" src="" alt="Foto bukti pengaduan" onclick="openPhotoModal(this.src, document.getElementById('drawerTitle').textContent)">
                <div class="drawer-photo-bar">
                    <span>Klik foto untuk memperbesar</span>
                    <a id="drawerPhotoLink" href="#" target="_blank" rel="noopener" style="color: var(--blue); font-weight: 600;">Buka ukuran penuh</a>
                </div>
            </div>
        </div>

        {{-- Catatan Admin & Tanggapan Pemilik --}}
        <div id="drawerNotesSection" style="display: none;">
            <h4 class="drawer-section-title">Catatan Admin &amp; Tanggapan Pemilik</h4>
            <div style="display:flex; flex-direction:column; gap:10px;">
                <div id="drawerAdminNoteCard" class="timeline-note" style="display: none; margin-top:0;">
                    <strong>Catatan Admin:</strong>
                    <div id="drawerAdminNoteText" style="margin-top:4px; white-space:pre-line;"></div>
                </div>
                <div id="drawerOwnerReplyCard" class="timeline-note owner" style="display: none; margin-top:0;">
                    <strong>Tanggapan Pemilik Properti:</strong>
                    <div id="drawerOwnerReplyText" style="margin-top:4px; white-space:pre-line;"></div>
                </div>
                <div id="drawerRejectionCard" class="timeline-note rejected" style="display: none; margin-top:0;">
                    <strong>Alasan Penolakan:</strong>
                    <div id="drawerRejectionText" style="margin-top:4px; white-space:pre-line;"></div>
                </div>
            </div>
        </div>

        {{-- Riwayat Perubahan Status --}}
        <div>
            <h4 class="drawer-section-title">Riwayat Perubahan Status</h4>
            <ul class="timeline" id="drawerTimeline"></ul>
        </div>

        {{-- Form Penerusan Pengaduan kepada Pemilik --}}
        <div id="drawerForwardFormSection" style="display: none;">
            <h4 class="drawer-section-title">Tindakan Admin — Teruskan ke Pemilik</h4>
            <div class="forward-box">
                <form id="drawerForwardForm" method="POST" action="">
                    @csrf
                    @method('PATCH')

                    <label for="drawerAdminNoteInput">Catatan Admin untuk Pemilik Properti (Opsional)</label>
                    <textarea
                        id="drawerAdminNoteInput"
                        name="admin_note"
                        maxlength="2000"
                        placeholder="Tambahkan hasil verifikasi awal atau arahan penanganan untuk Pemilik Properti..."
                    >{{ old('admin_note') }}</textarea>

                    <div style="display:flex; justify-content:flex-end; gap:10px;">
                        <button type="button" class="btn btn-secondary" onclick="closeDetailDrawer()">Tutup</button>
                        <button type="button" class="btn btn-primary" onclick="openForwardConfirmModal()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"/>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                            <span>Teruskan ke Pemilik</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Banner Status jika sudah diteruskan / selesai / ditolak --}}
        <div id="drawerStatusBanner" class="status-info-banner" style="display: none;"></div>
    </div>
</aside>

{{-- =========================================================
     MODAL KONFIRMASI PENERUSAN PENGADUAN
     ========================================================= --}}
<div id="forwardModal" class="modal-overlay" aria-hidden="true">
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="forwardModalTitle">
        <div class="modal-head">
            <h3 id="forwardModalTitle">Konfirmasi Penerusan Pengaduan</h3>
            <button type="button" class="drawer-close" onclick="closeModal('forwardModal')" aria-label="Tutup">&times;</button>
        </div>

        <div class="modal-body">
            <div class="modal-summary-box">
                <div style="font-size:11.5px; color:var(--slate-500); margin-bottom:2px;">Pengaduan yang akan diteruskan:</div>
                <strong id="confirmComplaintTitle">-</strong>
                <div style="font-size:12px; color:var(--slate-600); margin-top:4px;">
                    Tujuan Pemilik: <strong id="confirmOwnerName">-</strong>
                </div>
            </div>

            <p>
                Apakah Anda yakin ingin meneruskan pengaduan ini kepada Pemilik Properti? Setelah diteruskan, Pemilik dapat melihat detail pengaduan, catatan Admin, serta menindaklanjuti laporan penyewa.
            </p>
        </div>

        <div class="modal-foot">
            <button type="button" id="cancelForward" class="btn btn-secondary" onclick="closeModal('forwardModal')">Batal</button>
            <button type="button" id="confirmForward" class="btn btn-primary" onclick="submitForwardForm()">Ya, Teruskan Sekarang</button>
        </div>
    </div>
</div>

{{-- =========================================================
     MODAL LIGHTBOX FOTO BUKTI
     ========================================================= --}}
<div id="photoLightboxModal" class="modal-overlay" aria-hidden="true">
    <div class="modal-box lightbox" role="dialog" aria-modal="true" aria-labelledby="photoModalTitle">
        <div class="modal-head">
            <h3 id="photoModalTitle">Foto Bukti Pengaduan</h3>
            <button type="button" class="drawer-close" onclick="closeModal('photoLightboxModal')" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body">
            <div class="lightbox-canvas">
                <img id="photoLightboxImg" src="" alt="Foto bukti pengaduan">
            </div>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn btn-secondary" onclick="closeModal('photoLightboxModal')">Tutup</button>
            <a id="photoLightboxExternal" href="#" target="_blank" rel="noopener" class="btn btn-primary">Buka Tab Baru</a>
        </div>
    </div>
</div>

<script>
    let activeComplaintPayload = null;

    // Dropdown Menu Profil Admin
    const accBtn = document.getElementById('accountMenuButton');
    const accDrop = document.getElementById('accountDropdown');
    if (accBtn && accDrop) {
        accBtn.addEventListener('click', function (event) {
            event.stopPropagation();
            accDrop.hidden = !accDrop.hidden;
            accBtn.setAttribute('aria-expanded', !accDrop.hidden);
        });
        accDrop.addEventListener('click', function (event) {
            event.stopPropagation();
        });
        document.addEventListener('click', function () {
            accDrop.hidden = true;
            accBtn.setAttribute('aria-expanded', 'false');
        });
    }

    // Filter, Search & Sorting Tabel
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const categoryFilter = document.getElementById('categoryFilter');
    const propertyFilter = document.getElementById('propertyFilter');
    const sortDateSelect = document.getElementById('sortDateSelect');
    const tbody = document.getElementById('complaintsTableBody');
    const visibleBadge = document.getElementById('visibleCountBadge');
    const filterEmptyState = document.getElementById('filterEmptyState');
    const totalRecords = {{ (int) $complaints->total() }};

    function filterAndSortTable() {
        if (!tbody) return;
        const query = (searchInput?.value || '').trim().toLowerCase();
        const statusVal = statusFilter?.value || '';
        const catVal = categoryFilter?.value || '';
        const propVal = propertyFilter?.value || '';
        const sortVal = sortDateSelect?.value || 'newest';

        const rows = Array.from(tbody.querySelectorAll('tr[data-search]'));
        if (rows.length === 0) return;

        rows.sort(function (a, b) {
            const ta = parseInt(a.dataset.timestamp || '0', 10);
            const tb = parseInt(b.dataset.timestamp || '0', 10);
            return sortVal === 'oldest' ? ta - tb : tb - ta;
        });

        let visible = 0;
        rows.forEach(function (row) {
            tbody.appendChild(row);

            const matchSearch = !query || row.dataset.search.includes(query);
            const matchCat = !catVal || row.dataset.category === catVal;
            const matchProp = !propVal || row.dataset.property === propVal;

            let matchStatus = true;
            if (statusVal === 'unforwarded') {
                matchStatus = row.dataset.canForward === '1';
            } else if (statusVal === 'forwarded') {
                matchStatus = row.dataset.forwarded === '1';
            } else if (statusVal) {
                matchStatus = row.dataset.status === statusVal;
            }

            const show = matchSearch && matchCat && matchProp && matchStatus;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (visibleBadge) {
            visibleBadge.textContent = visible + ' dari ' + totalRecords + ' pengaduan';
        }
        if (filterEmptyState) {
            filterEmptyState.style.display = visible === 0 ? 'block' : 'none';
        }
    }

    function applyQuickFilter(type) {
        if (!statusFilter) return;
        statusFilter.value = type === 'all' ? '' : type;
        filterAndSortTable();
    }

    function resetFilters() {
        if (searchInput) searchInput.value = '';
        if (statusFilter) statusFilter.value = '';
        if (categoryFilter) categoryFilter.value = '';
        if (propertyFilter) propertyFilter.value = '';
        if (sortDateSelect) sortDateSelect.value = 'newest';
        filterAndSortTable();
    }

    searchInput?.addEventListener('input', filterAndSortTable);
    statusFilter?.addEventListener('change', filterAndSortTable);
    categoryFilter?.addEventListener('change', filterAndSortTable);
    propertyFilter?.addEventListener('change', filterAndSortTable);
    sortDateSelect?.addEventListener('change', filterAndSortTable);

    // Slide-Over Detail Drawer
    function openDetailDrawer(data, focusForward = false) {
        activeComplaintPayload = data;

        document.getElementById('drawerTitle').textContent = data.title || 'Detail Pengaduan';
        document.getElementById('drawerSubmittedAt').textContent = 'Diajukan pada ' + (data.created_at || '-');
        document.getElementById('drawerTenant').textContent = (data.tenant_name || '-') + ' (' + (data.tenant_email || '-') + ')';
        document.getElementById('drawerPropertyRoom').textContent = (data.property_name || '-') + ' • Kamar ' + (data.room_number || '-');
        document.getElementById('drawerOwner').textContent = data.owner_name || '-';
        document.getElementById('drawerCategory').textContent = data.category || '-';
        document.getElementById('drawerStatusText').textContent = data.status_label || '-';
        document.getElementById('drawerForwardText').textContent = data.is_forwarded
            ? 'Sudah Diteruskan (' + data.forwarded_at + ')'
            : (['selesai', 'ditolak'].includes(data.status) ? data.status_label : 'Belum Diteruskan');
        document.getElementById('drawerDescription').textContent = data.description || '-';

        const statusBadge = document.getElementById('drawerStatusBadge');
        statusBadge.className = 'badge ' + (data.status_class || 'badge-pending');
        statusBadge.textContent = data.status_label || 'Menunggu';

        // Foto bukti
        const photoSec = document.getElementById('drawerPhotoSection');
        if (data.photo_url) {
            document.getElementById('drawerPhotoImg').src = data.photo_url;
            document.getElementById('drawerPhotoLink').href = data.photo_url;
            photoSec.style.display = 'block';
        } else {
            photoSec.style.display = 'none';
        }

        // Catatan Admin & Tanggapan Pemilik
        const notesSec = document.getElementById('drawerNotesSection');
        const adminNoteCard = document.getElementById('drawerAdminNoteCard');
        const ownerReplyCard = document.getElementById('drawerOwnerReplyCard');
        const rejectionCard = document.getElementById('drawerRejectionCard');

        adminNoteCard.style.display = data.admin_note ? 'block' : 'none';
        if (data.admin_note) document.getElementById('drawerAdminNoteText').textContent = data.admin_note;

        ownerReplyCard.style.display = data.owner_reply ? 'block' : 'none';
        if (data.owner_reply) document.getElementById('drawerOwnerReplyText').textContent = data.owner_reply;

        rejectionCard.style.display = data.rejection_reason ? 'block' : 'none';
        if (data.rejection_reason) document.getElementById('drawerRejectionText').textContent = data.rejection_reason;

        notesSec.style.display = (data.admin_note || data.owner_reply || data.rejection_reason) ? 'block' : 'none';

        // Riwayat Perubahan Status
        const timeline = document.getElementById('drawerTimeline');
        timeline.innerHTML = '';

        const stepCreated = document.createElement('li');
        stepCreated.className = 'timeline-item';
        stepCreated.innerHTML =
            '<div class="timeline-title">Pengaduan dibuat oleh Penyewa (' + escapeHtml(data.tenant_name) + ')</div>' +
            '<div class="timeline-time">' + escapeHtml(data.created_at) + '</div>';
        timeline.appendChild(stepCreated);

        if (data.is_forwarded) {
            const stepForwarded = document.createElement('li');
            stepForwarded.className = 'timeline-item';
            stepForwarded.innerHTML =
                '<div class="timeline-title">Diteruskan oleh Admin kepada Pemilik (' + escapeHtml(data.owner_name) + ')</div>' +
                '<div class="timeline-time">' + escapeHtml(data.forwarded_at) + '</div>';
            timeline.appendChild(stepForwarded);
        }

        if (data.owner_reply) {
            const stepOwner = document.createElement('li');
            stepOwner.className = 'timeline-item' + (data.status === 'ditolak' ? ' rejected' : '');
            stepOwner.innerHTML =
                '<div class="timeline-title">Pemilik Properti memperbarui status ke "' + escapeHtml(data.status_label) + '"</div>' +
                '<div class="timeline-time">' + escapeHtml(data.owner_replied_at || 'Diperbarui oleh Pemilik') + '</div>';
            timeline.appendChild(stepOwner);
        }

        if (data.status === 'selesai') {
            const stepDone = document.createElement('li');
            stepDone.className = 'timeline-item done';
            stepDone.innerHTML =
                '<div class="timeline-title">Penyewa mengonfirmasi pengaduan telah selesai</div>' +
                '<div class="timeline-time">' + escapeHtml(data.tenant_confirmed_at || 'Status Selesai') + '</div>';
            timeline.appendChild(stepDone);
        }

        // Form Penerusan vs Status Banner
        const forwardFormSection = document.getElementById('drawerForwardFormSection');
        const statusBanner = document.getElementById('drawerStatusBanner');
        const forwardForm = document.getElementById('drawerForwardForm');
        const noteInput = document.getElementById('drawerAdminNoteInput');

        if (data.can_forward) {
            forwardFormSection.style.display = 'block';
            statusBanner.style.display = 'none';
            forwardForm.action = data.forward_url;
            noteInput.value = '';
        } else {
            forwardFormSection.style.display = 'none';
            statusBanner.style.display = 'block';

            if (data.status === 'selesai') {
                statusBanner.className = 'status-info-banner done';
                statusBanner.textContent = 'Pengaduan telah selesai dan dikonfirmasi oleh Penyewa.';
            } else if (data.status === 'ditolak') {
                statusBanner.className = 'status-info-banner rejected';
                statusBanner.textContent = 'Pengaduan ini berstatus Ditolak.';
            } else {
                statusBanner.className = 'status-info-banner';
                statusBanner.textContent = 'Pengaduan sudah diteruskan kepada Pemilik Properti pada ' + (data.forwarded_at || '-') + ' dan sedang dalam pemantauan.';
            }
        }

        document.getElementById('detailDrawerOverlay').classList.add('open');
        const drawer = document.getElementById('detailDrawer');
        drawer.classList.add('open');
        drawer.setAttribute('aria-hidden', 'false');

        if (focusForward && data.can_forward) {
            setTimeout(() => noteInput?.focus(), 200);
        }
    }

    function closeDetailDrawer() {
        document.getElementById('detailDrawerOverlay').classList.remove('open');
        const drawer = document.getElementById('detailDrawer');
        drawer.classList.remove('open');
        drawer.setAttribute('aria-hidden', 'true');
    }

    // Modal Konfirmasi Penerusan
    function openForwardConfirmModal() {
        if (!activeComplaintPayload) return;
        document.getElementById('confirmComplaintTitle').textContent = activeComplaintPayload.title || '-';
        document.getElementById('confirmOwnerName').textContent = activeComplaintPayload.owner_name || 'Pemilik Properti';
        openModal('forwardModal');
    }

    function submitForwardForm() {
        const confirmBtn = document.getElementById('confirmForward');
        const form = document.getElementById('drawerForwardForm');
        if (!form) return;

        if (confirmBtn) {
            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Memproses...';
        }
        form.submit();
    }

    // Modal Lightbox Foto Bukti
    function openPhotoModal(url, title) {
        document.getElementById('photoLightboxImg').src = url;
        document.getElementById('photoLightboxExternal').href = url;
        document.getElementById('photoModalTitle').textContent = title ? 'Foto Bukti — ' + title : 'Foto Bukti Pengaduan';
        openModal('photoLightboxModal');
    }

    function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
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
        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) closeModal(overlay.id);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal('forwardModal');
            closeModal('photoLightboxModal');
            closeDetailDrawer();
        }
    });
</script>
</body>
</html>