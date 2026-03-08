<x-layouts.app title="Pesanan Saya">
    @slot('actions')
        @canany(['orders:create', 'orders:manage'])
            <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
                <i class="ti ti-plus me-1"></i> Buat Pesanan
            </a>
        @endcanany
        <a href="{{ route('orders.history') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-history me-1"></i> Riwayat
        </a>
    @endslot

    @if ($orders->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="ti ti-shopping-bag-x fs-48 d-block mb-3" style="color: rgba(var(--bs-primary-rgb),.2)"></i>
                <h5 class="fw-bold">Belum Ada Pesanan Aktif</h5>
                <p class="text-muted mb-4">Pesanan yang sedang dalam proses akan muncul di sini.</p>
                @canany(['orders:create', 'orders:manage'])
                    <a href="{{ route('orders.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus me-1"></i> Buat Pesanan Pertama
                    </a>
                @endcanany
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($orders as $order)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 order-card" style="transition:.2s; border: 2px solid var(--bs-border-color);"
                        onmouseover="this.style.borderColor='var(--bs-primary)';this.style.transform='translateY(-3px)'"
                        onmouseout="this.style.borderColor='var(--bs-border-color)';this.style.transform=''">

                        {{-- Card Header --}}
                        <div
                            class="card-header border-bottom border-dashed d-flex align-items-center justify-content-between py-2">
                            <div>
                                <span class="fw-bold fs-13">{{ $order->order_number }}</span>
                                <p class="text-muted fs-11 mb-0">{{ $order->created_at->diffForHumans() }}</p>
                            </div>
                            <span
                                class="badge bg-{{ $order->statusColor() }}-subtle text-{{ $order->statusColor() }} fs-11 px-2 py-1">
                                <i class="ti ti-circle-filled me-1" style="font-size:6px"></i>
                                {{ $order->statusLabel() }}
                            </span>
                        </div>

                        {{-- Status progress bar --}}
                        @php
                            $steps = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
                            $currentStep = array_search($order->status, $steps);
                            $isCancelled = $order->status === 'cancelled';
                            $pct = $isCancelled
                                ? 100
                                : ($currentStep !== false
                                    ? ($currentStep / (count($steps) - 1)) * 100
                                    : 0);
                        @endphp
                        <div class="px-3 pt-2">
                            <div class="progress" style="height: 4px; border-radius: 2px;">
                                <div class="progress-bar {{ $isCancelled ? 'bg-danger' : 'bg-' . $order->statusColor() }}"
                                    style="width: {{ $pct }}%; transition: width .5s"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                @foreach ($steps as $step)
                                    <span
                                        class="fs-9 text-{{ $currentStep !== false && array_search($step, $steps) <= $currentStep && !$isCancelled ? $order->statusColor() : 'muted' }}"
                                        style="font-size:9px!important">
                                        {{ ['pending' => 'Pesan', 'confirmed' => 'Konfirm', 'processing' => 'Proses', 'shipped' => 'Kirim', 'delivered' => 'Selesai'][$step] }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Product thumbnails strip --}}
                        <div class="card-body py-2">
                            <div class="d-flex gap-1 mb-3 flex-wrap">
                                @foreach ($order->items->take(4) as $item)
                                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->product_name }}"
                                        class="rounded-2"
                                        style="width:44px;height:44px;object-fit:cover;border:1px solid var(--bs-border-color)"
                                        title="{{ $item->product_name }} x{{ $item->quantity }}">
                                @endforeach
                                @if ($order->items->count() > 4)
                                    <div class="rounded-2 d-flex align-items-center justify-content-center bg-light"
                                        style="width:44px;height:44px;font-size:11px;font-weight:700;color:var(--bs-secondary)">
                                        +{{ $order->items->count() - 4 }}
                                    </div>
                                @endif
                            </div>

                            {{-- Price & items count --}}
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted fs-11 mb-0">{{ $order->items->count() }} produk</p>
                                    <p class="fw-black fs-16 mb-0">Rp
                                        {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                </div>
                                <span
                                    class="badge bg-{{ $order->paymentStatusColor() }}-subtle text-{{ $order->paymentStatusColor() }} fs-11">
                                    {{ $order->paymentStatusLabel() }}
                                </span>
                            </div>
                        </div>

                        {{-- Footer CTA --}}
                        <div class="card-footer border-top border-dashed d-flex gap-2">
                            <a href="{{ route('orders.show', $order) }}"
                                class="btn btn-sm btn-outline-primary flex-grow-1">
                                <i class="ti ti-eye me-1"></i> Detail
                            </a>
                            @if ($order->payment_status === 'unpaid')
                                <a href="{{ route('orders.show', $order) }}"
                                    class="btn btn-sm btn-success flex-grow-1">
                                    <i class="ti ti-credit-card me-1"></i> Bayar
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.app>
