<!-- resources/views/layouts/app.blade.php -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'موقعي')</title>
    <link rel="stylesheet" href="{{ asset('assets/adminlte/css/adminlte.rtl.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: "Tajawal"
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav ms-auto">
                    @if (Auth::check())
                        <li class="nav-item dropdown user-menu">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">


                                <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>


                            </a>
                            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                                <li class="user-header text-bg-primary">
                                    <p>
                                        {{ Auth::user()->name }}
                                    </p>
                                </li>
                                <li class="user-footer">
                                    <a href="{{ route('profile.edit') }}" class="btn btn-default btn-flat">
                                        حسابي
                                    </a>
                                    <a href="#"
                                        onclick="event.preventDefault();document.getElementById('logout-form').submit();"
                                        class="btn btn-default btn-flat float-end">
                                        تسجيل خروج
                                    </a>
                                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                                        @csrf
                                        <button class="dropdown-item" type="submit">{{ __('Log Out') }}</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endif

                </ul>
            </div>
        </nav>
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                {{ $site_title }}
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link">
                                <i class="nav-icon bi bi-grip-horizontal"></i>
                                <p>
                                    لوحة التحكم

                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('members.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-grip-horizontal"></i>
                                <p>
                                    قائمة الموظفين
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('members.create') }}" class="nav-link">
                                <i class="nav-icon bi bi-grip-horizontal"></i>
                                <p>
                                    إضافة موظف
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('attendances.create') }}" class="nav-link">
                                <i class="nav-icon bi bi-grip-horizontal"></i>
                                <p>
                                    تسجيل دخول/خروج
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('attendances.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-grip-horizontal"></i>
                                <p>
                                    عرض الحضور


                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href=# class="nav-link">
                                <i class="nav-icon bi bi-grip-horizontal"></i>
                                <p>
                                    تقرير اليوم

                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('settings') }}" class="nav-link">
                                <i class="nav-icon bi bi-grip-horizontal"></i>
                                <p>
                                    الاعدادات
                                </p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>
        <main class="app-main mt-5">
            @yield('content') <!-- هذا المكان سيتغير حسب الصفحة -->
        </main>
        <footer class="app-footer">
            <p>جميع الحقوق محفوظة &copy; {{ date('Y') }}</p>
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="{{ asset('assets/adminlte/js/adminlte.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    @stack('scripts')

</body>

</html>
