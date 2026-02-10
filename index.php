<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bhariya Nepal - Your Logistics Helper</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Shared Colors from your Branding */
        :root {
            --primary-dark: #1e293b;
            --accent-orange: #e67e22;
            --hero-gradient: linear-gradient(135deg, #2c3e50 0%, #1e293b 100%);
        }

        /* Navigation Header Fixes */
        .nav-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(30, 41, 59, 0.95);
            backdrop-filter: blur(10px);
            padding: 0.75rem 2rem;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-image {
            height: 45px; /* Perfect size for Nav */
            width: auto;
            object-fit: contain;
        }

        .logo-text-group {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .nav-brand-name {
            color: white;
            font-size: 1.4rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: -0.5px;
        }

        .nav-brand-tagline {
            color: var(--accent-orange);
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 2px;
        }

        /* Hero Section Updates */
        .hero-section {
            min-height: 100vh;
            background: var(--hero-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .hero-logo-box {
            width: 150px;
            height: 150px;
            background: white;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            padding: 20px;
            animation: float 3s ease-in-out infinite;
        }

        .hero-logo-box img {
            width: 100%;
            height: auto;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        /* Standardize other styles from your original code */
        .nav-links { display: flex; gap: 2rem; list-style: none; }
        .nav-links a { color: rgba(255, 255, 255, 0.9); text-decoration: none; font-weight: 500; }
        .nav-links a:hover { color: var(--accent-orange); }
        .nav-cta { display: flex; gap: 1rem; }
        .nav-btn { padding: 0.5rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; }
        .nav-btn-login { color: white; border: 2px solid rgba(255, 255, 255, 0.3); }
        .nav-btn-register { background: var(--accent-orange); color: white; }
    </style>
</head>
<body>

    <header class="nav-header">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <img src="logo.png" alt="Bhariya Logo" class="logo-image">
                <div class="logo-text-group">
                    <span class="nav-brand-name">Bhariya</span>
                    <span class="nav-brand-tagline">Logistics</span>
                </div>
            </a>

            <ul class="nav-links">
                <li><a href="#features">Features</a></li>
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#about">About</a></li>
            </ul>

            <div class="nav-cta">
                <a href="login.php" class="nav-btn nav-btn-login">Login</a>
                <a href="register.php" class="nav-btn nav-btn-register">Get Started</a>
            </div>
        </div>
    </header>

    <section class="hero-section">
        <div class="hero-content" style="text-align: center; z-index: 1;">
            <div class="hero-logo-box">
                <img src="logo.png" alt="Bhariya Logo">
            </div>
            <h1 style="color: white; font-size: 3.5rem; margin-bottom: 0.5rem;">Bhariya Nepal</h1>
            <p style="color: rgba(255,255,255,0.8); font-size: 1.5rem; margin-bottom: 3rem;">Authentic Freight Solutions for the Himalayas</p>
            
            <div class="hero-buttons" style="display: flex; gap: 1.5rem; justify-content: center;">
                <a href="register.php" class="nav-btn nav-btn-register" style="padding: 1.25rem 3rem;">Start Moving Cargo</a>
                <a href="driver_dashboard.php" class="nav-btn nav-btn-login" style="padding: 1.25rem 3rem; background: rgba(255,255,255,0.1);">Driver Portal</a>
            </div>
        </div>
    </section>

    <script>
        // Smooth scroll script from your original file
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>