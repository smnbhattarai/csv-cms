<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle ?? config('app.name') }}</title>

    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @yield('style')
    @yield('headerScript')

</head>
<body>

<!-- Navbar start -->
@include('layouts.navbar')
<!-- navbar end -->

<!-- Main layout start -->
<main>
    <div class="container">

        <div class="row mt-5">

            <div class="col-md-2">
                <div class="list-group">
                    <a href="{{ route('home') }}" class="list-group-item list-group-item-action {{ request()->routeIs('home') ? 'active' : '' }}">{{ __('Home') }}</a>
                    <a href="{{ route('company') }}" class="list-group-item list-group-item-action {{ request()->routeIs('company') ? 'active' : '' }}">{{ __('Companies') }}</a>
                    <a href="{{ route('company.import') }}" class="list-group-item list-group-item-action {{ request()->routeIs('company.import') ? 'active' : '' }}">{{ __('Import Companies') }}</a>
                </div>
            </div>

            <div class="col-md-10">
                @yield('main_content')
            </div>

        </div>

    </div>
</main>
<!-- Main layout end-->

@yield('footerScript')

</body>
</html>
