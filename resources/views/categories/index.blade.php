<x-layouts.app title="Kategori Produk">

    <x-slot:actions>
        @can('categories:create')
            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Tambah Kategori
            </a>
        @endcan
    </x-slot:actions>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom border-dashed">
                    <h4 class="header-title">Daftar Kategori</h4>
                    <span class="badge bg-primary-subtle text-primary">{{ $categories->count() }} Kategori</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-centered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 50px">#</th>
                                    <th style="width: 60px">Gambar</th>
                                    <th>Nama</th>
                                    <th>Slug</th>
                                    <th class="text-center">Produk</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Urutan</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $category)
                                    <tr>
                                        <td class="text-muted">{{ $loop->iteration }}</td>
                                        <td>
                                            @if ($category->image_url)
                                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}"
                                                    class="rounded"
                                                    style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="rounded d-flex align-items-center justify-content-center bg-light"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="ti ti-photo text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="fw-semibold">{{ $category->name }}</span>
                                            @if ($category->description)
                                                <p class="text-muted fs-11 mb-0 text-truncate"
                                                    style="max-width: 250px;">
                                                    {{ $category->description }}
                                                </p>
                                            @endif
                                        </td>
                                        <td><code class="fs-11">{{ $category->slug }}</code></td>
                                        <td class="text-center">
                                            <a href="{{ route('products.index', ['category' => $category->id]) }}"
                                                class="badge bg-info-subtle text-info text-decoration-none">
                                                {{ $category->products_count }} produk
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            @if ($category->is_active)
                                                <span class="badge bg-success-subtle text-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="text-center text-muted">{{ $category->sort_order }}</td>
                                        <td class="text-end">
                                            <div class="d-flex gap-1 justify-content-end">
                                                @can('categories:edit')
                                                    <a href="{{ route('categories.edit', $category) }}"
                                                        class="btn btn-sm btn-outline-secondary" title="Edit">
                                                        <i class="ti ti-pencil"></i>
                                                    </a>
                                                @endcan
                                                @can('categories:delete')
                                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                                        title="Hapus" data-id="{{ $category->id }}"
                                                        data-name="{{ $category->name }}" onclick="confirmDelete(this)">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                    <form id="del-cat-{{ $category->id }}"
                                                        action="{{ route('categories.destroy', $category) }}"
                                                        method="POST" class="d-none">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="ti ti-category-2 fs-24 d-block mb-2"></i>
                                            Belum ada kategori.
                                            @can('categories:create')
                                                <a href="{{ route('categories.create') }}">Buat sekarang</a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(btn) {
            const id = btn.dataset.id,
                name = btn.dataset.name;
            Swal.fire({
                title: 'Hapus Kategori?',
                text: `"${name}" akan dihapus. Pastikan tidak ada produk di kategori ini.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: 'var(--bs-danger)',
                cancelButtonColor: 'var(--bs-secondary)',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then(r => {
                if (r.isConfirmed) document.getElementById('del-cat-' + id).submit();
            });
        }
    </script>

</x-layouts.app>
