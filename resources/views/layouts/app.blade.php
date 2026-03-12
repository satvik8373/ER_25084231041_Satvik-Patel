<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Secure Smart Task Manager')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-blue: #0f3f70;
            --brand-cyan: #3ea0d6;
            --brand-gold: #e0ab3b;
            --surface-soft: #f3f8ff;
            --surface-white: #ffffff;
            --text-deep: #172738;
            --text-muted: #556579;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: "Manrope", sans-serif;
            color: var(--text-deep);
            background: radial-gradient(circle at 16% 8%, #d9efff 0%, #f8fbff 42%, #eef4fb 100%);
            position: relative;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            z-index: -1;
            border-radius: 999px;
            filter: blur(36px);
            opacity: 0.5;
            pointer-events: none;
        }

        body::before {
            width: 380px;
            height: 380px;
            background: #8bd4fa;
            top: -110px;
            right: -130px;
        }

        body::after {
            width: 320px;
            height: 320px;
            background: #f5cf79;
            bottom: -140px;
            left: -120px;
        }

        .main-nav {
            backdrop-filter: blur(10px);
            background: linear-gradient(120deg, rgba(15, 63, 112, 0.92), rgba(15, 63, 112, 0.72));
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }

        .brand-font {
            font-family: "Sora", sans-serif;
            letter-spacing: 0.2px;
        }

        .brand-chip {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(140deg, #48b5ee, #0f7ec4);
            color: #ffffff;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.16);
        }

        .surface-card {
            background: var(--surface-white);
            border: 1px solid rgba(27, 70, 103, 0.09);
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(17, 56, 96, 0.08);
            animation: fade-up 280ms ease;
        }

        .subtle-panel {
            background: var(--surface-soft);
            border-radius: 14px;
            border: 1px solid rgba(34, 92, 138, 0.1);
        }

        .metric-number {
            font-family: "Sora", sans-serif;
            font-size: 1.7rem;
            font-weight: 700;
            line-height: 1;
        }

        .metric-label {
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .badge-priority-high {
            background: #ffe4e4;
            color: #ab2f2f;
            border: 1px solid #f4b8b8;
        }

        .badge-priority-medium {
            background: #fff5df;
            color: #8f5f13;
            border: 1px solid #ebd39f;
        }

        .badge-priority-low {
            background: #e8f7eb;
            color: #247445;
            border: 1px solid #bde4c8;
        }

        .site-credit {
            color: #5a6774;
            font-size: 0.9rem;
        }

        .site-credit strong {
            color: #1f3347;
        }

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg main-nav sticky-top">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2 text-white m-0" href="{{ route('tasks.index') }}">
                <span class="brand-chip">
                    <i class="bi bi-shield-lock"></i>
                </span>
                <span class="brand-font fw-semibold">Secure Smart Task Manager</span>
            </a>

            @if (session('auth_user_id'))
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill text-bg-light px-3 py-2">
                        <i class="bi bi-person-check me-1"></i>{{ session('auth_user_name') }}
                    </span>
                    <form method="POST" action="{{ route('auth.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </nav>

    <main class="container py-4 py-lg-5">
        @if (session('success'))
            <div class="alert alert-success border-success-subtle shadow-sm">
                <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger border-danger-subtle shadow-sm">
                <i class="bi bi-exclamation-octagon-fill me-1"></i>{{ session('error') }}
            </div>
        @endif

        @yield('content')

        <footer class="text-center pt-3 pb-1">
            <p class="site-credit mb-1">
                Designed and developed by <strong>Satvik Patel</strong>.
            </p>
            <p class="site-credit mb-0">
                Original project work. Copying or redistribution without permission is not allowed.
            </p>
        </footer>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
