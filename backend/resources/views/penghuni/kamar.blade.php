@extends('penghuni.layout')

@section('title', 'Kamar & Kontrak')

@section('content')
@php
    $tenant   = $tenant ?? null;
    $room     = $tenant?->room;
    $hasRoom  = $room !== null;
    $property = $room?->property;

    $linkedUser = $tenant?->user;

    $tenantDisplayName = (
        $linkedUser &&
        $tenant->email &&
        strtolower(trim($linkedUser->email)) === strtolower(trim($tenant->email))
    )
        ? $linkedUser->name
        : ($tenant?->name ?? '-');

    $sisa = '-';
    $isContractExpired = false;
    $isContractNearEnd = false;

    if ($hasRoom && $tenant->move_out_date) {
        if ($tenant->move_out_date->isFuture()) {
            $daysLeft = (int) now()->diffInDays($tenant->move_out_date);
            $sisa = $daysLeft . ' hari';
            $isContractNearEnd = $daysLeft <= 14;
        } else {
            $sisa = 'Berakhir';
            $isContractExpired = true;
        }
    }

    $hasUnpaidBills = ($unpaidCount ?? 0) > 0;
@endphp

<style>
    .alivare-room-page {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        color: #0f172a;
    }

    .alivare-room-page * {
        box-sizing: border-box;
    }

    /* 1. PAGE HEADER */
    .alivare-room-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .alivare-room-header h1 {
        margin: 0 0 6px;
        font-size: 26px;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.025em;
        line-height: 1.25;
    }

    .alivare-room-header .alivare-room-subtitle {
        margin: 0;
        font-size: 14px;
        color: #64748b;
        line-height: 1.5;
    }

    .alivare-room-property-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 99px;
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }

    .alivare-room-property-pill svg {
        width: 15px;
        height: 15px;
        color: #2563eb;
        flex-shrink: 0;
    }

    /* 2. FOUR STATS CARDS */
    .alivare-room-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .alivare-room-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .alivare-room-stat-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.08);
    }

    .alivare-room-stat-meta {
        min-width: 0;
    }

    .alivare-room-stat-label {
        display: block;
        color: #64748b;
        font-size: 12.5px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .alivare-room-stat-value {
        display: block;
        color: #0f172a;
        font-size: 20px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.015em;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .alivare-room-stat-value.is-success {
        color: #16a34a;
    }

    .alivare-room-stat-value.is-warning {
        color: #d97706;
    }

    .alivare-room-stat-value.is-danger {
        color: #dc2626;
    }

    .alivare-room-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .alivare-room-stat-icon svg {
        width: 21px;
        height: 21px;
    }

    .alivare-room-stat-icon.blue {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    .alivare-room-stat-icon.orange {
        background: #fff7ed;
        color: #ea580c;
        border: 1px solid #fed7aa;
    }

    .alivare-room-stat-icon.purple {
        background: #f5f3ff;
        color: #7c3aed;
        border: 1px solid #ddd6fe;
    }

    .alivare-room-stat-icon.green {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }

    /* 3. MAIN TWO-COLUMN LAYOUT */
    .alivare-room-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    .alivare-room-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .alivare-room-card-head {
        padding: 18px 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .alivare-room-card-title {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alivare-room-card-title-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .alivare-room-card-title-icon svg {
        width: 16px;
        height: 16px;
    }

    .alivare-room-card-head h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
    }

    .alivare-room-card-body {
        padding: 22px 24px 24px;
    }

    /* 4. ROOM PHOTO SHOWCASE */
    .alivare-room-media {
        position: relative;
        width: 100%;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background: #f1f5f9;
        margin-bottom: 20px;
    }

    .alivare-room-media img {
        width: 100%;
        aspect-ratio: 16 / 9;
        max-height: 320px;
        object-fit: cover;
        display: block;
    }

    .alivare-room-media-empty {
        width: 100%;
        min-height: 210px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        color: #64748b;
        text-align: center;
    }

    .alivare-room-media-empty svg {
        width: 36px;
        height: 36px;
        color: #94a3b8;
    }

    .alivare-room-media-empty span {
        font-size: 13px;
        font-weight: 500;
    }

    /* Highlight Harga Sewa & Nomor Kamar */
    .alivare-room-price-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 18px;
        margin-bottom: 18px;
        background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
        border: 1px solid #bfdbfe;
        border-left: 4px solid #2563eb;
        border-radius: 12px;
        flex-wrap: wrap;
    }

    .alivare-room-price-banner-left span {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #475569;
        margin-bottom: 3px;
    }

    .alivare-room-price-banner-left strong {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        font-variant-numeric: tabular-nums;
    }

    .alivare-room-price-banner-left small {
        font-size: 13px;
        font-weight: 500;
        color: #64748b;
    }

    .alivare-room-number-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: #ffffff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        color: #2563eb;
        font-size: 13px;
        font-weight: 700;
    }

    /* Spec List */
    .alivare-spec-list {
        margin: 0;
        padding: 0;
    }

    .alivare-spec-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13.5px;
    }

    .alivare-spec-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .alivare-spec-row:first-child {
        padding-top: 0;
    }

    .alivare-spec-row dt {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        font-weight: 500;
        flex-shrink: 0;
    }

    .alivare-spec-row dt svg {
        width: 15px;
        height: 15px;
        color: #94a3b8;
        flex-shrink: 0;
    }

    .alivare-spec-row dd {
        margin: 0;
        color: #0f172a;
        font-weight: 600;
        text-align: right;
        line-height: 1.5;
        word-break: break-word;
    }

    /* 5. FACILITIES SECTION */
    .alivare-facilities-block {
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .alivare-facilities-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .alivare-facilities-head h3 {
        margin: 0;
        font-size: 14.5px;
        font-weight: 700;
        color: #0f172a;
    }

    .alivare-facilities-count {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        background: #f1f5f9;
        padding: 3px 10px;
        border-radius: 99px;
    }

    .alivare-facilities-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .alivare-facility-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        transition: border-color 0.16s ease, background-color 0.16s ease;
    }

    .alivare-facility-item:hover {
        background: #ffffff;
        border-color: #cbd5e1;
    }

    .alivare-facility-item.is-custom {
        background: #f8fbff;
        border-color: #dbeafe;
    }

    .alivare-facility-left {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }

    .alivare-facility-icon {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #2563eb;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .alivare-facility-icon svg {
        width: 14px;
        height: 14px;
    }

    .alivare-facility-name {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.35;
        word-break: break-word;
    }

    .alivare-facility-custom-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 99px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #2563eb;
        font-size: 10.5px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .alivare-facilities-empty {
        padding: 16px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        color: #64748b;
        font-size: 13px;
        text-align: center;
        margin: 0;
    }

    /* 6. CONTRACT PANEL */
    .alivare-contract-card {
        position: sticky;
        top: 90px;
    }

    .alivare-contract-tenant-box {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        margin-bottom: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .alivare-contract-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #2563eb;
        font-size: 16px;
        font-weight: 700;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .alivare-contract-tenant-info span {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 2px;
    }

    .alivare-contract-tenant-info strong {
        display: block;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }

    .alivare-contract-note-box {
        margin-top: 16px;
        padding: 13px 15px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .alivare-contract-note-box span {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 5px;
    }

    .alivare-contract-note-box p {
        margin: 0;
        font-size: 13px;
        color: #334155;
        line-height: 1.55;
        word-break: break-word;
    }

    /* 7. EMPTY STATE */
    .alivare-no-room-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 64px 24px;
        text-align: center;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .alivare-no-room-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #2563eb;
        display: grid;
        place-items: center;
        margin-bottom: 18px;
    }

    .alivare-no-room-icon svg {
        width: 30px;
        height: 30px;
    }

    .alivare-no-room-card h2 {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
    }

    .alivare-no-room-card p {
        margin: 0 0 20px;
        max-width: 460px;
        font-size: 13.5px;
        color: #64748b;
        line-height: 1.65;
    }

    .alivare-no-room-hint {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 99px;
        font-size: 12.5px;
        color: #475569;
        font-weight: 500;
    }

    .alivare-no-room-hint svg {
        width: 15px;
        height: 15px;
        color: #2563eb;
        flex-shrink: 0;
    }

    /* ====== RESPONSIVE BREAKPOINTS ====== */
    @media (max-width: 1080px) {
        .alivare-room-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .alivare-room-grid {
            grid-template-columns: 1fr;
        }

        .alivare-contract-card {
            position: static;
        }
    }

    @media (max-width: 640px) {
        .alivare-room-stats {
            grid-template-columns: 1fr;
        }

        .alivare-facilities-grid {
            grid-template-columns: 1fr;
        }

        .alivare-room-card-head,
        .alivare-room-card-body {
            padding-left: 18px;
            padding-right: 18px;
        }

        .alivare-spec-row {
            flex-direction: column;
            gap: 4px;
        }

        .alivare-spec-row dd {
            text-align: left;
        }
    }
</style>

<div class="alivare-room-page">

    {{-- HEADER HALAMAN --}}
    <section class="alivare-room-header">
        <div>
            <h1>Kamar &amp; Kontrak</h1>
            <p class="alivare-room-subtitle">
                Informasi lengkap kamar hunian, fasilitas tersedia, dan masa berlaku kontrak sewa Anda.
            </p>
        </div>

        @if ($hasRoom && $property?->name)
            <div class="alivare-room-property-pill">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 21h18"/>
                    <path d="M5 21V7l8-4v18"/>
                    <path d="M19 21V11l-6-4"/>
                    <path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
                </svg>
                <span>{{ $property->name }}</span>
            </div>
        @endif
    </section>

    @if (! $hasRoom)
        {{-- ====== KONDISI BELUM ADA KAMAR DARI PEMILIK ====== --}}
        <section class="alivare-no-room-card" aria-label="Status Penetapan Kamar">
            <div class="alivare-no-room-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 4v16"/>
                    <path d="M2 8h18a2 2 0 0 1 2 2v10"/>
                    <path d="M2 17h20"/>
                    <circle cx="6" cy="11" r="2"/>
                </svg>
            </div>

            <h2>Anda belum memiliki kamar</h2>
            <p>
                Kamar akan muncul di sini setelah pemilik menambahkan kamar dan menetapkannya untuk Anda.
                Detail kamar, jatuh tempo sewa, dan kontrak akan terisi otomatis.
            </p>

            <div class="alivare-no-room-hint">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="16" x2="12" y2="12"/>
                    <line x1="12" y1="8" x2="12.01" y2="8"/>
                </svg>
                <span>Hubungi pengelola properti apabila Anda sudah melakukan pemesanan kamar.</span>
            </div>
        </section>
    @else
        {{-- ====== 4 KARTU STATISTIK KAMAR ====== --}}
        <section class="alivare-room-stats" aria-label="Ringkasan Kamar dan Sewa">
            {{-- 1. Nomor Kamar --}}
            <div class="alivare-room-stat-card">
                <div class="alivare-room-stat-meta">
                    <span class="alivare-room-stat-label">Nomor Kamar</span>
                    <span class="alivare-room-stat-value">{{ $room->room_number }}</span>
                </div>
                <div class="alivare-room-stat-icon blue" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 4v16"/>
                        <path d="M2 8h18a2 2 0 0 1 2 2v10"/>
                        <path d="M2 17h20"/>
                        <circle cx="6" cy="11" r="2"/>
                    </svg>
                </div>
            </div>

            {{-- 2. Jatuh Tempo Sewa --}}
            <div class="alivare-room-stat-card">
                <div class="alivare-room-stat-meta">
                    <span class="alivare-room-stat-label">Jatuh Tempo Sewa</span>
                    <span class="alivare-room-stat-value {{ $nextBill ? 'is-warning' : 'is-success' }}">
                        {{ $nextBill?->due_date?->format('d M Y') ?? 'Lunas' }}
                    </span>
                </div>
                <div class="alivare-room-stat-icon orange" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                </div>
            </div>

            {{-- 3. Sisa Kontrak --}}
            <div class="alivare-room-stat-card">
                <div class="alivare-room-stat-meta">
                    <span class="alivare-room-stat-label">Sisa Kontrak</span>
                    <span class="alivare-room-stat-value {{ $isContractExpired ? 'is-danger' : ($isContractNearEnd ? 'is-warning' : '') }}">
                        {{ $sisa }}
                    </span>
                </div>
                <div class="alivare-room-stat-icon purple" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 6v6l4 2"/>
                    </svg>
                </div>
            </div>

            {{-- 4. Tagihan Aktif --}}
            <div class="alivare-room-stat-card">
                <div class="alivare-room-stat-meta">
                    <span class="alivare-room-stat-label">Tagihan Aktif</span>
                    <span class="alivare-room-stat-value {{ $hasUnpaidBills ? 'is-warning' : 'is-success' }}">
                        {{ $unpaidCount ?? 0 }}
                    </span>
                </div>
                <div class="alivare-room-stat-icon green" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <path d="M14 2v6h6"/>
                    </svg>
                </div>
            </div>
        </section>

        {{-- ====== KONTEN UTAMA 2 KOLOM SEIMBANG ====== --}}
        <section class="alivare-room-grid">

            {{-- KOLOM KIRI: DETAIL KAMAR & FASILITAS --}}
            <article class="alivare-room-card">
                <div class="alivare-room-card-head">
                    <div class="alivare-room-card-title">
                        <div class="alivare-room-card-title-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                        </div>
                        <h2>Detail Kamar</h2>
                    </div>

                    <span class="status {{ $room->status }}">{{ ucfirst($room->status) }}</span>
                </div>

                <div class="alivare-room-card-body">

                    {{-- Foto Kamar --}}
                    <div class="alivare-room-media">
                        @if ($room->photo)
                            <img
                                src="{{ asset('storage/' . $room->photo) }}"
                                alt="Foto kamar {{ $room->room_number }}"
                            >
                        @else
                            <div class="alivare-room-media-empty">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                    <polyline points="21 15 16 10 5 21"/>
                                </svg>
                                <span>Foto kamar belum tersedia</span>
                            </div>
                        @endif
                    </div>

                    {{-- Sorotan Harga Sewa & Nomor Kamar --}}
                    <div class="alivare-room-price-banner">
                        <div class="alivare-room-price-banner-left">
                            <span>Harga Sewa Bulanan</span>
                            <strong>Rp {{ number_format($room->price, 0, ',', '.') }}</strong>
                            <small>/ bulan</small>
                        </div>

                        <div class="alivare-room-number-tag">
                            Kamar {{ $room->room_number }}
                        </div>
                    </div>

                    {{-- Spesifikasi Kamar --}}
                    <dl class="alivare-spec-list">
                        <div class="alivare-spec-row">
                            <dt>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 21h18"/>
                                    <path d="M5 21V7l8-4v18"/>
                                    <path d="M19 21V11l-6-4"/>
                                </svg>
                                <span>Properti</span>
                            </dt>
                            <dd>{{ $property?->name ?? '-' }}</dd>
                        </div>

                        <div class="alivare-spec-row">
                            <dt>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <span>Alamat</span>
                            </dt>
                            <dd>{{ $property?->address ?? '-' }}</dd>
                        </div>

                        <div class="alivare-spec-row">
                            <dt>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                                </svg>
                                <span>Nomor kamar</span>
                            </dt>
                            <dd>{{ $room->room_number }}</dd>
                        </div>

                        <div class="alivare-spec-row">
                            <dt>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="12" y1="1" x2="12" y2="23"/>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                </svg>
                                <span>Harga sewa</span>
                            </dt>
                            <dd>Rp {{ number_format($room->price, 0, ',', '.') }} / bulan</dd>
                        </div>

                        <div class="alivare-spec-row">
                            <dt>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                                <span>Status kamar</span>
                            </dt>
                            <dd>
                                <span class="status {{ $room->status }}">{{ ucfirst($room->status) }}</span>
                            </dd>
                        </div>
                    </dl>

                    {{-- FASILITAS KAMAR --}}
                    <div class="alivare-facilities-block">
                        <div class="alivare-facilities-head">
                            <h3>Fasilitas Kamar</h3>
                            @if ($room->facilities->isNotEmpty())
                                <span class="alivare-facilities-count">{{ $room->facilities->count() }} fasilitas</span>
                            @endif
                        </div>

                        @if ($room->facilities->isNotEmpty())
                            <div class="alivare-facilities-grid">
                                @foreach ($room->facilities as $facility)
                                    @php
                                        $fname = strtolower(trim($facility->facility_name));
                                    @endphp
                                    <div class="alivare-facility-item {{ $facility->type === 'custom' ? 'is-custom' : '' }}">
                                        <div class="alivare-facility-left">
                                            <span class="alivare-facility-icon" aria-hidden="true">
                                                @if (str_contains($fname, 'ac'))
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 2v20M2 12h20M4.93 4.93l14.14 14.14M19.07 4.93L4.93 19.07"/>
                                                    </svg>
                                                @elseif (str_contains($fname, 'wi-fi') || str_contains($fname, 'wifi'))
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M5 12.55a11 11 0 0 1 14.08 0"/>
                                                        <path d="M1.42 9a16 16 0 0 1 21.16 0"/>
                                                        <path d="M8.53 16.11a6 6 0 0 1 6.95 0"/>
                                                        <line x1="12" y1="20" x2="12.01" y2="20"/>
                                                    </svg>
                                                @elseif (str_contains($fname, 'kasur'))
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M2 4v16"/>
                                                        <path d="M2 8h18a2 2 0 0 1 2 2v10"/>
                                                        <path d="M2 17h20"/>
                                                        <circle cx="6" cy="11" r="2"/>
                                                    </svg>
                                                @elseif (str_contains($fname, 'lemari'))
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="4" y="2" width="16" height="20" rx="2"/>
                                                        <line x1="12" y1="2" x2="12" y2="22"/>
                                                        <line x1="9" y1="11" x2="9" y2="13"/>
                                                        <line x1="15" y1="11" x2="15" y2="13"/>
                                                    </svg>
                                                @elseif (str_contains($fname, 'meja'))
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="3" y="6" width="18" height="4" rx="1"/>
                                                        <line x1="5" y1="10" x2="5" y2="20"/>
                                                        <line x1="19" y1="10" x2="19" y2="20"/>
                                                    </svg>
                                                @elseif (str_contains($fname, 'kursi'))
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M6 3v11h12"/>
                                                        <path d="M6 14v7"/>
                                                        <path d="M18 14v7"/>
                                                        <path d="M6 9h9"/>
                                                    </svg>
                                                @elseif (str_contains($fname, 'kamar mandi'))
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M4 12h16a1 1 0 0 1 1 1v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4v-3a1 1 0 0 1 1-1z"/>
                                                        <path d="M6 12V5a2 2 0 0 1 2-2h3v2.25"/>
                                                    </svg>
                                                @elseif (str_contains($fname, 'water heater'))
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
                                                    </svg>
                                                @elseif (str_contains($fname, 'televisi') || $fname === 'tv')
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="2" y="7" width="20" height="15" rx="2" ry="2"/>
                                                        <polyline points="17 2 12 7 7 2"/>
                                                    </svg>
                                                @elseif (str_contains($fname, 'kulkas'))
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="5" y="2" width="14" height="20" rx="2"/>
                                                        <line x1="5" y1="10" x2="19" y2="10"/>
                                                        <line x1="9" y1="6" x2="9" y2="7"/>
                                                        <line x1="9" y1="14" x2="9" y2="16"/>
                                                    </svg>
                                                @else
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="20 6 9 17 4 12"/>
                                                    </svg>
                                                @endif
                                            </span>

                                            <span class="alivare-facility-name">{{ $facility->facility_name }}</span>
                                        </div>

                                        @if ($facility->type === 'custom')
                                            <span class="alivare-facility-custom-badge">Tambahan</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="alivare-facilities-empty">
                                Belum ada informasi fasilitas kamar.
                            </p>
                        @endif
                    </div>

                </div>
            </article>

            {{-- KOLOM KANAN: DETAIL KONTRAK --}}
            <article class="alivare-room-card alivare-contract-card">
                <div class="alivare-room-card-head">
                    <div class="alivare-room-card-title">
                        <div class="alivare-room-card-title-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                            </svg>
                        </div>
                        <h2>Detail Kontrak</h2>
                    </div>

                    <span class="status {{ strtolower($tenant->status) }}">{{ ucfirst($tenant->status) }}</span>
                </div>

                <div class="alivare-room-card-body">

                    {{-- Identitas Penyewa --}}
                    <div class="alivare-contract-tenant-box">
                        <div class="alivare-contract-avatar" aria-hidden="true">
                            {{ strtoupper(substr($tenantDisplayName, 0, 1)) }}
                        </div>
                        <div class="alivare-contract-tenant-info">
                            <span>Nama Penyewa</span>
                            <strong>{{ $tenantDisplayName }}</strong>
                        </div>
                    </div>

                    {{-- Rincian Kontrak --}}
                    <dl class="alivare-spec-list">
                        <div class="alivare-spec-row">
                            <dt>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                <span>Nama penyewa</span>
                            </dt>
                            <dd>{{ $tenantDisplayName }}</dd>
                        </div>

                        <div class="alivare-spec-row">
                            <dt>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                <span>Tanggal masuk</span>
                            </dt>
                            <dd>{{ $tenant->move_in_date?->format('d M Y') ?? '-' }}</dd>
                        </div>

                        <div class="alivare-spec-row">
                            <dt>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                <span>Tanggal keluar / kontrak berakhir</span>
                            </dt>
                            <dd>{{ $tenant->move_out_date?->format('d M Y') ?? '-' }}</dd>
                        </div>

                        <div class="alivare-spec-row">
                            <dt>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                                <span>Telepon</span>
                            </dt>
                            <dd>{{ $tenant->phone ?: '-' }}</dd>
                        </div>

                        <div class="alivare-spec-row">
                            <dt>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                <span>Status kontrak</span>
                            </dt>
                            <dd>
                                <span class="status {{ strtolower($tenant->status) }}">{{ ucfirst($tenant->status) }}</span>
                            </dd>
                        </div>
                    </dl>

                    {{-- Catatan Pengelola --}}
                    <div class="alivare-contract-note-box">
                        <span>Catatan pengelola</span>
                        <p>{{ $tenant->notes ?: '-' }}</p>
                    </div>

                </div>
            </article>

        </section>
    @endif

</div>
@endsection