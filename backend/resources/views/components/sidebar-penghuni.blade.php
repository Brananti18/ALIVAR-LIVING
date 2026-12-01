@php
    $items = [
        ['penghuni.kamar', 'Kamar & Kontrak', '<path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><circle cx="6" cy="11" r="2"/>'],
        ['penghuni.pembayaran', 'Pembayaran', '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/>'],
        ['penghuni.pengaduan', 'Pengaduan', '<path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/><path d="M8 12h.01M12 12h.01M16 12h.01"/>'],
    ];
@endphp

<style>
    .sidebar .menu-title {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        letter-spacing: 0.5px;
        margin: 0 8px 12px;
        text-transform: uppercase;
    }

    .sidebar .side-nav {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .sidebar .side-link {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 12px;
        padding: 11px 14px;
        border-radius: 12px;
        color: #334155;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        text-decoration: none;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .sidebar .side-link svg {
        width: 20px !important;
        height: 20px !important;
        min-width: 20px;
        min-height: 20px;
        max-width: 20px;
        max-height: 20px;
        flex-shrink: 0;
        display: block;
    }

    .sidebar .side-link:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .sidebar .side-link.active {
        background: #eff6ff;
        color: #2563eb;
    }
</style>

<div class="menu-title">MENU UTAMA</div>
<nav class="side-nav" aria-label="Menu Utama Penghuni">
    @foreach ($items as [$name, $label, $icon])
        <a href="{{ route($name) }}" class="side-link {{ request()->routeIs($name) ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
            <span>{{ $label }}</span>
        </a>
    @endforeach
</nav>