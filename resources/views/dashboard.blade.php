<x-layouts.app title="Dashboard">
    @php $hasOrderAccess = auth()->user()->can('orders:manage'); @endphp
    <div class="row justify-content-center g-4">
        <div class="col-12 col-md-8">

            {{-- Greeting Card --}}
            <div class="card mb-4 h-100"
                style="background: linear-gradient(135deg, var(--bs-primary) 0%, #1a6b3a 100%); color: #fff; border: none;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ auth()->user()->photo_url }}" width="84" height="84" class="rounded-circle"
                            alt="avatar" style="object-fit: cover; border: 3px solid rgba(255,255,255,0.4)">
                        <div>
                            <p class="mb-0 opacity-75 fs-13">Selamat datang kembali,</p>
                            <h2 class="mb-0 fw-bold">{{ auth()->user()->name }}</h2>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        @foreach (auth()->user()->roles as $role)
                            <span class="badge"
                                style="background: rgba(255,255,255,0.25); font-size: 12px; padding: 6px 12px; border-radius: 20px;">
                                <i class="ti ti-shield-check me-1"></i>{{ $role->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Live Clock --}}
        <div class="col-12 col-md-4">
            <div class="card h-100 mb-4">
                <div class="card-body d-flex flex-column text-center align-items-center justify-content-center ">
                    <p class="text-muted mb-1 fs-13 text-uppercase fw-semibold">Waktu Sekarang</p>
                    <div id="live-clock" class="fw-bold mb-1"
                        style="font-size: 4rem; font-variant-numeric: tabular-nums; letter-spacing: 2px; line-height: 1;">
                        --:--:--</div>
                    <p id="live-date" class="text-muted fs-15 mb-0">---</p>
                </div>
            </div>
        </div>
    </div>

    @if ($hasOrderAccess)
        {{-- ─── KPI Cards ────────────────────────────────────────────────────────── --}}
        <div class="row g-3 mt-2">
            @foreach ([['label' => 'Pendapatan Hari Ini', 'val' => 'Rp ' . number_format($kpi['today_revenue'], 0, ',', '.'), 'icon' => 'ti-coin', 'color' => 'success', 'sub' => 'Dari pesanan lunas'], ['label' => 'Pendapatan Bulan Ini', 'val' => 'Rp ' . number_format($kpi['month_revenue'], 0, ',', '.'), 'icon' => 'ti-trending-up', 'color' => 'primary', 'sub' => now()->format('F Y')], ['label' => 'Pesanan Menunggu', 'val' => $kpi['pending_orders'], 'icon' => 'ti-clock-hour-4', 'color' => 'warning', 'sub' => 'Perlu dikonfirmasi'], ['label' => 'Total Pesanan', 'val' => $kpi['total_orders'], 'icon' => 'ti-shopping-cart', 'color' => 'info', 'sub' => 'Sepanjang waktu']] as $k)
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="rounded-2 d-flex align-items-center justify-content-center"
                                    style="width:46px;height:46px;background:rgba(var(--bs-{{ $k['color'] }}-rgb),.12)">
                                    <i class="ti {{ $k['icon'] }} fs-22 text-{{ $k['color'] }}"></i>
                                </div>
                                <span
                                    class="badge bg-{{ $k['color'] }}-subtle text-{{ $k['color'] }} fs-11">Live</span>
                            </div>
                            <h3 class="fw-black mb-0">{{ $k['val'] }}</h3>
                            <p class="text-muted fs-12 mb-0">{{ $k['label'] }}</p>
                            <p class="text-muted fs-11 mb-0 opacity-75">{{ $k['sub'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="row mb-4">
            <div class="col-12 col-md-8">
                <div class="card mb-0">
                    <div
                        class="card-header border-bottom border-dashed d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ti ti-chart-line text-primary fs-18"></i>
                            <h5 class="header-title mb-0">Revenue & Pesanan (12 Bulan)</h5>
                        </div>
                        <div class="d-flex gap-2 align-items-center fs-12 text-muted">
                            <span class="rounded-circle d-inline-block"
                                style="width:8px;height:8px;background:var(--bs-primary)"></span> Revenue
                            <span class="rounded-circle d-inline-block ms-2"
                                style="width:8px;height:8px;background:var(--bs-warning)"></span> Pesanan
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="revenueChart"></div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card mb-0 h-100">
                    <div class="card-header border-bottom border-dashed d-flex align-items-center gap-2">
                        <i class="ti ti-chart-donut text-primary fs-18"></i>
                        <h5 class="header-title mb-0">Status Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div id="donutChart"></div>
                    </div>
                </div>
            </div>
        </div>
    @endif


    @push('scripts')
        @if ($hasOrderAccess)
            <script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
            <script>
                // ── Data from PHP ──────────────────────────────────────────────────────
                var labels = @json($chartMonths);
                var revenue = @json($chartRevenue);
                var orders = @json($chartOrderCounts);

                // ── Revenue (area) + Order Count (line) — dual Y-axis ─────────────────
                var revenueOptions = {
                    chart: {
                        height: 320,
                        type: 'line',
                        toolbar: {
                            show: false
                        },
                        zoom: {
                            enabled: false
                        }
                    },
                    series: [{
                            name: 'Revenue (Rp)',
                            type: 'area',
                            data: revenue
                        },
                        {
                            name: 'Jumlah Pesanan',
                            type: 'line',
                            data: orders
                        }
                    ],
                    stroke: {
                        curve: 'smooth',
                        width: [2, 2]
                    },
                    fill: {
                        type: ['gradient', 'solid'],
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.35,
                            opacityTo: 0.05,
                            stops: [0, 100]
                        }
                    },
                    colors: ['#4a9d5f', '#f5a623'],
                    dataLabels: {
                        enabled: false
                    },
                    xaxis: {
                        categories: labels,
                        axisBorder: {
                            show: false
                        },
                        axisTicks: {
                            show: false
                        },
                        labels: {
                            style: {
                                fontSize: '11px'
                            }
                        }
                    },
                    yaxis: [{
                            title: {
                                text: undefined
                            },
                            labels: {
                                formatter: function(val) {
                                    if (val >= 1000000) return 'Rp' + (val / 1000000).toFixed(0) + 'jt';
                                    if (val >= 1000) return 'Rp' + (val / 1000).toFixed(0) + 'rb';
                                    return 'Rp' + val;
                                }
                            }
                        },
                        {
                            opposite: true,
                            title: {
                                text: undefined
                            },
                            labels: {
                                formatter: function(val) {
                                    return Math.round(val) + ' pcs';
                                }
                            }
                        }
                    ],
                    tooltip: {
                        shared: true,
                        intersect: false,
                        y: [{
                                formatter: function(val) {
                                    return 'Rp ' + Number(val).toLocaleString('id-ID');
                                }
                            },
                            {
                                formatter: function(val) {
                                    return val + ' pesanan';
                                }
                            }
                        ]
                    },
                    legend: {
                        show: false
                    },
                    grid: {
                        borderColor: '#f1f3fa',
                        strokeDashArray: 4
                    }
                };
                new ApexCharts(document.querySelector('#revenueChart'), revenueOptions).render();

                // ── Status Donut ───────────────────────────────────────────────────────
                var donutOptions = {
                    chart: {
                        height: 260,
                        type: 'donut',
                        toolbar: {
                            show: false
                        }
                    },
                    series: @json($donutData),
                    labels: @json($donutLabels),
                    colors: ['#f5a623', '#4fc3f7', '#4a9d5f', '#7e57c2', '#26a69a', '#ef5350'],
                    legend: {
                        position: 'bottom',
                        offsetY: 0,
                        fontSize: '11px'
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function(val, opts) {
                            return opts.w.globals.series[opts.seriesIndex];
                        }
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '70%',
                                labels: {
                                    show: true,
                                    total: {
                                        show: true,
                                        label: 'Total',
                                        formatter: function(w) {
                                            return w.globals.seriesTotals.reduce(function(a, b) {
                                                return a + b;
                                            }, 0);
                                        }
                                    }
                                }
                            }
                        }
                    },
                    states: {
                        hover: {
                            filter: 'none'
                        }
                    },
                    grid: {
                        padding: {
                            top: 0,
                            bottom: 0
                        }
                    }
                };
                new ApexCharts(document.querySelector('#donutChart'), donutOptions).render();
            </script>
        @endif
        <script>
            const DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober',
                'November', 'Desember'
            ];

            function pad(n) {
                return String(n).padStart(2, '0');
            }

            function tick() {
                const now = new Date();
                document.getElementById('live-clock').textContent = pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' +
                    pad(now.getSeconds());
                document.getElementById('live-date').textContent = DAYS[now.getDay()] + ', ' + now.getDate() + ' ' + MONTHS[now
                    .getMonth()] + ' ' + now.getFullYear();
            }
            tick();
            setInterval(tick, 1000);
        </script>
    @endpush
</x-layouts.app>
