<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <title>@yield('title', 'Estore')</title>

    <!-- Bootstrap + Font Awesome -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* Navbar Styling */
        .navbar {
            background-color: white;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            padding: 10px 20px;
        }

        .navbar-nav .nav-link {
            color: #000 !important;
            font-weight: 500;
        }

        .navbar-nav .nav-link:hover {
            color: #0056b3 !important;
        }

        .search-bar {
            width: 300px;
            border-radius: 50px;
            padding: 8px 15px;
            border: 1px solid #ddd;
        }

        .search-button {
            background-color: #0056b3;
            color: white;
            border-radius: 50%;
            border: none;
            padding: 8px 10px;
        }

        .user-icons i {
            font-size: 18px;
            margin-right: 15px;
            cursor: pointer;
            color: black;
        }

        /* Hover Dropdown */
        .navbar-nav .dropdown:hover .dropdown-menu {
            display: block;
            margin-top: 0;
        }

        /* Optional: Smooth dropdown effect */
        .dropdown-menu {
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            display: block !important;
        }

        .navbar-nav .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
        }

        .dropdown-menu a {
            color: black;
            padding: 10px 15px;
            display: block;
        }

        .dropdown-menu a:hover {
            background-color: #f8f9fa;
        }

        /* Optional for pushing content when side menu is used */
        .category-menu {
            background-color: #17a2b8;
            width: 250px;
            height: 100vh;
            position: fixed;
            left: -250px;
            top: 0;
            transition: left 0.3s ease;
            z-index: 999;
            padding-top: 70px;
        }

        .category-menu .nav-link {
            color: white;
            padding: 12px 20px;
        }

        .menu-toggle {
            position: fixed;
            top: 15px;
            left: 15px;
            background-color: transparent;
            border: none;
            color: #000;
            font-size: 24px;
            z-index: 1050;
        }

        .menu-open .category-menu {
            left: 0;
        }

        .menu-open .content-area {
            margin-left: 250px;
        }

        .content-area {
            transition: margin-left 0.3s ease;
        }
    </style>
</head>

<body>

    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('storage/images/products/bg22.jpg') }}" width="230px" height="80px" alt="Logo">
            </a>

            <!-- Search Bar -->
            <form class="form-inline mx-auto" action="{{ route('search') }}" method="GET">
                <input type="text" class="search-bar" name="query" placeholder="Search for products">
                <button class="search-button"><i class="fas fa-search"></i></button>
            </form>

            <!-- User Icons -->
            <div class="user-icons d-flex">
                @if(Auth::check())
                    <a href="{{ route('dashboard') }}" class="mr-3"><i class="fas fa-user"></i></a>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                @else
                    <a href="{{ route('login') }}"><i class="fas fa-user"></i></a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Main Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('accueil') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Products</a></li>

                    <!-- Categories Hover Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoryDropdown" role="button" data-toggle="dropdown">Categories</a>
                        <div class="dropdown-menu" aria-labelledby="categoryDropdown">
                            <a class="dropdown-item" href="{{ route('men.products') }}">Men</a>
                            <a class="dropdown-item" href="{{ route('women.products') }}">Women</a>
                            <a class="dropdown-item" href="{{ route('kids.products') }}">Kids</a>
                            <a class="dropdown-item" href="{{ route('electronics.products') }}">Electronics</a>
                            <a class="dropdown-item" href="{{ route('cars-moto.products') }}">Cars & Moto</a>
                        </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>


                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="content-area">
        <div class="container-fluid mt-5">
            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="footer-text">© 2025 - Mon Site E-commerce. Tous droits réservés.</p>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            $('.menu-toggle').click(function () {
                $('body').toggleClass('menu-open');
            });

            // Optional: Prevent dropdown from closing when clicking inside
            $('.dropdown-menu').click(function (e) {
                e.stopPropagation();
            });
        });
    </script>
</body>
</html>
