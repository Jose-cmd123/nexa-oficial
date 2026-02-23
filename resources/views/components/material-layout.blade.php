<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Materialize CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    
    <style>
        body {
            background-color: #f5f5f5;
        }
        header, main, footer {
            padding-left: 300px;
        }
        @media only screen and (max-width : 992px) {
            header, main, footer {
                padding-left: 0;
            }
        }
        .sidenav {
            width: 300px;
            background-color: #fff;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .user-view {
            padding: 32px 32px 0;
            margin-bottom: 20px;
        }
        .user-view .background {
            background-color: #263238;
        }
        .user-view .circle {
            height: 64px;
            width: 64px;
        }
        .user-view .name, .user-view .email {
            margin-top: 10px;
        }
        /* Topbar */
        nav {
            background-color: #fff;
            color: #333;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        nav .brand-logo {
            color: #333;
            font-size: 1.5rem;
        }
        nav ul a {
            color: #555;
        }
        nav .sidenav-trigger {
            color: #333;
        }
        
        /* Dark Mode */
        body.dark-mode {
            background-color: #121212;
            color: #e0e0e0;
        }
        body.dark-mode nav {
            background-color: #1e1e1e;
        }
        body.dark-mode nav .brand-logo, body.dark-mode nav ul a, body.dark-mode nav .sidenav-trigger {
            color: #e0e0e0;
        }
        body.dark-mode .sidenav {
            background-color: #1e1e1e;
            border-right: 1px solid #333;
        }
        body.dark-mode .sidenav li a {
            color: #b0bec5;
        }
        body.dark-mode .sidenav li a:hover {
            background-color: #333;
        }
        body.dark-mode .card {
            background-color: #1e1e1e;
            color: #fff;
        }
        body.dark-mode .divider {
            background-color: #333;
        }
        /* Cards */
        .card-stats {
            padding: 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
    </style>
</head>
<body class="">

    <!-- Navbar -->
    <header>
        <nav>
            <div class="nav-wrapper">
                <a href="#" data-target="slide-out" class="sidenav-trigger"><i class="material-icons">menu</i></a>
                <a href="#" class="brand-logo">{{ config('app.name', 'CRM') }}</a>
                <ul class="right hide-on-med-and-down">
                    <li>
                        <a href="javascript:void(0)" onclick="toggleDarkMode()">
                            <i class="material-icons" id="theme-icon">brightness_4</i>
                        </a>
                    </li>
                    <!-- Dropdown Structure -->
                    <li>
                        <a class="dropdown-trigger" href="#!" data-target="dropdown1">
                            <span class="valign-wrapper">
                                <span style="margin-right: 10px; font-weight: 500;">{{ Auth::user()->name }}</span>
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff&rounded=true" alt="" class="circle responsive-img" style="width: 36px;">
                                <i class="material-icons right">arrow_drop_down</i>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- User Dropdown -->
    <ul id="dropdown1" class="dropdown-content">
        <li><a href="{{ route('profile.edit') }}"><i class="material-icons">person</i>Perfil</a></li>
        <li class="divider"></li>
        <li>
            <form method="POST" action="{{ route('logout') }}" id="logout-form-top">
                @csrf
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-top').submit();">
                    <i class="material-icons">exit_to_app</i>Salir
                </a>
            </form>
        </li>
    </ul>

    <!-- Sidenav -->
    <ul id="slide-out" class="sidenav sidenav-fixed">
        <li>
            <div class="user-view">
                <div class="background">
                   <img src="https://via.placeholder.com/300x150/263238/ffffff?text=CRM+System" style="width: 100%;">
                </div>
                <a href="#user"><img class="circle" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=fff&color=000"></a>
                <a href="#name"><span class="white-text name">{{ Auth::user()->name }}</span></a>
                <a href="#email"><span class="white-text email">{{ Auth::user()->email }}</span></a>
            </div>
        </li>
        <li><a class="subheader">Menú Principal</a></li>
        <li><a href="{{ route('dashboard') }}" class="waves-effect"><i class="material-icons">dashboard</i>Dashboard</a></li>
        <li><a href="/clientes" class="waves-effect"><i class="material-icons">people</i>Clientes</a></li>
        <li><a href="/productos" class="waves-effect"><i class="material-icons">inventory_2</i>Inventario</a></li>
        <li><a href="/ventas" class="waves-effect"><i class="material-icons">shopping_cart</i>Ventas</a></li>
        <li><a href="/compras" class="waves-effect"><i class="material-icons">local_shipping</i>Compras</a></li>
        
        <li><div class="divider"></div></li>
        <li><a class="subheader">Sistema</a></li>
        
        <li>
            <form method="POST" action="{{ route('logout') }}" id="logout-form-side">
                @csrf
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-side').submit();" class="waves-effect red-text">
                    <i class="material-icons red-text">exit_to_app</i>Cerrar Sesión
                </a>
            </form>
        </li>
    </ul>

    <!-- Content -->
    <main>
        <div class="container" style="width: 95%; margin-top: 20px;">
            {{ $slot }}
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            M.AutoInit();
            
            // Re-init specific components with options if needed
            var elems = document.querySelectorAll('.dropdown-trigger');
            var instances = M.Dropdown.init(elems, {
                constrainWidth: false,
                coverTrigger: false
            });

            // Theme Check
            if (localStorage.getItem('theme') === 'dark') {
                document.body.classList.add('dark-mode');
                document.getElementById('theme-icon').innerText = 'brightness_7';
            }
        });

        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            let icon = document.getElementById('theme-icon');
            if (document.body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
                icon.innerText = 'brightness_7';
            } else {
                localStorage.setItem('theme', 'light');
                icon.innerText = 'brightness_4';
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
