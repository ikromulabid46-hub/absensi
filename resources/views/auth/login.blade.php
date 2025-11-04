<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
    <title>E-Presensi</title>
    <meta name="description" content="Mobilekit HTML Mobile UI Kit">
    <meta name="keywords" content="bootstrap 4, mobile template, cordova, phonegap, mobile, html" />
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/icon/192x192.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="manifest" href="{{ asset('__manifest.json') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #f5c6cb;
            margin-bottom: 15px;
            display: none; /* Sembunyikan secara default */
        }
    </style>
</head>

<body class="bg-white">

    <!-- loader -->
    <div id="loader">
        <div class="spinner-border text-primary" role="status"></div>
    </div>
    <!-- * loader -->

    <!-- App Capsule -->
    <div id="appCapsule" class="pt-0">

        <div class="login-form mt-1">
            <div class="section">
                <img src="{{ asset('assets/img/login/login.jpg') }}" alt="image" class="form-image">
            </div>
            <div class="section mt-1">
                <h1>E-Presensi</h1>
                <h4>Silahkan Login</h4>
            </div>
            <div class="section mt-1 mb-5">
                <!-- Tampilkan pesan error jika ada -->
                @if(session('error'))
                    <div class="alert alert-danger" id="sessionError">
                        {{ session('error') }}
                    </div>
                @endif
                
                <!-- Div untuk menampilkan error dari AJAX -->
                <div class="alert alert-danger" id="ajaxError" style="display: none;"></div>
                
                <form action="{{ route('proseslogin') }}" method="POST" id="loginForm">
                    @csrf
                    <div class="form-group boxed">
                        <div class="input-wrapper">
                            <input type="text" class="form-control" id="nik" name="nik" placeholder="NIK" required>
                            <i class="clear-input">
                                <ion-icon name="close-circle"></ion-icon>
                            </i>
                        </div>
                    </div>

                    <div class="form-group boxed">
                        <div class="input-wrapper">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                            <i class="clear-input">
                                <ion-icon name="close-circle"></ion-icon>
                            </i>
                        </div>
                    </div>

                    <div class="form-links mt-2">
                        <div><a href="page-forgot-password.html" class="text-muted">Forgot Password?</a></div>
                    </div>

                    <div class="form-button-group">
                        <button type="submit" class="btn btn-success btn-block btn-lg" id="loginButton">Log in</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <!-- * App Capsule -->

    <!-- ///////////// Js Files ////////////////////  -->
    <!-- Jquery -->
    <script src="{{ asset('assets/js/lib/jquery-3.4.1.min.js') }}"></script>
    <!-- Bootstrap-->
    <script src="{{ asset('assets/js/lib/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/lib/bootstrap.min.js') }}"></script>
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@5.0.0/dist/ionicons/ionicons.js"></script>
    <!-- Owl Carousel -->
    <script src="{{ asset('assets/js/plugins/owl-carousel/owl.carousel.min.js') }}"></script>
    <!-- jQuery Circle Progress -->
    <script src="{{ asset('assets/js/plugins/jquery-circle-progress/circle-progress.min.js') }}"></script>
    <!-- Base Js File -->
    <script src="{{ asset('assets/js/base.js') }}"></script>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            var form = this;
            var button = document.getElementById('loginButton');
            var errorDiv = document.getElementById('ajaxError');
            var formData = new FormData(form);
            
            // Sembunyikan error session jika ada
            var sessionError = document.getElementById('sessionError');
            if (sessionError) {
                sessionError.style.display = 'none';
            }
            
            // Sembunyikan error AJAX sebelumnya
            errorDiv.style.display = 'none';
            errorDiv.innerHTML = '';
            
            // Tampilkan loading
            button.disabled = true;
            button.innerHTML = 'Loading...';
            
            // Selalu gunakan AJAX untuk semua device
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                // Periksa status response
                if (!response.ok) {
                    // Jika status bukan 2xx, lempar error dengan informasi response
                    return response.json().then(errorData => {
                        throw new Error(JSON.stringify({
                            status: response.status,
                            data: errorData
                        }));
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    window.location.href = data.redirect;
                } else if (data.status === 'error') {
                    // Tampilkan pesan error dari server di div error
                    errorDiv.innerHTML = data.message;
                    errorDiv.style.display = 'block';
                    
                    // Scroll ke atas agar user melihat error
                    errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    
                    button.disabled = false;
                    button.innerHTML = 'Log in';
                } else {
                    // Fallback untuk response tidak terduga
                    form.submit();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                
                try {
                    // Coba parsing error message sebagai JSON
                    const errorObj = JSON.parse(error.message);
                    if (errorObj.data && errorObj.data.message) {
                        // Tampilkan pesan error dari server di div error
                        errorDiv.innerHTML = errorObj.data.message;
                        errorDiv.style.display = 'block';
                        
                        // Scroll ke atas agar user melihat error
                        errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        errorDiv.innerHTML = 'Terjadi kesalahan. Silakan coba lagi.';
                        errorDiv.style.display = 'block';
                    }
                } catch (e) {
                    // Jika tidak bisa di-parse, tampilkan pesan umum
                    errorDiv.innerHTML = 'Terjadi kesalahan. Silakan coba lagi.';
                    errorDiv.style.display = 'block';
                }
                
                button.disabled = false;
                button.innerHTML = 'Log in';
            });
        });
    </script>
</body>

</html>