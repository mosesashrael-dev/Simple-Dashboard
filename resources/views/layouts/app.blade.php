<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Mahasiswa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --indigo-primary: #4f46e5;
            --indigo-hover: #4338ca;
            --indigo-soft: #eef2ff;
            --bg-canvas: #f8fafc;
            --border-subtle: #e2e8f0;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-canvas);
            color: #0f172a;
            letter-spacing: -0.01em;
        }
        .navbar-bento {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-subtle);
        }
        .bento-card {
            background: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: 24px;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .bento-card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -4px rgba(15, 23, 42, 0.06);
        }
        .btn-indigo {
            background-color: var(--indigo-primary);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
        }
        .btn-indigo:hover {
            background-color: var(--indigo-hover);
            color: #ffffff;
        }
        .btn-outline-slate {
            background-color: #ffffff;
            color: #334155;
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
        }
        .btn-outline-slate:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }
        .form-control-bento {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            padding: 0.65rem 1rem;
            background-color: #f8fafc;
        }
        .form-control-bento:focus {
            background-color: #ffffff;
            border-color: var(--indigo-primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
        .badge-indigo {
            background-color: var(--indigo-soft);
            color: var(--indigo-primary);
            font-weight: 600;
            border-radius: 999px;
            padding: 0.4rem 0.9rem;
            font-size: 0.8rem;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-bento sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-dark" href="{{ url('/') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white" style="width: 36px; height: 36px; background: var(--indigo-primary);">
                    <i class="bi bi-grid-1x2-fill fs-6"></i>
                </span>
                <span>StudentHub</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-medium {{ request()->is('/') ? 'text-primary fw-semibold' : 'text-secondary' }}" href="{{ url('/') }}">Home</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link px-3 fw-medium {{ request()->routeIs('dashboard') ? 'text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-slate btn-sm px-3">
                                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link px-3 fw-medium {{ request()->routeIs('login') ? 'text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item ms-lg-1">
                            <a class="btn btn-indigo btn-sm px-3" href="{{ route('register') }}">Daftar Akun</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5 flex-grow-1">
        @yield('content')
    </main>

    <footer class="text-center text-secondary py-4 mt-auto">
        <small>&copy; {{ date('Y') }} Dashboard&bull; </small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>