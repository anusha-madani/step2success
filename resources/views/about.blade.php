@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Step2Success</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root { 
            --primary-color: #004aad;
            --slate-dark: #0f172a;
            --text-slate: #475569;
        }
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f8fafc;
            color: var(--text-slate);
        }
        
        /* Premium Navigation Styling */
    
        .brand-step { color: #0f172a; text-transform: uppercase; }
        .brand-success { color: var(--primary-color); text-transform: uppercase; }
        
        
        /* Hero Section */
        .about-hero {
            background: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.85)), url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1171&q=80');
            background-size: cover; 
            background-position: center;
            height: 380px; 
            display: flex; 
            align-items: center; 
            color: white; 
            text-align: center;
        }

        /* Stats Section */
        .stats-box { 
            padding: 60px 0; 
            background: var(--primary-color); 
            color: white; 
        }
        .stat-card h2 { font-weight: 800; font-size: 3.2rem; margin-bottom: 5px; }
        .stat-card p { font-size: 1rem; opacity: 0.9; font-weight: 500; }

        /* Feature Icons Card Framework */
        .feature-card {
            border: none !important;
            border-radius: 16px !important;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.05) !important;
        }
        .feature-icon {
            width: 70px; 
            height: 70px; 
            background: #eff6ff; 
            color: var(--primary-color);
            display: flex; 
            align-items: center; 
            justify-content: center;
            border-radius: 50%; 
            font-size: 26px; 
            margin-bottom: 20px; 
            transition: all 0.4s ease;
        }
        .feature-card:hover .feature-icon { 
            background: var(--primary-color); 
            color: white; 
            transform: rotateY(360deg); 
        }
        
        /* Footer Framework */
        .main-footer {
            background-color: var(--slate-dark);
            color: #94a3b8;
            padding: 70px 0 30px;
        }
        .footer-title {
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
            letter-spacing: 0.03em;
        }
        .footer-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -10px;
            width: 40px;
            height: 3px;
            background-color: var(--primary-color);
            border-radius: 2px;
        }
        .footer-links li {
            margin-bottom: 12px;
        }
        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .footer-links a:hover {
            color: var(--primary-color);
            padding-left: 6px;
        }
        .social-icons a {
            width: 38px;
            height: 38px;
            background: #1e293b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #f1f5f9;
            margin-right: 10px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .social-icons a:hover {
            background: var(--primary-color);
            color: #ffffff;
            transform: translateY(-4px);
        }
        .copyright-area {
            background: #020617;
            padding: 20px 0;
            margin-top: 50px;
            border-top: 1px solid #1e293b;
        }
    </style>
</head>
<body>

    

    <header class="about-hero">
        <div class="container" data-aos="zoom-in">
            <h1 class="display-3 fw-bold tracking-tight">Who We Are</h1>
            <p class="lead opacity-90 mt-2">Building the next generation of professionals through Step2Success.</p>
        </div>
    </header>

    <section class="py-5 my-2">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <img src="{{ asset('images/abo page.jpg') }}" class="img-fluid rounded-4 shadow-sm" alt="Our Team Workspace">
                </div>
                <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
                    <h2 class="fw-bold mb-4 tracking-tight text-slate-900">Our Mission & <span class="text-primary">Vision</span></h2>
                    <p class="text-muted leading-relaxed" style="text-align: justify;">We are a dedicated career guidance platform committed to helping students and young professionals make the right career choices. Our website offers a wide range of courses, internship opportunities, and personalized career counseling to support individuals at every stage of their journey.
                    <br><br>
                    Our goal is to bridge the gap between education and the professional world by providing practical learning experiences and expert guidance. We believe that every individual has unique potential, and with the right direction, they can achieve their career goals successfully.</p>
                    
                    <div class="row mt-4 pt-2">
                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-center fw-semibold text-slate-800">
                                <i class="fas fa-check-circle text-primary me-2 fs-5"></i>
                                <span>Expert AI Guidance</span>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-center fw-semibold text-slate-800">
                                <i class="fas fa-check-circle text-primary me-2 fs-5"></i>
                                <span>Comprehensive Modules</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-box">
        <div class="container text-center">
            <div class="row g-4">
                <div class="col-md-4 stat-card" data-aos="fade-up">
                    <h2>500+</h2>
                    <p>Students Enrolled</p>
                </div>
                <div class="col-md-4 stat-card" data-aos="fade-up" data-aos-delay="100">
                    <h2>50+</h2>
                    <p>Professional Courses</p>
                </div>
                <div class="col-md-4 stat-card" data-aos="fade-up" data-aos-delay="200">
                    <h2>100%</h2>
                    <p>Satisfaction Rate</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container text-center py-3">
            <h2 class="fw-bold mb-5 tracking-tight text-slate-900" data-aos="fade-down">Why Choose <span class="text-primary">Us?</span></h2>
            <div class="row g-4">
                <div class="col-md-4" data-aos="flip-left" data-aos-delay="100">
                    <div class="card feature-card p-4 shadow-sm h-100 bg-white">
                        <div class="feature-icon mx-auto"><i class="fa-solid fa-chalkboard-user"></i></div>
                        <h4 class="fw-bold mb-3 text-slate-800" style="font-size: 1.15rem; letter-spacing: 0.5px;">ONLINE COURSES</h4>
                        <p class="text-muted small leading-relaxed">Learn new skills anytime, anywhere with our flexible online courses built for execution mastery.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="flip-left">
                    <div class="card feature-card p-4 shadow-sm h-100 bg-white">
                        <div class="feature-icon mx-auto"><i class="fa-solid fa-book"></i></div>
                        <h4 class="fw-bold mb-3 text-slate-800" style="font-size: 1.15rem; letter-spacing: 0.5px;">INTERNSHIPS</h4>
                        <p class="text-muted small leading-relaxed">Start your professional journey with hands-on learning and practical ecosystem exposure.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="flip-left" data-aos-delay="200">
                    <div class="card feature-card p-4 shadow-sm h-100 bg-white">
                        <div class="feature-icon mx-auto"><i class="fa-solid fa-certificate"></i></div>
                        <h4 class="fw-bold mb-3 text-slate-800" style="font-size: 1.15rem; letter-spacing: 0.5px;">CERTIFICATES</h4>
                        <p class="text-muted small leading-relaxed">Earn recognized credentials to confidently showcase your system logic achievements.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="main-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-title">Step2Success Vision</h5>
                    <p class="small leading-relaxed">Empowering your future with core architectural guidance, specialized skills, and backend engineering execution capabilities. Your deployment starts here.</p>
                    <div class="social-icons mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Sitemap</h5>
                    <ul class="list-unstyled footer-links small">
                        <li><a href="/">Home Console</a></li>
                        <li><a href="{{ route('about') }}">About Infrastructure</a></li>
                        <li><a href="#">System Courses</a></li>
                        <li><a href="#">Contact Protocols</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Base Coordinates</h5>
                    <ul class="list-unstyled footer-links small">
                        <li><i class="fas fa-map-marker-alt text-primary me-2"></i> Karachi, Pakistan</li>
                        <li><i class="fas fa-phone text-primary me-2"></i> +92 300 1234567</li>
                        <li><i class="fas fa-envelope text-primary me-2"></i> core@step2success.com</li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Newsletter Feed</h5>
                    <p class="small mb-3">Subscribe to intercept new development modules.</p>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control bg-dark border-0 text-white placeholder-slate-500 small" placeholder="Identity secure email..." style="border-radius: 6px 0 0 6px; font-size: 13px;">
                        <button class="btn btn-primary px-4" type="button" style="border-radius: 0 6px 6px 0;">Join</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="copyright-area text-center text-xs tracking-wider">
            <div class="container">
                <p class="mb-0 small">&copy; 2026 <strong>Step2Success</strong>. All Engineering Framework Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>
@endsection