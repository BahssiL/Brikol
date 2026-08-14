<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bricole - Plateforme de Services</title>
    <link rel="icon" href="{{ asset('images/brkl.png') }}" type="image/png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        /* Global Styles */
        :root {
            --primary-gradient: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            --secondary-gradient: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            --success-gradient: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            --shadow-soft: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.12);
            --shadow-strong: 0 1rem 3rem rgba(0, 0, 0, 0.175);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }

        /* Navbar Styles */
        .navbar-custom {
            background: var(--primary-gradient) !important;
            box-shadow: var(--shadow-medium);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.75rem;
            transition: transform 0.3s ease;
            display: flex;
            align-items: center;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .brand-icon {
            font-size: 1.5rem;
            margin-right: 0.5rem;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-3px);
            }
            60% {
                transform: translateY(-2px);
            }
        }

        /* Navigation Links */
        .nav-link {
            padding: 0.75rem 1rem !important;
            border-radius: 0.375rem;
            transition: all 0.3s ease;
            margin: 0 0.25rem;
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transition: left 0.3s ease;
        }

        .nav-link:hover::before {
            left: 0;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        /* Role Badge */
        .role-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            margin-right: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* User Dropdown */
        .user-dropdown {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 0.375rem;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .user-dropdown:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Dropdown Menu */
        .dropdown-menu {
            border-radius: 0.75rem;
            margin-top: 0.5rem;
            min-width: 220px;
            border: none;
            box-shadow: var(--shadow-strong);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .dropdown-item {
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            border-radius: 0.375rem;
            margin: 0.25rem 0.5rem;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            transform: translateX(5px);
        }

        .dropdown-header {
            color: #6c757d;
            font-weight: 600;
            padding: 0.75rem 1rem;
        }

        /* Navigation Button */
        .nav-btn {
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-weight: 600;
        }

        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            background: white;
            color: #007bff;
        }

        /* Logout Button */
        .logout-btn {
            background: none;
            border: none;
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            transition: all 0.3s ease;
            margin: 0 0.25rem;
        }

        .logout-btn:hover {
            background: rgba(220, 53, 69, 0.8);
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content {
            min-height: calc(100vh - 200px);
            padding: 2rem 0;
        }

        /* Alert Styles */
        .alert {
            border: none;
            border-radius: 0.75rem;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-soft);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-dismissible .btn-close {
            opacity: 0.7;
        }

        /* Mobile Responsive */
        @media (max-width: 991px) {
            .navbar-brand {
                font-size: 1.5rem;
            }

            .role-badge {
                margin-bottom: 0.5rem;
                display: block;
                text-align: center;
            }

            .nav-link {
                margin: 0.25rem 0;
                text-align: center;
            }

            .nav-btn {
                margin-top: 0.5rem;
                width: 100%;
            }

            .logout-btn {
                width: 100%;
                text-align: center;
            }
        }

        /* Toggle Button */
        .navbar-toggler {
            padding: 0.375rem 0.75rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .navbar-toggler:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
        }

        /* Scroll to top button */
        .scroll-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            box-shadow: var(--shadow-medium);
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            z-index: 1000;
        }

        .scroll-top.show {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-strong);
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Enhanced Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand" href="{{ url('/') }}">
                <span class="brand-icon">🛠</span>
                <span>Bricole</span>
            </a>
            
            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Content -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        @php
                            $role = auth()->user()->role;
                            $userName = auth()->user()->name;
                        @endphp

                        <!-- User Role Badge -->
                        <li class="nav-item">
                            <span class="role-badge">
                                @if($role === 'worker')
                                    <i class="bi bi-tools me-1"></i>Artisan
                                @elseif($role === 'client')
                                    <i class="bi bi-person me-1"></i>Client
                                @elseif($role === 'admin')
                                    <i class="bi bi-shield-check me-1"></i>Admin
                                @endif
                            </span>
                        </li>

                        <!-- Role-based Navigation -->
                        @if($role === 'worker')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/worker/dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i>
                                    Tableau de bord
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('services.index') }}">
                                    <i class="bi bi-grid-3x3-gap me-1"></i>
                                    Mes services
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/worker/bookings') }}">
                                    <i class="bi bi-calendar-check me-1"></i>
                                    Réservations reçues
                                </a>
                            </li>
                        @elseif($role === 'client')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/client/dashboard') }}">
                                    <i class="bi bi-calendar-check me-1"></i>
                                    Mes réservations
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/client/browse') }}">
                                    <i class="bi bi-search me-1"></i>
                                    Parcourir
                                </a>
                            </li>
                        @elseif($role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/admin/dashboard') }}">
                                    <i class="bi bi-gear me-1"></i>
                                    Admin
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/admin/services') }}">
                                    <i class="bi bi-list-ul me-1"></i>
                                    Services
                                </a>
                            </li>
                        @endif

                        <!-- User Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle user-dropdown" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i>
                                {{ $userName }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <h6 class="dropdown-header">
                                        <i class="bi bi-person-circle me-2"></i>
                                        {{ $userName }}
                                    </h6>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                           
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                                        @csrf
                                        <button class="dropdown-item text-danger" type="submit">
                                            <i class="bi bi-box-arrow-right me-2"></i>
                                            Se déconnecter
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <!-- Guest Navigation -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/about') }}">
                                <i class="bi bi-info-circle me-1"></i>
                                À propos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                Connexion
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn nav-btn" href="{{ route('register') }}">
                                <i class="bi bi-person-plus me-1"></i>
                                Inscription
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Scroll to Top Button -->
    <button class="scroll-top" id="scrollTop">
        <i class="bi bi-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Scroll to top functionality
        window.addEventListener('scroll', function() {
            const scrollTop = document.getElementById('scrollTop');
            if (window.pageYOffset > 100) {
                scrollTop.classList.add('show');
            } else {
                scrollTop.classList.remove('show');
            }
        });

        document.getElementById('scrollTop').addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
</body>
</html>