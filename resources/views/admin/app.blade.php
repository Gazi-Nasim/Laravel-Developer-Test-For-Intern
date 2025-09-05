<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

@include('admin.head')

<body class="font-sans antialiased dark:bg-black dark:text-white/50">
    <!-- preloader area start -->
    <div class="preloader" id="preloader">
        <div class="preloader-inner">
            <div class="loader_bars">
                <span></span>
            </div>
        </div>
    </div>
    <!-- preloader area end -->

    <!-- Dashboard start -->
    <div class="body-overlay"></div>
    <div class="dashboard__area">
        <div class="container-fluid p-0">
            <div class="dashboard__contents__wrapper">
                @include('admin.sidebar')
                <div class="dashboard__right">
                    @include('admin.navbar')
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    <!-- Dashboard end -->
</body>
@include('admin.footer')

</html>
