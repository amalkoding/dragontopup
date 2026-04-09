<div class="main-sidebar sidebar-style-2">
  <aside id="sidebar-wrapper">
    <div class="sidebar-brand">
      <a href="{{ route('dashboard') }}">DT</a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
      <a href="{{ route('dashboard') }}">DT</a>
    </div>
    <ul class="sidebar-menu">
      <li class="menu-header">Dashboard</li>
      <li class="{{ Request::is('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
          <i class="fas fa-fire"></i> <span>Dashboard</span>
        </a>
      </li>

      <li class="menu-header">Management</li>
      <li class="{{ Request::is('topup-packages*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('topup-packages.index') }}"><i class="fas fa-box"></i> <span>Topup Packages</span></a>
      </li>
      <li class="{{ Request::is('topup-histories*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('topup-histories.index') }}"><i class="fas fa-history"></i> <span>Topup History</span></a>
      </li>
      <li class="{{ Request::is('users*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('users.index') }}"><i class="fas fa-users"></i> <span>User Management</span></a>
      </li>

    </ul>
  </aside>
</div>
