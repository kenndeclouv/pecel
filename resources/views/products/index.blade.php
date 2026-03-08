<x-layouts.app title="Produk">

    <x-slot:actions>
        @can('products:create')
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Tambah Produk
            </a>
        @endcan
    </x-slot:actions>

    {{-- Filters --}}
    <form method="GET" action="{{ route('products.index') }}" class="mb-3">
        <div class="row g-2">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="ti ti-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama atau SKU..."
                        value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Arsip</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="stock" class="form-select">
                    <option value="">Semua Stok</option>
                    <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Stok Rendah</option>
                    <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom border-dashed">
            <h4 class="header-title">Daftar Produk</h4>
            <span class="badge bg-primary-subtle text-primary">{{ $products->total() }} Produk</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-centered table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width:50px">#</th>
                            <th style="width:60px">Foto</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td class="text-muted">{{ $products->firstItem() + $loop->index }}</td>
                                <td>
                                    @if ($product->thumbnail_url)
                                        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}"
                                            class="rounded" style="width:42px;height:42px;object-fit:cover">
                                    @else
                                        <div class="rounded d-flex align-items-center justify-content-center bg-light"
                                            style="width:42px;height:42px">
                                            <i class="ti ti-photo text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('products.show', $product) }}" class="fw-semibold text-body">
                                        {{ $product->name }}
                                        @if ($product->is_featured)
                                            <i class="ti ti-star-filled text-warning ms-1 fs-12" title="Featured"></i>
                                        @endif
                                    </a>
                                    @if ($product->sku)
                                        <p class="mb-0 fs-11 text-muted">SKU: {{ $product->sku }}</p>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        {{ $product->category->name ?? '—' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <span class="fw-semibold">Rp
                                        {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @if ($product->discount_percent)
                                        <br><small class="text-muted text-decoration-line-through">
                                            Rp {{ number_format($product->compare_at_price, 0, ',', '.') }}
                                        </small>
                                        <span
                                            class="badge bg-danger-subtle text-danger ms-1">-{{ $product->discount_percent }}%</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($product->stock === 0)
                                        <span class="badge bg-danger-subtle text-danger">Habis</span>
                                    @elseif ($product->is_low_stock)
                                        <span class="badge bg-warning-subtle text-warning"
                                            title="Stok rendah">{{ $product->stock }} ⚠</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success">{{ $product->stock }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php $statusMap = ['active'=>['Aktif','success'],'draft'=>['Draft','secondary'],'archived'=>['Arsip','warning']]; @endphp
                                    @if (isset($statusMap[$product->status]))
                                        <span
                                            class="badge bg-{{ $statusMap[$product->status][1] }}-subtle text-{{ $statusMap[$product->status][1] }}">
                                            {{ $statusMap[$product->status][0] }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        @can('products:view')
                                            <a href="{{ route('products.show', $product) }}"
                                                class="btn btn-sm btn-outline-info" title="Detail">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        @endcan
                                        @can('products:edit')
                                            <a href="{{ route('products.edit', $product) }}"
                                                class="btn btn-sm btn-outline-secondary" title="Edit">
                                                <i class="ti ti-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('products:delete')
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                                onclick="confirmDelete(this)">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                            <form id="del-prod-{{ $product->id }}"
                                                action="{{ route('products.destroy', $product) }}" method="POST"
                                                class="d-none">
                                                @csrf @method('DELETE')
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="ti ti-package-off fs-30 d-block mb-2"></i>
                                    Tidak ada produk yang ditemukan.
                                    @can('products:create')
                                        <a href="{{ route('products.create') }}">Tambah produk</a>
                                    @endcan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="p-3 border-top">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function confirmDelete(btn) {
            const id = btn.dataset.id,
                name = btn.dataset.name;
            Swal.fire({
                title: 'Hapus Produk?',
                text: `"${name}" akan dipindahkan ke tong sampah (bisa dipulihkan).`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: 'var(--bs-danger)',
                cancelButtonColor: 'var(--bs-secondary)',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then(r => {
                if (r.isConfirmed) document.getElementById('del-prod-' + id).submit();
            });
        }
    </script>

</x-layouts.app>
