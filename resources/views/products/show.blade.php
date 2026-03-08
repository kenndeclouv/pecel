<x-layouts.app title="{{ $product->name }}">

    <x-slot:actions>
        <div class="d-flex gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                <i class="ti ti-arrow-left me-1"></i> Daftar Produk
            </a>
            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                <i class="ti ti-pencil me-1"></i> Edit
            </a>
        </div>
    </x-slot:actions>

    <div class="row g-3">

        {{-- ─── LEFT: Media ─────────────────────────────────────────────────── --}}
        <div class="col-lg-5">
            {{-- Thumbnail --}}
            <div class="card mb-3">
                <div class="card-body p-2">
                    @if ($product->thumbnail_url)
                        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}"
                            class="img-fluid rounded w-100" style="max-height: 360px; object-fit: contain;">
                    @else
                        <div class="rounded bg-light d-flex align-items-center justify-content-center"
                            style="height: 280px;">
                            <div class="text-center text-muted">
                                <i class="ti ti-photo fs-40 d-block"></i>
                                <p class="mb-0">Belum ada foto</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Gallery strip --}}
            @if ($product->image_urls)
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($product->image_urls as $url)
                        <img src="{{ $url }}" alt="" class="rounded"
                            style="width: 64px; height: 64px; object-fit: cover; cursor: pointer;"
                            onclick="document.querySelector('.show-main-img').src = '{{ $url }}'">
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ─── RIGHT: Details ──────────────────────────────────────────────── --}}
        <div class="col-lg-7">

            {{-- Header --}}
            <div class="d-flex align-items-start gap-2 mb-2 flex-wrap">
                <span class="badge bg-secondary-subtle text-secondary">{{ $product->category->name ?? '—' }}</span>
                @php $statusMap = ['active'=>['Aktif','success'],'draft'=>['Draft','secondary'],'archived'=>['Arsip','warning']]; @endphp
                <span
                    class="badge bg-{{ $statusMap[$product->status][1] }}-subtle text-{{ $statusMap[$product->status][1] }}">
                    {{ $statusMap[$product->status][0] }}
                </span>
                @if ($product->is_featured)
                    <span class="badge bg-warning-subtle text-warning">
                        <i class="ti ti-star-filled me-1"></i>Unggulan
                    </span>
                @endif
            </div>

            <h2 class="fw-bold mb-1">{{ $product->name }}</h2>
            @if ($product->sku)
                <p class="text-muted fs-12 mb-2">SKU: <code>{{ $product->sku }}</code></p>
            @endif

            @if ($product->short_description)
                <p class="text-muted mb-3">{{ $product->short_description }}</p>
            @endif

            {{-- Pricing block --}}
            <div class="card bg-light border-0 mb-3">
                <div class="card-body py-3">
                    <div class="d-flex align-items-baseline gap-3 flex-wrap">
                        <span class="fw-bold fs-24">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        @if ($product->compare_at_price)
                            <span class="text-muted text-decoration-line-through">
                                Rp {{ number_format($product->compare_at_price, 0, ',', '.') }}
                            </span>
                            @if ($product->discount_percent)
                                <span class="badge bg-danger">-{{ $product->discount_percent }}%</span>
                            @endif
                        @endif
                    </div>
                    @if ($product->cost_price)
                        <div class="mt-2 fs-12 text-muted">
                            Modal: Rp {{ number_format($product->cost_price, 0, ',', '.') }}
                            @if ($product->margin_percent !== null)
                                · Margin: <span class="text-success fw-semibold">{{ $product->margin_percent }}%</span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Stock & Info --}}
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <div class="card border h-100">
                        <div class="card-body py-2 px-3">
                            <p class="text-muted fs-11 mb-1 text-uppercase fw-semibold">Stok</p>
                            @if ($product->stock === 0)
                                <span class="badge bg-danger-subtle text-danger fs-14">Habis</span>
                            @elseif ($product->is_low_stock)
                                <span class="fw-bold fs-18 text-warning">{{ $product->stock }}</span>
                                <span class="text-warning fs-11">⚠ Rendah</span>
                            @else
                                <span class="fw-bold fs-18 text-success">{{ $product->stock }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border h-100">
                        <div class="card-body py-2 px-3">
                            <p class="text-muted fs-11 mb-1 text-uppercase fw-semibold">Batas Stok Rendah</p>
                            <span class="fw-bold fs-18">{{ $product->low_stock_threshold }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Dimensions --}}
            @if ($product->weight || $product->length || $product->width || $product->height)
                <div class="card border mb-3">
                    <div class="card-body py-2 px-3">
                        <p class="text-muted fs-11 mb-2 text-uppercase fw-semibold">
                            <i class="ti ti-ruler me-1"></i>Berat & Dimensi
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            @if ($product->weight)
                                <div><span class="text-muted fs-11">Berat</span><br><span
                                        class="fw-semibold">{{ $product->weight }}g</span></div>
                            @endif
                            @if ($product->length)
                                <div><span class="text-muted fs-11">Panjang</span><br><span
                                        class="fw-semibold">{{ $product->length }}cm</span></div>
                            @endif
                            @if ($product->width)
                                <div><span class="text-muted fs-11">Lebar</span><br><span
                                        class="fw-semibold">{{ $product->width }}cm</span></div>
                            @endif
                            @if ($product->height)
                                <div><span class="text-muted fs-11">Tinggi</span><br><span
                                        class="fw-semibold">{{ $product->height }}cm</span></div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- Timestamps --}}
            <p class="text-muted fs-11 mb-0">
                Dibuat: {{ $product->created_at->translatedFormat('d F Y, H:i') }} ·
                Diperbarui: {{ $product->updated_at->translatedFormat('d F Y, H:i') }}
            </p>
        </div>

        {{-- Full Description --}}
        @if ($product->description)
            <div class="col-12">
                <div class="card">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">Deskripsi Produk</h5>
                    </div>
                    <div class="card-body">
                        {!! $product->description !!}
                    </div>
                </div>
            </div>
        @endif

        {{-- SEO Meta --}}
        @if ($product->meta_title || $product->meta_description)
            <div class="col-12">
                <div class="card">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0"><i class="ti ti-seo me-1"></i>SEO</h5>
                    </div>
                    <div class="card-body">
                        @if ($product->meta_title)
                            <p class="mb-1"><span class="fw-semibold">Meta Title:</span> {{ $product->meta_title }}
                            </p>
                        @endif
                        @if ($product->meta_description)
                            <p class="mb-0"><span class="fw-semibold">Meta Desc:</span>
                                {{ $product->meta_description }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @endif

    </div>

</x-layouts.app>
