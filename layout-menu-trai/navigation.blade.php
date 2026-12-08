<nav class="az-sidebar" id="az-sidebar" aria-label="Điều hướng quản trị">
    <div class="az-brand"><a href="{{ route('dashboard') }}" title="Về Tổng quan">A<span class="az-nav-label">zinaShield</span></a><button type="button" id="az-sidebar-toggle" class="az-icon-button az-desktop-toggle" aria-label="Thu gọn menu" aria-controls="az-sidebar" aria-expanded="true" title="Thu gọn/mở rộng menu">☰</button></div>
    <div class="az-nav-scroll">
        <a class="az-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="az-nav-icon">▦</span><span class="az-nav-label">Tổng quan</span></a>
        @canany(['user.view', 'role.view', 'permission.view'])
        <div class="az-nav-group">
            <button type="button" class="az-nav-group-toggle" aria-expanded="{{ request()->routeIs('admin.*') ? 'true' : 'false' }}"><span class="az-nav-icon">⚙</span><span class="az-nav-label">Hệ thống</span><span class="az-chevron az-nav-label">⌄</span></button>
            <div class="az-nav-children" @if(!request()->routeIs('admin.*')) hidden @endif>
                @can('user.view')<a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Người dùng</a>@endcan
                @can('role.view')<a class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}">Vai trò</a>@endcan
                @can('permission.view')<a class="{{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}" href="{{ route('admin.permissions.index') }}">Quyền truy cập</a>@endcan
            </div>
        </div>
        @endcanany
    </div>
    <div class="az-sidebar-footer">
        <div class="dropdown dropup">
            <button type="button" class="az-nav-item dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Tài khoản: {{ Auth::user()->name }}" title="{{ Auth::user()->name }}"><span class="az-nav-icon">◉</span><span class="az-nav-label text-truncate">{{ Auth::user()->name }}</span></button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Hồ sơ</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item">Đăng xuất</button></form></li>
            </ul>
        </div>
    </div>
</nav>
