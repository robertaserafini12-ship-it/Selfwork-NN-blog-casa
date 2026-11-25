<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Casa & Stile — Blog per la Casa')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --casa-bg: #F7F3EE;
            --casa-surface: #FFFFFF;
            --casa-dark: #2C2623;
            --casa-accent: #A45A3D;
            --casa-accent-hover: #8A482F;
            --casa-border: #E6DDD3;
            --casa-muted: #6E655F;
        }

        body.casa-body {
            background-color: var(--casa-bg);
            color: var(--casa-dark);
        }

        .casa-navbar {
            background-color: var(--casa-dark) !important;
            border-bottom: 3px solid var(--casa-accent);
        }

        .casa-navbar .nav-link.active,
        .casa-navbar .navbar-brand.active-story {
            color: #F3C6B3 !important;
            font-weight: 600;
        }

        .btn-primary,
        .btn-casa {
            background-color: var(--casa-accent);
            border-color: var(--casa-accent);
            color: #fff;
        }

        .btn-primary:hover,
        .btn-primary:focus,
        .btn-casa:hover,
        .btn-casa:focus {
            background-color: var(--casa-accent-hover);
            border-color: var(--casa-accent-hover);
            color: #fff;
        }

        .btn-outline-primary {
            color: var(--casa-accent);
            border-color: var(--casa-accent);
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            background-color: var(--casa-accent);
            border-color: var(--casa-accent);
            color: #fff;
        }

        .card {
            background-color: var(--casa-surface);
            border-color: var(--casa-border) !important;
        }

        .casa-footer {
            background-color: #EFE8DF;
            border-top: 1px solid var(--casa-border) !important;
        }
    </style>
</head>
<body class="casa-body d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark casa-navbar shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold {{ request()->routeIs('story') ? 'active-story' : '' }}" href="{{ route('story') }}">
                Casa &amp; Stile
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('articles.index') ? 'active' : '' }}" href="{{ route('articles.index') }}">
                            Articoli Casa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('articles.create') ? 'active' : '' }}" href="{{ route('articles.create') }}">
                            Nuovo Articolo
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tags.index') ? 'active' : '' }}" href="{{ route('tags.index') }}">
                            Tag
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tags.create') ? 'active' : '' }}" href="{{ route('tags.create') }}">
                            Nuovo Tag
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contacts.*') ? 'active' : '' }}" href="{{ route('contacts.create') }}">
                            Contattaci
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 ms-lg-auto mt-2 mt-lg-0">
                    @auth
                        <span class="text-light small d-none d-lg-inline">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light">Esci</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Accedi</a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Registrati</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="fw-semibold mb-1">Controlla i campi inseriti:</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="casa-footer py-3 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-muted small">
            <div>Casa &amp; Stile — Idee, arredo e organizzazione per la casa</div>
            <div class="d-flex align-items-center gap-3 fs-6">
                <a href="mailto:redazione@casaestile.local" class="text-muted text-decoration-none" title="Email">
                    <i class="bi bi-envelope-fill"></i>
                </a>
                <a href="https://instagram.com" target="_blank" rel="noopener" class="text-muted text-decoration-none" title="Instagram">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="https://pinterest.com" target="_blank" rel="noopener" class="text-muted text-decoration-none" title="Pinterest">
                    <i class="bi bi-pinterest"></i>
                </a>
                <a href="https://facebook.com" target="_blank" rel="noopener" class="text-muted text-decoration-none" title="Facebook">
                    <i class="bi bi-facebook"></i>
                </a>
                <a href="https://youtube.com" target="_blank" rel="noopener" class="text-muted text-decoration-none" title="YouTube">
                    <i class="bi bi-youtube"></i>
                </a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>