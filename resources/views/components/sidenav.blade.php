<!-- Sidenav Menu Start -->
<div class="sidenav-menu">

    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="logo">
        <span class="logo-light">
            <span class="logo-lg"><img src="{{ asset('assets/images/logo.png') }}" alt="logo"></span>
            <span class="logo-sm text-center"><img src="{{ asset('assets/images/logo-sm.png') }}" alt="small logo"></span>
        </span>

        <span class="logo-dark">
            <span class="logo-lg"><img src="{{ asset('assets/images/logo-dark.png') }}" alt="dark logo"></span>
            <span class="logo-sm text-center"><img src="{{ asset('assets/images/logo-sm.png') }}"
                    alt="small logo"></span>
        </span>
    </a>

    <!-- Sidebar Hover Menu Toggle Button -->
    <button class="button-sm-hover">
        <i class="ti ti-circle align-middle"></i>
    </button>

    <!-- Full Sidebar Menu Close Button -->
    <button class="button-close-fullsidebar">
        <i class="ti ti-x align-middle"></i>
    </button>

    <div data-simplebar>

        <!--- Sidenav Menu -->
        <ul class="side-nav">

            <li class="side-nav-title">Main</li>

            <li class="side-nav-item">
                <a href="{{ route('dashboard') }}"
                    class="side-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="ti ti-dashboard"></i></span>
                    <span class="menu-text"> Dashboard </span>
                </a>
            </li>

            @canany(['categories:view', 'products:view'])
                <li class="side-nav-title mt-2">Products</li>
            @endcanany

            @can('categories:view')
                <li class="side-nav-item">
                    <a href="{{ route('categories.index') }}"
                        class="side-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="ti ti-category-2"></i></span>
                        <span class="menu-text"> Kategori </span>
                    </a>
                </li>
            @endcan

            @can('products:view')
                <li class="side-nav-item">
                    <a href="{{ route('products.index') }}"
                        class="side-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="ti ti-package"></i></span>
                        <span class="menu-text"> Produk </span>
                    </a>
                </li>
            @endcan


            @canany(['orders:view', 'orders:manage'])
                <li class="side-nav-title mt-2">Pesanan</li>
            @endcanany

            @canany(['orders:view', 'orders:manage'])
                <li class="side-nav-item">
                    <a href="{{ route('orders.index') }}"
                        class="side-nav-link {{ request()->routeIs('orders.index') || request()->routeIs('orders.show') || request()->routeIs('orders.create') || request()->routeIs('orders.edit') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="ti ti-shopping-cart"></i></span>
                        <span class="menu-text">
                            {{ auth()->user()->can('orders:manage') ? 'Semua Pesanan' : 'Pesanan Saya' }} </span>
                    </a>
                </li>
            @endcanany

            @can('orders:view')
                <li class="side-nav-item">
                    <a href="{{ route('orders.history') }}"
                        class="side-nav-link {{ request()->routeIs('orders.history') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="ti ti-history"></i></span>
                        <span class="menu-text"> Riwayat </span>
                    </a>
                </li>
            @endcan

            @canany(['roles:view', 'users:view'])
                <li class="side-nav-title mt-2">Access Control</li>
            @endcanany

            @can('roles:view')
                <li class="side-nav-item">
                    <a href="{{ route('roles.index') }}"
                        class="side-nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="ti ti-shield-lock-filled"></i></span>
                        <span class="menu-text"> Roles </span>
                    </a>
                </li>
            @endcan

            @can('users:view')
                <li class="side-nav-item">
                    <a href="{{ route('users.index') }}"
                        class="side-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="ti ti-users-group"></i></span>
                        <span class="menu-text"> Users </span>
                    </a>
                </li>
            @endcan

        </ul>

        <div class="clearfix"></div>
    </div>
</div>
<!-- Sidenav Menu End -->
