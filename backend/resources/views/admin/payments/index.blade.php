<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran | ALIVARE</title>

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
            --green-hover: #15803d;
            --green-soft: #f0fdf4;
            --green-border: #bbf7d0;
            --orange: #ea580c;
            --orange-soft: #fff7ed;
            --orange-border: #fed7aa;
            --red: #dc2626;
            --red-hover: #b91c1c;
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
            text-decoration: none;
            color: inherit;
        }

        button, textarea {
            font: inherit;
        }

        /* ====== MAIN LAYOUT ====== */
        .app {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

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
            margin-top: 2px;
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
            text-align: left;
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

        /* ====== ALERTS ====== */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 18px;
            border-radius: var(--radius-lg);
            margin-bottom: 22px;
            font-size: 13.5px;
            line-height: 1.5;
            box-shadow: var(--shadow-xs);
        }

        .alert svg {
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

        .alert-danger {
            background: var(--red-soft);
            border: 1px solid var(--red-border);
            color: #7f1d1d;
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

        /* ====== 3. PANEL & PAYMENT TABLE ====== */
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
            align-items: center;
            justify-content: space-between;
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

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13.5px;
            min-width: 1120px;
        }

        thead th {
            background: var(--slate-50);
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
            width: 54px;
            color: var(--slate-400);
            font-weight: 600;
            font-size: 12.5px;
            font-variant-numeric: tabular-nums;
        }

        /* Penghuni Cell */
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

        /* Tagihan Info */
        .bill-id-chip {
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

        /* Nominal */
        .amount-cell {
            font-weight: 700;
            font-size: 14px;
            color: var(--navy);
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        /* Metode Pembayaran */
        .method-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 7px;
            background: var(--slate-100);
            border: 1px solid var(--slate-200);
            color: var(--slate-700);
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* Tanggal Bayar */
        .date-cell {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
            color: var(--slate-700);
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .date-cell svg {
            width: 14px;
            height: 14px;
            color: var(--slate-400);
            flex-shrink: 0;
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

        .status-pending {
            background: var(--orange-soft);
            color: #c2410c;
            border: 1px solid var(--orange-border);
        }

        .status-approved {
            background: var(--green-soft);
            color: #15803d;
            border: 1px solid var(--green-border);
        }

        .status-rejected {
            background: var(--red-soft);
            color: #b91c1c;
            border: 1px solid var(--red-border);
        }

        /* Tombol Lihat Bukti */
        .receipt-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 8px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--blue);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.16s ease;
        }

        .receipt-btn:hover {
            background: #dbeafe;
            border-color: #93c5fd;
            transform: translateY(-1px);
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.14);
        }

        .receipt-btn svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        /* Form & Tombol Verifikasi */
        .verify-form {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 215px;
        }

        .note-input {
            width: 100%;
            min-height: 54px;
            padding: 8px 10px;
            border: 1px solid var(--slate-300);
            border-radius: 8px;
            background: var(--white);
            color: var(--navy);
            font-size: 12px;
            line-height: 1.4;
            resize: vertical;
            transition: border-color 0.16s ease, box-shadow 0.16s ease;
        }

        .note-input::placeholder {
            color: var(--slate-400);
        }

        .note-input:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .verify-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 12px;
            border: 1px solid transparent;
            border-radius: 8px;
            color: var(--white);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.16s ease, transform 0.12s ease, box-shadow 0.16s ease;
        }

        .btn svg {
            width: 13.5px;
            height: 13.5px;
            flex-shrink: 0;
        }

        .btn-approve {
            background: var(--green);
            box-shadow: 0 1px 3px rgba(22, 163, 74, 0.22);
        }

        .btn-approve:hover {
            background: var(--green-hover);
            transform: translateY(-1px);
        }

        .btn-reject {
            background: var(--red);
            box-shadow: 0 1px 3px rgba(220, 38, 38, 0.22);
        }

        .btn-reject:hover {
            background: var(--red-hover);
            transform: translateY(-1px);
        }

        .verified-meta {
            display: flex;
            flex-direction: column;
            gap: 3px;
            max-width: 220px;
            white-space: normal;
        }

        .verified-note {
            font-size: 12.5px;
            font-weight: 500;
            color: var(--slate-700);
            line-height: 1.4;
        }

        .verified-time {
            font-size: 11.5px;
            color: var(--slate-400);
            font-variant-numeric: tabular-nums;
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

        /* ====== MODAL LIGHTBOX BUKTI PEMBAYARAN ====== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15, 23, 42, 0.58);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.24s ease, visibility 0.24s ease;
        }

        .modal-overlay.show {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .modal-card {
            width: 100%;
            max-width: 700px;
            background: var(--white);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-xl);
            box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            transform: scale(0.93) translateY(14px);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modal-overlay.show .modal-card {
            transform: scale(1) translateY(0);
        }

        .modal-head {
            padding: 18px 22px;
            border-bottom: 1px solid var(--slate-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .modal-head h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--navy);
        }

        .modal-close-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid var(--slate-200);
            background: var(--white);
            color: var(--slate-500);
            display: grid;
            place-items: center;
            cursor: pointer;
            font-size: 20px;
            line-height: 1;
            transition: all 0.15s ease;
        }

        .modal-close-btn:hover {
            background: var(--slate-100);
            color: var(--navy);
        }

        .modal-body {
            padding: 18px 22px;
        }

        .lightbox-img-wrap {
            background: var(--navy);
            border-radius: 12px;
            padding: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 280px;
            max-height: 65vh;
            overflow: auto;
        }

        .lightbox-img-wrap img {
            max-width: 100%;
            max-height: 60vh;
            border-radius: 8px;
            object-fit: contain;
            transition: transform 0.22s ease;
            cursor: zoom-in;
        }

        .lightbox-img-wrap img.zoomed {
            transform: scale(1.45);
            cursor: zoom-out;
        }

        .modal-foot {
            padding: 14px 22px;
            background: var(--slate-50);
            border-top: 1px solid var(--slate-200);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .modal-foot .btn {
            height: 38px;
            padding: 0 16px;
            font-size: 13px;
        }

        .modal-foot .btn-secondary {
            background: var(--white);
            color: var(--slate-700);
            border-color: var(--slate-300);
        }

        .modal-foot .btn-secondary:hover {
            background: var(--slate-100);
            color: var(--navy);
        }

        .modal-foot .btn-primary {
            background: var(--blue);
            color: var(--white);
        }

        .modal-foot .btn-primary:hover {
            background: var(--blue-hover);
        }

        /* ====== RESPONSIVE ====== */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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
            .panel-footer {
                padding: 16px;
            }
        }

        @media (max-width: 600px) {
            .modal-overlay {
                padding: 12px;
            }

            .modal-foot {
                flex-wrap: wrap;
            }
        }


        /* ===== POPUP KONFIRMASI PERSETUJUAN ADMIN ===== */
        .approval-confirm-overlay {
            position: fixed;
            inset: 0;
            z-index: 10001;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, .58);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity .24s ease, visibility .24s ease;
        }
        .approval-confirm-overlay.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        .approval-confirm-card {
            width: 100%;
            max-width: 400px;
            padding: 22px 20px 20px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 24px 60px rgba(15, 23, 42, .24);
            text-align: center;
            transform: translateY(14px) scale(.94);
            opacity: 0;
            transition: transform .28s cubic-bezier(.16, 1, .3, 1), opacity .22s ease;
        }
        .approval-confirm-overlay.is-open .approval-confirm-card {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
        .approval-confirm-overlay.is-closing {
            opacity: 0;
            pointer-events: none;
        }
        .approval-confirm-overlay.is-closing .approval-confirm-card {
            transform: translateY(10px) scale(.95);
            opacity: 0;
        }
        .approval-confirm-icon {
            width: 46px;
            height: 46px;
            margin: 0 auto 12px;
            display: grid;
            place-items: center;
            border: 1px solid #bfdbfe;
            border-radius: 50%;
            background: #eff6ff;
            color: #2563eb;
        }
        .approval-confirm-icon svg {
            width: 22px;
            height: 22px;
        }
        /* Animasi ikon dijalankan setiap popup dibuka */
        .approval-confirm-icon.is-animating {
            animation: approvalIconPop .55s cubic-bezier(.16, 1, .3, 1) both;
        }
        .approval-confirm-icon.is-animating svg rect {
            transform-box: fill-box;
            transform-origin: center;
            animation: approvalCheckBox .42s ease both;
        }
        .approval-confirm-icon.is-animating svg path {
            stroke-dasharray: 22;
            stroke-dashoffset: 22;
            animation: approvalCheckStroke .48s ease .24s forwards;
        }
        .approval-confirm-title {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 16px;
            font-weight: 750;
        }
        .approval-confirm-message {
            max-width: 315px;
            margin: 0 auto 18px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }
        .approval-confirm-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .approval-confirm-actions button {
            min-height: 38px;
            padding: 9px 12px;
            border-radius: 8px;
            font: inherit;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
            transition: transform .15s ease, background .15s ease, box-shadow .15s ease;
        }
        .approval-confirm-back {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
        }
        .approval-confirm-back:hover { background: #f8fafc; }
        .approval-confirm-yes {
            border: 1px solid #15803d;
            background: #15803d;
            color: #fff;
            box-shadow: 0 2px 5px rgba(22, 163, 74, .2);
        }
        .approval-confirm-yes:hover {
            background: #166534;
            transform: translateY(-1px);
        }
        .approval-confirm-actions button:disabled {
            cursor: wait;
            opacity: .65;
        }
        @keyframes approvalIconPop {
            0% { opacity: 0; transform: scale(.55) rotate(-12deg); }
            70% { opacity: 1; transform: scale(1.12) rotate(3deg); }
            100% { opacity: 1; transform: scale(1) rotate(0); }
        }
        @keyframes approvalCheckBox {
            0% { opacity: 0; transform: scale(.65) rotate(-8deg); }
            70% { opacity: 1; transform: scale(1.12) rotate(2deg); }
            100% { opacity: 1; transform: scale(1) rotate(0); }
        }
        @keyframes approvalCheckStroke {
            0% { stroke-dashoffset: 22; }
            100% { stroke-dashoffset: 0; }
        }
        @media (max-width: 480px) {
            .approval-confirm-card { padding: 20px 16px 16px; }
            .approval-confirm-actions { grid-template-columns: 1fr; }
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
                    <button class="avatar"
                            id="accountMenuButton"
                            type="button"
                            aria-expanded="false"
                            aria-controls="accountDropdown">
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
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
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
                                    <svg viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2"
                                         stroke-linecap="round" stroke-linejoin="round">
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

        <div class="content">

            <!-- 1. PAGE HEADER -->
            <section class="page-header">
                <div>
                    <h1 class="page-title">Verifikasi Pembayaran</h1>
                    <p class="page-description">
                        Periksa bukti transfer dan kelola persetujuan pembayaran tagihan penghuni ALIVARE.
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

            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- 2. STATISTIC CARDS -->
            <section class="stats-grid" aria-label="Ringkasan Statistik Pembayaran">

                <article class="stat-card accent-blue">
                    <div class="stat-body">
                        <span class="stat-label">Total Pembayaran</span>
                        <div class="stat-value">
                            {{ number_format($stats['total'], 0, ',', '.') }}
                        </div>
                        <div class="stat-note">Seluruh transaksi masuk</div>
                    </div>
                    <div class="stat-icon blue" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <path d="M2 10h20"/>
                            <path d="M6 15h4"/>
                        </svg>
                    </div>
                </article>

                <article class="stat-card accent-orange">
                    <div class="stat-body">
                        <span class="stat-label">Menunggu Verifikasi</span>
                        <div class="stat-value">
                            {{ number_format($stats['pending'], 0, ',', '.') }}
                        </div>
                        <div class="stat-note">Perlu tinjauan bukti transfer</div>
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
                        <span class="stat-label">Disetujui</span>
                        <div class="stat-value">
                            {{ number_format($stats['approved'], 0, ',', '.') }}
                        </div>
                        <div class="stat-note">Pembayaran tervalidasi sah</div>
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
                        <span class="stat-label">Ditolak</span>
                        <div class="stat-value">
                            {{ number_format($stats['rejected'], 0, ',', '.') }}
                        </div>
                        <div class="stat-note">Bukti pembayaran tidak valid</div>
                    </div>
                    <div class="stat-icon red" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                    </div>
                </article>

            </section>

            <!-- 3. PANEL DAFTAR PEMBAYARAN -->
            <section class="panel">

                <div class="panel-header">
                    <div class="panel-title-group">
                        <h2>Daftar Pembayaran Penghuni</h2>
                        <p class="panel-description">
                            Tinjau bukti pembayaran sebelum menyetujui atau menolaknya.
                        </p>
                    </div>

                    <span class="panel-badge">
                        Menampilkan {{ $payments->count() }} dari {{ number_format($payments->total(), 0, ',', '.') }} pembayaran
                    </span>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th class="col-no">No.</th>
                                <th>Penghuni</th>
                                <th>Tagihan</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Tanggal Bayar</th>
                                <th>Bukti Transfer</th>
                                <th>Status</th>
                                <th>Verifikasi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($payments as $index => $payment)

                                @php
                                    $statusLabels = [
                                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                        'disetujui' => 'Disetujui',
                                        'ditolak' => 'Ditolak',
                                    ];

                                    $statusClasses = [
                                        'menunggu_verifikasi' => 'status-pending',
                                        'disetujui' => 'status-approved',
                                        'ditolak' => 'status-rejected',
                                    ];

                                    $methodLabels = [
                                        'transfer_bank' => 'Transfer Bank',
                                        'transfer_ewallet' => 'E-Wallet',
                                    ];

                                    $tenantName = $payment->bill->tenant->name ?? 'Penghuni';
                                    $nameParts = preg_split('/\s+/', trim($tenantName));
                                    $tenantInitials = strtoupper(
                                        substr($nameParts[0] ?? 'P', 0, 1) .
                                        (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : '')
                                    );
                                @endphp

                                <tr>
                                    <td class="col-no">
                                        {{ $payments->firstItem() + $index }}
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
                                                    {{ $payment->bill->tenant->user->email ?? '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="primary-text">
                                            {{ $payment->bill->title ?? '-' }}
                                        </span>
                                        <span class="bill-id-chip">
                                            ID Tagihan #{{ $payment->bill_id }}
                                        </span>
                                    </td>

                                    <td class="amount-cell">
                                        Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="method-chip">
                                            {{ $methodLabels[$payment->payment_method] ?? $payment->payment_method }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="date-cell">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                                <line x1="16" y1="2" x2="16" y2="6"/>
                                                <line x1="8" y1="2" x2="8" y2="6"/>
                                                <line x1="3" y1="10" x2="21" y2="10"/>
                                            </svg>
                                            <span>{{ $payment->paid_at?->format('d/m/Y') ?? '-' }}</span>
                                        </span>
                                    </td>

                                    <td>
                                        @if($payment->proof_path)
                                            <button
                                                type="button"
                                                class="receipt-btn"
                                                data-url="{{ asset('storage/'.$payment->proof_path) }}"
                                                data-title="Bukti Pembayaran - {{ $payment->bill->title ?? 'Pembayaran' }}"
                                                onclick="openPaymentProof(this.dataset.url, this.dataset.title)"
                                            >
                                                <svg viewBox="0 0 24 24" fill="none"
                                                     stroke="currentColor" stroke-width="2"
                                                     stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                                    <polyline points="21 15 16 10 5 21"/>
                                                </svg>
                                                <span>Lihat Bukti</span>
                                            </button>
                                        @else
                                            <span class="secondary-text">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="status-badge {{ $statusClasses[$payment->status] ?? 'status-pending' }}">
                                            <span class="status-dot" aria-hidden="true"></span>
                                            <span>{{ $statusLabels[$payment->status] ?? $payment->status }}</span>
                                        </span>
                                    </td>

                                    <td>
                                        @if($payment->status === 'menunggu_verifikasi')

                                            <form method="POST"
                                                  action="{{ route('admin.payments.decide', $payment->id) }}"
                                                  class="verify-form">

                                                @csrf
                                                @method('PUT')

                                                <textarea
                                                    name="admin_note"
                                                    class="note-input"
                                                    placeholder="Catatan Admin (opsional)"></textarea>

                                                <div class="verify-actions">
                                                    <button
                                                        type="submit"
                                                        name="decision"
                                                        value="disetujui"
                                                        class="btn btn-approve">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                                            <polyline points="20 6 9 17 4 12"/>
                                                        </svg>
                                                        <span>Setujui</span>
                                                    </button>

                                                    <button
                                                        type="submit"
                                                        name="decision"
                                                        value="ditolak"
                                                        class="btn btn-reject"
                                                        onclick="return confirm('Tolak pembayaran ini?')">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                                            <line x1="18" y1="6" x2="6" y2="18"/>
                                                            <line x1="6" y1="6" x2="18" y2="18"/>
                                                        </svg>
                                                        <span>Tolak</span>
                                                    </button>
                                                </div>
                                            </form>

                                        @else

                                            <div class="verified-meta">
                                                <span class="verified-note">
                                                    {{ $payment->admin_note ?? 'Tidak ada catatan' }}
                                                </span>

                                                <span class="verified-time">
                                                    {{ $payment->verified_at?->format('d/m/Y H:i') ?? '-' }}
                                                </span>
                                            </div>

                                        @endif
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <div class="empty-icon" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                                                    <path d="M2 10h20"/>
                                                    <path d="M6 15h4"/>
                                                </svg>
                                            </div>
                                            <h3>Belum ada data pembayaran</h3>
                                            <p>Pembayaran yang diunggah oleh penghuni akan muncul di tabel ini untuk diverifikasi.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($payments->total() > 0)
                    <div class="panel-footer">
                        <span class="pagination-summary">
                            Menampilkan {{ $payments->firstItem() ?? 0 }} – {{ $payments->lastItem() ?? 0 }} dari {{ number_format($payments->total(), 0, ',', '.') }} pembayaran
                        </span>

                        @if($payments->hasPages())
                            <div class="pagination">
                                {{ $payments->links() }}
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

<!-- MODAL LIGHTBOX BUKTI PEMBAYARAN -->
<div class="modal-overlay"
     id="paymentProofModal"
     aria-hidden="true">

    <div class="modal-card"
         role="dialog"
         aria-modal="true"
         aria-labelledby="paymentProofTitle">

        <div class="modal-head">
            <h3 id="paymentProofTitle">Bukti Pembayaran</h3>

            <button type="button"
                    class="modal-close-btn"
                    onclick="closePaymentProof()"
                    aria-label="Tutup">
                &times;
            </button>
        </div>

        <div class="modal-body">
            <div class="lightbox-img-wrap">
                <img
                    id="paymentProofImage"
                    src=""
                    alt="Bukti Pembayaran"
                    onclick="this.classList.toggle('zoomed')"
                    title="Klik gambar untuk memperbesar atau memperkecil"
                >
            </div>
        </div>

        <div class="modal-foot">
            <button type="button"
                    class="btn btn-secondary"
                    onclick="togglePaymentZoom()">
                Zoom Gambar
            </button>

            <a id="paymentProofNewTab"
               href="#"
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-primary">
                Buka di Tab Baru
            </a>
        </div>

    </div>
</div>

<!-- POPUP KONFIRMASI PERSETUJUAN ADMIN -->
<div class="approval-confirm-overlay" id="approvalConfirmModal" aria-hidden="true">
    <div class="approval-confirm-card" role="dialog" aria-modal="true" aria-labelledby="approvalConfirmTitle">
        <div class="approval-confirm-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="4"></rect>
                <path d="m7.5 12.5 3 3 6-7"></path>
            </svg>
        </div>
        <h3 class="approval-confirm-title" id="approvalConfirmTitle">Konfirmasi Persetujuan</h3>
        <p class="approval-confirm-message">
            Pastikan bukti transfer dan nominal pembayaran sudah sesuai. Apakah Anda yakin ingin menyetujui pembayaran ini?
        </p>
        <div class="approval-confirm-actions">
            <button type="button" class="approval-confirm-back" id="approvalConfirmBack">Periksa Kembali</button>
            <button type="button" class="approval-confirm-yes" id="approvalConfirmYes">Ya, Setujui Pembayaran</button>
        </div>
    </div>
</div>

<script>
    function openPaymentProof(imageUrl, titleText) {
        const modal = document.getElementById('paymentProofModal');
        const image = document.getElementById('paymentProofImage');
        const title = document.getElementById('paymentProofTitle');
        const newTab = document.getElementById('paymentProofNewTab');

        image.classList.remove('zoomed');
        image.src = imageUrl;
        title.textContent = titleText || 'Bukti Pembayaran';
        newTab.href = imageUrl;

        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closePaymentProof() {
        const modal = document.getElementById('paymentProofModal');
        const image = document.getElementById('paymentProofImage');

        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        image.classList.remove('zoomed');
        document.body.style.overflow = '';
    }

    function togglePaymentZoom() {
        document.getElementById('paymentProofImage')
            .classList.toggle('zoomed');
    }

    document.getElementById('paymentProofModal')
        .addEventListener('click', function(event) {
            if (event.target === this) {
                closePaymentProof();
            }
        });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closePaymentProof();
        }
    });

    // DROPDOWN PROFIL ADMIN
    const accBtn = document.getElementById('accountMenuButton');
    const accDrop = document.getElementById('accountDropdown');

    if (accBtn && accDrop) {
        accBtn.addEventListener('click', function (event) {
            event.stopPropagation();

            accDrop.hidden = !accDrop.hidden;

            accBtn.setAttribute(
                'aria-expanded',
                String(!accDrop.hidden)
            );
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
    }


    // POPUP CUSTOM KONFIRMASI PERSETUJUAN PEMBAYARAN
    (function () {
        const modal = document.getElementById('approvalConfirmModal');
        const backButton = document.getElementById('approvalConfirmBack');
        const yesButton = document.getElementById('approvalConfirmYes');
        let pendingForm = null;
        let pendingSubmitter = null;
        let allowApprovalSubmit = false;
        let closeTimer = null;

        if (!modal || !backButton || !yesButton) return;

        function openApprovalConfirm(form, submitter) {
            pendingForm = form;
            pendingSubmitter = submitter;
            modal.classList.remove('is-closing');

            // Ulangi animasi ikon setiap kali popup dibuka.
            const icon = modal.querySelector('.approval-confirm-icon');
            if (icon) {
                icon.classList.remove('is-animating');
                void icon.offsetWidth;
                icon.classList.add('is-animating');
            }

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeApprovalConfirm() {
            if (!modal.classList.contains('is-open')) return;
            modal.classList.add('is-closing');
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            const icon = modal.querySelector('.approval-confirm-icon');
            if (icon) icon.classList.remove('is-animating');
            window.clearTimeout(closeTimer);
            closeTimer = window.setTimeout(function () {
                modal.classList.remove('is-closing');
                document.body.style.overflow = '';
            }, 250);
            pendingForm = null;
            pendingSubmitter = null;
            yesButton.disabled = false;
            yesButton.textContent = 'Ya, Setujui Pembayaran';
        }

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!form.matches('.verify-form')) return;

            if (allowApprovalSubmit) {
                allowApprovalSubmit = false;
                return;
            }

            const submitter = event.submitter;
            if (!submitter || submitter.name !== 'decision' || submitter.value !== 'disetujui') return;

            event.preventDefault();
            openApprovalConfirm(form, submitter);
        }, true);

        backButton.addEventListener('click', closeApprovalConfirm);

        yesButton.addEventListener('click', function () {
            if (!pendingForm || !pendingSubmitter) return;

            yesButton.disabled = true;
            yesButton.textContent = 'Memproses...';
            allowApprovalSubmit = true;

            // Tutup popup lalu kirim form dengan tombol Setujui sebagai submitter,
            // sehingga field decision=disetujui tetap terkirim ke Laravel.
            modal.classList.add('is-closing');
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';

            const formToSubmit = pendingForm;
            const buttonToSubmit = pendingSubmitter;
            pendingForm = null;
            pendingSubmitter = null;

            window.setTimeout(function () {
                formToSubmit.requestSubmit(buttonToSubmit);
            }, 180);
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeApprovalConfirm();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                closeApprovalConfirm();
            }
        });
    })();

</script>

</body>
</html>