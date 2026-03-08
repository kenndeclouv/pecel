<x-layouts.app title="Edit Produk">
    <x-slot:actions>
        <a href="{{ route('products.show', $product) }}" class="btn btn-secondary">
            <i class="ti ti-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>

    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">

            {{-- ─── LEFT COLUMN ─────────────────────────────────────── --}}
            <div class="col-lg-8">

                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">Informasi Dasar</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                                class="form-control @error('name') is-invalid @enderror" autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Slug</label>
                                <input type="text" name="slug" value="{{ old('slug', $product->slug) }}"
                                    class="form-control @error('slug') is-invalid @enderror">
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">SKU</label>
                                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                                    class="form-control @error('sku') is-invalid @enderror">
                                @error('sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="form-label fw-semibold">Deskripsi Singkat</label>
                            <textarea name="short_description" rows="2" class="form-control" maxlength="500">{{ old('short_description', $product->short_description) }}</textarea>
                        </div>
                        <div class="mt-3">
                            <label class="form-label fw-semibold">Deskripsi Lengkap</label>
                            <textarea name="description" rows="6" class="form-control">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0"><i class="ti ti-currency-dollar me-1"></i>Harga</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Harga Jual <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="price" value="{{ old('price', $product->price) }}"
                                        min="0" step="any" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Harga Coret</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="compare_at_price"
                                        value="{{ old('compare_at_price', $product->compare_at_price) }}"
                                        min="0" step="any" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Harga Modal</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="cost_price"
                                        value="{{ old('cost_price', $product->cost_price) }}" min="0"
                                        step="any" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0"><i class="ti ti-box me-1"></i>Inventori</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                                    min="0" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Batas Stok Rendah</label>
                                <input type="number" name="low_stock_threshold"
                                    value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}"
                                    min="0" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0"><i class="ti ti-truck-delivery me-1"></i>Berat & Dimensi</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold">Berat (g)</label>
                                <input type="number" name="weight" value="{{ old('weight', $product->weight) }}"
                                    min="0" step="any" class="form-control">
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold">Panjang (cm)</label>
                                <input type="number" name="length" value="{{ old('length', $product->length) }}"
                                    min="0" step="any" class="form-control">
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold">Lebar (cm)</label>
                                <input type="number" name="width" value="{{ old('width', $product->width) }}"
                                    min="0" step="any" class="form-control">
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold">Tinggi (cm)</label>
                                <input type="number" name="height" value="{{ old('height', $product->height) }}"
                                    min="0" step="any" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0"><i class="ti ti-seo me-1"></i>SEO</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Meta Title</label>
                            <input type="text" name="meta_title"
                                value="{{ old('meta_title', $product->meta_title) }}" class="form-control"
                                maxlength="255">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Meta Description</label>
                            <textarea name="meta_description" rows="2" class="form-control" maxlength="500">{{ old('meta_description', $product->meta_description) }}</textarea>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ─── RIGHT COLUMN ────────────────────────────────────── --}}
            <div class="col-lg-4">

                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">Pengaturan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select">
                                @foreach (['draft' => 'Draft', 'active' => 'Aktif', 'archived' => 'Arsip'] as $val => $label)
                                    <option value="{{ $val }}"
                                        {{ old('status', $product->status) === $val ? 'selected' : '' }}>
                                        {{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">— Pilih Kategori —</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured"
                                value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_featured">
                                <i class="ti ti-star me-1 text-warning"></i>Produk Unggulan
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Thumbnail --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">Foto Utama</h5>
                    </div>
                    <div class="card-body">
                        @if ($product->thumbnail_url)
                            <img id="thumb-preview" src="{{ $product->thumbnail_url }}" alt="thumbnail"
                                class="img-fluid rounded mb-2" style="max-height:160px;object-fit:cover;width:100%">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="remove_thumbnail"
                                    id="remove_thumb" value="1">
                                <label class="form-check-label text-danger fs-12" for="remove_thumb">Hapus foto
                                    utama</label>
                            </div>
                        @else
                            <div id="thumb-preview-wrap" style="display:none" class="mb-2">
                                <img id="thumb-preview" src="" class="img-fluid rounded"
                                    style="max-height:160px;object-fit:cover;width:100%">
                            </div>
                        @endif
                        <input type="file" name="thumbnail" accept="image/*" class="form-control"
                            onchange="previewThumb(this)">
                        <div class="form-text">Ganti dengan foto baru (JPG, PNG, WebP. Maks 3MB)</div>
                    </div>
                </div>

                {{-- Gallery --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">Galeri Foto</h5>
                    </div>
                    <div class="card-body">
                        @if ($product->image_urls)
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                @foreach ($product->image_urls as $index => $url)
                                    <div class="position-relative">
                                        <img src="{{ $url }}" class="rounded"
                                            style="width:56px;height:56px;object-fit:cover;">
                                        <div class="form-check position-absolute" style="top:-3px;right:-3px">
                                            <input class="form-check-input" type="checkbox" name="remove_images[]"
                                                value="{{ $product->images[$index] }}" title="Hapus foto ini"
                                                style="width:14px;height:14px;">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-muted fs-11">Centang untuk hapus foto. Tambah foto baru di bawah.</p>
                        @endif
                        <input type="file" name="gallery[]" accept="image/*" multiple class="form-control"
                            onchange="previewGallery(this)">
                        <div id="gallery-preview" class="mt-2 d-flex flex-wrap gap-1"></div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i> Update Produk
                    </button>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-light">Batal</a>
                </div>

            </div>
        </div>
    </form>

    <script>
        function previewThumb(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    const el = document.getElementById('thumb-preview');
                    if (el) el.src = e.target.result;
                    const wrap = document.getElementById('thumb-preview-wrap');
                    if (wrap) wrap.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewGallery(input) {
            const container = document.getElementById('gallery-preview');
            container.innerHTML = '';
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.cssText = 'width:56px;height:56px;object-fit:cover;border-radius:4px;';
                    container.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
</x-layouts.app>
