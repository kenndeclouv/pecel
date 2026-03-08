<x-layouts.app title="Buat Pesanan Baru">
    @slot('actions')
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i> Pesanan Saya
        </a>
    @endslot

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
                    'category' => $p->category->name ?? '',
                    'description' => $p->description ?? '',
                    'short_desc' => $p->short_description ?? '',
                    'thumbnail' => $p->thumbnail ? asset('storage/' . $p->thumbnail) : null,
                    'is_featured' => $p->is_featured,
                ],
            )
            ->values();

        $categories = $products->pluck('category.name')->unique()->filter()->sort()->values();
    @endphp

    <form id="order-form" method="POST" action="{{ route('orders.store') }}">
        @csrf

        <div class="row g-4">

            {{-- ──────────────────────────── LEFT COLUMN (Catalog + Checkout) ──── --}}
            <div class="col-xl-8">

                {{-- ── Wizard Steps Header ────────────────────────────────────── --}}
                <div class="card mb-4">
                    <div class="card-body py-3 px-4">
                        <div class="d-flex align-items-center gap-0 flex-wrap">
                            @foreach ([['Pilih Menu', 'ti-basket'], ['Pengiriman', 'ti-map-pin'], ['Pembayaran', 'ti-credit-card']] as $si => [$sl, $sicon])
                                <div class="d-flex align-items-center gap-2 flex-grow-1 {{ $si < 2 ? 'me-2' : '' }}"
                                    id="step-tab-{{ $si + 1 }}">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center step-circle"
                                        id="step-circle-{{ $si + 1 }}"
                                        style="width:34px;height:34px;flex-shrink:0;font-weight:700;font-size:14px;border:2px solid var(--bs-border-color);color:var(--bs-secondary);transition:.2s;">
                                        <i class="ti {{ $sicon }} fs-15"></i>
                                    </div>
                                    <span class="fw-semibold fs-13 d-none d-sm-inline step-label"
                                        id="step-label-{{ $si + 1 }}"
                                        style="color:var(--bs-secondary);transition:.2s;">{{ $sl }}</span>
                                    @if ($si < 2)
                                        <div class="flex-grow-1 mx-2"
                                            style="height:2px;background:var(--bs-border-color);border-radius:2px;min-width:20px;"
                                            id="step-connector-{{ $si + 1 }}"></div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- ══ STEP 1: Product Catalog ══════════════════════════════════ --}}
                <div id="step-1">
                    {{-- Search + Filter category --}}
                    <div class="d-flex gap-2 mb-3 flex-wrap">
                        <div class="flex-grow-1 input-group">
                            <span class="input-group-text"><i class="ti ti-search fs-14"></i></span>
                            <input type="text" id="catalog-search" class="form-control" placeholder="Cari menu…">
                        </div>
                        <select id="catalog-cat" class="form-select" style="max-width:180px;">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Product grid --}}
                    <div class="row g-3" id="catalog-grid">
                        @foreach ($products as $product)
                            @php
                                $emoji = match (true) {
                                    str_contains($product->name, 'Paket A') => '🍱',
                                    str_contains($product->name, 'Paket B') => '🍛',
                                    str_contains($product->name, 'Paket C') => '🍗',
                                    str_contains($product->name, 'Paket D') => '👨‍👩‍👧‍👦',
                                    str_contains($product->name, 'Lele') => '🐟',
                                    str_contains($product->name, 'Ayam') => '🍗',
                                    str_contains($product->name, 'Tempe') => '🟤',
                                    str_contains($product->name, 'Tahu') => '🟡',
                                    str_contains($product->name, 'Perkedel') => '🥔',
                                    str_contains($product->name, 'Rempeyek') => '🫙',
                                    str_contains($product->name, 'Es Teh') => '🧋',
                                    str_contains($product->name, 'Jeruk') => '🍊',
                                    str_contains($product->name, 'Jahe') => '🫚',
                                    str_contains($product->name, 'Bumbu') => '🥜',
                                    str_contains($product->name, 'Sambal') => '🌶️',
                                    str_contains($product->name, 'Klepon') => '🫧',
                                    str_contains($product->name, 'Onde') => '⚪',
                                    str_contains($product->name, 'Hampers') => '🎁',
                                    str_contains($product->name, 'Frozen') => '❄️',
                                    default => '🍽️',
                                };
                                $outOfStock = $product->stock <= 0;
                            @endphp
                            <div class="col-sm-6 col-lg-4 catalog-item" data-name="{{ strtolower($product->name) }}"
                                data-cat="{{ $product->category->name ?? '' }}">
                                <div class="card h-100 {{ $outOfStock ? 'opacity-60' : '' }}"
                                    style="border:2px solid var(--bs-border-color);border-radius:12px;overflow:hidden;transition:.15s;">
                                    {{-- Product visual: image if available, emoji fallback --}}
                                    <div style="height:120px;position:relative;overflow:hidden;">
                                        @if ($product->thumbnail)
                                            <img src="{{ asset('storage/' . $product->thumbnail) }}"
                                                alt="{{ $product->name }}"
                                                style="width:100%;height:100%;object-fit:cover;display:block;">
                                        @else
                                            <div
                                                style="height:100%;background:linear-gradient(135deg,rgba(74,157,95,.1) 0%,rgba(245,166,35,.06) 100%);display:flex;align-items:center;justify-content:center;font-size:48px;">
                                                {{ $emoji }}
                                            </div>
                                        @endif
                                        @if ($product->is_featured)
                                            <span class="position-absolute badge bg-warning text-dark fs-10"
                                                style="top:8px;right:8px;">⭐ Favorit</span>
                                        @endif
                                        @if ($outOfStock)
                                            <span class="position-absolute badge bg-danger fs-10"
                                                style="top:8px;left:8px;">Habis</span>
                                        @endif
                                    </div>
                                    <div class="card-body p-3 d-flex flex-column">
                                        <p class="badge bg-secondary-subtle text-secondary fs-10 mb-1 align-self-start">
                                            {{ $product->category->name ?? '' }}</p>
                                        <h6 class="fw-bold mb-1 fs-14">{{ $product->name }}</h6>
                                        <p class="text-muted fs-11 mb-2 flex-grow-1"
                                            style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                            {{ $product->short_description }}
                                        </p>
                                        <div class="d-flex align-items-center justify-content-between mt-auto">
                                            <div>
                                                <span class="fw-black fs-15" style="color:var(--bs-primary)">Rp
                                                    {{ number_format($product->price, 0, ',', '.') }}</span>
                                                <p class="text-muted fs-10 mb-0">Stok: {{ $product->stock }}</p>
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-secondary px-2"
                                                    onclick="openDetail({{ $product->id }})" title="Lihat Detail"
                                                    {{ $outOfStock ? 'disabled' : '' }}>
                                                    <i class="ti ti-info-circle fs-14"></i>
                                                </button>
                                                <button type="button"
                                                    class="btn btn-sm btn-primary px-2 add-to-cart-btn"
                                                    data-id="{{ $product->id }}" title="Tambah ke Keranjang"
                                                    {{ $outOfStock ? 'disabled' : '' }}>
                                                    <i class="ti ti-plus fs-14"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- No results state --}}
                    <div id="catalog-empty" class="text-center py-5 d-none">
                        <i class="ti ti-search-off fs-42 d-block mb-2" style="color:rgba(var(--bs-primary-rgb),.2)"></i>
                        <p class="text-muted">Tidak ada menu yang cocok</p>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" id="go-step-2" class="btn btn-primary px-5" disabled>
                            Lanjut ke Pengiriman <i class="ti ti-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>

                {{-- ══ STEP 2: Shipping ════════════════════════════════════════ --}}
                <div id="step-2" class="d-none">
                    <div class="card mb-3">
                        <div class="card-header border-bottom border-dashed py-3">
                            <h5 class="header-title mb-0"><i class="ti ti-map-pin me-2 text-primary"></i>Alamat &
                                Catatan</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Alamat Pengiriman</label>
                                <textarea name="shipping_address" rows="3" class="form-control"
                                    placeholder="Masukkan alamat lengkap (jalan, RT/RW, kelurahan, kota, kode pos)…">{{ old('shipping_address') }}</textarea>
                            </div>
                            <div>
                                <label class="form-label fw-semibold">Catatan untuk Penjual <span
                                        class="text-muted fw-normal">(opsional)</span></label>
                                <textarea name="notes" rows="2" class="form-control" placeholder="Contoh: tidak pedas, kemasan ekstra, dll…">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <button type="button" id="back-step-1" class="btn btn-outline-secondary px-4">
                            <i class="ti ti-arrow-left me-1"></i> Kembali
                        </button>
                        <button type="button" id="go-step-3" class="btn btn-primary px-5">
                            Lanjut ke Pembayaran <i class="ti ti-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>

                {{-- ══ STEP 3: Payment ════════════════════════════════════════ --}}
                <div id="step-3" class="d-none">
                    <div class="card mb-3">
                        <div class="card-header border-bottom border-dashed py-3">
                            <h5 class="header-title mb-0"><i class="ti ti-credit-card me-2 text-primary"></i>Metode
                                Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                @foreach ([['Transfer Bank', 'ti-building-bank', 'primary'], ['QRIS', 'ti-qrcode', 'success'], ['COD', 'ti-cash', 'warning'], ['Virtual Account', 'ti-credit-card', 'info'], ['E-Wallet', 'ti-wallet', 'secondary']] as [$val, $icon, $col])
                                    <div class="col-sm-4 col-6">
                                        <label class="w-100 payment-card-wrap" style="cursor:pointer;">
                                            <input type="radio" name="payment_method" value="{{ $val }}"
                                                class="d-none pay-radio"
                                                {{ old('payment_method', 'Transfer Bank') === $val ? 'checked' : '' }}>
                                            <div class="card mb-0 pay-label"
                                                style="border:2px solid var(--bs-border-color);transition:.15s;">
                                                <div class="card-body py-3 d-flex align-items-center gap-2">
                                                    <i
                                                        class="ti {{ $icon }} fs-22 text-{{ $col }}"></i>
                                                    <span class="fw-semibold fs-13">{{ $val }}</span>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <button type="button" id="back-step-2" class="btn btn-outline-secondary px-4">
                            <i class="ti ti-arrow-left me-1"></i> Kembali
                        </button>
                        <button type="submit" id="submit-btn" class="btn btn-primary btn-lg px-5">
                            <i class="ti ti-shopping-bag-check me-1"></i> Buat Pesanan
                        </button>
                    </div>
                </div>
            </div>

            {{-- ──────────────────────────── RIGHT COLUMN (Cart) ──────────────── --}}
            <div class="col-xl-4">
                <div style="position:sticky;top:110px;">
                    <div class="card" style="border:2px solid var(--bs-border-color);border-radius:12px;">
                        <div
                            class="card-header border-bottom border-dashed py-3 d-flex align-items-center justify-content-between">
                            <h5 class="header-title mb-0"><i
                                    class="ti ti-shopping-cart me-2 text-primary"></i>Keranjang</h5>
                            <span class="badge bg-primary rounded-pill" id="cart-count-badge">0</span>
                        </div>
                        <div class="card-body p-0">
                            {{-- Empty state --}}
                            <div id="cart-empty" class="text-center py-4 px-3">
                                <i class="ti ti-basket-off fs-36 d-block mb-2"
                                    style="color:rgba(var(--bs-primary-rgb),.2)"></i>
                                <p class="text-muted fs-13 mb-0">Belum ada menu dipilih.<br>Klik <strong>+</strong>
                                    pada kartu menu.</p>
                            </div>
                            {{-- Cart items --}}
                            <div id="cart-items" class="px-3 pt-2 pb-1"></div>
                        </div>
                        <div class="card-footer border-top border-dashed py-3" id="cart-footer"
                            style="display:none!important;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted fs-12" id="cart-item-summary">0 produk</span>
                                <span class="fw-black fs-18" style="color:var(--bs-primary)" id="cart-total-lbl">Rp
                                    0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /row -->
    </form>

    {{-- ─── Detail Modal ──────────────────────────────────────────────────── --}}
    <div class="modal fade" id="productDetailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content"
                style="border:2px solid var(--bs-border-color);border-radius:16px;overflow:hidden;">
                <div id="modal-top"
                    style="height:140px;display:flex;align-items:center;justify-content:center;font-size:64px;background:linear-gradient(135deg,rgba(74,157,95,.12),rgba(245,166,35,.08));position:relative;">
                    <span id="modal-emoji">🍽️</span>
                </div>
                <div class="modal-body p-4">
                    <span class="badge bg-secondary-subtle text-secondary fs-11 mb-2" id="modal-category"></span>
                    <h5 class="fw-bold mb-1" id="modal-name"></h5>
                    <p class="text-muted fs-13 mb-3" id="modal-desc" style="line-height:1.6;"></p>
                    <div class="d-flex align-items-center justify-content-between border-top pt-3">
                        <div>
                            <span class="fw-black fs-20" style="color:var(--bs-primary)" id="modal-price"></span>
                            <p class="text-muted fs-11 mb-0">Stok: <span id="modal-stock"></span></p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm" style="width:110px;">
                                <button type="button" class="btn btn-outline-secondary" id="modal-dec">−</button>
                                <input type="number" id="modal-qty" class="form-control text-center" value="1"
                                    min="1">
                                <button type="button" class="btn btn-outline-secondary" id="modal-inc">+</button>
                            </div>
                            <button type="button" class="btn btn-primary" id="modal-add-btn">
                                <i class="ti ti-plus me-1"></i> Tambah
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-dashed py-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary"
                        data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .catalog-item .card:hover {
            transform: translateY(-3px);
            box-shadow: 4px 4px 0 var(--bs-primary);
        }

        .opacity-60 {
            opacity: .6;
        }

        .cart-row {
            border-bottom: 1px dashed var(--bs-border-color);
            padding: 10px 0;
        }

        .cart-row:last-child {
            border-bottom: none;
        }

        .step-circle.active {
            background: var(--bs-primary) !important;
            border-color: var(--bs-primary) !important;
            color: #fff !important;
        }

        .pay-selected {
            border-color: var(--bs-success) !important;
            background: rgba(var(--bs-success-rgb), .06) !important;
            box-shadow: 3px 3px 0 rgba(var(--bs-success-rgb), .25) !important;
        }

        .pay-selected .pay-check {
            display: inline-flex !important;
        }

        .step-label.active {
            color: var(--bs-primary) !important;
        }

        #step-1,
        #step-2,
        #step-3 {
            transition: opacity .2s;
        }
    </style>

    @push('scripts')
        <script>
            const PRODUCTS = @json($productData);

            // ── State ─────────────────────────────────────────────────────────────────
            const CART_KEY = 'pecel_order_cart';
            let cart = {}; // { productId: qty }
            let itemIndex = 0;
            let currentStep = 1;
            let modalProductId = null;

            // ── LocalStorage helpers ───────────────────────────────────────────────────
            function saveCart() {
                try {
                    localStorage.setItem(CART_KEY, JSON.stringify(cart));
                } catch (e) {}
            }

            function loadCart() {
                try {
                    const raw = localStorage.getItem(CART_KEY);
                    if (!raw) return;
                    const saved = JSON.parse(raw);
                    // Only keep valid products with sufficient stock
                    Object.entries(saved).forEach(([pid, qty]) => {
                        const id = parseInt(pid);
                        const p = PRODUCTS.find(x => x.id === id);
                        if (p && p.stock > 0) cart[id] = Math.min(qty, p.stock);
                    });
                } catch (e) {}
            }

            function clearCart() {
                try {
                    localStorage.removeItem(CART_KEY);
                } catch (e) {}
            }

            function fmt(n) {
                return 'Rp ' + Number(n).toLocaleString('id-ID');
            }

            // ── Cart ──────────────────────────────────────────────────────────────────
            function renderCart() {
                saveCart();
                const ids = Object.keys(cart).map(Number).filter(id => cart[id] > 0);
                const emptyEl = document.getElementById('cart-empty');
                const itemsEl = document.getElementById('cart-items');
                const footerEl = document.getElementById('cart-footer');
                const badge = document.getElementById('cart-count-badge');

                emptyEl.classList.toggle('d-none', ids.length > 0);
                footerEl.style.display = ids.length ? '' : 'none!important';
                badge.textContent = ids.length;

                // Remove hidden inputs from form
                document.querySelectorAll('.cart-hidden').forEach(e => e.remove());

                let html = '';
                let total = 0;
                let totalQty = 0;

                ids.forEach((pid, idx) => {
                    const p = PRODUCTS.find(x => x.id === pid);
                    if (!p) return;
                    const qty = cart[pid];
                    const sub = p.price * qty;
                    total += sub;
                    totalQty += qty;

                    html += `<div class="cart-row" id="cart-row-${pid}">
                <div class="d-flex align-items-start gap-2">
                    <span style="font-size:22px;flex-shrink:0;">${cartEmoji(p.name)}</span>
                    <div class="flex-grow-1 min-w-0">
                        <p class="fw-semibold fs-12 mb-0 text-truncate" style="max-width:140px;">${p.name}</p>
                        <p class="text-muted fs-11 mb-1">${fmt(p.price)}</p>
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-xs btn-outline-secondary px-2 py-0" onclick="qtyChange(${pid},-1)">−</button>
                            <span class="fw-semibold fs-13 px-1">${qty}</span>
                            <button type="button" class="btn btn-xs btn-outline-secondary px-2 py-0" onclick="qtyChange(${pid},+1)">+</button>
                        </div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <p class="fw-bold fs-13 mb-0" style="color:var(--bs-primary)">${fmt(sub)}</p>
                        <button type="button" class="btn btn-xs btn-outline-danger px-2 py-0 mt-1" onclick="removeItem(${pid})">
                            <i class="ti ti-x fs-11"></i>
                        </button>
                    </div>
                </div>
            </div>`;

                    // Hidden inputs for form submit
                    const form = document.getElementById('order-form');
                    ['product_id', 'quantity'].forEach(field => {
                        const inp = document.createElement('input');
                        inp.type = 'hidden';
                        inp.className = 'cart-hidden';
                        inp.name = `items[${idx}][${field}]`;
                        inp.value = field === 'product_id' ? pid : qty;
                        form.appendChild(inp);
                    });
                });

                itemsEl.innerHTML = html;
                document.getElementById('cart-total-lbl').textContent = fmt(total);
                document.getElementById('cart-item-summary').textContent = totalQty + ' item · ' + ids.length + ' produk';
                document.getElementById('go-step-2').disabled = ids.length === 0;
            }

            function qtyChange(pid, delta) {
                cart[pid] = Math.max(0, (cart[pid] || 0) + delta);
                const p = PRODUCTS.find(x => x.id === pid);
                if (p && cart[pid] > p.stock) cart[pid] = p.stock;
                if (cart[pid] === 0) delete cart[pid];
                renderCart();
            }

            function removeItem(pid) {
                delete cart[pid];
                renderCart();
            }

            function addToCart(pid, qty) {
                const p = PRODUCTS.find(x => x.id === pid);
                if (!p) return;
                cart[pid] = Math.min((cart[pid] || 0) + qty, p.stock);
                renderCart();
            }

            function cartEmoji(name) {
                const map = [
                    ['Paket A', '🍱'],
                    ['Paket B', '🍛'],
                    ['Paket C', '🍗'],
                    ['Paket D', '👨‍👩‍👧'],
                    ['Lele', '🐟'],
                    ['Ayam', '🍗'],
                    ['Tempe', '🟤'],
                    ['Tahu', '🟡'],
                    ['Perkedel', '🥔'],
                    ['Rempeyek', '🫙'],
                    ['Es Teh', '🧋'],
                    ['Jeruk', '🍊'],
                    ['Jahe', '🫚'],
                    ['Bumbu', '🥜'],
                    ['Sambal', '🌶️'],
                    ['Klepon', '🫧'],
                    ['Onde', '⚪'],
                    ['Hampers', '🎁'],
                    ['Frozen', '❄️'],
                ];
                for (const [k, e] of map)
                    if (name.includes(k)) return e;
                return '🍽️';
            }

            // ── Add-to-cart buttons ───────────────────────────────────────────────────
            document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    addToCart(parseInt(btn.dataset.id), 1);
                    btn.innerHTML = '<i class="ti ti-check fs-14"></i>';
                    btn.classList.add('btn-success');
                    btn.classList.remove('btn-primary');
                    setTimeout(() => {
                        btn.innerHTML = '<i class="ti ti-plus fs-14"></i>';
                        btn.classList.remove('btn-success');
                        btn.classList.add('btn-primary');
                    }, 900);
                });
            });

            // ── Catalog filter ────────────────────────────────────────────────────────
            function filterCatalog() {
                const q = document.getElementById('catalog-search').value.toLowerCase();
                const cat = document.getElementById('catalog-cat').value;
                let visible = 0;
                document.querySelectorAll('.catalog-item').forEach(item => {
                    const nameMatch = item.dataset.name.includes(q);
                    const catMatch = !cat || item.dataset.cat === cat;
                    const show = nameMatch && catMatch;
                    item.style.display = show ? '' : 'none';
                    if (show) visible++;
                });
                document.getElementById('catalog-empty').classList.toggle('d-none', visible > 0);
            }
            document.getElementById('catalog-search').addEventListener('input', filterCatalog);
            document.getElementById('catalog-cat').addEventListener('change', filterCatalog);

            // ── Detail modal ─────────────────────────────────────────────────────────
            function openDetail(pid) {
                const p = PRODUCTS.find(x => x.id === pid);
                if (!p) return;
                modalProductId = pid;
                document.getElementById('modal-emoji').textContent = cartEmoji(p.name);
                document.getElementById('modal-category').textContent = p.category;
                document.getElementById('modal-name').textContent = p.name;
                document.getElementById('modal-desc').textContent = p.description || p.short_desc || 'Tidak ada deskripsi.';
                document.getElementById('modal-price').textContent = fmt(p.price);
                document.getElementById('modal-stock').textContent = p.stock;
                document.getElementById('modal-qty').value = 1;
                document.getElementById('modal-qty').max = p.stock;
                new bootstrap.Modal(document.getElementById('productDetailModal')).show();
            }

            document.getElementById('modal-dec').addEventListener('click', () => {
                const inp = document.getElementById('modal-qty');
                if (inp.value > 1) inp.value--;
            });
            document.getElementById('modal-inc').addEventListener('click', () => {
                const inp = document.getElementById('modal-qty');
                const p = PRODUCTS.find(x => x.id === modalProductId);
                if (!p || parseInt(inp.value) < p.stock) inp.value = parseInt(inp.value) + 1;
            });
            document.getElementById('modal-add-btn').addEventListener('click', () => {
                const qty = parseInt(document.getElementById('modal-qty').value) || 1;
                addToCart(modalProductId, qty);
                bootstrap.Modal.getInstance(document.getElementById('productDetailModal')).hide();
            });

            // ── Wizard navigation ─────────────────────────────────────────────────────
            function goStep(n) {
                [1, 2, 3].forEach(s => {
                    document.getElementById('step-' + s).classList.toggle('d-none', s !== n);
                    const circle = document.getElementById('step-circle-' + s);
                    const label = document.getElementById('step-label-' + s);
                    if (s < n) {
                        circle.style.background = 'var(--bs-success)';
                        circle.style.borderColor = 'var(--bs-success)';
                        circle.style.color = '#fff';
                        circle.innerHTML = '<i class="ti ti-check fs-13"></i>';
                    } else if (s === n) {
                        circle.style.background = 'var(--bs-primary)';
                        circle.style.borderColor = 'var(--bs-primary)';
                        circle.style.color = '#fff';
                    } else {
                        circle.style.background = '';
                        circle.style.borderColor = 'var(--bs-border-color)';
                        circle.style.color = 'var(--bs-secondary)';
                    }
                    label && label.classList.toggle('active', s === n);
                });
                // connectors
                const c1 = document.getElementById('step-connector-1');
                const c2 = document.getElementById('step-connector-2');
                if (c1) c1.style.background = n >= 2 ? 'var(--bs-success)' : 'var(--bs-border-color)';
                if (c2) c2.style.background = n >= 3 ? 'var(--bs-success)' : 'var(--bs-border-color)';
                currentStep = n;
                if (n === 3) highlightPayment();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            document.getElementById('go-step-2').addEventListener('click', () => goStep(2));
            document.getElementById('back-step-1').addEventListener('click', () => goStep(1));
            document.getElementById('go-step-3').addEventListener('click', () => goStep(3));
            document.getElementById('back-step-2').addEventListener('click', () => goStep(2));

            // ── Payment card highlight ────────────────────────────────────────────────
            function highlightPayment() {
                document.querySelectorAll('.pay-radio').forEach(r => {
                    const lbl = r.closest('.payment-card-wrap').querySelector('.pay-label');
                    lbl.classList.toggle('pay-selected', r.checked);
                });
            }

            document.querySelectorAll('.pay-radio').forEach(r => {
                r.addEventListener('change', highlightPayment);
            });

            highlightPayment(); // apply on load

            // Clear cart on successful form submit
            document.getElementById('order-form').addEventListener('submit', () => clearCart());

            // Init — restore cart from localStorage
            loadCart();
            goStep(1);
            renderCart();
        </script>
    @endpush

</x-layouts.app>
