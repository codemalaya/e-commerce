<!DOCTYPE html>
<html lang="en" class="no-transition" data-pc-theme="light" data-bs-theme="light">

    <head>
        <title>@yield('title', 'Admin')</title>
        <meta charset="utf-8">
        @include('layouts.partials.theme-init')
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
        <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" id="main-font-link" />
        <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link">
        @stack('styles')
    </head>

    <body data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-layout="vertical" data-pc-direction="ltr"
        data-pc-theme_contrast="" data-pc-theme="light">
        <nav class="pc-sidebar">
            <div class="navbar-wrapper">
                <div class="m-header mt-4">
                    <a href="/pages" class="b-brand text-primary">
                        <img src="{{ asset('assets/images/logo/logo.png') }}" class="img-fluid logo-lg"
                            width="150" />
                        <span class="badge bg-light-success rounded-pill ms-2 theme-version">v0.9.2</span>
                    </a>
                </div>
                <div class="navbar-content">
                    @include('partials.sidebar')
                </div>
            </div>
        </nav>
        <header class="pc-header">
            <div class="header-wrapper">
                <div class="me-auto pc-mob-drp">
                    <ul class="list-unstyled">
                        <li class="pc-h-item pc-sidebar-collapse">
                            <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
                                <i class="ti ti-menu-2"></i>
                            </a>
                        </li>
                        <li class="pc-h-item pc-sidebar-popup">
                            <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                                <i class="ti ti-menu-2"></i>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="ms-auto">
                    <ul class="list-unstyled">
                        <x-notification></x-notification>
                        <li class="dropdown pc-h-item header-user-profile">
                            <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown"
                                href="#" role="button" aria-haspopup="false" data-bs-auto-close="outside"
                                aria-expanded="false">
                                <img src="{{ asset('assets/images/user/avatar-2.jpg') }}" alt="user-image"
                                    class="user-avtar" />
                            </a>
                            <div class="dropdown-menu border dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                                <div class="dropdown-header d-flex align-items-center justify-content-between">
                                    <h5 class="m-0">Profile</h5>
                                </div>
                                <div class="dropdown-body">
                                    <div class="profile-notification-scroll position-relative"
                                        style="max-height: calc(100vh - 225px)">
                                        <div class="d-flex mb-1">
                                            <div class="flex-shrink-0">
                                                <img src="{{ asset('assets/images/user/avatar-2.jpg') }}"
                                                    alt="user-image" class="user-avtar wid-35" />
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1">{{ auth()->user()->name }}</h6>
                                                <span>{{ auth()->user()->email }}</span>
                                            </div>
                                        </div>
                                        <hr class="border-secondary border-opacity-50" />
                                        <div class="card mb-2">
                                            <div class="card-body py-3">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <h5 class="mb-0 d-inline-flex align-items-center">
                                                        <i class="ti ti-sun me-3" data-pc-theme-icon="light"></i>
                                                        <i class="ti ti-moon me-3 d-none" data-pc-theme-icon="dark"></i>
                                                        Tema
                                                    </h5>
                                                    <div class="form-check form-switch form-check-reverse m-0">
                                                        <input class="form-check-input f-18" type="checkbox"
                                                            role="switch" id="theme-toggle" data-pc-toggle="theme" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="text-span">Manage</p>
                                        <a href="#" class="dropdown-item">
                                            <span>
                                                <i class="ti ti-user"></i>
                                                <span>Profil</span>
                                            </span>
                                        </a>
                                        <div class="d-grid py-3">
                                            <form action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-danger w-100">Keluar</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
        <div class="pc-container">
            <div class="pc-content">
                <div class="page-header">
                    <div class="page-block">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <x-breadcrumb></x-breadcrumb>
                                @yield('header')
                            </div>
                            <div class="col-md-12 mt-3">
                                @yield('content')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="pc-footer">
            <div class="footer-wrapper container-fluid">
                <div class="row">
                    <div class="col my-1">
                        <p class="m-0">2025, crafted by Team <a href="https://codemalaya.vercel.app"
                                target="_blank">Codemalaya</a></p>
                    </div>
                    <div class="col-auto my-1">
                        <ul class="list-inline footer-link mb-0">
                            <li class="list-inline-item"><a href="/">Home</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
        @stack('scripts')
        <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
        <script src="{{ asset('assets/js/fonts/custom-font.js') }}"></script>
        <script src="{{ asset('assets/js/script.js') }}"></script>
        <script src="{{ asset('assets/js/theme.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>
        <script>
            change_box_container('false');
            layout_caption_change('true');
            layout_rtl_change('false');
            preset_change("preset-1");
        </script>
    </body>

</html>
