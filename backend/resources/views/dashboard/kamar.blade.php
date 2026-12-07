<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kamar - ALIVARE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eff6ff;
            --navy: #0f172a;
            --navy-light: #1e293b;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-500: #64748b;
            --slate-800: #1e293b;
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
            --success: #10b981;
            --success-bg: #ecfdf5;
            --warning: #f59e0b;
            --warning-bg: #fffbeb;
            --danger: #ef4444;
            --danger-bg: #fef2f2;
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --shadow-modal: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg-body);
            color: var(--navy);
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input, select { font: inherit; }
        button { cursor: pointer; }

        .topbar {
            min-height: 70px; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between; gap: 32px;
            background: var(--card-bg); border-bottom: 1px solid var(--slate-200);
            position: sticky; top: 0; z-index: 30;
        }
        .brand { display: flex; align-items: center; justify-content: center; height: 100%; width: 170px; flex-shrink: 0; }
        .brand img { height: 44px !important; width: auto !important; max-width: 100% !important; object-fit: contain; }

        .layout { display: flex; min-height: calc(100vh - 70px); }
        .sidebar { width: 220px; padding: 24px 16px; background: var(--card-bg); border-right: 1px solid var(--slate-200); flex-shrink: 0; }
        .main { flex: 1; min-width: 0; max-width: 1280px; margin: 0 auto; padding: 32px; }

        .page-heading { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
        h1 { margin: 0 0 4px; font-size: 26px; font-weight: 700; letter-spacing: -0.5px; }
        .subtitle { color: var(--slate-500); margin: 0; font-size: 14px; }

        .btn {
            display: inline-flex !important; flex-direction: row !important; align-items: center !important;
            justify-content: center !important; gap: 8px !important; padding: 10px 18px !important;
            border-radius: var(--radius-md) !important; font-size: 13px !important; font-weight: 600 !important;
            text-decoration: none !important; transition: all 0.2s ease !important; white-space: nowrap !important; cursor: pointer !important;
        }
        .btn svg { width: 16px !important; height: 16px !important; max-width: 16px !important; max-height: 16px !important; flex: 0 0 16px !important; display: inline-block !important; margin: 0 !important; }
        .btn-primary { background-color: var(--primary) !important; color: #ffffff !important; border: 1px solid var(--primary) !important; box-shadow: var(--shadow-sm) !important; }
        .btn-primary:hover { background-color: var(--primary-hover) !important; transform: translateY(-1px); box-shadow: var(--shadow-md) !important; }
        .btn-secondary { background-color: #ffffff !important; color: var(--navy) !important; border: 1px solid var(--slate-200) !important; }
        .btn-secondary:hover { background-color: var(--slate-100) !important; }
        .btn-danger { background-color: #ffffff !important; color: var(--danger) !important; border: 1px solid #fecaca !important; }
        .btn-danger:hover { background-color: var(--danger-bg) !important; border-color: #fca5a5 !important; }
        .btn-sm { padding: 7px 12px !important; font-size: 12px !important; gap: 6px !important; }
        .btn-sm svg { width: 14px !important; height: 14px !important; max-width: 14px !important; max-height: 14px !important; flex: 0 0 14px !important; }

        .alert { border-radius: var(--radius-md); padding: 14px 16px; margin-bottom: 24px; font-size: 14px; background: var(--success-bg); color: #065f46; border: 1px solid #a7f3d0; }

        .panel { background: var(--card-bg); border: 1px solid var(--slate-200); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); overflow: hidden; }
        .panel-heading { padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--slate-200); }
        .panel-heading h2 { font-size: 16px; font-weight: 700; margin: 0; }
        .panel-heading .subtitle { font-size: 13px; font-weight: 500; }

        .filters { display: flex; gap: 16px; padding: 16px 24px; background: #fcfdfd; border-bottom: 1px solid var(--slate-200); }
        .filter-search-wrapper { position: relative; flex: 1; }
        .filter-search-wrapper svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--slate-500); width: 16px; height: 16px; }
        .filters input, .filters select {
            width: 100%; padding: 9px 14px; border: 1px solid var(--slate-200);
            border-radius: var(--radius-md); background: var(--card-bg);
            color: var(--navy); font-size: 13px; outline: none; transition: 0.2s;
        }
        .filters input { padding-left: 38px; }
        .filters select { min-width: 180px; width: auto; cursor: pointer; }
        .filters input:focus, .filters select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 14px 24px; background: #fcfdfd; color: var(--slate-500); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--slate-200); white-space: nowrap; }
        td { padding: 16px 24px; color: var(--navy); font-size: 14px; border-bottom: 1px solid var(--slate-200); vertical-align: middle; }
        tbody tr { transition: background-color 0.2s; }
        tbody tr:hover { background-color: var(--slate-100); }
        tbody tr:last-child td { border-bottom: none; }

        .status { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 99px; font-size: 12px; font-weight: 600; white-space: nowrap; text-transform: capitalize; }
        .status::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .status.tersedia { background: var(--success-bg); color: var(--success); }
        .status.terisi { background: var(--primary-soft); color: var(--primary); }
        .status.maintenance { background: var(--warning-bg); color: #d97706; }

        .tenant-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 500; color: var(--navy); }
        .tenant-empty { font-size: 13px; color: var(--slate-500); font-style: italic; }

        .actions { display: flex; gap: 8px; align-items: center; }


/* ===== POPUP PREVIEW FOTO KAMAR ===== */
.room-photo-trigger {
    display: inline-flex;
    padding: 0;
    border: 0;
    background: transparent;
    cursor: zoom-in;
    border-radius: 8px;
}

.room-photo-trigger img {
    width: 75px;
    height: 55px;
    object-fit: cover;
    border-radius: 8px;
    transition: transform .2s ease, box-shadow .2s ease;
}

.room-photo-trigger:hover img {
    transform: scale(1.06);
    box-shadow: 0 4px 12px rgba(15, 23, 42, .18);
}


/* ===== POPUP PREVIEW FOTO KAMAR ===== */

.room-photo-preview {
    position: fixed;
    inset: 0;
    z-index: 3000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: rgba(15, 23, 42, .70);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);

    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}

.room-photo-preview.open {
    visibility: visible;
    pointer-events: auto;
}

.room-photo-preview-card {
    width: 100%;
    max-width: 900px;
    height: min(85vh, 760px);
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 20px 50px rgba(0, 0, 0, .25);

    opacity: 0;
    transform: translateY(24px) scale(.93);
}

/* Header */
.room-photo-preview-header {
    height: 52px;
    min-height: 52px;
    padding: 0 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--slate-200);
    background: #fff;
}

.room-photo-preview-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    font-weight: 700;
    color: var(--navy);
}

.room-photo-preview-icon {
    width: 28px;
    height: 28px;
    display: grid;
    place-items: center;
    color: var(--primary);
    background: var(--primary-soft);
    border-radius: 7px;
}

.room-photo-preview-close {
    width: 30px;
    height: 30px;
    border: 1px solid var(--slate-200);
    border-radius: 7px;
    background: white;
    color: var(--slate-500);
    font-size: 20px;
    cursor: pointer;
    display: grid;
    place-items: center;
}

/* Area gambar */
.room-photo-preview-body {
    flex: 1;
    min-height: 0;
    background: #0f172a;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    overflow: hidden;
}

.room-photo-preview-body img {
    display: block;
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 4px;
}

/* Footer */
.room-photo-preview-footer {
    min-height: 58px;
    padding: 10px 16px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    background: #f8fafc;
    border-top: 1px solid var(--slate-200);
}

.room-photo-preview-footer .btn {
    font-size: 12px !important;
}

@media (max-width: 600px) {
    .room-photo-preview {
        padding: 10px;
    }

    .room-photo-preview-card {
        height: 85vh;
    }

    .room-photo-preview-body {
        padding: 10px;
    }
}


.room-photo-preview-close:hover {
    background: #f1f5f9;
}


        .modal-backdrop {
            position: fixed; inset: 0; z-index: 100;
            background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px);
            padding: 20px; display: flex; align-items: center; justify-content: center; overflow-y: auto;
            opacity: 0; visibility: hidden; pointer-events: none;
            transition: opacity 0.3s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .modal-backdrop.open { opacity: 1; visibility: visible; pointer-events: auto; }
        .modal {
            background: var(--card-bg); width: 100%; max-width: 560px; max-height: 90vh; overflow-y: auto; padding: 28px;
            border-radius: var(--radius-xl); box-shadow: var(--shadow-modal); position: relative;
            transform: scale(0.88) translateY(16px);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .modal-backdrop.open .modal { transform: scale(1) translateY(0); }
        .modal h2 { margin: 0 0 4px; font-size: 18px; font-weight: 700; }
        .modal-heading { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-top: 16px; }
        .field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 0; }
        .field.full { grid-column: 1 / -1; }
        .field label { font-weight: 600; font-size: 13px; color: var(--navy); margin-bottom: 0; }
        .field input, .field select {
            width: 100%; padding: 10px 14px; border: 1px solid var(--slate-200);
            border-radius: var(--radius-md); background: var(--card-bg); font-size: 13px;
            transition: 0.2s; outline: none;
        }
        .field input:focus, .field select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        .field small { font-size: 12px; color: var(--slate-500); }
        .facility-section { border: 1px solid var(--slate-200); border-radius: var(--radius-md); padding: 14px; background: #fcfdff; }
        .facility-section-title { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; }
        .facility-section-title strong { font-size: 13px; }
        .facility-checklist { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px; }
        .facility-check { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--navy); cursor: pointer; }
        .facility-check input { width: 16px; height: 16px; accent-color: var(--primary); }
        .custom-facility-entry { display: flex; gap: 8px; }
        .custom-facility-entry input { flex: 1; min-width: 0; }
        .custom-facility-list { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
        .custom-facility-chip { display: inline-flex; align-items: center; gap: 7px; padding: 6px 9px; border-radius: 999px; background: var(--primary-soft); color: #1d4ed8; font-size: 12px; font-weight: 600; }
        .custom-facility-chip button { border: 0; background: transparent; color: inherit; padding: 0; line-height: 1; font-size: 16px; }
        @media (max-width: 520px) { .facility-checklist { grid-template-columns: 1fr; } .custom-facility-entry { flex-direction: column; } }
        .modal-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--slate-200); }

        .empty-state {
            padding: 60px 20px; color: var(--slate-500); text-align: center; background: var(--bg-body);
            border: 1px dashed var(--slate-200); border-radius: var(--radius-lg); margin: 24px;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
        }
        .empty-state svg { display: block; width: 36px; height: 36px; margin: 0 auto 12px; color: #94a3b8; flex-shrink: 0; }
        .empty-state strong { display: block; color: var(--navy); font-size: 15px; margin-bottom: 4px; font-weight: 600; }
        .empty-state p { margin: 0; font-size: 13px; color: var(--slate-500); }

        @media (max-width: 768px) {
            .topbar { padding: 0 16px; }
            .sidebar { display: none; }
            .main { padding: 20px 16px 80px; }
            .page-heading { flex-direction: column; gap: 16px; }
            .page-heading .btn { width: 100%; }
            .filters { flex-direction: column; padding: 16px; }
            .filters select { width: 100%; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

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
        <section class="page-heading">
            <div>
                <h1>Daftar Kamar</h1>
                <p class="subtitle">Kelola kamar dan tetapkan penghuni agar tersinkronisasi otomatis.</p>
            </div>
            <button class="btn btn-primary" type="button" onclick="openAddModal()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Tambah Kamar
            </button>
        </section>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert" style="background:var(--danger-bg);color:#991b1b;border-color:#fecaca">
                <ul style="margin:0;padding-left:20px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="panel">
            <div class="panel-heading">
                <h2>Data Kamar</h2>
                <span class="subtitle">{{ $rooms->count() }} kamar</span>
            </div>

            <div class="filters">
                <div class="filter-search-wrapper">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input id="searchRoom" type="search" placeholder="Cari nomor kamar, properti, atau nama penghuni...">
                </div>
                <select id="filterProperty">
                    <option value="">Semua Properti</option>
                    @foreach ($properties as $property)
                        <option value="{{ $property->name }}">{{ $property->name }}</option>
                    @endforeach
                </select>
                <select id="filterStatus">
                    <option value="">Semua Status</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="terisi">Terisi</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>

            <div class="table-wrap">
                <table id="roomTable">
                    <thead>
                        <tr>
                            <th>Nomor Kamar</th>
                            <th>Foto</th>
                            <th>Properti</th>
                            <th>Penghuni</th>
                            <th>Harga Sewa</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
    @forelse ($rooms as $room)
        @php
            $assignedTenant = $room->tenant;

            $linkedUser = $assignedTenant?->user;

            $tenantDisplayName = (
                $linkedUser &&
                $assignedTenant->email &&
                strtolower(trim($linkedUser->email)) === strtolower(trim($assignedTenant->email))
            )
                ? $linkedUser->name
                : ($assignedTenant?->name ?? null);
        @endphp
                        <tr data-number="{{ strtolower($room->room_number) }}"
                            data-property="{{ $room->property->name }}"
                            data-tenant="{{ strtolower($tenantDisplayName ?? '') }}"
                            data-status="{{ $room->status }}">
                           <td><strong>{{ $room->room_number }}</strong></td>

<td>
    @if ($room->photo)
        <button
            type="button"
            class="room-photo-trigger"
            onclick="openRoomPhoto(
                @js(asset('storage/' . $room->photo)),
                @js('Foto Kamar ' . $room->room_number)
            )"
            aria-label="Lihat foto kamar {{ $room->room_number }}"
        >
            <img
                src="{{ asset('storage/' . $room->photo) }}"
                alt="Foto kamar {{ $room->room_number }}"
            >
        </button>
    @else
        <span class="tenant-empty">Belum ada foto</span>
    @endif
</td>

<td>{{ $room->property->name }}</td>
                            <td>
                                @if ($assignedTenant)
    <span class="tenant-badge">{{ $tenantDisplayName }}</span>
@else
    <span class="tenant-empty">Belum ditetapkan</span>
@endif
                            </td>
                            <td>Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                            <td>
                                <span class="status {{ $room->status }}">
                                    {{ ucfirst($room->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">

<button type="button" class="btn btn-secondary btn-sm"
    onclick="openEditModal(
        '{{ $room->id }}',
        @js($room->room_number),
        '{{ $room->price }}',
        '{{ $room->status }}',
        '{{ $room->property_id }}',
        '{{ $assignedTenant?->id ?? '' }}',
        @js($tenantDisplayName ?? ''),
        @js($room->facilities->map(fn ($facility) => [
            'facility_name' => $facility->facility_name,
            'type' => $facility->type,
        ])->values())
    )">
    <svg viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 20h9"/>
        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
    </svg>
    Edit
</button>


                                    <button type="button" class="btn btn-danger btn-sm"
                                        onclick="openDeleteModal('{{ route('rooms.destroy', $room) }}', 'Kamar {{ $room->room_number }}', 'Kamar')">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                           <td colspan="7" class="empty" style="text-align:center; padding: 36px; color: var(--slate-500);">
                                Belum ada data kamar. Klik <strong>Tambah Kamar</strong> untuk mulai menambahkan.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div id="noResults" class="empty-state" style="display:none">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <strong>Pencarian tidak ditemukan</strong>
                <p>Coba gunakan kata kunci atau filter lain.</p>
            </div>
        </section>
    </main>
</div>



<!-- POPUP PREVIEW FOTO KAMAR -->
<div
    class="room-photo-preview"
    id="roomPhotoPreview"
    aria-hidden="true"
    onclick="if(event.target === this) closeRoomPhoto()"
>
    <div class="room-photo-preview-card">

        <!-- HEADER -->
        <div class="room-photo-preview-header">
            <div class="room-photo-preview-title">
                <span class="room-photo-preview-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="m21 15-5-5L5 21"/>
                    </svg>
                </span>
                <span id="roomPhotoPreviewTitle">Foto Kamar</span>
            </div>

            <button
                type="button"
                class="room-photo-preview-close"
                onclick="closeRoomPhoto()"
                aria-label="Tutup"
            >&times;</button>
        </div>

        <!-- GAMBAR -->
        <div class="room-photo-preview-body">
            <img
                id="roomPhotoPreviewImage"
                src=""
                alt="Foto kamar"
            >
        </div>

        <!-- FOOTER -->
        <div class="room-photo-preview-footer">
            <button
                type="button"
                class="btn btn-secondary"
                onclick="closeRoomPhoto()"
            >
                Tutup
            </button>

            <a
                href="#"
                id="roomPhotoPreviewNewTab"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-primary"
                style="text-decoration:none"
            >
                Buka di Tab Baru
            </a>
        </div>

    </div>
</div>



<!-- MODAL TAMBAH / EDIT KAMAR & PENETAPAN PENGHUNI -->
<div class="modal-backdrop" id="roomModal">
    <div class="modal">
        <div class="modal-heading">
            <div>
                <h2 id="modalTitle">Tambah Kamar</h2>
                <p class="subtitle" style="font-size:13px; margin-top:2px;">Data kamar dan penghuni akan langsung tersinkron ke akun penghuni.</p>
            </div>
            <button type="button" onclick="closeRoomModal()" style="border:0; background:transparent; font-size:20px; color:var(--slate-500); cursor:pointer;">&times;</button>
        </div>

       <form id="roomForm"
      method="POST"
      enctype="multipart/form-data"
      action="{{ route('rooms.store') }}">
            @csrf
            <div id="methodField"></div>

            <div class="form-grid">
                <div class="field full">
                    <label for="property_id">Properti</label>
                    <select name="property_id" id="property_id" required>
                        <option value="">Pilih properti</option>
                        @foreach ($properties as $property)
                            <option value="{{ $property->id }}">{{ $property->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="room_number">Nomor Kamar</label>
                    <input name="room_number" id="room_number" maxlength="255" required placeholder="Contoh: 01">
                </div>

                <div class="field">
                    <label for="price">Harga Sewa / Bulan (Rp)</label>
                    <input type="number" name="price" id="price" min="0" step="1" required placeholder="Contoh: 2000000">
                </div>

<div class="field full">
    <label for="photo">Foto Kamar</label>
    <input
        type="file"
        name="photo"
        id="photo"
        accept="image/jpeg,image/png,image/webp"
    >
    <small>
        Format JPG, PNG, WEBP. Maksimal 5 MB.
        Saat edit, kosongkan jika ingin mempertahankan foto lama.
    </small>
</div>

                <div class="field full">
                    <label for="tenant_id">Tetapkan Penghuni (Opsional)</label>
                    <select name="tenant_id" id="tenant_id" onchange="syncStatusWithTenant()">
                        <option value="">-- Kosongkan / Tanpa Penghuni --</option>
                        @foreach ($availableTenants ?? [] as $t)
                            <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->email ?? $t->phone ?? 'Tanpa kontak' }})</option>
                        @endforeach
                    </select>
                    <small>Memilih penghuni akan otomatis mengisi <code>room_id</code> pada akun penghuni tersebut.</small>
                </div>

                <div class="field full">
                    <label for="room_status">Status Kamar</label>
                    <select name="status" id="room_status" required>
                        <option value="tersedia">Tersedia</option>
                        <option value="terisi">Terisi</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>

                <div class="field full facility-section">
                    <div class="facility-section-title"><strong>Fasilitas Kamar</strong><small>Pilih fasilitas yang tersedia</small></div>
                    <div class="facility-checklist">
                        @foreach (['AC', 'Wi-Fi', 'Kasur', 'Lemari', 'Meja', 'Kursi', 'Kamar mandi dalam', 'Water heater', 'Televisi', 'Kulkas'] as $facility)
                            <label class="facility-check">
                                <input type="checkbox" name="facilities[]" value="{{ $facility }}" class="default-facility-checkbox">
                                <span>{{ $facility }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="field full facility-section">
                    <div class="facility-section-title"><strong>Fasilitas Tambahan</strong><small>Fasilitas custom</small></div>
                    <div class="custom-facility-entry">
                        <input type="text" id="customFacilityInput" maxlength="100" placeholder="Contoh: Balkon pribadi">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="addCustomFacility()">Tambah</button>
                    </div>
                    <div id="customFacilityList" class="custom-facility-list"></div>
                    <small>Tambahkan fasilitas yang belum tersedia pada daftar bawaan.</small>
                </div>
            </div>

            <div class="modal-actions">
                <button class="btn btn-secondary" type="button" onclick="closeRoomModal()">Batal</button>
                <button class="btn btn-primary" id="saveButton" type="submit">Simpan Kamar</button>
            </div>
        </form>
    </div>
</div>

<script>
    const roomModal = document.getElementById('roomModal');
    const roomForm = document.getElementById('roomForm');
    const methodField = document.getElementById('methodField');
    const tenantSelect = document.getElementById('tenant_id');
    const statusSelect = document.getElementById('room_status');
    const customFacilityInput = document.getElementById('customFacilityInput');
    const customFacilityList = document.getElementById('customFacilityList');

    function resetFacilities() {
        document.querySelectorAll('.default-facility-checkbox').forEach(checkbox => checkbox.checked = false);
        customFacilityList.innerHTML = '';
        customFacilityInput.value = '';
    }

    function addCustomFacility(value = null) {
        const facilityName = String(value ?? customFacilityInput.value).trim();
        if (!facilityName) { customFacilityInput.focus(); return; }
        if (facilityName.length > 100) { alert('Nama fasilitas maksimal 100 karakter.'); return; }

        const existingNames = [
            ...Array.from(document.querySelectorAll('.default-facility-checkbox:checked')).map(item => item.value.toLowerCase()),
            ...Array.from(customFacilityList.querySelectorAll('input[name="custom_facilities[]"]')).map(item => item.value.trim().toLowerCase())
        ];
        if (existingNames.includes(facilityName.toLowerCase())) {
            if (value === null) alert('Fasilitas tersebut sudah dipilih atau ditambahkan.');
            customFacilityInput.value = '';
            return;
        }

        const chip = document.createElement('span');
        chip.className = 'custom-facility-chip';
        const label = document.createElement('span');
        label.textContent = facilityName;
        const hidden = document.createElement('input');
        hidden.type = 'hidden'; hidden.name = 'custom_facilities[]'; hidden.value = facilityName;
        const remove = document.createElement('button');
        remove.type = 'button'; remove.setAttribute('aria-label', 'Hapus ' + facilityName); remove.textContent = '×';
        remove.addEventListener('click', () => chip.remove());
        chip.append(label, hidden, remove);
        customFacilityList.appendChild(chip);
        customFacilityInput.value = '';
        if (value === null) customFacilityInput.focus();
    }

    customFacilityInput.addEventListener('keydown', event => {
        if (event.key === 'Enter') { event.preventDefault(); addCustomFacility(); }
    });

    function loadFacilities(facilities = []) {
        resetFacilities();
        facilities.forEach(facility => {
            const name = facility.facility_name ?? '';
            if (facility.type === 'custom') { addCustomFacility(name); return; }
            const checkbox = Array.from(document.querySelectorAll('.default-facility-checkbox')).find(item => item.value === name);
            if (checkbox) checkbox.checked = true;
            else if (name) addCustomFacility(name);
        });
    }

    function syncStatusWithTenant() {
        if (tenantSelect.value !== '') {
            statusSelect.value = 'terisi';
        } else if (statusSelect.value === 'terisi') {
            statusSelect.value = 'tersedia';
        }
    }

    function removeTempTenantOption() {
        const tempOpt = tenantSelect.querySelector('option[data-temp="true"]');
        if (tempOpt) tempOpt.remove();
    }

    function openAddModal() {
        roomForm.reset();
        removeTempTenantOption();
        resetFacilities();
        roomForm.action = @js(route('rooms.store'));
        methodField.innerHTML = '';
        document.getElementById('property_id').disabled = false;
        document.getElementById('property_id').required = true;
        tenantSelect.value = '';
        statusSelect.value = 'tersedia';
        document.getElementById('modalTitle').textContent = 'Tambah Kamar';
        document.getElementById('saveButton').textContent = 'Simpan Kamar';
        roomModal.classList.add('open');
    }

   function openEditModal(id, number, price, status, propertyId, tenantId = '', tenantName = '', facilities = []) {
        roomForm.reset();
        removeTempTenantOption();
        resetFacilities();
        roomForm.action = @js(url('/dashboard/pemilik/kamar')) + '/' + encodeURIComponent(id);
        methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
        const propertySelect = document.getElementById('property_id');
propertySelect.value = String(propertyId);
propertySelect.disabled = true;
propertySelect.required = false;
        document.getElementById('room_number').value = number;
        document.getElementById('price').value = price;
        statusSelect.value = status;

        if (tenantId) {
            let exists = Array.from(tenantSelect.options).some(opt => opt.value === String(tenantId));
            if (!exists) {
                const opt = document.createElement('option');
                opt.value = tenantId;
                opt.textContent = tenantName + ' (Penghuni saat ini)';
                opt.dataset.temp = 'true';
                tenantSelect.appendChild(opt);
            }
            tenantSelect.value = String(tenantId);
        } else {
            tenantSelect.value = '';
        }

        loadFacilities(facilities);
        document.getElementById('modalTitle').textContent = 'Edit Kamar';
        document.getElementById('saveButton').textContent = 'Simpan Perubahan';
        roomModal.classList.add('open');
    }

    function closeRoomModal() {
        roomModal.classList.remove('open');
        removeTempTenantOption();
        document.getElementById('property_id').disabled = false;
        document.getElementById('property_id').required = true;
    }

    roomModal.addEventListener('click', e => { if (e.target === roomModal) closeRoomModal(); });
   document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeRoomModal();
        closeRoomPhoto();
    }
});

    document.getElementById('searchRoom').addEventListener('input', filterRooms);
    document.getElementById('filterProperty').addEventListener('change', filterRooms);
    document.getElementById('filterStatus').addEventListener('change', filterRooms);

    function filterRooms() {
        const query = document.getElementById('searchRoom').value.toLowerCase();
        const property = document.getElementById('filterProperty').value;
        const status = document.getElementById('filterStatus').value;
        let visible = 0;

        document.querySelectorAll('#roomTable tbody tr[data-number]').forEach(row => {
            const matchText = row.dataset.number.includes(query) ||
                row.dataset.property.toLowerCase().includes(query) ||
                row.dataset.tenant.includes(query);
            const matchProperty = !property || row.dataset.property === property;
            const matchStatus = !status || row.dataset.status === status;
            const show = matchText && matchProperty && matchStatus;

            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('noResults').style.display =
            visible === 0 && document.querySelectorAll('#roomTable tbody tr[data-number]').length > 0
                ? 'flex' : 'none';
    }

function animateRoomPhoto(show = true) {
    const modal = document.getElementById('roomPhotoPreview');
    const card = modal?.querySelector('.room-photo-preview-card');

    if (!modal || !card) return;

    modal.getAnimations().forEach(a => a.cancel());
    card.getAnimations().forEach(a => a.cancel());

    if (show) {
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');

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
                { opacity: 0, transform: 'translateY(24px) scale(.93)' },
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
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');

                overlay.cancel();
                popup.cancel();

                document.getElementById('roomPhotoPreviewImage').src = '';
                document.body.style.overflow = '';
            })
            .catch(() => {});
    }
}


function openRoomPhoto(imageUrl, title) {
    const modal = document.getElementById('roomPhotoPreview');
    const image = document.getElementById('roomPhotoPreviewImage');
    const heading = document.getElementById('roomPhotoPreviewTitle');
    const newTab = document.getElementById('roomPhotoPreviewNewTab');

    if (!modal || !image || !imageUrl) return;

    image.src = imageUrl;
    image.alt = title || 'Foto kamar';
    heading.textContent = title || 'Foto Kamar';
    newTab.href = imageUrl;

    document.body.style.overflow = 'hidden';

    animateRoomPhoto(true);
}


function closeRoomPhoto() {
    const modal = document.getElementById('roomPhotoPreview');

    if (!modal || !modal.classList.contains('open')) return;

    animateRoomPhoto(false);
}

</script>

@include('components.delete-confirm-modal')
</body>
</html>