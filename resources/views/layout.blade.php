<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ITG Peduli - Platform Donasi Mahasiswa</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        /* Agar Footer Selalu di Bawah (Sticky Footer) */
        body { 
            background-color: #f4f6f9; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }
        /* Gradient Header */
        .hero-header {
            background: linear-gradient(to right, #0d6efd, #0dcaf0);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
        }
        footer {
            margin-top: auto;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-heart-fill text-danger me-2"></i>ITG Peduli
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="#">Tentang Kami</a>
                    </li>

                    @if(session('is_admin_logged_in'))
                        <li class="nav-item ms-3">
                            <span class="text-white small me-2">Halo, Admin</span>
                            <a class="btn btn-danger btn-sm px-3" href="{{ route('admin.logout') }}">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    @else
                        <li class="nav-item ms-3">
                            <a class="nav-link text-warning border border-warning rounded px-3 py-1" href="{{ route('login.form') }}">
                                <i class="bi bi-lock-fill"></i> Admin Area
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    @if(Route::is('home') || Route::is('admin.home'))
    <div class="hero-header text-center">
        <div class="container">
            <h1 class="display-5 fw-bold">Mari Bantu Sesama</h1>
            <p class="lead mb-0">Platform gotong royong mahasiswa Institut Teknologi Garut.</p>
        </div>
    </div>
    @endif

    <div class="container mb-5">
        @yield('content')
    </div>

    <footer class="bg-white text-center py-4 text-muted border-top mt-auto">
        <div class="container">
            <small>&copy; {{ date('Y') }} Institut Teknologi Garut - Praktikum Pemrograman Web</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>