<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Agenda Balikpapan</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* BACKGROUND MODERN DARK SLATE */
            background-color: #0f172a;
            background-image: radial-gradient(circle at 50% 50%, rgba(5, 150, 105, 0.08) 0%, transparent 60%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-card {
            /* GLASSMORPHISM DARK CARD */
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            max-width: 450px;
            width: 100%;
            overflow: hidden;
        }
        
        /* Aksen garis emerald di atas card */
        .card-header-accent {
            height: 4px;
            background: linear-gradient(90deg, #059669, #34d399);
            width: 100%;
        }

        .form-control-dark {
            background-color: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }
        
        .form-control-dark:focus {
            background-color: rgba(15, 23, 42, 0.9);
            border-color: #059669;
            color: white;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
        }
        
        .form-control-dark::placeholder {
            color: #475569;
        }

        .btn-emerald-login {
            background: linear-gradient(135deg, #059669, #047857);
            color: white;
            border-radius: 50px;
            padding: 12px 20px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            letter-spacing: 0.02em;
        }
        
        .btn-emerald-login:hover {
            background: linear-gradient(135deg, #047857, #065f46);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(5, 150, 105, 0.4);
            color: white;
        }
        
        .text-muted-dark {
            color: #94a3b8 !important;
        }

        .form-check-input-dark:checked {
            background-color: #059669;
            border-color: #059669;
        }
        
        .link-emerald {
            color: #34d399;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
            transition: opacity 0.2s;
        }
        .link-emerald:hover {
            color: #6ee7b7;
            text-decoration: underline;
        }

        .alert-dark-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border-radius: 50px;
            font-size: 0.85rem;
            padding: 10px 20px;
        }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="card login-card p-4 pt-5">
            <!-- Garis Aksen Emerald -->
            <div class="card-header-accent"></div>

            <div class="card-body px-4 pb-4">
                <!-- Logo & Judul -->
                <div class="text-center mb-4">
                    <!-- Ganti src logo jika ingin pakai logo putih/monokrom agar kontras -->
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/98/Lambang_Kota_Balikpapan.png/486px-Lambang_Kota_Balikpapan.png" 
                         alt="Logo Balikpapan" 
                         height="60" 
                         class="mb-3"
                         style="filter: brightness(0) invert(1);"> <!-- Filter biar logo jadi putih -->
                    <h4 class="fw-bold text-white mb-1">Agenda Balikpapan</h4>
                    <p class="text-muted-dark small">Portal Resmi Pengelolaan Agenda Kota</p>
                </div>

                <!-- Alert Error Login -->
                @if ($errors->any())
                    <div class="alert alert-dark-danger alert-dismissible fade show mb-4">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first() }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Form Login -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted-dark mb-2">EMAIL ADDRESS</label>
                        <input type="email" 
                               name="email" 
                               class="form-control form-control-dark rounded-pill px-4 py-2 @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" 
                               required 
                               autofocus 
                               placeholder="nama@balikpapan.go.id">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted-dark mb-2">PASSWORD</label>
                        <input type="password" 
                               name="password" 
                               class="form-control form-control-dark rounded-pill px-4 py-2 @error('password') is-invalid @enderror" 
                               required 
                               placeholder="••••••••">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Remember Me & Lupa Password -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input form-check-input-dark" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted-dark" for="remember">Ingat Saya</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="link-emerald">Lupa Password?</a>
                        @endif
                    </div>

                    <!-- Tombol Login -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-emerald-login btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk Dashboard
                        </button>
                    </div>
                </form>

                <!-- Footer Kecil -->
                <div class="text-center mt-4 pt-3" style="border-top: 1px solid rgba(255,255,255,0.08);">
                    <small class="text-muted-dark">&copy; {{ date('Y') }} Pemkot Balikpapan</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>