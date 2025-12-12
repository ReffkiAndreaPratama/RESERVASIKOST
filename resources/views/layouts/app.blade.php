<!-- resources/views/layouts/user.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Dashboard') - Reservasi Kos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('img/favicon.ico') }}" rel="icon">

    <!-- Google Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries & Styles -->
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>
<div class="container-fluid bg-light d-flex p-0">

    <!-- Sidebar Start -->
    <div class="sidebar pe-4 pb-3 bg-white">
        <nav class="navbar navbar-light flex-column align-items-start">
            <a href="{{ route('dashboard') }}" class="navbar-brand mx-3 my-4">
                <h3 class="text-primary">Reservasi KOST</h3>
            </a>
            <div class="navbar-nav w-100 flex-column">
                <a href="{{ route('dashboard') }}" class="nav-item nav-link @if(request()->routeIs('dashboard')) active @endif">
                    <i class="fa fa-tachometer-alt me-2"></i>Dashboard
                </a>
                <a href="{{ route('reservasi.index') }}" class="nav-item nav-link @if(request()->routeIs('reservasi.*')) active @endif">
                    <i class="fa fa-calendar-check me-2"></i>Reservasi
                </a>
            </div>
        </nav>
    </div>
    <!-- Sidebar End -->

    <!-- Content Start -->
    <div class="content w-100">

        <!-- Navbar Start -->
        <nav class="navbar navbar-expand navbar-light bg-white sticky-top px-4 py-2 shadow-sm">
            <a href="#" class="sidebar-toggler flex-shrink-0 me-3">
                <i class="fa fa-bars"></i>
            </a>
            <div class="navbar-nav ms-auto align-items-center">
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                        <img class="rounded-circle me-2" src="{{ asset('img/user.jpg') }}" alt="Avatar" style="width: 40px; height: 40px;">
                        <span>{{ Auth::user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow">
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                           Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </nav>
        <!-- Navbar End -->

        <!-- Main Content -->
        <main class="p-4">
            @yield('content')
        </main>

    </div>
    <!-- Content End -->

</div>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('lib/chart/chart.min.js') }}"></script>
<script src="{{ asset('lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('lib/tempusdominus/js/moment.min.js') }}"></script>
<script src="{{ asset('lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
