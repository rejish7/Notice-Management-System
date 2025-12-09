<!DOCTYPE html>
<html lang="en">

<head>
    @include('backends.layouts.head')
    <style>
        :root {
            --header-height: 60px;
            --sidebar-width: 300px;
        }

        body {
            min-height: 100vh;
            padding-top: var(--header-height);
        }

        .header {
            height: var(--header-height);
            background: #fff;
            z-index: 997;
        }

        .sidebar {
            position: fixed;
            top: var(--header-height);
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            z-index: 996;
            transition: all 0.3s;
            padding: 20px;
            overflow-y: auto;
            box-shadow: 0 0 20px rgba(1, 41, 112, 0.1);
            background-color: #fff;
        }

        .main {
            margin-left: var(--sidebar-width);
            padding: 20px;
            min-height: calc(100vh - var(--header-height));
            transition: margin-left 0.3s;
        }

        .toggle-sidebar .sidebar {
            left: -300px;
        }

        .toggle-sidebar .main {
            margin-left: 0;
        }

        @media (max-width: 1199px) {
            .sidebar {
                left: -300px;
            }

            .main {
                margin-left: 0 !important;
            }

            .toggle-sidebar .sidebar {
                left: 0;
            }

            .toggle-sidebar .main {
                margin-left: 0;
            }
        }
    </style>
</head>

<body class="bg-light">
    @include('backends.layouts.sidebar')
    <header id="header" class="header fixed-top d-flex align-items-center shadow-sm bg-white">
        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ route('admin.dashboard') }}" class="logo d-flex align-items-center">
                <img src="{{ asset('storage/' . ($settings->site_logo ?? 'path/to/logo.png')) }}" alt="{{ $settings->site_name ?? 'Logo' }}" class="img-fluid" loading="eager">
                <span class="d-none d-lg-block fw-bold text-primary">{{ $settings->site_name ?? 'Notice Management' }}</span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn hover-opacity"></i>
        </div>
        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">
                <li class="nav-item dropdown pe-3">
                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                        <img src="{{ asset('assets/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle shadow-sm" loading="eager">
                        <span class="d-none d-md-block dropdown-toggle ps-2 text-dark">
                            @if(Auth::guard('admin')->check())
                            {{ Auth::guard('admin')->user()->name }}
                            @else
                            No Admin
                            @endif
                        </span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile shadow-lg border-0">
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center hover-bg-light" href="{{ route('admin.profile.show') }}">
                                <i class="bi bi-person text-primary"></i>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            @if(Auth::guard('admin')->check())
                            <a class="dropdown-item d-flex align-items-center hover-bg-light" href="#"
                                onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                                <i class="bi bi-box-arrow-right text-primary"></i>
                                <span>Sign Out</span>
                            </a>
                            <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                            @else
                            <a class="dropdown-item d-flex align-items-center hover-bg-light" href="{{ route('admin.login') }}">
                                <i class="bi bi-box-arrow-in-right text-primary"></i>
                                <span>Sign In</span>
                            </a>
                            @endif
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </header>

    <main id="main" class="main">
        <section class="section">
            @yield('content')
        </section>
    </main>
    @yield('scripts')
    <script defer src="{{ asset('assets/js/main.js') }}"></script>
    <script defer src="{{asset('assets/ckeditor/ckeditor.js')}}"></script>
    <script defer src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script defer src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
    <script defer src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script defer src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
    <script defer src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
    <script defer src="{{ asset('assets/vendor/quill/quill.js') }}"></script>
    <script defer src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
    <script defer src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <script defer src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
<script>
    CKEDITOR.replace('editor', {
        enterMode: CKEDITOR.ENTER_BR,
        autoParagraph: false,
        extraAllowedContent: 'custom-tag[*]' // Allow custom-tag with any attributes
    });
</script>

</body>

</html>
