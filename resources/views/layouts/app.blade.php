<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Omni') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">


    <style>
        /* === Tema Omni ===
           - Header color cappuccino
           - Sfondo crema
           - Moduli con hover zoom
        */
        :root{
            --omni-header: #b3866f; /* cappuccino/marrone tenue */
            --omni-bg: #f4efe6;     /* crema/avorio */
            --omni-text: #222;
        }
        body { background: var(--omni-bg); color: var(--omni-text); }

        .omni-navbar {
            background: var(--omni-header);
        }
        .omni-brand {
            font-weight: 700;
            font-size: 2rem;
        }

        /* Card/form con leggero zoom al passaggio del mouse */
        .omni-zoom {
            transition: transform .15s ease-in-out, box-shadow .15s ease-in-out;
        }
        .omni-zoom:hover {
            transform: scale(1.015);
            box-shadow: 0 10px 24px rgba(0,0,0,.08);
        }

        /* Dropdown caret come nello screen (Dashboard v) */
        .nav-link .caret {
            margin-left: .25rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg omni-navbar">
    <div class="container-fluid">
        <a class="navbar-brand omni-brand text-dark" href="{{ auth()->check() ? route('dashboard') : route('login.show') }}">
            Omni
        </a>

        <div class="d-flex align-items-center ms-auto">
            {{-- Se utente autenticato e admin → mostra "Dashboard v" con dropdown --}}
            @auth
                @if(auth()->user()->is_admin)
                    <div class="dropdown me-3">
                        <a class="nav-link dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Dashboard <span class="caret">v</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('admin.requests.index') }}">Dashboard Admin</a></li>
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="mb-0">
                    @csrf
                    <button class="btn btn-dark">Logout</button>
                </form>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-5">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
