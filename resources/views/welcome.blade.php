<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberTrack RBAC - Secure Incident Reporting</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Inter", sans-serif; background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%); min-height: 100vh; overflow-x: hidden; }
        #particles-canvas { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; }
        .landing-container { position: relative; z-index: 1; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
        .landing-content { text-align: center; max-width: 700px; animation: fadeInUp 0.8s ease-out; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
        .logo-large { width: 100px; height: 100px; background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border-radius: 28px; display: flex; align-items: center; justify-content: center; margin: 0 auto 32px; box-shadow: 0 20px 50px rgba(0, 217, 255, 0.3); animation: pulse 3s ease-in-out infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        .logo-large i { font-size: 48px; color: #0f0f23; }
        .brand-title { font-size: 56px; font-weight: 700; margin-bottom: 16px; background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .brand-subtitle { font-size: 20px; color: rgba(255, 255, 255, 0.6); margin-bottom: 48px; }
        .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 48px; }
        .feature-card { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 28px 24px; text-align: center; transition: all 0.3s ease; }
        .feature-card:hover { transform: translateY(-8px); border-color: rgba(0, 217, 255, 0.3); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3); }
        .feature-icon { width: 60px; height: 60px; background: rgba(0, 217, 255, 0.15); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 28px; color: #00d9ff; }
        .feature-card h4 { font-size: 16px; font-weight: 600; margin-bottom: 8px; color: #ffffff; }
        .feature-card p { font-size: 13px; color: rgba(255, 255, 255, 0.5); margin: 0; }
        .cta-buttons { display: flex; gap: 16px; justify-content: center; }
        .btn-get-started { background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border: none; border-radius: 14px; padding: 16px 40px; font-size: 16px; font-weight: 600; color: #0f0f23; text-decoration: none; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 10px; }
        .btn-get-started:hover { transform: translateY(-3px); box-shadow: 0 15px 40px rgba(0, 217, 255, 0.4); color: #0f0f23; }
        .btn-learn-more { background: transparent; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 14px; padding: 16px 40px; font-size: 16px; font-weight: 500; color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: all 0.3s ease; }
        .btn-learn-more:hover { background: rgba(255, 255, 255, 0.05); border-color: rgba(255, 255, 255, 0.3); color: #ffffff; }
        @media (max-width: 768px) { .features-grid { grid-template-columns: 1fr; } .brand-title { font-size: 40px; } .cta-buttons { flex-direction: column; } }
    </style>
</head>
<body>
    <canvas id="particles-canvas"></canvas>
    <div class="landing-container">
        <div class="landing-content">
            <div class="logo-large"><i class="bi bi-shield-check"></i></div>
            <h1 class="brand-title">CyberTrack RBAC</h1>
            <p class="brand-subtitle">Secure Incident Reporting System with Role-Based Access Control</p>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-shield-lock"></i></div>
                    <h4>Secure Reporting</h4>
                    <p>Report cybersecurity incidents securely with end-to-end encryption</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-people"></i></div>
                    <h4>Role-Based Access</h4>
                    <p>Granular permissions for users, admins, and super admins</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-graph-up"></i></div>
                    <h4>Real-time Analytics</h4>
                    <p>Monitor incidents with interactive dashboards</p>
                </div>
            </div>
            <div class="cta-buttons">
                <a href="{{ route("login") }}" class="btn-get-started">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Get Started
                </a>
                <a href="{{ route("register") }}" class="btn-learn-more">Create Account</a>
            </div>
        </div>
    </div>
    <script>
        const canvas = document.getElementById("particles-canvas");
        const ctx = canvas.getContext("2d");
        let particles = [];
        function resizeCanvas() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();
        class Particle { constructor() { this.x = Math.random() * canvas.width; this.y = Math.random() * canvas.height; this.size = Math.random() * 3 + 1; this.speedX = Math.random() * 0.5 - 0.25; this.speedY = Math.random() * 0.5 - 0.25; this.opacity = Math.random() * 0.5 + 0.2; } update() { this.x += this.speedX; this.y += this.speedY; if (this.x > canvas.width) this.x = 0; if (this.x < 0) this.x = canvas.width; if (this.y > canvas.height) this.y = 0; if (this.y < 0) this.y = canvas.height; } draw() { ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2); ctx.fillStyle = "rgba(0, 217, 255, " + this.opacity + ")"; ctx.fill(); } }
        function connectParticles() { const maxDist = 180; for (let i = 0; i < particles.length; i++) for (let j = i; j < particles.length; j++) { const dx = particles[i].x - particles[j].x, dy = particles[i].y - particles[j].y, dist = Math.sqrt(dx * dx + dy * dy); if (dist < maxDist) { ctx.beginPath(); ctx.strokeStyle = "rgba(0, 217, 255, " + (0.1 - dist / 1800) + ")"; ctx.lineWidth = 0.5; ctx.moveTo(particles[i].x, particles[i].y); ctx.lineTo(particles[j].x, particles[j].y); ctx.stroke(); } } }
        function animate() { ctx.clearRect(0, 0, canvas.width, canvas.height); particles.forEach(p => { p.update(); p.draw(); }); connectParticles(); requestAnimationFrame(animate); }
        for (let i = 0; i < 120; i++) particles.push(new Particle());
        animate();
    </script>
</body>
</html>
