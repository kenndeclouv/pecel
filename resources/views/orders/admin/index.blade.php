<x-layouts.app title="Admin — Semua Pesanan">
    @slot('actions')
        @can('orders:manage')
            <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
                <i class="ti ti-plus me-1"></i> Buat Pesanan
            </a>
        @endcan
    @endslot

    {{-- ─── Summary Cards --}}
    <div class="row g-3 mb-4">
        @foreach ([['label' => 'Total Pesanan', 'val' => $summary['total'], 'icon' => 'ti-shopping-cart', 'color' => 'primary'], ['label' => 'Menunggu', 'val' => $summary['pending'], 'icon' => 'ti-clock-hour-4', 'color' => 'warning'], ['label' => 'Total Pendapatan', 'val' => 'Rp ' . number_format($summary['revenue'], 0, ',', '.'), 'icon' => 'ti-coin', 'color' => 'success'], ['label' => 'Produk Aktif', 'val' => \App\Models\Product::where('status', 'active')->count(), 'icon' => 'ti-package', 'color' => 'info']] as $s)
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width:48px;height:48px;background:rgba(var(--bs-{{ $s['color'] }}-rgb),.12)">
                            <i class="ti {{ $s['icon'] }} fs-22 text-{{ $s['color'] }}"></i>
                        </div>
                        <div>
                            <p class="text-muted fs-12 mb-0">{{ $s['label'] }}</p>
                            <h4 class="fw-bold mb-0">{{ $s['val'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ─── Filters --}}
    <div class="card mb-3">
        <div class="card-body py-2">
            <form method="GET" action="{{ route('orders.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control form-control-sm" placeholder="No. pesanan / nama pelanggan">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        @foreach (\App\Models\Order::statusList() as $key => $s)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                                {{ $s['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="payment_status" class="form-select form-select-sm">
                        <option value="">Semua Pembayaran</option>
                        @foreach (\App\Models\Order::paymentStatusList() as $key => $s)
                            <option value="{{ $key }}"
                                {{ request('payment_status') === $key ? 'selected' : '' }}>{{ $s['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="form-control form-control-sm" placeholder="Dari">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="form-control form-control-sm" placeholder="Sampai">
                </div>
                <div class="col-md-1 d-flex gap-1">
                    <button class="btn btn-primary btn-sm flex-grow-1"><i class="ti ti-search"></i></button>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm"><i
                            class="ti ti-x"></i></a>
                </div>
            </form>
        </div>
    </div>

    {{-- ─── Table --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th class="text-center">Item</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Pembayaran</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('orders.show', $order) }}"
                                        class="fw-semibold text-primary fs-13">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $order->user->photo_url }}" width="28" height="28"
                                            class="rounded-circle" style="object-fit:cover">
                                        <div>
                                            <p class="mb-0 fw-semibold fs-13">{{ $order->user->name }}</p>
                                            <p class="mb-0 text-muted fs-11">{{ $order->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary-subtle text-secondary">{{ $order->items_count }}
                                        item</span>
                                </td>
                                <td class="text-end fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    {{-- Quick status change --}}
                                    <form method="POST" action="{{ route('orders.status', $order) }}">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()"
                                            class="form-select form-select-sm border-0 bg-{{ $order->statusColor() }}-subtle text-{{ $order->statusColor() }} fw-semibold"
                                            style="min-width:120px;font-size:11px;">
                                            @foreach (\App\Models\Order::statusList() as $key => $s)
                                                <option value="{{ $key }}"
                                                    {{ $order->status === $key ? 'selected' : '' }}>
                                                    {{ $s['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="text-center">
                                    <span
                                        class="badge bg-{{ $order->paymentStatusColor() }}-subtle text-{{ $order->paymentStatusColor() }}">
                                        {{ $order->paymentStatusLabel() }}
                                    </span>
                                </td>
                                <td class="text-muted fs-12">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-info"
                                        title="Detail">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-warning"
                                        title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('orders.destroy', $order) }}"
                                        class="d-inline" onsubmit="return confirm('Hapus pesanan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="ti ti-shopping-cart-off fs-36 d-block mb-2 opacity-25"></i>
                                    Tidak ada pesanan ditemukan.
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
