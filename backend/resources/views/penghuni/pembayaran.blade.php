@extends('penghuni.layout')

@section('title', 'Pembayaran')

@section('content')

@php
    $totalBillsCount = $bills->count();
    $paidBillsCount = $bills->where('status', 'dibayar')->count();
    $unpaidBillsCount = $bills->where('status', '!=', 'dibayar')->count();
@endphp

<style>
    /* ====== ISOLATED SCOPED STYLES FOR PENGHUNI PEMBAYARAN ====== */
    .alivare-pay-page {
        width: 100%;
        max-width: 1240px;
        margin: 0 auto;
        color: #0f172a;
    }

    .alivare-pay-page * {
        box-sizing: border-box;
    }

    /* 1. HEADER & TOTAL UNPAID HERO */
    .alivare-pay-header {
        display: flex;
        justify-content: space-between;
        align-items: stretch;
        gap: 20px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .alivare-pay-title-wrap {
        display: flex;
        flex-direction: column;
        justify-content: center;
        flex: 1;
        min-width: 260px;
    }

    .alivare-pay-title-wrap h1 {
        margin: 0 0 6px;
        font-size: 26px;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.025em;
        line-height: 1.25;
    }

    .alivare-pay-title-wrap .alivare-pay-subtitle {
        margin: 0;
        font-size: 14px;
        color: #64748b;
        line-height: 1.5;
    }

    .alivare-pay-hero-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        min-width: 280px;
        padding: 18px 22px;
        background: linear-gradient(135deg, #ffffff 0%, #eff6ff 100%);
        border: 1px solid #bfdbfe;
        border-left: 4px solid #2563eb;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.06);
    }

    .alivare-pay-hero-info span {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 5px;
    }

    .alivare-pay-hero-info strong {
        display: block;
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .alivare-pay-hero-icon {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        background: #2563eb;
        color: #ffffff;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.22);
    }

    .alivare-pay-hero-icon svg {
        width: 21px;
        height: 21px;
    }

    /* 2. SUMMARY STATS GRID */
    .alivare-pay-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .alivare-pay-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .alivare-pay-stat-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px -4px rgba(15, 23, 42, 0.07);
    }

    .alivare-pay-stat-meta span {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
    }

    .alivare-pay-stat-meta strong {
        display: block;
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        font-variant-numeric: tabular-nums;
        line-height: 1.2;
    }

    .alivare-pay-stat-badge {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .alivare-pay-stat-badge svg {
        width: 19px;
        height: 19px;
    }

    .alivare-pay-stat-badge.blue {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    .alivare-pay-stat-badge.green {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }

    .alivare-pay-stat-badge.orange {
        background: #fff7ed;
        color: #ea580c;
        border: 1px solid #fed7aa;
    }

    /* 3. ALERTS */
    .alivare-pay-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
        padding: 14px 18px;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.5;
    }

    .alivare-pay-notice svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .alivare-pay-notice.success {
        color: #14532d;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .alivare-pay-notice.error {
        color: #7f1d1d;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    .alivare-pay-notice ul {
        margin: 6px 0 0;
        padding-left: 18px;
    }

    /* 4. PANEL & TABLE */
    .alivare-pay-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .alivare-pay-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 18px 24px;
        border-bottom: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }

    .alivare-pay-panel-title h2 {
        margin: 0 0 2px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 700;
    }

    .alivare-pay-panel-title p {
        margin: 0;
        color: #64748b;
        font-size: 12.5px;
    }

    .alivare-pay-count-pill {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 99px;
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .alivare-pay-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .alivare-pay-table {
        width: 100%;
        min-width: 780px;
        border-collapse: collapse;
        text-align: left;
    }

    .alivare-pay-table th {
        padding: 13px 20px;
        background: #f8fafc;
        color: #64748b;
        text-transform: uppercase;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .alivare-pay-table td {
        padding: 18px 20px;
        color: #334155;
        font-size: 13.5px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .alivare-pay-table tbody tr {
        transition: background-color 0.16s ease;
    }

    .alivare-pay-table tbody tr:last-child td {
        border-bottom: none;
    }

    .alivare-pay-table tbody tr:hover {
        background: #f8fafc;
    }

    /* Kolom Tagihan */
    .alivare-bill-col {
        min-width: 220px;
    }

    .alivare-bill-title {
        display: block;
        color: #0f172a;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.35;
    }

    .alivare-bill-note {
        display: block;
        margin-top: 4px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.45;
    }

    /* Kolom Jatuh Tempo */
    .alivare-due-date {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 500;
        color: #475569;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .alivare-due-date svg {
        width: 14px;
        height: 14px;
        color: #94a3b8;
        flex-shrink: 0;
    }

    .alivare-due-date.is-overdue {
        color: #dc2626;
        font-weight: 600;
    }

    .alivare-due-date.is-overdue svg {
        color: #dc2626;
    }

    /* Kolom Jumlah */
    .alivare-bill-amount {
        display: inline-block;
        color: #0f172a;
        font-size: 14px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    /* Kolom Status */
    .alivare-status-stack {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .alivare-pay-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        text-transform: capitalize;
    }

    .alivare-pay-badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    /* Lunas: hijau */
    .alivare-pay-badge.dibayar {
        color: #15803d;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    /* Belum dibayar: oranye */
    .alivare-pay-badge.belum_dibayar {
        color: #c2410c;
        background: #fff7ed;
        border: 1px solid #fed7aa;
    }

    /* Menunggu verifikasi: biru */
    .alivare-pay-badge.menunggu_verifikasi {
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
    }

    /* Ditolak & Terlambat: merah */
    .alivare-pay-badge.ditolak,
    .alivare-pay-badge.terlambat {
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    .alivare-pay-badge.default {
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    /* Tombol Lihat Struk */
    .alivare-receipt-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        color: #2563eb;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        transition: all 0.16s ease;
    }

    .alivare-receipt-link svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .alivare-receipt-link:hover {
        background: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.2);
    }

    /* Kolom Aksi */
    .alivare-action-col {
        min-width: 210px;
    }

    .alivare-action-muted {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        font-size: 12.5px;
        line-height: 1.45;
    }

    .alivare-action-muted svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .alivare-action-muted.is-paid svg {
        color: #16a34a;
    }

    .alivare-action-muted.is-verifying svg {
        color: #2563eb;
    }

    /* Box Penolakan */
    .alivare-rejection-box {
        margin-bottom: 10px;
        padding: 10px 12px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-left: 3px solid #dc2626;
        border-radius: 8px;
        max-width: 280px;
    }

    .alivare-rejection-box strong {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 3px;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 700;
    }

    .alivare-rejection-box p {
        margin: 0;
        color: #7f1d1d;
        font-size: 11.5px;
        line-height: 1.45;
    }

    /* Tombol Buka Modal Bayar / Kirim Ulang */
    .alivare-open-pay-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        color: #ffffff;
        background: #2563eb;
        border: 1px solid #2563eb;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: 0 2px 5px rgba(37, 99, 235, 0.2);
        transition: all 0.18s ease;
    }

    .alivare-open-pay-btn svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .alivare-open-pay-btn:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(37, 99, 235, 0.26);
    }

    .alivare-open-pay-btn.is-resubmit {
        background: #dc2626;
        border-color: #dc2626;
        box-shadow: 0 2px 5px rgba(220, 38, 38, 0.2);
    }

    .alivare-open-pay-btn.is-resubmit:hover {
        background: #b91c1c;
        border-color: #b91c1c;
        box-shadow: 0 5px 12px rgba(220, 38, 38, 0.26);
    }

    /* Empty State */
    .alivare-empty-state {
        padding: 52px 24px !important;
        text-align: center;
    }

    .alivare-empty-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 12px;
        border-radius: 12px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #2563eb;
        display: grid;
        place-items: center;
    }

    .alivare-empty-icon svg {
        width: 22px;
        height: 22px;
    }

    .alivare-empty-state strong {
        display: block;
        color: #0f172a;
        font-size: 15px;
        margin-bottom: 4px;
    }

    .alivare-empty-state p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    /* ====== 5. PAYMENT MODAL ====== */
    .alivare-pay-modal {
        position: fixed;
        inset: 0;
        z-index: 1200;
        background: rgba(15, 23, 42, 0.56);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        overflow-y: auto;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.24s ease, visibility 0.24s ease;
    }

    .alivare-pay-modal.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .alivare-pay-modal-dialog {
        width: 100%;
        max-width: 500px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.24);
        overflow: hidden;
        margin: auto;
        transform: scale(0.94) translateY(12px);
        transition: transform 0.26s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .alivare-pay-modal.is-open .alivare-pay-modal-dialog {
        transform: scale(1) translateY(0);
    }

    .alivare-pay-modal-head {
        padding: 18px 22px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .alivare-pay-modal-head h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
    }

    .alivare-pay-modal-close {
        width: 32px;
        height: 32px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #ffffff;
        color: #64748b;
        font-size: 20px;
        line-height: 1;
        display: grid;
        place-items: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .alivare-pay-modal-close:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .alivare-pay-modal-body {
        padding: 20px 22px 22px;
    }

    /* Ringkasan Tagihan di Modal */
    .alivare-pay-bill-summary {
        padding: 14px 16px;
        margin-bottom: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 3.5px solid #2563eb;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .alivare-pay-bill-summary-info span {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 3px;
    }

    .alivare-pay-bill-summary-info strong {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }

    .alivare-pay-bill-summary-amount {
        font-size: 17px;
        font-weight: 800;
        color: #2563eb;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    /* Form Controls */
    .alivare-form-group {
        margin-bottom: 16px;
    }

    .alivare-form-group label {
        display: block;
        margin-bottom: 7px;
        color: #1e293b;
        font-size: 13px;
        font-weight: 600;
    }

    .alivare-form-group select,
    .alivare-form-group input[type="date"] {
        display: block;
        width: 100%;
        height: 42px;
        padding: 0 13px;
        color: #0f172a;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font-size: 13.5px;
        outline: none;
        transition: border-color 0.16s ease, box-shadow 0.16s ease;
    }

    .alivare-form-group select:focus,
    .alivare-form-group input[type="date"]:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    /* Modern Upload Zone */
    .alivare-upload-zone {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 20px 16px;
        background: #f8fafc;
        border: 1.5px dashed #93c5fd;
        border-radius: 11px;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .alivare-upload-zone:hover,
    .alivare-upload-zone.has-file {
        background: #eff6ff;
        border-color: #2563eb;
    }

    .alivare-upload-zone input[type="file"] {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .alivare-upload-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #bfdbfe;
        color: #2563eb;
        display: grid;
        place-items: center;
        margin-bottom: 8px;
    }

    .alivare-upload-icon svg {
        width: 18px;
        height: 18px;
    }

    .alivare-upload-primary {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 3px;
    }

    .alivare-upload-primary span {
        color: #2563eb;
        text-decoration: underline;
    }

    .alivare-upload-hint {
        font-size: 11.5px;
        color: #64748b;
        line-height: 1.45;
    }

    .alivare-upload-filename {
        display: none;
        margin-top: 8px;
        padding: 4px 10px;
        border-radius: 6px;
        background: #ffffff;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 600;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .alivare-upload-zone.has-file .alivare-upload-filename {
        display: inline-block;
    }

    .alivare-modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
    }

    .alivare-btn-cancel {
        height: 41px;
        padding: 0 16px;
        background: #ffffff;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .alivare-btn-cancel:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .alivare-btn-submit {
        height: 41px;
        padding: 0 18px;
        background: #2563eb;
        color: #ffffff;
        border: 1px solid #2563eb;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.22);
        transition: all 0.18s ease;
    }

    .alivare-btn-submit svg {
        width: 15px;
        height: 15px;
    }

    .alivare-btn-submit:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        transform: translateY(-1px);
    }


/* ====== MODAL KONFIRMASI PEMBAYARAN ====== */
.alivare-confirm-overlay {
    position: fixed;
    inset: 0;
    z-index: 1400;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(15, 23, 42, 0.60);
    backdrop-filter: blur(4px);
}

.alivare-confirm-overlay.is-open {
    display: flex;
}

.alivare-confirm-dialog {
    width: 100%;
    max-width: 420px;
    padding: 25px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 24px 50px rgba(15, 23, 42, 0.22);
    animation: alivareConfirmIn 0.2s ease;
}

@keyframes alivareConfirmIn {
    from {
        opacity: 0;
        transform: translateY(10px) scale(0.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.alivare-confirm-icon {
    width: 54px;
    height: 54px;
    margin: 0 auto 15px;
    display: grid;
    place-items: center;
    color: #2563eb;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 50%;
}

.alivare-confirm-icon svg {
    width: 26px;
    height: 26px;
}


/* ===== ANIMASI WALLET ICON ===== */

.alivare-confirm-overlay.is-open .alivare-confirm-icon {
    animation: walletCirclePop 0.65s cubic-bezier(.16, 1, .3, 1) both;
}

.alivare-confirm-overlay.is-open .alivare-confirm-icon svg {
    animation: walletIconSlide 0.65s cubic-bezier(.16, 1, .3, 1) 0.12s both;
    transform-origin: center;
}

@keyframes walletCirclePop {
    0% {
        opacity: 0;
        transform: scale(0.3);
    }
    65% {
        opacity: 1;
        transform: scale(1.15);
    }
    85% {
        transform: scale(0.94);
    }
    100% {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes walletIconSlide {
    0% {
        opacity: 0;
        transform: translateY(-12px) scale(0.65) rotate(-12deg);
    }
    65% {
        opacity: 1;
        transform: translateY(2px) scale(1.12) rotate(4deg);
    }
    85% {
        transform: translateY(-1px) scale(0.96) rotate(-2deg);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1) rotate(0);
    }
}

.alivare-confirm-dialog h3 {
    margin: 0 0 9px;
    color: #0f172a;
    font-size: 18px;
    font-weight: 700;
    text-align: center;
}

.alivare-confirm-dialog p {
    margin: 0;
    color: #64748b;
    font-size: 13px;
    line-height: 1.65;
    text-align: center;
}

.alivare-confirm-actions {
    display: flex;
    gap: 10px;
    margin-top: 23px;
}

.alivare-confirm-actions button {
    flex: 1;
    min-height: 42px;
    border-radius: 9px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
}

.alivare-confirm-cancel {
    color: #475569;
    background: #ffffff;
    border: 1px solid #cbd5e1;
}

.alivare-confirm-submit {
    color: #ffffff;
    background: #2563eb;
    border: 1px solid #2563eb;
}

.alivare-confirm-submit:hover {
    background: #1d4ed8;
}

.alivare-confirm-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

@media (max-width: 480px) {
    .alivare-confirm-actions {
        flex-direction: column-reverse;
    }
}


    /* ===== ANIMASI TUTUP POPUP KONFIRMASI ====== */
    .alivare-confirm-overlay.is-closing {
        pointer-events: none;
        animation: alivareOverlayOut 0.25s ease forwards;
    }

    .alivare-confirm-overlay.is-closing .alivare-confirm-dialog {
        animation: alivareConfirmOut 0.25s cubic-bezier(.4, 0, .2, 1) forwards;
    }

    @keyframes alivareConfirmOut {
        from {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
        to {
            opacity: 0;
            transform: scale(0.92) translateY(12px);
        }
    }

    @keyframes alivareOverlayOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }

    /* ====== RESPONSIVE ====== */
    @media (max-width: 900px) {
        .alivare-pay-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .alivare-pay-header {
            flex-direction: column;
            align-items: stretch;
        }

        .alivare-pay-hero-card {
            width: 100%;
        }

        .alivare-pay-stats {
            grid-template-columns: 1fr;
        }

        .alivare-pay-panel-header {
            padding: 16px;
        }

        .alivare-pay-table th,
        .alivare-pay-table td {
            padding: 14px 15px;
        }

        .alivare-modal-footer {
            flex-direction: column-reverse;
        }

        .alivare-modal-footer button {
            width: 100%;
        }
    }
</style>

<div class="alivare-pay-page">

    {{-- A. HEADER PEMBAYARAN --}}
    <section class="alivare-pay-header">
        <div class="alivare-pay-title-wrap">
            <h1>Pembayaran</h1>
            <p class="alivare-pay-subtitle">
                Kelola tagihan sewa, unggah bukti transfer, dan unduh struk resmi pembayaran Anda.
            </p>
        </div>

        <div class="alivare-pay-hero-card">
            <div class="alivare-pay-hero-info">
                <span>Total Belum Dibayar</span>
                <strong>Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</strong>
            </div>
            <div class="alivare-pay-hero-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                    <path d="M2 10h20"/>
                    <path d="M6 15h4"/>
                </svg>
            </div>
        </div>
    </section>

    {{-- B. RINGKASAN TAGIHAN --}}
    <section class="alivare-pay-stats" aria-label="Ringkasan Tagihan Anda">
        <div class="alivare-pay-stat-card">
            <div class="alivare-pay-stat-meta">
                <span>Total Tagihan</span>
                <strong>{{ number_format($totalBillsCount, 0, ',', '.') }}</strong>
            </div>
            <div class="alivare-pay-stat-badge blue" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
            </div>
        </div>

        <div class="alivare-pay-stat-card">
            <div class="alivare-pay-stat-meta">
                <span>Sudah Dibayar</span>
                <strong>{{ number_format($paidBillsCount, 0, ',', '.') }}</strong>
            </div>
            <div class="alivare-pay-stat-badge green" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
        </div>

        <div class="alivare-pay-stat-card">
            <div class="alivare-pay-stat-meta">
                <span>Belum Dibayar</span>
                <strong>{{ number_format($unpaidBillsCount, 0, ',', '.') }}</strong>
            </div>
            <div class="alivare-pay-stat-badge orange" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
        </div>
    </section>

    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('success'))
        <div class="alivare-pay-notice success" role="alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if ($errors->any())
        <div class="alivare-pay-notice error" role="alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div>
                <strong>Pengajuan belum berhasil:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- C. TABEL RIWAYAT TAGIHAN --}}
    <section class="alivare-pay-panel">

        <div class="alivare-pay-panel-header">
            <div class="alivare-pay-panel-title">
                <h2>Riwayat Tagihan</h2>
                <p>Daftar tagihan sewa beserta status pembayaran dan bukti transaksi Anda.</p>
            </div>
            <span class="alivare-pay-count-pill">{{ $bills->count() }} tagihan</span>
        </div>

        <div class="alivare-pay-table-wrap">
            <table class="alivare-pay-table">

                <thead>
                    <tr>
                        <th style="width: 30%;">Tagihan</th>
                        <th style="width: 15%;">Jatuh Tempo</th>
                        <th style="width: 17%;">Jumlah</th>
                        <th style="width: 18%;">Status</th>
                        <th style="width: 20%;">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($bills as $bill)

                        @php
                            $status = $bill->status === 'belum_dibayar'
                                && $bill->due_date->isPast()
                                ? 'terlambat'
                                : $bill->status;

                            $latestPayment = $bill->payments->first();
                        @endphp

                        <tr>

                            {{-- INFORMASI TAGIHAN --}}
                            <td class="alivare-bill-col">
                                <span class="alivare-bill-title">
                                    {{ $bill->title }}
                                </span>

                                @if ($bill->notes)
                                    <span class="alivare-bill-note">
                                        {{ $bill->notes }}
                                    </span>
                                @endif
                            </td>

                            {{-- JATUH TEMPO --}}
                            <td>
                                <span class="alivare-due-date {{ $status === 'terlambat' ? 'is-overdue' : '' }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                    <span>{{ $bill->due_date->format('d M Y') }}</span>
                                </span>
                            </td>

                            {{-- NOMINAL --}}
                            <td>
                                <span class="alivare-bill-amount">
                                    Rp {{ number_format($bill->amount, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if ($bill->status === 'dibayar')

                                    <div class="alivare-status-stack">
                                        <span class="alivare-pay-badge dibayar">
                                            Pembayaran Lunas
                                        </span>

                                        @if (
                                            $latestPayment
                                            && $latestPayment->status === 'disetujui'
                                            && $latestPayment->receipt_number
                                        )
                                            <a
                                                href="{{ route('penghuni.pembayaran.struk', $latestPayment->id) }}"
                                                class="alivare-receipt-link"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            >
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                    <polyline points="14 2 14 8 20 8"/>
                                                    <line x1="16" y1="13" x2="8" y2="13"/>
                                                    <line x1="16" y1="17" x2="8" y2="17"/>
                                                </svg>
                                                <span>Lihat Struk</span>
                                            </a>
                                        @endif
                                    </div>

                                @elseif (
                                    $latestPayment
                                    && $latestPayment->status === 'menunggu_verifikasi'
                                )

                                    <span class="alivare-pay-badge menunggu_verifikasi">
                                        Menunggu Verifikasi
                                    </span>

                                @elseif (
                                    $latestPayment
                                    && $latestPayment->status === 'ditolak'
                                )

                                    <span class="alivare-pay-badge ditolak">
                                        Ditolak
                                    </span>

                                @else

                                    <span class="alivare-pay-badge {{ in_array($status, ['dibayar', 'belum_dibayar', 'terlambat']) ? $status : 'default' }}">
                                        {{ str_replace('_', ' ', $status) }}
                                    </span>

                                @endif
                            </td>

                            {{-- AKSI PEMBAYARAN --}}
                            <td class="alivare-action-col">

                                @if ($bill->status === 'dibayar')

                                    <span class="alivare-action-muted is-paid">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                        <span>Pembayaran telah lunas.</span>
                                    </span>

                                @elseif (
                                    $latestPayment
                                    && $latestPayment->status === 'menunggu_verifikasi'
                                )

                                    <span class="alivare-action-muted is-verifying">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"/>
                                            <polyline points="12 6 12 12 16 14"/>
                                        </svg>
                                        <span>Bukti pembayaran sedang diperiksa Admin.</span>
                                    </span>

                                @else

                                    {{-- E. INFORMASI PENOLAKAN --}}
                                    @if (
                                        $latestPayment
                                        && $latestPayment->status === 'ditolak'
                                    )

                                        <div class="alivare-rejection-box">
                                            <strong>Pembayaran ditolak</strong>

                                            @if ($latestPayment->admin_note)
                                                <p>
                                                    Catatan Admin: {{ $latestPayment->admin_note }}
                                                </p>
                                            @else
                                                <p>
                                                    Silakan periksa kembali bukti pembayaran Anda.
                                                </p>
                                            @endif
                                        </div>

                                    @endif

                                    {{-- D. TOMBOL PEMICU MODAL BAYAR SEKARANG / KIRIM ULANG --}}
                                    @php
                                        $isRejected = $latestPayment && $latestPayment->status === 'ditolak';
                                    @endphp

                                    <button
                                        type="button"
                                        class="alivare-open-pay-btn {{ $isRejected ? 'is-resubmit' : '' }}"
                                        onclick="openAlivarePayModal('payModal-{{ $bill->id }}')"
                                    >
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="17 8 12 3 7 8"/>
                                            <line x1="12" y1="3" x2="12" y2="15"/>
                                        </svg>
                                        <span>
                                            {{ $isRejected ? 'Kirim Ulang Bukti' : 'Bayar Sekarang' }}
                                        </span>
                                    </button>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="alivare-empty-state">
                                <div class="alivare-empty-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                                        <path d="M2 10h20"/>
                                        <path d="M6 15h4"/>
                                    </svg>
                                </div>
                                <strong>Belum ada tagihan dari pengelola</strong>
                                <p>Tagihan sewa dan rincian pembayaran Anda akan muncul di sini.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </section>

    {{-- MODAL FORM PEMBAYARAN UNTUK SETIAP TAGIHAN YANG BELUM LUNAS --}}
    @foreach ($bills as $bill)
        @php
            $latestPaymentModal = $bill->payments->first();
            $canPayBill = $bill->status !== 'dibayar'
                && ! ($latestPaymentModal && $latestPaymentModal->status === 'menunggu_verifikasi');
        @endphp

        @if ($canPayBill)
            <div
                class="alivare-pay-modal"
                id="payModal-{{ $bill->id }}"
                aria-hidden="true"
                role="dialog"
                aria-modal="true"
                aria-labelledby="payModalTitle-{{ $bill->id }}"
            >
                <div class="alivare-pay-modal-dialog">

                    <div class="alivare-pay-modal-head">
                        <h3 id="payModalTitle-{{ $bill->id }}">
                            {{ $latestPaymentModal && $latestPaymentModal->status === 'ditolak'
                                ? 'Kirim Ulang Bukti Pembayaran'
                                : 'Form Pembayaran Tagihan' }}
                        </h3>

                        <button
                            type="button"
                            class="alivare-pay-modal-close"
                            onclick="closeAlivarePayModal('payModal-{{ $bill->id }}')"
                            aria-label="Tutup"
                        >
                            &times;
                        </button>
                    </div>

                    <div class="alivare-pay-modal-body">

                        {{-- RINGKASAN TAGIHAN YANG DIBAYAR --}}
                        <div class="alivare-pay-bill-summary">
                            <div class="alivare-pay-bill-summary-info">
                                <span>Tagihan yang Dibayar</span>
                                <strong>{{ $bill->title }}</strong>
                            </div>
                            <div class="alivare-pay-bill-summary-amount">
                                Rp {{ number_format($bill->amount, 0, ',', '.') }}
                            </div>
                        </div>

                      <form
    method="POST"
    action="{{ route('penghuni.bayar', $bill) }}"
    enctype="multipart/form-data"
    class="alivare-payment-form"
>
                            @csrf

                            {{-- METODE PEMBAYARAN --}}
                            <div class="alivare-form-group">
                                <label for="payment_method_{{ $bill->id }}">
                                    Metode Pembayaran
                                </label>

                                <select
                                    name="payment_method"
                                    id="payment_method_{{ $bill->id }}"
                                    required
                                >
                                    <option value="">
                                        Pilih metode pembayaran
                                    </option>

                                    <option value="transfer_bank">
                                        Transfer Bank
                                    </option>

                                    <option value="transfer_ewallet">
                                        Transfer E-Wallet
                                    </option>
                                </select>
                            </div>

                            {{-- TANGGAL PEMBAYARAN --}}
                            <div class="alivare-form-group">
                                <label for="paid_at_{{ $bill->id }}">
                                    Tanggal Pembayaran
                                </label>

                                <input
                                    type="date"
                                    name="paid_at"
                                    id="paid_at_{{ $bill->id }}"
                                    value="{{ date('Y-m-d') }}"
                                    max="{{ date('Y-m-d') }}"
                                    required
                                >
                            </div>

                            {{-- UPLOAD BUKTI TRANSFER --}}
                            <div class="alivare-form-group">
                                <label for="proof_{{ $bill->id }}">
                                    Bukti Transfer
                                </label>

                                <div class="alivare-upload-zone" id="uploadZone-{{ $bill->id }}">
                                    <input
                                        type="file"
                                        name="proof"
                                        id="proof_{{ $bill->id }}"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        required
                                        onchange="handleAlivareProofChange(this, 'uploadZone-{{ $bill->id }}', 'fileName-{{ $bill->id }}')"
                                    >

                                    <div class="alivare-upload-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                            <circle cx="8.5" cy="8.5" r="1.5"/>
                                            <polyline points="21 15 16 10 5 21"/>
                                        </svg>
                                    </div>

                                    <div class="alivare-upload-primary">
                                        <span>Pilih file bukti transfer</span> dari perangkat Anda
                                    </div>

                                    <div class="alivare-upload-hint">
                                        Format JPG, PNG, atau WEBP. Maksimal ukuran file 5 MB.
                                    </div>

                                    <div class="alivare-upload-filename" id="fileName-{{ $bill->id }}"></div>
                                </div>
                            </div>

                            {{-- TOMBOL AKSI MODAL --}}
                            <div class="alivare-modal-footer">
                                <button
                                    type="button"
                                    class="alivare-btn-cancel"
                                    onclick="closeAlivarePayModal('payModal-{{ $bill->id }}')"
                                >
                                    Batal
                                </button>

                                <button
                                    type="submit"
                                    class="alivare-btn-submit"
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="22" y1="2" x2="11" y2="13"/>
                                        <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                                    </svg>
                                    <span>Kirim Bukti Pembayaran</span>
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        @endif
    @endforeach


<!-- MODAL KONFIRMASI PEMBAYARAN -->
<div
    class="alivare-confirm-overlay"
    id="alivarePaymentConfirm"
    aria-hidden="true"
>
    <div
        class="alivare-confirm-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="alivareConfirmTitle"
    >
        <div class="alivare-confirm-icon">
            <svg viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round">
                <rect x="2" y="5" width="20" height="14" rx="2"/>
                <path d="M2 10h20"/>
                <path d="M6 15h4"/>
            </svg>
        </div>

        <h3 id="alivareConfirmTitle">
            Konfirmasi Pembayaran
        </h3>

        <p>
            Pastikan metode pembayaran, tanggal pembayaran,
            dan bukti transfer yang Anda unggah sudah benar.
            Apakah Anda yakin ingin mengirim bukti pembayaran?
        </p>

        <div class="alivare-confirm-actions">
            <button
                type="button"
                class="alivare-confirm-cancel"
                id="cancelPaymentConfirm"
            >
                Periksa Kembali
            </button>

            <button
                type="button"
                class="alivare-confirm-submit"
                id="submitPaymentConfirm"
            >
                Ya, Kirim Pembayaran
            </button>
        </div>
    </div>
</div>

</div>

<script>
    /* ==========================================
       ALIVARE - PENGHUNI PEMBAYARAN
    ========================================== */

    // Buka modal pembayaran tagihan.
    function openAlivarePayModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    // Tutup modal pembayaran tagihan.
    function closeAlivarePayModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    // Tampilkan nama dan ukuran file bukti transfer.
    function handleAlivareProofChange(input, zoneId, labelId) {
        const zone = document.getElementById(zoneId);
        const label = document.getElementById(labelId);
        if (!zone || !label) return;

        if (input.files && input.files.length > 0) {
            const file = input.files[0];
            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
            label.textContent = file.name + ' (' + sizeMB + ' MB)';
            zone.classList.add('has-file');
        } else {
            label.textContent = '';
            zone.classList.remove('has-file');
        }
    }

    // Referensi elemen modal konfirmasi.
    let alivarePendingPaymentForm = null;
    let paymentConfirmClosingTimer = null;

    const paymentConfirmModal = document.getElementById('alivarePaymentConfirm');
    const cancelPaymentConfirm = document.getElementById('cancelPaymentConfirm');
    const submitPaymentConfirm = document.getElementById('submitPaymentConfirm');

    // Buka popup konfirmasi dan ulangi animasi wallet setiap kali dibuka.
    function openPaymentConfirm(form) {
        if (!paymentConfirmModal) return;

        alivarePendingPaymentForm = form;

        if (paymentConfirmClosingTimer) {
            clearTimeout(paymentConfirmClosingTimer);
            paymentConfirmClosingTimer = null;
        }

        paymentConfirmModal.classList.remove('is-closing');
        paymentConfirmModal.classList.add('is-open');
        paymentConfirmModal.setAttribute('aria-hidden', 'false');

        const walletIcon = paymentConfirmModal.querySelector('.alivare-confirm-icon');
        const walletSvg = walletIcon ? walletIcon.querySelector('svg') : null;

        if (walletIcon && walletSvg) {
            walletIcon.style.animation = 'none';
            walletSvg.style.animation = 'none';
            void walletIcon.offsetWidth;
            walletIcon.style.animation = '';
            walletSvg.style.animation = '';
        }
    }

    // Tutup popup konfirmasi dengan animasi.
    function closePaymentConfirm() {
        if (!paymentConfirmModal || !paymentConfirmModal.classList.contains('is-open')) return;

        paymentConfirmModal.classList.add('is-closing');

        if (paymentConfirmClosingTimer) {
            clearTimeout(paymentConfirmClosingTimer);
        }

        paymentConfirmClosingTimer = setTimeout(function () {
            paymentConfirmModal.classList.remove('is-open', 'is-closing');
            paymentConfirmModal.setAttribute('aria-hidden', 'true');
            alivarePendingPaymentForm = null;
            paymentConfirmClosingTimer = null;

            if (submitPaymentConfirm) {
                submitPaymentConfirm.disabled = false;
                submitPaymentConfirm.textContent = 'Ya, Kirim Pembayaran';
            }
        }, 250);
    }

    // Tangkap submit form setelah validasi browser berhasil.
    document.querySelectorAll('.alivare-payment-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            openPaymentConfirm(form);
        });
    });

    // Tombol Periksa Kembali.
    if (cancelPaymentConfirm) {
        cancelPaymentConfirm.addEventListener('click', closePaymentConfirm);
    }

    // Tombol Ya, Kirim Pembayaran.
    if (submitPaymentConfirm) {
        submitPaymentConfirm.addEventListener('click', function () {
            if (!alivarePendingPaymentForm) return;

            const form = alivarePendingPaymentForm;
            submitPaymentConfirm.disabled = true;
            submitPaymentConfirm.textContent = 'Mengirim...';

            // Submit native agar event submit tidak memunculkan popup lagi.
            // Validasi required sudah dijalankan saat submit pertama kali.
            HTMLFormElement.prototype.submit.call(form);
        });
    }

    // Klik backdrop modal pembayaran untuk menutup modal terkait.
    document.addEventListener('click', function (event) {
        if (event.target.classList && event.target.classList.contains('alivare-pay-modal')) {
            closeAlivarePayModal(event.target.id);
        }

        // Klik backdrop konfirmasi menutup popup dengan animasi.
        if (paymentConfirmModal && event.target === paymentConfirmModal) {
            closePaymentConfirm();
        }
    });

    // Tombol Escape menutup popup yang sedang aktif.
    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;

        if (paymentConfirmModal && paymentConfirmModal.classList.contains('is-open')) {
            closePaymentConfirm();
            return;
        }

        document.querySelectorAll('.alivare-pay-modal.is-open').forEach(function (modal) {
            closeAlivarePayModal(modal.id);
        });
    });
</script>

@endsection
