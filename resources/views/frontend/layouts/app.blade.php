<!DOCTYPE html>
<html lang="en">

<head>
    @include('frontend.layouts.header')
    @yield('header_scripts')
</head>
<body>
    @yield('content')

    @include('frontend.layouts.footer')
    
    @yield('scripts')
</body>
</html>