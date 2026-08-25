<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Document</title>
    @yield('page-wise-css')
</head>
@include('backend.layouts.head-sneat')

<body>
    <!-- Page Wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('backend.layouts.sidebar')
            <div class="layout-page">
                @include('backend.layouts.navbar')
                <div class="content-wrapper">

                    <div class="container-xxl flex-grow-1 container-p-y">
                        @auth
                            <span class="badge bg-primary" style="font-size: 25px;">{{ auth()->user()->name }} Page</span>

                        @endauth
                        <!-- Layout Demo -->
                        <div class="layout-demo-wrapper">

                            @yield('content')

                            @include('backend.layouts.footer')
                        </div>
                        <!--/ Layout Demo -->
                    </div>
                    <div class="content-backdrop fade">
                    </div>
                    <!-- Content wrapper -->
                </div>
                <!-- / Layout page -->
            </div>
        </div>
        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    @include('backend.layouts.vendorscript-sneat')

    @yield('script')
    @yield('page-wise-script')
</body>

</html>
