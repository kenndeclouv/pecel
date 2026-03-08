<x-layouts.landing title="Pecel Blitar — Cita Rasa Asli Jawa Timur">

    {{-- ─── HERO ──────────────────────────────────────────────────────────── --}}
    <section class="landing-hero" style="overflow:hidden; position:relative;">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>

        <div class="container-xl">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge bg-warning-subtle text-warning mb-3 fs-12 px-3 py-2 fw-semibold">
                        <i class="ti ti-map-pin me-1"></i> Asli Blitar, Jawa Timur
                    </span>
                    <h1 class="fw-black mb-3" style="font-size: clamp(2.4rem, 5vw, 3.6rem); line-height: 1.1;">
                        Pecel Blitar<br>
                        <span style="color: var(--bs-primary);">Autentik &amp; Lezat.</span>
                    </h1>
                    <p class="text-muted fs-16 mb-4" style="max-width: 480px; line-height: 1.7;">
                        Sayur segar berkualitas, bumbu kacang khas Blitar yang gurih-manis, diracik oleh tangan
                        yang sudah puluhan tahun berpengalaman. <strong>Pesan sekarang, siap antar!</strong>
                    </p>
                    <div class="d-flex gap-3 flex-wrap mb-4">
                        @auth
                            <a href="{{ route('orders.create') }}" class="btn btn-primary btn-lg px-5 fw-bold">
                                <i class="ti ti-shopping-cart me-2"></i> Pesan Sekarang
                            </a>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg px-4">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 fw-bold">
                                <i class="ti ti-shopping-cart me-2"></i> Pesan Sekarang
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg px-4">
                                Masuk
                            </a>
                        @endauth
                    </div>

                    {{-- Mini badges --}}
                    <div class="d-flex gap-3 flex-wrap">
                        @foreach ([['ti-award', 'Halal &amp; Higienis'], ['ti-truck', 'Antar ke Lokasi'], ['ti-clock', 'Buka 06.00–20.00'], ['ti-star-filled text-warning', 'Rating 4.9/5']] as [$icon, $label])
                            <div class="d-flex align-items-center gap-1 fs-12 text-muted">
                                <i class="ti {{ $icon }}"></i> {!! $label !!}
                            </div>
                        @endforeach
                    </div>

                    {{-- Stats --}}
                    <div class="d-flex gap-4 mt-5 flex-wrap">
                        <div>
                            <span class="fw-black fs-26"
                                style="color: var(--bs-primary);">{{ $stats['products'] }}+</span>
                            <p class="text-muted fs-12 mb-0">Menu Tersedia</p>
                        </div>
                        <div class="border-start border-2 px-4">
                            <span class="fw-black fs-26"
                                style="color: var(--bs-primary);">{{ $stats['categories'] }}</span>
                            <p class="text-muted fs-12 mb-0">Kategori</p>
                        </div>
                        <div class="border-start border-2 px-4">
                            <span class="fw-black fs-26" style="color: var(--bs-primary);">1rb+</span>
                            <p class="text-muted fs-12 mb-0">Pelanggan Setia</p>
                        </div>
                    </div>
                </div>

                {{-- Hero visual — food card --}}
                <div class="col-lg-6 d-none d-lg-flex justify-content-center">
                    <div class="position-relative" style="width: 420px;">
                        {{-- Main food card --}}
                        <div class="card shadow-lg"
                            style="border: 2px solid var(--bs-border-color); border-radius: 20px; overflow: hidden;">
                            <div class="card-body p-0">
                                {{-- Food image placeholder / visual --}}
                                <div
                                    style="height: 220px; background: linear-gradient(135deg, rgba(74,157,95,.15) 0%, rgba(74,157,95,.05) 100%); display:flex; align-items:center; justify-content:center; font-size: 80px; position:relative; overflow:hidden;">
                                    <div
                                        style="position:absolute;width:200px;height:200px;background:rgba(74,157,95,.08);border-radius:50%;top:-40px;right:-40px;">
                                    </div>
                                    <div
                                        style="position:absolute;width:120px;height:120px;background:rgba(245,166,35,.1);border-radius:50%;bottom:-20px;left:20px;">
                                    </div>
                                    🍛
                                </div>
                                <div class="p-3">
                                    <span class="badge bg-warning-subtle text-warning fs-11 mb-1">⭐ Terlaris</span>
                                    <h5 class="fw-bold mb-1">Pecel Paket C — Super Komplit</h5>
                                    <p class="text-muted fs-12 mb-2">Nasi + sayur pecel + ayam goreng kampung + 5 lauk
                                    </p>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="fw-black fs-18" style="color:var(--bs-primary)">Rp 38.000</span>
                                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3">
                                            <i class="ti ti-plus me-1"></i> Pesan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Floating cards --}}
                        <div class="position-absolute card shadow px-3 py-2 d-flex flex-row align-items-center gap-2"
                            style="top: -14px; left: -20px; border-radius: 12px; border: 2px solid var(--bs-border-color); white-space:nowrap; font-size:13px;">
                            <span style="font-size:20px">🌿</span>
                            <div>
                                <p class="fw-bold mb-0 fs-12">Sayur Segar Tiap Hari</p>
                                <p class="text-muted mb-0 fs-11">Dipanen pagi, dihidangkan siang</p>
                            </div>
                        </div>

                        <div class="position-absolute card shadow px-3 py-2 d-flex flex-row align-items-center gap-2"
                            style="bottom: 60px; right: -28px; border-radius: 12px; border: 2px solid var(--bs-border-color); white-space:nowrap; font-size:13px;">
                            <span style="font-size:20px">🥜</span>
                            <div>
                                <p class="fw-bold mb-0 fs-12">Bumbu Kacang Khas</p>
                                <p class="text-muted mb-0 fs-11">Racikan turun-temurun Blitar</p>
                            </div>
                        </div>

                        <div class="position-absolute badge fs-12 px-3 py-2"
                            style="background: var(--bs-primary); color: #fff; border: 2px solid var(--bs-body-bg); border-radius: 20px; box-shadow: 3px 3px 0 rgba(0,0,0,.15); bottom: 20px; left: -10px;">
                            <i class="ti ti-certificate me-1"></i> Sertifikat Halal MUI
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ─── KENAPA PECEL BLITAR ──────────────────────────────────────────────── --}}
    <section class="py-5" style="border-top: 2px solid var(--bs-border-color);" id="kenapa">
        <div class="container-xl py-3">
            <div class="text-center mb-5">
                <span class="badge bg-primary-subtle text-primary mb-2">Keunggulan Kami</span>
                <h2 class="section-title mx-auto">Kenapa Pecel Blitar?</h2>
                <p class="text-muted mt-2 mx-auto" style="max-width:520px;">Bukan sekadar nasi pecel biasa. Kami
                    menghadirkan cita rasa asli Blitar dengan bahan pilihan terbaik.</p>
            </div>

            <div class="row g-4">
                @foreach ([['ti-leaf', 'success', 'Sayur Organik Segar', 'Bayam, tauge, kacang panjang, dan kemangi dipilih langsung dari petani lokal setiap pagi. Tidak ada sayur layu!'], ['ti-stack-2', 'warning', 'Bumbu Kacang Asli Blitar', 'Kacang tanah pilihan disangrai, diulek dengan cabai, kencur, gula jawa, dan rempah rahasia turun-temurun dari pendiri.'], ['ti-heart-filled', 'danger', 'Dibuat dengan Cinta', 'Setiap porsi diracik dengan telaten oleh tim kami yang sudah berpengalaman 15+ tahun. Bukan produksi massal.'], ['ti-shield-check', 'info', 'Higienis & Bersertifikat', 'Dapur bersih, bahan segar, sertifikat halal MUI. Aman untuk keluarga, dari anak kecil hingga lansia.'], ['ti-truck', 'primary', 'Antar Cepat & Aman', 'Dikemas rapi menggunakan wadah ramah lingkungan. Antar ke lokasi kamu dalam area Blitar dan sekitarnya.'], ['ti-cash', 'success', 'Harga Terjangkau', 'Mulai dari Rp 18.000 untuk paket lengkap. Harga warung kaki lima, kualitas restoran.']] as [$icon, $color, $title, $desc])
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <div class="feature-icon"
                                style="background: rgba(var(--bs-{{ $color }}-rgb),.12); color: var(--bs-{{ $color }});">
                                <i class="ti {{ $icon }}"></i>
                            </div>
                            <h5 class="fw-bold mb-2">{{ $title }}</h5>
                            <p class="text-muted fs-13 mb-0">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ─── MENU UNGGULAN ───────────────────────────────────────────────────── --}}
    @if ($featuredProducts->isNotEmpty())
        <section id="menu" class="py-5"
            style="border-top: 2px solid var(--bs-border-color); background: rgba(var(--bs-primary-rgb),.03);">
            <div class="container-xl py-3">
                <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3">
                    <div>
                        <span class="badge bg-warning-subtle text-warning mb-2">Menu Pilihan</span>
                        <h2 class="section-title mb-0">Menu Unggulan 🔥</h2>
                    </div>
                    @auth
                        <a href="{{ route('orders.create') }}" class="btn btn-primary">
                            <i class="ti ti-shopping-cart me-1"></i> Pesan Semua Menu
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-outline-primary">
                            Lihat &amp; Pesan Semua <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    @endauth
                </div>

                <div class="row g-3">
                    @foreach ($featuredProducts as $product)
                        <div class="col-sm-6 col-lg-4">
                            <div class="product-card" style="cursor: default;">
                                <div
                                    style="height: 160px; background: linear-gradient(135deg, rgba(74,157,95,.12) 0%, rgba(245,166,35,.08) 100%); display:flex; align-items:center; justify-content:center; font-size: 52px; position:relative;">
                                    @php
                                        $emoji = match (true) {
                                            str_contains($product->name, 'Paket A') => '🍱',
                                            str_contains($product->name, 'Paket B') => '🍛',
                                            str_contains($product->name, 'Paket C') => '🍗',
                                            str_contains($product->name, 'Paket D') => '👨‍👩‍👧‍👦',
                                            str_contains($product->name, 'Lele') => '🐟',
                                            str_contains($product->name, 'Tempe') => '🟤',
                                            str_contains($product->name, 'Tahu') => '🟡',
                                            str_contains($product->name, 'Ayam') => '🍗',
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
                                    @endphp
                                    {{ $emoji }}
                                    @if ($product->discount_percent)
                                        <span class="position-absolute badge bg-danger fs-10"
                                            style="top:10px;right:10px;">
                                            -{{ $product->discount_percent }}%
                                        </span>
                                    @endif
                                </div>
                                <div class="p-3">
                                    <div class="d-flex align-items-center gap-1 mb-1">
                                        <span class="badge bg-secondary-subtle text-secondary fs-10">
                                            {{ $product->category->name ?? '' }}
                                        </span>
                                        @if ($product->is_featured)
                                            <span class="badge bg-warning-subtle text-warning fs-10">⭐ Favorit</span>
                                        @endif
                                    </div>
                                    <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                                    @if ($product->short_description)
                                        <p class="text-muted fs-11 mb-2"
                                            style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                            {{ $product->short_description }}
                                        </p>
                                    @endif
                                    <div class="d-flex align-items-center justify-content-between mt-2">
                                        <div>
                                            <span class="fw-black fs-15">Rp
                                                {{ number_format($product->price, 0, ',', '.') }}</span>
                                            @if ($product->compare_at_price)
                                                <small class="text-muted text-decoration-line-through ms-1 fs-11">
                                                    Rp {{ number_format($product->compare_at_price, 0, ',', '.') }}
                                                </small>
                                            @endif
                                        </div>
                                        @if ($product->stock === 0)
                                            <span class="badge bg-danger-subtle text-danger fs-10">Habis</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success fs-10">Tersedia</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ─── KATEGORI ─────────────────────────────────────────────────────────── --}}
    @if ($categories->isNotEmpty())
        <section class="py-5" style="border-top: 2px solid var(--bs-border-color);">
            <div class="container-xl py-3">
                <div class="text-center mb-4">
                    <span class="badge bg-primary-subtle text-primary mb-2">Jelajahi</span>
                    <h2 class="section-title mx-auto">Semua Kategori Menu</h2>
                </div>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    @php
                        $catEmoji = [
                            'Paket Pecel' => '🍱',
                            'Lauk & Gorengan' => '🍗',
                            'Minuman' => '🧋',
                            'Sambal & Bumbu' => '🌶️',
                            'Camilan' => '🫧',
                            'Hampers & Paket Kiriman' => '🎁',
                        ];
                    @endphp
                    @foreach ($categories as $cat)
                        <div class="text-center px-4 py-3 rounded-3 d-flex align-items-center gap-3"
                            style="border: 2px solid var(--bs-border-color); min-width: 160px; transition: .2s; cursor:default;"
                            onmouseover="this.style.borderColor='var(--bs-primary)';this.style.background='rgba(var(--bs-primary-rgb),.04)'"
                            onmouseout="this.style.borderColor='var(--bs-border-color)';this.style.background=''">
                            <span style="font-size: 28px;">{{ $catEmoji[$cat->name] ?? '🍽️' }}</span>
                            <div class="text-start">
                                <p class="fw-semibold fs-13 mb-0">{{ $cat->name }}</p>
                                <p class="text-muted fs-11 mb-0">{{ $cat->products_count }} menu</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ─── CARA PESAN ────────────────────────────────────────────────────────── --}}
    <section class="py-5"
        style="border-top: 2px solid var(--bs-border-color); background: rgba(var(--bs-primary-rgb),.03);">
        <div class="container-xl py-3">
            <div class="text-center mb-5">
                <span class="badge bg-success-subtle text-success mb-2">Mudah & Cepat</span>
                <h2 class="section-title mx-auto">Cara Memesan</h2>
                <p class="text-muted mt-2">Hanya 3 langkah, pesananmu langsung kami proses.</p>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach ([['1', 'ti-user-plus', 'primary', 'Buat Akun', 'Daftar gratis dalam 30 detik. Tidak perlu download aplikasi, langsung dari browser.'], ['2', 'ti-shopping-cart', 'warning', 'Pilih Menu', 'Pilih paket atau menu yang kamu inginkan. Bisa pilih lebih dari satu sekaligus.'], ['3', 'ti-circle-check-filled', 'success', 'Bayar & Tunggu', 'Pilih metode bayar (transfer, QRIS, COD). Pesananmu segera kami siapkan dan antar!']] as [$num, $icon, $color, $title, $desc])
                    <div class="col-md-4">
                        <div class="text-center p-4">
                            <div class="position-relative d-inline-block mb-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                    style="width:70px;height:70px;background:rgba(var(--bs-{{ $color }}-rgb),.12);border:2px solid rgba(var(--bs-{{ $color }}-rgb),.3)">
                                    <i class="ti {{ $icon }} fs-28 text-{{ $color }}"></i>
                                </div>
                                <span class="position-absolute badge fw-black"
                                    style="top:-4px;right:-4px;width:24px;height:24px;border-radius:50%;background:var(--bs-{{ $color }});color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;border:2px solid var(--bs-body-bg)">
                                    {{ $num }}
                                </span>
                            </div>
                            <h5 class="fw-bold mb-2">{{ $title }}</h5>
                            <p class="text-muted fs-13 mb-0">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ─── TESTIMONI ─────────────────────────────────────────────────────────── --}}
    <section class="py-5" style="border-top: 2px solid var(--bs-border-color);" id="testimoni">
        <div class="container-xl py-3">
            <div class="text-center mb-5">
                <span class="badge bg-warning-subtle text-warning mb-2">⭐ Kata Mereka</span>
                <h2 class="section-title mx-auto">Disukai Ribuan Pelanggan</h2>
            </div>

            <div class="row g-4">
                @foreach ([['Budi S.', 'Blitar Kota', '5', 'Pecelnya enak banget! Bumbu kacangnya khas banget, beda dari pecel-pecel lain. Paket C favorit banget, ayam gorengnya empuk 🔥'], ['Siti R.', 'Kepanjen, Malang', '5', 'Pesan buat acara arisan 4 porsi, semua suka! Pengirimannya cepat dan masih hangat pas datang. Pasti order lagi!'], ['Dimas P.', 'Tulungagung', '5', 'Yang bikin beda itu bumbunya, berasa homemade banget. Hampers pecelnya cocok banget buat oleh-oleh, kemasan rapi dan mewah.'], ['Yuni K.', 'Kediri', '5', 'Suka banget sama wedang jahe merahnya, cocok dampingi pecel di pagi hari. Frozen meal kit-nya juga praktis banget buat di rumah!'], ['Pak Tono', 'Blitar', '5', 'Sudah langganan 3 tahun. Konsisten enak dari dulu. Bumbu kacangnya kalau dikiloin bisa buat stok di rumah seminggu lebih.'], ['Dewi N.', 'Surabaya', '5', 'Sempat ragu pesan online, tapi ternyata kualitasnya memuaskan banget. Frozen meal kit-nya dikirim aman dengan ice pack rapi!']] as [$name, $loc, $rating, $review])
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100"
                            style="border: 2px solid var(--bs-border-color); border-radius: 12px;">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-1 mb-3">
                                    @for ($i = 0; $i < (int) $rating; $i++)
                                        <i class="ti ti-star-filled text-warning fs-14"></i>
                                    @endfor
                                </div>
                                <p class="fs-13 text-muted mb-3" style="line-height:1.6;">"{{ $review }}"</p>
                                <div class="d-flex align-items-center gap-2 mt-auto">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white fs-14"
                                        style="width:36px;height:36px;background:var(--bs-primary);flex-shrink:0;">
                                        {{ mb_substr($name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="fw-semibold fs-13 mb-0">{{ $name }}</p>
                                        <p class="text-muted fs-11 mb-0"><i
                                                class="ti ti-map-pin fs-10 me-1"></i>{{ $loc }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ─── CTA ────────────────────────────────────────────────────────────── --}}
    <section id="pesan" class="py-5" style="border-top: 2px solid var(--bs-border-color);">
        <div class="container-xl py-4">
            <div class="card text-center p-5"
                style="background: linear-gradient(135deg, var(--bs-primary) 0%, #1a6b3a 100%); border: none; color: #fff; border-radius: 20px; position:relative; overflow:hidden;">
                {{-- Decorative circles --}}
                <div
                    style="position:absolute;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.05);top:-100px;right:-80px;pointer-events:none;">
                </div>
                <div
                    style="position:absolute;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,.05);bottom:-80px;left:-50px;pointer-events:none;">
                </div>

                <div class="position-relative">
                    <div style="font-size:50px;margin-bottom:12px;">🍛</div>
                    <h2 class="fw-black mb-3" style="color: #fff; font-size: 2.2rem;">
                        Lapar? Pesan Pecel Blitar Sekarang!
                    </h2>
                    <p class="mb-4 fs-16" style="opacity:.85; max-width:500px; margin:0 auto 24px;">
                        Mulai dari Rp 18.000 saja. Gratis ongkir untuk area Blitar Kota. Pesan sebelum jam 18.00 untuk
                        pengiriman hari ini!
                    </p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        @auth
                            <a href="{{ route('orders.create') }}" class="btn btn-light btn-lg px-5 fw-bold">
                                <i class="ti ti-shopping-cart me-2"></i> Pesan Sekarang
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 fw-bold">
                                <i class="ti ti-shopping-cart me-2"></i> Pesan Sekarang
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                                Sudah punya akun? Masuk
                            </a>
                        @endauth
                    </div>
                    <p class="mt-3 fs-12" style="opacity:.6;">✓ Tanpa biaya langganan &nbsp;·&nbsp; ✓ Bayar saat
                        terima &nbsp;·&nbsp; ✓ Bisa QRIS &amp; Transfer</p>
                </div>
            </div>
        </div>
    </section>

</x-layouts.landing>
