
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'پنل مدیریت') | روان‌سنج</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #087e69;
            --primary-dark: #075d50;
            --sidebar: #153b35;
            --body-bg: #f5f7f8;
            --text-main: #263b37;
            --text-muted: #87958f;
            --border: #edf0ef;
        }

        * {
            font-family: 'Vazirmatn', sans-serif;
        }

        body {
            background: var(--body-bg);
            color: var(--text-main);
            font-size: 14px;
        }

        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: 260px;
            background: var(--sidebar);
            color: white;
            padding: 25px 17px;
            z-index: 1050;
            transition: .3s;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px 30px;
            border-bottom: 1px solid rgba(255,255,255,.1);
            margin-bottom: 25px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            background: #15977c;
            display: grid;
            place-items: center;
            font-size: 23px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
        }

        .menu-title {
            color: #8ca9a0;
            font-size: 11px;
            padding: 0 13px;
            margin: 22px 0 10px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #c1d2cc;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 11px;
            margin-bottom: 5px;
            transition: .2s;
        }

        .sidebar-link i {
            font-size: 18px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #087e69;
            color: white;
        }

        .main-area {
            margin-right: 260px;
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .page-content {
            padding: 32px 35px;
        }

        .panel-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 23px;
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 21px;
        }

        .table > :not(caption) > * > * {
            padding: 15px 13px;
            vertical-align: middle;
        }

        .table thead th {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
            background: #f9fbfa;
            white-space: nowrap;
        }

        .form-control,
        .form-select {
            border-color: #e8eeeb;
            border-radius: 10px;
            padding: 11px 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(8,126,105,.09);
        }

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            border: 0;
            border-radius: 10px;
            padding: 10px 18px;
        }

        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: white;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #e4f3ef;
            color: var(--primary);
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .mobile-toggle {
            display: none;
            border: 0;
            background: transparent;
            font-size: 24px;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 1040;
        }

        @media(max-width: 991px) {
            .sidebar {
                transform: translateX(100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-area {
                margin-right: 0;
            }

            .mobile-toggle {
                display: inline-block;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .topbar {
                padding: 0 18px;
            }

            .page-content {
                padding: 25px 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-icon">✦</div>

        <div>
            <div class="brand-name">روان‌سنج</div>
            <small class="text-white-50">سامانه ارزیابی روان‌شناختی</small>
        </div>
    </div>

    <div class="menu-title">منوی اصلی</div>

    <a href="{{ route('admin.dashboard') }}"
       class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2"></i>
        داشبورد
    </a>

    <div class="menu-title">مدیریت سامانه</div>

    <a href="{{ route('admin.users.index') }}"
       class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i>
        مدیریت کاربران
    </a>

    <a href="{{ route('admin.questionnaires.index') }}"
       class="sidebar-link {{ request()->routeIs('admin.questionnaires.*') ? 'active' : '' }}">
        <i class="bi bi-clipboard2-check"></i>
        <span>مدیریت آزمون‌ها</span>
    </a>

{{--    <a href="#" class="sidebar-link">--}}
{{--        <i class="bi bi-question-circle"></i>--}}
{{--        بانک سؤالات--}}
{{--        <span class="badge bg-warning text-dark me-auto">به‌زودی</span>--}}
{{--    </a>--}}

    <div class="menu-title">گزارش‌ها</div>

    <a href="{{ route('admin.results.index') }}" class="sidebar-link">
        <i class="bi bi-bar-chart-line"></i>
        نتایج آزمون‌ها
    </a>

    <div class="mt-5 pt-4 border-top border-secondary">
        <div class="d-flex align-items-center gap-2 px-2">
            <div class="avatar">
                {{ mb_substr(auth()->user()->name, 0, 1) }}
            </div>

            <div class="flex-grow-1 overflow-hidden">
                <div class="text-white text-truncate">
                    {{ auth()->user()->name }}
                </div>
                <small class="text-white-50">مدیر سامانه</small>
            </div>
        </div>
    </div>

</aside>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<main class="main-area">

    <header class="topbar">

        <div class="d-flex align-items-center gap-3">
            <button class="mobile-toggle" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <div class="fw-bold">@yield('page-title', 'داشبورد')</div>
                <small class="text-secondary">مدیریت سامانه روان‌سنج</small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">

            <span class="text-secondary d-none d-sm-inline">
                <i class="bi bi-calendar3 ms-1"></i>
{{--                {{ verta()->format('Y/m/d') ?? now()->format('Y/m/d') }}--}}
                {{ now()->format('Y/m/d') }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-secondary btn-sm rounded-3">
                    <i class="bi bi-box-arrow-right ms-1"></i>
                    خروج
                </button>
            </form>

        </div>

    </header>

    <section class="page-content">

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-3">
                <i class="bi bi-check-circle ms-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 rounded-3">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </section>

</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
