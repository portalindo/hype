<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $datawebsite->meta ?? 'HypeMusic - Platform Manajemen Musik' }}">
        <meta name="keywords" content="{{ $datawebsite->meta ?? 'musik, composer, royalti, manajemen musik' }}">
        <meta name="author" content="{{ $datawebsite->meta ?? 'HypeMusic' }}">
        <link rel="icon" type="image/x-icon" href="{{ $datawebsite->icon ?? asset('favicon.ico') }}">

        <title>{{ $datawebsite->title ?? 'HypeMusic' }}</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Swiper.js CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

        <!-- Theme Colors CSS -->
        {{-- <link rel="stylesheet" href="{{ asset('assets/css/theme-colors.css') }}"> --}}

        <!-- Custom styles -->
        <style>
            :root {
                --primary-color: #212529;
                --secondary-color: #495057;
                --accent-color: #4ade80;
                --text-color: #FFFFFF;
                --dark-bg: #1e293b;
                --light-bg: #f8f9fa;
                --section-padding: 80px 0;
            }

            body {
                font-family: 'Poppins', sans-serif;
                color: #333;
                overflow-x: hidden;
                background-color: var(--light-bg);
            }

            .btn-primary {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
            }

            .btn-primary:hover {
                background-color: var(--secondary-color);
                border-color: var(--secondary-color);
            }

            .btn-accent {
                background-color: var(--accent-color);
                border-color: var(--accent-color);
                color: white;
            }

            .btn-accent:hover {
                background-color: #3cbe6c;
                border-color: #3cbe6c;
                color: white;
            }

            .text-accent {
                color: var(--accent-color);
            }

            /* Hero Section */
            .hero {
                color: white;
                padding: 150px 0;
                position: relative;
                overflow: hidden;
            }

            /* Swiper Hero Carousel */
            .swiper-hero {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: -1;
            }

            .swiper-slide {
                height: 100vh;
                min-height: 500px;
                position: relative;
            }

            .swiper-slide::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.7);
                z-index: 1;
            }

            .swiper-slide img {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .hero-content {
                position: relative;
                z-index: 10;
            }

            /* Swiper Navigation */
            .swiper-button-next,
            .swiper-button-prev {
                color: rgba(255, 255, 255, 0.8);
                background: rgba(0, 0, 0, 0.3);
                width: 50px;
                height: 50px;
                border-radius: 50%;
                transition: all 0.3s ease;
            }

            .swiper-button-next:hover,
            .swiper-button-prev:hover {
                color: white;
                background: rgba(0, 0, 0, 0.5);
            }

            .swiper-button-next:after,
            .swiper-button-prev:after {
                font-size: 20px;
            }

            /* Swiper Pagination */
            .swiper-pagination-bullet {
                width: 12px;
                height: 12px;
                background: rgba(255, 255, 255, 0.5);
                opacity: 1;
            }

            .swiper-pagination-bullet-active {
                background: var(--accent-color);
            }

            /* Features Section */
            .features {
                padding: var(--section-padding);
            }

            .feature-box {
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.05);
                transition: all 0.3s ease;
                height: 100%;
                background-color: white;
            }

            .feature-box:hover {
                transform: translateY(-10px);
                box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            }

            .feature-icon {
                width: 70px;
                height: 70px;
                background-color: var(--accent-color);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 20px;
                color: white;
                font-size: 28px;
            }

            /* Stats Section */
            .stats {
                background-color: var(--dark-bg);
                color: white;
                padding: var(--section-padding);
            }

            .stat-item {
                text-align: center;
            }

            .stat-number {
                font-size: 48px;
                font-weight: 700;
                color: var(--accent-color);
                margin-bottom: 10px;
            }

            /* Testimonials */
            .testimonials {
                padding: var(--section-padding);
                background-color: #f8f9fa;
            }

            .testimonial-card {
                background-color: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.05);
                margin-bottom: 30px;
            }

            .testimonial-img {
                width: 60px;
                height: 60px;
                border-radius: 50%;
                object-fit: cover;
                margin-right: 15px;
            }

            /* Pricing */
            .pricing {
                padding: var(--section-padding);
            }

            .pricing-table {
                background-color: white;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.05);
                padding: 40px;
                transition: all 0.3s ease;
                height: 100%;
            }

            .pricing-table:hover {
                transform: scale(1.03);
                box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            }

            .pricing-header {
                text-align: center;
                margin-bottom: 30px;
            }

            .price {
                font-size: 48px;
                font-weight: 700;
                color: var(--primary-color);
            }

            .pricing-features {
                list-style: none;
                padding: 0;
                margin: 0 0 30px;
            }

            .pricing-features li {
                padding: 10px 0;
                border-bottom: 1px solid #eee;
            }

            .pricing-features li i {
                color: var(--accent-color);
                margin-right: 10px;
            }

            /* Footer */
            .footer {
                background-color: var(--dark-bg);
                color: white;
                padding: 60px 0 30px;
            }

            .footer h5 {
                margin-bottom: 20px;
                font-weight: 600;
            }

            .footer-links {
                list-style: none;
                padding: 0;
            }

            .footer-links li {
                margin-bottom: 10px;
            }

            .footer-links a {
                color: rgba(255,255,255,0.7);
                text-decoration: none;
                transition: all 0.3s ease;
            }

            .footer-links a:hover {
                color: var(--accent-color);
            }

            .social-icons a {
                display: inline-block;
                width: 40px;
                height: 40px;
                background-color: rgba(255,255,255,0.1);
                border-radius: 50%;
                text-align: center;
                line-height: 40px;
                color: white;
                margin-right: 10px;
                transition: all 0.3s ease;
            }

            .social-icons a:hover {
                background-color: var(--accent-color);
            }

            .copyright {
                border-top: 1px solid rgba(255,255,255,0.1);
                padding-top: 20px;
                margin-top: 40px;
                font-size: 14px;
                color: rgba(255,255,255,0.7);
            }

            /* Navbar transitions */
            .navbar {
                transition: all 0.3s ease;
                background-color: var(--dark-bg);
            }

            .navbar-scrolled {
                background-color: var(--primary-color) !important;
            }

            /* Carousel fade effect */
            .carousel-fade .carousel-item {
                opacity: 0;
                transition-duration: .6s;
                transition-property: opacity;
            }

            .carousel-fade .carousel-item.active,
            .carousel-fade .carousel-item-next.carousel-item-start,
            .carousel-fade .carousel-item-prev.carousel-item-end {
                opacity: 1;
            }

            .carousel-fade .active.carousel-item-start,
            .carousel-fade .active.carousel-item-end {
                opacity: 0;
            }

            .carousel-fade .carousel-item-next,
            .carousel-fade .carousel-item-prev,
            .carousel-fade .carousel-item.active,
            .carousel-fade .active.carousel-item-start,
            .carousel-fade .active.carousel-item-prev {
                transform: translateX(0);
                transform: translate3d(0, 0, 0);
            }

            /* Responsive */
            @media (max-width: 768px) {
                .hero {
                    padding: 100px 0;
                }

                .stat-number {
                    font-size: 36px;
                }

                .pricing-table {
                    margin-bottom: 30px;
                }
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: var(--dark-bg);">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="{{ $datawebsite->icon ?? asset('assets/images/logo.png') }}" alt="{{ $datawebsite->title ?? 'HypeMusic' }}" height="40">
                    {{ $datawebsite->title ?? 'HypeMusic' }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#features">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#pricing">Pricing</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#testimonials">Testimonials</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">Contact</a>
                        </li>
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-accent" href="/panel/login">Login</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-light" href="/panel/register">Register</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero">
            <!-- Swiper Carousel Background -->
            <div class="swiper swiper-hero">
                <div class="swiper-wrapper">
                    <!-- Using reliable placeholder images -->
                    <div class="swiper-slide">
                        <img src="https://picsum.photos/1600/900?random=1" alt="Music Background 1">
                    </div>
                    <div class="swiper-slide">
                        <img src="https://picsum.photos/1600/900?random=2" alt="Music Background 2">
                    </div>
                    <div class="swiper-slide">
                        <img src="https://picsum.photos/1600/900?random=3" alt="Music Background 3">
                    </div>
                    <div class="swiper-slide">
                        <img src="https://picsum.photos/1600/900?random=4" alt="Music Background 4">
                    </div>
                    <div class="swiper-slide">
                        <img src="https://picsum.photos/1600/900?random=5" alt="Music Background 5">
                    </div>
                </div>

                <!-- Add Navigation -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>

                <!-- Add Pagination -->
                <div class="swiper-pagination"></div>
            </div>

            <!-- Hero Content -->
            <div class="container hero-content">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="display-4 fw-bold mb-4">Trusted by <span class="text-accent">Music Creators</span> Worldwide</h1>
                        <p class="lead mb-4">Manage your music assets, track royalties, and grow your career with our comprehensive platform designed specifically for composers and musicians.</p>
                        <div class="d-flex gap-3">
                            <a href="/panel/register" class="btn btn-accent btn-lg">Get Started</a>
                            <a href="#features" class="btn btn-outline-light btn-lg">Learn More</a>
                        </div>
                    </div>
                    <div class="col-lg-6 d-none d-lg-block">
                        <img src="{{ asset('assets/images/hero-img.png') }}" alt="Music Platform" class="img-fluid rounded shadow">
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features" id="features">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-3">Why Choose HypeMusic</h2>
                    <p class="lead text-muted">We provide everything you need to manage your music career</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-music"></i>
                            </div>
                            <h4>Asset Management</h4>
                            <p>Easily upload, organize, and manage all your music assets in one secure place.</p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4>Royalty Tracking</h4>
                            <p>Track your earnings and royalties with detailed analytics and reports.</p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-file-contract"></i>
                            </div>
                            <h4>Contract Management</h4>
                            <p>Manage all your music contracts and licensing agreements in one place.</p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-money-check-alt"></i>
                            </div>
                            <h4>Easy Withdrawals</h4>
                            <p>Withdraw your earnings easily with our secure payment system.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">5000+</div>
                            <div class="stat-label">Music Assets</div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">1200+</div>
                            <div class="stat-label">Composers</div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">$2M+</div>
                            <div class="stat-label">Royalties Paid</div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">98%</div>
                            <div class="stat-label">Satisfaction Rate</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Section -->
        <section class="pricing" id="pricing">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-3">Simple, Transparent Pricing</h2>
                    <p class="lead text-muted">Choose the plan that works best for you</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="pricing-table">
                            <div class="pricing-header">
                                <h4>Basic</h4>
                                <div class="price">Free</div>
                                <p>Perfect for getting started</p>
                            </div>

                            <ul class="pricing-features">
                                <li><i class="fas fa-check"></i> Up to 10 music assets</li>
                                <li><i class="fas fa-check"></i> Basic analytics</li>
                                <li><i class="fas fa-check"></i> Email support</li>
                                <li><i class="fas fa-times"></i> Contract management</li>
                                <li><i class="fas fa-times"></i> Priority withdrawals</li>
                            </ul>

                            <a href="/panel/register" class="btn btn-primary w-100">Get Started</a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="pricing-table" style="border: 2px solid var(--accent-color);">
                            <div class="pricing-header">
                                <span class="badge bg-accent mb-2">Most Popular</span>
                                <h4>Professional</h4>
                                <div class="price">$29<small>/month</small></div>
                                <p>For growing music creators</p>
                            </div>

                            <ul class="pricing-features">
                                <li><i class="fas fa-check"></i> Up to 100 music assets</li>
                                <li><i class="fas fa-check"></i> Advanced analytics</li>
                                <li><i class="fas fa-check"></i> Priority support</li>
                                <li><i class="fas fa-check"></i> Contract management</li>
                                <li><i class="fas fa-check"></i> Fast withdrawals</li>
                            </ul>

                            <a href="/panel/register" class="btn btn-accent w-100">Get Started</a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="pricing-table">
                            <div class="pricing-header">
                                <h4>Enterprise</h4>
                                <div class="price">$99<small>/month</small></div>
                                <p>For professional studios</p>
                            </div>

                            <ul class="pricing-features">
                                <li><i class="fas fa-check"></i> Unlimited music assets</li>
                                <li><i class="fas fa-check"></i> Custom analytics</li>
                                <li><i class="fas fa-check"></i> 24/7 dedicated support</li>
                                <li><i class="fas fa-check"></i> Advanced contract tools</li>
                                <li><i class="fas fa-check"></i> Instant withdrawals</li>
                            </ul>

                            <a href="/panel/register" class="btn btn-primary w-100">Contact Sales</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="testimonials" id="testimonials">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-3">What Our Users Say</h2>
                    <p class="lead text-muted">Don't just take our word for it</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <div class="d-flex align-items-center mb-4">
                                <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="User" class="testimonial-img">
                                <div>
                                    <h5 class="mb-0">Sarah Johnson</h5>
                                    <p class="text-muted mb-0">Independent Composer</p>
                                </div>
                            </div>
                            <p class="mb-0">"HypeMusic has completely transformed how I manage my music assets. The royalty tracking feature alone has helped me increase my earnings by 30% in just six months."</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <div class="d-flex align-items-center mb-4">
                                <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="User" class="testimonial-img">
                                <div>
                                    <h5 class="mb-0">Michael Rodriguez</h5>
                                    <p class="text-muted mb-0">Studio Owner</p>
                                </div>
                            </div>
                            <p class="mb-0">"As a studio managing hundreds of tracks, HypeMusic's enterprise solution has streamlined our entire workflow. The contract management tools are exceptional."</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <div class="d-flex align-items-center mb-4">
                                <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="User" class="testimonial-img">
                                <div>
                                    <h5 class="mb-0">Emily Chen</h5>
                                    <p class="text-muted mb-0">Film Composer</p>
                                </div>
                            </div>
                            <p class="mb-0">"The analytics provided by HypeMusic give me incredible insights into how my music is performing. I can now make data-driven decisions about my career direction."</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <div class="d-flex align-items-center mb-4">
                                <img src="https://randomuser.me/api/portraits/men/22.jpg" alt="User" class="testimonial-img">
                                <div>
                                    <h5 class="mb-0">David Williams</h5>
                                    <p class="text-muted mb-0">Music Producer</p>
                                </div>
                            </div>
                            <p class="mb-0">"The withdrawal process is seamless and fast. I get paid on time, every time. HypeMusic has become an essential part of my music business."</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-5" style="background-color: var(--primary-color); color: white;">
            <div class="container text-center">
                <h2 class="fw-bold mb-4">Ready to take control of your music career?</h2>
                <p class="lead mb-4">Join thousands of composers and musicians who trust HypeMusic</p>
                <a href="/panel/register" class="btn btn-accent btn-lg">Get Started Today</a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer" id="contact">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <img src="{{ $datawebsite->icon ?? asset('assets/images/logo.png') }}" alt="{{ $datawebsite->title ?? 'HypeMusic' }}" height="40" class="mb-4">
                        <p class="mb-4">{{ $datawebsite->footer ?? 'HypeMusic is a comprehensive platform for music creators to manage their assets, track royalties, and grow their careers.' }}</p>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <h5>Company</h5>
                        <ul class="footer-links">
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Our Team</a></li>
                            <li><a href="#">Careers</a></li>
                            <li><a href="#">Press</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <h5>Resources</h5>
                        <ul class="footer-links">
                            <li><a href="#">Blog</a></li>
                            <li><a href="#">Help Center</a></li>
                            <li><a href="#">Tutorials</a></li>
                            <li><a href="#">FAQs</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <h5>Legal</h5>
                        <ul class="footer-links">
                            <li><a href="#">Terms of Service</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Cookie Policy</a></li>
                            <li><a href="#">GDPR</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-2">
                        <h5>Contact</h5>
                        <ul class="footer-links">
                            <li><a href="mailto:info@hypemusic.id">info@hypemusic.id</a></li>
                            <li><a href="tel:+6281234567890">+62 812 3456 7890</a></li>
                            <li><a href="#">Jakarta, Indonesia</a></li>
                        </ul>
                    </div>
                </div>

                <div class="copyright text-center">
                    <p>&copy; {{ date('Y') }} {{ $datawebsite->title ?? 'HypeMusic' }}. All rights reserved.</p>
                </div>
            </div>
        </footer>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Swiper JS -->
        <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

        <!-- Custom JS -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize Swiper
                const heroSwiper = new Swiper('.swiper-hero', {
                    // Optional parameters
                    effect: 'fade',
                    fadeEffect: {
                        crossFade: true
                    },
                    loop: true,
                    speed: 1000,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    grabCursor: true,
                    keyboard: {
                        enabled: true,
                    },

                    // Navigation arrows
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },

                    // Pagination
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                });

                // Smooth scrolling for anchor links
                const anchorLinks = document.querySelectorAll('a[href^="#"]');

                anchorLinks.forEach(function(link) {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();

                        const targetId = this.getAttribute('href');
                        const targetElement = document.querySelector(targetId);

                        if (targetElement) {
                            window.scrollTo({
                                top: targetElement.offsetTop - 80,
                                behavior: 'smooth'
                            });
                        }
                    });
                });
            });

            // Navbar scroll behavior
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('navbar-scrolled', 'shadow-sm');
                } else {
                    navbar.classList.remove('navbar-scrolled', 'shadow-sm');
                }
            });
        </script>
    </body>
</html>
