<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #4F46E5;
            --secondary-color: #7C3AED;
            --accent-color: #06b6d4;
            --dark-color: #0f172a;
            --light-color: #f8fafc;
        }

        body {
            font-family: 'Outfit', sans-serif;
            color: #334155;
            background-color: var(--light-color);
            overflow-x: hidden;
        }

        /* Generic Utilities */
        .text-gradient {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        /* Navbar */
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease-in-out;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--dark-color) !important;
        }
        
        .nav-link {
            font-weight: 500;
            color: #475569 !important;
            transition: color 0.2s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        .btn-custom {
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: transparent;
        }
        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
            transform: translateY(-2px);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
        }
        .btn-primary-custom:hover {
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
            transform: translateY(-2px);
            color: white;
        }

        /* Hero Section */
        .hero-section {
            padding: 120px 0 80px;
            position: relative;
            background: linear-gradient(180deg, #f0fdf4 0%, #f8fafc 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        /* Using a subtle background shape */
        .hero-bg-shape {
            position: absolute;
            top: 0;
            right: 0;
            width: 50%;
            height: 100%;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.08), rgba(124, 58, 237, 0.08));
            border-bottom-left-radius: 100%;
            z-index: 0;
        }
        
        .hero-content {
            z-index: 1;
            position: relative;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            color: var(--dark-color);
        }

        .hero-text {
            font-size: 1.25rem;
            color: #64748b;
            margin-bottom: 2rem;
            max-width: 600px;
        }

        .hero-img {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            transform: perspective(1000px) rotateY(-5deg);
            transition: transform 0.5s ease;
            z-index: 1;
            position: relative;
            border: 1px solid rgba(255,255,255,0.5);
        }
        
        .hero-img:hover {
            transform: perspective(1000px) rotateY(0deg);
        }

        /* About Section */
        .about-section {
            padding: 100px 0;
            background: white;
        }
        
        .section-title {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--dark-color);
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: #64748b;
            margin-bottom: 3rem;
        }

        .about-features li {
            list-style: none;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            color: #475569;
        }

        .about-features li i {
            color: var(--primary-color);
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Features Section */
        .features-section {
            padding: 100px 0;
            background-color: var(--light-color);
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.02);
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            border-color: rgba(79, 70, 229, 0.2);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.1), rgba(124, 58, 237, 0.1));
            color: var(--primary-color);
        }

        .feature-title {
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 1rem;
            color: var(--dark-color);
        }
        
        .feature-text {
            color: #64748b;
            font-size: 0.95rem;
        }

        /* Screenshots Section */
        .screenshots-section {
            padding: 100px 0;
            background: white;
        }

        .screenshot-item {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        
        .screenshot-item:hover {
            transform: scale(1.02);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15);
        }
        
        .screenshot-item img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* CTA Section */
        .cta-section {
            padding: 100px 0;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            position: relative;
            overflow: hidden;
        }

        .cta-content {
            position: relative;
            z-index: 2;
            color: white;
            text-align: center;
        }

        .cta-content h2 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .cta-bg-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.1;
            background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0);
            background-size: 40px 40px;
            z-index: 1;
        }

        /* Footer */
        .footer {
            background-color: var(--dark-color);
            color: #94a3b8;
            padding: 3rem 0;
        }

        .footer-brand {
            font-size: 1.25rem;
            font-weight: 600;
            color: white;
            margin-bottom: 1rem;
            display: block;
        }
        
        .footer-text {
            font-size: 0.9rem;
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbar" data-bs-offset="100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top" id="navbar">
        <div class="container">
            <a class="navbar-brand text-gradient" href="#">
                <i class="fa-solid fa-boxes-stacked me-2"></i>IMS
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#screenshots">Screenshots</a>
                    </li>
                </ul>
                <div class="d-flex gap-2 mt-3 mt-lg-0">
                    <a href="{{ route('login') }}" class="btn btn-custom btn-outline-primary">Sign In</a>
                    <a href="{{ route('register') }}" class="btn btn-custom btn-primary-custom">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="hero-bg-shape"></div>
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3 fw-medium">🚀 Version 2.0 is Live</span>
                    <h1 class="hero-title">Inventory <br><span class="text-gradient">Management System</span></h1>
                    <p class="hero-text">A simple and efficient system to manage products, stock, suppliers, and shops. Enhance your business workflows today with our beautifully designed platform.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('register') }}" class="btn btn-custom btn-primary-custom btn-lg"><i class="fa-solid fa-rocket me-2"></i> Get Started</a>
                        <a href="{{ route('login') }}" class="btn btn-custom btn-outline-primary btn-lg"><i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Login</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('img/hero.png') }}" alt="Inventory Dashboard Illustration" class="hero-img img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 order-2 order-lg-1">
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="p-4 bg-light rounded-3 text-center h-100">
                                <i class="fa-solid fa-chart-line fs-1 text-primary mb-3"></i>
                                <h4 class="fw-bold">Real-time</h4>
                                <p class="text-muted small mb-0">Track transactions and stock instantly.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-4 bg-primary-subtle rounded-3 text-center h-100">
                                <i class="fa-solid fa-shield-halved fs-1 text-primary mb-3"></i>
                                <h4 class="fw-bold">Secure</h4>
                                <p class="text-muted small mb-0">Protected routes and safe data handling.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5 order-1 order-lg-2">
                    <span class="text-primary fw-bold text-uppercase tracking-wider small">About The System</span>
                    <h2 class="section-title mt-2">What does this system do?</h2>
                    <p class="section-subtitle">Our inventory system is built to scale with your business, whether you are managing a single warehouse or distributing across multiple shop locations.</p>
                    
                    <ul class="about-features ps-0">
                        <li><i class="fa-solid fa-check-circle"></i> Manage products and categories efficiently.</li>
                        <li><i class="fa-solid fa-check-circle"></i> Track stock movements (IN/OUT) accurately.</li>
                        <li><i class="fa-solid fa-check-circle"></i> Manage suppliers and associated ledgers.</li>
                        <li><i class="fa-solid fa-check-circle"></i> Control shop distributions and payments.</li>
                        <li><i class="fa-solid fa-check-circle"></i> Generate intuitive reports securely on a simple dashboard.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="container">
            <div class="text-center mb-5">
                <span class="text-primary fw-bold text-uppercase tracking-wider small">Everything You Need</span>
                <h2 class="section-title mt-2">Powerful Features</h2>
                <p class="section-subtitle mx-auto" style="max-width: 600px;">Experience a seamless workflow built with modern web technologies and optimized for peak performance.</p>
            </div>

            <div class="row g-4">
                <!-- Feature 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <h3 class="feature-title">Product Management</h3>
                        <p class="feature-text">Easily handle your complete product catalog, assign categories, and keep details up to date in an intuitive UI.</p>
                    </div>
                </div>
                
                <!-- Feature 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-arrow-right-arrow-left"></i>
                        </div>
                        <h3 class="feature-title">Stock Tracking</h3>
                        <p class="feature-text">Monitor every stock movement (IN/OUT). Never run out of your best-selling products again.</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-truck-field"></i>
                        </div>
                        <h3 class="feature-title">Supplier Management</h3>
                        <p class="feature-text">Keep track of your suppliers, organize vendor contacts, and effortlessly manage ledger balances.</p>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <h3 class="feature-title">Shop Management</h3>
                        <p class="feature-text">Distribute goods across multiple shops, record payments, and track outstanding balances clearly.</p>
                    </div>
                </div>

                <!-- Feature 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-file-export"></i>
                        </div>
                        <h3 class="feature-title">Import / Export</h3>
                        <p class="feature-text">Bulk update stock using simple CSV files, or export your existing lists to keep manual backups effortlessly.</p>
                    </div>
                </div>

                <!-- Feature 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-trash-can-arrow-up"></i>
                        </div>
                        <h3 class="feature-title">Soft Delete</h3>
                        <p class="feature-text">Safe data handling prevents accidental deletions. Retrieve records you thought were lost with a single click.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Screenshots Section -->
    <section class="screenshots-section" id="screenshots">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Explore The Interface</h2>
                <p class="section-subtitle mx-auto" style="max-width: 600px;">A sleek, visually stunning application tailored for usability. Experience top-tier design every time you log in.</p>
            </div>

            <div class="row align-items-center justify-content-center g-4">
                <div class="col-lg-10">
                    <div class="screenshot-item">
                        <img src="{{ asset('img/dashboard.png') }}" alt="Dashboard View">
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="screenshot-item">
                        <img src="{{ asset('img/products.png') }}" alt="Products View">
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="screenshot-item">
                        <img src="{{ asset('img/stock.png') }}" alt="Stock View">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section text-center">
        <div class="cta-bg-pattern"></div>
        <div class="container cta-content">
            <h2>Start managing your inventory easily</h2>
            <p class="lead mb-4 opacity-75">Join today and simplify your supply chain workflow entirely for free.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-light btn-custom btn-lg text-primary fw-bold px-4">Get Started</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-custom btn-lg px-4 border-2">Login</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <a href="#" class="footer-brand">
                <i class="fa-solid fa-boxes-stacked me-2"></i>Inventory Management System
            </a>
            <p class="footer-text mb-2">Built with passion & precision by The Developer.</p>
            <p class="footer-text mb-0">&copy; {{ date('Y') }} All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Smooth Scroll behavior -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Navbar blur on scroll
        window.addEventListener('scroll', function() {
            var navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1)';
            } else {
                navbar.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.05)';
            }
        });
    </script>
</body>
</html>
