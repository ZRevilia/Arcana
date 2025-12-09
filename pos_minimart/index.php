<?php
require_once 'config/config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Sistem Point of Sale Modern</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }

        .navbar {
            background: rgba(42, 157, 143, 1);
            padding: 1rem 2rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 100%;
            padding: 0 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.3rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .btn-masuk {
            background: white;
            color: #2a9d8f;
            padding: 0.5rem 1.5rem;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-masuk:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 60px;
            overflow: hidden;
        }

        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .hero-background img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #2a9d8f 0%, #264653 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.3);
            font-size: 1.5rem;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 600px;
            padding: 2rem;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .btn-mulai {
            background: #264653;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: transform 0.3s, box-shadow 0.3s;
            display: inline-block;
        }

        .btn-mulai:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            background: #589bb6ff;
        }

        .features {
            padding: 60px 2rem;
            background: #e8f4f2;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 1.5rem;
            margin-bottom: 2.5rem;
            color: #264653;
            font-weight: 700;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .feature-card {
            background: white;
            border-radius: 10px;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e0e0e0;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .feature-placeholder {
            color: #ccc;
            font-size: 0.9rem;
            text-align: center;
            padding: 1rem;
        }

        .stats {
            background: #e8f4f2;
            padding: 40px 2rem 60px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }

        .stat-item h3 {
            font-size: 2rem;
            margin-bottom: 0.3rem;
            color: #264653;
            font-weight: 700;
        }

        .stat-item p {
            font-size: 0.9rem;
            color: #666;
        }

        .cta {
            padding: 60px 2rem;
            background: white;
            text-align: center;
        }

        .cta h2 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: #264653;
            font-weight: 700;
        }

        .cta p {
            font-size: 1rem;
            color: #666;
            margin-bottom: 1.5rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-link {
            color: #2a9d8f;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
        }

        .cta-link:hover {
            text-decoration: underline;
        }

        .footer {
            background: #264653;
            color: white;
            padding: 30px 2rem;
            text-align: center;
        }

        .footer p {
            font-size: 0.85rem;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        .footer .sub-text {
            font-size: 0.75rem;
            opacity: 0.7;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 1.8rem;
            }
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .features-grid {
                grid-template-columns: 1fr;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="#" class="logo"><?php echo APP_NAME; ?></a>
            <a href="login.php" class="btn-masuk">Masuk</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-background">
            <img src="assets/lill.jpg" alt="Hero Image">
            <div class="hero-placeholder"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Toko Digital yang Lengkap & Terjangkau</h1>
            <p>Mulai perjalanan bisnis kamu dengan koleksi fitur terbaik dan pengelolaan yang mudah</p>
            <a href="login.php" class="btn-mulai">Mulai Sekarang</a>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h2 class="section-title">Fitur Unggulan</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-placeholder">[ Gambar Fitur 1 ]</div>
                </div>
                <div class="feature-card">
                    <div class="feature-placeholder">[ Gambar Fitur 2 ]</div>
                </div>
                <div class="feature-card">
                    <div class="feature-placeholder">[ Gambar Fitur 3 ]</div>
                </div>
                <div class="feature-card">
                    <div class="feature-placeholder">[ Gambar Fitur 4 ]</div>
                </div>
                <div class="feature-card">
                    <div class="feature-placeholder">[ Gambar Fitur 5 ]</div>
                </div>
                <div class="feature-card">
                    <div class="feature-placeholder">[ Gambar Fitur 6 ]</div>
                </div>
            </div>
        </div>
    </section>

    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>100%</h3>
                    <p>Akurat</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>Tersedia</p>
                </div>
                <div class="stat-item">
                    <h3>3</h3>
                    <p>Level Akses</p>
                </div>
                <div class="stat-item">
                    <h3>∞</h3>
                    <p>Transaksi</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>Siap Memulai?</h2>
            <p>Temukan pengalaman pengelolaan toko yang lebih rapi, cepat, dan modern dengan sistem kami.</p>
            <a href="login.php" class="cta-link">Login Sekarang!</a>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All Right Reserved.</p>
            <p class="sub-text">Dibuat dengan sepenuh hati untuk memudahkan anda.</p>
        </div>
    </footer>
</body>
</html>
