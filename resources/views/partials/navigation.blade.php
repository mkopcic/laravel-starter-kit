<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="{{ route('dashboard') }}">
                <strong>{{ config('app.name') }}</strong>
            </a>
        </h1>

        <div class="navbar-nav flex-row d-lg-none">
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
                    <span class="avatar avatar-sm">{{ substr(auth()->user()->name, 0, 1) }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="{{ route('logout') }}" class="dropdown-item"
                       onclick="event.preventDefault(); document.getElementById('mobile-logout-form').submit();">
                        <i class="ti ti-logout me-2"></i> Sign out
                    </a>
                    <form id="mobile-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </div>
            </div>
        </div>

        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-home"></i></span>
                        <span class="nav-link-title">Dashboard</span>
                    </a>
                </li>

                @can('media.view')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('media.*') ? 'active' : '' }}" href="{{ route('media.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-photo"></i></span>
                        <span class="nav-link-title">Media</span>
                    </a>
                </li>
                @endcan

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-settings"></i></span>
                        <span class="nav-link-title">Settings</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('ai.*') ? 'active' : '' }}" href="{{ route('ai.chat') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-robot"></i></span>
                        <span class="nav-link-title">AI Assistant</span>
                    </a>
                </li>

                @role('Administrator')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-users"></i></span>
                        <span class="nav-link-title">Users</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-layout-dashboard"></i></span>
                        <span class="nav-link-title">Admin Panel</span>
                    </a>
                </li>
                @endrole
            </ul>

            <div class="mt-auto">
                @php($monitoring = app(\App\Settings\MonitoringSettings::class))
                @role('Administrator')
                <ul class="navbar-nav mb-1">
                    @if($monitoring->telescope)
                    <li class="nav-item">
                        <a class="nav-link" href="/telescope" target="_blank">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-telescope"></i></span>
                            <span class="nav-link-title">Telescope</span>
                        </a>
                    </li>
                    @endif
                    @if($monitoring->pulse)
                    <li class="nav-item">
                        <a class="nav-link" href="/pulse" target="_blank">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-activity"></i></span>
                            <span class="nav-link-title">Pulse</span>
                        </a>
                    </li>
                    @endif
                    @if($monitoring->horizon)
                    <li class="nav-item">
                        <a class="nav-link" href="/horizon" target="_blank">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-stack-2"></i></span>
                            <span class="nav-link-title">Horizon</span>
                        </a>
                    </li>
                    @endif
                </ul>
                @endrole
                @if($monitoring->logViewer)
                @can('logs.view')
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="/log-viewer">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-file-text"></i></span>
                            <span class="nav-link-title">Logs</span>
                        </a>
                    </li>
                </ul>
                @endcan
                @endif

                <div class="d-flex py-3 border-top">
                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                        <span class="avatar avatar-sm">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        <div>
                            <div class="fw-medium">{{ auth()->user()->name }}</div>
                            <div class="small opacity-50">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="#" class="link-secondary" title="Toggle theme" data-bs-toggle="tooltip"
                           onclick="event.preventDefault(); document.documentElement.setAttribute('data-bs-theme', document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark'); localStorage.setItem('tablerTheme', document.documentElement.getAttribute('data-bs-theme'));">
                            <i class="ti ti-sun"></i>
                        </a>
                        <a href="{{ route('logout') }}" class="link-secondary" title="Sign out" data-bs-toggle="tooltip"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="ti ti-logout"></i>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</aside>
