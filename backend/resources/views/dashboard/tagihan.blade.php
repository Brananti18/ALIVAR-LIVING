<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tagihan - ALIVARE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eff6ff;
            --primary-border: #bfdbfe;
            --navy: #0f172a;
            --navy-light: #1e293b;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-300: #cbd5e1;
            --slate-400: #94a3b8;
            --slate-500: #64748b;
            --slate-700: #334155;
            --slate-800: #1e293b;
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
            --success: #16a34a;
            --success-bg: #f0fdf4;
            --success-border: #bbf7d0;
            --warning: #d97706;
            --warning-bg: #fffbeb;
            --warning-border: #fde68a;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --radius-sm: 8px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --radius-xl: 16px;
            --shadow-xs: 0 1px 2px 0 rgba(15, 23, 42, 0.03);
            --shadow-sm: 0 1px 3px 0 rgba(15, 23, 42, 0.04), 0 1px 2px -1px rgba(15, 23, 42, 0.03);
            --shadow-md: 0 6px 16px -4px rgba(15, 23, 42, 0.07);
            --shadow-modal: 0 24px 48px -12px rgba(15, 23, 42, 0.22);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg-body);
            color: var(--navy);
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input, select, textarea { font: inherit; }
        button { cursor: pointer; }

        /* ====== TOPBAR & LAYOUT ====== */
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
            max-width: 1320px;
            margin: 0 auto;
            padding: 32px;
        }

        /* ====== PAGE HEADER ====== */
        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 24px;
        }

        .page-heading-text h1 {
            margin: 0 0 6px;
            font-size: 26px;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.025em;
            line-height: 1.2;
        }

        .subtitle {
            color: var(--slate-500);
            margin: 0;
            font-size: 14px;
            line-height: 1.5;
        }

        /* ====== BUTTONS ====== */
        .btn {
            display: inline-flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            padding: 10px 18px !important;
            border-radius: var(--radius-md) !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            transition: all 0.18s ease !important;
            white-space: nowrap !important;
            cursor: pointer !important;
        }

        .btn svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            flex: 0 0 16px !important;
            display: inline-block !important;
            margin: 0 !important;
        }

        .btn-primary {
            background-color: var(--primary) !important;
            color: #ffffff !important;
            border: 1px solid var(--primary) !important;
            box-shadow: 0 1px 2px rgba(37, 99, 235, 0.25) !important;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28) !important;
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background-color: #ffffff !important;
            color: var(--slate-700) !important;
            border: 1px solid var(--slate-200) !important;
            box-shadow: var(--shadow-xs) !important;
        }

        .btn-secondary:hover {
            background-color: var(--slate-50) !important;
            border-color: var(--slate-300) !important;
            color: var(--navy) !important;
        }

        .btn-danger {
            background-color: #ffffff !important;
            color: var(--danger) !important;
            border: 1px solid var(--danger-border) !important;
            box-shadow: var(--shadow-xs) !important;
        }

        .btn-danger:hover {
            background-color: var(--danger-bg) !important;
            border-color: #fca5a5 !important;
        }

        .btn-sm {
            padding: 7px 11px !important;
            font-size: 12.5px !important;
            border-radius: var(--radius-sm) !important;
            gap: 5px !important;
        }

        .btn-sm svg {
            width: 14px !important;
            height: 14px !important;
            max-width: 14px !important;
            max-height: 14px !important;
            flex: 0 0 14px !important;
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
            background: var(--success-bg);
            color: #14532d;
            border: 1px solid var(--success-border);
            box-shadow: var(--shadow-xs);
        }

        .alert-danger {
            background: var(--danger-bg);
            color: #7f1d1d;
            border-color: var(--danger-border);
        }

        .alert svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* ====== SUMMARY CARDS ====== */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .summary-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--slate-300);
        }

        .summary-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .summary-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--slate-500);
            margin-bottom: 6px;
        }

        .summary-value {
            display: block;
            font-size: 26px;
            font-weight: 800;
            color: var(--navy);
            line-height: 1.15;
            letter-spacing: -0.02em;
            font-variant-numeric: tabular-nums;
        }

        .summary-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .summary-icon svg {
            width: 20px;
            height: 20px;
        }

        .summary-icon.blue {
            background: var(--primary-soft);
            color: var(--primary);
            border: 1px solid var(--primary-border);
        }

        .summary-icon.green {
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid var(--success-border);
        }

        .summary-icon.amber {
            background: var(--warning-bg);
            color: var(--warning);
            border: 1px solid var(--warning-border);
        }

        .summary-icon.red {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid var(--danger-border);
        }

        .summary-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-top: 12px;
            border-top: 1px solid var(--slate-100);
            font-size: 12.5px;
            color: var(--slate-500);
            font-variant-numeric: tabular-nums;
        }

        .summary-foot strong {
            color: var(--slate-700);
            font-weight: 600;
        }

        /* ====== MAIN DATA PANEL & TOOLBAR ====== */
        .panel {
            background: var(--card-bg);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .panel-header {
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--slate-200);
        }

        .panel-title-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-header h2 {
            font-size: 16.5px;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
        }

        .count-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 11px;
            border-radius: 99px;
            background: var(--slate-100);
            border: 1px solid var(--slate-200);
            color: var(--slate-700);
            font-size: 12px;
            font-weight: 600;
        }

        .filters {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 24px;
            background: var(--slate-50);
            border-bottom: 1px solid var(--slate-200);
        }

        .filter-search-wrapper {
            position: relative;
            flex: 1;
            min-width: 0;
        }

        .filter-search-wrapper svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--slate-400);
            width: 16px;
            height: 16px;
            pointer-events: none;
            transition: color 0.18s ease;
        }

        .filter-search-wrapper:focus-within svg {
            color: var(--primary);
        }

        .filters input,
        .filters select {
            height: 40px;
            padding: 0 14px;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            background: var(--card-bg);
            color: var(--navy);
            font-size: 13.5px;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .filters input {
            width: 100%;
            padding-left: 40px;
        }

        .filters select {
            min-width: 195px;
            cursor: pointer;
            font-weight: 500;
        }

        .filters input:hover,
        .filters select:hover {
            border-color: var(--slate-300);
        }

        .filters input:focus,
        .filters select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        /* ====== TABLE STYLING ====== */
        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 13px 20px;
            background: #fcfdfe;
            color: var(--slate-500);
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--slate-200);
            white-space: nowrap;
        }

        th:first-child,
        td:first-child {
            padding-left: 24px;
        }

        th:last-child,
        td:last-child {
            padding-right: 24px;
        }

        td {
            padding: 16px 20px;
            color: var(--navy);
            font-size: 13.5px;
            border-bottom: 1px solid var(--slate-100);
            vertical-align: middle;
        }

        tbody tr.bill-row {
            transition: background-color 0.16s ease;
        }

        tbody tr.bill-row:hover {
            background-color: #f8fbff;
        }

        tbody tr.bill-row:last-child td {
            border-bottom: none;
        }

        .bill-title-cell {
            display: flex;
            flex-direction: column;
            gap: 3px;
            max-width: 280px;
        }

        .bill-title-text {
            font-weight: 700;
            color: var(--navy);
            font-size: 14px;
            line-height: 1.35;
        }

        .bill-notes-text {
            font-size: 12.5px;
            color: var(--slate-500);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .tenant-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }

        .tenant-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--primary-soft);
            border: 1px solid var(--primary-border);
            color: var(--primary);
            font-size: 12.5px;
            font-weight: 700;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .tenant-name {
            font-weight: 600;
            color: var(--slate-800);
        }

        .tenant-deleted {
            color: var(--slate-400);
            font-style: italic;
        }

        .amount-cell {
            font-weight: 700;
            font-size: 14px;
            color: var(--navy);
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .due-date-cell {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--slate-700);
            font-size: 13px;
            font-weight: 500;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .due-date-cell svg {
            width: 14px;
            height: 14px;
            color: var(--slate-400);
            flex-shrink: 0;
        }

        /* Status Badges */
        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status.belum_dibayar {
            background: var(--warning-bg);
            color: var(--warning);
            border: 1px solid var(--warning-border);
        }

        .status.dibayar {
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid var(--success-border);
        }

        .status.terlambat {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid var(--danger-border);
        }

        .btn-proof {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border: 1px solid var(--primary-border);
            border-radius: var(--radius-sm);
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.18s ease;
        }

        .btn-proof:hover {
            background: #dbeafe;
            border-color: #93c5fd;
            color: var(--primary-hover);
        }

        .btn-proof svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .no-proof-text {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12.5px;
            color: var(--slate-400);
            white-space: nowrap;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            white-space: nowrap;
        }

        /* Empty States */
        .empty-state {
            padding: 56px 24px;
            color: var(--slate-500);
            text-align: center;
            background: var(--slate-50);
            border: 1px dashed var(--slate-300);
            border-radius: var(--radius-lg);
            margin: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .empty-state-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid var(--slate-200);
            color: var(--slate-400);
            display: grid;
            place-items: center;
            margin-bottom: 14px;
        }

        .empty-state-icon svg {
            width: 22px;
            height: 22px;
        }

        .empty-state strong {
            display: block;
            color: var(--navy);
            font-size: 15px;
            margin-bottom: 4px;
            font-weight: 700;
        }

        .empty-state p {
            margin: 0;
            font-size: 13px;
            color: var(--slate-500);
            max-width: 380px;
            line-height: 1.55;
        }

        /* ====== MODAL TAMBAH / EDIT TAGIHAN ====== */
      .modal {
    position: fixed;
    inset: 0;
    z-index: 100;
    background: rgba(15, 23, 42, 0.52);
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
}

.modal.open {
    visibility: visible;
    pointer-events: auto;
}

.modal-content {
    background: var(--card-bg);
    width: 100%;
    max-width: 560px;
    padding: 28px;
    border-radius: var(--radius-xl);
    border: 1px solid var(--slate-200);
    box-shadow: var(--shadow-modal);
    position: relative;
    margin: auto;

    opacity: 1;
    transform: none;
}

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding-bottom: 18px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--slate-100);
        }

        .modal-content h2 {
            margin: 0 0 4px;
            font-size: 18.5px;
            font-weight: 700;
            color: var(--navy);
        }

        .modal-close-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid var(--slate-200);
            background: #ffffff;
            color: var(--slate-500);
            font-size: 18px;
            line-height: 1;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            transition: all 0.16s ease;
        }

        .modal-close-btn:hover {
            background: var(--slate-100);
            color: var(--navy);
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 16px;
        }

        .form-grid-2 .field {
            margin-bottom: 0;
        }

        .field label {
            font-weight: 600;
            font-size: 13px;
            color: var(--slate-700);
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            background: var(--card-bg);
            color: var(--navy);
            font-size: 13.5px;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
            outline: none;
        }

        .field input:hover,
        .field select:hover,
        .field textarea:hover {
            border-color: var(--slate-300);
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--slate-200);
        }

        /* ====== MODAL BUKTI TRANSFER (IMAGE PREVIEW VIEWER) ====== */
        .proof-modal {
            position: fixed;
            inset: 0;
            z-index: 3000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .proof-modal.open {
            visibility: visible;
            pointer-events: auto;
        }

        .proof-modal.show {
            opacity: 1;
        }

        .proof-modal-card {
            width: min(740px, 100%);
            max-height: 90vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 16px;
            box-shadow: var(--shadow-modal);
            opacity: 0;
            transform: translateY(24px) scale(0.93);
            transition: opacity 0.34s ease, transform 0.38s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: transform, opacity;
        }

        .proof-modal.show .proof-modal-card {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .proof-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            border-bottom: 1px solid var(--slate-200);
            background: #ffffff;
        }

        .proof-modal-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .proof-modal-badge {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--primary-soft);
            color: var(--primary);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .proof-modal-badge svg {
            width: 16px;
            height: 16px;
        }

        .proof-modal-head h3 {
            margin: 0;
            color: var(--navy);
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .proof-modal-close {
            width: 32px;
            height: 32px;
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            background: #ffffff;
            color: var(--slate-500);
            font-size: 20px;
            line-height: 1;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .proof-modal-close:hover {
            background: var(--slate-100);
            color: var(--navy);
        }

        .proof-modal-body {
            min-height: 240px;
            padding: 20px;
            overflow: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f172a;
        }

        .proof-modal-body img {
            display: block;
            max-width: 100%;
            max-height: 62vh;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);
        }

        .proof-modal-foot {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding: 14px 20px;
            border-top: 1px solid var(--slate-200);
            background: var(--slate-50);
        }

        .proof-modal-foot button {
            padding: 9px 15px;
            border: 1px solid var(--slate-300);
            border-radius: var(--radius-sm);
            background: #ffffff;
            color: var(--slate-700);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .proof-modal-foot button:hover {
            background: var(--slate-100);
            color: var(--navy);
        }

        .proof-modal-foot a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 15px;
            border: 1px solid var(--primary);
            border-radius: var(--radius-sm);
            background: var(--primary);
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.16s ease;
        }

        .proof-modal-foot a:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        @media (prefers-reduced-motion: reduce) {
            .proof-modal,
            .proof-modal-card,
            .modal,
            .modal-content {
                transition-duration: 0.01ms !important;
            }
        }

        /* ====== RESPONSIVE BREAKPOINTS ====== */
        @media (max-width: 1120px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .topbar { padding: 0 16px; }
            .sidebar { display: none; }
            .main { padding: 20px 16px 80px; }

            .page-heading {
                flex-direction: column;
                align-items: stretch;
                gap: 14px;
            }
            .page-heading .btn { width: 100%; }

            .filters {
                flex-direction: column;
                align-items: stretch;
                padding: 16px;
            }
            .filters select { width: 100%; }

            .form-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 560px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
            .proof-modal { padding: 12px; }
            .proof-modal-head,
            .proof-modal-foot { padding: 13px 16px; }
            .proof-modal-body { padding: 12px; }
        }
    </style>
</head>
<body>

@php
    $totalBillsCount = $bills->count();
    $totalBillsAmount = $bills->sum('amount');

    $paidBills = $bills->where('status', 'dibayar');
    $paidCount = $paidBills->count();
    $paidAmount = $paidBills->sum('amount');

    $unpaidBills = $bills->where('status', 'belum_dibayar');
    $unpaidCount = $unpaidBills->count();
    $unpaidAmount = $unpaidBills->sum('amount');

    $overdueBills = $bills->where('status', 'terlambat');
    $overdueCount = $overdueBills->count();
    $overdueAmount = $overdueBills->sum('amount');
@endphp

<header class="topbar">
    <a class="brand" href="{{ route('dashboard.pemilik') }}">
        <img src="{{ asset('images/alivare-logo.png') }}" alt="Logo Alivare">
    </a>
    @include('components.topbar-actions')
</header>

<div class="layout">
    <aside class="sidebar">
        @include('components.sidebar-menu')
    </aside>

    <main class="main">
        {{-- PAGE HEADER --}}
        <section class="page-heading">
            <div class="page-heading-text">
                <h1>Daftar Tagihan</h1>
                <p class="subtitle">Kelola tagihan sewa, pantau jatuh tempo, dan verifikasi pembayaran penyewa.</p>
            </div>
            <button class="btn btn-primary" type="button" onclick="openAddModal()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Tambah Tagihan
            </button>
        </section>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert" role="alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <ul style="margin:0;padding-left:18px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- SUMMARY CARDS --}}
        <section class="summary-grid" aria-label="Ringkasan Statistik Tagihan">
            <div class="summary-card">
                <div class="summary-card-top">
                    <div>
                        <span class="summary-label">Total Tagihan</span>
                        <span class="summary-value">{{ $totalBillsCount }}</span>
                    </div>
                    <div class="summary-icon blue" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    </div>
                </div>
                <div class="summary-foot">
                    <span>Total nominal</span>
                    <strong>Rp {{ number_format($totalBillsAmount, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-top">
                    <div>
                        <span class="summary-label">Total Tagihan Dibayar</span>
                        <span class="summary-value">{{ $paidCount }}</span>
                    </div>
                    <div class="summary-icon green" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                </div>
                <div class="summary-foot">
                    <span>Terkumpul</span>
                    <strong>Rp {{ number_format($paidAmount, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-top">
                    <div>
                        <span class="summary-label">Total Belum Dibayar</span>
                        <span class="summary-value">{{ $unpaidCount }}</span>
                    </div>
                    <div class="summary-icon amber" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                </div>
                <div class="summary-foot">
                    <span>Menunggu bayar</span>
                    <strong>Rp {{ number_format($unpaidAmount, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-top">
                    <div>
                        <span class="summary-label">Total Tagihan Terlambat</span>
                        <span class="summary-value">{{ $overdueCount }}</span>
                    </div>
                    <div class="summary-icon red" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </div>
                </div>
                <div class="summary-foot">
                    <span>Lewat jatuh tempo</span>
                    <strong>Rp {{ number_format($overdueAmount, 0, ',', '.') }}</strong>
                </div>
            </div>
        </section>

        {{-- TABEL TAGIHAN --}}
        <section class="panel">
            <div class="panel-header">
                <div class="panel-title-group">
                    <h2>Data Tagihan</h2>
                    <span class="count-pill" id="billCount">{{ $bills->count() }} tagihan</span>
                </div>
            </div>

            <div class="filters">
                <div class="filter-search-wrapper">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input id="searchBill" type="search" placeholder="Cari nama penyewa atau judul tagihan..." oninput="filterBills()">
                </div>

                <select id="statusFilter" onchange="filterBills()" aria-label="Filter status pembayaran">
                    <option value="">Semua Status</option>
                    <option value="belum_dibayar">Belum Dibayar</option>
                    <option value="dibayar">Dibayar</option>
                    <option value="terlambat">Terlambat</option>
                </select>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tagihan</th>
                            <th>Nama Penyewa</th>
                            <th>Nominal</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Bukti Transfer</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="billRows">
                        @forelse ($bills as $bill)
                            @php
                                $latestPayment = $bill->payments->first();
                                $tenantName = $bill->tenant->name ?? null;
                            @endphp
                            <tr class="bill-row"
                                data-search="{{ strtolower($bill->title.' '.($tenantName ?? '')) }}"
                                data-status="{{ $bill->status }}">
                                <td>
                                    <div class="bill-title-cell">
                                        <span class="bill-title-text">{{ $bill->title }}</span>
                                        @if ($bill->notes)
                                            <span class="bill-notes-text">{{ $bill->notes }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($tenantName)
                                        <div class="tenant-cell">
                                            <span class="tenant-avatar" aria-hidden="true">
                                                {{ strtoupper(substr($tenantName, 0, 1)) }}
                                            </span>
                                            <span class="tenant-name">{{ $tenantName }}</span>
                                        </div>
                                    @else
                                        <span class="tenant-deleted">Penyewa dihapus</span>
                                    @endif
                                </td>
                                <td class="amount-cell">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="due-date-cell">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        {{ $bill->due_date->format('d/m/Y') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status {{ $bill->status }}">
                                        @switch($bill->status)
                                            @case('dibayar') Dibayar @break
                                            @case('terlambat') Terlambat @break
                                            @default Belum Dibayar
                                        @endswitch
                                    </span>
                                </td>
                                <td>
                                    @if ($latestPayment && $latestPayment->proof_path)
                                        <button
                                            type="button"
                                            class="btn-proof"
                                            onclick="openBillProof(@js(asset('storage/' . $latestPayment->proof_path)), @js('Bukti Transfer - ' . $bill->title))">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                                <circle cx="8.5" cy="8.5" r="1.5" />
                                                <path d="m21 15-5-5L5 21" />
                                            </svg>
                                            Lihat Bukti
                                        </button>
                                    @else
                                        <span class="no-proof-text">Belum ada</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <button type="button" class="btn btn-secondary btn-sm"
                                            onclick="openEditModal({{ json_encode([
                                                'id' => $bill->id,
                                                'tenant_id' => $bill->tenant_id,
                                                'title' => $bill->title,
                                                'amount' => $bill->amount,
                                                'due_date' => $bill->due_date->format('Y-m-d'),
                                                'status' => $bill->status,
                                                'notes' => $bill->notes,
                                            ]) }})">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                            Edit
                                        </button>

                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="openDeleteModal('{{ route('bills.destroy', $bill) }}', @js($bill->title), 'Tagihan')">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyRow">
                                <td colspan="7" style="padding:0; border:0;">
                                    <div class="empty-state">
                                        <div class="empty-state-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                        </div>
                                        <strong>Belum ada data tagihan</strong>
                                        <p>Klik tombol <strong>Tambah Tagihan</strong> di kanan atas untuk mulai membuat tagihan penyewa.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        <tr id="noResults" style="display:none">
                            <td colspan="7" style="padding:0; border:0;">
                                <div class="empty-state">
                                    <div class="empty-state-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                                    </div>
                                    <strong>Pencarian tidak ditemukan</strong>
                                    <p>Tidak ada tagihan yang sesuai dengan kata kunci atau filter status yang Anda pilih.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<!-- MODAL TAMBAH / EDIT TAGIHAN -->
<div class="modal" id="billModal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h2 id="modalTitle">Tambah Tagihan</h2>
                <p class="subtitle" style="font-size:13px; margin-top:2px;">Lengkapi detail tagihan sewa penyewa di bawah ini.</p>
            </div>
            <button class="modal-close-btn" type="button" onclick="closeModal()" aria-label="Tutup modal">&times;</button>
        </div>

        <form id="billForm" method="POST" action="{{ route('bills.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="field">
                <label for="tenant_id">Penyewa *</label>
                <select id="tenant_id" name="tenant_id" required>
                    <option value="">Pilih penyewa</option>
                    @foreach ($tenants as $tenant)
                        <option value="{{ $tenant->id }}">
                            {{ $tenant->name ?? $tenant->user?->name }}
                        </option>
                    @endforeach
                </select>
                @if ($tenants->isEmpty())
                    <small class="subtitle" style="font-size:12px; margin-top:2px;">Belum ada penyewa aktif. Tambahkan penyewa terlebih dahulu.</small>
                @endif
            </div>

            <div class="field">
                <label for="title">Nama Tagihan *</label>
                <input id="title" name="title" type="text" placeholder="Contoh: Sewa kamar Oktober" maxlength="255" required>
            </div>

            <div class="form-grid-2" style="margin-bottom:16px;">
                <div class="field">
                    <label for="amount">Nominal (Rupiah) *</label>
                    <input id="amount" name="amount" type="number" min="1" step="1" placeholder="Contoh: 1500000" required>
                </div>

                <div class="field">
                    <label for="due_date">Tanggal Jatuh Tempo *</label>
                    <input id="due_date" name="due_date" type="date" required>
                </div>
            </div>

            <div class="field">
                <label for="status">Status Pembayaran *</label>
                <select id="status" name="status" required>
                    <option value="belum_dibayar">Belum Dibayar</option>
                    <option value="dibayar">Dibayar</option>
                    <option value="terlambat">Terlambat</option>
                </select>
            </div>

            <div class="field" style="margin-bottom:0;">
                <label for="notes">Catatan (opsional)</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Tambahkan catatan tagihan..."></textarea>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Tagihan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL LIHAT BUKTI TRANSFER PENYEWA -->
<div class="proof-modal" id="billProofModal" aria-hidden="true" onclick="if(event.target === this) closeBillProof()">
    <div class="proof-modal-card" role="dialog" aria-modal="true" aria-labelledby="billProofTitle">
        <div class="proof-modal-head">
            <div class="proof-modal-title-wrap">
                <span class="proof-modal-badge" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                </span>
                <h3 id="billProofTitle">Bukti Transfer</h3>
            </div>
            <button type="button" class="proof-modal-close" onclick="closeBillProof()" aria-label="Tutup">&times;</button>
        </div>
        <div class="proof-modal-body">
            <img id="billProofImage" src="" alt="Bukti transfer penyewa">
        </div>
        <div class="proof-modal-foot">
            <button type="button" onclick="closeBillProof()">Tutup</button>
            <a id="billProofNewTab" href="#" target="_blank" rel="noopener noreferrer">
                Buka di Tab Baru
            </a>
        </div>
    </div>
</div>

<script>
   
function animateBillProof(show = true) {
    const modal = document.getElementById('billProofModal');
    const card = modal?.querySelector('.proof-modal-card');

    if (!modal || !card) return;

    modal.getAnimations().forEach(a => a.cancel());
    card.getAnimations().forEach(a => a.cancel());

    if (show) {
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');

        modal.animate(
            [
                { opacity: 0 },
                { opacity: 1 }
            ],
            {
                duration: 300,
                easing: 'ease',
                fill: 'forwards'
            }
        );

        card.animate(
            [
                {
                    opacity: 0,
                    transform: 'translateY(28px) scale(.93)'
                },
                {
                    opacity: 1,
                    transform: 'translateY(0) scale(1)'
                }
            ],
            {
                duration: 400,
                easing: 'cubic-bezier(.16, 1, .3, 1)',
                fill: 'forwards'
            }
        );

    } else {
        const overlay = modal.animate(
            [
                { opacity: 1 },
                { opacity: 0 }
            ],
            {
                duration: 250,
                easing: 'ease',
                fill: 'forwards'
            }
        );

        const popup = card.animate(
            [
                {
                    opacity: 1,
                    transform: 'translateY(0) scale(1)'
                },
                {
                    opacity: 0,
                    transform: 'translateY(18px) scale(.95)'
                }
            ],
            {
                duration: 280,
                easing: 'ease-in',
                fill: 'forwards'
            }
        );

        Promise.all([overlay.finished, popup.finished])
            .then(() => {
                modal.classList.remove('open', 'show');
                modal.setAttribute('aria-hidden', 'true');

                overlay.cancel();
                popup.cancel();

                document.body.style.overflow = '';

                const image = document.getElementById('billProofImage');
                if (image) image.src = '';
            })
            .catch(() => {});
    }
}

function openBillProof(imageUrl, title) {
    const modal = document.getElementById('billProofModal');
    const image = document.getElementById('billProofImage');
    const heading = document.getElementById('billProofTitle');
    const newTab = document.getElementById('billProofNewTab');

    if (!modal || !image || !imageUrl) return;

    image.src = imageUrl;
    heading.textContent = title || 'Bukti Transfer';
    newTab.href = imageUrl;

    document.body.style.overflow = 'hidden';

    animateBillProof(true);
}

function closeBillProof() {
    const modal = document.getElementById('billProofModal');

    if (!modal || !modal.classList.contains('open')) return;

    animateBillProof(false);
}


function animateBillModal(show = true) {
    const modal = document.getElementById('billModal');
    const card = modal?.querySelector('.modal-content');

    if (!modal || !card) return;

    modal.getAnimations().forEach(a => a.cancel());
    card.getAnimations().forEach(a => a.cancel());

    if (show) {
        modal.classList.add('open');

        modal.animate(
            [{ opacity: 0 }, { opacity: 1 }],
            {
                duration: 280,
                easing: 'ease',
                fill: 'forwards'
            }
        );

        card.animate(
            [
                { opacity: 0, transform: 'translateY(24px) scale(.92)' },
                { opacity: 1, transform: 'translateY(0) scale(1)' }
            ],
            {
                duration: 380,
                easing: 'cubic-bezier(.16, 1, .3, 1)',
                fill: 'forwards'
            }
        );

    } else {
        const overlay = modal.animate(
            [{ opacity: 1 }, { opacity: 0 }],
            {
                duration: 250,
                easing: 'ease',
                fill: 'forwards'
            }
        );

        const popup = card.animate(
            [
                { opacity: 1, transform: 'translateY(0) scale(1)' },
                { opacity: 0, transform: 'translateY(16px) scale(.94)' }
            ],
            {
                duration: 280,
                easing: 'ease-in',
                fill: 'forwards'
            }
        );

        Promise.all([overlay.finished, popup.finished])
            .then(() => {
                modal.classList.remove('open', 'show');
                overlay.cancel();
                popup.cancel();
            })
            .catch(() => {});
    }
}

function openAddModal() {
    document.getElementById('billForm').reset();
    document.getElementById('billForm').action = @json(route('bills.store'));
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('modalTitle').textContent = 'Tambah Tagihan';

    animateBillModal(true);
}

function openEditModal(bill) {
    const form = document.getElementById('billForm');

    form.action = @json(url('/dashboard/pemilik/tagihan')) + '/' + bill.id;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('modalTitle').textContent = 'Edit Tagihan';

    document.getElementById('tenant_id').value = bill.tenant_id;
    document.getElementById('title').value = bill.title;
    document.getElementById('amount').value = bill.amount;
    document.getElementById('due_date').value = bill.due_date;
    document.getElementById('status').value = bill.status;
    document.getElementById('notes').value = bill.notes || '';

    animateBillModal(true);
}

function closeModal() {
    const modal = document.getElementById('billModal');

    if (!modal || !modal.classList.contains('open')) return;

    animateBillModal(false);
}

function filterBills() {
    const search = document.getElementById('searchBill').value.toLowerCase();
    const status = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('.bill-row');
    const countEl = document.getElementById('billCount');
    let visible = 0;

    rows.forEach(row => {
        const matchesSearch = row.dataset.search.includes(search);
        const matchesStatus = !status || row.dataset.status === status;
        const show = matchesSearch && matchesStatus;

        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    if (countEl) {
        countEl.textContent = visible + ' tagihan';
    }

    document.getElementById('noResults').style.display =
        rows.length > 0 && visible === 0 ? '' : 'none';
}

document.getElementById('billModal').addEventListener('click', function (event) {
    if (event.target === this) closeModal();
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeModal();
        closeBillProof();
    }
});

</script>
@include('components.delete-confirm-modal')
</body>
</html>