<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/User.php';

// Redirect if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports Store - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #ff6b35;
            --secondary-color: #004e89;
            --accent-color: #ffd23f;
            --dark-color: #1a1a1a;
            --light-color: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 50%, #1a1a1a 100%);
            color: white;
            padding: 120px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="sports" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23sports)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .sports-animation {
            position: absolute;
            font-size: 8rem;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .sports-animation:nth-child(1) { top: 10%; left: 10%; animation-delay: 0s; }
        .sports-animation:nth-child(2) { top: 20%; right: 15%; animation-delay: 2s; }
        .sports-animation:nth-child(3) { bottom: 20%; left: 20%; animation-delay: 4s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }

        .feature-card {
            transition: all 0.4s ease;
            border: none;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .feature-card .card-body {
            padding: 2rem;
            text-align: center;
        }

        .feature-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar {
            background: rgba(26, 26, 26, 0.95) !important;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.8rem;
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-custom {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-custom:hover::before {
            left: 100%;
        }

        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 107, 53, 0.4);
            color: white;
        }

        .btn-outline-custom {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 107, 53, 0.4);
        }

        .section-title {
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            border-radius: 2px;
        }

        .stats-section {
            background: linear-gradient(135deg, var(--dark-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" x="0" y="0" width="10" height="10" patternUnits="userSpaceOnUse"><circle cx="5" cy="5" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
        }

        .stat-item {
            text-align: center;
            padding: 2rem;
            position: relative;
            z-index: 2;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: var(--accent-color);
            display: block;
        }

        .about-section {
            background: var(--light-color);
            padding: 80px 0;
        }

        .sports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .sport-item {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .sport-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .sport-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }

        .footer {
            background: var(--dark-color);
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer h5 {
            color: var(--accent-color);
            margin-bottom: 1rem;
        }

        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            color: white;
            text-align: center;
            line-height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--accent-color);
            transform: translateY(-3px);
        }

        /* Additional Animations */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-30px); }
            60% { transform: translateY(-15px); }
        }

        @keyframes slideInUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .animate-on-scroll {
            animation: slideInUp 0.8s ease-out;
        }

        .hero-content h1 {
            animation: slideInUp 1s ease-out;
        }

        .hero-content h2 {
            animation: slideInUp 1.2s ease-out;
        }

        .hero-content p {
            animation: slideInUp 1.4s ease-out;
        }

        .hero-content .btn {
            animation: slideInUp 1.6s ease-out;
        }

        .feature-card {
            animation: slideInUp 0.8s ease-out;
        }

        .stat-item {
            animation: slideInUp 0.8s ease-out;
        }

        .sport-item {
            animation: slideInUp 0.8s ease-out;
        }

        /* Hover effects for sports icons */
        .sport-item:hover .sport-icon {
            animation: bounce 1s infinite;
        }

        /* Gradient text effect */
        .gradient-text {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Loading animation for buttons */
        .btn-custom:active {
            transform: scale(0.95);
        }

        /* Scroll indicator */
        .scroll-indicator {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            z-index: 1000;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 0;
            }
            
            .sports-animation {
                font-size: 4rem;
            }

            .display-3 {
                font-size: 2.5rem;
            }

            .display-4 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-dumbbell me-2"></i>Sports Store
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <!-- Animated Sports Icons -->
        <i class="fas fa-futbol sports-animation"></i>
        <i class="fas fa-basketball-ball sports-animation"></i>
        <i class="fas fa-baseball-ball sports-animation"></i>
        <i class="fas fa-volleyball-ball sports-animation"></i>
        <i class="fas fa-table-tennis sports-animation"></i>
        <i class="fas fa-golf-ball sports-animation"></i>
        
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="display-3 fw-bold mb-4">
                        <span class="text-warning">SPORTS</span> STORE
                    </h1>
                    <h2 class="h3 mb-4 text-light">Gear Up for Victory!</h2>
                    <p class="lead mb-4">Your ultimate destination for premium sports equipment. From professional athletes to weekend warriors, we fuel your passion for sports with top-quality gear and unbeatable service.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="register.php" class="btn btn-custom btn-lg">
                            <i class="fas fa-rocket me-2"></i>START YOUR JOURNEY
                        </a>
                        <a href="login.php" class="btn btn-outline-custom btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>LOGIN
                        </a>
                    </div>
                    <div class="mt-4">
                        <small class="text-light">
                            <i class="fas fa-shield-alt me-2"></i>Secure Shopping
                            <span class="mx-3">|</span>
                            <i class="fas fa-shipping-fast me-2"></i>Free Delivery
                            <span class="mx-3">|</span>
                            <i class="fas fa-medal me-2"></i>Premium Quality
                        </small>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="position-relative">
                        <i class="fas fa-trophy" style="font-size: 20rem; color: rgba(255, 255, 255, 0.1);"></i>
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <i class="fas fa-dumbbell" style="font-size: 8rem; color: var(--accent-color); animation: pulse 2s infinite;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="display-4 fw-bold section-title">Why Athletes Choose Us</h2>
                    <p class="lead">We fuel champions with premium equipment and unmatched service</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card feature-card h-100">
                        <div class="card-body">
                            <i class="fas fa-shipping-fast feature-icon"></i>
                            <h5 class="card-title fw-bold">Lightning Fast Delivery</h5>
                            <p class="card-text">Same-day delivery for urgent needs. Your gear arrives when you need it most, so you never miss a training session.</p>
                            <div class="mt-3">
                                <span class="badge bg-primary">FREE SHIPPING</span>
                                <span class="badge bg-success ms-2">24/7 DELIVERY</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card feature-card h-100">
                        <div class="card-body">
                            <i class="fas fa-trophy feature-icon"></i>
                            <h5 class="card-title fw-bold">Championship Quality</h5>
                            <p class="card-text">Professional-grade equipment used by Olympic athletes and world champions. Built to perform under pressure.</p>
                            <div class="mt-3">
                                <span class="badge bg-warning">PRO GRADE</span>
                                <span class="badge bg-info ms-2">OLYMPIC TESTED</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card feature-card h-100">
                        <div class="card-body">
                            <i class="fas fa-users feature-icon"></i>
                            <h5 class="card-title fw-bold">Expert Support</h5>
                            <p class="card-text">Former athletes and sports experts ready to guide you. Get personalized recommendations for your sport.</p>
                            <div class="mt-3">
                                <span class="badge bg-danger">EXPERT ADVICE</span>
                                <span class="badge bg-secondary ms-2">PERSONAL TRAINER</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="display-4 fw-bold">Our Impact in Numbers</h2>
                    <p class="lead">Trusted by athletes worldwide</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number">50K+</span>
                        <h5>Athletes Served</h5>
                        <p class="text-light">Professional and amateur athletes</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number">100+</span>
                        <h5>Sports Categories</h5>
                        <p class="text-light">From football to swimming</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number">99.9%</span>
                        <h5>Customer Satisfaction</h5>
                        <p class="text-light">Happy athletes worldwide</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <h5>Support Available</h5>
                        <p class="text-light">Always here for you</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sports Categories Section -->
    <section class="about-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="display-4 fw-bold section-title">Sports We Cover</h2>
                    <p class="lead">From the field to the court, we've got you covered</p>
                </div>
            </div>
            <div class="sports-grid">
                <div class="sport-item">
                    <i class="fas fa-futbol sport-icon"></i>
                    <h5>Football</h5>
                    <p>Professional football gear and equipment</p>
                </div>
                <div class="sport-item">
                    <i class="fas fa-basketball-ball sport-icon"></i>
                    <h5>Basketball</h5>
                    <p>Court-ready basketball equipment</p>
                </div>
                <div class="sport-item">
                    <i class="fas fa-table-tennis sport-icon"></i>
                    <h5>Tennis</h5>
                    <p>Rackets, balls, and court accessories</p>
                </div>
                <div class="sport-item">
                    <i class="fas fa-dumbbell sport-icon"></i>
                    <h5>Fitness</h5>
                    <p>Gym equipment and workout gear</p>
                </div>
                <div class="sport-item">
                    <i class="fas fa-running sport-icon"></i>
                    <h5>Running</h5>
                    <p>Running shoes and accessories</p>
                </div>
                <div class="sport-item">
                    <i class="fas fa-swimmer sport-icon"></i>
                    <h5>Swimming</h5>
                    <p>Swimming gear and pool equipment</p>
                </div>
                <div class="sport-item">
                    <i class="fas fa-golf-ball sport-icon"></i>
                    <h5>Golf</h5>
                    <p>Golf clubs, balls, and accessories</p>
                </div>
                <div class="sport-item">
                    <i class="fas fa-volleyball-ball sport-icon"></i>
                    <h5>Volleyball</h5>
                    <p>Volleyball equipment and gear</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5" style="background: linear-gradient(135deg, var(--light-color) 0%, #e9ecef 100%);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4">Fueling Champions Since 2020</h2>
                    <p class="lead">We're not just a store – we're your training partner. Our mission is to equip every athlete, from weekend warriors to Olympic champions, with the gear they need to perform at their absolute best.</p>
                    <p>Founded by former athletes who understand the importance of quality equipment, we've built relationships with the world's top sports brands to bring you professional-grade gear at competitive prices.</p>
                    <div class="row mt-4">
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Professional Athletes</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Olympic Partnerships</span>
                            </div>
                        </div>
                        <div class="col-6 mt-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Expert Guidance</span>
                            </div>
                        </div>
                        <div class="col-6 mt-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Quality Guarantee</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="register.php" class="btn btn-custom me-3">
                            <i class="fas fa-rocket me-2"></i>JOIN THE TEAM
                        </a>
                        <a href="#features" class="btn btn-outline-custom">
                            <i class="fas fa-info-circle me-2"></i>LEARN MORE
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="position-relative">
                        <i class="fas fa-medal" style="font-size: 15rem; color: var(--primary-color); opacity: 0.1;"></i>
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <div class="text-center">
                                <i class="fas fa-trophy" style="font-size: 6rem; color: var(--accent-color);"></i>
                                <h4 class="mt-3 fw-bold">Championship<br>Approved</h4>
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
                    <h5><i class="fas fa-dumbbell me-2"></i>SPORTS STORE</h5>
                    <p class="text-light">Your ultimate destination for premium sports equipment. Fueling champions since 2020.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold">SPORTS</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Football</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Basketball</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Tennis</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Fitness</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold">SUPPORT</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Help Center</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Shipping Info</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Returns</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold">ACCOUNT</h6>
                    <ul class="list-unstyled">
                        <li><a href="login.php" class="text-light text-decoration-none">Login</a></li>
                        <li><a href="register.php" class="text-light text-decoration-none">Register</a></li>
                        <li><a href="dashboard.php" class="text-light text-decoration-none">Dashboard</a></li>
                        <li><a href="#" class="text-light text-decoration-none">My Orders</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold">NEWSLETTER</h6>
                    <p class="text-light small">Get the latest sports news and exclusive offers!</p>
                    <div class="input-group">
                        <input type="email" class="form-control form-control-sm" placeholder="Your email">
                        <button class="btn btn-outline-warning btn-sm" type="button">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <p class="mb-0">&copy; 2024 Sports Store. All rights reserved. | <a href="#" class="text-light text-decoration-none">Privacy Policy</a> | <a href="#" class="text-light text-decoration-none">Terms of Service</a></p>
                </div>
                <div class="col-lg-6 text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <span class="me-3">Secure Payment:</span>
                        <i class="fab fa-cc-visa fa-2x me-2"></i>
                        <i class="fab fa-cc-mastercard fa-2x me-2"></i>
                        <i class="fab fa-cc-paypal fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator" id="scrollIndicator"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Scroll indicator
        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset;
            const docHeight = document.body.offsetHeight;
            const winHeight = window.innerHeight;
            const scrollPercent = scrollTop / (docHeight - winHeight);
            const scrollIndicator = document.getElementById('scrollIndicator');
            scrollIndicator.style.transform = 'scaleX(' + scrollPercent + ')';
        });

        // Smooth scrolling for anchor links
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

        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-on-scroll');
                }
            });
        }, observerOptions);

        // Observe all feature cards and stat items
        document.querySelectorAll('.feature-card, .stat-item, .sport-item').forEach(el => {
            observer.observe(el);
        });

        // Add loading animation to buttons
        document.querySelectorAll('.btn-custom, .btn-outline-custom').forEach(button => {
            button.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // Add parallax effect to hero section
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const heroSection = document.querySelector('.hero-section');
            if (heroSection) {
                heroSection.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });

        // Counter animation for stats
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            counters.forEach(counter => {
                const target = parseInt(counter.textContent.replace(/[^\d]/g, ''));
                const increment = target / 100;
                let current = 0;
                
                const updateCounter = () => {
                    if (current < target) {
                        current += increment;
                        counter.textContent = Math.ceil(current) + (counter.textContent.includes('+') ? '+' : '') + 
                                           (counter.textContent.includes('%') ? '%' : '') + 
                                           (counter.textContent.includes('/') ? '/7' : '');
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = counter.textContent;
                    }
                };
                updateCounter();
            });
        }

        // Trigger counter animation when stats section is visible
        const statsObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }
    </script>
</body>
</html>
