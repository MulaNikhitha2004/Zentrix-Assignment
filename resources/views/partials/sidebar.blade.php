<aside id="layout-menu" class="layout-menu menu-vertical menu">

    <div class="app-brand demo">
        <a href="{{ url('/') }}" class="app-brand-link">
            <span class="app-brand-text demo menu-text fw-bold ms-3">Vuexy</span>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        <li class="menu-item {{ request()->is('/') ? 'active' : '' }}">
            <a href="{{ url('/') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-smart-home"></i>
                <div>Dashboard</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('calendar') ? 'active' : '' }}">
            <a href="{{ url('/calendar') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-calendar"></i>
                <div>Calendar</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('email') ? 'active' : '' }}">
            <a href="{{ url('/email') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-mail"></i>
                <div>Email</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('users') ? 'active' : '' }}">
            <a href="{{ url('/users') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-users"></i>
                <div>Users</div>
            </a>
        </li>

    </ul>
</aside>