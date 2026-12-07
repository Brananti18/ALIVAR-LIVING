@extends('penghuni.layout')

@section('title', 'Pengaduan')

@section('content')
<style>
    /* =========================================================
       DESIGN SYSTEM & VARIABLES (CONSISTENT WITH ALIVARE SAAS)
       ========================================================= */
    .complaint-dashboard {
        --alivare-blue: #2563eb;
        --alivare-blue-hover: #1d4ed8;
        --alivare-blue-soft: #eff6ff;
        --alivare-blue-border: #bfdbfe;
        --alivare-navy: #0f172a;
        --alivare-slate-50: #f8fafc;
        --alivare-slate-100: #f1f5f9;
        --alivare-slate-200: #e2e8f0;
        --alivare-slate-300: #cbd5e1;
        --alivare-slate-400: #94a3b8;
        --alivare-slate-500: #64748b;
        --alivare-slate-600: #475569;
        --alivare-slate-700: #334155;
        --alivare-slate-800: #1e293b;
        --alivare-success: #16a34a;
        --alivare-success-soft: #f0fdf4;
        --alivare-success-border: #bbf7d0;
        --alivare-warning: #d97706;
        --alivare-warning-soft: #fffbeb;
        --alivare-warning-border: #fde68a;
        --alivare-danger: #dc2626;
        --alivare-danger-soft: #fef2f2;
        --alivare-danger-border: #fecaca;
        --card-radius: 16px;
        --input-radius: 10px;
        --card-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 1px 2px -1px rgba(15, 23, 42, 0.03);
        --card-shadow-hover: 0 10px 25px -5px rgba(15, 23, 42, 0.06), 0 4px 10px -6px rgba(15, 23, 42, 0.04);
    }

    /* =========================================================
       1. PAGE HEADER
       ========================================================= */
    .complaint-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }

    .complaint-header-title {
        font-size: 26px;
        font-weight: 700;
        color: var(--alivare-navy);
        letter-spacing: -0.025em;
        line-height: 1.25;
        margin: 0 0 6px 0;
    }

    .complaint-header-subtitle {
        font-size: 14px;
        color: var(--alivare-slate-500);
        line-height: 1.55;
        margin: 0;
    }

    .complaint-summary-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        background: #ffffff;
        border: 1px solid var(--alivare-slate-200);
        border-radius: 99px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--alivare-slate-700);
        box-shadow: var(--card-shadow);
    }

    .complaint-summary-pill svg {
        width: 15px;
        height: 15px;
        color: var(--alivare-blue);
    }

    /* Flash Alert */
    .complaint-alert {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        margin-bottom: 24px;
        font-size: 13.5px;
        line-height: 1.5;
        animation: slideDownFade 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .complaint-alert-inner {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .complaint-alert-inner svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .complaint-alert.success {
        background: var(--alivare-success-soft);
        border: 1px solid var(--alivare-success-border);
        color: #14532d;
    }

    .complaint-alert.error {
        background: var(--alivare-danger-soft);
        border: 1px solid var(--alivare-danger-border);
        color: #7f1d1d;
    }

    .complaint-alert-close {
        background: transparent;
        border: 0;
        color: inherit;
        opacity: 0.65;
        cursor: pointer;
        padding: 2px;
        line-height: 1;
        font-size: 18px;
    }

    .complaint-alert-close:hover {
        opacity: 1;
    }

    @keyframes slideDownFade {
        from {
            opacity: 0;
            transform: translateY(-6px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* =========================================================
       2. TWO-COLUMN SAAS GRID LAYOUT
       ========================================================= */
    .complaint-grid {
        display: grid;
        grid-template-columns: 390px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    .saas-card {
        background: #ffffff;
        border: 1px solid var(--alivare-slate-200);
        border-radius: var(--card-radius);
        box-shadow: var(--card-shadow);
    }

    .form-card {
        position: sticky;
        top: 84px;
        padding: 24px;
    }

    .list-section-card {
        padding: 24px;
    }

    .section-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 16px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--alivare-slate-100);
    }

    .section-card-title-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-icon-box {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: var(--alivare-blue-soft);
        border: 1px solid var(--alivare-blue-border);
        color: var(--alivare-blue);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .section-icon-box svg {
        width: 17px;
        height: 17px;
    }

    .section-card-head h2 {
        font-size: 16px;
        font-weight: 700;
        color: var(--alivare-navy);
        margin: 0;
        letter-spacing: -0.01em;
    }

    .section-card-sub {
        font-size: 12px;
        color: var(--alivare-slate-500);
        margin: 2px 0 0 0;
    }

    .count-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 11px;
        border-radius: 99px;
        background: var(--alivare-slate-100);
        color: var(--alivare-slate-700);
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* =========================================================
       3. FORM BUAT PENGADUAN BARU
       ========================================================= */
    .complaint-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .field-block {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .field-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 600;
        color: var(--alivare-slate-700);
    }

    .field-required {
        color: var(--alivare-danger);
        margin-left: 2px;
    }

    .field-char-hint {
        font-size: 11.5px;
        font-weight: 500;
        color: var(--alivare-slate-400);
    }

    .field-input[type="file"] {
        height: auto;
        min-height: 42px;
        padding: 9px 10px;
        cursor: pointer;
        background: #ffffff;
    }

    .field-input[type="file"]::file-selector-button {
        margin-right: 10px;
        padding: 6px 10px;
        border: 1px solid var(--alivare-slate-200);
        border-radius: 7px;
        background: var(--alivare-slate-50);
        color: var(--alivare-slate-700);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .field-input,
    .field-select,
    .field-textarea {
        width: 100%;
        border: 1px solid var(--alivare-slate-300);
        border-radius: var(--input-radius);
        background: #ffffff;
        color: var(--alivare-navy);
        font-size: 13.5px;
        line-height: 1.5;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        box-sizing: border-box;
    }

    .field-input,
    .field-select {
        height: 42px;
        padding: 0 14px;
    }

    .field-textarea {
        min-height: 124px;
        padding: 12px 14px;
        resize: vertical;
    }

    .field-input::placeholder,
    .field-textarea::placeholder {
        color: var(--alivare-slate-400);
    }

    .field-input:hover,
    .field-select:hover,
    .field-textarea:hover {
        border-color: var(--alivare-slate-400);
    }

    .field-input:focus,
    .field-select:focus,
    .field-textarea:focus {
        outline: none;
        border-color: var(--alivare-blue);
        box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.12);
    }

    .field-input.is-invalid,
    .field-select.is-invalid,
    .field-textarea.is-invalid {
        border-color: var(--alivare-danger);
        background: #fffafa;
    }

    .field-error {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 500;
        color: var(--alivare-danger);
        margin-top: 2px;
    }

    .field-error svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .btn-submit-complaint {
        width: 100%;
        height: 44px;
        padding: 0 18px;
        border: 0;
        border-radius: var(--input-radius);
        background: var(--alivare-blue);
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.22);
        transition: background-color 0.18s ease, transform 0.14s ease, box-shadow 0.18s ease;
    }

    .btn-submit-complaint:hover:not(:disabled) {
        background: var(--alivare-blue-hover);
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.28);
    }

    .btn-submit-complaint:active:not(:disabled) {
        transform: translateY(0) scale(0.99);
    }

    .btn-submit-complaint:disabled {
        opacity: 0.75;
        cursor: not-allowed;
        transform: none;
    }

    .btn-submit-complaint svg {
        width: 16px;
        height: 16px;
    }

    .form-helper-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 11px 13px;
        border-radius: 10px;
        background: var(--alivare-slate-50);
        border: 1px solid var(--alivare-slate-200);
        font-size: 12px;
        color: var(--alivare-slate-600);
        line-height: 1.5;
    }

    .form-helper-note svg {
        width: 15px;
        height: 15px;
        color: var(--alivare-blue);
        flex-shrink: 0;
        margin-top: 2px;
    }

    /* =========================================================
       4. DAFTAR PENGADUAN & CARD ITEM
       ========================================================= */
    .complaint-items-stack {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .complaint-card-item {
        background: #ffffff;
        border: 1px solid var(--alivare-slate-200);
        border-radius: 14px;
        padding: 20px 22px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .complaint-card-item:hover {
        border-color: var(--alivare-slate-300);
        box-shadow: var(--card-shadow-hover);
    }

    .complaint-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 12px;
    }

    .complaint-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--alivare-navy);
        margin: 0 0 6px 0;
        line-height: 1.35;
    }

    .complaint-meta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 12px;
        font-size: 12.5px;
        color: var(--alivare-slate-500);
    }

    .category-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 6px;
        background: var(--alivare-slate-100);
        color: var(--alivare-slate-700);
        font-size: 11.5px;
        font-weight: 600;
    }

    .meta-date-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .meta-date-item svg {
        width: 13.5px;
        height: 13.5px;
        color: var(--alivare-slate-400);
    }

    /* Status Badges (Konsisten & Lembut) */
    .status-pill {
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

    .status-pill-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-pill.pending {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .status-pill.forwarded {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .status-pill.diproses {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .status-pill.menunggu_konfirmasi {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    .status-pill.selesai {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .status-pill.ditolak {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .complaint-description {
        font-size: 13.5px;
        color: var(--alivare-slate-700);
        line-height: 1.6;
        margin: 0;
        white-space: pre-line;
    }

    .complaint-photo-link {
        appearance: none;
        font-family: inherit;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 12px;
        padding: 6px 12px;
        border-radius: 8px;
        background: var(--alivare-slate-50);
        border: 1px solid var(--alivare-slate-200);
        color: var(--alivare-blue);
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.16s ease, border-color 0.16s ease;
    }

    .complaint-photo-link:hover {
        background: var(--alivare-blue-soft);
        border-color: var(--alivare-blue-border);
    }

    .complaint-photo-link svg {
        width: 14px;
        height: 14px;
    }

    /* =========================================================
       5. TIMELINE PROSES PENGADUAN (5 TAHAP AKTUAL)
       ========================================================= */
    .process-timeline-box {
        margin-top: 16px;
        padding: 16px 18px;
        border-radius: 12px;
        background: var(--alivare-slate-50);
        border: 1px solid var(--alivare-slate-200);
    }

    .process-timeline-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--alivare-slate-500);
        margin-bottom: 14px;
    }

    .timeline-steps {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .timeline-step {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding-bottom: 14px;
    }

    .timeline-step:last-child {
        padding-bottom: 0;
    }

    .timeline-step:not(:last-child)::before {
        content: "";
        position: absolute;
        left: 12px;
        top: 26px;
        bottom: 2px;
        width: 2px;
        background: var(--alivare-slate-200);
    }

    .timeline-step.is-done:not(:last-child)::before {
        background: #93c5fd;
    }

    .timeline-step-node {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        background: #ffffff;
        border: 1.5px solid var(--alivare-slate-300);
        color: var(--alivare-slate-400);
        position: relative;
        z-index: 1;
    }

    .timeline-step.is-done .timeline-step-node {
        background: var(--alivare-blue-soft);
        border-color: var(--alivare-blue);
        color: var(--alivare-blue);
    }

    .timeline-step.is-current .timeline-step-node {
        background: var(--alivare-blue);
        border-color: var(--alivare-blue);
        color: #ffffff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
    }

    .timeline-step.is-rejected .timeline-step-node {
        background: var(--alivare-danger-soft);
        border-color: var(--alivare-danger);
        color: var(--alivare-danger);
    }

    .timeline-step-node svg {
        width: 13px;
        height: 13px;
    }

    .timeline-step-body {
        flex: 1;
        min-width: 0;
        padding-top: 2px;
    }

    .timeline-step-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }

    .timeline-step-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--alivare-slate-500);
    }

    .timeline-step.is-done .timeline-step-label,
    .timeline-step.is-current .timeline-step-label {
        color: var(--alivare-navy);
    }

    .timeline-step.is-rejected .timeline-step-label {
        color: var(--alivare-danger);
    }

    .timeline-step-time {
        font-size: 11.5px;
        font-weight: 500;
        color: var(--alivare-slate-500);
    }

    .timeline-step-desc {
        font-size: 12px;
        color: var(--alivare-slate-500);
        margin: 2px 0 0 0;
        line-height: 1.45;
    }

    /* =========================================================
       6. BALASAN PENGELOLA, CATATAN ADMIN, & KONFIRMASI SELESAI
       ========================================================= */
    .detail-callout {
        margin-top: 14px;
        padding: 14px 16px;
        border-radius: 12px;
        font-size: 13px;
        line-height: 1.55;
    }

    .detail-callout-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 6px;
        flex-wrap: wrap;
    }

    .detail-callout-title {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 13px;
        font-weight: 700;
    }

    .detail-callout-title svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .detail-callout-time {
        font-size: 11.5px;
        opacity: 0.8;
    }

    .detail-callout-body {
        margin: 0;
        white-space: pre-line;
    }

    /* Card Balasan Pengelola */
    .callout-owner-reply {
        background: var(--alivare-blue-soft);
        border: 1px solid var(--alivare-blue-border);
        color: #1e3a8a;
    }

    .callout-owner-reply .detail-callout-title {
        color: #1d4ed8;
    }

    /* Card Catatan Admin */
    .callout-admin-note {
        background: var(--alivare-success-soft);
        border: 1px solid var(--alivare-success-border);
        color: #14532d;
    }

    .callout-admin-note .detail-callout-title {
        color: #15803d;
    }

    /* Card Alasan Penolakan */
    .callout-rejection {
        background: var(--alivare-danger-soft);
        border: 1px solid var(--alivare-danger-border);
        color: #7f1d1d;
    }

    .callout-rejection .detail-callout-title {
        color: #b91c1c;
    }

    /* Area Konfirmasi Selesai (Khusus status menunggu_konfirmasi) */
    .confirm-action-box {
        margin-top: 16px;
        padding: 16px 18px;
        border-radius: 12px;
        background: var(--alivare-warning-soft);
        border: 1px solid var(--alivare-warning-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .confirm-action-copy {
        display: flex;
        align-items: flex-start;
        gap: 11px;
    }

    .confirm-action-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #fef3c7;
        border: 1px solid #fcd34d;
        color: #b45309;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .confirm-action-icon svg {
        width: 17px;
        height: 17px;
    }

    .confirm-action-copy strong {
        display: block;
        font-size: 13.5px;
        font-weight: 700;
        color: #78350f;
        margin-bottom: 2px;
    }

    .confirm-action-copy p {
        margin: 0;
        font-size: 12.5px;
        color: #92400e;
        line-height: 1.45;
    }

    .btn-open-confirm-modal {
        height: 40px;
        padding: 0 16px;
        border: 0;
        border-radius: 10px;
        background: var(--alivare-blue);
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.22);
        transition: background-color 0.18s ease, transform 0.14s ease, box-shadow 0.18s ease;
    }

    .btn-open-confirm-modal:hover {
        background: var(--alivare-blue-hover);
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.28);
    }

    .btn-open-confirm-modal:active {
        transform: translateY(0) scale(0.98);
    }

    .btn-open-confirm-modal svg {
        width: 15px;
        height: 15px;
    }

    /* Empty State */
    .empty-complaint-state {
        text-align: center;
        padding: 48px 24px;
        border: 1px dashed var(--alivare-slate-300);
        border-radius: 14px;
        background: var(--alivare-slate-50);
    }

    .empty-complaint-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 14px;
        border-radius: 14px;
        background: var(--alivare-blue-soft);
        border: 1px solid var(--alivare-blue-border);
        color: var(--alivare-blue);
        display: grid;
        place-items: center;
    }

    .empty-complaint-icon svg {
        width: 22px;
        height: 22px;
    }

    .empty-complaint-state h3 {
        font-size: 15px;
        font-weight: 700;
        color: var(--alivare-navy);
        margin: 0 0 4px 0;
    }

    .empty-complaint-state p {
        font-size: 13px;
        color: var(--alivare-slate-500);
        margin: 0;
    }

    /* =========================================================
       7. MODAL KONFIRMASI PENGADUAN (TIMING BERTAHAP & SVG CHECK)
       - Overlay: 0 - 250 ms
       - Modal: 100 - 450 ms
       - Lingkaran Ikon: 250 - 550 ms (overshoot)
       - Garis SVG Check: 450 - 800 ms (stroke-dashoffset)
       ========================================================= */
   /* =========================================================
   7. MODAL KONFIRMASI PENGADUAN
   ANIMASI SAMA DENGAN POPUP KONFIRMASI ALIVARE
   ========================================================= */

.alivare-confirm-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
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
}

.alivare-confirm-overlay.is-open {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    animation: alivareFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.alivare-confirm-overlay.is-closing {
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.22s ease-in;
}

.alivare-confirm-dialog {
    width: 100%;
    max-width: 420px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 32px 28px 28px;
    text-align: center;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1),
                0 8px 10px -6px rgba(0, 0, 0, 0.1);

    opacity: 0;
    transform: scale(0.82) translateY(20px);
    will-change: transform, opacity;
}

.alivare-confirm-overlay.is-open .alivare-confirm-dialog {
    animation: alivareScalePop 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
}

.alivare-confirm-overlay.is-closing .alivare-confirm-dialog {
    opacity: 0;
    transform: scale(0.94) translateY(12px);
    transition: all 0.2s ease-in;
}

/* ANIMASI IKON CENTANG */
.alivare-confirm-icon-stage {
    width: 64px;
    height: 64px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.alivare-confirm-svg {
    width: 64px;
    height: 64px;
    overflow: visible;
}

.alivare-confirm-overlay.is-open .alivare-confirm-icon-stage {
    animation: alivareIconPop 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.05s both;
}

/* KEYFRAMES */
@keyframes alivareFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes alivareScalePop {
    0% {
        opacity: 0;
        transform: scale(0.82) translateY(20px);
    }
    100% {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

@keyframes alivareIconPop {
    0% {
        transform: scale(0.3) rotate(-15deg);
        opacity: 0;
    }
    100% {
        transform: scale(1) rotate(0deg);
        opacity: 1;
    }
}

    /* Container Ikon SVG Check (250ms - 800ms) */
    .alivare-confirm-icon-stage {
        width: 64px;
        height: 64px;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .alivare-confirm-svg {
        width: 64px;
        height: 64px;
        overflow: visible;
    }

  .alivare-confirm-svg .icon-circle-bg {
    fill: #2563eb;
    stroke: #2563eb;
    stroke-width: 1.5;
    transform-origin: 32px 32px;
    opacity: 0;
    transform: scale(0.5);
}

.alivare-confirm-svg .icon-check-mark {
    fill: none;
    stroke: #ffffff;
    stroke-width: 4.5;
    stroke-linecap: round;
    stroke-linejoin: round;
    opacity: 0;
    stroke-dasharray: 40;
    stroke-dashoffset: 40;
}

    /* Urutan Animasi Ikon Saat Modal Terbuka */
    .alivare-confirm-overlay.is-open .alivare-confirm-svg .icon-circle-bg {
        animation: circleOvershootPop 0.30s cubic-bezier(0.22, 1, 0.36, 1) 0.25s forwards;
    }

    .alivare-confirm-overlay.is-open .alivare-confirm-svg .icon-check-mark {
        animation:
            checkFadeAppear 0.08s ease-out 0.45s forwards,
            checkStrokeDraw 0.35s cubic-bezier(0.22, 1, 0.36, 1) 0.45s forwards;
    }

    @keyframes circleOvershootPop {
        0% {
            opacity: 0;
            transform: scale(0.5);
        }
        68% {
            opacity: 1;
            transform: scale(1.08);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes checkFadeAppear {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes checkStrokeDraw {
        0% {
            stroke-dashoffset: 28;
        }
        100% {
            stroke-dashoffset: 0;
        }
    }

    .alivare-confirm-title {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.015em;
        margin: 0 0 8px 0;
    }

    .alivare-confirm-desc {
        font-size: 14px;
        color: #64748b;
        line-height: 1.6;
        margin: 0 0 26px 0;
    }

    .alivare-confirm-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .btn-modal-cancel,
    .btn-modal-confirm {
        height: 44px;
        padding: 0 18px;
        border-radius: 11px;
        font-size: 13.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        user-select: none;
        transition:
            background-color 0.18s ease,
            border-color 0.18s ease,
            color 0.18s ease,
            transform 0.12s ease,
            box-shadow 0.18s ease;
    }

    .btn-modal-cancel {
        background: #ffffff;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .btn-modal-cancel:hover:not(:disabled) {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a;
    }

    .btn-modal-confirm {
        background: #2563eb;
        color: #ffffff;
        border: 1px solid #2563eb;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.22);
    }

    .btn-modal-confirm:hover:not(:disabled) {
        background: #1d4ed8;
        border-color: #1d4ed8;
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.28);
    }

    .btn-modal-cancel:active:not(:disabled),
    .btn-modal-confirm:active:not(:disabled) {
        transform: scale(0.97);
    }

    .btn-modal-cancel:disabled,
    .btn-modal-confirm:disabled {
        opacity: 0.72;
        cursor: not-allowed;
    }

    /* Spinner Loading Button */
    .btn-loading-spinner {
        width: 15px;
        height: 15px;
        border: 2px solid rgba(255, 255, 255, 0.35);
        border-top-color: #ffffff;
        border-radius: 50%;
        display: none;
        animation: spinLoader 0.65s linear infinite;
    }

    .is-loading .btn-loading-spinner {
        display: inline-block;
    }

    @keyframes spinLoader {
        to {
            transform: rotate(360deg);
        }
    }

    /* =========================================================
       8. RESPONSIVE BREAKPOINTS (TABLET & MOBILE)
       ========================================================= */
    @media (max-width: 1080px) {
        .complaint-grid {
            grid-template-columns: 330px minmax(0, 1fr);
            gap: 18px;
        }

        .form-card,
        .list-section-card {
            padding: 20px;
        }
    }

    @media (max-width: 820px) {
        .complaint-grid {
            grid-template-columns: 1fr;
        }

        .form-card {
            position: static;
        }
    }

    @media (max-width: 480px) {
        .complaint-header-title {
            font-size: 22px;
        }

        .form-card,
        .list-section-card {
            padding: 18px 16px;
        }

        .complaint-card-item {
            padding: 16px;
        }

        .complaint-card-top {
            flex-direction: column;
            align-items: flex-start;
        }

        .confirm-action-box {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-open-confirm-modal {
            width: 100%;
        }

        .alivare-confirm-dialog {
            padding: 28px 20px 22px;
            border-radius: 18px;
        }

        .alivare-confirm-actions {
            grid-template-columns: 1fr;
        }
    }

    /* Reduced Motion Accessibility */
    @media (prefers-reduced-motion: reduce) {
        .alivare-confirm-overlay,
        .alivare-confirm-overlay.is-closing,
        .alivare-confirm-dialog,
        .alivare-confirm-overlay.is-closing .alivare-confirm-dialog,
        .btn-modal-cancel,
        .btn-modal-confirm {
            transition: none !important;
        }

        .alivare-confirm-overlay.is-open .alivare-confirm-svg .icon-circle-bg,
        .alivare-confirm-overlay.is-open .alivare-confirm-svg .icon-check-mark {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
            stroke-dashoffset: 0 !important;
        }
    }
    /* MODAL LIGHTBOX FOTO PENGADUAN */
.complaint-photo-link {
    cursor: pointer;
    font-family: inherit;
}

.photo-lightbox-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(3px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity .2s ease, visibility .2s ease;
}

.photo-lightbox-overlay.show {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}

.photo-lightbox-box {
    width: 100%;
    max-width: 680px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 20px 35px -10px rgba(15, 23, 42, .25);
}

.photo-lightbox-head,
.photo-lightbox-foot {
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.photo-lightbox-head {
    border-bottom: 1px solid #e2e8f0;
}

.photo-lightbox-head h4 {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
}

.photo-lightbox-body {
    padding: 16px;
}

.photo-lightbox-canvas {
    background: #0f172a;
    border-radius: 9px;
    padding: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    max-height: 65vh;
    overflow: auto;
}

.photo-lightbox-canvas img {
    max-width: 100%;
    max-height: 60vh;
    object-fit: contain;
    border-radius: 6px;
}

.photo-lightbox-foot {
    justify-content: flex-end;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
}

.photo-lightbox-foot button,
.photo-lightbox-foot a {
    padding: 9px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
}

.photo-lightbox-close {
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #334155;
}

.photo-lightbox-full {
    border: 1px solid #2563eb;
    background: #2563eb;
    color: #fff;
}

@media (max-width: 600px) {
    .photo-lightbox-overlay {
        padding: 12px;
    }

    .photo-lightbox-body {
        padding: 10px;
    }
}

ini taro dmn
</style>

<div class="complaint-dashboard">

    {{-- 1. HEADER HALAMAN --}}
    <header class="complaint-header">
        <div>
            <h1 class="complaint-header-title">Pengaduan</h1>
            <p class="complaint-header-subtitle">Sampaikan kendala hunian Anda dan pantau proses penyelesaiannya.</p>
        </div>

        <div class="complaint-summary-pill">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15a4 4 0 0 1-4 4H7l-4 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/>
                <path d="M8 10h8M8 14h5"/>
            </svg>
            <span>Total {{ $complaints->count() }} Pengaduan</span>
        </div>
    </header>

    {{-- FLASH MESSAGES & VALIDATION ALERTS --}}
    @if (session('success'))
        <div class="complaint-alert success" role="alert">
            <div class="complaint-alert-inner">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" class="complaint-alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div class="complaint-alert error" role="alert">
            <div class="complaint-alert-inner">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" class="complaint-alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="complaint-alert error" role="alert">
            <div class="complaint-alert-inner">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
            <button type="button" class="complaint-alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
        </div>
    @endif

    {{-- 2. GRID DUA KOLOM: FORM KIRI & DAFTAR PENGADUAN KANAN --}}
    <div class="complaint-grid">

        {{-- KOLOM KIRI: FORM BUAT PENGADUAN BARU --}}
        <aside class="saas-card form-card" aria-labelledby="formPengaduanHeading">
            <div class="section-card-head">
                <div class="section-card-title-group">
                    <div class="section-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 id="formPengaduanHeading">Buat Pengaduan Baru</h2>
                        <p class="section-card-sub">Laporkan kerusakan fasilitas kamar</p>
                    </div>
                </div>
            </div>

        <form id="createComplaintForm"
      class="complaint-form"
      method="POST"
      enctype="multipart/form-data"
      action="{{ route('penghuni.pengaduan.store') }}">
                @csrf

                <div class="field-block">
                    <label class="field-label" for="title">
                        <span>Judul Pengaduan <span class="field-required">*</span></span>
                        <span class="field-char-hint">Maks. 255 karakter</span>
                    </label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        class="field-input @error('title') is-invalid @enderror"
                        value="{{ old('title') }}"
                        maxlength="255"
                        required
                        placeholder="Contoh: Lampu kamar mandi berkedip"
                    >
                    @error('title')
                        <span class="field-error" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="field-block">
                    <label class="field-label" for="category">
                        <span>Kategori <span class="field-required">*</span></span>
                    </label>
                    <select
                        id="category"
                        name="category"
                        class="field-select @error('category') is-invalid @enderror"
                        required
                    >
                        @foreach (['listrik' => 'Listrik', 'air' => 'Air & sanitasi', 'ac' => 'AC', 'furnitur' => 'Furnitur', 'lainnya' => 'Lainnya'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('category') === $v)>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <span class="field-error" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="field-block">
                    <label class="field-label" for="description">
                        <span>Deskripsi Kendala <span class="field-required">*</span></span>
                        <span class="field-char-hint">Detail lokasi & kondisi</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="2000"
                        class="field-textarea @error('description') is-invalid @enderror"
                        required
                        placeholder="Jelaskan detail kendala yang terjadi agar teknisi dan pengelola dapat menindaklanjuti lebih cepat..."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <span class="field-error" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="form-helper-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="16" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    <span>Pengaduan Anda akan ditinjau Admin terlebih dahulu sebelum diteruskan kepada Pemilik Properti.</span>
                </div>

                <div class="field-block">
    <label class="field-label" for="photo">
        <span>Foto Bukti Kerusakan</span>
        <span class="field-char-hint">Opsional · Maks. 5 MB</span>
    </label>

    <input
        type="file"
        id="photo"
        name="photo"
        accept=".jpg,.jpeg,.png,.webp"
        class="field-input @error('photo') is-invalid @enderror"
    >

    <small style="display:block;margin-top:6px;color:#64748b;font-size:12px">
        Format JPG, JPEG, PNG, atau WEBP. Unggah foto agar pengelola lebih mudah memahami kendala.
    </small>

    @error('photo')
        <span class="field-error" role="alert">{{ $message }}</span>
    @enderror

    <div id="photoPreviewContainer" style="display:none;margin-top:12px">
        <img
            id="photoPreview"
            src=""
            alt="Preview foto kerusakan"
            style="width:100%;max-height:220px;object-fit:contain;border-radius:10px;border:1px solid #e2e8f0;background:#f8fafc"
        >

        <button
            type="button"
            id="removePhoto"
            style="margin-top:8px;border:0;background:#fee2e2;color:#b91c1c;padding:7px 12px;border-radius:7px;cursor:pointer;font-size:12px"
        >
            Hapus Foto
        </button>
    </div>
</div>

                <button id="submitCreateComplaintBtn" class="btn-submit-complaint" type="submit">
                    <span class="btn-loading-spinner" aria-hidden="true"></span>
                    <svg class="btn-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="22" y1="2" x2="11" y2="13"/>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                    <span id="submitCreateComplaintText">Kirim Pengaduan</span>
                </button>
            </form>
        </aside>

        {{-- KOLOM KANAN: DAFTAR PENGADUAN SAYA --}}
        <section class="saas-card list-section-card" aria-labelledby="daftarPengaduanHeading">
            <div class="section-card-head">
                <div class="section-card-title-group">
                    <div class="section-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4"/>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                        </svg>
                    </div>
                    <div>
                        <h2 id="daftarPengaduanHeading">Pengaduan Saya</h2>
                        <p class="section-card-sub">Riwayat laporan dan status penanganan terkini</p>
                    </div>
                </div>

                <span class="count-badge">{{ $complaints->count() }} pengaduan</span>
            </div>

            <div class="complaint-items-stack">
                @forelse ($complaints as $c)
                    @php
                        // Pemetaan status badge yang konsisten
                        if ($c->status === 'selesai') {
                            $statusModifier = 'selesai';
                            $statusText = 'Selesai';
                        } elseif ($c->status === 'ditolak') {
                            $statusModifier = 'ditolak';
                            $statusText = 'Ditolak';
                        } elseif ($c->status === 'menunggu_konfirmasi') {
                            $statusModifier = 'menunggu_konfirmasi';
                            $statusText = 'Menunggu Konfirmasi';
                        } elseif ($c->status === 'diproses') {
                            $statusModifier = 'diproses';
                            $statusText = 'Diproses';
                        } elseif ($c->status === 'pending' && $c->forwarded_at) {
                            $statusModifier = 'forwarded';
                            $statusText = 'Diteruskan ke Pemilik';
                        } elseif ($c->status === 'pending') {
                            $statusModifier = 'pending';
                            $statusText = 'Pending';
                        } else {
                            $statusModifier = 'pending';
                            $statusText = ucfirst($c->status);
                        }

                        // Data aktual untuk Timeline 5 tahap
                        $isForwarded = !is_null($c->forwarded_at);
                        $hasOwnerAction = !is_null($c->owner_replied_at) || in_array($c->status, ['diproses', 'menunggu_konfirmasi', 'selesai', 'ditolak'], true);
                        $isCompleted = $c->status === 'selesai';
                        $isRejected = $c->status === 'ditolak';

                        $categoryLabels = [
                            'listrik' => 'Listrik',
                            'air' => 'Air & sanitasi',
                            'ac' => 'AC',
                            'furnitur' => 'Furnitur',
                            'lainnya' => 'Lainnya',
                        ];
                        $categoryDisplay = $categoryLabels[$c->category] ?? ucfirst($c->category);
                    @endphp

                    <article class="complaint-card-item">
                        {{-- Header Card: Judul, Kategori, Tanggal & Status Badge --}}
                        <div class="complaint-card-top">
                            <div>
                                <h3 class="complaint-title">{{ $c->title }}</h3>
                                <div class="complaint-meta-row">
                                    <span class="category-chip">{{ $categoryDisplay }}</span>
                                    <span class="meta-date-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                            <line x1="16" y1="2" x2="16" y2="6"/>
                                            <line x1="8" y1="2" x2="8" y2="6"/>
                                            <line x1="3" y1="10" x2="21" y2="10"/>
                                        </svg>
                                        <span>Diajukan {{ $c->created_at->translatedFormat('d M Y, H:i') }}</span>
                                    </span>
                                </div>
                            </div>

                            <span class="status-pill {{ $statusModifier }}">
                                <span class="status-pill-dot" aria-hidden="true"></span>
                                <span>{{ $statusText }}</span>
                            </span>
                        </div>

                        {{-- Deskripsi Singkat --}}
                        <p class="complaint-description">{{ $c->description }}</p>

                        {{-- Foto Pengaduan jika tersedia --}}
                        @if ($c->photo_path)
                          <button
    type="button"
    class="complaint-photo-link"
    onclick="openPhotoModal('{{ asset('storage/' . $c->photo_path) }}', @js($c->title))"
>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
         aria-hidden="true">
        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
        <circle cx="8.5" cy="8.5" r="1.5"/>
        <polyline points="21 15 16 10 5 21"/>
    </svg>
    <span>Lihat foto pengaduan</span>
</button>
                        @endif

                        {{-- TIMELINE PROSES PENGADUAN (BERDASARKAN DATA AKTUAL) --}}
                        <div class="process-timeline-box" aria-label="Alur Proses Pengaduan">
                            <div class="process-timeline-title">
                                <span>Alur Penanganan Pengaduan</span>
                            </div>

                            <div class="timeline-steps">
                                {{-- Tahap 1: Pengaduan dibuat oleh Penyewa --}}
                                <div class="timeline-step is-done">
                                    <div class="timeline-step-node" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                    </div>
                                    <div class="timeline-step-body">
                                        <div class="timeline-step-head">
                                            <span class="timeline-step-label">1. Pengaduan dibuat oleh Penyewa</span>
                                            <span class="timeline-step-time">{{ $c->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                        </div>
                                        <p class="timeline-step-desc">Laporan kendala telah tercatat di sistem ALIVARE.</p>
                                    </div>
                                </div>

                                {{-- Tahap 2: Pengaduan diterima dan ditinjau Admin --}}
                                <div class="timeline-step {{ $isForwarded || $hasOwnerAction ? 'is-done' : 'is-current' }}">
                                    <div class="timeline-step-node" aria-hidden="true">
                                        @if ($isForwarded || $hasOwnerAction)
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                        @else
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="9"/>
                                                <polyline points="12 7 12 12 15 14"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="timeline-step-body">
                                        <div class="timeline-step-head">
                                            <span class="timeline-step-label">2. Pengaduan diterima dan ditinjau Admin</span>
                                            @if ($isForwarded)
                                                <span class="timeline-step-time">Selesai ditinjau</span>
                                            @else
                                                <span class="timeline-step-time">Dalam tinjauan</span>
                                            @endif
                                        </div>
                                        <p class="timeline-step-desc">
                                            {{ $isForwarded ? 'Admin telah memverifikasi laporan pengaduan Anda.' : 'Pengaduan Anda sedang ditinjau oleh Admin.' }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Tahap 3: Pengaduan diteruskan kepada Pemilik jika diperlukan --}}
                                <div class="timeline-step {{ $isForwarded ? 'is-done' : '' }}">
                                    <div class="timeline-step-node" aria-hidden="true">
                                        @if ($isForwarded)
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                        @else
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="5" y1="12" x2="19" y2="12"/>
                                                <polyline points="12 5 19 12 12 19"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="timeline-step-body">
                                        <div class="timeline-step-head">
                                            <span class="timeline-step-label">3. Pengaduan diteruskan kepada Pemilik</span>
                                            @if ($isForwarded)
                                                <span class="timeline-step-time">{{ $c->forwarded_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                            @endif
                                        </div>
                                        <p class="timeline-step-desc">
                                            {{ $isForwarded ? 'Telah diteruskan kepada pemilik properti untuk ditindaklanjuti.' : 'Menunggu penerusan dari Admin kepada pemilik properti.' }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Tahap 4: Pemilik memberikan respons dan menangani pengaduan --}}
                                <div class="timeline-step {{ $isRejected ? 'is-rejected' : ($isCompleted || $c->status === 'menunggu_konfirmasi' ? 'is-done' : ($c->status === 'diproses' ? 'is-current' : '')) }}">
                                    <div class="timeline-step-node" aria-hidden="true">
                                        @if ($isRejected)
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="18" y1="6" x2="6" y2="18"/>
                                                <line x1="6" y1="6" x2="18" y2="18"/>
                                            </svg>
                                        @elseif ($isCompleted || $c->status === 'menunggu_konfirmasi')
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                        @else
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="timeline-step-body">
                                        <div class="timeline-step-head">
                                            <span class="timeline-step-label">4. Pemilik memberikan respons &amp; menangani pengaduan</span>
                                            @if ($c->owner_replied_at)
                                                <span class="timeline-step-time">{{ $c->owner_replied_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                            @endif
                                        </div>
                                        <p class="timeline-step-desc">
                                            @if ($isRejected)
                                                Pengaduan ditolak oleh pengelola.
                                            @elseif ($isCompleted || $c->status === 'menunggu_konfirmasi')
                                                Penanganan telah dilakukan dan menunggu/selesai dikonfirmasi.
                                            @elseif ($c->status === 'diproses')
                                                Pengelola sedang menangani perbaikan pengaduan Anda.
                                            @else
                                                Belum ada pembaruan penanganan dari pemilik properti.
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                {{-- Tahap 5: Penyewa mengonfirmasi penyelesaian --}}
                                <div class="timeline-step {{ $isCompleted ? 'is-done' : ($c->status === 'menunggu_konfirmasi' ? 'is-current' : '') }}">
                                    <div class="timeline-step-node" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                    </div>
                                    <div class="timeline-step-body">
                                        <div class="timeline-step-head">
                                            <span class="timeline-step-label">5. Penyewa mengonfirmasi penyelesaian</span>
                                            @if ($isCompleted && $c->tenant_confirmed_at)
                                                <span class="timeline-step-time">{{ $c->tenant_confirmed_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                            @endif
                                        </div>
                                        <p class="timeline-step-desc">
                                            @if ($isCompleted)
                                                Pengaduan telah Anda konfirmasi selesai.
                                            @elseif ($c->status === 'menunggu_konfirmasi')
                                                Menunggu konfirmasi Anda bahwa perbaikan telah selesai.
                                            @else
                                                Konfirmasi tersedia setelah perbaikan dinyatakan selesai oleh pengelola.
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- CARD BALASAN PENGELOLA --}}
                        @if ($c->owner_reply)
                            <div class="detail-callout callout-owner-reply">
                                <div class="detail-callout-header">
                                    <span class="detail-callout-title">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                                        </svg>
                                        <span>Balasan Pengelola</span>
                                    </span>

                                    @if ($c->owner_replied_at)
                                        <span class="detail-callout-time">
                                            {{ $c->owner_replied_at->translatedFormat('d M Y, H:i') }} WIB
                                        </span>
                                    @endif
                                </div>
                                <p class="detail-callout-body">{{ $c->owner_reply }}</p>
                            </div>
                        @endif

{{-- INFORMASI TEKNISI YANG DITUGASKAN --}}
@if ($c->technicians->isNotEmpty())
    <div style="margin-top:12px;padding:14px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px">

        <strong style="color:#166534">
            Teknisi yang Ditugaskan
        </strong>

        <p style="margin:5px 0 12px;color:#64748b;font-size:13px">
            Berikut teknisi yang dipilih pengelola untuk menangani pengaduan Anda.
        </p>

        @foreach ($c->technicians as $technician)
            <div style="padding:10px 0;border-top:1px solid #dcfce7">

                <strong>{{ $technician->name }}</strong>

                <p style="margin-top:4px;font-size:13px">
                    Spesialisasi: {{ $technician->specialization }}
                </p>

                <p style="font-size:13px">
                    Telepon:
                    <a href="tel:{{ $technician->phone }}">
                        {{ $technician->phone }}
                    </a>
                </p>

                @if ($technician->pivot->assigned_at)
                    <small style="color:#64748b">
                        Ditugaskan:
                        {{ \Carbon\Carbon::parse($technician->pivot->assigned_at)->translatedFormat('d M Y, H:i') }}
                    </small>
                @endif

                @if ($technician->pivot->notes)
                    <p style="margin-top:5px;font-size:13px">
                        Catatan: {{ $technician->pivot->notes }}
                    </p>
                @endif

            </div>
        @endforeach
    </div>
@endif

                        {{-- CARD CATATAN ADMIN (HANYA TAMPIL JIKA ADMIN MEMBERIKAN CATATAN) --}}
                        @if ($c->admin_note)
                            <div class="detail-callout callout-admin-note">
                                <div class="detail-callout-header">
                                    <span class="detail-callout-title">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                            <polyline points="14 2 14 8 20 8"/>
                                            <line x1="16" y1="13" x2="8" y2="13"/>
                                            <line x1="16" y1="17" x2="8" y2="17"/>
                                        </svg>
                                        <span>Catatan Admin</span>
                                    </span>

                                    @if ($c->forwarded_at)
                                        <span class="detail-callout-time">
                                            {{ $c->forwarded_at->translatedFormat('d M Y, H:i') }} WIB
                                        </span>
                                    @endif
                                </div>
                                <p class="detail-callout-body">{{ $c->admin_note }}</p>
                            </div>
                        @endif

                        {{-- CARD ALASAN PENOLAKAN --}}
                        @if ($c->rejection_reason)
                            <div class="detail-callout callout-rejection">
                                <div class="detail-callout-header">
                                    <span class="detail-callout-title">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"/>
                                            <line x1="15" y1="9" x2="9" y2="15"/>
                                            <line x1="9" y1="9" x2="15" y2="15"/>
                                        </svg>
                                        <span>Alasan Penolakan</span>
                                    </span>
                                </div>
                                <p class="detail-callout-body">{{ $c->rejection_reason }}</p>
                            </div>
                        @endif

                        {{-- AREA KONFIRMASI SELESAI (KHUSUS STATUS menunggu_konfirmasi) --}}
                        @if ($c->status === 'menunggu_konfirmasi')
                            <div class="confirm-action-box">
                                <div class="confirm-action-copy">
                                    <div class="confirm-action-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"/>
                                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                                            <line x1="12" y1="17" x2="12.01" y2="17"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <strong>Apakah pengaduan sudah selesai diperbaiki?</strong>
                                        <p>Silakan konfirmasi jika keluhan pada unit hunian Anda sudah benar-benar selesai.</p>
                                    </div>
                                </div>

                                <form method="POST"
                                      action="{{ route('penghuni.pengaduan.confirm', $c->id) }}"
                                      class="js-confirm-selesai">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn-open-confirm-modal">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                        <span>Konfirmasi Selesai</span>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="empty-complaint-state">
                        <div class="empty-complaint-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a4 4 0 0 1-4 4H7l-4 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/>
                                <path d="M8 10h8M8 14h5"/>
                            </svg>
                        </div>
                        <h3>Belum ada pengaduan</h3>
                        <p>Pengaduan yang Anda kirim melalui formulir di samping akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>
        </section>

    </div>
</div>

{{-- =========================================================
     MODAL KONFIRMASI PENGADUAN (ANIMASI BERTAHAP + SVG CHECK)
     ========================================================= --}}
<div id="confirmSelesaiModal"
     class="alivare-confirm-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="confirmModalTitle"
     aria-describedby="confirmModalDescription"
     aria-hidden="true">

    <div class="alivare-confirm-dialog" onclick="event.stopPropagation()">
        <div class="alivare-confirm-icon-stage" aria-hidden="true">
          <svg class="alivare-confirm-svg" viewBox="0 0 64 64">
    <circle class="icon-circle-bg" cx="32" cy="32" r="28"></circle>
    <path class="icon-check-mark"
          d="M19 32.5 L27.5 41 L45 23"
          fill="none"/>
</svg>
        </div>

        <h2 id="confirmModalTitle" class="alivare-confirm-title">
            Konfirmasi Pengaduan
        </h2>

        <p id="confirmModalDescription" class="alivare-confirm-desc">
            Apakah Anda yakin pengaduan ini sudah selesai diperbaiki?
        </p>

        <div class="alivare-confirm-actions">
            <button type="button" id="cancelConfirmSelesai" class="btn-modal-cancel">
                Batal
            </button>

            <button type="button" id="submitConfirmSelesai" class="btn-modal-confirm">
                <span class="btn-loading-spinner" aria-hidden="true"></span>
                <span id="submitConfirmSelesaiText">Ya, Sudah Selesai</span>
            </button>
        </div>
    </div>
</div>

{{-- MODAL PREVIEW FOTO BUKTI PENGADUAN --}}
<div
    class="photo-lightbox-overlay"
    id="tenantPhotoLightbox"
    aria-hidden="true"
>
    <div
        class="photo-lightbox-box"
        role="dialog"
        aria-modal="true"
        aria-labelledby="tenantPhotoTitle"
    >
        <div class="photo-lightbox-head">
            <h4 id="tenantPhotoTitle">Foto Bukti Pengaduan</h4>

            <button
                type="button"
                class="photo-lightbox-close"
                onclick="closePhotoModal()"
                aria-label="Tutup"
            >×</button>
        </div>

        <div class="photo-lightbox-body">
            <div class="photo-lightbox-canvas">
                <img
                    id="tenantPhotoPreview"
                    src=""
                    alt="Foto bukti kerusakan"
                >
            </div>
        </div>

        <div class="photo-lightbox-foot">
            <button
                type="button"
                class="photo-lightbox-close"
                onclick="closePhotoModal()"
            >
                Tutup
            </button>

            <a
                id="tenantPhotoFull"
                href="#"
                target="_blank"
                rel="noopener"
                class="photo-lightbox-full"
            >
                Buka Ukuran Penuh
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Loading State pada Form Buat Pengaduan Baru
    const createForm = document.getElementById('createComplaintForm');
    const createSubmitBtn = document.getElementById('submitCreateComplaintBtn');
    const createSubmitText = document.getElementById('submitCreateComplaintText');
    let isCreating = false;

    if (createForm && createSubmitBtn) {
        createForm.addEventListener('submit', function (event) {
            if (isCreating) {
                event.preventDefault();
                return;
            }
            isCreating = true;
            createSubmitBtn.disabled = true;
            createSubmitBtn.classList.add('is-loading');
            const submitIcon = createSubmitBtn.querySelector('.btn-submit-icon');
            if (submitIcon) submitIcon.style.display = 'none';
            if (createSubmitText) createSubmitText.textContent = 'Mengirim Pengaduan...';

        });
    }

    // 2. Preview foto pengaduan sebelum formulir dikirim
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');
    const photoPreviewContainer = document.getElementById('photoPreviewContainer');
    const removePhotoButton = document.getElementById('removePhoto');

    function clearPhotoPreview() {
        if (photoInput) photoInput.value = '';
        if (photoPreview) photoPreview.src = '';
        if (photoPreviewContainer) photoPreviewContainer.style.display = 'none';
    }

    if (photoInput && photoPreview && photoPreviewContainer) {
        photoInput.addEventListener('change', function () {
            const file = this.files && this.files[0];

            if (!file) {
                clearPhotoPreview();
                return;
            }

            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!allowedTypes.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                clearPhotoPreview();
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran foto maksimal 5 MB.');
                clearPhotoPreview();
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                photoPreview.src = event.target.result;
                photoPreviewContainer.style.display = 'block';
            };

            reader.readAsDataURL(file);
        });
    }

    if (removePhotoButton) {
        removePhotoButton.addEventListener('click', clearPhotoPreview);
    }

    // 3. Modal Konfirmasi Pengaduan Selesai dengan Sequenced SVG Check Animation
    const modalOverlay = document.getElementById('confirmSelesaiModal');
    const cancelButton = document.getElementById('cancelConfirmSelesai');
    const confirmButton = document.getElementById('submitConfirmSelesai');
    const confirmButtonText = document.getElementById('submitConfirmSelesaiText');

    let selectedForm = null;
    let isConfirmSubmitting = false;
    let closeTimeout = null;
    let lastFocusedElement = null;

    function lockPageScroll() {
        const scrollBarGap = window.innerWidth - document.documentElement.clientWidth;
        document.body.style.overflow = 'hidden';
        if (scrollBarGap > 0) {
            document.body.style.paddingRight = scrollBarGap + 'px';
        }
    }

    function unlockPageScroll() {
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    }

    function resetConfirmButtonState() {
        isConfirmSubmitting = false;
        confirmButton.disabled = false;
        cancelButton.disabled = false;
        confirmButton.classList.remove('is-loading');
        confirmButtonText.textContent = 'Ya, Sudah Selesai';
    }

    function replaySvgCheckAnimation() {
        const iconStage = modalOverlay.querySelector('.alivare-confirm-icon-stage');
        if (!iconStage) return;
        const svgEl = iconStage.querySelector('svg');
        if (!svgEl) return;
        const clonedSvg = svgEl.cloneNode(true);
        iconStage.replaceChild(clonedSvg, svgEl);
    }

    function openConfirmModal(targetForm) {
        if (!modalOverlay || !targetForm) return;

        if (closeTimeout) {
            clearTimeout(closeTimeout);
            closeTimeout = null;
        }

        lastFocusedElement = document.activeElement;
        selectedForm = targetForm;
        resetConfirmButtonState();
        replaySvgCheckAnimation();

        modalOverlay.classList.remove('is-closing', 'is-open');
        modalOverlay.setAttribute('aria-hidden', 'false');
        lockPageScroll();

        // Force reflow agar transisi CSS & keyframes SVG berjalan dari awal
        void modalOverlay.offsetWidth;

        requestAnimationFrame(function () {
            modalOverlay.classList.add('is-open');
            setTimeout(function () {
                confirmButton.focus();
            }, 140);
        });
    }

    function closeConfirmModal() {
        if (!modalOverlay || isConfirmSubmitting || !modalOverlay.classList.contains('is-open')) {
            return;
        }

        modalOverlay.classList.add('is-closing');
        modalOverlay.classList.remove('is-open');
        modalOverlay.setAttribute('aria-hidden', 'true');

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const closeDuration = prefersReducedMotion ? 0 : 250;

        closeTimeout = setTimeout(function () {
            modalOverlay.classList.remove('is-closing');
            unlockPageScroll();
            selectedForm = null;

            if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                lastFocusedElement.focus();
            }
        }, closeDuration);
    }

    document.querySelectorAll('.js-confirm-selesai').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            openConfirmModal(form);
        });
    });

    if (cancelButton) {
        cancelButton.addEventListener('click', function () {
            closeConfirmModal();
        });
    }

    if (confirmButton) {
        confirmButton.addEventListener('click', function () {
            if (!selectedForm || isConfirmSubmitting) return;

            isConfirmSubmitting = true;
            confirmButton.disabled = true;
            cancelButton.disabled = true;
            confirmButton.classList.add('is-loading');
            confirmButtonText.textContent = 'Memproses...';

            selectedForm.submit();
        });
    }

    if (modalOverlay) {
        modalOverlay.addEventListener('click', function (event) {
            if (event.target === modalOverlay) {
                closeConfirmModal();
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modalOverlay && modalOverlay.classList.contains('is-open')) {
            closeConfirmModal();
        }
    });
});
</script>
<script>
    function openPhotoModal(url, title) {
        const modal = document.getElementById('tenantPhotoLightbox');
        const image = document.getElementById('tenantPhotoPreview');
        const fullButton = document.getElementById('tenantPhotoFull');
        const titleElement = document.getElementById('tenantPhotoTitle');

        if (!modal || !image || !fullButton || !titleElement) return;

        image.src = url;
        fullButton.href = url;

        titleElement.textContent = title
            ? 'Foto Bukti — ' + title
            : 'Foto Bukti Pengaduan';

        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';
    }

    function closePhotoModal() {
        const modal = document.getElementById('tenantPhotoLightbox');

        if (!modal) return;

        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('tenantPhotoLightbox');

        if (modal) {
            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closePhotoModal();
                }
            });
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closePhotoModal();
            }
        });
    });
</script>
@endsection