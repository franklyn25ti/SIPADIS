@extends('app')

@section('content')
@php
    $currentUser         = auth()->user();
    $isPemilik           = ! $currentUser || $currentUser->isPemilik();
    $tonaseBulanIni      = (float) ($stats['tonase_bulan_ini'] ?? 0);
    $transaksiBulanIni   = (int) ($stats['transaksi_bulan_ini'] ?? 0);
    $totalBeratKirim     = (float) ($stats['total_berat_pengiriman'] ?? 0);
    $tagihanBelumLunas   = (float) ($stats['tagihan_belum_lunas'] ?? 0);
    $jmlTagihanBelum     = (int) ($stats['jumlah_tagihan_belum_lunas'] ?? 0);
    $saldoKasBerjalan    = (float) ($stats['saldo_kas_berjalan'] ?? 0);

    $totalNilaiPenjualan = (float) ($stats['total_nilai_penjualan'] ?? 0);
    $totalNilaiPembelian = (float) ($stats['total_nilai_pembelian'] ?? 0);
    $totalTonasePasokan  = (float) ($stats['total_tonase_pasokan'] ?? 0);
    $jumlahPetaniAktif   = (int) ($stats['jumlah_petani_aktif'] ?? 0);
    $jumlahPengiriman    = (int) ($stats['jumlah_pengiriman'] ?? 0);
    $hargaAktif          = $stats['harga_aktif'] ?? null;
    $topPetani           = $stats['top_petani'] ?? collect();
    $pasokanTerbaru      = $stats['pasokan_terbaru'] ?? collect();
    $distribusiPks       = $stats['distribusi_pks'] ?? collect();

    $lunasCount          = (int) ($stats['count_lunas'] ?? 0);
    $sebagianCount       = (int) ($stats['count_sebagian'] ?? 0);
    $belumCount          = (int) ($stats['count_belum'] ?? 0);
    $totalTransaksiCount = max(1, $lunasCount + $sebagianCount + $belumCount);

    $pctBelum    = round(($belumCount / $totalTransaksiCount) * 100);
    $pctSebagian = round(($sebagianCount / $totalTransaksiCount) * 100);
    $pctLunas    = max(0, 100 - $pctBelum - $pctSebagian);
@endphp

<!-- Top Action Row -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0 text-dark">Ringkasan Operasional Hari Ini</h5>
        <small class="text-muted">Statistik real-time timbangan TBS, mitra petani, dan pengiriman pabrik</small>
    </div>
    <div class="mt-2 mt-sm-0 d-flex flex-wrap gap-2 q-dashboard-actions">
        <a href="{{ route('pengiriman-tbs.create') }}" class="btn btn-outline-dark px-3">
            <i class="fa fa-truck me-1"></i> Catat Pengiriman PKS
        </a>
        <a href="{{ route('pasokan-tbs.create') }}" class="btn btn-q-dark">
            <i class="fa fa-plus me-1"></i> Catat Pasokan TBS
        </a>
    </div>
</div>

<!-- Row 1: 4 KPI Cards -->
<div class="row g-3 mb-4">
    <!-- Card 1: Featured Dark Card (Saldo Kas Berjalan for Pemilik / Petani Mitra Aktif for Petugas) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-dark">
            <div class="d-flex justify-content-between align-items-center">
                <div class="q-kpi-icon">
                    <i class="fa {{ $isPemilik ? 'fa-wallet' : 'fa-users' }}"></i>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <svg width="68" height="34" viewBox="0 0 82 44" fill="none" class="flex-shrink-0">
                        <defs>
                            <linearGradient id="gradDark" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.45"/>
                                <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.0"/>
                            </linearGradient>
                        </defs>
                        <path d="M2 34 C14 34, 18 18, 28 24 C38 30, 44 12, 54 18 C64 24, 72 6, 80 10 L80 42 L2 42 Z" fill="url(#gradDark)"/>
                        <path d="M2 34 C14 34, 18 18, 28 24 C38 30, 44 12, 54 18 C64 24, 72 6, 80 10" stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                    <a href="{{ $isPemilik ? route('laporan.laba-rugi') : route('petani.index') }}" class="text-secondary text-decoration-none">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                </div>
            </div>
            <div class="mt-2">
                @if($isPemilik)
                    <div class="q-kpi-label">Saldo Kas Berjalan</div>
                    <div class="q-kpi-value {{ $saldoKasBerjalan < 0 ? 'text-danger' : '' }}">
                        Rp {{ number_format($saldoKasBerjalan, 0, ',', '.') }}
                    </div>
                    <div class="q-kpi-trend {{ $saldoKasBerjalan >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="fa {{ $saldoKasBerjalan >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                        <span>Arus kas bersih</span>
                        <span class="text-secondary fw-normal">saat ini</span>
                    </div>
                @else
                    <div class="q-kpi-label">Petani Mitra Aktif</div>
                    <div class="q-kpi-value">{{ number_format($jumlahPetaniAktif, 0, ',', '.') }}</div>
                    <div class="q-kpi-trend text-success">
                        <i class="fa fa-check-circle"></i>
                        <span>Mitra Terdaftar</span>
                        <span class="text-secondary fw-normal">siap pasok</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Card 2: Tonase Pasokan Bulan Ini -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <div class="d-flex justify-content-between align-items-center">
                <div class="q-kpi-icon">
                    <i class="fa fa-weight-hanging"></i>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <svg width="68" height="34" viewBox="0 0 82 44" fill="none" class="flex-shrink-0">
                        <defs>
                            <linearGradient id="gradLight1" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#f97316" stop-opacity="0.3"/>
                                <stop offset="100%" stop-color="#f97316" stop-opacity="0.0"/>
                            </linearGradient>
                        </defs>
                        <path d="M2 36 C16 32, 22 20, 32 26 C42 32, 50 14, 62 20 C70 24, 74 8, 80 12 L80 42 L2 42 Z" fill="url(#gradLight1)"/>
                        <path d="M2 36 C16 32, 22 20, 32 26 C42 32, 50 14, 62 20 C70 24, 74 8, 80 12" stroke="#f97316" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                    <a href="{{ route('pasokan-tbs.index') }}" class="text-muted text-decoration-none">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                </div>
            </div>
            <div class="mt-2">
                <div class="q-kpi-label">Pasokan TBS Bulan Ini</div>
                <div class="q-kpi-value">{{ number_format($tonaseBulanIni, 0, ',', '.') }} <span class="fs-6 fw-bold text-muted">kg</span></div>
                <div class="q-kpi-trend text-success">
                    <i class="fa fa-arrow-up"></i>
                    <span>{{ $transaksiBulanIni }} pasokan</span>
                    <span class="text-muted fw-normal">bulan ini</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Total Pengiriman ke PKS -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <div class="d-flex justify-content-between align-items-center">
                <div class="q-kpi-icon q-icon-amber">
                    <i class="fa fa-truck"></i>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <svg width="68" height="34" viewBox="0 0 82 44" fill="none" class="flex-shrink-0">
                        <defs>
                            <linearGradient id="gradLight2" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.3"/>
                                <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.0"/>
                            </linearGradient>
                        </defs>
                        <path d="M2 34 C14 36, 24 22, 34 26 C44 30, 52 14, 62 18 C72 22, 76 8, 80 10 L80 42 L2 42 Z" fill="url(#gradLight2)"/>
                        <path d="M2 34 C14 36, 24 22, 34 26 C44 30, 52 14, 62 18 C72 22, 76 8, 80 10" stroke="#f59e0b" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                    <a href="{{ route('pengiriman-tbs.index') }}" class="text-muted text-decoration-none">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                </div>
            </div>
            <div class="mt-2">
                <div class="q-kpi-label">Total Pengiriman ke PKS</div>
                <div class="q-kpi-value">{{ number_format($totalBeratKirim, 0, ',', '.') }} <span class="fs-6 fw-bold text-muted">kg</span></div>
                <div class="q-kpi-trend text-success">
                    <i class="fa fa-check-circle"></i>
                    <span>{{ $jumlahPengiriman }} Pengiriman</span>
                    <span class="text-muted fw-normal">tercatat</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 4: Tagihan Petani Belum Lunas (Pemilik) / Total Tonase Keseluruhan (Petugas) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <div class="d-flex justify-content-between align-items-center">
                <div class="q-kpi-icon">
                    <i class="fa {{ $isPemilik ? 'fa-file-invoice-dollar' : 'fa-boxes' }}"></i>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <svg width="68" height="34" viewBox="0 0 82 44" fill="none" class="flex-shrink-0">
                        <path d="M2 35 C15 30, 22 18, 32 24 C42 30, 50 12, 62 18 C72 23, 76 9, 80 12 L80 42 L2 42 Z" fill="url(#gradLight1)"/>
                        <path d="M2 35 C15 30, 22 18, 32 24 C42 30, 50 12, 62 18 C72 23, 76 9, 80 12" stroke="#ea580c" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                    <a href="{{ $isPemilik ? route('pembayaran-petani.index') : route('hasil-timbang-pks.index') }}" class="text-muted text-decoration-none">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                </div>
            </div>
            <div class="mt-2">
                @if($isPemilik)
                    <div class="q-kpi-label">Tagihan Belum Lunas</div>
                    <div class="q-kpi-value text-danger">Rp {{ number_format($tagihanBelumLunas, 0, ',', '.') }}</div>
                    <div class="q-kpi-trend text-warning">
                        <i class="fa fa-clock"></i>
                        <span>{{ $jmlTagihanBelum }} pasokan</span>
                        <span class="text-muted fw-normal">menunggu bayar</span>
                    </div>
                @else
                    <div class="q-kpi-label">Total Tonase Pasokan</div>
                    <div class="q-kpi-value">{{ number_format($totalTonasePasokan, 0, ',', '.') }} <span class="fs-6 fw-bold text-muted">kg</span></div>
                    <div class="q-kpi-trend text-success">
                        <i class="fa fa-check"></i>
                        <span>{{ $stats['total_transaksi'] ?? 0 }} transaksi</span>
                        <span class="text-muted fw-normal">akumulasi</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Interactive Trend Chart + Interactive Status Donut -->
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-8">
        <div class="q-card p-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="q-kpi-icon q-icon-amber" style="width: 36px; height: 36px;">
                        <i class="fa fa-chart-line"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold mb-0">Tren Pasokan &amp; Pembelian TBS</h6>
                        <small class="text-muted">Geser titik bulat atau arahkan kursor mengikuti grafik untuk melihat detail</small>
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="q-mode-pill" role="group" aria-label="Mode Grafik">
                        <button type="button" class="q-mode-btn active" data-trend-mode="pembelian">Pembelian</button>
                        <button type="button" class="q-mode-btn" data-trend-mode="penjualan">Penjualan PKS</button>
                    </div>
                    <select id="trendPeriodSelect" class="q-chart-select" aria-label="Pilih Periode Tren">
                        @foreach($stats['chart_periods'] ?? [] as $key => $period)
                            <option value="{{ $key }}">{{ $period['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Interactive Draggable & Hoverable Area Chart -->
            <div class="position-relative pt-2 q-trend-wrap" id="trendChartWrap" style="touch-action: none;">
                <svg id="trendSvg" viewBox="0 0 700 215" class="w-100" style="width: 100%; height: auto; max-height: 225px; user-select: none;">
                    <defs>
                        <linearGradient id="qMainArea" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.32"/>
                            <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.0"/>
                        </linearGradient>
                    </defs>

                    <!-- Horizontal Grid Lines -->
                    <line x1="52" y1="28" x2="675" y2="28" stroke="#e5e7eb" stroke-dasharray="4 4"/>
                    <line x1="52" y1="73" x2="675" y2="73" stroke="#e5e7eb" stroke-dasharray="4 4"/>
                    <line x1="52" y1="118" x2="675" y2="118" stroke="#e5e7eb" stroke-dasharray="4 4"/>
                    <line x1="52" y1="165" x2="675" y2="165" stroke="#e5e7eb"/>

                    <!-- Y Axis Labels -->
                    <g id="trendYLabels">
                        <text x="6" y="32" fill="#9ca3af" font-size="11">10T</text>
                        <text x="6" y="77" fill="#9ca3af" font-size="11">7T</text>
                        <text x="6" y="122" fill="#9ca3af" font-size="11">3T</text>
                        <text x="14" y="169" fill="#9ca3af" font-size="11">0 kg</text>
                    </g>

                    <!-- Dynamic Curve Paths -->
                    <path id="trendAreaPath" d="" fill="url(#qMainArea)"/>
                    <path id="trendStrokePath" d="" fill="none" stroke="#f59e0b" stroke-width="3" stroke-linecap="round"/>

                    <!-- Subtle Data Anchor Dots -->
                    <g id="trendNodesGroup"></g>

                    <!-- Interactive Scrubber Guideline & Draggable Dot -->
                    <line id="trendGuideLine" x1="52" y1="28" x2="52" y2="165" stroke="#cbd5e1" stroke-dasharray="3 3"/>
                    <circle id="trendScrubberHalo" cx="52" cy="165" r="12" fill="rgba(245, 158, 11, 0.2)" style="pointer-events: none;"/>
                    <circle id="trendScrubberDot" cx="52" cy="165" r="6.5" fill="#f59e0b" stroke="#ffffff" stroke-width="2.5" class="q-scrubber-dot"/>

                    <!-- X Axis Labels -->
                    <g id="trendXLabels"></g>
                </svg>

                <!-- Floating Pop-up Explanation Card -->
                <div id="trendTooltip" class="q-chart-tooltip" style="opacity: 0;">
                    <div class="q-chart-tooltip-title" id="trendTipTitle">-</div>
                    <div class="d-flex justify-content-between gap-3">
                        <span class="text-light">Tonase:</span>
                        <strong id="trendTipBerat">0 kg</strong>
                    </div>
                    <div class="d-flex justify-content-between gap-3">
                        <span class="text-light">Nilai:</span>
                        <strong id="trendTipNilai">Rp 0</strong>
                    </div>
                    <div class="d-flex justify-content-between gap-3">
                        <span class="text-light">Aktivitas:</span>
                        <strong id="trendTipCount">0 transaksi</strong>
                    </div>
                    <div class="q-chart-tooltip-desc" id="trendTipDesc">
                        Geser titik bulat atau kursor di sepanjang garis tren.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right 4 Cols: Interactive Donut Chart Card -->
    <div class="col-12 col-lg-4">
        <div class="q-card p-4 h-100 d-flex flex-column justify-content-between position-relative" id="donutCardWrap">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="q-kpi-icon" style="width: 34px; height: 34px; background:#18191e; color:#fff;">
                        <i class="fa fa-chart-pie"></i>
                    </span>
                    <h6 class="fw-bold mb-0">Status Pembayaran</h6>
                </div>
                <select id="donutPeriodSelect" class="q-chart-select" aria-label="Pilih Periode Status">
                    @foreach($stats['chart_periods'] ?? [] as $key => $period)
                        <option value="{{ $key }}">{{ $period['label'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row g-3 align-items-center my-2 my-lg-auto position-relative">
                <div class="col-12 col-sm-5 text-center position-relative">
                    <svg id="donutSvg" viewBox="0 0 40 40" class="w-100" style="max-width: 150px; transform: rotate(-90deg); overflow: visible;">
                        <circle cx="20" cy="20" r="15.9155" fill="none" stroke="#e5e7eb" stroke-width="5"></circle>
                        <circle id="donutArcBelum" class="q-donut-segment" data-segment="belum"
                                cx="20" cy="20" r="15.9155" fill="none" stroke="#f59e0b" stroke-width="5"
                                stroke-dasharray="0 100" stroke-dashoffset="0"></circle>
                        <circle id="donutArcSebagian" class="q-donut-segment" data-segment="sebagian"
                                cx="20" cy="20" r="15.9155" fill="none" stroke="#fbbf24" stroke-width="5"
                                stroke-dasharray="0 100" stroke-dashoffset="0"></circle>
                        <circle id="donutArcLunas" class="q-donut-segment" data-segment="lunas"
                                cx="20" cy="20" r="15.9155" fill="none" stroke="#18191e" stroke-width="5"
                                stroke-dasharray="0 100" stroke-dashoffset="0"></circle>
                    </svg>
                    <div class="position-absolute top-50 start-50 translate-middle text-center" style="pointer-events: none;">
                        <div class="fw-bolder fs-5 text-dark" id="donutTotalCount">{{ $stats['total_transaksi'] ?? 0 }}</div>
                        <div class="text-muted" style="font-size: 0.68rem;">Transaksi</div>
                    </div>
                </div>
                <div class="col-12 col-sm-7">
                    <div class="d-flex justify-content-between align-items-center mb-1 small q-donut-legend-item" data-segment="belum">
                        <span><i class="fa fa-circle me-1" style="color: #f59e0b;"></i> Belum Bayar</span>
                        <strong id="donutPctBelum">{{ $pctBelum }}%</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1 small q-donut-legend-item" data-segment="sebagian">
                        <span><i class="fa fa-circle me-1" style="color: #fbbf24;"></i> Sebagian</span>
                        <strong id="donutPctSebagian">{{ $pctSebagian }}%</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1 small q-donut-legend-item" data-segment="lunas">
                        <span><i class="fa fa-circle me-1" style="color: #18191e;"></i> Lunas</span>
                        <strong id="donutPctLunas">{{ $pctLunas }}%</strong>
                    </div>
                </div>

                <!-- Pop-up Penjelasan Warna Status Pembayaran -->
                <div id="donutTooltip" class="q-chart-tooltip" style="opacity: 0; left: 50%; top: -12px; transform: translate(-50%, -100%);">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span id="donutTipSwatch" style="width: 10px; height: 10px; border-radius: 50%; display: inline-block;"></span>
                        <span class="q-chart-tooltip-title mb-0" id="donutTipTitle">-</span>
                    </div>
                    <div class="d-flex justify-content-between gap-3">
                        <span class="text-light">Jumlah:</span>
                        <strong id="donutTipCount">0 transaksi (0%)</strong>
                    </div>
                    <div class="d-flex justify-content-between gap-3">
                        <span class="text-light">Total Nilai:</span>
                        <strong id="donutTipNilai">Rp 0</strong>
                    </div>
                    <div class="q-chart-tooltip-desc" id="donutTipDesc">-</div>
                </div>
            </div>

            <div class="pt-3 mt-3 mt-lg-0 border-top d-flex justify-content-between align-items-center small text-muted">
                <span>Harga TBS Aktif:</span>
                <strong class="text-dark">Rp {{ number_format($hargaAktif?->harga_tbs ?? 0, 0, ',', '.') }} / kg</strong>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Bottom 3 Panels (Top Petani, Pasokan Terbaru, Distribusi PKS) -->
<div class="row g-3">
    <!-- Left Panel: Top Selling Products style -> Petani Pemasok Teratas -->
    <div class="col-12 col-lg-5">
        <div class="q-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa fa-award text-warning fs-5"></i>
                    <h6 class="fw-bold mb-0">Petani Pemasok Teratas</h6>
                </div>
                <a href="{{ route('petani.index') }}" class="text-dark fw-semibold small text-decoration-none">
                    Lihat Semua <i class="fa fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0" data-client-paginate="10">
                    <thead>
                        <tr>
                            <th>Petani Mitra</th>
                            <th class="text-center">Pasokan</th>
                            <th class="text-end">Tonase (kg)</th>
                            <th class="text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topPetani as $p)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="q-avatar-circle bg-white border text-dark d-none d-sm-inline-flex">
                                        <i class="fa fa-leaf text-warning"></i>
                                    </span>
                                    <div>
                                        <div class="fw-bold">{{ $p->nama_petani }}</div>
                                        <div class="small text-muted">{{ $p->alamat ?: 'Petani Mitra' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center fw-semibold">{{ $p->pasokan_tbs_count }}x</td>
                            <td class="text-end fw-bold">{{ number_format($p->total_netto ?? 0, 0, ',', '.') }}</td>
                            <td class="text-end text-success fw-semibold small">
                                <i class="fa fa-arrow-up"></i> Aktif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4 small">Belum ada data pasokan petani.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Middle Panel: Recent Orders style -> Transaksi Pasokan Terbaru -->
    <div class="col-12 col-lg-4">
        <div class="q-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa fa-receipt text-dark fs-5"></i>
                    <h6 class="fw-bold mb-0">Pasokan TBS Terbaru</h6>
                </div>
                <a href="{{ route('pasokan-tbs.index') }}" class="text-dark fw-semibold small text-decoration-none">
                    Lihat Semua <i class="fa fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="d-flex flex-column gap-3">
                @php
                    $avatarColors = [
                        ['bg' => '#fce7f3', 'text' => '#be185d'],
                        ['bg' => '#ede9fe', 'text' => '#6d28d9'],
                        ['bg' => '#ffedd5', 'text' => '#c2410c'],
                        ['bg' => '#dcfce7', 'text' => '#15803d'],
                    ];
                @endphp
                @forelse($pasokanTerbaru as $idx => $psk)
                @php
                    $color = $avatarColors[$idx % count($avatarColors)];
                    $nama = $psk->petani->nama_petani ?? 'Petani';
                    $initials = collect(explode(' ', $nama))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                @endphp
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <span class="q-avatar-circle" style="background-color: {{ $color['bg'] }}; color: {{ $color['text'] }};">
                            {{ $initials ?: 'PT' }}
                        </span>
                        <div>
                            <div class="fw-bold small text-dark">{{ $nama }}</div>
                            <div class="text-muted" style="font-size: 0.74rem;">{{ $psk->tanggal->format('d/m/Y') }} &bull; {{ number_format($psk->berat_netto, 0, ',', '.') }} kg</div>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold small">Rp {{ number_format($psk->nilai_pembelian, 0, ',', '.') }}</div>
                        @if($psk->status_pembayaran === 'lunas')
                            <span class="badge bg-success">Lunas</span>
                        @elseif($psk->status_pembayaran === 'dibayar_sebagian')
                            <span class="badge bg-info">Sebagian</span>
                        @else
                            <span class="badge bg-warning">Belum Bayar</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4 small">Belum ada transaksi pasokan terbaru.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right Panel: Customers by Location style -> Distribusi Tujuan PKS -->
    <div class="col-12 col-lg-3">
        <div class="q-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa fa-map-marker-alt text-warning fs-5"></i>
                        <h6 class="fw-bold mb-0">Distribusi PKS</h6>
                    </div>
                    <a href="{{ route('pks-pembeli.index') }}" class="small text-muted text-decoration-none">PKS &rarr;</a>
                </div>

                @forelse($distribusiPks as $pks)
                <div class="p-3 rounded-4 bg-white border mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="fw-bold small text-dark">{{ $pks->nama }}</div>
                        <span class="badge bg-warning">{{ $pks->pengiriman_tbs_count }} Truk</span>
                    </div>
                    <div class="small text-muted mt-1 text-truncate">
                        <i class="fa fa-map-pin me-1"></i> {{ $pks->alamat ?: 'Lokasi PKS Terdaftar' }}
                    </div>
                </div>
                @empty
                <div class="p-3 rounded-4 bg-dark text-white text-center my-3">
                    <div class="fw-bold small">PKS Tujuan Distribusi</div>
                    <div class="small text-secondary mt-1">Tambahkan pabrik pembeli untuk mulai mencatat pengiriman TBS.</div>
                </div>
                @endforelse
            </div>

            <a href="{{ route('pengiriman-tbs.index') }}" class="btn btn-outline-dark w-100 mt-2">
                Kelola Pengiriman PKS <i class="fa fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartPeriods = @json($stats['chart_periods'] ?? []);
    const formatInt = (n) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(n || 0);
    const formatRp = (n) => 'Rp ' + formatInt(n);

    // =========================================================================
    // 1. INTERACTIVE TREND AREA CHART (Draggable Scrubber + Cursor Hover)
    // =========================================================================
    const trendWrap = document.getElementById('trendChartWrap');
    const trendSvg = document.getElementById('trendSvg');
    const trendAreaPath = document.getElementById('trendAreaPath');
    const trendStrokePath = document.getElementById('trendStrokePath');
    const trendNodesGroup = document.getElementById('trendNodesGroup');
    const trendXLabels = document.getElementById('trendXLabels');
    const trendYLabels = document.getElementById('trendYLabels');
    const trendGuideLine = document.getElementById('trendGuideLine');
    const trendScrubberHalo = document.getElementById('trendScrubberHalo');
    const trendScrubberDot = document.getElementById('trendScrubberDot');
    const trendTooltip = document.getElementById('trendTooltip');
    const trendPeriodSelect = document.getElementById('trendPeriodSelect');
    const modeButtons = document.querySelectorAll('[data-trend-mode]');

    let activeTrendMode = 'pembelian';
    let activeTrendPeriod = trendPeriodSelect ? trendPeriodSelect.value : 'bulan_ini';
    let currentPoints = [];
    let isDragging = false;
    let totalPathLength = 0;

    const chartLeft = 56;
    const chartRight = 665;
    const chartTop = 32;
    const chartBottom = 165;

    function buildSmoothPath(pts) {
        if (!pts.length) return '';
        if (pts.length === 1) return `M ${pts[0].x} ${pts[0].y}`;
        let d = `M ${pts[0].x.toFixed(1)} ${pts[0].y.toFixed(1)}`;
        for (let i = 0; i < pts.length - 1; i++) {
            const p0 = pts[i];
            const p1 = pts[i + 1];
            const cx = ((p0.x + p1.x) / 2).toFixed(1);
            d += ` C ${cx} ${p0.y.toFixed(1)}, ${cx} ${p1.y.toFixed(1)}, ${p1.x.toFixed(1)} ${p1.y.toFixed(1)}`;
        }
        return d;
    }

    function formatAxisTon(kg) {
        if (kg <= 0) return '0 kg';
        if (kg >= 1000) {
            const ton = kg / 1000;
            return (Number.isInteger(ton) ? ton : ton.toFixed(1)) + 'T';
        }
        return formatInt(kg) + ' kg';
    }

    function getPointOnCurveByX(targetX) {
        if (!trendStrokePath || totalPathLength <= 0) {
            return { x: chartLeft, y: chartBottom };
        }
        let low = 0;
        let high = totalPathLength;
        let bestPt = trendStrokePath.getPointAtLength(0);
        for (let i = 0; i < 22; i++) {
            const mid = (low + high) / 2;
            const pt = trendStrokePath.getPointAtLength(mid);
            bestPt = pt;
            if (Math.abs(pt.x - targetX) < 0.5) break;
            if (pt.x < targetX) low = mid;
            else high = mid;
        }
        return bestPt;
    }

    function positionScrubberAtSvgX(rawX, showTip = true) {
        if (!currentPoints.length) return;
        const clampedX = Math.max(chartLeft, Math.min(chartRight, rawX));
        const curvePt = getPointOnCurveByX(clampedX);

        trendGuideLine.setAttribute('x1', curvePt.x.toFixed(1));
        trendGuideLine.setAttribute('x2', curvePt.x.toFixed(1));
        trendGuideLine.setAttribute('y1', curvePt.y.toFixed(1));
        trendScrubberHalo.setAttribute('cx', curvePt.x.toFixed(1));
        trendScrubberHalo.setAttribute('cy', curvePt.y.toFixed(1));
        trendScrubberDot.setAttribute('cx', curvePt.x.toFixed(1));
        trendScrubberDot.setAttribute('cy', curvePt.y.toFixed(1));

        // Find nearest bucket point to show accurate breakdown
        let nearest = currentPoints[0];
        let minDist = Math.abs(curvePt.x - nearest.x);
        currentPoints.forEach((pt) => {
            const d = Math.abs(curvePt.x - pt.x);
            if (d < minDist) {
                minDist = d;
                nearest = pt;
            }
        });

        const modeLabel = activeTrendMode === 'pembelian' ? 'Pasokan Masuk Petani' : 'Penjualan Dibayar PKS';
        document.getElementById('trendTipTitle').textContent = nearest.title + ' • ' + modeLabel;
        document.getElementById('trendTipBerat').textContent = formatInt(nearest.berat) + ' kg';
        document.getElementById('trendTipNilai').textContent = formatRp(nearest.nilai);
        document.getElementById('trendTipCount').textContent = nearest.count + ' transaksi';
        document.getElementById('trendTipDesc').textContent = nearest.count > 0
            ? 'Geser titik bulat atau kursor ke kiri/kanan untuk membandingkan rentang tanggal.'
            : 'Belum ada transaksi tercatat pada rentang tanggal ini.';

        if (showTip && trendWrap && trendTooltip) {
            const wrapRect = trendWrap.getBoundingClientRect();
            const svgRect = trendSvg.getBoundingClientRect();
            const pxX = (curvePt.x / 700) * svgRect.width + (svgRect.left - wrapRect.left);
            const pxY = (curvePt.y / 215) * svgRect.height + (svgRect.top - wrapRect.top);
            const tipW = trendTooltip.offsetWidth || 215;
            const tipH = trendTooltip.offsetHeight || 110;

            let left = pxX - tipW / 2;
            left = Math.max(8, Math.min(wrapRect.width - tipW - 8, left));
            let top = pxY - tipH - 16;
            if (top < 4) top = pxY + 18;

            trendTooltip.style.left = left + 'px';
            trendTooltip.style.top = top + 'px';
            trendTooltip.style.opacity = '1';
        }
    }

    function renderTrendChart() {
        const periodData = chartPeriods[activeTrendPeriod];
        if (!periodData) return;

        const rawSeries = periodData[activeTrendMode] || [];
        const maxBerat = Math.max(1000, ...rawSeries.map((d) => d.berat));
        const niceMax = Math.ceil(maxBerat / 1000) * 1000;

        // Update Y axis labels
        const ySteps = [niceMax, niceMax * 0.66, niceMax * 0.33, 0];
        const yCoords = [32, 77, 122, 169];
        trendYLabels.innerHTML = ySteps.map((val, idx) =>
            `<text x="6" y="${yCoords[idx]}" fill="#9ca3af" font-size="11">${formatAxisTon(val)}</text>`
        ).join('');

        // Map data points to SVG coordinates
        const stepX = rawSeries.length > 1 ? (chartRight - chartLeft) / (rawSeries.length - 1) : 0;
        currentPoints = rawSeries.map((d, i) => {
            const x = chartLeft + i * stepX;
            const ratio = niceMax > 0 ? (d.berat / niceMax) : 0;
            const y = chartBottom - ratio * (chartBottom - chartTop);
            return { ...d, x, y };
        });

        const strokeD = buildSmoothPath(currentPoints);
        const areaD = strokeD + ` L ${chartRight} ${chartBottom} L ${chartLeft} ${chartBottom} Z`;
        trendStrokePath.setAttribute('d', strokeD);
        trendAreaPath.setAttribute('d', areaD);
        totalPathLength = trendStrokePath.getTotalLength();

        trendNodesGroup.innerHTML = currentPoints.map((pt) =>
            `<circle cx="${pt.x.toFixed(1)}" cy="${pt.y.toFixed(1)}" r="3.5" fill="#ffffff" stroke="#f59e0b" stroke-width="2" style="pointer-events:none;" />`
        ).join('');

        trendXLabels.innerHTML = currentPoints.map((pt) =>
            `<text x="${pt.x.toFixed(1)}" y="194" text-anchor="middle" fill="#9ca3af" font-size="11">${pt.label}</text>`
        ).join('');

        // Place initial scrubber at highest point (or last non-zero point)
        let focusPt = currentPoints[currentPoints.length - 1] || { x: chartLeft };
        currentPoints.forEach((pt) => {
            if (pt.berat >= focusPt.berat && pt.berat > 0) focusPt = pt;
        });
        positionScrubberAtSvgX(focusPt.x, false);
    }

    function clientXToSvgX(clientX) {
        const rect = trendSvg.getBoundingClientRect();
        return ((clientX - rect.left) / rect.width) * 700;
    }

    if (trendSvg) {
        trendScrubberDot.addEventListener('pointerdown', function (e) {
            isDragging = true;
            trendScrubberDot.classList.add('dragging');
            trendScrubberDot.setPointerCapture(e.pointerId);
            positionScrubberAtSvgX(clientXToSvgX(e.clientX), true);
        });

        trendSvg.addEventListener('pointermove', function (e) {
            positionScrubberAtSvgX(clientXToSvgX(e.clientX), true);
        });

        trendSvg.addEventListener('pointerup', function () {
            isDragging = false;
            trendScrubberDot.classList.remove('dragging');
        });

        trendSvg.addEventListener('pointerleave', function () {
            if (!isDragging) {
                trendTooltip.style.opacity = '0';
            }
        });
    }

    modeButtons.forEach((btn) => {
        btn.addEventListener('click', function () {
            modeButtons.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            activeTrendMode = btn.getAttribute('data-trend-mode');
            renderTrendChart();
        });
    });

    if (trendPeriodSelect) {
        trendPeriodSelect.addEventListener('change', function () {
            activeTrendPeriod = trendPeriodSelect.value;
            renderTrendChart();
        });
    }

    renderTrendChart();

    // =========================================================================
    // 2. INTERACTIVE DONUT CHART (Hover Color Pop-up + Month Selector)
    // =========================================================================
    const donutPeriodSelect = document.getElementById('donutPeriodSelect');
    const donutTotalCount = document.getElementById('donutTotalCount');
    const donutArcBelum = document.getElementById('donutArcBelum');
    const donutArcSebagian = document.getElementById('donutArcSebagian');
    const donutArcLunas = document.getElementById('donutArcLunas');
    const donutPctBelum = document.getElementById('donutPctBelum');
    const donutPctSebagian = document.getElementById('donutPctSebagian');
    const donutPctLunas = document.getElementById('donutPctLunas');
    const donutTooltip = document.getElementById('donutTooltip');

    let activeDonutPeriod = donutPeriodSelect ? donutPeriodSelect.value : 'bulan_ini';

    const segmentMeta = {
        belum: {
            title: 'Belum Bayar (Oranye)',
            color: '#f59e0b',
            desc: 'Warna oranye menandakan pasokan TBS petani yang baru dicatat dan belum dibayarkan sama sekali.',
        },
        sebagian: {
            title: 'Dibayar Sebagian (Kuning)',
            color: '#fbbf24',
            desc: 'Warna kuning menandakan pasokan TBS yang baru dibayar sebagian (DP/cicilan) dan masih memiliki sisa tagihan.',
        },
        lunas: {
            title: 'Lunas (Hitam)',
            color: '#18191e',
            desc: 'Warna hitam menandakan transaksi pasokan TBS yang nilai pembeliannya telah dibayar lunas kepada petani.',
        },
    };

    function renderDonutChart() {
        const periodData = chartPeriods[activeDonutPeriod];
        if (!periodData || !periodData.status_pembayaran) return;
        const s = periodData.status_pembayaran;

        donutTotalCount.textContent = s.total;
        donutPctBelum.textContent = s.belum.pct + '%';
        donutPctSebagian.textContent = s.sebagian.pct + '%';
        donutPctLunas.textContent = s.lunas.pct + '%';

        donutArcBelum.setAttribute('stroke-dasharray', `${s.belum.pct} ${100 - s.belum.pct}`);
        donutArcBelum.setAttribute('stroke-dashoffset', '0');

        donutArcSebagian.setAttribute('stroke-dasharray', `${s.sebagian.pct} ${100 - s.sebagian.pct}`);
        donutArcSebagian.setAttribute('stroke-dashoffset', `-${s.belum.pct}`);

        donutArcLunas.setAttribute('stroke-dasharray', `${s.lunas.pct} ${100 - s.lunas.pct}`);
        donutArcLunas.setAttribute('stroke-dashoffset', `-${s.belum.pct + s.sebagian.pct}`);
    }

    function showDonutTooltip(segmentKey) {
        const periodData = chartPeriods[activeDonutPeriod];
        const meta = segmentMeta[segmentKey];
        if (!periodData || !meta) return;

        const segData = periodData.status_pembayaran[segmentKey];
        document.getElementById('donutTipSwatch').style.backgroundColor = meta.color;
        document.getElementById('donutTipTitle').textContent = meta.title;
        document.getElementById('donutTipCount').textContent = `${segData.count} transaksi (${segData.pct}%)`;
        document.getElementById('donutTipNilai').textContent = formatRp(segData.nilai);
        document.getElementById('donutTipDesc').textContent = meta.desc;

        document.querySelectorAll('[data-segment]').forEach((el) => {
            el.classList.toggle('is-active', el.getAttribute('data-segment') === segmentKey);
        });

        donutTooltip.style.opacity = '1';
    }

    function hideDonutTooltip() {
        document.querySelectorAll('[data-segment]').forEach((el) => el.classList.remove('is-active'));
        donutTooltip.style.opacity = '0';
    }

    document.querySelectorAll('[data-segment]').forEach((el) => {
        const key = el.getAttribute('data-segment');
        el.addEventListener('mouseenter', () => showDonutTooltip(key));
        el.addEventListener('click', () => showDonutTooltip(key));
        el.addEventListener('mouseleave', hideDonutTooltip);
    });

    if (donutPeriodSelect) {
        donutPeriodSelect.addEventListener('change', function () {
            activeDonutPeriod = donutPeriodSelect.value;
            hideDonutTooltip();
            renderDonutChart();
        });
    }

    renderDonutChart();
});
</script>
@endpush
