<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','LeeSinema')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--maroon:#7b1e1e;--black:#120b0b;--cream:#fff7ed;--gold:#d4af37}
        html,body{min-height:100%}
        body{background:var(--cream);min-height:100vh;display:flex;flex-direction:column}
        main{flex:1;width:100%}
        .navbar,.footer{background:var(--black)}
        .btn-maroon{background:var(--maroon);color:#fff;border:0}
        .btn-maroon:hover{background:#5d1515;color:#fff}
        .btn-gold{background:var(--gold);color:#1b1212;font-weight:700}
        .btn-gold:hover{background:#c9a32c;color:#1b1212}
        .nav-auth-button{min-width:76px}
        .text-gold{color:var(--gold)}
        .card-film{border:0;border-radius:20px;box-shadow:0 12px 30px #0001;overflow:hidden}
        .poster{height:270px;background:linear-gradient(135deg,#1b1212,#7b1e1e,#111);color:#fff;display:flex;align-items:center;justify-content:center;flex-direction:column;border-radius:16px}
        .badge-status{border-radius:20px;padding:.45rem .75rem}
        .seat{width:48px;height:42px;border-radius:10px;border:0;margin:4px;font-weight:700}
        .seat-label{cursor:pointer}
        .seat-input{position:absolute;opacity:0;pointer-events:none}
        .seat-input:focus + .seat{outline:3px solid #d4af3766}
        .seat-input:checked + .seat{background:var(--maroon);color:#fff}
        .seat-ready{background:#f3dfcf}
        .seat-used{background:#bbb;color:#222;cursor:not-allowed}
        .seat-selected{background:var(--maroon);color:#fff}
        .booking-mobile-list{display:none}
        .booking-card{background:#fff;border:1px solid #eadfd2;border-radius:14px;padding:16px;box-shadow:0 8px 22px #0000000d}
        .booking-card + .booking-card{margin-top:14px}
        .booking-label{font-size:.78rem;color:#6c6259;font-weight:700;text-transform:uppercase}
        .booking-meta{color:#514941}
        .booking-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        .booking-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px}
        .booking-actions .btn,.booking-actions form,.booking-actions button{width:100%}
        @media (max-width: 767.98px){
            main.container{padding-left:12px;padding-right:12px}
            .booking-table-wrap{display:none}
            .booking-mobile-list{display:block}
            .booking-info-grid{grid-template-columns:1fr}
            .booking-actions{grid-template-columns:1fr}
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold text-gold" href="{{ route('home') }}">LeeSinema</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="nav" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('films.index') }}">Film</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('booking.mine') }}">Booking Saya</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-sm btn-gold nav-auth-button">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="btn btn-sm btn-gold nav-auth-button" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-gold nav-auth-button" href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
    @include('layouts.alert')
    @yield('content')
</main>
<footer class="footer text-white text-center py-4 mt-auto">
    <div class="container">&copy; {{ date('Y') }} LeeSinema - Sistem Booking Tiket Bioskop Online</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
