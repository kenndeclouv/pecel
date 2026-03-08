<x-layouts.app title="Edit Pesanan">
    @slot('actions')
        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i> Kembali
        </a>
    @endslot

    <form method="POST" action="{{ route('orders.update', $order) }}">
        @csrf @method('PUT')
        <div class="row g-4">
            <div class="col-lg-8">

                {{-- Order info --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">{{ $order->order_number }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Pengiriman</label>
                            <textarea name="shipping_address" rows="3" class="form-control">{{ old('shipping_address', $order->shipping_address) }}</textarea>
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="notes" rows="2" class="form-control">{{ old('notes', $order->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Read-only items --}}
                <div class="card">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">Item Pesanan <span class="text-muted fs-12 fw-normal">(tidak dapat
                                diubah)</span></h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            <p class="fw-semibold mb-0 fs-13">{{ $item->product_name }}</p>
                                            @if ($item->product_sku)
                                                <p class="text-muted fs-11 mb-0">{{ $item->product_sku }}</p>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end fw-semibold">Rp
                                            {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2" class="text-end fw-bold">Total</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">Status & Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                @foreach (\App\Models\Order::statusList() as $key => $s)
                                    <option value="{{ $key }}"
                                        {{ old('status', $order->status) === $key ? 'selected' : '' }}>
                                        {{ $s['label'] }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Pembayaran</label>
                            <select name="payment_status"
                                class="form-select @error('payment_status') is-invalid @enderror">
                                @foreach (\App\Models\Order::paymentStatusList() as $key => $s)
                                    <option value="{{ $key }}"
                                        {{ old('payment_status', $order->payment_status) === $key ? 'selected' : '' }}>
                                        {{ $s['label'] }}</option>
                                @endforeach
                            </select>
                            @error('payment_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select">
                                <option value="">-- Pilih --</option>
                                @foreach (['Transfer Bank', 'QRIS', 'COD', 'Virtual Account', 'E-Wallet'] as $m)
                                    <option value="{{ $m }}"
                                        {{ old('payment_method', $order->payment_method) === $m ? 'selected' : '' }}>
                                        {{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="ti ti-device-floppy me-1"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</x-layouts.app>
