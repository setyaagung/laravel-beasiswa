<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo ">
        <a href="#" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('assets/img/logo.png') }}" alt="" width="50">
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2 text-uppercase">SISPB</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Portal</span></li>
        @if (Auth::user()->role == 'admin')
        <!-- Dashboards -->
        <x-sidebar-link :active="request()->routeIs('dashboard')">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Basic">Dashboard</div>
            </a>
        </x-sidebar-link>
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Main Menu</span></li>
        <!-- Layouts -->
        <li
            class="menu-item {{ request()->routeIs(['kriteria.*','subkriteria.*','tahun-ajaran.*','mahasiswa.*']) ? 'active open':'' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-list-ul"></i>
                <div data-i18n="Master Data">Master Data</div>
            </a>
            <ul class="menu-sub">
                <x-sidebar-link :active="request()->routeIs('kriteria.*')">
                    <a href="{{ route('kriteria.index') }}" class="menu-link">
                        <div data-i18n="Kriteria">Kriteria</div>
                    </a>
                </x-sidebar-link>
                <x-sidebar-link :active="request()->routeIs('subkriteria.*')">
                    <a href="{{ route('subkriteria.index') }}" class="menu-link">
                        <div data-i18n="Subkriteria">Sub Kriteria</div>
                    </a>
                </x-sidebar-link>
                <x-sidebar-link :active="request()->routeIs('tahun-ajaran.*')">
                    <a href="{{ route('tahun-ajaran.index') }}" class="menu-link">
                        <div data-i18n="Tahun Ajaran">Tahun Ajaran</div>
                    </a>
                </x-sidebar-link>
                <x-sidebar-link :active="request()->routeIs('mahasiswa.*')">
                    <a href="{{ route('mahasiswa.index') }}" class="menu-link">
                        <div data-i18n="Mahasiswa">Mahasiswa</div>
                    </a>
                </x-sidebar-link>
            </ul>
        </li>
        <x-sidebar-link :active="request()->routeIs('beasiswa.*')">
            <a href="{{ route('beasiswa.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book-content"></i>
                <div data-i18n="Basic">Beasiswa</div>
            </a>
        </x-sidebar-link>
        <x-sidebar-link :active="request()->routeIs('perhitungan.*')">
            <a href="{{ route('perhitungan.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-calculator"></i>
                <div data-i18n="Basic">Perhitungan</div>
            </a>
        </x-sidebar-link>
        <x-sidebar-link :active="request()->routeIs('user.*')">
            <a href="{{ route('user.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Basic">User</div>
            </a>
        </x-sidebar-link>
        @endif
    </ul>

</aside>