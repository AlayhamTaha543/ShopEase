<!-- resources/views/front/partials/sidebar.blade.php -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <!-- Your logo here -->
                <img src="{{ asset('assets-front/img/logo/logo.png') }}" alt="Logo" width="50" length="50">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2"> Dash It </span>
        </a>

        <a href="{{ route('admin.dashboard') }}" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Home">Home</div>
            </a>
        </li>

        <!-- Roles -->
        <li class="menu-item {{ request()->routeIs('admin.roles*') ? 'active open' : '' }}">
            <a href="{{ route('admin.roles.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-shield"></i>
                <div data-i18n="Roles">Roles</div>
            </a>
        </li>

        <!-- Users -->
        <li class="menu-item {{ request()->routeIs('admin.users*') ? 'active open' : '' }}">
            <a href="{{ route('admin.users.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Users">Users</div>
            </a>
        </li>

        <!-- Store Owners -->
        <li class="menu-item {{ request()->routeIs('admin.store-owners*') ? 'active open' : '' }}">
            <a href="{{ route('admin.store-owners.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-store"></i>
                <div data-i18n="Store Owners">Store Owners</div>
            </a>
        </li>

        <!-- Products -->
        <li class="menu-item {{ request()->routeIs('admin.products*') ? 'active open' : '' }}">
            <a href="{{ route('admin.products.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-package"></i>
                <div data-i18n="Products">Products</div>
            </a>
        </li>

        <!-- Stores -->
        <li class="menu-item {{ request()->routeIs('admin.stores*') ? 'active open' : '' }}">
            <a href="{{ route('admin.stores.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-buildings"></i>
                <div data-i18n="Stores">Stores</div>
            </a>
        </li>

        <!-- Notifications -->
        <li class="menu-item {{ request()->routeIs('admin.notifications*') ? 'active open' : '' }}">
            <a href="{{ route('admin.notifications.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-bell"></i>
                <div data-i18n="Notifications">Notifications</div>
            </a>
        </li>
    </ul>
</aside>
