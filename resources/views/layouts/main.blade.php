<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FILMVAULT</title>
    <!-- Bootstrap 5 CSS Dark (Link sudah diperbaiki) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: #fff; }
        .navbar { background-color: #000; border-bottom: 1px solid #333; }
        .brand-text { color: #facc15; font-weight: bold; letter-spacing: 2px; }
        .btn-warning { background-color: #facc15; font-weight: 600; }
        .card-film { background-color: #1e1e1e; border: none; transition: 0.3s; }
        .card-film:hover { transform: scale(1.05); }
        .poster-placeholder { background-color: #2a2a2a; color: #666; display: flex; align-items: center; justify-content: center; text-align: center; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark py-3">
    <div class="container">
        <a class="navbar-brand brand-text" href="/">🎬 FILMVAULT</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link text-warning" href="/">CATALOG</a></li>
            </ul>
            <ul class="navbar-nav">
                @auth
                    @if(auth()->user()->role == 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
                    @endif
                    <li class="nav-item px-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">LOG IN</a></li>
                    <li class="nav-item"><a class="btn btn-warning ms-2" href="{{ route('register') }}">SIGN UP</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    @yield('content')
</div>

<!-- Bootstrap Script (Link sudah diperbaiki) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>