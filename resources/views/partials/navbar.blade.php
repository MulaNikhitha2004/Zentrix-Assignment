<nav class="layout-navbar container-xxl navbar navbar-expand-xl align-items-center bg-navbar-theme"
    id="layout-navbar">

    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
            <i class="icon-base ti tabler-menu-2 icon-md"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center justify-content-end">

        <ul class="navbar-nav flex-row align-items-center ms-auto">

            <!-- Notification -->
            <li class="nav-item dropdown me-3">
                <a class="nav-link" href="#">
                    <i class="icon-base ti tabler-bell icon-22px"></i>
                </a>
            </li>

            <!-- User -->
            <li class="nav-item dropdown">
                <a class="nav-link" href="#">
                    <span class="fw-semibold">{{ Auth::user()->name ?? 'Guest' }}</span>
                </a>
            </li>

        </ul>

    </div>
</nav>