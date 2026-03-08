<x-layouts.app title="Riwayat Pesanan">
    @slot('actions')
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i> Pesanan Aktif
        </a>
    @endslot

    <div class="card">
        <div class="card-header border-bottom border-dashed d-flex align-items-center gap-2">
            <i class="ti ti-history fs-18 text-muted"></i>
            <h5 class="header-title mb-0">Riwayat Pesanan</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Produk</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Pembayaran</th>
                            <th>Tanggal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>
                                    <span class="fw-semibold fs-13">{{ $order->order_number }}</span>
                                    <p class="text-muted fs-11 mb-0">{{ $order->created_at->diffForHumans() }}</p>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        @foreach ($order->items->take(3) as $item)
                                            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->product_name }}"
                                                class="rounded" style="width:32px;height:32px;object-fit:cover"
                                                title="{{ $item->product_name }}">
                                        @endforeach
                                        @if ($order->items->count() > 3)
                                            <span
                                                class="rounded d-flex align-items-center justify-content-center bg-light"
                                                style="width:32px;height:32px;font-size:10px;font-weight:700">
                                                +{{ $order->items->count() - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-muted fs-11 mb-0 mt-1">{{ $order->items->count() }} item</p>
                                </td>
                                <td class="text-end fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span
                                        class="badge bg-{{ $order->statusColor() }}-subtle text-{{ $order->statusColor() }}">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span
                                        class="badge bg-{{ $order->paymentStatusColor() }}-subtle text-{{ $order->paymentStatusColor() }}">
                                        {{ $order->paymentStatusLabel() }}
                                    </span>
                                </td>
                                <td class="text-muted fs-12">{{ $order->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('orders.show', $order) }}"
                                        class="btn btn-sm btn-outline-secondary">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="ti ti-history fs-36 d-block mb-2 opacity-25"></i>
                                    Belum ada riwayat pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($orders->hasPages())
            <div class="card-footer border-top">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
