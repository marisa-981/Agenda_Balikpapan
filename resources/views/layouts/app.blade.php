<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- TITLE DINAMIS DARI PENGATURAN WEBSITE -->
    <title>@yield('title', \App\Models\Setting::get('app_name', 'Agenda Balikpapan'))</title>
    
    <!-- 1. BOOTSTRAP CSS (WAJIB ADA BIAR TAMPILAN RAPI) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- 2. FONT AWESOME (WAJIB ADA BIAR IKON MUNCUL) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- 3. GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* PALET WARNA EMERALD GREEN & CREAM */
            --emerald-primary: #059669;
            --emerald-dark: #047857;
            --cream-bg: #FDFBF7;
            --torino-red: #991b1b;
            --text-warm: #6B655B;
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--cream-bg); 
            color: #2D2D2D;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-brand img { height: 35px; margin-right: 8px; }
        
        /* ✅ NAVBAR EMERALD GREEN SOLID */
        .navbar-torino {
            background-color: var(--emerald-primary) !important; 
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.2);
        }
        
        .nav-link { font-weight: 500; color: rgba(255,255,255,0.9) !important; transition: all 0.3s; }
        .nav-link:hover, .nav-link.active { color: #ffffff !important; transform: translateY(-1px); }
        
        /* TOMBOL LOGIN NAVBAR */
        .btn-login-nav { 
            background: #ffffff; 
            color: var(--emerald-primary); 
            border-radius: 50px; 
            padding: 6px 20px; 
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
        }
        .btn-login-nav:hover { 
            background: var(--cream-bg); 
            color: var(--emerald-dark); 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* DROPDOWN MENU PUTIH BERSIH */
        .dropdown-menu { border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-radius: 12px; }
        
        /* FOOTER EMERALD DARK */
        .footer-torino {
            background-color: var(--emerald-dark);
            color: rgba(253, 251, 247, 0.8);
            margin-top: auto;
        }

        /* OVERRIDE WARNA PRIMARY BOOTSTRAP JADI EMERALD */
        .btn-primary {
            background-color: var(--emerald-primary) !important;
            border-color: var(--emerald-primary) !important;
            color: white !important;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: var(--emerald-dark) !important;
            border-color: var(--emerald-dark) !important;
        }
        
        .text-primary { color: var(--emerald-primary) !important; }
        .bg-primary { background-color: var(--emerald-primary) !important; }
        
        /* ✅ STYLE KHUSUS TABLE ADMIN JADI HIJAU EMERALD */
        .table thead th {
            background-color: var(--emerald-primary) !important;
            color: white !important;
            border-bottom: 2px solid var(--emerald-dark);
        }
        
        /* LINK WARNANYA JUGA IKUT EMERALD DI HALAMAN PUBLIK */
        a { color: var(--emerald-primary); text-decoration: none; }
        a:hover { color: var(--emerald-dark); }

        /* ✅ FIX DROPDOWN PANAH BERTUMPUK - VERSI AGRESIF FINAL */
        select.form-control,
        select.form-select,
        select {
            /* 1. PAKSA HILANGKAN SEMUA PANAH DEFAULT BROWSER */
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            
            /* 2. RESET BACKGROUND IMAGE APA PUN YANG MENUMPUK (INI KUNCINYA!) */
            background-image: none !important; 
            
            /* 3. TERAPKAN PANAH CUSTOM BARU DENGAN BACKGROUND SOLID */
            background-color: #1e293b !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23ffffff' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 1rem center !important;
            background-size: 12px !important;
            
            /* 4. PASTIKAN TEKS TIDAK NABRAK PANAH */
            padding-right: 2.5rem !important;
            color: #ffffff !important;
        }
    </style>
</head>
<body>

    <!-- NAVBAR EMERALD GREEN ADAPTIF -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-torino sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/98/Lambang_Kota_Balikpapan.png/486px-Lambang_Kota_Balikpapan.png" alt="Logo" class="bg-white rounded-circle p-1">
                <span class="fw-bold text-white">{{ \App\Models\Setting::get('app_name', 'Agenda Balikpapan') }}</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <!-- MENU BERANDA -->
                        <li class="nav-item me-2">
                            <a class="nav-link" href="{{ route('home') }}"><i class="fas fa-home me-1"></i> Beranda</a>
                        </li>

                        <!-- DROPDOWN KELOLA DATA -->
                        <li class="nav-item dropdown me-2">
                            <a class="nav-link dropdown-toggle" href="#" id="kelolaDataDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-database me-1"></i> Kelola Data
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                <li>
                                    <a class="dropdown-item py-2 {{ request()->routeIs('admin.events.*') ? 'active text-success fw-bold' : '' }}" 
                                       href="{{ route('admin.events.index') }}">
                                        <i class="fas fa-calendar-alt me-2 text-muted"></i> Agenda Acara
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 {{ request()->routeIs('admin.categories.*') ? 'active text-success fw-bold' : '' }}" 
                                       href="{{ route('admin.categories.index') }}">
                                        <i class="fas fa-tags me-2 text-muted"></i> Kategori / OPD
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 {{ request()->routeIs('admin.locations.*') ? 'active text-success fw-bold' : '' }}" 
                                       href="{{ route('admin.locations.index') }}">
                                        <i class="fas fa-map-marker-alt me-2 text-muted"></i> Lokasi
                                    </a>
                                </li>
                                
                                <!-- MENU BARU: PETA SEBARAN ACARA -->
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item py-2 fw-semibold text-primary" 
                                       href="{{ route('map') }}">
                                        <i class="fas fa-globe-asia me-2"></i> Peta Sebaran Acara
                                    </a>
                                </li>

                                <!-- MENU BARU: KALENDER AGENDA -->
                                <li>
                                    <a class="dropdown-item py-2 fw-semibold text-primary" 
                                       href="{{ route('calendar') }}">
                                        <i class="fas fa-calendar-days me-2"></i> Kalender Agenda
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item py-2 {{ request()->routeIs('admin.settings.*') ? 'active text-success fw-bold' : '' }}" 
                                       href="{{ route('admin.settings.index') }}">
                                        <i class="fas fa-cog me-2 text-muted"></i> Pengaturan Website
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                        <!-- USER PROFILE & LOGOUT -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                    <i class="fas fa-user text-success small"></i>
                                </div>
                                <span class="fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger py-2">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>

                    @else
                        <!-- MENU PUBLIK -->
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                        <li class="nav-item ms-2">
                            <a class="btn btn-login-nav" href="{{ route('login') }}">
                                <i class="fas fa-key me-1"></i> Masuk
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- FOOTER EMERALD DARK -->
    <footer class="footer-torino text-center py-4 mt-5">
        <div class="container">
            <small>{{ \App\Models\Setting::get('footer_text', '&copy; 2024 Agenda Balikpapan. Dibuat untuk Kota Nyaman.') }}</small>
        </div>
    </footer>

    <!-- 4. BOOTSTRAP JS (WAJIB ADA DI SINI BIAR DROPDOWN BISA DIKLIK) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>