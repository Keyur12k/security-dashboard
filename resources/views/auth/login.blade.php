<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - CyberTrack RBAC</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Inter", sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        
        
        .login-container {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 48px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .login-logo {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3);
        }
        
        .login-logo i {
            font-size: 32px;
            color: #0f0f23;
        }
        
        .login-title {
            color: #ffffff;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .login-subtitle {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }
        
        .form-group {
            position: relative;
            margin-bottom: 24px;
        }
        
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 16px 16px 16px 50px;
            height: 56px;
            color: #ffffff;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #00d9ff;
            box-shadow: 0 0 0 3px rgba(0, 217, 255, 0.15);
            outline: none;
        }
        
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }
        
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.4);
            font-size: 18px;
            transition: color 0.3s ease;
        }
        
        .form-control:focus ~ .input-icon {
            color: #00d9ff;
        }
        
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .password-toggle:hover {
            color: #00d9ff;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
        }
        
        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #00d9ff;
            cursor: pointer;
        }
        
        .remember-me label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            margin-left: 10px;
            cursor: pointer;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%);
            border: none;
            border-radius: 12px;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            color: #0f0f23;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 217, 255, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .btn-login::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-login:hover::before {
            left: 100%;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .login-footer p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }
        
        .login-footer a {
            color: #00d9ff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .login-footer a:hover {
            color: #00ff88;
        }
        
        .alert-error {
            background: rgba(255, 71, 87, 0.15);
            border: 1px solid rgba(255, 71, 87, 0.3);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .alert-error i {
            color: #ff4757;
            font-size: 20px;
        }
        
        .alert-error span {
            color: #ff4757;
            font-size: 14px;
        }
        
        .brand-text {
            background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .form-control.is-invalid {
            border-color: #ff4757 !important;
            background: rgba(255, 71, 87, 0.1) !important;
        }
        
        .field-error {
            color: #ff4757;
            font-size: 12px;
            margin-top: 6px;
            padding-left: 50px;
        }
        
        .password-requirements {
            font-size: 11px;
            margin-top: 8px;
            padding-left: 50px;
        }
        
        .password-requirements span {
            display: flex;
            align-items: center;
            gap: 6px;
            color: rgba(255, 255, 255, 0.4);
            transition: color 0.3s ease;
        }
        
        .password-requirements span.valid {
            color: #28a745;
        }
        
        .password-requirements span i {
            font-size: 8px;
        }
        
        .form-control.valid {
            border-color: #28a745 !important;
        }
        
        .alert-danger-custom {
            background: rgba(255, 71, 87, 0.15);
            border: 1px solid rgba(255, 71, 87, 0.4);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
            color: #ff6b7a;
            animation: shakeError 0.5s ease-in-out;
        }
        
        .alert-danger-custom i {
            font-size: 24px;
            color: #ff4757;
        }
        
        .alert-danger-custom strong {
            color: #ffffff;
            font-size: 15px;
        }
        
        .alert-danger-custom p {
            color: rgba(255, 107, 122, 0.9);
            font-size: 13px;
        }
        
        .alert-error-new {
            background: rgba(255, 71, 87, 0.15);
            border: 1px solid rgba(255, 71, 87, 0.4);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 14px;
            animation: shakeError 0.5s ease-in-out;
        }
        
        .alert-error-new .alert-icon {
            font-size: 22px;
            color: #ff4757;
            flex-shrink: 0;
        }
        
        .alert-error-new .alert-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        
        .alert-error-new .alert-content strong {
            color: #ffffff;
            font-size: 15px;
        }
        
        .alert-error-new .alert-content span {
            color: rgba(255, 107, 122, 0.9);
            font-size: 13px;
        }
        
        @keyframes shakeError {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
    </style>
</head>
<body>
    
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h1 class="login-title">Welcome Back</h1>
                <p class="login-subtitle">Sign in to CyberTrack RBAC</p>
            </div>

            @if(session('success'))
                <div class="alert-success" role="alert" style="background: rgba(40, 167, 69, 0.15); border: 1px solid rgba(40, 167, 69, 0.4); border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 14px;">
                    <i class="bi bi-check-circle-fill" style="font-size: 22px; color: #28a745;"></i>
                    <span style="color: #28a745; font-size: 14px;">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error-new" role="alert">
                    <i class="bi bi-exclamation-triangle-fill alert-icon"></i>
                    <div class="alert-content">
                        <strong>Login Failed</strong>
                        <span>{{ $errors->first() }}</span>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route("login") }}" id="loginForm">
                @csrf
                <div class="form-group">
                    <input type="email" class="form-control" id="email" name="email" value="{{ old("email") }}" placeholder="Email address" required autofocus>
                    <i class="bi bi-envelope-fill input-icon"></i>
                </div>

                <div class="form-group">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required minlength="8" maxlength="20">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <i class="bi bi-eye-slash-fill password-toggle" id="togglePassword"></i>
                </div>

                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Keep me signed in</label>
                </div>

                <button type="submit" class="btn btn-login">
                    <span>Sign In</span>
                </button>
            </form>

            <div class="login-footer">
                <p>Do not have an account? <a href="{{ route("register") }}">Create Account</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password visibility toggle
        const togglePassword = document.getElementById("togglePassword");
        const password = document.getElementById("password");
        
        togglePassword.addEventListener("click", function() {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
            this.classList.toggle("bi-eye-fill");
            this.classList.toggle("bi-eye-slash-fill");
        });
        
        // Password validation
        const passwordLength = document.getElementById("password-length");
        
        password.addEventListener("input", function() {
            if (this.value.length >= 8) {
                passwordLength.classList.add("valid");
                passwordLength.querySelector("i").className = "bi bi-check-circle-fill";
            } else {
                passwordLength.classList.remove("valid");
                passwordLength.querySelector("i").className = "bi bi-circle";
            }
            
            if (this.value.length >= 8 && !this.classList.contains("is-invalid")) {
                this.classList.add("valid");
            } else {
                this.classList.remove("valid");
            }
        });
        
        password.addEventListener("blur", function() {
            if (this.value.length > 0 && this.value.length < 8) {
                this.classList.add("is-invalid");
            }
        });
    </script>
</body>
</html>
