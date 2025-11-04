<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Aplikasi Mobile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta17/dist/css/tabler.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        body {
            background-color: #f5f5f5;
            display: flex;
            align-items: center;
            min-height: 100vh;
            padding: 20px 0;
        }
        .login-container {
            max-width: 900px;
            margin: 0 auto;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        .login-left {
            background: linear-gradient(135deg, #206bc4 0%, #1e60a5 100%);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-left h2 {
            font-weight: 600;
            margin-bottom: 15px;
        }
        .login-left p {
            opacity: 0.8;
        }
        .login-right {
            background: white;
            padding: 40px;
        }
        .login-logo {
            text-align: center;
        }
        .login-logo img {
            height: 150px;
            width: 250px;
        }
        .form-control:focus {
            border-color: #206bc4;
            box-shadow: 0 0 0 4px rgba(32, 107, 196, 0.15);
        }
        .btn-primary {
            background-color: #206bc4;
            border-color: #206bc4;
        }
        .btn-primary:hover {
            background-color: #1e60a5;
            border-color: #1e60a5;
        }
        .illustration {
            text-align: center;
            margin-top: 30px;
        }
        .illustration img {
            max-width: 100%;
            height: auto;
        }
        .error-message {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
            display: none;
        }
        .is-invalid {
            border-color: #dc3545 !important;
        }
        @media (max-width: 768px) {
            .login-left {
                padding: 30px 20px;
                text-align: center;
            }
            .login-right {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="row no-gutters">
                <div class="col-md-6 login-left">
                    <div class="illustration">
                        <img src="{{ asset('assets/img/login/login1.svg') }}" alt="Login Illustration">
                    </div>
                </div>
                <div class="col-md-6 login-right">
                    <h2 class="h3 text-center mb-4">Login ke Akun Anda</h2>
                    
                    <form id="loginForm" action="/prosesloginadmin" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" 
                                name="email" id="email" placeholder="Masukkan email admin" value="{{ old('email') }}" autofocus>
                            <div class="error-message" id="emailError"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" 
                                name="password" id="password" placeholder="Masukkan password">
                            <div class="error-message" id="passwordError"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-check">
                                <input type="checkbox" class="form-check-input" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}/>
                                <span class="form-check-label">Ingat saya</span>
                            </label>
                        </div>
                        <div class="form-footer">
                            <button type="submit" class="btn btn-primary w-100" id="loginButton">Masuk</button>
                        </div>
                    </form>
                    
                    <div class="text-center text-muted mt-3">
                        <a href="">Lupa password?</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta17/dist/js/tabler.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('loginForm');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const emailError = document.getElementById('emailError');
            const passwordError = document.getElementById('passwordError');
            
            // Fungsi untuk menampilkan pesan error
            function showError(input, errorElement, message) {
                errorElement.textContent = message;
                errorElement.style.display = 'block';
                input.classList.add('is-invalid');
            }
            
            // Fungsi untuk menghapus pesan error
            function clearError(input, errorElement) {
                errorElement.textContent = '';
                errorElement.style.display = 'none';
                input.classList.remove('is-invalid');
            }
            
            // Validasi form saat submit
            loginForm.addEventListener('submit', function(event) {
                let isValid = true;
                
                // Validasi email
                if (!emailInput.value.trim()) {
                    showError(emailInput, emailError, 'Email harus diisi');
                    isValid = false;
                } else if (!/\S+@\S+\.\S+/.test(emailInput.value)) {
                    showError(emailInput, emailError, 'Format email tidak valid');
                    isValid = false;
                } else {
                    clearError(emailInput, emailError);
                }
                
                // Validasi password
                if (!passwordInput.value.trim()) {
                    showError(passwordInput, passwordError, 'Password harus diisi');
                    isValid = false;
                } else {
                    clearError(passwordInput, passwordError);
                }
                
                // Jika form tidak valid, hentikan pengiriman
                if (!isValid) {
                    event.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal',
                        text: 'Harap Email dan Password Diisi!',
                    });
                }
            });
            
            // Event listeners untuk menghapus error saat input
            emailInput.addEventListener('input', function() {
                clearError(emailInput, emailError);
            });
            
            passwordInput.addEventListener('input', function() {
                clearError(passwordInput, passwordError);
            });
            
            // Tampilkan alert jika ada error dari server
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: '{{ session('error') }}',
                });
            @endif
            
            // Tampilkan alert jika ada session success (setelah logout)
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: '{{ session('success') }}',
                });
            @endif
        });
    </script>
</body>
</html>