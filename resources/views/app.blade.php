<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="id">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>@yield('title', 'SIPADIS - Sistem Informasi Pengepul Kelapa Sawit')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <meta name="description" content="Sistem Informasi Pencatatan Pasokan Petani, Distribusi, dan Keuangan Pengepul Kelapa Sawit Berbasis Web.">
    <meta name="msapplication-tap-highlight" content="no">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <script type="module" crossorigin src="{{ asset('template/assets/scripts/main-Df65xusa.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('template/assets/styles/main.css') }}">
    <link rel="stylesheet" href="{{ asset('template/assets/styles/quantro-theme.css') }}">
    @stack('styles')
</head>

<body>
@php
    $currentUser = auth()->user();
    $waktuAcuan = session('login_at')
        ? \Carbon\Carbon::parse(session('login_at'))->timezone('Asia/Jakarta')
        : now('Asia/Jakarta');
    $hour = (int) $waktuAcuan->format('H');
    $sapaanWaktu = match (true) {
        $hour >= 4 && $hour < 11  => 'Selamat Pagi',
        $hour >= 11 && $hour < 15 => 'Selamat Siang',
        $hour >= 15 && $hour < 18 => 'Selamat Sore',
        default                   => 'Selamat Malam',
    };

    $countPetaniAktif     = \App\Models\Petani::where('status_aktif', true)->count();
    $countPasokanBelum    = \App\Models\PasokanTbs::where('status_pembayaran', '!=', 'lunas')->count();
    $countPengirimanAktif = \App\Models\PengirimanTbs::where('status_pengiriman', 'dikirim')->count();
    $countPiutangPks      = \App\Models\HasilTimbangPks::where('status_penerimaan', '!=', 'lunas')->count();
@endphp

    <div class="app-container app-theme-white body-tabs-shadow fixed-sidebar fixed-header" id="appContainer">
        <!-- Mobile Backdrop -->
        <div class="m-sidebar-backdrop no-print" id="mSidebarBackdrop"></div>

        <!-- Mobile Top Bar (< 992px) -->
        <div class="m-mobile-topbar no-print">
            <a href="{{ url('/') }}" class="m-brand-link">
                <span class="m-brand-name">SIPADIS</span>
            </a>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="mMobileMenuBtn" aria-label="Buka Menu">
                <i class="fa fa-bars"></i>
            </button>
        </div>

        <div class="app-main">
            <!-- Left Sidebar (Merivo Structure) -->
            <div class="app-sidebar sidebar-shadow no-print">
                <div class="scrollbar-sidebar">
                    <!-- Top & Middle Navigation Wrapper -->
                    <div>
                        <!-- 1. Top Brand Wordmark + Collapse Button -->
                        <div class="m-brand-row">
                            <a href="{{ url('/') }}" class="m-brand-link">
                                <span class="m-brand-name">SIPADIS</span>
                            </a>
                            <button type="button" class="m-collapse-btn" id="mSidebarToggleBtn" title="Sembunyikan Sidebar" aria-label="Tutup atau Sembunyikan Sidebar">
                                <i class="fa fa-outdent m-collapse-icon-desktop"></i>
                                <i class="fa fa-times m-collapse-icon-mobile"></i>
                            </button>
                        </div>

                        <!-- 3. Primary Navigation Menu -->
                        <ul class="m-nav-list">
                            <li class="m-nav-item">
                                <a href="{{ url('/') }}" class="m-nav-link {{ request()->is('/') ? 'active' : '' }}">
                                    <span class="m-nav-link-left">
                                        <i class="fa fa-th-large m-nav-icon"></i>
                                        <span>Dashboard</span>
                                    </span>
                                </a>
                            </li>

                            <li class="m-nav-item">
                                <a href="{{ route('pasokan-tbs.index') }}" class="m-nav-link {{ request()->routeIs('pasokan-tbs.*') ? 'active' : '' }}">
                                    <span class="m-nav-link-left">
                                        <i class="fa fa-weight-hanging m-nav-icon"></i>
                                        <span>Pasokan TBS</span>
                                    </span>
                                    @if($countPasokanBelum > 0)
                                        <span class="m-nav-badge">{{ $countPasokanBelum }}</span>
                                    @endif
                                </a>
                            </li>

                            <li class="m-nav-item">
                                <a href="{{ route('petani.index') }}" class="m-nav-link {{ request()->routeIs('petani.*') ? 'active' : '' }}">
                                    <span class="m-nav-link-left">
                                        <i class="fa fa-users m-nav-icon"></i>
                                        <span>Petani Mitra</span>
                                    </span>
                                    <span class="m-nav-badge">{{ $countPetaniAktif }}</span>
                                </a>
                            </li>

                            <li class="m-nav-item">
                                <a href="{{ route('pengiriman-tbs.index') }}" class="m-nav-link {{ request()->routeIs('pengiriman-tbs.*') ? 'active' : '' }}">
                                    <span class="m-nav-link-left">
                                        <i class="fa fa-truck m-nav-icon"></i>
                                        <span>Pengiriman TBS ke PKS</span>
                                    </span>
                                    @if($countPengirimanAktif > 0)
                                        <span class="m-nav-badge">{{ $countPengirimanAktif }}</span>
                                    @endif
                                </a>
                            </li>

                            <li class="m-nav-item">
                                <a href="{{ route('hasil-timbang-pks.index') }}" class="m-nav-link {{ request()->routeIs('hasil-timbang-pks.*') ? 'active' : '' }}">
                                    <span class="m-nav-link-left">
                                        <i class="fa fa-file-invoice-dollar m-nav-icon"></i>
                                        <span>Hasil Timbang PKS</span>
                                    </span>
                                </a>
                            </li>

                            <li class="m-nav-item">
                                <a href="{{ route('pks-pembeli.index') }}" class="m-nav-link {{ request()->routeIs('pks-pembeli.*') ? 'active' : '' }}">
                                    <span class="m-nav-link-left">
                                        <i class="fa fa-industry m-nav-icon"></i>
                                        <span>PKS / Pembeli</span>
                                    </span>
                                </a>
                            </li>
                        </ul>

                        <!-- 4. Grouped Section: Keuangan & Harga (Only for Pemilik) -->
                        @if(!$currentUser || $currentUser->isPemilik())
                            <div class="m-section-divider"></div>
                            <div class="m-section-header">
                                <span class="m-section-header-left">
                                    <i class="fa fa-chevron-down" style="font-size: 0.65rem;"></i>
                                    <span>Keuangan & Harga</span>
                                </span>
                                <a href="{{ route('harga-beli.create') }}" class="m-section-add" title="Tetapkan Harga Baru">
                                    <i class="fa fa-plus"></i>
                                </a>
                            </div>
                            <ul class="m-subnav-list">
                                <li class="m-nav-item">
                                    <a href="{{ route('harga-beli.index') }}" class="m-nav-link {{ request()->routeIs('harga-beli.*') ? 'active' : '' }}">
                                        <span class="m-nav-link-left">
                                            <i class="fa fa-tags m-nav-icon"></i>
                                            <span>Harga Beli Harian</span>
                                        </span>
                                        <i class="fa fa-external-link-alt text-muted" style="font-size: 0.68rem;"></i>
                                    </a>
                                </li>
                                <li class="m-nav-item">
                                    <a href="{{ route('pembayaran-petani.index') }}" class="m-nav-link {{ request()->routeIs('pembayaran-petani.*') ? 'active' : '' }}">
                                        <span class="m-nav-link-left">
                                            <i class="fa fa-money-bill-wave m-nav-icon"></i>
                                            <span>Pembayaran Petani</span>
                                        </span>
                                        @if($countPasokanBelum > 0)
                                            <span class="m-nav-badge">{{ $countPasokanBelum }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="m-nav-item">
                                    <a href="{{ route('penerimaan-pks.index') }}" class="m-nav-link {{ request()->routeIs('penerimaan-pks.*') ? 'active' : '' }}">
                                        <span class="m-nav-link-left">
                                            <i class="fa fa-wallet m-nav-icon"></i>
                                            <span>Penerimaan Dana PKS</span>
                                        </span>
                                        @if($countPiutangPks > 0)
                                            <span class="m-nav-badge">{{ $countPiutangPks }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="m-nav-item">
                                    <a href="{{ route('biaya-operasional.index') }}" class="m-nav-link {{ request()->routeIs('biaya-operasional.*') ? 'active' : '' }}">
                                        <span class="m-nav-link-left">
                                            <i class="fa fa-receipt m-nav-icon"></i>
                                            <span>Biaya Operasional</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>

                            <!-- 5. Grouped Section: Laporan (Only for Pemilik) -->
                            <div class="m-section-header">
                                <span class="m-section-header-left">
                                    <i class="fa fa-chevron-down" style="font-size: 0.65rem;"></i>
                                    <span>Laporan</span>
                                </span>
                            </div>
                            <ul class="m-subnav-list">
                                <li class="m-nav-item">
                                    <a href="{{ route('laporan.pasokan') }}" class="m-nav-link {{ request()->routeIs('laporan.pasokan') ? 'active' : '' }}">
                                        <span class="m-nav-link-left">
                                            <i class="fa fa-file-alt m-nav-icon"></i>
                                            <span>Laporan Pasokan</span>
                                        </span>
                                    </a>
                                </li>
                                <li class="m-nav-item">
                                    <a href="{{ route('laporan.pengiriman') }}" class="m-nav-link {{ request()->routeIs('laporan.pengiriman') ? 'active' : '' }}">
                                        <span class="m-nav-link-left">
                                            <i class="fa fa-clipboard-list m-nav-icon"></i>
                                            <span>Pengiriman & Rafaksi</span>
                                        </span>
                                    </a>
                                </li>
                                <li class="m-nav-item">
                                    <a href="{{ route('laporan.laba-rugi') }}" class="m-nav-link {{ request()->routeIs('laporan.laba-rugi') ? 'active' : '' }}">
                                        <span class="m-nav-link-left">
                                            <i class="fa fa-chart-pie m-nav-icon"></i>
                                            <span>Arus Kas & Laba-Rugi</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        @endif
                    </div>

                    <!-- 6. Bottom User Profile + Settings + Log Out Box (Merivo Bottom-Left Card) -->
                    <div class="m-sidebar-footer">
                        @auth
                            <a href="{{ route('profile.edit') }}" class="m-user-card {{ request()->routeIs('profile.*') ? 'active' : '' }}" title="Ubah Nama & Foto Profil">
                                <div class="m-user-info">
                                    <img src="{{ $currentUser->foto_profil_url }}" alt="Foto Profil" class="m-user-avatar">
                                    <div class="overflow-hidden">
                                        <div class="m-user-name">{{ $currentUser->name }}</div>
                                        <div class="m-user-role">
                                            {{ $currentUser->isPemilik() ? 'Pemilik Usaha (Admin)' : 'Petugas Operasional' }}
                                        </div>
                                    </div>
                                </div>
                                <i class="fa fa-pen text-muted small"></i>
                            </a>
                        @else
                            <div class="m-user-card">
                                <div class="m-user-info">
                                    <img src="{{ asset('template/assets/images/avatars/1.jpg') }}" alt="Foto Profil" class="m-user-avatar">
                                    <div class="overflow-hidden">
                                        <div class="m-user-name">Admin Pengepul</div>
                                        <div class="m-user-role">Pengelola SIPADIS</div>
                                    </div>
                                </div>
                            </div>
                        @endauth

                        @if(!$currentUser || $currentUser->isPemilik())
                            <a href="{{ route('harga-beli.index') }}" class="m-footer-action">
                                <i class="fa fa-cog text-muted"></i>
                                <span>Pengaturan Harga</span>
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="m-footer-action">
                                <i class="fa fa-id-badge text-muted"></i>
                                <span>Sesi Petugas Aktif</span>
                            </a>
                        @endif

                        @auth
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="m-footer-action m-logout-btn">
                                    <i class="fa fa-sign-out-alt"></i>
                                    <span>Log Out / Keluar</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="m-footer-action">
                                <i class="fa fa-sign-in-alt"></i>
                                <span>Masuk</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="app-main__outer">
                <div class="app-main__inner">
                    <!-- Dynamic Welcome Greeting Header ("Welcome Back, Liam" style) -->
                    <div class="m-welcome-bar no-print">
                        <div class="d-flex align-items-start gap-3">
                            <button type="button" class="m-expand-sidebar-btn mt-1" id="mDesktopExpandBtn" title="Tampilkan Sidebar">
                                <i class="fa fa-bars"></i>
                            </button>
                            <div>
                                <h1 class="m-welcome-title">
                                    {{ $sapaanWaktu }}, Selamat Datang Kembali, {{ $currentUser->name ?? 'Pengelola' }} 👋
                                </h1>
                                <div class="m-welcome-sub">
                                    @if($currentUser && $currentUser->isPemilik())
                                        <span class="m-role-pill m-role-pemilik">
                                            Sesi Pemilik Usaha
                                        </span>
                                        <span>Pantau performa pasokan petani, harga TBS, dan distribusi PKS hari ini.</span>
                                    @else
                                        <span class="m-role-pill m-role-petugas">
                                            <i class="fa fa-user-check"></i> Sesi Petugas Operasional
                                        </span>
                                        <span>Selamat bertugas! Siap mencatat timbangan pasokan TBS dan pengiriman ke PKS.</span>
                                    @endif
                                    <span class="text-muted">&bull; {{ $waktuAcuan->format('d M Y, H:i') }} WIB</span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <form action="{{ route('pasokan-tbs.index') }}" method="GET" class="d-none d-md-flex">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari transaksi...">
                                </div>
                            </form>
                        </div>
                    </div>

                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('appContainer');
            const mobileBtn = document.getElementById('mMobileMenuBtn');
            const toggleBtn = document.getElementById('mSidebarToggleBtn');
            const expandBtn = document.getElementById('mDesktopExpandBtn');
            const backdrop = document.getElementById('mSidebarBackdrop');

            if (!container) return;

            function openMobileDrawer() {
                container.classList.add('sidebar-mobile-open');
                document.body.classList.add('m-drawer-open');
            }

            function closeMobileDrawer() {
                container.classList.remove('sidebar-mobile-open');
                document.body.classList.remove('m-drawer-open');
            }

            if (mobileBtn) {
                mobileBtn.addEventListener('click', function () {
                    if (container.classList.contains('sidebar-mobile-open')) {
                        closeMobileDrawer();
                    } else {
                        openMobileDrawer();
                    }
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeMobileDrawer);
            }

            document.querySelectorAll('.app-sidebar a[href]').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 992) {
                        closeMobileDrawer();
                    }
                });
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992) {
                    closeMobileDrawer();
                }
            });

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    if (window.innerWidth < 992) {
                        closeMobileDrawer();
                    } else {
                        container.classList.toggle('m-sidebar-collapsed');
                    }
                });
            }

            if (expandBtn) {
                expandBtn.addEventListener('click', function () {
                    container.classList.remove('m-sidebar-collapsed');
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeMobileDrawer();
                }
            });

            // Client-side 10-row pagination for interactive/detail tables
            document.querySelectorAll('table[data-client-paginate]').forEach(function (table) {
                const perPage = parseInt(table.getAttribute('data-client-paginate'), 10) || 10;
                const tbody = table.tBodies && table.tBodies[0];
                if (!tbody) return;

                const rows = Array.from(tbody.querySelectorAll('tr')).filter(function (row) {
                    return !(row.cells.length === 1 && row.cells[0].hasAttribute('colspan'));
                });

                if (rows.length <= perPage) return;

                let currentPage = 1;
                const totalPages = Math.ceil(rows.length / perPage);
                const wrapper = table.closest('.table-responsive') || table;
                const navContainer = document.createElement('div');
                navContainer.className = 'q-pagination-bar no-print';
                wrapper.parentNode.insertBefore(navContainer, wrapper.nextSibling);

                function renderPage(page) {
                    currentPage = Math.max(1, Math.min(totalPages, page));
                    const start = (currentPage - 1) * perPage;
                    const end = Math.min(start + perPage, rows.length);

                    rows.forEach(function (row, idx) {
                        row.style.display = (idx >= start && idx < end) ? '' : 'none';
                    });

                    let pagesHtml = '';
                    pagesHtml += '<li class="page-item ' + (currentPage === 1 ? 'disabled' : '') + '">'
                        + '<button type="button" class="page-link" data-page="' + (currentPage - 1) + '" aria-label="Sebelumnya">&lsaquo;</button></li>';

                    for (let p = 1; p <= totalPages; p++) {
                        pagesHtml += '<li class="page-item ' + (p === currentPage ? 'active' : '') + '">'
                            + '<button type="button" class="page-link" data-page="' + p + '">' + p + '</button></li>';
                    }

                    pagesHtml += '<li class="page-item ' + (currentPage === totalPages ? 'disabled' : '') + '">'
                        + '<button type="button" class="page-link" data-page="' + (currentPage + 1) + '" aria-label="Berikutnya">&rsaquo;</button></li>';

                    navContainer.innerHTML =
                        '<div class="q-pagination-info">Menampilkan <strong>' + (start + 1) + '&ndash;' + end + '</strong> dari <strong>' + rows.length + '</strong> data</div>'
                        + '<nav aria-label="Navigasi Halaman Tabel"><ul class="pagination q-pagination mb-0">' + pagesHtml + '</ul></nav>';

                    navContainer.querySelectorAll('button[data-page]').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            const targetPage = parseInt(btn.getAttribute('data-page'), 10);
                            if (targetPage >= 1 && targetPage <= totalPages && targetPage !== currentPage) {
                                renderPage(targetPage);
                            }
                        });
                    });
                }

                renderPage(1);
            });

            // Custom responsive dropdown replacement for native <select> popups
            const customSelects = [];

            function closeAllCustomSelects(exceptWrap) {
                customSelects.forEach(function (item) {
                    if (item.wrap !== exceptWrap) {
                        item.wrap.classList.remove('is-open', 'open-up');
                        item.trigger.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            document.querySelectorAll('select.form-select, select.q-chart-select').forEach(function (select) {
                if (select.dataset.nativeSelect !== undefined || select.closest('.q-select-wrap')) return;

                const isPill = select.classList.contains('q-chart-select');
                const wrap = document.createElement('div');
                wrap.className = 'q-select-wrap' + (isPill ? ' q-select-wrap--pill' : '');

                select.parentNode.insertBefore(wrap, select);
                wrap.appendChild(select);
                select.classList.add('q-select-native');
                select.setAttribute('tabindex', '-1');

                const trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'q-select-trigger';
                trigger.setAttribute('aria-haspopup', 'listbox');
                trigger.setAttribute('aria-expanded', 'false');
                if (select.getAttribute('aria-label')) {
                    trigger.setAttribute('aria-label', select.getAttribute('aria-label'));
                }

                const triggerText = document.createElement('span');
                triggerText.className = 'q-select-trigger-text';
                const chevron = document.createElement('i');
                chevron.className = 'fa fa-chevron-down q-select-chevron';
                trigger.appendChild(triggerText);
                trigger.appendChild(chevron);

                const menu = document.createElement('div');
                menu.className = 'q-select-menu';
                menu.setAttribute('role', 'listbox');

                wrap.appendChild(trigger);
                wrap.appendChild(menu);

                function renderOptions() {
                    const selectedOpt = select.options[select.selectedIndex] || select.options[0];
                    triggerText.textContent = selectedOpt ? selectedOpt.textContent.trim() : '';

                    menu.innerHTML = '';
                    Array.from(select.options).forEach(function (opt, idx) {
                        const optBtn = document.createElement('button');
                        optBtn.type = 'button';
                        optBtn.className = 'q-select-option' + (idx === select.selectedIndex ? ' is-selected' : '');
                        optBtn.setAttribute('role', 'option');
                        optBtn.setAttribute('aria-selected', idx === select.selectedIndex ? 'true' : 'false');
                        if (opt.disabled) {
                            optBtn.disabled = true;
                        }

                        const labelSpan = document.createElement('span');
                        labelSpan.textContent = opt.textContent.trim();
                        optBtn.appendChild(labelSpan);

                        if (idx === select.selectedIndex) {
                            const check = document.createElement('i');
                            check.className = 'fa fa-check q-select-check';
                            optBtn.appendChild(check);
                        }

                        optBtn.addEventListener('click', function () {
                            if (opt.disabled) return;
                            const changed = select.selectedIndex !== idx;
                            select.selectedIndex = idx;
                            select.value = opt.value;
                            renderOptions();
                            wrap.classList.remove('is-open', 'open-up');
                            trigger.setAttribute('aria-expanded', 'false');
                            if (changed) {
                                select.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        });

                        menu.appendChild(optBtn);
                    });
                }

                renderOptions();
                select.addEventListener('change', renderOptions);

                trigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const willOpen = !wrap.classList.contains('is-open');
                    closeAllCustomSelects(wrap);
                    if (willOpen) {
                        const rect = trigger.getBoundingClientRect();
                        const spaceBelow = window.innerHeight - rect.bottom;
                        const spaceAbove = rect.top;
                        wrap.classList.toggle('open-up', spaceBelow < 220 && spaceAbove > spaceBelow);
                        wrap.classList.add('is-open');
                        trigger.setAttribute('aria-expanded', 'true');
                    } else {
                        wrap.classList.remove('is-open', 'open-up');
                        trigger.setAttribute('aria-expanded', 'false');
                    }
                });

                customSelects.push({ wrap: wrap, trigger: trigger });
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('.q-select-wrap')) {
                    closeAllCustomSelects(null);
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeAllCustomSelects(null);
                }
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
