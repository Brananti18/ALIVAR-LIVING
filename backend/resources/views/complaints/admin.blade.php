
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Pengaduan | ALIVARE</title>
    <style>
        :root {
            --navy:#0f172a;
            --blue:#2563eb;
            --blue-soft:#eff6ff;
            --bg:#f8fafc;
            --white:#fff;
            --border:#e2e8f0;
            --muted:#64748b;
            --green:#059669;
            --amber:#b45309;
            --red:#dc2626;
            --purple:#6d28d9;
        }
        * {box-sizing:border-box;margin:0;padding:0}
        body {
            font-family:'Instrument Sans',-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            background:var(--bg);color:var(--navy);
        }
        a {color:inherit;text-decoration:none}
        button {font:inherit}
        .app {display:flex;min-height:100vh}
        .sidebar {
            width:240px;flex-shrink:0;background:var(--navy);
            color:white;padding:24px 16px;display:flex;flex-direction:column;
        }
        .brand {
            background:white;border-radius:8px;padding:8px 12px;
            margin-bottom:24px;text-align:center;
        }
        .brand img {height:44px;max-width:100%;object-fit:contain}
        .menu-label {
            color:#64748b;font-size:11px;font-weight:700;
            letter-spacing:.5px;margin:16px 8px 8px;
        }
        .menu-item {
            display:flex;align-items:center;gap:12px;padding:10px 12px;
            margin-bottom:4px;border-radius:8px;color:#94a3b8;
            font-size:13px;font-weight:500;
        }
        .menu-item:hover {background:#1e293b;color:white}
        .menu-item.active {background:var(--blue);color:white;font-weight:600}
        .menu-icon {width:20px;height:20px;display:grid;place-items:center}
        .menu-icon svg {width:18px;height:18px}
        .main {flex:1;min-width:0;display:flex;flex-direction:column}
        .topbar {
            height:64px;background:white;border-bottom:1px solid var(--border);
            padding:0 32px;display:flex;align-items:center;
            justify-content:flex-end;position:sticky;top:0;z-index:10;
        }
        .avatar {
            width:38px;height:38px;border:1px solid #bfdbfe;border-radius:50%;
            background:#dbeafe;color:var(--blue);font-weight:700;cursor:pointer;
        }
        .account-menu {position:relative}
        .dropdown {
            position:absolute;right:0;top:46px;width:240px;background:white;
            border:1px solid var(--border);border-radius:12px;padding:12px;
            box-shadow:0 10px 25px #00000012;z-index:20;
        }
        .dropdown[hidden] {display:none}
        .dropdown strong,.dropdown small {display:block;padding:4px}
        .dropdown small {color:var(--muted)}
        .dropdown a,.dropdown button {
            display:block;width:100%;padding:10px;text-align:left;
            border:0;background:white;cursor:pointer;font-size:13px;
        }
        .dropdown a:hover,.dropdown button:hover {background:var(--bg)}
        .content {width:100%;max-width:1400px;margin:auto;padding:32px;flex:1}
        .welcome {
            display:flex;justify-content:space-between;gap:16px;
            align-items:flex-start;margin-bottom:26px;
        }
        h1 {font-size:26px;margin-bottom:5px}
        .subtitle {font-size:14px;color:var(--muted)}
        .date {
            padding:9px 14px;background:white;border:1px solid var(--border);
            border-radius:8px;font-size:12px;font-weight:600;
        }
        .stats {
            display:grid;grid-template-columns:repeat(4,minmax(0,1fr));
            gap:16px;margin-bottom:24px;
        }
        .stat,.panel {
            background:white;border:1px solid var(--border);
            border-radius:12px;padding:20px;
            box-shadow:0 1px 2px #00000008;
        }
        .stat-label {font-size:12px;color:var(--muted);font-weight:600}
        .stat-value {font-size:28px;font-weight:800;margin-top:10px}
        .panel {padding:22px}
        .panel-head {
            display:flex;justify-content:space-between;align-items:center;
            gap:12px;margin-bottom:18px;flex-wrap:wrap;
        }
        .panel-head h2 {font-size:16px}
        .search {
            border:1px solid var(--border);border-radius:8px;
            padding:10px 12px;min-width:240px;outline:none;
        }
        .search:focus {border-color:var(--blue)}
        .table-wrap {overflow-x:auto}
        table {width:100%;border-collapse:collapse;min-width:850px}
        th {
            background:#f8fafc;color:var(--muted);font-size:11px;
            text-transform:uppercase;letter-spacing:.4px;text-align:left;
            padding:13px 12px;border-bottom:1px solid var(--border);
        }
        td {padding:15px 12px;border-bottom:1px solid var(--border);font-size:13px;vertical-align:top}
        tbody tr:hover {background:#fafcff}
        .muted {color:var(--muted);font-size:12px;margin-top:4px}
        .badge {
            display:inline-block;padding:5px 9px;border-radius:20px;
            font-size:11px;font-weight:700;white-space:nowrap;
        }
        .pending {background:#fffbeb;color:var(--amber)}
        .processing {background:#eff6ff;color:var(--blue)}
        .waiting {background:#f5f3ff;color:var(--purple)}
        .completed {background:#ecfdf5;color:var(--green)}
        .rejected {background:#fef2f2;color:var(--red)}
        .empty {padding:35px;text-align:center;color:var(--muted)}
        .pagination {margin-top:18px}
        .notice {
            margin-top:18px;padding:13px 15px;background:#eff6ff;
            border:1px solid #bfdbfe;border-radius:8px;
            color:#1e40af;font-size:12px;line-height:1.6;
        }
        .footer {
            text-align:center;border-top:1px solid var(--border);
            padding-top:18px;margin-top:25px;color:var(--muted);font-size:12px;
        }
        @media(max-width:1050px) {
            .stats {grid-template-columns:repeat(2,1fr)}
        }
        @media(max-width:768px) {
            .app {display:block}
            .sidebar {width:100%;padding:16px}
            .topbar {padding:0 16px}
            .content {padding:22px 16px}
            .welcome {flex-direction:column}
            .stats {grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
            .stat {padding:15px}
            .stat-value {font-size:23px}
            .search {width:100%;min-width:0}
        }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/alivare-logo.png') }}" alt="Logo ALIVARE">
        </div>

        <div class="menu-label">MENU UTAMA</div>
        <a href="{{ route('dashboard.admin') }}" class="menu-item">
            <span class="menu-icon">▦</span> Dashboard
        </a>

        <div class="menu-label">MONITORING</div>
        <a href="{{ route('admin.users') }}" class="menu-item">
            <span class="menu-icon">♙</span> Ringkasan Pengguna
        </a>
        <a href="{{ route('admin.monitoring') }}" class="menu-item">
            <span class="menu-icon">⌂</span> Monitoring Data
        </a>
        <a href="{{ route('admin.announcements') }}" class="menu-item">
            <span class="menu-icon">♢</span> Pengumuman
        </a>
        <a href="{{ route('admin.reimbursements.index') }}" class="menu-item">
            <span class="menu-icon">▤</span> Reimbursement
        </a>
        <a href="{{ route('admin.properties.index') }}" class="menu-item">
            <span class="menu-icon">⌂</span> Manajemen Properti
        </a>
        <a href="{{ route('admin.complaints.index') }}"
           class="menu-item active">
            <span class="menu-icon">☷</span> Pengaduan
        </a>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="account-menu">
                <button class="avatar" id="accountButton" type="button">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A',0,1)) }}
                </button>
                <div class="dropdown" id="accountDropdown" hidden>
                    <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                    <small>{{ auth()->user()->email ?? '' }}</small>
                    <hr style="border:0;border-top:1px solid #e2e8f0;margin:8px 0">
                    <a href="{{ route('profile.edit') }}">Profil Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="color:#dc2626">Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <section class="content">
            <div class="welcome">
                <div>
                    <h1>Monitoring Pengaduan</h1>
                    <p class="subtitle">Pantau pengaduan penyewa dan tindak lanjut oleh pemilik properti.</p>
                </div>
                <div class="date">{{ now()->translatedFormat('d F Y') }}</div>
            </div>

            @php
                $allComplaints = $complaints->getCollection();
                $statusCounts = [
                    'pending' => $allComplaints->where('status', 'pending')->count(),
                    'processing' => $allComplaints->where('status', 'diproses')->count(),
                    'waiting' => $allComplaints->where('status', 'menunggu_konfirmasi')->count(),
                    'completed' => $allComplaints->where('status', 'selesai')->count(),
                    'rejected' => $allComplaints->where('status', 'ditolak')->count(),
                ];
            @endphp

            <div class="stats">
                <article class="stat">
                    <div class="stat-label">Total Pengaduan</div>
                    <div class="stat-value">{{ $complaints->total() }}</div>
                </article>
                <article class="stat">
                    <div class="stat-label">Menunggu</div>
                    <div class="stat-value">{{ $statusCounts['pending'] }}</div>
                </article>
                <article class="stat">
                    <div class="stat-label">Diproses</div>
                    <div class="stat-value">{{ $statusCounts['processing'] }}</div>
                </article>
                <article class="stat">
                    <div class="stat-label">Selesai</div>
                    <div class="stat-value">{{ $statusCounts['completed'] }}</div>
                </article>
            </div>

            <section class="panel">
                <div class="panel-head">
                    <h2>Daftar Pengaduan Penyewa</h2>
                    <input class="search" id="complaintSearch" type="search"
                           placeholder="Cari penyewa, properti, atau kategori...">
                </div>

                <div class="table-wrap">
                    <table id="complaintTable">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Penyewa</th>
                                <th>Properti / Kamar</th>
                                <th>Kategori</th>
                                <th>Pengaduan</th>
                                <th>Status</th>
                                <th>Tindak Lanjut Owner</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($complaints as $complaint)
                            @php
                                $tenantName = data_get($complaint, 'tenant.user.name')
                                    ?? data_get($complaint, 'tenant.name')
                                    ?? data_get($complaint, 'tenant.nama')
                                    ?? 'Penyewa';
                                $propertyName = data_get($complaint, 'room.property.name')
                                    ?? data_get($complaint, 'room.property.nama_properti')
                                    ?? '-';
                                $roomName = data_get($complaint, 'room.name')
                                    ?? data_get($complaint, 'room.nama_kamar')
                                    ?? '-';
                                $statusLabels = [
                                    'pending' => 'Menunggu',
                                    'diproses' => 'Diproses',
                                    'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
                                    'selesai' => 'Selesai',
                                    'ditolak' => 'Ditolak',
                                ];
                                $statusClass = [
                                    'pending' => 'pending',
                                    'diproses' => 'processing',
                                    'menunggu_konfirmasi' => 'waiting',
                                    'selesai' => 'completed',
                                    'ditolak' => 'rejected',
                                ];
                            @endphp
                            <tr>
                                <td>
                                    {{ optional($complaint->created_at)->format('d/m/Y') ?? '-' }}
                                    <div class="muted">{{ optional($complaint->created_at)->format('H:i') }}</div>
                                </td>
                                <td>{{ $tenantName }}</td>
                                <td>
                                    {{ $propertyName }}
                                    <div class="muted">Kamar: {{ $roomName }}</div>
                                </td>
                                <td>{{ $complaint->category ?? $complaint->kategori ?? '-' }}</td>
                                <td>
                                    {{ \Illuminate\Support\Str::limit($complaint->description ?? $complaint->deskripsi ?? '-', 100) }}
                                </td>
                                <td>
                                    <span class="badge {{ $statusClass[$complaint->status] ?? 'pending' }}">
                                        {{ $statusLabels[$complaint->status] ?? ucfirst($complaint->status ?? 'Tidak diketahui') }}
                                    </span>
                                </td>
                                <td>
                                    @if($complaint->owner_reply)
                                        {{ \Illuminate\Support\Str::limit($complaint->owner_reply, 100) }}
                                        @if($complaint->owner_replied_at)
                                            <div class="muted">{{ $complaint->owner_replied_at->format('d/m/Y H:i') }}</div>
                                        @endif
                                    @elseif($complaint->rejection_reason)
                                        {{ \Illuminate\Support\Str::limit($complaint->rejection_reason, 100) }}
                                    @else
                                        <span class="muted">Belum ada tindak lanjut</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="empty">Belum ada pengaduan yang tercatat.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">{{ $complaints->links() }}</div>

                <div class="notice">
                    Halaman ini hanya digunakan untuk pemantauan. Tindak lanjut dan balasan pengaduan merupakan kewenangan Pemilik Properti.
                </div>
            </section>

            <footer class="footer">
                ALIVARE &copy; {{ now()->year }} — Panel Administrasi
            </footer>
        </section>
    </main>
</div>

<script>
const accountButton = document.getElementById('accountButton');
const accountDropdown = document.getElementById('accountDropdown');

if (accountButton && accountDropdown) {
    accountButton.addEventListener('click', function(event) {
        event.stopPropagation();
        accountDropdown.hidden = !accountDropdown.hidden;
    });
    accountDropdown.addEventListener('click', event => event.stopPropagation());
    document.addEventListener('click', () => accountDropdown.hidden = true);
}

const searchInput = document.getElementById('complaintSearch');
const rows = document.querySelectorAll('#complaintTable tbody tr');

if (searchInput) {
    searchInput.addEventListener('input', function() {
        const keyword = this.value.toLowerCase();
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(keyword)
                ? '' : 'none';
        });
    });
}
</script>
</body>
</html>
