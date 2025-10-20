<nav class="navbar bg-primary navbar-expand-lg" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ config('app.url') . '/images/logo.svg' }}" alt="{{ config('app.name') }}" width="30"
                 height="24" class="d-inline-block align-text-top">
            {{ config('app.name') }}
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleButton">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarToggleButton">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ __('Home') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('company') ? 'active' : '' }}" href="{{ route('company') }}">{{ __('Companies') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('company.import') ? 'active' : '' }}" href="{{ route('company.import') }}">{{ __('Import Companies') }}</a>
                </li>
            </ul>

        </div>
    </div>
</nav>
