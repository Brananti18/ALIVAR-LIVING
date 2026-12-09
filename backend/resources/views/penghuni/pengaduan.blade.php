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

   .status-pill.proses {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}

.status-pill.mencari-teknisi {
    background: #fffbeb;
    color: #b45309;
    border: 1px solid #fde68a;
}

.status-pill.selesai {
    background: #f0fdf4;
    color: #15803d;
    border: 1px solid #bbf7d0;
}

.status-pill.pending {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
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
                    <span>Pengaduan Anda akan diterima oleh Pemilik Properti untuk ditindaklanjuti. Anda dapat memantau pembaruan status penanganan melalui halaman ini.</span>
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
                       // Pemetaan status pengaduan terbaru
if ($c->status === 'selesai') {
    $statusModifier = 'selesai';
    $statusText = 'Selesai';
} elseif ($c->status === 'mencari teknisi') {
    $statusModifier = 'mencari-teknisi';
    $statusText = 'Mencari Teknisi';
} elseif ($c->status === 'proses') {
    $statusModifier = 'proses';
    $statusText = 'Proses';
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

                     {{-- TIMELINE STATUS PENGADUAN --}}
<div class="process-timeline-box" aria-label="Status Pengaduan">
    <div class="process-timeline-title">
        <span>Alur Penanganan Pengaduan</span>
    </div>

    <div class="timeline-steps">

        {{-- Tahap 1: Pengaduan dibuat --}}
        <div class="timeline-step is-done">
            <div class="timeline-step-node" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>

            <div class="timeline-step-body">
                <div class="timeline-step-head">
                    <span class="timeline-step-label">
                        1. Pengaduan dibuat oleh Penyewa
                    </span>
                    <span class="timeline-step-time">
                        {{ $c->created_at->translatedFormat('d M Y, H:i') }} WIB
                    </span>
                </div>

                <p class="timeline-step-desc">
                    Pengaduan Anda telah berhasil dicatat di sistem ALIVARE.
                </p>
            </div>
        </div>

        {{-- Tahap 2: Pembaruan status oleh Pemilik --}}
        <div class="timeline-step {{ $c->status === 'selesai' ? 'is-done' : 'is-current' }}">
            <div class="timeline-step-node" aria-hidden="true">
                @if ($c->status === 'selesai')
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                @else
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <polyline points="12 7 12 12 15 14"/>
                    </svg>
                @endif
            </div>

            <div class="timeline-step-body">
                <div class="timeline-step-head">
                    <span class="timeline-step-label">
                        2. Status Penanganan oleh Pemilik
                    </span>
                </div>

                <p class="timeline-step-desc">
                    @if ($c->status === 'proses')
                        Pengaduan sedang dalam proses penanganan Pemilik.
                    @elseif ($c->status === 'mencari teknisi')
                        Pemilik sedang mencari teknisi untuk menangani pengaduan Anda.
                    @elseif ($c->status === 'selesai')
                        Pengaduan telah dinyatakan selesai oleh Pemilik.
                    @else
                        Pengaduan menunggu pembaruan status dari Pemilik.
                    @endif
                </p>
            </div>
        </div>

    </div>
</div>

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

    }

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