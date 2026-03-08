<x-layouts.app title="Detail Pesanan">
    @slot('actions')
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i> Kembali
        </a>
    @endslot

    <div class="row g-4 justify-content-center">
        <div class="col-lg-8">

            {{-- Payment alert for unpaid orders --}}
            @if ($order->payment_status === 'unpaid' && $order->status !== 'cancelled')
                <div class="alert d-flex align-items-center justify-content-between gap-3 mb-4 py-3"
                    style="background:rgba(var(--bs-warning-rgb),.1);border:2px dashed rgba(var(--bs-warning-rgb),.4);border-radius:12px">
                    <div class="d-flex align-items-center gap-2">
                        <i class="ti ti-alert-triangle fs-22 text-warning"></i>
                        <div>
                            <p class="fw-semibold mb-0">Pesanan belum dibayar</p>
                            <p class="text-muted fs-12 mb-0">Selesaikan pembayaran agar pesananmu segera diproses.</p>
                        </div>
                    </div>
                    <a href="{{ route('payment.show', $order) }}" class="btn btn-warning btn-sm fw-bold flex-shrink-0">
                        <i class="ti ti-credit-card me-1"></i> Bayar Sekarang
                    </a>
                </div>
            @endif

            {{-- Status timeline --}}
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h5 class="fw-bold mb-0">{{ $order->order_number }}</h5>
                            <p class="text-muted fs-12 mb-0">Dipesan {{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <span
                            class="badge bg-{{ $order->statusColor() }}-subtle text-{{ $order->statusColor() }} fs-13 px-3 py-2">
                            {{ $order->statusLabel() }}
                        </span>
                    </div>

                    @php
                        $steps = [
                            'pending' => ['icon' => 'ti-shopping-cart', 'label' => 'Pesanan Dibuat'],
                            'confirmed' => ['icon' => 'ti-check', 'label' => 'Dikonfirmasi'],
                            'processing' => ['icon' => 'ti-settings', 'label' => 'Diproses'],
                            'shipped' => ['icon' => 'ti-truck', 'label' => 'Dikirim'],
                            'delivered' => ['icon' => 'ti-package-check', 'label' => 'Diterima'],
                        ];
                        $statusOrder = array_keys($steps);
                        $currentIdx = array_search($order->status, $statusOrder);
                        $isCancelled = $order->status === 'cancelled';
                    @endphp

                    <div class="d-flex align-items-start position-relative gap-0">
                        @foreach ($steps as $key => $step)
                            @php
                                $idx = array_search($key, $statusOrder);
                                $done = !$isCancelled && $currentIdx !== false && $idx <= $currentIdx;
                                $active = !$isCancelled && $currentIdx === $idx;
                            @endphp
                            <div class="d-flex flex-column align-items-center flex-grow-1 position-relative"
                                style="z-index:1">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mb-1"
                                    style="width:38px;height:38px;border:2px solid {{ $done ? 'var(--bs-primary)' : 'var(--bs-border-color)' }};background:{{ $done ? 'var(--bs-primary)' : 'var(--bs-body-bg)' }};transition:.3s">
                                    <i class="ti {{ $step['icon'] }}"
                                        style="color: {{ $done ? '#fff' : 'var(--bs-secondary)' }}; font-size:16px;"></i>
                                </div>
                                <p class="fs-10 text-center mb-0"
                                    style="color: {{ $done ? 'var(--bs-primary)' : 'var(--bs-secondary)' }}; max-width:60px; line-height:1.2;">
                                    {{ $step['label'] }}
                                </p>
                            </div>
                            @if (!$loop->last)
                                <div class="flex-grow-1 mt-4"
                                    style="height:2px;background:{{ $done && !$isCancelled && $currentIdx > $idx ? 'var(--bs-primary)' : 'var(--bs-border-color)' }};margin: 0 -8px;position:relative;top:4px;">
                                </div>
                            @endif
                        @endforeach
                    </div>

                    @if ($isCancelled)
                        <div class="alert alert-danger mt-3 d-flex align-items-center gap-2 py-2 mb-0">
                            <i class="ti ti-alert-circle fs-18"></i>
                            Pesanan ini telah dibatalkan.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Items --}}
            <div class="card mb-3">
                <div class="card-header border-bottom border-dashed">
                    <h5 class="header-title mb-0">Produk yang Dipesan</h5>
                </div>
                <div class="card-body p-0">
                    @foreach ($order->items as $item)
                        <div
                            class="d-flex align-items-center gap-3 p-3 {{ !$loop->last ? 'border-bottom border-dashed' : '' }}">
                            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->product_name }}"
                                class="rounded-2 flex-shrink-0"
                                style="width:56px;height:56px;object-fit:cover;border:2px solid var(--bs-border-color)">
                            <div class="flex-grow-1">
                                <p class="fw-semibold mb-0">{{ $item->product_name }}</p>
                                @if ($item->product_sku)
                                    <p class="text-muted fs-11 mb-0">SKU: {{ $item->product_sku }}</p>
                                @endif
                            </div>
                            <div class="text-end flex-shrink-0">
                                <p class="text-muted fs-12 mb-0">{{ $item->quantity }} × Rp
                                    {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                <p class="fw-bold fs-15 mb-0">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between align-items-center p-3 border-top"
                        style="background: rgba(var(--bs-primary-rgb),.04)">
                        <span class="fw-semibold">Total Pembayaran</span>
                        <span class="fw-black fs-18" style="color:var(--bs-primary)">Rp
                            {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Info --}}
            @if ($order->shipping_address || $order->notes || $order->payment_method)
                <div class="card">
                    <div class="card-body">
                        @if ($order->shipping_address)
                            <p class="fw-semibold mb-1"><i class="ti ti-map-pin me-1 text-primary"></i>Alamat Pengiriman
                            </p>
                            <p class="text-muted fs-13 mb-3" style="white-space:pre-line">
                                {{ $order->shipping_address }}</p>
                        @endif
                        @if ($order->payment_method)
                            <p class="fw-semibold mb-1"><i class="ti ti-credit-card me-1 text-info"></i>Metode
                                Pembayaran</p>
                            <p class="text-muted fs-13 mb-3">{{ $order->payment_method }}</p>
                        @endif
                        @if ($order->notes)
                            <p class="fw-semibold mb-1"><i class="ti ti-notes me-1 text-warning"></i>Catatan</p>
                            <p class="text-muted fs-13 mb-0">{{ $order->notes }}</p>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-layouts.app>
