<x-layouts.app title="Tambah Produk">
    <x-slot:actions>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            <i class="ti ti-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">

            {{-- ─── LEFT COLUMN ─────────────────────────────────────── --}}
            <div class="col-lg-8">

                {{-- Basic Info --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">Informasi Dasar</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror" placeholder="Nama produk"
                                autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Slug</label>
                                <input type="text" name="slug" value="{{ old('slug') }}"
                                    class="form-control @error('slug') is-invalid @enderror"
                                    placeholder="Otomatis dari nama">
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">SKU</label>
                                <input type="text" name="sku" value="{{ old('sku') }}"
                                    class="form-control @error('sku') is-invalid @enderror"
                                    placeholder="Kode unik produk">
                                @error('sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="form-label fw-semibold">Deskripsi Singkat</label>
                            <textarea name="short_description" rows="2" class="form-control @error('short_description') is-invalid @enderror"
                                placeholder="Maks 500 karakter" maxlength="500">{{ old('short_description') }}</textarea>
                            @error('short_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mt-3">
                            <label class="form-label fw-semibold">Deskripsi Lengkap</label>
                            <textarea name="description" rows="6" class="form-control @error('description') is-invalid @enderror"
                                placeholder="Deskripsi detail produk...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Pricing --}}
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
                                    <input type="number" name="price" value="{{ old('price') }}" min="0"
                                        step="any" class="form-control @error('price') is-invalid @enderror"
                                        placeholder="0">
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Harga Coret</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="compare_at_price" value="{{ old('compare_at_price') }}"
                                        min="0" step="any"
                                        class="form-control @error('compare_at_price') is-invalid @enderror"
                                        placeholder="0">
                                </div>
                                <div class="form-text">Harga asli sebelum diskon</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Harga Modal</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="cost_price" value="{{ old('cost_price') }}"
                                        min="0" step="any"
                                        class="form-control @error('cost_price') is-invalid @enderror" placeholder="0">
                                </div>
                                <div class="form-text">Tidak ditampilkan ke publik</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Inventory --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0"><i class="ti ti-box me-1"></i>Inventori</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0"
                                    class="form-control @error('stock') is-invalid @enderror">
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Batas Stok Rendah</label>
                                <input type="number" name="low_stock_threshold"
                                    value="{{ old('low_stock_threshold', 5) }}" min="0"
                                    class="form-control @error('low_stock_threshold') is-invalid @enderror">
                                <div class="form-text">Peringatan jika stok ≤ nilai ini</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Shipping / Dimensions --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0"><i class="ti ti-truck-delivery me-1"></i>Berat & Dimensi</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold">Berat (g)</label>
                                <input type="number" name="weight" value="{{ old('weight') }}" min="0"
                                    step="any" class="form-control" placeholder="0">
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold">Panjang (cm)</label>
                                <input type="number" name="length" value="{{ old('length') }}" min="0"
                                    step="any" class="form-control" placeholder="0">
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold">Lebar (cm)</label>
                                <input type="number" name="width" value="{{ old('width') }}" min="0"
                                    step="any" class="form-control" placeholder="0">
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold">Tinggi (cm)</label>
                                <input type="number" name="height" value="{{ old('height') }}" min="0"
                                    step="any" class="form-control" placeholder="0">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SEO --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0"><i class="ti ti-seo me-1"></i>SEO</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Meta Title</label>
                            <input type="text" name="meta_title" value="{{ old('meta_title') }}"
                                class="form-control" placeholder="Otomatis dari nama jika kosong" maxlength="255">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Meta Description</label>
                            <textarea name="meta_description" rows="2" class="form-control"
                                placeholder="Deskripsi singkat untuk mesin pencari" maxlength="500">{{ old('meta_description') }}</textarea>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ─── RIGHT COLUMN ────────────────────────────────────── --}}
            <div class="col-lg-4">

                {{-- Status & Category --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">Pengaturan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft
                                </option>
                                <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif
                                </option>
                                <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Arsip
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">— Pilih Kategori —</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured"
                                value="1" {{ old('is_featured') ? 'checked' : '' }}>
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
                        <div id="thumb-preview-wrap" style="display:none" class="mb-2">
                            <img id="thumb-preview" src="" alt="preview" class="img-fluid rounded"
                                style="max-height: 180px; object-fit: cover; width: 100%;">
                        </div>
                        <input type="file" name="thumbnail" accept="image/*"
                            class="form-control @error('thumbnail') is-invalid @enderror"
                            onchange="previewThumb(this)">
                        @error('thumbnail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">JPG, PNG, WebP. Maks 3MB.</div>
                    </div>
                </div>

                {{-- Gallery --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom border-dashed">
                        <h5 class="header-title mb-0">Galeri Foto</h5>
                    </div>
                    <div class="card-body">
                        <input type="file" name="gallery[]" accept="image/*" multiple
                            class="form-control @error('gallery.*') is-invalid @enderror"
                            onchange="previewGallery(this)">
                        @error('gallery.*')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="gallery-preview" class="mt-2 d-flex flex-wrap gap-1"></div>
                        <div class="form-text">Bisa pilih beberapa foto sekaligus.</div>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i> Simpan Produk
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-light">Batal</a>
                </div>

            </div>
        </div>
    </form>

    <script>
        function previewThumb(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('thumb-preview').src = e.target.result;
                    document.getElementById('thumb-preview-wrap').style.display = 'block';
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
                    img.style.cssText = 'width:60px;height:60px;object-fit:cover;border-radius:4px;';
                    container.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        }
    </script>

</x-layouts.app>
