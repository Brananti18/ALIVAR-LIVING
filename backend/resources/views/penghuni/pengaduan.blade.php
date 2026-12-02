
@extends('penghuni.layout')

@section('title', 'Pengaduan')

@section('content')
<section class="page-heading">
    <div>
        <h1>Pengaduan</h1>
        <p class="subtitle">Kirim permintaan perbaikan atau pemeliharaan ke pengelola.</p>
    </div>
</section>

<section style="display:grid;grid-template-columns:minmax(0,2fr) minmax(0,3fr);gap:20px;align-items:start">

    {{-- FORM PENGADUAN --}}
    <div class="panel">
        <div class="panel-head">
            <h2>Buat Pengaduan Baru</h2>
        </div>

        <form class="form-stack" method="POST" action="{{ route('penghuni.pengaduan.store') }}">
            @csrf

            <div>
                <label for="title">Judul *</label>
                <input id="title" name="title" value="{{ old('title') }}"
                    maxlength="255" required placeholder="Contoh: Lampu kamar mati">
            </div>

            <div>
                <label for="category">Kategori *</label>
                <select id="category" name="category" required>
                    @foreach (['listrik' => 'Listrik', 'air' => 'Air & sanitasi', 'ac' => 'AC', 'furnitur' => 'Furnitur', 'lainnya' => 'Lainnya'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('category') === $v)>
                            {{ $l }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="description">Deskripsi *</label>
                <textarea id="description" name="description" rows="4"
                    maxlength="2000" required
                    placeholder="Jelaskan masalahnya...">{{ old('description') }}</textarea>
            </div>

            <button class="btn btn-primary" type="submit">Kirim Pengaduan</button>
        </form>
    </div>

    {{-- DAFTAR PENGADUAN --}}
    <div class="panel">
        <div class="panel-head">
            <h2>Pengaduan Saya</h2>
            <span class="subtitle">{{ $complaints->count() }} pengaduan</span>
        </div>

        @forelse ($complaints as $c)
            <div class="list-item">

                <div style="display:flex;justify-content:space-between;gap:12px;align-items:center">
                    <h3>{{ $c->title }}</h3>

                    <span class="status {{ $c->status }}">
                        @switch($c->status)
                           @case('pending')
    {{ $c->forwarded_at ? 'Diteruskan ke Pemilik' : 'Sedang Ditinjau Admin' }}
    @break
                            @case('diproses') Diproses @break
                            @case('menunggu_konfirmasi') Menunggu Konfirmasi @break
                            @case('selesai') Selesai @break
                            @case('ditolak') Ditolak @break
                            @default {{ ucfirst($c->status) }}
                        @endswitch
                    </span>
                </div>

                <p>
                    {{ ucfirst($c->category) }}
                    · diajukan {{ $c->created_at->translatedFormat('d M Y') }}
                </p>

                <p style="margin-top:8px;color:var(--navy)">
                    {{ $c->description }}
                </p>

                @if ($c->photo_path)
                    <div style="margin-top:10px">
                        <a href="{{ asset('storage/' . $c->photo_path) }}" target="_blank">
                            Lihat foto pengaduan
                        </a>
                    </div>
                @endif

                @if ($c->owner_reply)
                    <div style="margin-top:12px;padding:12px;background:#eff6ff;border-radius:8px">
                        <strong>Balasan Pengelola</strong>
                        <p style="margin-top:6px">{{ $c->owner_reply }}</p>

                        @if ($c->owner_replied_at)
                            <small>{{ $c->owner_replied_at->translatedFormat('d M Y H:i') }}</small>
                        @endif
                    </div>
                @endif

                @if ($c->rejection_reason)
                    <div style="margin-top:10px;padding:12px;background:#fef2f2;border-radius:8px">
                        <strong>Alasan penolakan</strong>
                        <p style="margin-top:6px">{{ $c->rejection_reason }}</p>
                    </div>
                @endif

                @if ($c->status === 'menunggu_konfirmasi')
                    <div style="margin-top:14px;padding:12px;background:#fffbeb;border-radius:8px">
                        <strong>Apakah pengaduan sudah selesai diperbaiki?</strong>
                        <p style="margin:6px 0 12px">
                            Silakan konfirmasi jika masalah sudah benar-benar selesai.
                        </p>

                        <form method="POST"
                            action="{{ route('penghuni.pengaduan.confirm', $c->id) }}"
                            class="js-confirm-selesai">
                            @csrf
                            @method('PATCH')

                            <button class="btn btn-primary" type="submit">
                                Konfirmasi Selesai
                            </button>
                        </form>
                    </div>
                @elseif ($c->status === 'selesai')
                    <p style="margin-top:12px;color:#15803d;font-weight:600">
                        Pengaduan telah Anda konfirmasi selesai.
                    </p>
                @endif

               {{-- INFORMASI PEMERIKSAAN ADMIN --}}
@if ($c->forwarded_at)
    <div style="margin-top:12px;padding:12px;background:#f0fdf4;border-radius:8px;border-left:4px solid #16a34a">

        <strong style="color:#166534">
            Pengaduan Telah Diteruskan oleh Admin
        </strong>

        <p style="margin-top:6px;font-size:13px;color:#475569">
            Diteruskan pada:
            {{ $c->forwarded_at->translatedFormat('d M Y, H:i') }} WIB
        </p>

        @if ($c->admin_note)
            <div style="margin-top:10px">
                <strong>Catatan Admin:</strong>
                <p style="margin-top:5px;color:var(--navy)">
                    {{ $c->admin_note }}
                </p>
            </div>
        @endif

    </div>
@else
    <p style="margin-top:12px;color:#64748b;font-size:13px">
        Pengaduan Anda sedang ditinjau oleh Admin.
    </p>
@endif

            </div>
        @empty
            <div class="notice">
                <strong>Belum ada pengaduan</strong>
                Pengaduan yang Anda kirim akan muncul di sini.
            </div>
        @endforelse
    </div>
</section>

{{-- POPUP KONFIRMASI SELESAI --}}
<div id="confirmSelesaiModal"
    style="display:none;position:fixed;inset:0;z-index:99999;background:rgba(15,23,42,.55);align-items:center;justify-content:center;padding:20px;">

    <div style="width:100%;max-width:420px;background:white;border-radius:16px;padding:28px;box-shadow:0 20px 50px rgba(0,0,0,.2);">

        <div style="width:58px;height:58px;border-radius:50%;background:#dbeafe;color:#2563eb;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:28px;">
            ✓
        </div>

        <h2 style="text-align:center;font-size:20px;font-weight:700;margin-bottom:10px;color:#172554;">
            Konfirmasi Pengaduan
        </h2>

        <p style="text-align:center;color:#64748b;font-size:14px;line-height:1.6;margin-bottom:24px;">
            Apakah Anda yakin pengaduan ini sudah selesai diperbaiki?
        </p>

        <div style="display:flex;justify-content:center;gap:10px;">
            <button type="button" id="cancelConfirmSelesai"
                style="padding:10px 20px;border:1px solid #cbd5e1;border-radius:8px;background:white;color:#475569;font-weight:600;cursor:pointer;">
                Batal
            </button>

            <button type="button" id="submitConfirmSelesai"
                style="padding:10px 20px;border:0;border-radius:8px;background:#2563eb;color:white;font-weight:600;cursor:pointer;">
                Ya, Sudah Selesai
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('confirmSelesaiModal');
    const cancelButton = document.getElementById('cancelConfirmSelesai');
    const confirmButton = document.getElementById('submitConfirmSelesai');

    let selectedForm = null;

    document.querySelectorAll('.js-confirm-selesai').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            selectedForm = form;
            modal.style.display = 'flex';
        });
    });

    cancelButton.addEventListener('click', function () {
        modal.style.display = 'none';
        selectedForm = null;
    });

    confirmButton.addEventListener('click', function () {
        if (selectedForm) {
            confirmButton.disabled = true;
            confirmButton.textContent = 'Memproses...';
            selectedForm.submit();
        }
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.style.display = 'none';
            selectedForm = null;
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.style.display === 'flex') {
            modal.style.display = 'none';
            selectedForm = null;
        }
    });
});
</script>
@endsection
