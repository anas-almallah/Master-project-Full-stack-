<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ 'Hotel Roomigo' }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/jquery-3.5.1.js') }}"></script>
    <script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/jquery.dataTables.min.css') }}">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        /* Navbar color dark blue */
.navbar {
    background-color: rgba(0, 0, 0, 0.6) !important; 
}
        .navbar .nav-link, .navbar .navbar-brand {
            color: #fff !important;
            font-weight: 600;
        }
        .navbar .nav-link:hover, .navbar .navbar-brand:hover {
            color: #cce6ff !important;
        }
        .dropdown-menu {
            background-color: #0056b3;
        }
        .dropdown-item {
            color: #fff !important;
        }
        .dropdown-item:hover {
            background-color: #004080;
            color: #fff !important;
        }

        /* Buttons same dark blue as navbar */
        .btn-primary {
            background-color: #0056b3;
            border: none;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #004080;
        }
        .btn-secondary {
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-danger {
            background-color: #dc3545;
            border: none;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-danger:hover {
            background-color: #a71d2a;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('#home') }}">
                    Hotel Roomigo
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto"></ul>
                    <ul class="navbar-nav ms-auto">

                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                                </li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                                </li>
                            @endif
                        @else
                            @if (Auth::user()->role == 'admin')
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('roomtype.index') }}">Room Types</a>
                                </li>
                            @elseif(Auth::user()->role == 'resepsionis')
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('receptionis.logs') }}">Logs</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('receptionis.checkin') }}">Check In</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('receptionis.checkin.pdata') }}">Check In with Personal Data</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('receptionis.reservations') }}">Reservations</a>
                                </li>
                            @else
                                <li class="nav-item"><a class="nav-link" href="#rooms">Rooms</a></li>
                                <li class="nav-item"><a class="nav-link" href="#facilities">Facilities</a></li>
                                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                            @endif
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    @yield('script')
    <script>
        setTimeout(function() {
            $('.alert').fadeOut('fast');
        }, 3000);
    </script>
    <script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
</body>
</html>
