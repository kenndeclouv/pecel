<x-layouts.app title="Buat Pesanan — Admin">
    @slot('actions')
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i> Kembali
        </a>
    @endslot

    <form id="order-form" method="POST" action="{{ route('orders.store') }}">
        @csrf
        <div class="row g-4">
            {{-- ─── Left --}}
            <div class="col-lg-8">

                {{-- Customer select --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed d-flex align-items-center gap-2">
                        <i class="ti ti-user text-primary fs-18"></i>
                        <h5 class="header-title mb-0">Pelanggan</h5>
                    </div>
                    <div class="card-body">
                        <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Product picker --}}
                <div class="card mb-3">
                    <div
                        class="card-header border-bottom border-dashed d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ti ti-package text-primary fs-18"></i>
                            <h5 class="header-title mb-0">Produk</h5>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-product-btn">
                            <i class="ti ti-plus me-1"></i> Tambah Produk
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="product-rows">
                            {{-- rows injected by JS --}}
                        </div>
                        <div id="no-products" class="text-center text-muted py-4">
                            <i class="ti ti-shopping-cart-off fs-36 d-block mb-2 opacity-25"></i>
                            Klik "Tambah Produk" untuk memilih produk
                        </div>
                        <div class="border-top pt-3 mt-2 d-flex justify-content-end d-none" id="total-row">
                            <span class="fw-bold fs-16">Total: <span class="text-primary ms-2" id="total-display">Rp
                                    0</span></span>
                        </div>
                    </div>
                </div>

                {{-- Notes + address --}}
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Pengiriman</label>
                            <textarea name="shipping_address" rows="3" class="form-control" placeholder="Alamat lengkap">{{ old('shipping_address') }}</textarea>
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="notes" rows="2" class="form-control" placeholder="Instruksi khusus...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ─── Right --}}
            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">Status Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                @foreach (\App\Models\Order::statusList() as $key => $s)
                                    <option value="{{ $key }}"
                                        {{ old('status', 'pending') === $key ? 'selected' : '' }}>{{ $s['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Pembayaran</label>
                            <select name="payment_status" class="form-select">
                                @foreach (\App\Models\Order::paymentStatusList() as $key => $s)
                                    <option value="{{ $key }}"
                                        {{ old('payment_status', 'unpaid') === $key ? 'selected' : '' }}>
                                        {{ $s['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select">
                                <option value="">-- Pilih --</option>
                                @foreach (['Transfer Bank', 'QRIS', 'COD', 'Virtual Account', 'E-Wallet'] as $m)
                                    <option value="{{ $m }}"
                                        {{ old('payment_method') === $m ? 'selected' : '' }}>{{ $m }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-lg">
                    <i class="ti ti-device-floppy me-1"></i> Buat Pesanan
                </button>
            </div>
        </div>
    </form>

    {{-- Product data for JS --}}
    @php
        $productData = $products
            ->map(
                fn($p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'sku' => $p->sku,
                    'price' => $p->price,
                    'stock' => $p->stock,
                ],
            )
            ->values();
    @endphp

    <script>
        const PRODUCTS = @json($productData);
        let rowIndex = 0;

        function formatRp(n) {
            return 'Rp ' + Number(n).toLocaleString('id-ID');
        }

        function recalcTotal() {
            let total = 0;
            document.querySelectorAll('.item-subtotal-val').forEach(el => {
                total += parseFloat(el.dataset.val || 0);
            });
            document.getElementById('total-display').textContent = formatRp(total);
            document.getElementById('total-row').classList.toggle('d-none', total === 0);
        }

        function addProductRow() {
            const i = rowIndex++;
            document.getElementById('no-products').classList.add('d-none');
            const row = document.createElement('div');
            row.className = 'row g-2 align-items-center mb-2 product-row';
            row.dataset.index = i;
            row.innerHTML = `
                <div class="col-md-5">
                    <select name="items[${i}][product_id]" class="form-select form-select-sm product-select" required>
                        <option value="">-- Pilih Produk --</option>
                        ${PRODUCTS.map(p => `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}">${p.name} — ${formatRp(p.price)}</option>`).join('')}
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="items[${i}][quantity]" class="form-control form-control-sm qty-input"
                        value="1" min="1" placeholder="Qty" required>
                </div>
                <div class="col-md-4">
                    <span class="item-subtotal-val fs-13 fw-semibold text-primary" data-val="0">—</span>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Hapus">
                        <i class="ti ti-x"></i>
                    </button>
                </div>`;

            const select = row.querySelector('.product-select');
            const qty = row.querySelector('.qty-input');
            const sub = row.querySelector('.item-subtotal-val');

            function updateSub() {
                const opt = select.options[select.selectedIndex];
                const price = opt ? parseFloat(opt.dataset.price || 0) : 0;
                const q = parseInt(qty.value || 1);
                const val = price * q;
                sub.textContent = formatRp(val);
                sub.dataset.val = val;
                recalcTotal();
            }

            select.addEventListener('change', updateSub);
            qty.addEventListener('input', updateSub);
            row.querySelector('.remove-row').addEventListener('click', () => {
                row.remove();
                recalcTotal();
                if (!document.querySelectorAll('.product-row').length) {
                    document.getElementById('no-products').classList.remove('d-none');
                }
            });

            document.getElementById('product-rows').appendChild(row);
        }

        document.getElementById('add-product-btn').addEventListener('click', addProductRow);

        // Start with one row
        addProductRow();
    </script>
</x-layouts.app>
