<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | MASAR</title>
    <link rel="stylesheet" href="{{ asset('css/masar.css') }}">
    @stack('styles')
</head>
<body class="masar-ui">
    @php
        $homeRoute = match (auth()->user()?->role) {
            'citizen' => 'citizen.transactions.create',
            'employee', 'manager' => 'employee.transactions.index',
            default => 'home',
        };
    @endphp
    <a class="masar-skip-link" href="#main-content">انتقل إلى المحتوى</a>
    <header class="masar-header">
        <div class="masar-shell masar-header-inner">
            <a class="masar-brand" href="{{ route($homeRoute) }}">
                <span class="masar-brand-mark"><x-masar.icon name="brand" /></span>
                <span class="masar-brand-text">
                    <strong><bdi>MASAR</bdi></strong>
                    <small>نظام المعاملات الإلكترونية</small>
                </span>
            </a>
            @yield('navigation')
        </div>
    </header>

    <main id="main-content" class="masar-shell masar-main @yield('main-class')" tabindex="-1">
        @yield('content')
    </main>

    <footer class="masar-footer">
        <div class="masar-shell masar-footer-inner">
            <span>مشروع جامعي تجريبي</span>
            @yield('footer')
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
