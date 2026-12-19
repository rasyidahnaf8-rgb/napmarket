<!--begin::Header-->
<nav class="app-header navbar navbar-expand bg-body">
  <div class="container-fluid">
    <!-- Tombol toggle sidebar -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a
          class="nav-link"
          data-lte-toggle="sidebar"
          href="#"
          role="button"
          aria-label="Toggle sidebar"
        >
          <i class="bi bi-list"></i>
        </a>
      </li>
      <li class="nav-item d-none d-md-block">
        <a href="{{ route('home') }}" class="nav-link fw-semibold">
          POS Laravel
        </a>
      </li>
    </ul>

    <!-- Tombol utilitas navbar kanan -->
    <ul class="navbar-nav ms-auto">
      <!-- Toggle layar penuh -->
      <li class="nav-item">
        <a
          class="nav-link"
          href="#"
          data-lte-toggle="fullscreen"
          aria-label="Layar penuh"
        >
          <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
          <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
        </a>
      </li>

      <!-- Toggle mode warna (Light / Dark / Auto) -->
      <li class="nav-item dropdown">
        <a
          class="nav-link"
          href="#"
          id="bd-theme"
          aria-label="Ubah tema warna"
          data-bs-toggle="dropdown"
          aria-expanded="false"
        >
          <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
          <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
          <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
        </a>
        <ul
          class="dropdown-menu dropdown-menu-end"
          aria-labelledby="bd-theme"
          style="--bs-dropdown-min-width: 8rem"
        >
          <li>
            <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
              <i class="bi bi-sun-fill me-2"></i> Light
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>
          <li>
            <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
              <i class="bi bi-moon-fill me-2"></i> Dark
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>
          <li>
            <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
              <i class="bi bi-circle-half me-2"></i> Auto
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
<!--end::Header-->

<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!-- Brand / Logo mengarah ke halaman utama -->
  <div class="sidebar-brand">
    <a href="{{ route('home') }}" class="brand-link">
      <img
        src="{{ asset('assets/assets/img/AdminLTELogo.png') }}"
        alt="POS Laravel Logo"
        class="brand-image opacity-75 shadow"
      />
      <span class="brand-text fw-light">POS Laravel</span>
    </a>
  </div>

  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2" aria-label="Navigasi utama">
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        data-accordion="false"
        id="navigation"
      >
        <!-- Dashboard -->
        <li class="nav-item">
          <a href="{{ route('home') }}" class="nav-link {{ request()->is('/') || request()->is('dashboard') ? 'active' : '' }}">
            <i class="nav-icon bi bi-speedometer2"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Grup Master Data -->
        <li class="nav-item {{ request()->is('categories*', 'products*', 'members*', 'users*') ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ request()->is('categories*', 'products*', 'members*', 'users*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-database"></i>
            <p>
              Master Data
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="{{ Route::has('categories.index') ? route('categories.index') : '#' }}" class="nav-link {{ request()->is('categories*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-tags"></i>
                <p>Categories</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('products.index') }}" class="nav-link {{ request()->is('products*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-box-seam"></i>
                <p>Products</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ Route::has('members.index') ? route('members.index') : '#' }}" class="nav-link {{ request()->is('members*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-people"></i>
                <p>Members</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ Route::has('users.index') ? route('users.index') : '#' }}" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-person-badge"></i>
                <p>Users</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Transactions -->
        <li class="nav-item">
          <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->is('transactions*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-cart-check"></i>
            <p>Transactions</p>
          </a>
        </li>

        <!-- Grup Reports -->
        <li class="nav-item {{ request()->is('reports*') ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ request()->is('reports*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-bar-chart-line"></i>
            <p>
              Reports
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="{{ route('reports.sales') }}" class="nav-link {{ request()->is('reports/sales*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-graph-up"></i>
                <p>Laporan Penjualan</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('reports.stock') }}" class="nav-link {{ request()->is('reports/stock*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-clipboard-data"></i>
                <p>Laporan Stok Produk</p>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>
  </div>
  <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->
