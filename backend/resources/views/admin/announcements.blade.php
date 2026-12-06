<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengumuman | ALIVARE</title>

    <style>
        :root {
            --navy: #0f172a;
            --navy-light: #1e293b;
            --blue: #2563eb;
            --blue-hover: #1d4ed8;
            --blue-soft: #eff6ff;
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-500: #64748b;
            --slate-800: #1e293b;
            --danger: #ef4444;
            --danger-hover: #dc2626;
            --danger-bg: #fef2f2;
            --radius-md: 8px;
            --radius-lg: 12px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-modal: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { margin: 0; font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: var(--bg-body); color: var(--navy); -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        .app { display: flex; min-height: 100vh; }

        /* ====== SIDEBAR ====== */
        .sidebar { width: 240px; flex-shrink: 0; background: var(--navy); color: #ffffff; padding: 24px 16px; display: flex; flex-direction: column; }
        
        .brand { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            background: #ffffff; 
            padding: 8px 12px; 
            border-radius: var(--radius-md); 
            margin-bottom: 24px; 
            width: 100%;
        }
        .brand img { 
            height: 44px !important; 
            width: auto !important; 
            max-width: 100% !important; 
            object-fit: contain; 
        }

        .menu-label { color: #64748b; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin: 16px 8px 8px; }
        
        .menu-item { display: flex; align-items: center; gap: 12px; padding: 10px 12px; margin-bottom: 4px; border-radius: var(--radius-md); color: #94a3b8; font-size: 13px; font-weight: 500; transition: all 0.2s ease; }
        .menu-item:hover { background: var(--navy-light); color: #ffffff; }
        .menu-item.active { background: var(--blue); color: #ffffff; font-weight: 600; }
        .menu-icon { width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .menu-icon svg { width: 18px; height: 18px; }

        /* ====== MAIN CONTENT & TOPBAR ====== */
        .main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .topbar { height: 64px; background: var(--card-bg); border-bottom: 1px solid var(--slate-200); padding: 0 32px; display: flex; align-items: center; justify-content: flex-end; position: sticky; top: 0; z-index: 20; }

        .top-actions { display: flex; align-items: center; gap: 16px; }
        .icon-button { 
            width: 38px; height: 38px; display: grid; place-items: center; 
            border: 0; border-radius: 50%; background: transparent; color: var(--slate-500); transition: 0.2s; cursor: pointer;
        }
        .icon-button:hover { background: var(--slate-100); color: var(--navy); }
        .icon-button svg { width: 20px; height: 20px; }

        .avatar { 
            width: 38px; 
            height: 38px; 
            border: 1.5px solid #bfdbfe; 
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
        .avatar:hover { background: #bfdbfe; border-color: #93c5fd; color: #1e40af; }

        .account-menu { position: relative; }
        .account-dropdown { 
            position: absolute; top: calc(100% + 8px); right: 0; width: 240px; padding: 8px; 
            background: var(--card-bg); border: 1px solid var(--slate-200); 
            border-radius: var(--radius-lg); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); z-index: 100; 
        }
        .account-dropdown[hidden] { display: none; }
        .account-info { padding: 8px 12px; display: flex; flex-direction: column; text-align: left; }
        .account-info strong { font-size: 14px; color: var(--navy); }
        .account-info small { color: var(--slate-500); font-size: 12px; }
        .account-divider { height: 1px; background: var(--slate-200); margin: 6px 0; }
        .account-item { 
            width: 100%; display: flex; align-items: center; gap: 10px; padding: 10px 12px; 
            border: 0; border-radius: var(--radius-md); background: transparent; 
            color: var(--slate-800); font-size: 13px; font-weight: 500; transition: 0.2s; text-decoration: none; cursor: pointer;
        }
        .account-item:hover { background: var(--slate-100); color: var(--blue); }
        .account-icon { color: var(--slate-500); display: flex; }
        .account-item:hover .account-icon { color: var(--blue); }
        .account-icon svg { width: 16px; height: 16px; }
        .account-logout { color: #ef4444; }
        .account-logout:hover { background: #fef2f2; color: #ef4444; }
        .account-logout .account-icon { color: #ef4444; }
        .account-logout:hover .account-icon { color: #ef4444; }

        .content { max-width: 1400px; width: 100%; margin: 0 auto; padding: 32px; flex: 1; }

        .header { margin-bottom: 28px; }
        h1 { font-size: 26px; font-weight: 700; letter-spacing: -0.5px; color: var(--navy); margin-bottom: 4px; }
        .subtitle { color: var(--slate-500); font-size: 14px; margin: 0; }

        .panel { background: var(--card-bg); border: 1px solid var(--slate-200); border-radius: var(--radius-lg); padding: 24px; box-shadow: var(--shadow-sm); margin-bottom: 24px; }
        .panel h2 { color: var(--navy); font-size: 16px; font-weight: 700; margin-bottom: 20px; }

        .field { margin-bottom: 18px; }
        label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 600; color: var(--navy); }
        input[type="text"], textarea { width: 100%; padding: 10px 14px; border: 1px solid var(--slate-200); border-radius: var(--radius-md); font-size: 13px; outline: none; background: var(--card-bg); color: var(--navy); }
        input:focus, textarea:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        textarea { min-height: 120px; resize: vertical; }

        .checkbox { display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 500; color: var(--navy); cursor: pointer; }
        .checkbox input { width: 16px; height: 16px; accent-color: var(--blue); }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 18px; border-radius: var(--radius-md); font-size: 13px; font-weight: 600; cursor: pointer; border: 0; transition: all 0.2s ease; }
        .btn-primary { background: var(--blue); color: #ffffff; }
        .btn-primary:hover { background: var(--blue-hover); }
        .btn-danger { background: #ffffff; color: var(--danger); border: 1px solid #fecaca; }
        .btn-danger:hover { background: var(--danger-bg); border-color: #fca5a5; }

        .message { padding: 12px 16px; border-radius: var(--radius-md); margin-bottom: 20px; font-size: 13px; font-weight: 500; }
        .success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .error { color: var(--danger); font-size: 12px; margin-top: 6px; }

        .announcement { border: 1px solid var(--slate-200); border-radius: var(--radius-md); padding: 20px; margin-bottom: 16px; background: var(--card-bg); }
        .announcement-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; }
        .announcement h3 { margin: 0 0 8px; color: var(--navy); font-size: 16px; font-weight: 700; }
        .announcement-content { white-space: pre-line; overflow-wrap: anywhere; line-height: 1.6; font-size: 13px; color: var(--slate-800); }
        .meta { color: var(--slate-500); font-size: 12px; margin-top: 12px; }

        .badge { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .badge-active { background: #ecfdf5; color: #10b981; }
        .badge-inactive { background: var(--slate-100); color: var(--slate-500); }

        .announcement-actions { margin-top: 16px; padding-top: 12px; border-top: 1px dashed var(--slate-200); }
        .empty { text-align: center; color: var(--slate-500); padding: 36px 16px; font-size: 13px; }

        .pagination { display: flex; justify-content: flex-end; margin-top: 20px; font-size: 13px; }
        .pagination nav p { display: none; }
        .pagination nav div { display: flex; gap: 4px; }
        .pagination nav a, .pagination nav span span { padding: 6px 12px; border: 1px solid var(--slate-200); border-radius: var(--radius-md); color: var(--navy); text-decoration: none; background: var(--card-bg); font-size: 12px; }
        .pagination nav span[aria-current="page"] span { background: var(--blue); color: #ffffff; border-color: var(--blue); }

        .footer { padding-top: 16px; color: var(--slate-500); font-size: 12px; text-align: center; border-top: 1px solid var(--slate-200); margin-top: 32px; }

        /* ====== MODAL DELETE: DISELARASKAN DENGAN MANAJEMEN TEKNISI ====== */
        .delete-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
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
            transition: opacity 0.28s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .delete-modal.active { opacity: 1; visibility: visible; pointer-events: auto; }

        .delete-modal-content {
            width: 100%;
            max-width: 420px;
            max-height: 92vh;
            overflow: auto;
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 18px;
            box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.22);
            padding: 28px;
            text-align: center;
            opacity: 0;
            transform: scale(0.88) translateY(16px);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.24s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: transform, opacity;
        }

        .delete-modal.active .delete-modal-content { opacity: 1; transform: scale(1) translateY(0); }

        .delete-icon-circle {
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: #fef2f2; /* Sama dengan --red-soft pada Manajemen Teknisi */
            border: 1.5px solid #fecaca; /* Sama dengan --red-border pada Manajemen Teknisi */
            color: #dc2626; /* Sama dengan --red pada Manajemen Teknisi */
            display: grid;
            place-items: center;
            will-change: transform, opacity;
        }

        .delete-icon-circle svg { width: 26px; height: 26px; overflow: visible; transform-origin: center; will-change: transform, opacity; }
        .delete-icon-circle .trash-lid { transform-box: fill-box; transform-origin: 15% 85%; will-change: transform; }
        .delete-icon-circle .trash-bin { transform-box: fill-box; transform-origin: 50% 25%; will-change: transform; }
        .delete-icon-circle.is-animating { animation: techDeleteBadgePop 0.45s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.06s both; }
        .delete-icon-circle.is-animating svg { animation: techDeleteSvgPop 0.48s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.1s both; }
        .delete-icon-circle.is-animating .trash-lid { animation: techDeleteLidSwing 0.90s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both; }
        .delete-icon-circle.is-animating .trash-bin { animation: techDeleteBinSway 0.90s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both; }

        @keyframes techDeleteBadgePop { 0% { transform: scale(0.35) rotate(-12deg); opacity: 0; } 100% { transform: scale(1) rotate(0); opacity: 1; } }
        @keyframes techDeleteSvgPop { 0% { transform: scale(0.5) rotate(-10deg); opacity: 0; } 100% { transform: scale(1) rotate(0); opacity: 1; } }
        @keyframes techDeleteLidSwing { 0% { transform: translateY(0) rotate(0); } 40% { transform: translateY(-3.5px) rotate(-18deg); } 75% { transform: translateY(-0.5px) rotate(4deg); } 100% { transform: translateY(0) rotate(0); } }
        @keyframes techDeleteBinSway { 0% { transform: rotate(0); } 40% { transform: rotate(5deg); } 75% { transform: rotate(-3deg); } 100% { transform: rotate(0); } }

        .delete-modal-title { font-size: 18px; font-weight: 700; color: var(--navy); margin-bottom: 8px; }
        .delete-modal-desc { font-size: 13px; color: var(--slate-500); line-height: 1.5; margin-bottom: 24px; }
        .delete-modal-actions { display: flex; gap: 12px; justify-content: center; }
        .delete-modal-actions .btn { flex: 1; }
        .btn-cancel { background: #ffffff; color: var(--slate-800); border: 1px solid var(--slate-200); }
        .btn-cancel:hover { background: var(--slate-100); }
        .btn-confirm-delete { background: var(--danger); color: #ffffff; border: 1px solid var(--danger); }
        .btn-confirm-delete:hover { background: var(--danger-hover); border-color: var(--danger-hover); }

        @media (max-width: 768px) {
            .app { flex-direction: column; }
            .sidebar { width: 100%; padding: 16px; }
            .topbar { padding: 0 16px; }
            .content { padding: 20px 16px; }
            .announcement-top { flex-direction: column; gap: 12px; }
            .delete-modal-content { padding: 20px; }
        }
    </style>
</head>

<body>
<div class="app">

<!-- SIDEBAR -->
    @include('components.admin-sidebar')

    <!-- MAIN -->
    <main class="main">
        <header class="topbar">
            <div class="top-actions">

                <div class="account-menu">
                    <button class="avatar" id="accountMenuButton" type="button" aria-expanded="false" aria-controls="accountDropdown">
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
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                </span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <section class="content">
            <header class="header">
                <div>
                    <h1>Buat Pengumuman</h1>
                    <p class="subtitle">Kelola informasi dan pengumuman untuk pengguna ALIVARE.</p>
                </div>
            </header>

            @if (session('success'))
                <div class="message success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="message" style="background:#fef2f2; color:#b42318; border: 1px solid #fecaca;">
                    Periksa kembali input berikut:
                    <ul style="margin-left: 20px; margin-top: 4px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="panel">
                <h2>Buat Pengumuman Baru</h2>
                <form method="POST" action="{{ route('admin.announcements.store') }}">
                    @csrf
                    <div class="field">
                        <label for="title">Judul Pengumuman</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Pemeliharaan Sistem ALIVARE" maxlength="255" required>
                        @error('title')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="content">Isi Pengumuman</label>
                        <textarea id="content" name="content" placeholder="Tuliskan informasi yang ingin disampaikan..." required>{{ old('content') }}</textarea>
                        @error('content')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="checkbox">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                            <span>Aktifkan pengumuman setelah disimpan</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary">+ Buat Pengumuman</button>
                </form>
            </section>

            <section class="panel">
                <h2>Daftar Pengumuman</h2>
                @forelse ($announcements as $announcement)
                    <article class="announcement">
                        <div class="announcement-top">
                            <div>
                                <h3>{{ $announcement->title }}</h3>
                                <div class="announcement-content">{{ $announcement->content }}</div>
                            </div>
                            <span class="badge {{ $announcement->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $announcement->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="meta">
                            Dibuat oleh: {{ $announcement->creator?->name ?? 'Admin' }} · {{ $announcement->created_at ? $announcement->created_at->format('d/m/Y H:i') : '-' }}
                        </div>
                        <div class="announcement-actions">
                            <button type="button" class="btn btn-danger" onclick="openDeleteModal('{{ route('admin.announcements.destroy', $announcement) }}')">
                                Hapus Pengumuman
                            </button>
                        </div>
                    </article>
                @empty
                    <div class="empty">Belum ada pengumuman. Silakan buat pengumuman pertama.</div>
                @endforelse

                <div class="pagination">{{ $announcements->links() }}</div>
            </section>

            <footer class="footer">ALIVARE &copy; {{ date('Y') }} — Panel Administrasi</footer>
        </section>
    </main>
</div>

<!-- MODAL KONFIRMASI HAPUS PENGUMUMAN: DESAIN MENGIKUTI MANAJEMEN TEKNISI -->
<div class="delete-modal" id="deleteConfirmModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="deleteAnnouncementTitle">
    <div class="delete-modal-content" onclick="event.stopPropagation()">
        <div class="delete-icon-circle" id="deleteAnnouncementIconStage" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <g class="trash-lid">
                    <polyline points="3 6 5 6 21 6" />
                    <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                </g>
                <g class="trash-bin">
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                    <line x1="10" y1="11" x2="10" y2="17" />
                    <line x1="14" y1="11" x2="14" y2="17" />
                </g>
            </svg>
        </div>
        <h3 class="delete-modal-title" id="deleteAnnouncementTitle">Hapus Pengumuman?</h3>
        <p class="delete-modal-desc">Apakah Anda yakin ingin menghapus pengumuman ini? Data yang sudah dihapus tidak dapat dikembalikan.</p>

        <form id="deleteAnnouncementForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="delete-modal-actions">
                <button type="button" class="btn btn-cancel" onclick="closeDeleteModal()">Batal</button>
                <button type="submit" class="btn btn-confirm-delete">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
// Account Dropdown Toggle
const accBtn = document.getElementById('accountMenuButton');
const accDrop = document.getElementById('accountDropdown');
if (accBtn && accDrop) {
    accBtn.addEventListener('click', e => { 
        e.stopPropagation(); 
        accDrop.hidden = !accDrop.hidden; 
        accBtn.setAttribute('aria-expanded', !accDrop.hidden); 
    });
    accDrop.addEventListener('click', e => e.stopPropagation());
    document.addEventListener('click', () => { 
        accDrop.hidden = true; 
        accBtn.setAttribute('aria-expanded', 'false'); 
    });
}

// Custom Delete Modal Logic & Animation Control
const deleteModal = document.getElementById('deleteConfirmModal');
const deleteForm = document.getElementById('deleteAnnouncementForm');
const deleteIconStage = document.getElementById('deleteAnnouncementIconStage');
let deleteIconCleanupTimer = null;

function openDeleteModal(actionUrl) {
    if (!deleteModal || !deleteForm) return;
    deleteForm.action = actionUrl;
    clearTimeout(deleteIconCleanupTimer);
    deleteModal.classList.add('active');
    deleteModal.setAttribute('aria-hidden', 'false');

    // Putar ulang animasi badge, SVG, tutup, dan badan setiap kali modal dibuka.
    if (deleteIconStage) {
        deleteIconStage.classList.remove('is-animating');
        void deleteIconStage.offsetWidth;
        requestAnimationFrame(function () {
            deleteIconStage.classList.add('is-animating');
        });
        deleteIconCleanupTimer = setTimeout(function () {
            deleteIconStage.classList.remove('is-animating');
        }, 1250);
    }
}

function closeDeleteModal() {
    if (!deleteModal) return;
    deleteModal.classList.remove('active');
    deleteModal.setAttribute('aria-hidden', 'true');
    if (deleteIconStage) deleteIconStage.classList.remove('is-animating');
    clearTimeout(deleteIconCleanupTimer);
}

// Tutup modal jika mengklik area backdrop di luar modal content.
if (deleteModal) {
    deleteModal.addEventListener('click', function (e) {
        if (e.target === deleteModal) closeDeleteModal();
    });
}

// Tutup modal dengan tombol Escape.
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && deleteModal && deleteModal.classList.contains('active')) {
        closeDeleteModal();
    }
});
</script>
</body>
</html>