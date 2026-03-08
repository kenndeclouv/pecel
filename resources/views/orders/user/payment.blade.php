<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran — {{ $order->order_number }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/icons.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
        }

        .pay-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 24px 16px;
        }

        .pay-header {
            width: 100%;
            max-width: 520px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .pay-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 32px rgba(0, 0, 0, .08);
            width: 100%;
            max-width: 520px;
            overflow: hidden;
        }

        .pay-card-header {
            padding: 24px;
            border-bottom: 1px dashed rgba(0, 0, 0, .1);
        }

        .pay-card-body {
            padding: 24px;
        }

        .pay-card-footer {
            padding: 16px 24px;
            background: rgba(0, 0, 0, .02);
            border-top: 1px dashed rgba(0, 0, 0, .08);
        }

        .countdown-ring {
            position: relative;
            width: 80px;
            height: 80px;
            flex-shrink: 0;
        }

        .countdown-svg {
            transform: rotate(-90deg);
        }

        .countdown-track {
            fill: none;
            stroke: #e9ecef;
            stroke-width: 6;
        }

        .countdown-bar {
            fill: none;
            stroke-width: 6;
            stroke-linecap: round;
            stroke-dasharray: 220;
            stroke-dashoffset: 0;
            transition: stroke-dashoffset 1s linear;
        }

        .countdown-text {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        .countdown-time {
            font-size: 16px;
            font-weight: 900;
            line-height: 1;
        }

        .copy-input {
            font-family: 'Courier New', monospace;
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 18px;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 12px 16px;
            text-align: center;
            cursor: pointer;
        }

        .copy-input:focus {
            outline: none;
        }

        .copy-btn {
            border-radius: 8px;
            font-weight: 600;
        }

        /* fake QR */
        .qr-grid {
            display: grid;
            grid-template-columns: repeat(21, 1fr);
            gap: 1px;
            background: #000;
            padding: 2px;
            width: 180px;
            height: 180px;
            border-radius: 8px;
        }

        .qr-cell {
            background: #fff;
        }

        .qr-cell.b {
            background: #000;
        }

        .step-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: rgba(var(--bs-primary-rgb), .05);
            border-radius: 10px;
            margin-bottom: 8px;
        }

        .step-num {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--bs-primary);
            color: #fff;
            font-weight: 700;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .confirm-btn {
            width: 100%;
            padding: 14px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 12px;
            border: none;
            color: #fff;
            background: linear-gradient(135deg, var(--bs-primary), #1a6b3a);
            cursor: pointer;
            transition: .15s;
        }

        .confirm-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(var(--bs-primary-rgb), .35);
        }

        .confirm-btn:active {
            transform: translateY(0);
        }

        .badge-method {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            background: rgba(var(--bs-primary-rgb), .1);
            color: var(--bs-primary);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="pay-container">

        {{-- Header --}}
        <div class="pay-header">
            <a href="{{ route('orders.show', $order) }}"
                class="text-muted d-flex align-items-center gap-1 text-decoration-none fs-13">
                <i class="ti ti-arrow-left"></i> Kembali
            </a>
            <span class="badge-method">
                <i class="ti ti-lock-filled fs-11"></i> Pembayaran Aman
            </span>
        </div>

        <div class="pay-card">

            {{-- ─── Card Header: order summary + countdown ─────────────── --}}
            <div class="pay-card-header">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <p class="text-muted fs-12 mb-0">Total Pembayaran</p>
                        <h2 class="fw-black mb-1" style="color: var(--bs-primary)">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </h2>
                        <p class="fs-12 text-muted mb-0">
                            <i class="ti ti-receipt me-1"></i>{{ $order->order_number }}
                        </p>
                    </div>

                    {{-- Countdown ring --}}
                    <div class="countdown-ring">
                        <svg class="countdown-svg" width="80" height="80" viewBox="0 0 80 80">
                            <circle class="countdown-track" cx="40" cy="40" r="35" />
                            <circle class="countdown-bar" id="cbar" cx="40" cy="40" r="35"
                                stroke="{{ $expiresAt->isPast() ? '#dc3545' : '#4a9d5f' }}" />
                        </svg>
                        <div class="countdown-text">
                            <span class="countdown-time" id="ctime">--:--</span>
                            <span class="text-muted" style="font-size:9px">tersisa</span>
                        </div>
                    </div>
                </div>

                {{-- Expiry bar --}}
                <div class="mt-3 d-flex align-items-center gap-2 fs-12 text-muted">
                    <i class="ti ti-clock-hour-4 fs-14"></i>
                    Batas bayar: <strong>{{ $expiresAt->format('d M Y, H:i') }}</strong>
                    @if ($expiresAt->isPast())
                        <span class="badge bg-danger-subtle text-danger">Kedaluwarsa</span>
                    @endif
                </div>
            </div>

            {{-- ─── Payment Instructions ────────────────────────────────── --}}
            <div class="pay-card-body">
                @php $type = $paymentData['type']; @endphp

                {{-- BANK TRANSFER --}}
                @if ($type === 'bank_transfer')
                    <div class="text-center mb-4">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 fs-13 fw-bold mb-3 d-inline-block">
                            <i class="ti ti-building-bank me-1"></i>Transfer Bank
                        </span>
                        <p class="text-muted fs-13 mb-4">Transfer ke rekening berikut:</p>

                        <div class="mb-3 p-3" style="background:#f8f9fa;border-radius:12px">
                            <p class="fw-bold fs-20 mb-0">{{ $paymentData['bank_name'] }}</p>
                            <p class="text-muted fs-12 mb-3">a.n. {{ $paymentData['account_name'] }}</p>
                            <div class="copy-input mb-3 d-flex align-items-center justify-content-between gap-2"
                                id="acc-no" onclick="copyText('{{ $paymentData['account_no'] }}', 'acc-icon')">
                                <span class="flex-grow-1 text-center">{{ $paymentData['account_no'] }}</span>
                                <i class="ti ti-copy fs-18 text-primary" id="acc-icon"></i>
                            </div>
                            <p class="text-muted fs-12 mb-0">Nominal tepat:</p>
                            <p class="fw-black fs-22 mb-0" style="color:var(--bs-primary)">
                                Rp <span
                                    id="amount-display">{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                <button type="button"
                                    onclick="copyText('{{ (int) $order->total_amount }}','amt-icon')"
                                    class="btn btn-sm btn-outline-primary ms-2 py-0 px-2">
                                    <i class="ti ti-copy fs-12" id="amt-icon"></i>
                                </button>
                            </p>
                        </div>

                        @foreach ([['Pastikan transfer ke rekening yang benar', 'ti-check'], ['Transfer tepat nominal tertera (inkl. kode unik)', 'ti-coin'], ['Konfirmasi setelah transfer untuk proses cepat', 'ti-bell']] as [$txt, $ico])
                            <div class="step-pill">
                                <i class="ti {{ $ico }} text-primary"></i>
                                <span class="fs-13">{{ $txt }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- VIRTUAL ACCOUNT --}}
                @elseif ($type === 'virtual_account')
                    <div class="text-center mb-4">
                        <span class="badge bg-info-subtle text-info px-3 py-2 fs-13 fw-bold mb-3 d-inline-block">
                            <i class="ti ti-credit-card me-1"></i>Virtual Account
                        </span>
                        <p class="fw-bold fs-18 mb-1">{{ $paymentData['bank_name'] }}</p>
                        <p class="text-muted fs-13 mb-4">Gunakan nomor VA berikut:</p>

                        <div class="copy-input mb-2" onclick="copyText('{{ $paymentData['va_number'] }}','va-icon')"
                            style="font-size:22px">
                            {{ $paymentData['va_number'] }}
                            <i class="ti ti-copy ms-2 text-primary" id="va-icon"></i>
                        </div>
                        <p class="text-muted fs-11 mb-4">Klik untuk menyalin</p>

                        @foreach ([['Buka aplikasi mobile banking atau ATM', 'ti-device-mobile'], ['Pilih Transfer → Virtual Account', 'ti-transfer-in'], ['Masukkan nomor VA di atas', 'ti-keyboard'], ['Konfirmasi nominal & selesaikan pembayaran', 'ti-circle-check']] as $idx => [$txt, $ico])
                            <div class="step-pill">
                                <div class="step-num">{{ $idx + 1 }}</div>
                                <span class="fs-13">{{ $txt }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- QRIS --}}
                @elseif ($type === 'qris')
                    <div class="text-center mb-4">
                        <span class="badge bg-success-subtle text-success px-3 py-2 fs-13 fw-bold mb-3 d-inline-block">
                            <i class="ti ti-qrcode me-1"></i>QRIS
                        </span>
                        <p class="text-muted fs-13 mb-3">Scan QR Code ini dengan aplikasi apapun</p>

                        {{-- Fake QR using SVG pattern --}}
                        <div class="d-flex justify-content-center mb-3">
                            <div
                                style="background:#fff;padding:12px;border-radius:12px;box-shadow:0 2px 16px rgba(0,0,0,.12);display:inline-block">
                                <canvas id="qr-canvas" width="180" height="180"></canvas>
                            </div>
                        </div>
                        <p class="text-muted fs-11 mb-4">
                            <i class="ti ti-clock me-1"></i>QR berlaku 24 jam
                        </p>
                        <p class="fw-bold fs-15 mb-4">
                            Nominal: <span style="color:var(--bs-primary)">Rp
                                {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </p>

                        @foreach (['Buka GoPay / OVO / Dana / ShopeePay / DOKU atau mobile banking', 'Pilih menu Scan / Bayar dengan QRIS', 'Arahkan kamera ke QR di atas', 'Cek nominal, lalu konfirmasi pembayaran'] as $i => $txt)
                            <div class="step-pill">
                                <div class="step-num">{{ $i + 1 }}</div>
                                <span class="fs-13 text-start">{{ $txt }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- COD --}}
                @elseif ($type === 'cod')
                    <div class="text-center mb-4">
                        <div
                            style="width:80px;height:80px;border-radius:50%;background:rgba(var(--bs-warning-rgb),.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                            <i class="ti ti-cash fs-36 text-warning"></i>
                        </div>
                        <span class="badge bg-warning-subtle text-warning px-3 py-2 fs-13 fw-bold mb-3 d-inline-block">
                            Cash on Delivery (COD)
                        </span>
                        <p class="text-muted fs-13 mb-4">Bayar tunai saat barang diterima</p>

                        <div class="p-4 mb-4"
                            style="background:rgba(var(--bs-warning-rgb),.06);border-radius:12px;border:2px dashed rgba(var(--bs-warning-rgb),.4)">
                            <p class="text-muted fs-13 mb-1">Siapkan uang pas sejumlah:</p>
                            <p class="fw-black fs-28 mb-0" style="color:var(--bs-warning)">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </p>
                        </div>

                        @foreach ([['Barang akan dikirim ke alamatmu', 'ti-truck'], ['Pastikan ada di rumah saat kurir tiba', 'ti-home'], ['Cek kondisi barang sebelum membayar', 'ti-package'], ['Bayar tunai ke kurir setelah barang diterima', 'ti-cash']] as [$txt, $ico])
                            <div class="step-pill">
                                <i class="ti {{ $ico }} text-warning"></i>
                                <span class="fs-13">{{ $txt }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- E-WALLET --}}
                @elseif ($type === 'ewallet')
                    <div class="text-center mb-4">
                        <span
                            class="badge bg-secondary-subtle text-secondary px-3 py-2 fs-13 fw-bold mb-3 d-inline-block">
                            <i class="ti ti-wallet me-1"></i>E-Wallet
                        </span>
                        <p class="text-muted fs-13 mb-4">Transfer ke nomor berikut:</p>

                        <div class="p-3 mb-4" style="background:#f8f9fa;border-radius:12px">
                            <p class="fw-semibold mb-0">{{ $paymentData['wallet_name'] }}</p>
                            <div class="copy-input mt-2 mb-0"
                                onclick="copyText('{{ $paymentData['phone'] }}','ew-icon')" style="font-size:20px">
                                {{ $paymentData['phone'] }}
                                <i class="ti ti-copy ms-2 text-primary" id="ew-icon"></i>
                            </div>
                            <p class="text-muted fs-11 mt-1 mb-0">a.n. PT {{ config('app.name') }} Indonesia</p>
                        </div>

                        @foreach ([['Buka aplikasi e-wallet kamu', 'ti-device-mobile'], ['Pilih Transfer / Kirim Uang', 'ti-arrow-right'], ['Masukkan nomor di atas & nominal tepat', 'ti-coin'], ['Berita: nomor pesanan ' . $order->order_number, 'ti-notes']] as [$txt, $ico])
                            <div class="step-pill">
                                <i class="ti {{ $ico }} text-primary"></i>
                                <span class="fs-13">{{ $txt }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- ─── Order summary strip --}}
                <div class="p-3 mb-4" style="background:#f8f9fa;border-radius:10px">
                    <p class="fw-semibold fs-13 mb-2">Ringkasan Pesanan</p>
                    @foreach ($order->items as $item)
                        <div class="d-flex justify-content-between fs-12 text-muted mb-1">
                            <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                            <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between mt-2 pt-2 border-top">
                        <span class="fw-bold">Total</span>
                        <span class="fw-black" style="color:var(--bs-primary)">Rp
                            {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- ─── Confirm button --}}
                @if ($type === 'cod')
                    <p class="text-muted fs-12 text-center mb-2">Konfirmasi pesanan ini untuk mulai proses pengiriman
                    </p>
                @else
                    <p class="text-muted fs-12 text-center mb-2">Sudah transfer? Klik konfirmasi untuk mempercepat
                        proses</p>
                @endif

                <form method="POST" action="{{ route('payment.confirm', $order) }}" id="pay-form">
                    @csrf
                    <input type="hidden" name="payment_method"
                        value="{{ $order->payment_method ?? 'Transfer Bank' }}">
                    <button type="submit" class="confirm-btn" id="confirm-btn">
                        @if ($type === 'cod')
                            <i class="ti ti-check me-2"></i>Konfirmasi Pesanan COD
                        @else
                            <i class="ti ti-circle-check me-2"></i>Saya Sudah Bayar
                        @endif
                    </button>
                </form>

                <p class="text-center text-muted fs-11 mt-3">
                    <i class="ti ti-lock me-1"></i>Pembayaran dijamin aman & terenkripsi
                </p>
            </div>

            <div class="pay-card-footer text-center text-muted fs-12">
                Butuh bantuan? Hubungi <strong>support{{ '@' . strtolower(config('app.name')) }}.id</strong>
            </div>
        </div>

        <p class="text-muted fs-11 mt-4">© {{ date('Y') }} {{ config('app.name') }}. Semua transaksi aman.</p>
    </div>

    <script>
        // ── Countdown timer ──────────────────────────────────────────────────────────
        const expireTs = {{ $expiresAt->timestamp }} * 1000;
        const totalMs = 10 * 60 * 1000; // 10 minute window
        const bar = document.getElementById('cbar');
        const ctime = document.getElementById('ctime');

        function tick() {
            const remaining = Math.max(0, expireTs - Date.now());
            const h = Math.floor(remaining / 3_600_000);
            const m = Math.floor((remaining % 3_600_000) / 60_000);
            const s = Math.floor((remaining % 60_000) / 1_000);
            ctime.textContent = h > 0 ?
                `${h}j ${String(m).padStart(2,'0')}m` :
                `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;

            // Progress ring
            const pct = remaining / totalMs;
            const circumference = 2 * Math.PI * 35;
            bar.style.strokeDasharray = circumference;
            bar.style.strokeDashoffset = circumference * (1 - pct);
            bar.style.stroke = remaining < 3_600_000 ? '#dc3545' : '#4a9d5f';

            if (remaining > 0) setTimeout(tick, 1000);
            else {
                ctime.textContent = 'Waktu habis';
                ctime.style.color = '#dc3545';
                document.getElementById('confirm-btn').disabled = true;
            }
        }
        tick();

        // ── Copy to clipboard ─────────────────────────────────────────────────────────
        function copyText(text, iconId) {
            navigator.clipboard.writeText(text).then(() => {
                const icon = document.getElementById(iconId);
                if (!icon) return;
                icon.classList.remove('ti-copy');
                icon.classList.add('ti-check', 'text-success');
                setTimeout(() => {
                    icon.classList.remove('ti-check', 'text-success');
                    icon.classList.add('ti-copy');
                }, 2000);
            });
        }

        // ── Fake QR canvas drawing ────────────────────────────────────────────────────
        @if ($paymentData['type'] === 'qris')
            (function() {
                const canvas = document.getElementById('qr-canvas');
                const ctx = canvas.getContext('2d');
                const size = 21;
                const cell = 180 / size;

                // Deterministic pseudo-random from seed
                let seed = {{ $order->id * 7919 + 1234 }};

                function rand() {
                    seed = (seed * 1664525 + 1013904223) & 0xffffffff;
                    return (seed >>> 0) / 0xffffffff;
                }

                // Draw white background
                ctx.fillStyle = '#fff';
                ctx.fillRect(0, 0, 180, 180);

                // Draw random cells
                for (let y = 0; y < size; y++) {
                    for (let x = 0; x < size; x++) {
                        const isCorner = (x < 7 && y < 7) || (x >= size - 7 && y < 7) || (x < 7 && y >= size - 7);
                        if (isCorner || rand() > 0.55) {
                            ctx.fillStyle = '#000';
                            ctx.fillRect(x * cell, y * cell, cell - 0.5, cell - 0.5);
                        }
                    }
                }

                // Draw corner squares (finder patterns)
                [
                    [0, 0],
                    [size - 7, 0],
                    [0, size - 7]
                ].forEach(([ox, oy]) => {
                    // Outer
                    ctx.fillStyle = '#000';
                    ctx.fillRect(ox * cell, oy * cell, 7 * cell, 7 * cell);
                    // Inner white
                    ctx.fillStyle = '#fff';
                    ctx.fillRect((ox + 1) * cell, (oy + 1) * cell, 5 * cell, 5 * cell);
                    // Center dot
                    ctx.fillStyle = '#000';
                    ctx.fillRect((ox + 2) * cell, (oy + 2) * cell, 3 * cell, 3 * cell);
                });
            })();
        @endif

        // ── Confirm button loading state ──────────────────────────────────────────────
        document.getElementById('pay-form').addEventListener('submit', function() {
            const btn = document.getElementById('confirm-btn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        });
    </script>
</body>

</html>
