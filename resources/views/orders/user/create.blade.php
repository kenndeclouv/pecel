<x-layouts.app title="Buat Pesanan Baru">
    @slot('actions')
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i> Pesanan Saya
        </a>
    @endslot

    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">

            {{-- Intro banner --}}
            <div class="card mb-4"
                style="background: linear-gradient(135deg, var(--bs-primary) 0%, #1a6b3a 100%); border: none; color: #fff;">
                <div class="card-body p-4 d-flex align-items-center gap-4">
                    <div
                        style="width: 60px; height: 60px; border-radius: 50%; background: rgba(255,255,255,0.2); display:flex;align-items:center;justify-content:center; flex-shrink:0;">
                        <i class="ti ti-shopping-cart fs-28"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1">Buat Pesanan Baru</h4>
                        <p class="opacity-75 mb-0 fs-13">Pilih produk, isi jumlah, dan masukkan alamat pengiriman.
                            Pesanan akan langsung tercatat di sistem.</p>
                    </div>
                </div>
            </div>

            <form id="user-order-form" method="POST" action="{{ route('orders.store') }}">
                @csrf

                {{-- ─── Step 1: Pilih Produk --}}
                <div class="card mb-4">
                    <div
                        class="card-header border-bottom border-dashed d-flex align-items-center justify-content-between py-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:28px;height:28px;background:var(--bs-primary);color:#fff;font-size:13px;font-weight:700;flex-shrink:0">
                                1</div>
                            <h5 class="header-title mb-0">Pilih Produk</h5>
                        </div>
                        <button type="button" id="add-btn" class="btn btn-primary btn-sm">
                            <i class="ti ti-plus me-1"></i> Tambah
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="product-rows"></div>
                        <div id="empty-state" class="text-center py-4">
                            <i class="ti ti-basket-off fs-42 d-block mb-2"
                                style="color:rgba(var(--bs-primary-rgb),.2)"></i>
                            <p class="text-muted mb-2">Belum ada produk dipilih</p>
                            <button type="button" id="add-btn-2" class="btn btn-outline-primary btn-sm">
                                <i class="ti ti-plus me-1"></i> Tambah Produk Pertama
                            </button>
                        </div>

                        {{-- Total strip --}}
                        <div id="total-strip"
                            class="d-none mt-3 border-top pt-3 d-flex align-items-center justify-content-between">
                            <span class="text-muted fs-13">{{ 0 }} produk dipilih</span>
                            <div class="text-end">
                                <p class="text-muted fs-11 mb-0">Total Pesanan</p>
                                <p class="fw-black fs-20 mb-0" style="color:var(--bs-primary)" id="grand-total">Rp 0</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ─── Step 2: Pengiriman & Catatan --}}
                <div class="card mb-4">
                    <div class="card-header border-bottom border-dashed py-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:28px;height:28px;background:var(--bs-primary);color:#fff;font-size:13px;font-weight:700;flex-shrink:0">
                                2</div>
                            <h5 class="header-title mb-0">Alamat & Catatan</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Pengiriman</label>
                            <textarea name="shipping_address" rows="3" class="form-control"
                                placeholder="Masukkan alamat lengkap pengiriman (jalan, kota, kode pos)...">{{ old('shipping_address') }}</textarea>
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Catatan untuk Penjual <span
                                    class="text-muted fw-normal">(opsional)</span></label>
                            <textarea name="notes" rows="2" class="form-control"
                                placeholder="Contoh: tolong dibungkus rapi, warna preferensi, dll...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- ─── Step 3: Metode Pembayaran --}}
                <div class="card mb-4">
                    <div class="card-header border-bottom border-dashed py-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:28px;height:28px;background:var(--bs-primary);color:#fff;font-size:13px;font-weight:700;flex-shrink:0">
                                3</div>
                            <h5 class="header-title mb-0">Metode Pembayaran</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach ([['val' => 'Transfer Bank', 'icon' => 'ti-building-bank', 'color' => 'primary'], ['val' => 'QRIS', 'icon' => 'ti-qrcode', 'color' => 'success'], ['val' => 'COD', 'icon' => 'ti-cash', 'color' => 'warning'], ['val' => 'Virtual Account', 'icon' => 'ti-credit-card', 'color' => 'info'], ['val' => 'E-Wallet', 'icon' => 'ti-wallet', 'color' => 'secondary']] as $m)
                                <div class="col-sm-4 col-6">
                                    <label class="payment-card w-100" style="cursor:pointer">
                                        <input type="radio" name="payment_method" value="{{ $m['val'] }}"
                                            class="d-none payment-radio"
                                            {{ old('payment_method', 'Transfer Bank') === $m['val'] ? 'checked' : '' }}>
                                        <div class="card mb-0 payment-label"
                                            style="transition:.15s; border: 2px solid var(--bs-border-color);">
                                            <div class="card-body py-3 d-flex align-items-center gap-2">
                                                <i class="ti {{ $m['icon'] }} fs-20 text-{{ $m['color'] }}"></i>
                                                <span class="fw-semibold fs-13">{{ $m['val'] }}</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="d-flex gap-3 justify-content-end">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                    <button type="submit" id="submit-btn" class="btn btn-primary btn-lg px-5" disabled>
                        <i class="ti ti-shopping-bag-check me-1"></i> Buat Pesanan
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- Product data for JS --}}
    @php
        $productData = $products
            ->map(
                fn($p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'sku' => $p->sku,
                    'price' => (float) $p->price,
                    'stock' => $p->stock,
                    'thumbnail' => $p->thumbnail ? asset('storage/' . $p->thumbnail) : null,
                ],
            )
            ->values();
    @endphp

    <script>
        const PRODUCTS = @json($productData);
        let rowIdx = 0;

        function formatRp(n) {
            return 'Rp ' + Number(n).toLocaleString('id-ID');
        }

        function recalc() {
            const rows = document.querySelectorAll('.order-item-row');
            let total = 0,
                count = 0;
            rows.forEach(row => {
                const v = parseFloat(row.dataset.sub || 0);
                total += v;
                count += parseInt(row.querySelector('.qty-inp').value || 0);
            });

            document.getElementById('grand-total').textContent = formatRp(total);
            const strip = document.getElementById('total-strip');
            strip.classList.toggle('d-none', rows.length === 0);
            if (rows.length) {
                strip.querySelector('span').textContent = count + ' item dipilih';
            }
            document.getElementById('submit-btn').disabled = rows.length === 0;
        }

        function buildProductOptions(selectedId) {
            return PRODUCTS.map(p =>
                `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}"
                    ${p.id == selectedId ? 'selected' : ''}>${p.name} — ${formatRp(p.price)}</option>`
            ).join('');
        }

        function addRow(selectedId) {
            const i = rowIdx++;
            document.getElementById('empty-state').classList.add('d-none');

            const row = document.createElement('div');
            row.className = 'order-item-row border rounded-3 p-3 mb-3';
            row.dataset.sub = 0;
            row.innerHTML = `
                <div class="row g-2 align-items-center">
                    <div class="col-md-1 d-none d-md-flex justify-content-center">
                        <img class="product-thumb rounded-2" src="" style="width:42px;height:42px;object-fit:cover;display:none;border:1px solid var(--bs-border-color)">
                        <div class="product-thumb-placeholder rounded-2 d-flex align-items-center justify-content-center"
                            style="width:42px;height:42px;background:rgba(var(--bs-primary-rgb),.08)">
                            <i class="ti ti-package text-primary fs-20"></i>
                        </div>
                    </div>
                    <div class="col-md-5 col-8">
                        <select name="items[${i}][product_id]" class="form-select form-select-sm product-sel" required>
                            <option value="">── Pilih Produk ──</option>
                            ${buildProductOptions(selectedId)}
                        </select>
                        <p class="text-muted fs-11 mb-0 mt-1 stock-label"></p>
                    </div>
                    <div class="col-md-2 col-4">
                        <div class="input-group input-group-sm">
                            <button type="button" class="btn btn-outline-secondary qty-dec" tabindex="-1">−</button>
                            <input type="number" name="items[${i}][quantity]" value="1" min="1"
                                class="form-control text-center qty-inp" required>
                            <button type="button" class="btn btn-outline-secondary qty-inc" tabindex="-1">+</button>
                        </div>
                    </div>
                    <div class="col-md-3 text-end">
                        <p class="fw-bold fs-15 mb-0 subtotal-lbl text-primary">—</p>
                        <p class="text-muted fs-11 mb-0 unit-lbl"></p>
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger del-btn" title="Hapus">
                            <i class="ti ti-x fs-14"></i>
                        </button>
                    </div>
                </div>`;

            const sel = row.querySelector('.product-sel');
            const qtyIn = row.querySelector('.qty-inp');
            const decBtn = row.querySelector('.qty-dec');
            const incBtn = row.querySelector('.qty-inc');
            const subLbl = row.querySelector('.subtotal-lbl');
            const unitLbl = row.querySelector('.unit-lbl');
            const stockLbl = row.querySelector('.stock-label');
            const thumb = row.querySelector('.product-thumb');
            const tPlaceholder = row.querySelector('.product-thumb-placeholder');

            function update() {
                const opt = sel.options[sel.selectedIndex];
                const price = opt ? parseFloat(opt.dataset.price || 0) : 0;
                const stock = opt ? parseInt(opt.dataset.stock || 0) : 0;
                const qty = parseInt(qtyIn.value || 1);
                const sub = price * qty;
                row.dataset.sub = sub;

                subLbl.textContent = price ? formatRp(sub) : '—';
                unitLbl.textContent = price ? (qty + ' × ' + formatRp(price)) : '';
                stockLbl.textContent = stock ? 'Stok: ' + stock : '';

                // Update thumbnail
                const pid = parseInt(sel.value);
                const pdata = PRODUCTS.find(p => p.id === pid);
                if (pdata && pdata.thumbnail) {
                    thumb.src = pdata.thumbnail;
                    thumb.style.display = '';
                    tPlaceholder.style.display = 'none';
                } else {
                    thumb.style.display = 'none';
                    tPlaceholder.style.display = '';
                }

                // Max qty = stock
                if (stock) qtyIn.max = stock;
                recalc();
            }

            sel.addEventListener('change', update);
            qtyIn.addEventListener('input', update);
            decBtn.addEventListener('click', () => {
                if (qtyIn.value > 1) {
                    qtyIn.value--;
                    update();
                }
            });
            incBtn.addEventListener('click', () => {
                qtyIn.value++;
                update();
            });
            row.querySelector('.del-btn').addEventListener('click', () => {
                row.remove();
                recalc();
                if (!document.querySelectorAll('.order-item-row').length) {
                    document.getElementById('empty-state').classList.remove('d-none');
                }
            });

            document.getElementById('product-rows').appendChild(row);

            // Trigger update if pre-selected
            if (sel.value) update();
            else sel.focus();

            recalc();
        }

        document.getElementById('add-btn').addEventListener('click', () => addRow(null));
        document.getElementById('add-btn-2').addEventListener('click', () => addRow(null));

        // Payment card highlight
        document.querySelectorAll('.payment-radio').forEach(r => {
            const card = r.closest('.payment-card').querySelector('.payment-label');

            function highlight() {
                document.querySelectorAll('.payment-label').forEach(c => {
                    c.style.borderColor = 'var(--bs-border-color)';
                    c.style.background = '';
                });
                if (r.checked) {
                    card.style.borderColor = 'var(--bs-primary)';
                    card.style.background = 'rgba(var(--bs-primary-rgb),.04)';
                }
            }
            r.addEventListener('change', highlight);
            if (r.checked) highlight();
        });

        // Start with one empty row
        addRow(null);
    </script>

    <style>
        .order-item-row {
            transition: .15s;
        }

        .order-item-row:hover {
            background: rgba(var(--bs-primary-rgb), .02);
        }
    </style>
</x-layouts.app>
