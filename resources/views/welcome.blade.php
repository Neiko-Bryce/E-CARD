<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PROJECT E-CARD</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('template/dist/img/bilbao.png') }}">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            height: 100%;
            font-size: 14px;
        }

        /* Animated Maroon Gradient Background */
        body {
            background: linear-gradient(-45deg, #4A0404, #800020, #6B1428, #8B0000, #500000, #7B1E3A);
            background-size: 400% 400%;
            animation: gradientWave 15s ease infinite;
            overflow-x: hidden;
            position: relative;
        }

        @keyframes gradientWave {
            0% { background-position: 0% 50%; }
            25% { background-position: 100% 50%; }
            50% { background-position: 100% 100%; }
            75% { background-position: 0% 100%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating Particles */
        .particles-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .particle:nth-child(1) {
            width: 20px; height: 20px; left: 10%; top: 20%;
            animation-delay: 0s; animation-duration: 8s;
        }
        .particle:nth-child(2) {
            width: 15px; height: 15px; left: 70%; top: 30%;
            animation-delay: 2s; animation-duration: 10s;
        }
        .particle:nth-child(3) {
            width: 25px; height: 25px; left: 20%; top: 70%;
            animation-delay: 4s; animation-duration: 7s;
        }
        .particle:nth-child(4) {
            width: 12px; height: 12px; left: 80%; top: 60%;
            animation-delay: 1s; animation-duration: 9s;
        }
        .particle:nth-child(5) {
            width: 18px; height: 18px; left: 50%; top: 10%;
            animation-delay: 3s; animation-duration: 11s;
        }
        .particle:nth-child(6) {
            width: 22px; height: 22px; left: 30%; top: 80%;
            animation-delay: 5s; animation-duration: 6s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0.7;
            }
            50% {
                transform: translateY(-30px) rotate(180deg);
                opacity: 1;
            }
        }

        /* Split Layout */
        .split-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Welcome Panel */
        .welcome-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            color: white;
            position: relative;
            z-index: 10;
        }

        .welcome-content {
            max-width: 500px;
            text-align: center;
            animation: slideInFromLeft 1.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .welcome-title {
            font-size: clamp(1.8rem, 5vw, 3.5rem);
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 4px 8px rgba(0,0,0,0.3);
            letter-spacing: 2px;
        }

        .welcome-subtitle {
            font-size: clamp(1rem, 3vw, 1.5rem);
            font-weight: 300;
            letter-spacing: 1px;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .welcome-description {
            font-size: clamp(0.9rem, 2vw, 1.1rem);
            line-height: 1.6;
            opacity: 0.85;
            max-width: 400px;
            margin: 0 auto;
        }

        @keyframes slideInFromLeft {
            from {
                transform: translateX(-50px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Login Panel */
        .login-panel {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem clamp(1rem, 3vw, 2rem);
            position: relative;
            z-index: 10;
        }

        .login-box {
            width: 100%;
            max-width: 410px;
        }

        /* Login Card */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .card-body {
            padding: clamp(1.5rem, 4vw, 2.5rem) clamp(1.5rem, 4vw, 2rem);
        }

        /* Logo Section */
        .logo-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-wrapper {
            display: flex;
            justify-content: center;
            gap: clamp(5rem, 2vw, 1rem);
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .logo-container {
            width: clamp(80px, 25vw, 120px);
            height: clamp(80px, 25vw, 120px);
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(128, 0, 32, 0.3);
            border: 3px solid #800020;
            transition: transform 0.3s ease;
            font-size: 3rem;
        }

        .logo-container:hover {
            transform: scale(1.05);
        }

        .logo-container img {
            width: 105%;
            height: 105%;
            object-fit: contain;
        }

        .system-title {
            font-size: clamp(1.2rem, 3vw, 1.5rem);
            font-weight: 700;
            color: #800020;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
        }

        .system-subtitle {
            color: #6c757d;
            font-size: clamp(0.8rem, 2vw, 0.9rem);
            font-weight: 500;
        }

        /* Welcome Message */
        .welcome-message {
            text-align: center;
            color: #495057;
            font-size: clamp(0.9rem, 2vw, 1rem);
            margin-bottom: 1.5rem;
        }

        /* Alert Messages */
        .alert {
            border-radius: 10px;
            border: none;
            padding: clamp(0.8rem, 2vw, 1rem);
            margin-bottom: 1.5rem;
            font-size: clamp(0.8rem, 2vw, 0.9rem);
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .input-wrapper {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
        }

        .form-control {
            width: 100%;
            padding: clamp(0.8rem, 2vw, 1rem) clamp(0.8rem, 2vw, 1rem) clamp(0.8rem, 2vw, 1rem) clamp(2.5rem, 6vw, 3rem);
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: clamp(0.9rem, 2vw, 1rem);
            background: white;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .form-control:focus {
            border-color: #800020;
            box-shadow: 0 0 0 3px rgba(128, 0, 32, 0.1);
            outline: none;
        }

        .input-icon {
            position: absolute;
            left: clamp(0.8rem, 2vw, 1rem);
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: clamp(1rem, 2vw, 1.1rem);
        }

        .form-control:focus + .input-icon {
            color: #800020;
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: clamp(0.8rem, 2vw, 1rem);
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 50%;
            transition: all 0.3s ease;
            font-size: clamp(1rem, 2vw, 1.1rem);
        }

        .password-toggle:hover {
            color: #800020;
            background: rgba(128, 0, 32, 0.1);
        }

        /* Error Messages */
        .error-message {
            color: #dc3545;
            font-size: clamp(0.75rem, 2vw, 0.85rem);
            margin-top: 0.5rem;
            text-align: center;
        }

        /* Checkbox Section */
        .checkbox-section {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            cursor: pointer;
        }

        .checkbox-section input[type="checkbox"] {
            margin-right: 0.5rem;
            transform: scale(1.2);
            cursor: pointer;
        }

        .checkbox-section label {
            color: #6c757d;
            font-size: clamp(0.8rem, 2vw, 0.9rem);
            cursor: pointer;
        }

        /* Sign In Button */
        .signin-button {
            width: 100%;
            padding: clamp(0.8rem, 2vw, 1rem);
            background: linear-gradient(135deg, #800020, #A00028);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: clamp(0.9rem, 2vw, 1rem);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(128, 0, 32, 0.3);
        }

        .signin-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(128, 0, 32, 0.4);
        }

        .signin-button:active {
            transform: translateY(0);
        }

        .signin-button.loading {
            opacity: 0.8;
            pointer-events: none;
        }

        .button-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .loading-spinner {
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Icons using CSS */
        .icon-user::before { content: "👤"; }
        .icon-lock::before { content: "🔒"; }
        .icon-signin::before { content: "🎓"; }
        .icon-eye::before { content: "👁️"; }
        .icon-eye-slash::before { content: "🙈"; }
        .icon-warning::before { content: "⚠️"; }
        .icon-check::before { content: "✅"; }

        /* Navigation Links */
        .nav-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .nav-link {
            color: #800020;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
            font-size: clamp(0.8rem, 2vw, 0.9rem);
        }

        .nav-link:hover {
            background: rgba(128, 0, 32, 0.1);
            border-color: #800020;
        }

        .nav-link-border {
            border: 1px solid #800020;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .split-layout {
                flex-direction: column;
            }

            .welcome-panel {
                min-height: 40vh;
                padding: 2rem 1rem;
            }

            .login-panel {
                min-height: 60vh;
                padding: 2rem 1rem;
            }

            body {
                overflow-y: auto;
            }
        }

        @media (max-width: 768px) {
            .welcome-panel {
                min-height: 35vh;
                padding: 1.5rem 1rem;
            }

            .login-panel {
                padding: 1.5rem 1rem;
            }

            .welcome-content {
                max-width: 100%;
            }

            .particle {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .welcome-panel {
                min-height: 30vh;
                padding: 1rem;
            }

            .login-panel {
                padding: 1rem;
            }

            .login-box {
                max-width: 100%;
            }

            .login-card {
                border-radius: 15px;
            }

            .logo-wrapper {
                gap: 0.5rem;
            }
        }

        /* Landscape orientation adjustments for mobile */
        @media (max-height: 600px) and (orientation: landscape) {
            .split-layout {
                flex-direction: row;
            }

            .welcome-panel {
                min-height: 100vh;
                padding: 1rem;
            }

            .login-panel {
                padding: 1rem;
            }

            .welcome-title {
                font-size: 1.5rem;
                margin-bottom: 0.5rem;
            }

            .welcome-subtitle {
                font-size: 1rem;
                margin-bottom: 1rem;
            }

            .welcome-description {
                font-size: 0.85rem;
            }

            .card-body {
                padding: 1rem;
            }

            .logo-section {
                margin-bottom: 1rem;
            }

            .form-group {
                margin-bottom: 1rem;
            }
        }

        /* Extra small devices (very small phones) */
        @media (max-width: 320px) {
            .welcome-title {
                letter-spacing: 1px;
            }

            .system-title {
                letter-spacing: 0.5px;
            }

            .card-body {
                padding: 1.2rem 1rem;
            }
        }

        /* Tablet specific adjustments */
        @media (min-width: 768px) and (max-width: 992px) {
            .login-box {
                max-width: 500px;
            }

            .welcome-content {
                max-width: 600px;
            }
        }

        /* Large screens */
        @media (min-width: 1400px) {
            .login-box {
                max-width: 500px;
            }

            .welcome-content {
                max-width: 600px;
            }
        }

        /* Reduced motion for accessibility */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Touch device optimizations */
        @media (hover: none) and (pointer: coarse) {
            .signin-button:hover {
                transform: none;
            }

            .signin-button:active {
                transform: scale(0.98);
            }

            .logo-container:hover {
                transform: none;
            }

            .password-toggle {
                padding: 0.8rem;
            }
        }
    </style>
</head>

<body class="login-page">
    <!-- Animated Background Particles -->
    <div class="particles-container">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <!-- Split Layout -->
    <div class="split-layout">
        <!-- Welcome Panel (Left Side) -->
        <div class="welcome-panel">
            <div class="welcome-content">
                <h1 class="welcome-title">PROJECT E-CARDS</h1>
                <p class="welcome-subtitle">BILBAO UYBICO NATIONAL HIGH SCHOOL</p>
                <div class="welcome-description">
                    Empowering education through digital innovation and seamless student management
                </div>
            </div>
        </div>

        <!-- Login Panel (Right Side) -->
        <div class="login-panel">
            <div class="login-box">
                <div class="login-card">
                    <div class="card-body">
                        <!-- Logo Section -->
                        <div class="logo-section">
                            <div class="logo-wrapper">
                                <div class="logo-container">
                                    <img src="{{ asset('template/dist/img/deped.png') }}" alt="Deped Logo">
                                </div>
                                <div class="logo-container">
                                    <img src="{{ asset('template/dist/img/bilbao.png') }}" alt="Bilbao Logo">
                                </div>
                            </div>
                            <div class="system-title">BILBAO UYBICO NHS</div>
                        </div>
                        <p class="welcome-message">Sign in to access your dashboard</p>

                        <!-- Login Form -->
                        <form action="{{ route('login') }}" method="POST" id="loginForm">
                            @csrf

                            <!-- Session Status -->
                            @if (session('status'))
                                <div class="alert alert-success">
                                    <span class="icon-check"></span>
                                    {{ session('status') }}
                                </div>
                            @endif

                            <!-- Validation Errors -->
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <span class="icon-warning"></span>
                                    @foreach ($errors->all() as $error)
                                        {{ $error }}<br>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Email Field -->
                            <div class="form-group">
                                <div class="input-wrapper">
                                    <input type="email"
                                           class="form-control"
                                           name="email"
                                           placeholder="Email Address"
                                           value="{{ old('email') }}"
                                           autofocus
                                           required>
                                    <span class="input-icon icon-user"></span>
                                </div>
                            </div>

                            <!-- Password Field -->
                            <div class="form-group">
                                <div class="input-wrapper">
                                    <input type="password"
                                           class="form-control"
                                           name="password"
                                           id="passwordInput"
                                           placeholder="Password"
                                           required
                                           autocomplete="current-password">
                                    <span class="input-icon icon-lock"></span>
                                    <button type="button" class="password-toggle" onclick="togglePassword()">
                                        <span class="icon-eye" id="passwordIcon"></span>
                                    </button>
                                </div>
                            </div>

                            <!-- Show Password Checkbox -->
                            <div class="checkbox-section">
                                <input type="checkbox" id="showPassword" onchange="togglePasswordCheckbox()">
                                <label for="showPassword">Show Password</label>
                            </div>

                            <!-- Sign In Button -->
                            <button type="submit" class="signin-button" id="signinBtn">
                                <div class="button-content">
                                    <span class="icon-signin"></span>
                                    <span id="buttonText">Sign In</span>
                                </div>
                            </button>

                            <!-- Navigation Links
                            <div class="nav-links">
                                @if (Route::has('login'))
                                    @auth
                                        <a href="{{ url('/dashboard') }}" class="nav-link nav-link-border">
                                            Dashboard
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" class="nav-link">
                                            Log in
                                        </a>

                                        @if (Route::has('register'))
                                            <a href="{{ route('register') }}" class="nav-link nav-link-border">
                                                Register
                                            </a>
                                        @endif
                                    @endauth
                                @endif

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="nav-link">
                                        Forgot Password?
                                    </a>
                                @endif
                            </div>-->
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('passwordInput');
            const passwordIcon = document.getElementById('passwordIcon');
            const showPasswordCheckbox = document.getElementById('showPassword');

            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            passwordIcon.className = isPassword ? 'icon-eye-slash' : 'icon-eye';
            showPasswordCheckbox.checked = isPassword;
        }

        function togglePasswordCheckbox() {
            const checkbox = document.getElementById('showPassword');
            const passwordInput = document.getElementById('passwordInput');
            const passwordIcon = document.getElementById('passwordIcon');

            passwordInput.type = checkbox.checked ? 'text' : 'password';
            passwordIcon.className = checkbox.checked ? 'icon-eye-slash' : 'icon-eye';
        }

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const signinBtn = document.getElementById('signinBtn');
            const buttonText = document.getElementById('buttonText');

            signinBtn.classList.add('loading');
            signinBtn.disabled = true;
            buttonText.innerHTML = '<div class="loading-spinner"></div> Signing In...';
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                alert.style.transition = 'all 0.3s ease';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);

        // Enter key navigation
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const activeElement = document.activeElement;
                if (activeElement.name === 'email') {
                    document.getElementById('passwordInput').focus();
                    e.preventDefault();
                }
            }
        });

        // Focus management for better UX
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.querySelector('input[name="email"]');
            if (emailInput && !emailInput.value) {
                emailInput.focus();
            }
        });
    </script>
</body>
</html>
