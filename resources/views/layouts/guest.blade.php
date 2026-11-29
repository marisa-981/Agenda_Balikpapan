<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap & Font Awesome CDN (GANTI VITE) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .login-card { max-width: 400px; margin: 100px auto; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card shadow-sm login-card border-0 rounded-4">
            <div class="card-body p-4">
                <!-- Logo / Judul -->
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-primary">{{ config('app.name', 'Agenda Balikpapan') }}</h3>
                    <p class="text-muted small">Silakan masuk ke akun Anda</p>
                </div>

                <!-- Slot Konten Login/Register -->
                {{ $slot }}
            </div>
        </div>
    </div>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>