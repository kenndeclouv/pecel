<x-layouts.app title="Edit Kategori">
    <x-slot:actions>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            <i class="ti ti-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>

    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card">
                <div class="card-header border-bottom border-dashed">
                    <h4 class="header-title">Edit Kategori — {{ $category->name }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.update', $category) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama <span
                                    class="text-danger">*</span></label>
                            <input type="text" id="name" name="name"
                                value="{{ old('name', $category->name) }}"
                                class="form-control @error('name') is-invalid @enderror" autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label fw-semibold">Slug</label>
                            <input type="text" id="slug" name="slug"
                                value="{{ old('slug', $category->slug) }}"
                                class="form-control @error('slug') is-invalid @enderror">
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Deskripsi</label>
                            <textarea id="description" name="description" rows="3"
                                class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Gambar Kategori</label>
                            @if ($category->image_url)
                                <div class="mb-2 d-flex align-items-center gap-2">
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="rounded"
                                        id="img-preview" style="height: 70px; object-fit: cover;">
                                    <div>
                                        <p class="mb-1 fs-12 text-muted">Gambar saat ini</p>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_image"
                                                id="remove_image" value="1">
                                            <label class="form-check-label text-danger fs-12" for="remove_image">
                                                Hapus gambar ini
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="mb-2" id="img-preview-wrap" style="display:none">
                                    <img id="img-preview" src="" alt="preview" class="rounded"
                                        style="height: 70px; object-fit: cover;">
                                </div>
                            @endif
                            <input type="file" name="image" accept="image/*"
                                class="form-control @error('image') is-invalid @enderror"
                                onchange="previewImage(this, 'img-preview')">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-6">
                                <label for="sort_order" class="form-label fw-semibold">Urutan</label>
                                <input type="number" id="sort_order" name="sort_order"
                                    value="{{ old('sort_order', $category->sort_order) }}" min="0"
                                    class="form-control @error('sort_order') is-invalid @enderror">
                            </div>
                            <div class="col-6 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                        value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="is_active">Aktif</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i> Update Kategori
                            </button>
                            <a href="{{ route('categories.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    const el = document.getElementById(previewId);
                    if (el) {
                        el.src = e.target.result;
                    }
                    const wrap = document.getElementById(previewId + '-wrap');
                    if (wrap) wrap.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-layouts.app>
