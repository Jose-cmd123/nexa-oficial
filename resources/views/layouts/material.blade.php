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
        }
        .user-view .background {
            background-color: #263238; /* Blue Grey 900 */
        }
        .brand-logo {
            margin-left: 10px;
        }
        /* Dark Mode Override */
        body.dark-mode {
            background-color: #121212;
            color: #e0e0e0;
        }
        body.dark-mode .card {
            background-color: #1e1e1e;
            color: #fff;
        }
        body.dark-mode .sidenav {
            background-color: #1e1e1e;
        }
        body.dark-mode .sidenav li a {
            color: #b0bec5;
        }
        body.dark-mode .sidenav li a:hover {
            background-color: #333;
        }
        body.dark-mode .collection-item {
            background-color: #1e1e1e;
            border-bottom: 1px solid #333;
        }
        /* Adjustments */
        nav { background-color: #3f51b5; } /* Indigo */
        body.dark-mode nav { background-color: #1a237e; }
    </style>
</head>
<body class="">

    <!-- Top Navbar -->
    <header>
        <nav>
            <div class="nav-wrapper">
                <a href="#" data-target="slide-out" class="sidenav-trigger"><i class="material-icons">menu</i></a>
                <a href="#" class="brand-logo">{{ config('app.name', 'CRM') }}</a>
                <ul class="right hide-on-med-and-down">
                    <!-- Light/Dark Toggle -->
                    <li><a href="javascript:void(0)" onclick="toggleDarkMode()"><i class="material-icons" id="theme-icon">brightness_4</i></a></li>
                    <!-- Dropdown Trigger -->
                    <li>
                        <a class="dropdown-trigger" href="#!" data-target="dropdown1">
                            <div class="valign-wrapper">
                                <span style="margin-right: 10px;">{{ Auth::user()->name }}</span>
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" alt="" class="circle responsive-img" style="width: 30px;">
                                <i class="material-icons right">arrow_drop_down</i>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Dropdown Structure -->
    <ul id="dropdown1" class="dropdown-content">
        <li><a href="{{ route('profile.edit') }}"><i class="material-icons">person</i>Perfil</a></li>
        <li class="divider"></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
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
                    <!-- <img src="office.jpg"> -->
                </div>
                <a href="#user"><img class="circle" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=fff&color=000"></a>
                <a href="#name"><span class="white-text name">{{ Auth::user()->name }}</span></a>
                <a href="#email"><span class="white-text email">{{ Auth::user()->email }}</span></a>
            </div>
        </li>
        <li><a href="{{ route('dashboard') }}" class="waves-effect"><i class="material-icons">dashboard</i>Dashboard</a></li>
        <li><div class="divider"></div></li>
        <li><a class="subheader">Módulos</a></li>
        <li><a href="/api/v1/clientes" class="waves-effect"><i class="material-icons">people</i>Clientes</a></li>
        <li><a href="/api/v1/productos" class="waves-effect"><i class="material-icons">inventory_2</i>Inventario</a></li>
        <li><a href="/api/v1/ventas/ordenes" class="waves-effect"><i class="material-icons">shopping_cart</i>Ventas</a></li>
        <li><a href="/api/v1/compras/proveedores" class="waves-effect"><i class="material-icons">local_shipping</i>Compras</a></li>
        <li><a href="/api/v1/common/users" class="waves-effect"><i class="material-icons">admin_panel_settings</i>Usuarios</a></li>
        
        <li style="position: absolute; bottom: 0; width: 100%;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-flat red-text waves-effect waves-red" style="width: 100%; text-align: left; padding-left: 32px;">
                    <i class="material-icons left red-text">exit_to_app</i>Cerrar Sesión
                </button>
            </form>
        </li>
    </ul>

    <!-- Main Content -->
    <main>
        <div class="container-fluid" style="padding: 20px;">
            {{ $slot }}
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var elemsSidenav = document.querySelectorAll('.sidenav');
            var instancesSidenav = M.Sidenav.init(elemsSidenav, {});

            var elemsDropdown = document.querySelectorAll('.dropdown-trigger');
            var instancesDropdown = M.Dropdown.init(elemsDropdown, {
                constrainWidth: false,
                coverTrigger: false
            });

            // Dark Mode check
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
