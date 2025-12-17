<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DN Auto - Premium Towing Solutions</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #01205F;
            --blue: #32738A;
            --cream: #FAF7F2;
            --light-blue: #E1EBF7;
            --white: #F9FAFF;
            --off-white: #FFFCF7;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--navy);
            overflow-x: hidden;
            background: var(--off-white);
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(250, 247, 242, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(1, 32, 95, 0.1);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 600;
            color: var(--navy);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            position: relative;
        }

        .star {
            color: var(--blue);
            font-size: 20px;
        }

        .tagline {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--navy);
            margin-top: 2px;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .nav-links a {
            color: var(--navy);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: var(--blue);
        }

        .btn-admin {
            background: var(--navy);
            color: white;
            padding: 12px 28px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid var(--navy);
            box-shadow: 0 2px 10px rgba(1, 32, 95, 0.2);
            font-size: 14px;
            white-space: nowrap;
        }

        .btn-admin:hover {
            background: var(--blue);
            border-color: var(--blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(1, 32, 95, 0.3);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 50px 50px;
            background: linear-gradient(135deg, var(--cream) 0%, var(--white) 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(50, 115, 138, 0.1) 0%, transparent 70%);
            top: -200px;
            right: -200px;
            border-radius: 50%;
        }

        .hero-content {
            max-width: 1200px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 64px;
            font-weight: 600;
            line-height: 1.2;
            color: var(--navy);
            margin-bottom: 20px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-text .subtitle {
            font-size: 18px;
            color: var(--blue);
            margin-bottom: 30px;
            font-weight: 500;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease 0.2s forwards;
        }

        .hero-text p {
            font-size: 16px;
            line-height: 1.8;
            color: var(--navy);
            opacity: 0;
            margin-bottom: 40px;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease 0.4s forwards;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease 0.6s forwards;
        }

        .btn-primary {
            background: var(--navy);
            color: white;
            padding: 16px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 2px solid var(--navy);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary:hover {
            background: var(--blue);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(1, 32, 95, 0.3);
        }

        .btn-secondary {
            background: transparent;
            color: var(--navy);
            padding: 16px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid var(--navy);
            position: relative;
            overflow: hidden;
        }

        .btn-secondary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--navy);
            transition: left 0.4s;
            z-index: -1;
        }

        .btn-secondary:hover::before {
            left: 0;
        }

        .btn-secondary:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(1, 32, 95, 0.3);
        }

        .hero-image {
            position: relative;
            opacity: 0;
            transform: translateX(50px);
            animation: fadeInRight 1s ease 0.4s forwards;
        }

        @keyframes fadeInRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hero-image img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(1, 32, 95, 0.15);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hero-image:hover img {
            transform: scale(1.02);
            box-shadow: 0 30px 80px rgba(1, 32, 95, 0.25);
        }

        .floating-card {
            position: absolute;
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(1, 32, 95, 0.1);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .floating-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 20px 60px rgba(1, 32, 95, 0.2);
        }

        .floating-card.card-1 {
            top: 20%;
            left: -50px;
        }

        .floating-card.card-2 {
            bottom: 20%;
            right: -50px;
        }

        .floating-card i {
            font-size: 32px;
            color: var(--blue);
        }

        .floating-card .card-text h4 {
            font-size: 24px;
            font-weight: 600;
            color: var(--navy);
        }

        .floating-card .card-text p {
            font-size: 12px;
            color: var(--navy);
            opacity: 0.7;
            margin: 0;
        }

        /* Features Section */
        .features {
            padding: 100px 50px;
            background: var(--white);
        }

        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .section-header.animate-in {
            opacity: 1;
            transform: translateY(0);
        }

        .section-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            color: var(--navy);
            margin-bottom: 15px;
        }

        .section-header p {
            font-size: 16px;
            color: var(--navy);
            opacity: 0.7;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .feature-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid var(--light-blue);
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(50px);
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(50, 115, 138, 0.1), transparent);
            transition: left 0.5s;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            transform: translateY(-15px) scale(1.02);
            border-color: var(--blue);
            box-shadow: 0 25px 50px rgba(1, 32, 95, 0.2);
            background: linear-gradient(135deg, white 0%, var(--cream) 100%);
        }

        .feature-card.animate-in {
            opacity: 1;
            transform: translateY(0);
        }

        .feature-card i {
            font-size: 48px;
            color: var(--blue);
            margin-bottom: 20px;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            display: inline-block;
        }

        .feature-card:hover i {
            transform: scale(1.2) rotate(5deg);
            color: var(--navy);
        }

        .feature-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--navy);
            margin-bottom: 15px;
            transition: all 0.3s;
        }

        .feature-card:hover h3 {
            color: var(--blue);
            transform: translateY(-3px);
        }

        .feature-card p {
            font-size: 14px;
            line-height: 1.6;
            color: var(--navy);
            opacity: 0.7;
            transition: all 0.3s;
        }

        .feature-card:hover p {
            opacity: 1;
        }

        /* Stats Section */
        .stats {
            padding: 80px 50px;
            background: var(--navy);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .stats::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
            top: -300px;
            left: -300px;
            border-radius: 50%;
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .stat-item {
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.6s ease;
        }

        .stat-item.animate-in {
            opacity: 1;
            transform: scale(1);
        }

        .stat-item h3 {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            margin-bottom: 10px;
            color: var(--cream);
            transition: all 0.3s;
        }

        .stat-item:hover h3 {
            transform: scale(1.1);
            color: var(--blue);
        }

        .stat-item p {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0.8;
            transition: all 0.3s;
        }

        .stat-item:hover p {
            opacity: 1;
            letter-spacing: 3px;
        }

        /* CTA Section */
        .cta-section {
            padding: 100px 50px;
            background: linear-gradient(135deg, var(--light-blue) 0%, var(--cream) 100%);
            text-align: center;
        }

        .cta-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            color: var(--navy);
            margin-bottom: 20px;
        }

        .cta-section p {
            font-size: 18px;
            color: var(--navy);
            opacity: 0.8;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Footer */
        .footer {
            background: var(--navy);
            color: white;
            padding: 50px;
            text-align: center;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            margin-bottom: 10px;
        }

        .footer-tagline {
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            opacity: 0.7;
            margin-bottom: 30px;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.3s;
        }

        .footer-links a:hover {
            opacity: 1;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .social-icons a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background: white;
            color: var(--navy);
        }

        .copyright {
            font-size: 14px;
            opacity: 0.6;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Decorative Stars */
        .deco-star {
            display: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 20px;
            }

            .nav-links {
                display: none;
            }

            .hero-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero-text h1 {
                font-size: 42px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .floating-card {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-star star"></i>
            </div>
            <div>
                <div style="font-family: 'Playfair Display', serif;">DN Auto</div>
                <div class="tagline">Stay Gold • Do Good</div>
            </div>
        </div>
        <nav class="nav-links">
            <a href="#home">Home</a>
            <a href="#features">Features</a>
            <a href="#products">Products</a>
            <a href="#contact">Contact</a>
            <a href="/admin/login" class="btn-white">Admin Dashboard</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <i class="fas fa-star deco-star" style="top: 15%; left: 10%; font-size: 24px;"></i>
        <i class="fas fa-star deco-star" style="top: 70%; right: 15%; font-size: 32px; animation-delay: 2s;"></i>
        <i class="fas fa-star deco-star" style="bottom: 20%; left: 20%; font-size: 20px; animation-delay: 4s;"></i>
        
        <div class="hero-content">
            <div class="hero-text">
                <h1>Premium Towing Solutions for Your Vehicle</h1>
                <p class="subtitle">Durable • Quality • Classic • Easy • Do Good</p>
                <p>Solusi towing berkualitas premium untuk kendaraan Anda. Dengan teknologi terkini dan layanan profesional, kami hadir untuk memberikan pengalaman terbaik dalam pemasangan dan pembelian produk towing.</p>
                <div class="cta-buttons">
                    <a href="#products" class="btn-primary">
                        Lihat Produk <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#contact" class="btn-secondary">Hubungi Kami</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=600&h=400&fit=crop" alt="DN Auto Premium Towing">
                
                <div class="floating-card card-1">
                    <i class="fas fa-shield-alt"></i>
                    <div class="card-text">
                        <h4>100%</h4>
                        <p>Garansi Kualitas</p>
                    </div>
                </div>
                
                <div class="floating-card card-2">
                    <i class="fas fa-tools"></i>
                    <div class="card-text">
                        <h4>24/7</h4>
                        <p>Layanan Profesional</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="features-container">
            <div class="section-header">
                <h2>Kenapa Memilih DN Auto?</h2>
                <p>Kami memberikan layanan terbaik dengan standar kualitas tertinggi</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-certificate"></i>
                    <h3>Premium Quality</h3>
                    <p>Produk towing dengan kualitas terbaik dan material pilihan yang tahan lama</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-wrench"></i>
                    <h3>Professional Installation</h3>
                    <p>Tim profesional berpengalaman siap memasang dengan presisi tinggi</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-clock"></i>
                    <h3>Fast Service</h3>
                    <p>Layanan cepat dan efisien untuk kenyamanan Anda</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-money-bill-wave"></i>
                    <h3>Competitive Price</h3>
                    <p>Harga kompetitif dengan sistem pembayaran yang fleksibel</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-map-marked-alt"></i>
                    <h3>Wide Coverage</h3>
                    <p>Melayani area Jabodetabek dengan jangkauan luas</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-headset"></i>
                    <h3>Customer Support</h3>
                    <p>Dukungan pelanggan responsif siap membantu Anda</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-item">
                <h3>500+</h3>
                <p>Happy Customers</p>
            </div>
            <div class="stat-item">
                <h3>1000+</h3>
                <p>Installations</p>
            </div>
            <div class="stat-item">
                <h3>9</h3>
                <p>Coverage Areas</p>
            </div>
            <div class="stat-item">
                <h3>100%</h3>
                <p>Satisfaction</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" id="contact">
        <i class="fas fa-star deco-star" style="top: 20%; left: 15%; font-size: 28px;"></i>
        <i class="fas fa-star deco-star" style="bottom: 30%; right: 10%; font-size: 36px; animation-delay: 3s;"></i>
        
        <h2>Siap Upgrade Kendaraan Anda?</h2>
        <p>Hubungi kami sekarang dan dapatkan konsultasi gratis untuk solusi towing terbaik untuk kendaraan Anda.</p>
        <div class="cta-buttons" style="justify-content: center;">
            <a href="https://wa.me/6281234567890" class="btn-primary">
                <i class="fab fa-whatsapp"></i> WhatsApp Kami
            </a>
            <a href="tel:+6281234567890" class="btn-secondary">
                <i class="fas fa-phone"></i> Telepon
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">DN Auto</div>
            <div class="footer-tagline">Stay Gold • Do Good</div>
            
            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#features">Features</a>
                <a href="#products">Products</a>
                <a href="#contact">Contact</a>
                <a href="/admin/login">Admin</a>
            </div>
            
            <div class="social-icons">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
            
            <div class="copyright">
                © 2024 DN Auto. All rights reserved. | Dallas, Texas
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('.header');
            if (window.scrollY > 50) {
                header.style.boxShadow = '0 5px 20px rgba(1, 32, 95, 0.1)';
            } else {
                header.style.boxShadow = 'none';
            }
        });

        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('animate-in');
                    }, index * 100);
                }
            });
        }, observerOptions);

        // Observe all feature cards
        document.querySelectorAll('.feature-card').forEach(card => {
            observer.observe(card);
        });

        // Observe section headers
        document.querySelectorAll('.section-header').forEach(header => {
            observer.observe(header);
        });

        // Observe stat items
        document.querySelectorAll('.stat-item').forEach(stat => {
            observer.observe(stat);
        });

        // Counter animation for stats
        const animateCounter = (element, target) => {
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target + (element.textContent.includes('+') ? '+' : '') + (element.textContent.includes('%') ? '%' : '');
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current) + (element.textContent.includes('+') ? '+' : '') + (element.textContent.includes('%') ? '%' : '');
                }
            }, 30);
        };

        // Trigger counter animation when stats section is visible
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    document.querySelectorAll('.stat-item h3').forEach(stat => {
                        const text = stat.textContent;
                        const number = parseInt(text.replace(/\D/g, ''));
                        stat.textContent = '0' + text.replace(/\d+/g, '');
                        animateCounter(stat, number);
                    });
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        const statsSection = document.querySelector('.stats');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }

        // Add ripple effect to buttons
        document.querySelectorAll('.btn-primary, .btn-secondary, .btn-admin').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');
                
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });
    </script>
</body>
</html>