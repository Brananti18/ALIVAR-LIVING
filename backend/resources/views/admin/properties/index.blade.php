<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Properti | ALIVARE</title>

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
            --success: #10b981;
            --success-text: #047857;
            --success-bg: #ecfdf5;
            --success-border: #a7f3d0;
            --warning: #f59e0b;
            --warning-text: #b45309;
            --warning-bg: #fffbeb;
            --warning-border: #fde68a;
            --danger: #ef4444;
            --danger-hover: #dc2626;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --shadow-modal: 0 20px 25px -5px rgba(15, 23, 42, 0.14), 0 8px 10px -6px rgba(15, 23, 42, 0.08);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            margin: 0;
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg-body);
            color: var(--navy);
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        button { cursor: pointer; }

        .app { display: flex; min-height: 100vh; }

        /* ====== SIDEBAR (IDENTIK 1:1 DENGAN DASHBOARD ADMIN) ====== */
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

        /* ====== MAIN & TOPBAR (IDENTIK DENGAN DASHBOARD ADMIN) ====== */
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
            border: 0; border-radius: 50%; background: transparent; color: var(--slate-500); transition: 0.2s; cursor: pointer;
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
            cursor: pointer;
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
            color: var(--slate-800); font-size: 13px; font-weight: 500; transition: 0.2s; text-decoration: none; cursor: pointer;
        }
        .account-item:hover { background: var(--slate-100); color: var(--blue); }
        .account-icon { color: var(--slate-500); display: flex; }
        .account-item:hover .account-icon { color: var(--blue); }
        .account-icon svg { width: 16px; height: 16px; }
        .account-logout { color: var(--danger); }
        .account-logout:hover { background: var(--danger-bg); color: var(--danger); }
        .account-logout .account-icon { color: var(--danger); }

        /* ====== CONTENT CONTAINER ====== */
        .content { max-width: 1400px; width: 100%; margin: 0 auto; padding: 32px; flex: 1; }

        /* ====== PAGE HEADER ====== */
        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 28px;
        }
        .page-heading h1 {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: var(--navy);
            margin-bottom: 4px;
        }
        .subtitle {
            color: var(--slate-500);
            font-size: 14px;
            margin: 0;
            line-height: 1.5;
        }

        /* ====== BUTTON SYSTEM ====== */
        .btn {
            display: inline-flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
            cursor: pointer;
        }
        .btn svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }
        .btn-primary {
            background-color: var(--blue);
            color: #ffffff;
            border: 1px solid var(--blue);
            box-shadow: var(--shadow-sm);
        }
        .btn-primary:hover {
            background-color: var(--blue-hover);
            border-color: var(--blue-hover);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }
        .btn-secondary {
            background-color: #ffffff;
            color: var(--navy);
            border: 1px solid var(--slate-200);
            box-shadow: var(--shadow-sm);
        }
        .btn-secondary:hover {
            background-color: var(--slate-100);
            border-color: var(--slate-300);
        }
        .btn-danger {
            background-color: #ffffff;
            color: var(--danger);
            border: 1px solid var(--danger-border);
        }
        .btn-danger:hover {
            background-color: var(--danger-bg);
            border-color: #fca5a5;
            color: var(--danger-hover);
        }
        .btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }

        /* ====== ALERTS ====== */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            border-radius: var(--radius-lg);
            padding: 14px 18px;
            margin-bottom: 24px;
            font-size: 13.5px;
            line-height: 1.5;
            box-shadow: var(--shadow-sm);
        }
        .alert svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 2px; }
        .alert-success { background: var(--success-bg); color: #065f46; border: 1px solid var(--success-border); }
        .alert-error { background: var(--danger-bg); color: #991b1b; border: 1px solid var(--danger-border); }
        .alert-error ul { margin: 4px 0 0 18px; }

        /* ====== STATS GRID (SELARAS DENGAN DASHBOARD ADMIN) ====== */
        .section-title { font-size: 16px; font-weight: 700; color: var(--navy); margin-bottom: 16px; }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 16px;
        }
        .stat-label {
            color: var(--slate-500);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-md);
            background: var(--blue-soft);
            color: var(--blue);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }
        .stat-icon svg { width: 20px; height: 20px; }
        .stat-icon.green { background: var(--success-bg); color: var(--success); }
        .stat-icon.warning { background: var(--warning-bg); color: var(--warning); }
        .stat-value {
            color: var(--navy);
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }
        .stat-note { color: var(--slate-500); font-size: 12px; }

        /* ====== PANEL & FILTER BAR ====== */
        .panel {
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .panel-heading {
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--slate-200);
        }
        .panel-heading-left { display: flex; flex-direction: column; gap: 2px; }
        .panel-heading h2 { font-size: 16px; font-weight: 700; color: var(--navy); margin: 0; }
        .panel-heading p { font-size: 12.5px; color: var(--slate-500); margin: 0; }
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

        .filters {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 24px;
            background: var(--slate-50);
            border-bottom: 1px solid var(--slate-200);
            flex-wrap: wrap;
        }
        .filter-search-wrapper { position: relative; flex: 1; min-width: 240px; }
        .filter-search-wrapper svg {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--slate-400);
            width: 16px;
            height: 16px;
            pointer-events: none;
        }
        .filters input, .filters select {
            height: 40px;
            padding: 0 14px;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            background: var(--card-bg);
            color: var(--navy);
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .filters input { width: 100%; padding-left: 38px; }
        .filters select { min-width: 175px; cursor: pointer; font-weight: 500; }
        .filters input:hover, .filters select:hover { border-color: var(--slate-300); }
        .filters input:focus, .filters select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        /* ====== PROPERTY LIST & CARD DESIGN ====== */
        .property-list {
            display: flex;
            flex-direction: column;
        }
        .property-card {
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            gap: 24px;
            padding: 24px;
            border-bottom: 1px solid var(--slate-200);
            transition: background-color 0.18s ease;
        }
        .property-card:hover { background-color: #fafcff; }
        .property-card:last-child { border-bottom: none; }

        .property-image {
            height: 188px;
            border-radius: var(--radius-lg);
            overflow: hidden;
            background: var(--slate-100);
            border: 1px solid var(--slate-200);
            position: relative;
        }
        .property-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .property-card:hover .property-image img { transform: scale(1.02); }
        .property-image-placeholder {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: var(--slate-400);
            font-size: 12px;
            font-weight: 500;
        }
        .property-image-placeholder svg { width: 26px; height: 26px; }

        .property-content { display: flex; flex-direction: column; min-width: 0; }

        .property-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 14px;
        }
        .property-title-group { min-width: 0; }
        .property-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 6px;
        }
        .property-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
            letter-spacing: -0.2px;
        }
        .owner-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 99px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--blue);
            font-size: 11.5px;
            font-weight: 600;
        }
        .owner-chip.unassigned {
            background: var(--slate-100);
            border-color: var(--slate-200);
            color: var(--slate-600);
        }
        .owner-chip svg { width: 12px; height: 12px; flex-shrink: 0; }

        .property-address {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            color: var(--slate-500);
            font-size: 13px;
            line-height: 1.45;
        }
        .property-address svg { width: 15px; height: 15px; color: var(--slate-400); flex-shrink: 0; margin-top: 2px; }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .status::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .status-active { background: var(--success-bg); color: var(--success-text); border: 1px solid var(--success-border); }
        .status-maintenance { background: var(--warning-bg); color: var(--warning-text); border: 1px solid var(--warning-border); }
        .status-inactive { background: var(--danger-bg); color: var(--danger-hover); border: 1px solid var(--danger-border); }

        /* Metrics & Occupancy Bar */
        .property-stats-row {
            display: grid;
            grid-template-columns: auto 1fr;
            align-items: center;
            gap: 24px;
            padding: 12px 16px;
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            margin-bottom: 16px;
        }
        .property-metrics {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .metric {
            display: flex;
            flex-direction: column;
            padding-right: 20px;
            border-right: 1px solid var(--slate-200);
        }
        .metric:last-child { padding-right: 0; border-right: none; }
        .metric-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px; color: var(--slate-500); margin-bottom: 2px; }
        .metric-value { font-size: 16px; font-weight: 800; color: var(--navy); }
        .metric-value.text-success { color: var(--success-text); }
        .metric-value.text-warning { color: var(--warning-text); }

        .occupancy-wrapper { min-width: 160px; }
        .occupancy-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            font-weight: 600;
            color: var(--slate-700);
            margin-bottom: 6px;
        }
        .occupancy-percent { color: var(--blue); font-weight: 700; }
        .progress-track { height: 7px; background: var(--slate-200); border-radius: 99px; overflow: hidden; }
        .progress-bar { height: 100%; background: var(--blue); border-radius: 99px; transition: width 0.3s ease; }

        .property-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: auto;
        }

        /* ====== EMPTY STATE ====== */
        .empty-state {
            padding: 56px 20px;
            color: var(--slate-500);
            text-align: center;
            background: var(--bg-body);
            border: 1px dashed var(--slate-300);
            border-radius: var(--radius-lg);
            margin: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .empty-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--blue-soft);
            color: var(--blue);
            display: grid;
            place-items: center;
            margin-bottom: 12px;
        }
        .empty-icon-box svg { width: 24px; height: 24px; }
        .empty-state strong { display: block; color: var(--navy); font-size: 15px; margin-bottom: 4px; font-weight: 700; }
        .empty-state p { margin: 0 0 16px; font-size: 13px; color: var(--slate-500); max-width: 360px; }

        .footer {
            padding-top: 20px;
            color: var(--slate-500);
            font-size: 12px;
            text-align: center;
            border-top: 1px solid var(--slate-200);
            margin-top: 32px;
        }

        /* ====== MODAL SYSTEM ====== */
        .property-modal {
            position: fixed;
            inset: 0;
            z-index: 100;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.25s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .property-modal.open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        .property-modal-content {
            background: var(--card-bg);
            width: 100%;
            max-width: 600px;
            padding: 28px;
            border-radius: var(--radius-xl);
            border: 1px solid var(--slate-200);
            box-shadow: var(--shadow-modal);
            position: relative;
            margin: auto;
            transform: scale(0.94) translateY(12px);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .property-modal.open .property-modal-content {
            transform: scale(1) translateY(0);
        }
        .modal-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding-bottom: 16px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--slate-200);
        }
        .modal-heading h2 { margin: 0 0 4px; font-size: 18px; font-weight: 700; color: var(--navy); }
        .modal-heading p { margin: 0; color: var(--slate-500); font-size: 13px; }
        .modal-close {
            border: 0;
            background: var(--slate-100);
            color: var(--slate-600);
            border-radius: var(--radius-md);
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            transition: 0.2s;
            flex-shrink: 0;
        }
        .modal-close:hover { background: var(--slate-200); color: var(--navy); }
        .modal-close svg { width: 18px; height: 18px; }

        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { font-weight: 600; font-size: 13px; color: var(--slate-800); }
        .form-group label .req { color: var(--danger); margin-left: 2px; }
        .form-group input, .form-group select {
            width: 100%;
            height: 40px;
            padding: 0 14px;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            background: var(--card-bg);
            color: var(--navy);
            font-size: 13px;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-group input[type="file"] {
            height: auto;
            padding: 8px 12px;
            background: var(--slate-50);
            cursor: pointer;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .form-group small { color: var(--slate-500); font-size: 12px; }

        .image-preview-box {
            margin-top: 6px;
            height: 130px;
            border-radius: var(--radius-md);
            border: 1px dashed var(--slate-300);
            background: var(--slate-50);
            overflow: hidden;
            display: none;
            align-items: center;
            justify-content: center;
        }
        .image-preview-box.has-preview { display: flex; }
        .image-preview-box img { width: 100%; height: 100%; object-fit: cover; }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid var(--slate-200);
        }

        /* Detail Modal */
        .detail-image-box {
            height: 210px;
            background: var(--slate-100);
            border-radius: var(--radius-lg);
            overflow: hidden;
            display: grid;
            place-items: center;
            color: var(--slate-500);
            margin-bottom: 20px;
            border: 1px solid var(--slate-200);
            font-size: 13px;
        }
        .detail-info-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 20px; }
        .detail-box { padding: 14px; background: var(--slate-50); border-radius: var(--radius-md); border: 1px solid var(--slate-200); }
        .detail-box.full { grid-column: 1 / -1; }
        .detail-box span { display: block; color: var(--slate-500); font-size: 11.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 4px; }
        .detail-box strong { font-size: 14px; color: var(--navy); }

        /* ====== RESPONSIVE BREAKPOINTS ====== */
        @media (max-width: 1150px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .property-card { grid-template-columns: 220px minmax(0, 1fr); }
            .property-stats-row { grid-template-columns: 1fr; gap: 14px; }
        }

        @media (max-width: 768px) {
            .app { flex-direction: column; }
            .sidebar { width: 100%; padding: 16px; }
            .topbar { padding: 0 16px; }
            .content { padding: 20px 16px 48px; }
            .page-heading { flex-direction: column; align-items: stretch; gap: 14px; }
            .page-heading .btn { width: 100%; }
            .stats { grid-template-columns: 1fr; gap: 12px; }
            .panel-heading { flex-direction: column; align-items: flex-start; padding: 16px; }
            .filters { flex-direction: column; align-items: stretch; padding: 16px; }
            .filters select { width: 100%; }
            .property-card { grid-template-columns: 1fr; padding: 18px; gap: 16px; }
            .property-image { height: 190px; }
            .property-header { flex-direction: column; gap: 10px; }
            .property-metrics { flex-wrap: wrap; gap: 14px; }
            .metric { padding-right: 14px; }
            .property-actions { justify-content: stretch; display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
            .form-grid { grid-template-columns: 1fr; }
            .detail-info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="app">

    <!-- SIDEBAR (IDENTIK DENGAN DASHBOARD ADMIN) -->
    <aside class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/alivare-logo.png') }}" alt="Logo Alivare">
        </div>

        <div class="menu-label">MENU UTAMA</div>
        <a href="{{ route('dashboard.admin') }}" class="menu-item {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            </span>
            <span>Dashboard</span>
        </a>

        <div class="menu-label">MONITORING</div>
        <a href="{{ route('admin.users') }}" class="menu-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            <span>Ringkasan Pengguna</span>
        </a>

        <a href="{{ route('admin.monitoring') }}" class="menu-item {{ request()->routeIs('admin.monitoring*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V7l9-4 9 4v14"/><path d="M7 21v-4h4v4M7 9h2m6 0h2m-10 4h2m6 0h2"/></svg>
            </span>
            <span>Monitoring Data</span>
        </a>

        <a href="{{ route('admin.announcements') }}" class="menu-item {{ request()->routeIs('admin.announcements*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            </span>
            <span>Pengumuman</span>
        </a>

        <a href="{{ route('admin.reimbursements.index') }}" class="menu-item {{ request()->routeIs('admin.reimbursements.*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 9h10M7 13h6M7 17h4"/></svg>
            </span>
            <span>Reimbursement</span>
        </a>

        <a href="{{ route('admin.properties.index') }}" class="menu-item {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V7l9-4 9 4v14"/><path d="M7 21v-4h4v4"/><path d="M7 9h2m6 0h2m-10 4h2m6 0h2"/></svg>
            </span>
            <span>Manajemen Properti</span>
        </a>
    </aside>

    <!-- MAIN -->
    <main class="main">
        <!-- TOPBAR (IDENTIK DENGAN DASHBOARD ADMIN) -->
        <header class="topbar">
            <div class="top-actions">
                <a href="{{ route('admin.announcements') }}" class="icon-button" aria-label="Notifikasi" title="Pengumuman">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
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
            <!-- PAGE HEADER -->
            <div class="page-heading">
                <div>
                    <h1>Manajemen Properti</h1>
                    <p class="subtitle">Kelola seluruh unit properti ALIVARE, pantau tingkat okupansi kamar, dan tetapkan pemilik properti.</p>
                </div>
                <button class="btn btn-primary" type="button" onclick="showModal('propertyModal')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    <span>Tambah Properti</span>
                </button>
            </div>

            <!-- FEEDBACK ALERTS -->
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke-linecap="round" stroke-linejoin="round"/><polyline points="22 4 12 14.01 9 11.01" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>
                        <strong>Terjadi kesalahan pada input:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @php
                $totalProperties = $properties->count();
                $totalRooms = $properties->sum('total_rooms');
                $occupiedRooms = $properties->sum('occupied_rooms');
                $vacantRooms = max(0, $totalRooms - $occupiedRooms);
            @endphp

            <!-- RINGKASAN STATISTIK PROPERTI -->
            <h2 class="section-title">Ringkasan Properti</h2>

            <section class="stats">
                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Properti</span>
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V7l9-4 9 4v14"/><path d="M7 21v-4h4v4M7 9h2m6 0h2m-10 4h2m6 0h2"/></svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ number_format($totalProperties, 0, ',', '.') }}</div>
                    <div class="stat-note">Seluruh properti aktif & nonaktif.</div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Kamar</span>
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><circle cx="6" cy="11" r="2"/></svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ number_format($totalRooms, 0, ',', '.') }}</div>
                    <div class="stat-note">Total kapasitas kamar tersedia.</div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Kamar Terisi</span>
                        <div class="stat-icon green">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ number_format($occupiedRooms, 0, ',', '.') }}</div>
                    <div class="stat-note">Kamar yang sedang ditempati penyewa.</div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Kamar Kosong</span>
                        <div class="stat-icon warning">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 11h4"/><path d="M8 9v4"/></svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ number_format($vacantRooms, 0, ',', '.') }}</div>
                    <div class="stat-note">Kamar siap huni atau tersedia.</div>
                </article>
            </section>

            <!-- DAFTAR PROPERTI -->
            <section class="panel" id="daftar-properti">
                <div class="panel-heading">
                    <div class="panel-heading-left">
                        <h2>Daftar Properti</h2>
                        <p>Gunakan pencarian dan filter untuk menyaring properti berdasarkan nama, alamat, lokasi, atau status.</p>
                    </div>
                    <span class="result-badge" id="resultCount">{{ $totalProperties }} properti</span>
                </div>

                <div class="filters">
                    <div class="filter-search-wrapper">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        <input id="propertySearch" type="search" placeholder="Cari nama, alamat, atau nama pemilik properti...">
                    </div>
                    <select id="locationFilter" aria-label="Filter Lokasi">
                        <option value="">Semua Lokasi</option>
                        @foreach ($properties->pluck('location')->filter()->unique()->sort() as $location)
                            <option value="{{ strtolower($location) }}">{{ $location }}</option>
                        @endforeach
                    </select>
                    <select id="statusFilter" aria-label="Filter Status">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div class="property-list" id="propertyList">
                    @forelse ($properties as $property)
                        @php
                            $total = (int) $property->total_rooms;
                            $occupied = (int) $property->occupied_rooms;
                            $vacant = max(0, $total - $occupied);
                            $occupancy = $total > 0 ? round(($occupied / $total) * 100) : 0;
                            $status = strtolower($property->status);
                            $statusClass = match ($status) {
                                'aktif' => 'status-active',
                                'maintenance' => 'status-maintenance',
                                default => 'status-inactive',
                            };
                            $imageUrl = $property->image
                                ? (str_starts_with($property->image, 'properties/') ? asset('storage/'.$property->image) : asset('images/'.$property->image))
                                : '';
                            $ownerName = $property->user?->name ?? 'Belum ditetapkan';
                        @endphp

                        <article class="property-card"
                                 data-name="{{ strtolower($property->name) }}"
                                 data-address="{{ strtolower($property->address) }}"
                                 data-owner="{{ strtolower($ownerName) }}"
                                 data-location="{{ strtolower($property->location) }}"
                                 data-status="{{ $status }}">

                            <div class="property-image">
                                @if ($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="Bangunan {{ $property->name }}" loading="lazy"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="property-image-placeholder" style="display:none;">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                                        <span>Foto tidak tersedia</span>
                                    </div>
                                @else
                                    <div class="property-image-placeholder">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                                        <span>Foto belum diunggah</span>
                                    </div>
                                @endif
                            </div>

                            <div class="property-content">
                                <div class="property-header">
                                    <div class="property-title-group">
                                        <div class="property-title-row">
                                            <h3 class="property-title">{{ $property->name }}</h3>
                                            <span class="owner-chip {{ $property->user ? '' : 'unassigned' }}">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                                <span>Pemilik: {{ $ownerName }}</span>
                                            </span>
                                        </div>
                                        <div class="property-address">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                            <span>{{ $property->address }}, <strong>{{ $property->location }}</strong></span>
                                        </div>
                                    </div>
                                    <span class="status {{ $statusClass }}">{{ ucfirst($status) }}</span>
                                </div>

                                <div class="property-stats-row">
                                    <div class="property-metrics">
                                        <div class="metric">
                                            <span class="metric-label">Total Kamar</span>
                                            <span class="metric-value">{{ $total }}</span>
                                        </div>
                                        <div class="metric">
                                            <span class="metric-label">Terisi</span>
                                            <span class="metric-value text-success">{{ $occupied }}</span>
                                        </div>
                                        <div class="metric">
                                            <span class="metric-label">Kosong</span>
                                            <span class="metric-value text-warning">{{ $vacant }}</span>
                                        </div>
                                    </div>

                                    <div class="occupancy-wrapper">
                                        <div class="occupancy-header">
                                            <span>Tingkat Okupansi</span>
                                            <span class="occupancy-percent">{{ $occupancy }}%</span>
                                        </div>
                                        <div class="progress-track">
                                            <div class="progress-bar" style="width: {{ $occupancy }}%"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="property-actions">
                                    <button type="button" class="btn btn-primary" onclick="openDetailModal(this)"
                                            data-name="{{ $property->name }}"
                                            data-address="{{ $property->address }}"
                                            data-location="{{ $property->location }}"
                                            data-total-rooms="{{ $property->total_rooms }}"
                                            data-occupied-rooms="{{ $property->occupied_rooms }}"
                                            data-status="{{ $property->status }}"
                                            data-image="{{ $imageUrl }}"
                                            data-owner="{{ $ownerName }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <span>Detail</span>
                                    </button>

                                    <button type="button" class="btn btn-secondary" onclick="openEditModal(this)"
                                            data-id="{{ $property->id }}"
                                            data-name="{{ $property->name }}"
                                            data-address="{{ $property->address }}"
                                            data-location="{{ $property->location }}"
                                            data-total-rooms="{{ $property->total_rooms }}"
                                            data-occupied-rooms="{{ $property->occupied_rooms }}"
                                            data-status="{{ $property->status }}"
                                            data-user-id="{{ $property->user_id }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                        <span>Edit</span>
                                    </button>

                                    <button type="button" class="btn btn-danger"
                                            onclick="openDeleteModal('{{ route('admin.properties.destroy', ['property' => $property->id]) }}', @js($property->name), 'Properti')">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state" id="emptyState">
                            <div class="empty-icon-box">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V7l9-4 9 4v14"/><path d="M7 21v-4h4v4M7 9h2m6 0h2m-10 4h2m6 0h2"/></svg>
                            </div>
                            <strong>Belum ada data properti</strong>
                            <p>Properti yang ditambahkan ke dalam sistem ALIVARE akan tampil pada daftar ini.</p>
                            <button type="button" class="btn btn-primary" onclick="showModal('propertyModal')">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                                <span>Tambah Properti Pertama</span>
                            </button>
                        </div>
                    @endforelse
                </div>

                @if ($totalProperties > 0)
                    <div class="empty-state" id="emptyState" style="display:none">
                        <div class="empty-icon-box">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        </div>
                        <strong>Properti tidak ditemukan</strong>
                        <p>Tidak ada properti yang cocok dengan kata kunci atau filter yang dipilih.</p>
                        <button type="button" class="btn btn-secondary" onclick="resetFilters()">
                            <span>Reset Pencarian & Filter</span>
                        </button>
                    </div>
                @endif
            </section>

            <footer class="footer">
                ALIVARE &copy; {{ now()->year }} — Panel Administrasi
            </footer>
        </section>
    </main>
</div>

<!-- MODAL TAMBAH PROPERTI -->
<div class="property-modal" id="propertyModal" role="dialog" aria-modal="true" aria-labelledby="addModalTitle">
    <div class="property-modal-content">
        <div class="modal-heading">
            <div>
                <h2 id="addModalTitle">Tambah Properti</h2>
                <p>Lengkapi informasi properti baru dan tetapkan akun Pemilik yang bertanggung jawab.</p>
            </div>
            <button type="button" class="modal-close" onclick="hideModal('propertyModal')" aria-label="Tutup modal">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.properties.store') }}" enctype="multipart/form-data" class="property-submit-form">
            @csrf
            <div class="form-grid">
                <div class="form-group full">
                    <label for="user_id">Pemilik Properti <span class="req">*</span></label>
                    <select id="user_id" name="user_id" required>
                        <option value="">-- Pilih Akun Pemilik --</option>
                        @foreach ($owners as $owner)
                            <option value="{{ $owner->id }}" @selected(old('user_id') == $owner->id)>{{ $owner->name }} ({{ $owner->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group full">
                    <label for="name">Nama Properti <span class="req">*</span></label>
                    <input id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Alivare Living Meruya" required>
                </div>

                <div class="form-group full">
                    <label for="address">Alamat Lengkap <span class="req">*</span></label>
                    <input id="address" name="address" value="{{ old('address') }}" placeholder="Contoh: Jl. Meruya Selatan No. 1, Kembangan" required>
                </div>

                <div class="form-group">
                    <label for="location">Kota / Lokasi <span class="req">*</span></label>
                    <input id="location" name="location" value="{{ old('location') }}" placeholder="Contoh: Jakarta Barat" required>
                </div>

                <div class="form-group">
                    <label for="status">Status Properti <span class="req">*</span></label>
                    <select id="status" name="status" required>
                        <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                        <option value="maintenance" @selected(old('status') === 'maintenance')>Maintenance</option>
                        <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="total_rooms">Total Kamar <span class="req">*</span></label>
                    <input id="total_rooms" name="total_rooms" type="number" min="0" value="{{ old('total_rooms', 0) }}" required>
                </div>

                <div class="form-group">
                    <label for="occupied_rooms">Kamar Terisi <span class="req">*</span></label>
                    <input id="occupied_rooms" name="occupied_rooms" type="number" min="0" value="{{ old('occupied_rooms', 0) }}" required>
                </div>

                <div class="form-group full">
                    <label for="image">Foto Bangunan</label>
                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" onchange="previewPropertyImage(this, 'addImagePreview')">
                    <small>Format JPG, PNG, atau WebP dengan ukuran maksimal 2MB.</small>
                    <div class="image-preview-box" id="addImagePreview">
                        <img src="" alt="Preview Foto Properti">
                    </div>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="hideModal('propertyModal')">Batal</button>
                <button type="submit" class="btn btn-primary submit-btn">Simpan Properti</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PROPERTI -->
<div class="property-modal" id="editPropertyModal" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
    <div class="property-modal-content">
        <div class="modal-heading">
            <div>
                <h2 id="editModalTitle">Edit Properti</h2>
                <p>Perbarui informasi detail properti atau ubah penanggung jawab Pemilik.</p>
            </div>
            <button type="button" class="modal-close" onclick="hideModal('editPropertyModal')" aria-label="Tutup modal">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form id="editPropertyForm" method="POST" enctype="multipart/form-data" class="property-submit-form"
              data-update-url="{{ route('admin.properties.update', ['property' => '__PROPERTY__']) }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group full">
                    <label for="edit_user_id">Pemilik Properti <span class="req">*</span></label>
                    <select id="edit_user_id" name="user_id" required>
                        <option value="">-- Pilih Akun Pemilik --</option>
                        @foreach ($owners as $owner)
                            <option value="{{ $owner->id }}">{{ $owner->name }} ({{ $owner->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group full">
                    <label for="edit_name">Nama Properti <span class="req">*</span></label>
                    <input id="edit_name" name="name" placeholder="Nama properti" required>
                </div>

                <div class="form-group full">
                    <label for="edit_address">Alamat Lengkap <span class="req">*</span></label>
                    <input id="edit_address" name="address" placeholder="Alamat lengkap properti" required>
                </div>

                <div class="form-group">
                    <label for="edit_location">Kota / Lokasi <span class="req">*</span></label>
                    <input id="edit_location" name="location" placeholder="Kota / wilayah" required>
                </div>

                <div class="form-group">
                    <label for="edit_status">Status Properti <span class="req">*</span></label>
                    <select id="edit_status" name="status" required>
                        <option value="aktif">Aktif</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="edit_total_rooms">Total Kamar <span class="req">*</span></label>
                    <input id="edit_total_rooms" name="total_rooms" type="number" min="0" required>
                </div>

                <div class="form-group">
                    <label for="edit_occupied_rooms">Kamar Terisi <span class="req">*</span></label>
                    <input id="edit_occupied_rooms" name="occupied_rooms" type="number" min="0" required>
                </div>

                <div class="form-group full">
                    <label for="edit_image">Ganti Foto (Opsional)</label>
                    <input id="edit_image" name="image" type="file" accept="image/jpeg,image/png,image/webp" onchange="previewPropertyImage(this, 'editImagePreview')">
                    <small>Kosongkan jika tetap menggunakan foto properti yang sudah ada.</small>
                    <div class="image-preview-box" id="editImagePreview">
                        <img src="" alt="Preview Foto Baru">
                    </div>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="hideModal('editPropertyModal')">Batal</button>
                <button type="submit" class="btn btn-primary submit-btn">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL DETAIL PROPERTI -->
<div class="property-modal" id="detailPropertyModal" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle">
    <div class="property-modal-content">
        <div class="modal-heading">
            <div>
                <h2 id="detailModalTitle">Detail Properti</h2>
                <p>Informasi lengkap kapasitas kamar, okupansi, dan kepemilikan properti.</p>
            </div>
            <button type="button" class="modal-close" onclick="hideModal('detailPropertyModal')" aria-label="Tutup modal">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="detail-image-box">
            <img id="detailImage" src="" alt="Foto Properti" style="display:none;width:100%;height:100%;object-fit:cover">
            <div id="detailImagePlaceholder">Foto tidak tersedia</div>
        </div>

        <div class="property-header" style="margin-bottom:16px;">
            <div>
                <h3 class="property-title" id="detailName" style="margin-bottom:4px;">-</h3>
                <div class="property-address" id="detailLocation">-</div>
            </div>
            <span id="detailStatus" class="status status-active">Aktif</span>
        </div>

        <div class="detail-info-grid">
            <div class="detail-box full">
                <span>Pemilik Properti</span>
                <strong id="detailOwner">-</strong>
            </div>
            <div class="detail-box full">
                <span>Alamat Lengkap</span>
                <strong id="detailAddress">-</strong>
            </div>
            <div class="detail-box">
                <span>Total Kamar</span>
                <strong id="detailTotalRooms">0</strong>
            </div>
            <div class="detail-box">
                <span>Kamar Terisi</span>
                <strong id="detailOccupiedRooms" style="color:var(--success-text)">0</strong>
            </div>
            <div class="detail-box">
                <span>Kamar Kosong</span>
                <strong id="detailVacantRooms" style="color:var(--warning-text)">0</strong>
            </div>
            <div class="detail-box">
                <span>Tingkat Okupansi</span>
                <strong id="detailOccupancyValue" style="color:var(--blue)">0%</strong>
                <div class="progress-track" style="margin-top:8px; height:6px;">
                    <div class="progress-bar" id="detailOccupancyBar" style="width:0%"></div>
                </div>
            </div>
        </div>

        <div class="modal-actions" style="margin-top:0;">
            <button type="button" class="btn btn-secondary" onclick="hideModal('detailPropertyModal')">Tutup</button>
        </div>
    </div>
</div>

<script>
function showModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('open');
}

function hideModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.remove('open');
}

function previewPropertyImage(input, previewBoxId) {
    const box = document.getElementById(previewBoxId);
    if (!box) return;
    const img = box.querySelector('img');
    const file = input.files && input.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            box.classList.add('has-preview');
        };
        reader.readAsDataURL(file);
    } else {
        img.removeAttribute('src');
        box.classList.remove('has-preview');
    }
}

function openEditModal(btn) {
    const form = document.getElementById('editPropertyForm');
    form.action = form.dataset.updateUrl.replace('__PROPERTY__', encodeURIComponent(btn.dataset.id));
    document.getElementById('edit_user_id').value = btn.dataset.userId || '';
    document.getElementById('edit_name').value = btn.dataset.name || '';
    document.getElementById('edit_address').value = btn.dataset.address || '';
    document.getElementById('edit_location').value = btn.dataset.location || '';
    document.getElementById('edit_total_rooms').value = btn.dataset.totalRooms || 0;
    document.getElementById('edit_occupied_rooms').value = btn.dataset.occupiedRooms || 0;
    document.getElementById('edit_status').value = btn.dataset.status || 'aktif';
    document.getElementById('edit_image').value = '';

    const editPreview = document.getElementById('editImagePreview');
    if (editPreview) {
        editPreview.classList.remove('has-preview');
        editPreview.querySelector('img')?.removeAttribute('src');
    }

    showModal('editPropertyModal');
}

function openDetailModal(btn) {
    const total = Number(btn.dataset.totalRooms || 0);
    const occupied = Number(btn.dataset.occupiedRooms || 0);
    const vacant = Math.max(0, total - occupied);
    const occupancy = total > 0 ? Math.round((occupied / total) * 100) : 0;
    const status = (btn.dataset.status || 'aktif').toLowerCase();

    document.getElementById('detailName').textContent = btn.dataset.name || '-';
    document.getElementById('detailOwner').textContent = btn.dataset.owner || 'Belum ditetapkan';
    document.getElementById('detailAddress').textContent = btn.dataset.address || '-';
    document.getElementById('detailLocation').textContent = btn.dataset.location || '-';
    document.getElementById('detailTotalRooms').textContent = total + ' kamar';
    document.getElementById('detailOccupiedRooms').textContent = occupied + ' kamar';
    document.getElementById('detailVacantRooms').textContent = vacant + ' kamar';
    document.getElementById('detailOccupancyValue').textContent = occupancy + '%';
    document.getElementById('detailOccupancyBar').style.width = occupancy + '%';

    const statusEl = document.getElementById('detailStatus');
    statusEl.textContent = ({ aktif: 'Aktif', maintenance: 'Maintenance', nonaktif: 'Nonaktif' })[status] || status;
    statusEl.className = 'status ' + (status === 'aktif' ? 'status-active' : status === 'maintenance' ? 'status-maintenance' : 'status-inactive');

    const image = document.getElementById('detailImage');
    const placeholder = document.getElementById('detailImagePlaceholder');
    const url = btn.dataset.image || '';

    image.onerror = () => {
        image.style.display = 'none';
        placeholder.style.display = 'flex';
    };

    if (url) {
        image.src = url;
        image.style.display = 'block';
        placeholder.style.display = 'none';
    } else {
        image.removeAttribute('src');
        image.style.display = 'none';
        placeholder.style.display = 'flex';
    }

    showModal('detailPropertyModal');
}

// Tutup modal saat klik backdrop atau tekan Escape
document.querySelectorAll('.property-modal').forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) hideModal(m.id); });
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.property-modal').forEach(m => hideModal(m.id));
    }
});

// Loading state saat submit form Tambah/Edit
document.querySelectorAll('.property-submit-form').forEach(form => {
    form.addEventListener('submit', function () {
        const btn = this.querySelector('.submit-btn');
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
        }
    });
});

// Account dropdown topbar
const accBtn = document.getElementById('accountMenuButton');
const accDrop = document.getElementById('accountDropdown');
if (accBtn && accDrop) {
    accBtn.addEventListener('click', e => {
        e.stopPropagation();
        accDrop.hidden = !accDrop.hidden;
        accBtn.setAttribute('aria-expanded', !accDrop.hidden);
    });
    accDrop.addEventListener('click', e => e.stopPropagation());
    document.addEventListener('click', () => {
        accDrop.hidden = true;
        accBtn.setAttribute('aria-expanded', 'false');
    });
}

// Pencarian & Filter Properti
const pSearch = document.getElementById('propertySearch');
const lFilter = document.getElementById('locationFilter');
const sFilter = document.getElementById('statusFilter');
const cards = [...document.querySelectorAll('.property-card')];
const rCount = document.getElementById('resultCount');
const eStates = [...document.querySelectorAll('#emptyState')];

function filterData() {
    const query = (pSearch?.value || '').trim().toLowerCase();
    const loc = lFilter?.value || '';
    const stat = sFilter?.value || '';
    let visible = 0;

    cards.forEach(card => {
        const haystack = [
            card.dataset.name || '',
            card.dataset.address || '',
            card.dataset.location || '',
            card.dataset.owner || ''
        ].join(' ');

        const matchQuery = !query || haystack.includes(query);
        const matchLoc = !loc || card.dataset.location === loc;
        const matchStat = !stat || card.dataset.status === stat;
        const match = matchQuery && matchLoc && matchStat;

        card.style.display = match ? '' : 'none';
        if (match) visible++;
    });

    if (rCount) rCount.textContent = visible + ' properti';
    eStates.forEach(el => {
        el.style.display = (cards.length > 0 && visible === 0) || cards.length === 0 ? 'flex' : 'none';
    });
}

function resetFilters() {
    if (pSearch) pSearch.value = '';
    if (lFilter) lFilter.value = '';
    if (sFilter) sFilter.value = '';
    filterData();
}

pSearch?.addEventListener('input', filterData);
lFilter?.addEventListener('change', filterData);
sFilter?.addEventListener('change', filterData);
</script>

@include('components.delete-confirm-modal')
</body>
</html>