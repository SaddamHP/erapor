<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - E-Rapor</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --bg-color: #eff3f8;
            --navbar-height: 70px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #5a5c69;
        }

        /* Navbar Styling */
        .navbar-custom {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            height: var(--navbar-height);
            padding: 0 1rem;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.2);
            padding: 2px;
            background: white;
        }

        .brand-text {
            font-weight: 700;
            letter-spacing: 0.5px;
            font-size: 1.2rem;
            color: white !important;
        }

        .nav-link-custom {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            transition: all 0.3s;
            padding: 0.5rem 1rem;
            border-radius: 50px;
        }

        .nav-link-custom:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
        }

        /* User Dropdown */
        .user-avatar {
            width: 35px;
            height: 35px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            margin-top: 10px;
        }

        .dropdown-item {
            padding: 10px 20px;
            font-size: 0.9rem;
            color: #555;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: var(--primary-color);
        }

        .dropdown-item.text-danger:hover {
            background-color: #fff5f5;
            color: #dc3545;
        }

        /* Main Content */
        .main-wrapper {
            flex: 1;
            padding-top: 30px;
            padding-bottom: 50px;
        }

        /* Footer */
        footer {
            background: white;
            padding: 20px 0;
            margin-top: auto;
            border-top: 1px solid #e3e6f0;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center gap-3" href="{{ route('admin.dashboard') }}">
                <img src="https://smanegeri1kampar.wordpress.com/wp-content/uploads/2017/04/cropped-logo12345-e1493149628556.png?w=40" class="brand-logo shadow-sm" alt="Logo">
                <span class="brand-text">E-Rapor <span class="fw-light opacity-75">Admin</span></span>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu Content -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto align-items-center gap-2">

                    <!-- Contoh Menu Tambahan (Opsional) -->
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link nav-link-custom">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <div class="vr text-white opacity-25 mx-2 d-none d-lg-block" style="height: 25px;"></div>
                    </li>

                    <!-- User Profile Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link d-flex align-items-center gap-2 cursor-pointer" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="text-end d-none d-md-block lh-1">
                                <small class="d-block text-white opacity-75" style="font-size: 0.7rem;">Signed in as</small>
                                <span class="text-white fw-bold" style="font-size: 0.9rem;">{{ auth()->user()->name }}</span>
                            </div>
                            <div class="user-avatar border border-2 border-white border-opacity-25">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end animate slideIn" aria-labelledby="userDropdown">
                            <li>
                                <h6 class="dropdown-header text-uppercase small fw-bold">Akun Saya</h6>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger fw-bold">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <div class="main-wrapper">
        <div class="container">
            <!-- Area Flash Message (Jika ada notifikasi sukses/gagal) -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <small class="text-muted fw-bold">&copy; {{ date('Y') }} SMK Masmur Pekanbaru.</small>
                    <small class="text-muted d-block d-md-inline">All rights reserved.</small>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <small class="text-muted">
                        E-Rapor System <span class="badge bg-secondary bg-opacity-10 text-secondary border ms-1">v1.0</span>
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Tambahan (Opsional) -->
    @stack('scripts')
</body>

</html>