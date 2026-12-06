
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - ALIVARE</title>

    <style>
        :root {
            --navy: #173B70;
            --navy-dark: #0f2952;
            --blue: #2563EB;
            --blue-soft: #EFF6FF;
            --blue-border: #BFDBFE;
            --bg-page: #F1F5F9;
            --white: #FFFFFF;
            --text-primary: #0F172A;
            --text-secondary: #334155;
            --text-muted: #64748B;
            --border: #E2E8F0;
            --border-dashed: #CBD5E1;
            --green: #16A34A;
            --green-text: #15803D;
            --green-soft: #F0FDF4;
            --green-border: #BBF7D0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            padding: 36px 16px 48px;
            background: var(--bg-page);
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
        }

        .receipt-wrapper {
            max-width: 620px;
            margin: 0 auto;
        }

        /* ====== KARTU STRUK DIGITAL ====== */
        .receipt {
            position: relative;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow:
                0 16px 36px -12px rgba(15, 23, 42, 0.09),
                0 4px 12px -4px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        /* Garis aksen atas brand ALIVARE */
        .receipt-top-accent {
            height: 6px;
            background: linear-gradient(90deg, var(--navy) 0%, var(--blue) 100%);
        }

        .receipt-inner {
            padding: 34px 38px 36px;
        }

        /* ====== 1. HEADER & IDENTITAS BRAND ====== */
        .header {
            text-align: center;
            padding-bottom: 24px;
        }

        .brand {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 14px;
        }

        .brand img {
            max-width: 195px;
            max-height: 68px;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        .doc-title {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--navy);
            margin-bottom: 4px;
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 18px;
            padding: 8px 18px;
            color: var(--green-text);
            background: var(--green-soft);
            border: 1px solid var(--green-border);
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .status-pill svg {
            width: 15px;
            height: 15px;
            color: var(--green);
            flex-shrink: 0;
        }

        /* ====== PEMISAH STRUK ELEGAN ====== */
        .receipt-divider {
            position: relative;
            height: 1px;
            border-top: 1.5px dashed var(--border-dashed);
            margin: 4px 0;
        }

        .receipt-divider::before,
        .receipt-divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--bg-page);
            border: 1px solid var(--border);
            transform: translateY(-50%);
        }

        .receipt-divider::before {
            left: -49px;
        }

        .receipt-divider::after {
            right: -49px;
        }

        /* ====== 2. NOMOR STRUK & IDENTITAS TRANSAKSI ====== */
        .receipt-number-box {
            margin: 22px 0;
            padding: 16px 20px;
            background: #F8FAFC;
            border: 1px solid var(--border);
            border-radius: 12px;
            text-align: center;
        }

        .receipt-number-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .receipt-number-value {
            font-size: 21px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: 0.04em;
            font-variant-numeric: tabular-nums;
            word-break: break-all;
        }

        /* ====== 3 & 4. INFORMASI PENGHUNI & RINCIAN PEMBAYARAN ====== */
        .receipt-section {
            margin-top: 22px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .section-title {
            color: var(--navy);
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            white-space: nowrap;
        }

        .section-line {
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .detail-list {
            display: flex;
            flex-direction: column;
        }

        .detail-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 20px;
            padding: 11px 0;
            border-bottom: 1px solid #F1F5F9;
            font-size: 13.5px;
        }

        .detail-row:last-child {
            border-bottom: 0;
        }

        .detail-label {
            color: var(--text-muted);
            font-weight: 500;
            flex-shrink: 0;
        }

        .detail-value {
            color: var(--text-secondary);
            font-weight: 600;
            text-align: right;
            line-height: 1.4;
        }

        .detail-value.is-highlight {
            color: var(--text-primary);
            font-weight: 700;
        }

        .detail-value.is-tabular {
            font-variant-numeric: tabular-nums;
        }

        .inline-chip {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 6px;
            background: #F1F5F9;
            border: 1px solid var(--border);
            color: var(--navy);
            font-size: 12.5px;
            font-weight: 700;
        }

        /* ====== 5. TOTAL PEMBAYARAN (HIGHLIGHT UTAMA) ====== */
        .total-box {
            margin-top: 24px;
            padding: 20px 24px;
            background: linear-gradient(135deg, #EFF6FF 0%, #F8FAFC 100%);
            border: 1px solid var(--blue-border);
            border-left: 4px solid var(--navy);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .total-label {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--navy);
        }

        .total-amount {
            font-size: 28px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.02em;
            font-variant-numeric: tabular-nums;
            line-height: 1.15;
            margin-left: auto;
        }

        /* ====== 6. FOOTER STRUK ====== */
        .footer {
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1.5px dashed var(--border-dashed);
            text-align: center;
            color: var(--text-muted);
            font-size: 12px;
            line-height: 1.75;
        }

        .footer-thanks {
            display: block;
            margin-top: 4px;
            color: var(--navy);
            font-weight: 700;
            font-size: 12.5px;
        }

        /* ====== 7. TOMBOL AKSI ====== */
        .actions {
            margin-top: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 44px;
            padding: 0 22px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .btn svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .btn-back {
            background: var(--white);
            color: var(--text-secondary);
            border: 1px solid #CBD5E1;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .btn-back:hover {
            background: #F8FAFC;
            border-color: #94A3B8;
            color: var(--text-primary);
        }

        .btn-print {
            background: var(--navy);
            color: var(--white);
            border: 1px solid var(--navy);
            box-shadow: 0 4px 12px rgba(23, 59, 112, 0.22);
        }

        .btn-print:hover {
            background: var(--navy-dark);
            border-color: var(--navy-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(23, 59, 112, 0.28);
        }

        .btn-print:active {
            transform: translateY(0);
        }

        /* ====== 8. PRINT & PDF OPTIMIZATION (1 HALAMAN A4) ====== */
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            body {
                background: #FFFFFF !important;
                padding: 0 !important;
                margin: 0 !important;
                min-height: auto !important;
            }

            .receipt-wrapper {
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
            }

            .receipt {
                box-shadow: none !important;
                border: 1px solid #CBD5E1 !important;
                border-radius: 12px !important;
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .receipt-inner {
                padding: 24px 30px 26px !important;
            }

            .header {
                padding-bottom: 16px !important;
            }

            .brand {
                margin-bottom: 10px !important;
            }

            .brand img {
                max-height: 56px !important;
            }

            .status-pill {
                margin-top: 12px !important;
                padding: 6px 14px !important;
            }

            .receipt-divider::before,
            .receipt-divider::after {
                display: none !important;
            }

            .receipt-number-box {
                margin: 14px 0 !important;
                padding: 12px 16px !important;
            }

            .receipt-section {
                margin-top: 16px !important;
            }

            .detail-row {
                padding: 8px 0 !important;
                font-size: 12.5px !important;
            }

            .total-box {
                margin-top: 18px !important;
                padding: 16px 20px !important;
            }

            .total-amount {
                font-size: 24px !important;
            }

            .footer {
                margin-top: 18px !important;
                padding-top: 14px !important;
                font-size: 11px !important;
                line-height: 1.6 !important;
            }

            .actions {
                display: none !important;
            }
        }

        /* ====== 9. RESPONSIVE DESIGN ====== */
        @media (max-width: 540px) {
            body {
                padding: 20px 12px 32px;
            }

            .receipt-inner {
                padding: 24px 20px 26px;
            }

            .receipt-divider::before {
                left: -31px;
            }

            .receipt-divider::after {
                right: -31px;
            }

            .receipt-number-value {
                font-size: 18px;
            }

            .detail-row {
                font-size: 12.5px;
                gap: 12px;
            }

            .total-box {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 18px 16px;
            }

            .total-amount {
                font-size: 24px;
                margin-left: 0;
            }

            .actions {
                flex-direction: column-reverse;
                width: 100%;
            }

            .actions .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="receipt-wrapper">
    <article class="receipt">
        <div class="receipt-top-accent"></div>

        <div class="receipt-inner">

            <!-- 1. HEADER & IDENTITAS BRAND -->
            <header class="header">
                <div class="brand">
                    <img src="{{ asset('images/alivare-logo.png') }}" alt="Logo ALIVARE">
                </div>

                <div class="doc-title">BUKTI PEMBAYARAN RESMI</div>
                <div class="subtitle">Bukti Pembayaran Hunian</div>

                <div class="status-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <span>PEMBAYARAN BERHASIL DIVERIFIKASI</span>
                </div>
            </header>

            <div class="receipt-divider" aria-hidden="true"></div>

            <!-- 2. NOMOR STRUK -->
            <section class="receipt-number-box" aria-label="Nomor Struk Pembayaran">
                <span class="receipt-number-label">Nomor Struk</span>
                <div class="receipt-number-value">{{ $payment->receipt_number }}</div>
            </section>

            <!-- 3. INFORMASI PENGHUNI -->
            <section class="receipt-section" aria-labelledby="section-tenant">
                <div class="section-header">
                    <h2 class="section-title" id="section-tenant">Informasi Penghuni</h2>
                    <span class="section-line" aria-hidden="true"></span>
                </div>

                <div class="detail-list">
                    <div class="detail-row">
                        <span class="detail-label">Nama Penghuni</span>
                        <span class="detail-value is-highlight">{{ $tenant->name }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Email</span>
                        <span class="detail-value">{{ $tenant->email }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Properti</span>
                        <span class="detail-value is-highlight">{{ $tenant->room?->property?->name ?? '-' }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Kamar</span>
                        <span class="detail-value">
                            <span class="inline-chip">{{ $tenant->room?->room_number ?? '-' }}</span>
                        </span>
                    </div>
                </div>
            </section>

            <!-- 4. RINCIAN PEMBAYARAN -->
            <section class="receipt-section" aria-labelledby="section-payment">
                <div class="section-header">
                    <h2 class="section-title" id="section-payment">Rincian Pembayaran</h2>
                    <span class="section-line" aria-hidden="true"></span>
                </div>

                <div class="detail-list">
                    <div class="detail-row">
                        <span class="detail-label">Tagihan</span>
                        <span class="detail-value is-highlight">{{ $payment->bill->title }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Metode Pembayaran</span>
                        <span class="detail-value">
                            {{ $payment->payment_method === 'transfer_bank' ? 'Transfer Bank' : 'Transfer E-Wallet' }}
                        </span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Tanggal Pembayaran</span>
                        <span class="detail-value is-tabular">{{ $payment->paid_at?->format('d/m/Y') ?? '-' }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Tanggal Verifikasi</span>
                        <span class="detail-value is-tabular">{{ $payment->verified_at?->format('d/m/Y H:i') ?? '-' }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Diverifikasi oleh</span>
                        <span class="detail-value">{{ $payment->verifier?->name ?? '-' }}</span>
                    </div>
                </div>
            </section>

            <!-- 5. TOTAL PEMBAYARAN -->
            <section class="total-box" aria-label="Total Pembayaran">
                <span class="total-label">Total Pembayaran</span>
                <div class="total-amount">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
            </section>

            <!-- 6. FOOTER STRUK -->
            <footer class="footer">
                Struk ini diterbitkan secara elektronik oleh sistem ALIVARE.<br>
                Simpan bukti pembayaran ini sebagai arsip pribadi Anda.
                <strong class="footer-thanks">Terima kasih telah menggunakan ALIVARE.</strong>
            </footer>

        </div>
    </article>

    <!-- 7. TOMBOL AKSI -->
    <div class="actions">
        <a href="{{ route('penghuni.pembayaran') }}" class="btn btn-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
            <span>Kembali</span>
        </a>

        <button type="button" onclick="window.print()" class="btn btn-print">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 6 2 18 2 18 9"/>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>
</div>

</body>
</html>

```