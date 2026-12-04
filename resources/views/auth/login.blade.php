<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin - PO. 27 Trans</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .login-page {
            min-height: 100vh;
            background-color: #121212 !important;
            color: #e0e0e0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background-color: #1a1a1a !important;
            border: 1px solid #2e2e2e !important;
            border-radius: 16px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.5);
        }

        .login-card .form-control {
            background-color: #121212 !important;
            border: 1px solid #363636 !important;
            color: #ffffff !important;
            padding: 10px 14px;
            border-radius: 10px;
        }

        .login-card .form-control:focus {
            border-color: #ff6600 !important;
            box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.2) !important;
        }

        .login-card .form-control::placeholder {
            color: #777777;
        }

        .text-muted-custom {
            color: #a3a3a3 !important;
        }

        .demo-clue-box {
            background-color: #121212;
            border: 1px dashed rgba(255, 102, 0, 0.45);
            border-radius: 10px;
        }
    </style>
</head>
<body>
<div class="login-page">
    <div class="card login-card p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center gap-2 mb-3">
                <span class="bg-orange text-white fw-bold px-3 py-1 rounded fs-4">27</span>
                <span class="text-white fw-bold fs-4">TRANS</span>
            </div>
            <h4 class="fw-bold text-white mb-1">Login Admin</h4>
            <p class="small text-muted-custom mb-0">Masuk untuk mengelola panel PO. 27 Trans</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" autocomplete="off">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-white">Email Admin</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-orange">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Masukkan email"
                           autocomplete="off"
                           required
                           autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small fw-semibold text-white">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-orange">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password"
                           autocomplete="new-password"
                           required>
                    <button class="btn btn-dark border-secondary text-secondary" type="button" id="togglePassword" title="Tampilkan Password">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small text-muted-custom" for="remember">
                        Ingat saya
                    </label>
                </div>
                <a href="{{ route('home') }}" class="small text-decoration-none text-orange">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>

            <button type="submit" class="btn btn-orange w-100 py-2 fw-semibold rounded-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Admin
            </button>
        </form>

        <!-- Clue Akun Demo -->
        <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 text-center small">
            <div class="text-muted-custom mb-2">
                <i class="bi bi-info-circle me-1 text-orange"></i> Akun Dummy:
            </div>
            <div class="demo-clue-box d-inline-flex flex-wrap justify-content-center align-items-center gap-2 px-3 py-2">
                <span>
                    <span class="text-muted-custom">Email:</span>
                    <code class="text-warning user-select-all">admin@27trans.com</code>
                </span>
                <span class="text-muted-custom">/</span>
                <span>
                    <span class="text-muted-custom">Password:</span>
                    <code class="text-warning user-select-all">password123</code>
                </span>
            </div>
        </div>
    </div>
</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('togglePasswordIcon');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

        toggleIcon.classList.toggle('bi-eye', !isPassword);
        toggleIcon.classList.toggle('bi-eye-slash', isPassword);
    });
</script>
</body>
</html>