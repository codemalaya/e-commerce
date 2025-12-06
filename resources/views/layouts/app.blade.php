<!DOCTYPE html>
<html lang="en">

    <head>
        <title>@yield('title')</title>
        <meta charset="utf-8">
        @include('layouts.partials.theme-init')
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
        <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" id="main-font-link" />
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link">
        <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
        @stack('styles')
    </head>

    <style>
        .card {
            margin-bottom: 0px !important;
        }
    </style>

    <body data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-layout="vertical" data-pc-direction="ltr"
        data-pc-theme_contrast="" data-pc-theme="light">
        <div class="contn">
            @yield('content')
        </div>
        @stack('scripts')
        <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
        <script src="{{ asset('assets/js/theme.js') }}"></script>
        <script>
            change_box_container('false');
            layout_caption_change('true');
            layout_rtl_change('false');
            preset_change("preset-1");
        </script>

    </body>

</html>
