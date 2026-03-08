<x-layouts.app title="Detail Pesanan — Admin">
    @slot('actions')
        <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning btn-sm">
            <i class="ti ti-edit me-1"></i> Edit
        </a>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i> Kembali
        </a>
    @endslot

    <div class="row g-4">
        {{-- ─── Left: Order Info --}}
        <div class="col-lg-8">

            {{-- Header card --}}
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="fw-bold mb-1">{{ $order->order_number }}</h5>
                            <p class="text-muted fs-12 mb-0">Dibuat {{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <span
                                class="badge bg-{{ $order->statusColor() }}-subtle text-{{ $order->statusColor() }} fs-12 px-3 py-2">
                                {{ $order->statusLabel() }}
                            </span>
                            <span
                                class="badge bg-{{ $order->paymentStatusColor() }}-subtle text-{{ $order->paymentStatusColor() }} fs-12 px-3 py-2">
                                {{ $order->paymentStatusLabel() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Items card --}}
            <div class="card mb-3">
                <div class="card-header border-bottom border-dashed d-flex align-items-center gap-2">
                    <i class="ti ti-shopping-bag text-primary fs-18"></i>
                    <h5 class="header-title mb-0">Item Pesanan</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ $item->thumbnail_url }}" width="42" height="42"
                                                    class="rounded-2"
                                                    style="object-fit:cover; border:1px solid var(--bs-border-color)">
                                                <div>
                                                    <p class="mb-0 fw-semibold fs-13">{{ $item->product_name }}</p>
                                                    @if ($item->product_sku)
                                                        <p class="mb-0 text-muted fs-11">SKU: {{ $item->product_sku }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                        <td class="text-end fw-semibold">Rp
                                            {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total</td>
                                    <td class="text-end fw-bold fs-16">Rp
                                        {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Notes / Shipping --}}
            @if ($order->shipping_address || $order->notes)
                <div class="card">
                    <div class="card-body">
                        @if ($order->shipping_address)
                            <p class="fw-semibold mb-1"><i class="ti ti-map-pin me-1 text-primary"></i>Alamat Pengiriman
                            </p>
                            <p class="text-muted fs-13 mb-3" style="white-space: pre-line;">
                                {{ $order->shipping_address }}</p>
                        @endif
                        @if ($order->notes)
                            <p class="fw-semibold mb-1"><i class="ti ti-notes me-1 text-warning"></i>Catatan</p>
                            <p class="text-muted fs-13 mb-0">{{ $order->notes }}</p>
                        @endif
                    </div>
                </div>
            @endif

        </div>

        {{-- ─── Right: Customer + Quick Actions --}}
        <div class="col-lg-4">

            {{-- Customer --}}
            <div class="card mb-3">
                <div class="card-header border-bottom border-dashed">
                    <h5 class="header-title mb-0">Pelanggan</h5>
                </div>
                <div class="card-body d-flex align-items-center gap-3">
                    <img src="{{ $order->user->photo_url }}" width="48" height="48" class="rounded-circle"
                        style="object-fit:cover">
                    <div>
                        <p class="fw-semibold mb-0">{{ $order->user->name }}</p>
                        <p class="text-muted fs-12 mb-0">{{ $order->user->email }}</p>
                    </div>
                </div>
            </div>

            {{-- Quick Status Change --}}
            <div class="card mb-3">
                <div class="card-header border-bottom border-dashed">
                    <h5 class="header-title mb-0">Ubah Status</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('orders.status', $order) }}">
                        @csrf
                        <select name="status" class="form-select mb-3">
                            @foreach (\App\Models\Order::statusList() as $key => $s)
                                <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>
                                    {{ $s['label'] }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary w-100">
                            <i class="ti ti-refresh me-1"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>

            {{-- Payment Info --}}
            <div class="card">
                <div class="card-header border-bottom border-dashed">
                    <h5 class="header-title mb-0">Pembayaran</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted fs-13">Metode</span>
                        <span class="fw-semibold fs-13">{{ $order->payment_method ?: '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted fs-13">Status</span>
                        <span
                            class="badge bg-{{ $order->paymentStatusColor() }}-subtle text-{{ $order->paymentStatusColor() }}">
                            {{ $order->paymentStatusLabel() }}
                        </span>
                    </div>
                    @if ($order->paid_at)
                        <div class="d-flex justify-content-between">
                            <span class="text-muted fs-13">Dibayar</span>
                            <span class="fs-13">{{ $order->paid_at->format('d M Y, H:i') }}</span>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>
