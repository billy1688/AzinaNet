<nav class="az-sidebar" id="az-sidebar" aria-label="{{ __('core.nav.admin_navigation') }}">
    <div class="az-brand"><a href="{{ route('dashboard') }}" title="{{ __('core.nav.back_to_dashboard') }}">{{ \Illuminate\Support\Str::substr(config('app.name', 'Laravel'), 0, 1) }}<span class="az-nav-label">{{ \Illuminate\Support\Str::substr(config('app.name', 'Laravel'), 1) }}</span></a><button type="button" id="az-sidebar-toggle" class="az-icon-button az-desktop-toggle" aria-label="{{ __('core.nav.collapse_menu') }}" aria-controls="az-sidebar" aria-expanded="true" title="{{ __('core.nav.toggle_menu') }}">☰</button></div>
    <div class="az-nav-scroll">
        <a class="az-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="az-nav-icon">▦</span><span class="az-nav-label">{{ __('core.nav.dashboard') }}</span></a>
        <a class="az-nav-item {{ request()->routeIs('azinanet.tong-quan') ? 'active' : '' }}" href="{{ route('azinanet.tong-quan') }}"><span class="az-nav-icon">◎</span><span class="az-nav-label">{{ __('azinanet.nav.tong_quan') }}</span></a>
        <a class="az-nav-item {{ request()->routeIs('azinanet.luot-do.*') ? 'active' : '' }}" href="{{ route('azinanet.luot-do.index') }}"><span class="az-nav-icon">≣</span><span class="az-nav-label">{{ __('azinanet.nav.luot_do') }}</span></a>
        <a class="az-nav-item {{ request()->routeIs('azinanet.nha.*') ? 'active' : '' }}" href="{{ route('azinanet.nha.index') }}"><span class="az-nav-icon">⌂</span><span class="az-nav-label">{{ __('azinanet.nav.nha') }}</span></a>
        <a class="az-nav-item {{ request()->routeIs('azinanet.thiet-bi.*') ? 'active' : '' }}" href="{{ route('azinanet.thiet-bi.index') }}"><span class="az-nav-icon">▣</span><span class="az-nav-label">{{ __('azinanet.nav.thiet_bi') }}</span></a>
        @canany(['user.view', 'role.view', 'permission.view'])
        <div class="az-nav-group">
            <button type="button" class="az-nav-group-toggle" aria-expanded="{{ request()->routeIs('admin.*') ? 'true' : 'false' }}"><span class="az-nav-icon">⚙</span><span class="az-nav-label">{{ __('core.nav.system') }}</span><span class="az-chevron az-nav-label">⌄</span></button>
            <div class="az-nav-children" @if(!request()->routeIs('admin.*')) hidden @endif>
                @can('user.view')<a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">{{ __('core.nav.users') }}</a>@endcan
                @can('role.view')<a class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}">{{ __('core.nav.roles') }}</a>@endcan
                @can('permission.view')<a class="{{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}" href="{{ route('admin.permissions.index') }}">{{ __('core.nav.permissions') }}</a>@endcan
            </div>
        </div>
        @endcanany
    </div>
    <div class="az-sidebar-footer">
        <div class="dropdown dropup">
            <button type="button" class="az-nav-item dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('core.nav.account', ['name' => Auth::user()->name]) }}" title="{{ Auth::user()->name }}"><span class="az-nav-icon">◉</span><span class="az-nav-label text-truncate">{{ Auth::user()->name }}</span></button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">{{ __('core.nav.profile') }}</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item">{{ __('core.nav.logout') }}</button></form></li>
            </ul>
        </div>
    </div>
</nav>
