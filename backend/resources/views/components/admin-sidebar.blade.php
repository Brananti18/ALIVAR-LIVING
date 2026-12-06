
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
        <span>Buat Pengumuman</span>
    </a>

    <a href="{{ route('admin.reimbursements.index') }}"
       class="menu-item {{ request()->routeIs('admin.reimbursements.*') ? 'active' : '' }}">
        <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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

    <a href="{{ route('admin.bills.index') }}"
       class="menu-item {{ request()->routeIs('admin.bills.*') ? 'active' : '' }}">
        <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="17" rx="2"/>
                <path d="M16 2v4M8 2v4M3 10h18"/>
                <path d="M8 14h3M8 17h7"/>
            </svg>
        </span>
        <span>Manajemen Tagihan</span>
    </a>


    <a href="{{ route('admin.payments.index') }}"
       class="menu-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
        <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="5" width="20" height="14" rx="2"/>
                <path d="M2 10h20"/>
                <path d="M6 15h4"/>
            </svg>
        </span>
        <span>Verifikasi Pembayaran</span>
    </a>

    <a href="{{ route('admin.technicians.index') }}"
       class="menu-item {{ request()->routeIs('admin.technicians.*') ? 'active' : '' }}">
        <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4L14 12l-2-2z"/>
            </svg>
        </span>
        <span>Manajemen Teknisi</span>
    </a>
</aside>


<style>
    /* SIDEBAR UTAMA */
    .sidebar {
        width: 240px;
        min-width: 240px;
        min-height: 100vh;
        flex-shrink: 0;
        background: #0f172a;
        color: #fff;
        padding: 20px 13px;
        display: flex;
        flex-direction: column;
    }

    /* LOGO */
   .sidebar .brand {
    height: 48px;
    padding: 2px 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    border-radius: 8px;
    margin-bottom: 24px;
}

   .sidebar .brand img {
    height: 44px !important;
    width: auto !important;
    max-width: 100% !important;
    object-fit: contain;
}

    /* LABEL MENU */
    .sidebar .menu-label {
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin: 16px 8px 8px;
    }

    /* ITEM MENU */
    .sidebar .menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 4px;
        border-radius: 8px;
        color: #94a3b8;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.4;
        text-decoration: none;
        transition: background .2s, color .2s;
    }

    .sidebar .menu-item:hover {
        background: #1e293b;
        color: #fff;
    }

    .sidebar .menu-item.active {
        background: #2563eb;
        color: #fff;
        font-weight: 600;
    }

    /* IKON */
    .sidebar .menu-icon {
        width: 20px;
        height: 20px;
        min-width: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sidebar .menu-icon svg {
        width: 18px;
        height: 18px;
    }

    @media (max-width: 768px) {
        .sidebar {
            width: 100%;
            min-width: 0;
            min-height: auto;
        }
    }
</style>

