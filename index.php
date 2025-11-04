<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Audit K3 - Kelompok 4</title>
    <link rel="icon" type="image/png" href="https://betracomtraining.com/wp-content/uploads/2022/08/LOGO-K3-TRANSPARANT-2048x1965.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.8.5/dist/dotlottie-wc.js" type="module"></script>
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #a8e6cf 0%, #dcedc1 100%);
            --secondary-gradient: linear-gradient(135deg, #dcedc1 0%, #ffd3b6 100%);
            --success-gradient: linear-gradient(135deg, #88c9a1 0%, #a8e6cf 100%);
            --pastel-green: #a8e6cf;
            --pastel-green-light: #dcedc1;
            --pastel-green-dark: #88c9a1;
            --pastel-orange: #ffd3b6;
            --pastel-yellow: #ffaaa5;
            --pastel-blue: #b2dfdb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #a8e6cf 0%, #dcedc1 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow-x: hidden;
        }

        /* Watermark */
        body::before {
            content: 'Kelompok 4';
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 14px;
            color: rgba(0, 0, 0, 0.4);
            font-weight: 600;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.7);
            padding: 8px 16px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }

        body::after {
            content: 'Putri • Keysha • Haikal • Rama';
            position: fixed;
            bottom: 20px;
            left: 20px;
            font-size: 12px;
            color: rgba(0, 0, 0, 0.4);
            font-weight: 500;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.7);
            padding: 6px 14px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(168, 230, 207, 0.3);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: #2e7d32;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link {
            color: #2e7d32 !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s ease;
            border-radius: 10px;
            padding: 8px 16px !important;
        }

        .nav-link:hover {
            background: var(--pastel-green);
            color: #2e7d32 !important;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding: 120px 0 80px;
        }

        .hero-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4rem;
        }

        .hero-text {
            flex: 1;
            max-width: 600px;
        }

        .hero-animation {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            color: #2e7d32;
            margin-bottom: 2rem;
            line-height: 1.1;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            color: #4a5568;
            margin-bottom: 3rem;
            line-height: 1.6;
        }

        .hero-badge {
            background: var(--primary-gradient);
            color: #2e7d32;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            display: inline-block;
            margin-bottom: 2rem;
            border: 2px solid rgba(168, 230, 207, 0.5);
        }

        /* Lottie Animation */
        .lottie-animation {
            width: 100%;
            max-width: 600px;
            height: 600px;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.1));
        }

        /* Buttons */
        .btn-primary-custom {
            background: var(--primary-gradient);
            color: #2e7d32;
            border: 2px solid #a8e6cf;
            padding: 15px 35px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-right: 15px;
            margin-bottom: 10px;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(168, 230, 207, 0.4);
            color: #2e7d32;
        }

        .btn-secondary-custom {
            background: rgba(255, 255, 255, 0.9);
            color: #2e7d32;
            border: 2px solid #a8e6cf;
            padding: 15px 35px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .btn-secondary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(168, 230, 207, 0.3);
            background: var(--pastel-green-light);
            color: #2e7d32;
        }

        /* Sections */
        .section {
            padding: 100px 0;
        }

        .section-title {
            text-align: center;
            color: #2e7d32;
            font-weight: 800;
            font-size: 3rem;
            margin-bottom: 2rem;
        }

        .section-subtitle {
            text-align: center;
            color: #718096;
            font-size: 1.3rem;
            max-width: 600px;
            margin: 0 auto 3rem;
        }

        /* Feature Cards */
        .feature-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            border: 1px solid rgba(168, 230, 207, 0.3);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 90px;
            height: 90px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 2.2rem;
            color: white;
        }

        .feature-title {
            color: #2e7d32;
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .feature-description {
            color: #718096;
            line-height: 1.6;
            font-size: 1.1rem;
        }

        /* Stats Section */
        .stats-section {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 5rem 2rem;
            margin: 2rem auto;
            max-width: 1200px;
        }

        .stat-item {
            text-align: center;
            padding: 1.5rem;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            color: #2e7d32;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #718096;
            font-weight: 600;
            font-size: 1.2rem;
        }

        /* About Section */
        .about-content {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 25px;
            padding: 3rem;
            backdrop-filter: blur(10px);
        }

        .team-card {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            border: 1px solid rgba(168, 230, 207, 0.3);
            transition: all 0.3s ease;
        }

        .team-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Footer */
        .footer {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(168, 230, 207, 0.3);
            padding: 4rem 0 2rem;
            margin-top: 4rem;
        }

        .footer-title {
            color: #2e7d32;
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: #718096;
            text-decoration: none;
            transition: color 0.3s ease;
            font-size: 1rem;
        }

        .footer-links a:hover {
            color: #2e7d32;
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        /* Decorative Elements */
        .decoration {
            position: absolute;
            border-radius: 50%;
            background: var(--pastel-green);
            opacity: 0.1;
            z-index: -1;
        }

        .decoration-1 {
            width: 400px;
            height: 400px;
            top: 10%;
            left: 5%;
        }

        .decoration-2 {
            width: 300px;
            height: 300px;
            bottom: 20%;
            right: 10%;
            background: var(--pastel-orange);
        }

        .decoration-3 {
            width: 200px;
            height: 200px;
            top: 40%;
            right: 20%;
            background: var(--pastel-blue);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero-title {
                font-size: 3.5rem;
            }
            .lottie-animation {
                max-width: 500px;
                height: 500px;
            }
        }

        @media (max-width: 992px) {
            .hero-content {
                flex-direction: column;
                text-align: center;
                gap: 3rem;
            }
            .hero-title {
                font-size: 3rem;
            }
            .hero-subtitle {
                font-size: 1.3rem;
            }
            .lottie-animation {
                max-width: 400px;
                height: 400px;
            }
            .section-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            .hero-subtitle {
                font-size: 1.2rem;
            }
            .section-title {
                font-size: 2.2rem;
            }
            .lottie-animation {
                max-width: 350px;
                height: 350px;
            }
            .btn-primary-custom,
            .btn-secondary-custom {
                width: 100%;
                justify-content: center;
                margin-right: 0;
            }
            .feature-card {
                padding: 2rem;
            }
            .stats-section {
                padding: 3rem 1rem;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2.2rem;
            }
            .hero-subtitle {
                font-size: 1.1rem;
            }
            .lottie-animation {
                max-width: 300px;
                height: 300px;
            }
            .section-title {
                font-size: 2rem;
            }
            .feature-icon {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }
            .feature-title {
                font-size: 1.3rem;
            }
            body::before,
            body::after {
                font-size: 10px;
                padding: 5px 10px;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-shield-check"></i>
                AuditK3
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="form_audit.php">Mulai Audit</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="decoration decoration-1 floating"></div>
        <div class="decoration decoration-2 floating" style="animation-delay: 2s;"></div>
        <div class="decoration decoration-3 floating" style="animation-delay: 4s;"></div>
        
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <span class="hero-badge">
                        <i class="bi bi-star-fill me-2"></i>Sistem Manajemen K3 Terintegrasi
                    </span>
                    <h1 class="hero-title">
                        Kelola Audit K3 dengan 
                        <span style="background: linear-gradient(135deg, #2e7d32, #43a047); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Efisien</span> 
                        dan Modern
                    </h1>
                    <p class="hero-subtitle">
                        Sistem audit K3 digital yang membantu perusahaan dalam mengelola, memantau, 
                        dan menganalisis proses audit Keselamatan dan Kesehatan Kerja dengan lebih efektif 
                        dan terstruktur.
                    </p>
                    <div class="hero-buttons">
                        <a href="form_audit.php" class="btn-primary-custom">
                            <i class="bi bi-play-circle"></i>
                            Mulai Audit Sekarang
                        </a>
                        <a href="list_audit.php" class="btn-secondary-custom">
                            <i class="bi bi-table"></i>
                            Lihat Data Audit
                        </a>
                    </div>
                </div>
                <div class="hero-animation">
                    <dotlottie-wc 
                        src="https://lottie.host/f2687609-4920-48b3-9c32-d9f2f45179b2/w6FhPjXJq0.lottie" 
                        class="lottie-animation" 
                        autoplay 
                        loop>
                    </dotlottie-wc>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section">
        <div class="container">
            <h2 class="section-title">Fitur Unggulan Sistem</h2>
            <p class="section-subtitle">
                Dilengkapi dengan berbagai fitur modern untuk mendukung proses audit K3 yang komprehensif
            </p>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #a8e6cf 0%, #88c9a1 100%);">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                        <h3 class="feature-title">Form Audit Digital</h3>
                        <p class="feature-description">
                            Form audit digital yang lengkap dan mudah diisi dengan validasi real-time 
                            untuk memastikan kelengkapan data.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #ffd3b6 0%, #ffaaa5 100%);">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h3 class="feature-title">Analisis Risiko</h3>
                        <p class="feature-description">
                            Sistem analisis risiko otomatis dengan perhitungan likelihood, severity, 
                            dan risk level untuk identifikasi bahaya.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #b2dfdb 0%, #80cbc4 100%);">
                            <i class="bi bi-list-check"></i>
                        </div>
                        <h3 class="feature-title">Manajemen Data</h3>
                        <p class="feature-description">
                            Kelola data audit dengan mudah melalui interface yang intuitif, 
                            termasuk fitur edit dan hapus data.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #88c9a1 0%, #a8e6cf 100%);">
                            <i class="bi bi-bar-chart"></i>
                        </div>
                        <h3 class="feature-title">Dashboard Analytics</h3>
                        <p class="feature-description">
                            Dashboard statistik real-time untuk memantau progress audit dan 
                            hasil analisis risiko.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #ffaaa5 0%, #ff8a80 100%);">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h3 class="feature-title">Tracking Tindak Lanjut</h3>
                        <p class="feature-description">
                            Pantau status tindak lanjut audit dari mulai belum selesai, 
                            dalam proses, hingga selesai.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #80cbc4 0%, #b2dfdb 100%);">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3 class="feature-title">Kepatuhan Regulasi</h3>
                        <p class="feature-description">
                            Memastikan kepatuhan terhadap regulasi K3 dengan dokumentasi 
                            yang terstruktur dan lengkap.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number" data-count="100">0</div>
                        <div class="stat-label">Audit Terselesaikan</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number" data-count="95">0</div>
                        <div class="stat-label">Tingkat Akurasi</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number" data-count="24">0</div>
                        <div class="stat-label">Jam Efisiensi</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number" data-count="99">0</div>
                        <div class="stat-label">Kepuasan Pengguna</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <div class="about-content">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h2 class="section-title text-start">Tentang Kami</h2>
                        <p class="lead" style="color: #718096; line-height: 1.7; font-size: 1.2rem;">
                            Kami adalah <strong>Kelompok 4</strong> yang beranggotakan Putri, Keysha, Haikal, dan Rama. 
                            Dengan semangat kolaborasi dan inovasi, kami mengembangkan sistem audit K3 digital 
                            untuk membantu perusahaan dalam menerapkan manajemen keselamatan dan kesehatan kerja 
                            yang efektif.
                        </p>
                        <p style="color: #718096; line-height: 1.7; font-size: 1.1rem;">
                            Sistem ini dirancang dengan antarmuka yang user-friendly dan fitur-fitur modern 
                            untuk memudahkan proses audit, analisis risiko, dan pelacakan tindak lanjut.
                        </p>
                        <div class="mt-4">
                            <a href="form_audit.php" class="btn-primary-custom">
                                <i class="bi bi-rocket-takeoff"></i>
                                Coba Sekarang
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="row g-3 text-center">
                            <div class="col-6">
                                <div class="team-card">
                                    <div class="feature-icon" style="background: linear-gradient(135deg, #a8e6cf 0%, #88c9a1 100%); width: 70px; height: 70px; font-size: 1.8rem;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <h5 style="color: #2e7d32; font-weight: 600;">Putri</h5>
                                    <small style="color: #718096;">Frontend Developer</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="team-card">
                                    <div class="feature-icon" style="background: linear-gradient(135deg, #ffd3b6 0%, #ffaaa5 100%); width: 70px; height: 70px; font-size: 1.8rem;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <h5 style="color: #2e7d32; font-weight: 600;">Keysha</h5>
                                    <small style="color: #718096;">UI/UX Designer</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="team-card">
                                    <div class="feature-icon" style="background: linear-gradient(135deg, #b2dfdb 0%, #80cbc4 100%); width: 70px; height: 70px; font-size: 1.8rem;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <h5 style="color: #2e7d32; font-weight: 600;">Haikal</h5>
                                    <small style="color: #718096;">Backend Developer</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="team-card">
                                    <div class="feature-icon" style="background: linear-gradient(135deg, #88c9a1 0%, #a8e6cf 100%); width: 70px; height: 70px; font-size: 1.8rem;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <h5 style="color: #2e7d32; font-weight: 600;">Rama</h5>
                                    <small style="color: #718096;">Project Manager</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="footer-title">
                        <i class="bi bi-shield-check me-2"></i>
                        Sistem Audit K3
                    </h5>
                    <p style="color: #718096; line-height: 1.6;">
                        Solusi digital terintegrasi untuk manajemen audit Keselamatan dan Kesehatan Kerja 
                        yang efisien dan modern.
                    </p>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">Menu</h5>
                    <ul class="footer-links">
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#features">Fitur</a></li>
                        <li><a href="#about">Tentang</a></li>
                        <li><a href="form_audit.php">Mulai Audit</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Halaman</h5>
                    <ul class="footer-links">
                        <li><a href="form_audit.php">Form Audit</a></li>
                        <li><a href="list_audit.php">List Audit</a></li>
                        <li><a href="#about">Tim Kami</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5 class="footer-title">Kontak</h5>
                    <ul class="footer-links">
                        <li><i class="bi bi-people me-2"></i>Kelompok 4</li>
                        <li><i class="bi bi-person me-2"></i>Putri, Keysha, Haikal, Rama</li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: rgba(168, 230, 207, 0.3);">
            <div class="text-center" style="color: #718096;">
                <p>&copy; 2024 Sistem Audit K3 - Kelompok 4. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Counter animation for stats
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.stat-number');
            const speed = 200;

            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute('data-count');
                    const count = +counter.innerText;
                    const increment = target / speed;

                    if (count < target) {
                        counter.innerText = Math.ceil(count + increment);
                        setTimeout(updateCount, 1);
                    } else {
                        counter.innerText = target;
                    }
                };

                updateCount();
            });

            // Smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Lottie animation fallback
            const lottieElement = document.querySelector('dotlottie-wc');
            if (lottieElement) {
                lottieElement.addEventListener('load', function() {
                    console.log('Lottie animation loaded successfully');
                });
                
                lottieElement.addEventListener('error', function() {
                    console.log('Lottie animation failed to load');
                });
            }
        });
    </script>
</body>
</html>