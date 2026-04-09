<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - CyberTrack RBAC</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: "Inter", sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        #particles-canvas { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; }
        .register-container { position: relative; z-index: 1; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .register-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 48px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 0.6s ease-out;
        }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .register-header { text-align: center; margin-bottom: 40px; }
        .register-logo { width: 70px; height: 70px; background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3); }
        .register-logo i { font-size: 32px; color: #0f0f23; }
        .register-title { color: #ffffff; font-size: 28px; font-weight: 700; margin-bottom: 8px; }
        .register-subtitle { color: rgba(255, 255, 255, 0.6); font-size: 14px; }
        .form-group { position: relative; margin-bottom: 20px; }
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
        .form-control:focus { background: rgba(255, 255, 255, 0.08); border-color: #00d9ff; box-shadow: 0 0 0 3px rgba(0, 217, 255, 0.15); outline: none; }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.4); }
        .input-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: rgba(255, 255, 255, 0.4); font-size: 18px; transition: color 0.3s ease; }
        .form-control:focus ~ .input-icon { color: #00d9ff; }
        .password-toggle { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); color: rgba(255, 255, 255, 0.4); cursor: pointer; transition: color 0.3s ease; }
        .password-toggle:hover { color: #00d9ff; }
        .btn-register { background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border: none; border-radius: 12px; padding: 16px; font-size: 16px; font-weight: 600; color: #0f0f23; width: 100%; transition: all 0.3s ease; position: relative; overflow: hidden; }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0, 217, 255, 0.4); }
        .btn-register:active { transform: translateY(0); }
        .register-footer { text-align: center; margin-top: 32px; padding-top: 24px; border-top: 1px solid rgba(255, 255, 255, 0.1); }
        .register-footer p { color: rgba(255, 255, 255, 0.6); font-size: 14px; }
        .register-footer a { color: #00d9ff; text-decoration: none; font-weight: 500; }
        .register-footer a:hover { color: #00ff88; }
        .alert-error { background: rgba(255, 71, 87, 0.15); border: 1px solid rgba(255, 71, 87, 0.3); border-radius: 12px; padding: 14px 16px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; }
        .alert-error i { color: #ff4757; font-size: 20px; }
        .alert-error span { color: #ff4757; font-size: 14px; }
        .form-control.is-invalid { border-color: #ff4757 !important; background: rgba(255, 71, 87, 0.1) !important; }
        .field-error { color: #ff4757; font-size: 12px; margin-top: 6px; padding-left: 50px; display: block; }
    </style>
</head>
<body>
    <canvas id="particles-canvas"></canvas>
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <div class="register-logo"><i class="bi bi-person-plus-fill"></i></div>
                <h1 class="register-title">Create Account</h1>
                <p class="register-subtitle">Join CyberTrack RBAC</p>
            </div>
            @if($errors->any())
                <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i><span>{{ $errors->first() }}</span></div>
            @endif
            <form method="POST" action="{{ route("register") }}">
                @csrf
                <div class="form-group">
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old("name") }}" placeholder="Full Name" required autofocus>
                    <i class="bi bi-person-fill input-icon"></i>
                    @error('name')
                        <span class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old("email") }}" placeholder="Email Address" required>
                    <i class="bi bi-envelope-fill input-icon"></i>
                    @error('email')
                        <span class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Password" required minlength="8" maxlength="20">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <i class="bi bi-eye-slash-fill password-toggle" id="togglePassword"></i>
                    @error('password')
                        <span class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
                    <i class="bi bi-shield-lock-fill input-icon"></i>
                </div>
                <button type="submit" class="btn btn-register"><span>Create Account</span></button>
            </form>
            <div class="register-footer"><p>Already have an account? <a href="{{ route("login") }}">Sign In</a></p></div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.getElementById("togglePassword");
        const password = document.getElementById("password");
        togglePassword.addEventListener("click", function() {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
            this.classList.toggle("bi-eye-fill");
            this.classList.toggle("bi-eye-slash-fill");
        });
        const canvas = document.getElementById("particles-canvas");
        const ctx = canvas.getContext("2d");
        let particles = [];
        function resizeCanvas() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();
        class Particle { constructor() { this.x = Math.random() * canvas.width; this.y = Math.random() * canvas.height; this.size = Math.random() * 2 + 1; this.speedX = Math.random() * 0.5 - 0.25; this.speedY = Math.random() * 0.5 - 0.25; this.opacity = Math.random() * 0.5 + 0.2; } update() { this.x += this.speedX; this.y += this.speedY; if (this.x > canvas.width) this.x = 0; if (this.x < 0) this.x = canvas.width; if (this.y > canvas.height) this.y = 0; if (this.y < 0) this.y = canvas.height; } draw() { ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2); ctx.fillStyle = "rgba(0, 217, 255, " + this.opacity + ")"; ctx.fill(); } }
        function initParticles() { particles = []; const count = Math.min(100, Math.floor((canvas.width * canvas.height) / 15000)); for (let i = 0; i < count; i++) particles.push(new Particle()); }
        function connectParticles() { const maxDist = 150; for (let i = 0; i < particles.length; i++) for (let j = i; j < particles.length; j++) { const dx = particles[i].x - particles[j].x, dy = particles[i].y - particles[j].y, dist = Math.sqrt(dx * dx + dy * dy); if (dist < maxDist) { ctx.beginPath(); ctx.strokeStyle = "rgba(0, 217, 255, " + (0.15 - dist / 1000) + ")"; ctx.lineWidth = 0.5; ctx.moveTo(particles[i].x, particles[i].y); ctx.lineTo(particles[j].x, particles[j].y); ctx.stroke(); } } }
        function animate() { ctx.clearRect(0, 0, canvas.width, canvas.height); particles.forEach(p => { p.update(); p.draw(); }); connectParticles(); requestAnimationFrame(animate); }
        initParticles();
        animate();
    </script>
</body>
</html>
