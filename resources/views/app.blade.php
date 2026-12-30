@php
    $isDashboard = $page['component'] === 'dashboard';
    $vite = app(\Illuminate\Foundation\Vite::class);
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>MASAR</title>
    <link rel="stylesheet" href="{{ asset('css/masar.css') }}">
    @routes
    @if (! $isDashboard || $vite->isRunningHot() || $vite->manifestHash() !== null)
        @viteReactRefresh
        @vite('resources/js/app.tsx')
    @endif
    @inertiaHead
    @if ($isDashboard)
        <style>
            body { margin: 0; }
            #app:not(:empty) ~ .masar-dashboard-fallback { display: none; }
        </style>
    @endif
</head>
<body class="font-sans antialiased">
    @auth
        <form id="masar-logout" method="POST" action="{{ route('logout') }}" hidden>
            @csrf
        </form>
    @endauth
    @inertia
    @if ($isDashboard)
        @php
            [$title, $entryRoute, $entryLabel] = match (auth()->user()?->role) {
                'citizen' => ['لوحة المواطن', 'citizen.transactions.create', 'اختيار المعاملة'],
                'employee' => ['لوحة الموظف', 'employee.transactions.index', 'عرض المعاملات'],
                'manager' => ['لوحة المدير', 'employee.transactions.index', 'عرض المعاملات'],
                default => ['لوحة التحكم', null, null],
            };
        @endphp
        <div class="masar-ui masar-dashboard-fallback">
            <header class="masar-header">
                <div class="masar-shell masar-header-inner">
                    <a class="masar-brand" href="{{ route('dashboard') }}">
                        <span class="masar-brand-mark"><x-masar.icon name="brand" /></span>
                        <span class="masar-brand-text"><strong><bdi>MASAR</bdi></strong></span>
                    </a>
                </div>
            </header>
            <main class="masar-shell masar-main masar-width-service">
                <section class="masar-card masar-stack">
                    <h1>{{ $title }}</h1>
                    <div class="masar-actions masar-actions-start">
                        @if ($entryRoute)
                            <a class="masar-button" href="{{ route($entryRoute) }}">{{ $entryLabel }}</a>
                        @endif
                        <button class="masar-button masar-button-secondary" type="submit" form="masar-logout">تسجيل الخروج</button>
                    </div>
                </section>
            </main>
        </div>
    @else
        <noscript>فعّل JavaScript لاستخدام هذه الصفحة.</noscript>
    @endif
</body>
</html>
