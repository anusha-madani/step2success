<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | Step2Success</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #004aad;
            --slate-dark: #0f172a;
            --bg-light: #f8fafc;
            --text-slate: #475569;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            overflow-x: hidden;
            color: var(--text-slate);
        }

        /* 1. Classy Transition Intro Screen */
        #intro-layer {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-color: var(--slate-dark);
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            z-index: 10000;
            transition: transform 0.8s cubic-bezier(0.77, 0, 0.175, 1);
        }

        .intro-text {
            color: #fff; font-size: 3rem; font-weight: 700;
            letter-spacing: 6px; text-transform: uppercase;
            animation: pulse 1.5s ease-in-out infinite alternate;
        }

        .intro-line {
            width: 0; height: 3px; background: linear-gradient(90deg, var(--primary-blue), #38bdf8);
            margin-top: 15px; animation: growLine 1.2s forwards ease-in-out;
        }

        @keyframes growLine { 0% { width: 0; } 100% { width: 220px; } }
        @keyframes pulse { 0% { opacity: 0.4; } 100% { opacity: 1; } }

        /* 2. Glassmorphism FIXED Sticky Navbar Component */
        .custom-navbar {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 999;
            /* IMPROVEMENT: Slide cleanly from TOP instead of bizzare bottom overflow */
            transform: translateY(-100%); 
            transition: transform 0.8s cubic-bezier(0.19, 1, 0.22, 1);
        }
        
        .reveal-navbar { transform: translateY(0) !important; }

        .navbar-brand {
            font-weight: 700; color: var(--slate-dark) !important; letter-spacing: 1px;
        }

        .nav-link-custom {
            color: #64748b !important; font-weight: 500; margin: 0 10px;
            font-size: 0.85rem; letter-spacing: 0.05em; text-transform: uppercase;
            position: relative; transition: color 0.3s;
        }
        .nav-link-custom:hover { color: var(--primary-blue) !important; color}
        .nav-link-custom::after {
            content: ''; position: absolute; width: 0; height: 2px;
            background: var(--primary-blue); bottom: -4px; left: 0; transition: 0.3s;
        }
        .nav-link-custom:hover::after { width: 100%; }
        .btn-outline-primary:hover {
    background-color: var(--primary-blue) !important;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
}
.login-pill {
            color: var(--primary-blue) !important;
            transition: all 0.25s ease;
        }
        .login-pill::after { display: none; }
        .login-pill:hover {
            background-color: var(--primary-blue) !important;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }
        /* 3. Pure CSS Hero Matrix Section */
        .hero {
            height: 95vh;
            position: relative;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
        }

        .hero-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transform: scale(1.08);
            transition: all 1s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-slide.active {
            opacity: 1;
            transform: scale(1);
            z-index: 2;
        }

        .hero-slide:nth-child(1) {
            background: linear-gradient(rgba(15, 23, 42, 0.65), rgba(15, 23, 42, 0.65)),
            url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f');
            background-size: cover; background-position: center;
        }
        .hero-slide:nth-child(2) {
            background: linear-gradient(rgba(15, 23, 42, 0.65), rgba(15, 23, 42, 0.65)),
            url('https://images.unsplash.com/photo-1519389950473-47ba0277781c');
            background-size: cover; background-position: center;
        }
        .hero-slide:nth-child(3) {
            background: linear-gradient(rgba(15, 23, 42, 0.65), rgba(15, 23, 42, 0.65)),
            url('https://images.unsplash.com/photo-1498050108023-c5249f4df085');
            background-size: cover; background-position: center;
        }

        .hero-content {
            text-align: center;
            color: white;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.08);
            padding: 50px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            max-width: 750px;
        }

        .hero-content h1 {
            font-size: 52px; font-weight: 700; color: white; margin-bottom: 15px;
        }
        .hero-content p { margin-bottom: 25px; font-size: 18px; opacity: 0.95; }

        .hero-btn {
            background: var(--primary-blue); padding: 12px 35px; border-radius: 12px;
            color: white; text-decoration: none; font-weight: 600; transition: all 0.3s ease;
            display: inline-block; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4);
        }
        .hero-btn:hover {
            background: #1d4ed8; transform: translateY(-2px); color: white;
        }

        /* Text Animations Trigger System */
        .animate-text { opacity: 0; transform: translateY(30px); animation: textUp 0.8s forwards; }
        .delay { animation-delay: 0.3s; }
        .delay2 { animation-delay: 0.6s; }

        @keyframes textUp { to { opacity: 1; transform: translateY(0); } }

        /* 4. Overlapping Image Vector Frames */
        .image-wrapper { position: relative; width: 100%; max-width: 480px; margin: auto; }
        .main-circle {
            width: 420px; height: 420px; border-radius: 50%; overflow: hidden;
            border: 12px solid #ffffff; box-shadow: 0 20px 40px rgba(0,0,0,0.06);
        }
        .main-circle img { width: 100%; height: 100%; object-fit: cover; }
        .small-circle-overlay {
            position: absolute; bottom: -15px; right: 10px; width: 180px; height: 180px;
            border-radius: 50%; overflow: hidden; border: 8px solid white;
            box-shadow: 0 12px 24px rgba(0,0,0,0.12); z-index: 2;
        }
        .small-circle-overlay img { width: 100%; height: 100%; object-fit: cover; }

        .icon-box {
            background: #eff6ff; padding: 16px; border-radius: 14px;
            display: flex; justify-content: center; align-items: center; min-width: 65px;
        }

        /* 5. Feature Hover Cards */
        .custom-card {
            background: #ffffff; border-radius: 20px; padding: 35px 30px; text-align: center;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); border: 1px solid rgba(0,0,0,0.03);
            position: relative; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.02);
        }
        .custom-card:hover { transform: translateY(-12px); box-shadow: 0 20px 35px rgba(37, 99, 235, 0.08); }
        .card-icon { font-size: 2.8rem; margin-bottom: 15px; display: inline-block; transition: transform 0.4s; }
        .custom-card:hover .card-icon { transform: scale(1.18) rotate(5deg); }
        .card-btn {
            display: inline-block; padding: 8px 24px; background: var(--primary-blue); color: white;
            text-decoration: none; border-radius: 8px; font-weight: 500; font-size: 0.85rem;
            transition: all 0.3s; border: 1px solid transparent;
        }
        .card-btn:hover { background: transparent; border-color: var(--primary-blue); color: var(--primary-blue); }

        .card-1 { border-bottom: 4px solid var(--primary-blue); }
        .card-2 { border-bottom: 4px solid #10b981; }
        .card-3 { border-bottom: 4px solid #f59e0b; }
        .card-4 { border-bottom: 4px solid #ef4444; }

        /* 6. Virtual Remote Internships Component */
        .intern-card {
            background: #fff; border-radius: 20px; padding: 16px; height: 110%;
            transition: all 0.3s ease; border: 1px solid rgba(0,0,0,0.04);
            box-shadow: 0 8px 20px rgba(0,0,0,0.01);
        }
        .intern-img-box { position: relative; border-radius: 16px; overflow: hidden; height: 190px; }
        .intern-img-box img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
        .badge-online {
            position: absolute; top: 12px; right: 12px; background: var(--primary-blue);
            color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: bold;
        }
        .intern-body { padding: 20px 10px 10px 10px; text-align: center; }
        .mini-icon {
            width: 46px; height: 46px; background: #f0fdf4; color: #10b981; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 1.3rem;
            margin: -10px auto 12px auto; border: 4px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .intern-card:hover { transform: translateY(-8px); box-shadow: 0 16px 30px rgba(0,0,0,0.06); }

        /* 7. Testimonials */
        .testi-card {
            border: none; padding: 30px; border-radius: 16px; background: #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03); transition: all 0.3s; height: 100%;
            border-bottom: 4px solid transparent;
        }
        .testi-card:hover { transform: translateY(-6px); border-bottom: 4px solid var(--primary-blue); }
        .student-info img { width: 55px; height: 55px; border-radius: 50%; margin-right: 15px; object-fit: cover; border: 2px solid var(--primary-blue); }
        .stars { color: #f59e0b; font-size: 13px; margin-bottom: 10px; }

        /* Footer Custom Framework */
        .main-footer { background-color: var(--slate-dark); color: #94a3b8; padding: 70px 0 30px; }
        .footer-title { color: #ffffff; font-weight: 700; margin-bottom: 25px; position: relative; }
        .footer-title::after {
            content: ''; position: absolute; left: 0; bottom: -10px; width: 40px; height: 3px; background-color: var(--primary-blue); border-radius: 2px;
        }
        .footer-links li { margin-bottom: 12px; }
        .footer-links a { color: #94a3b8; text-decoration: none; transition: 0.3s; }
        .footer-links a:hover { color: var(--primary-blue); padding-left: 6px; }
        .social-icons a {
            width: 38px; height: 38px; background: #1e293b; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; color: white; margin-right: 10px; transition: 0.3s; text-decoration: none;
        }
        .social-icons a:hover { background: var(--primary-blue); transform: translateY(-4px); }
        .copyright-area { background: #020617; padding: 20px 0; margin-top: 50px; border-top: 1px solid #1e293b; }
    </style>
</head>
<body>

    <div id="intro-layer">
        <div class="intro-text">Step2Success</div>
        <div class="intro-line"></div>
    </div>

   <nav class="navbar navbar-expand-lg custom-navbar" id="myNavbar" style="background: rgba(255, 255, 255, 0.65) !important; backdrop-filter: blur(12px) !important; -webkit-backdrop-filter: blur(12px) !important;">
    <div class="container">
        <a class="navbar-brand font-bold" href="#">STEP2 <span style="color: var(--primary-blue);">SUCCESS</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link-custom text-decoration-none" href="{{ route('home') }}">HOME</a></li>
                <li class="nav-item"><a class="nav-link-custom text-decoration-none" href="/courses">COURSES</a></li>
<li class="nav-item"><a class="nav-link-custom text-decoration-none" href="{{ route('internships.index') }}">INTERNSHIPS</a></li>                <li class="nav-item"><a class="nav-link-custom text-decoration-none" href="{{ route('builder') }}">RESUME BUILDER</a></li>
                <li class="nav-item"><a class="nav-link-custom text-decoration-none" href="{{ route('about') }}">ABOUT US</a></li>

                @guest
                    <li class="nav-item">
                        <a class="nav-link-custom login-pill btn btn-outline-primary px-4 py-1.5 ms-lg-2 tracking-wide text-xs" 
                           href="{{ route('login') }}" 
                           style="border-radius: 8px; font-weight: 600; border: 2px solid var(--primary-blue); background: transparent;">
                           LOGIN / REGISTER
                        </a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item mx-2">
                        <span class="badge d-inline-flex align-items-center border px-3 py-2 shadow-sm font-semibold" 
                              style="font-size: 0.82rem; background-color: #eff6ff !important; border-color: #bfdbfe !important; color: #1e40af !important; border-radius: 8px;">
                            <i class="fas fa-coins me-2 text-amber-500"></i> Credits: {{ Auth::user()->credits }}
                        </span>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; border-radius: 50%; font-weight: bold; background-color: var(--primary-blue) !important;">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-2 mt-2" aria-labelledby="profileDropdown" style="border-radius: 12px; min-width: 210px;">
                            <li class="px-3 py-2 border-bottom mb-1">
                                <p class="mb-0 small text-muted">Signed in as</p>
                                <p class="mb-0 fw-bold text-dark text-sm">{{ Auth::user()->name }}</p>
                                <small class="text-primary fw-medium">{{ ucfirst(Auth::user()->role) }}</small>
                            </li>
                            <li><a class="dropdown-item rounded" href="{{ route('my.courses') }}"><i class="fas fa-book-reader me-2 text-primary"></i> My Courses</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger rounded"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
    <section class="hero">
        <div class="hero-slider w-100 h-100 position-relative">
            <div class="hero-slide active">
                <div class="hero-content">
                    <h1 class="animate-text">Shape Your Career</h1>
                    <p class="animate-text delay">Guidance, Courses & Internships in one place</p>
                    <a href="{{ route('builder') }}" class="hero-btn animate-text delay2">Start Now</a>
                </div>
            </div>
            <div class="hero-slide">
                <div class="hero-content">
                    <h1 class="animate-text">Upgrade Your Skills</h1>
                    <p class="animate-text delay">Learn trending technologies easily with system logic</p>
                    <a href="{{ url('/courses') }}" class="hero-btn animate-text delay2">Explore Courses</a>
                </div>
            </div>
            <div class="hero-slide">
                <div class="hero-content">
                    <h1 class="animate-text">Build Your Resume</h1>
                    <p class="animate-text delay">Create professional CV blueprints in minutes</p>
                    <a href="{{ route('builder') }}" class="hero-btn animate-text delay2">Create CV</a>
                </div>
            </div>
        </div>
    </section>

    <section class="provide-section py-5 my-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 position-relative mb-5 mb-lg-0">
                    <div class="image-wrapper">
                        <div class="main-circle">
                            <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?ixlib=rb-4.0.3" alt="Main Technical Coach">
                        </div>
                        <div class="small-circle-overlay">
                            <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3" alt="Code Architecture Framework">
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 px-lg-5">
                    <div class="content-box">
                        <h6 class="text-primary text-uppercase fw-bold mb-3 tracking-wider"><i class="bi bi-book me-2"></i> System Blueprint</h6>
                        <h2 class="display-6 fw-bold text-dark mb-4 tracking-tight">We Care About Your Architectural Career Growth</h2>
                        <p class="text-muted mb-4" style="text-align: justify;">Guidance is the absolute core key to unlocking true algorithmic potential. We deliver highly customized professional vectors to navigate students and developers along efficient compilation tracks.</p>

                        <div class="d-flex align-items-start mb-4">
                            <div class="icon-box me-3"><i class="bi bi-mortarboard-fill text-primary fs-3"></i></div>
                            <div>
                                <h5 class="fw-bold text-dark text-base mb-1">Master Mentorship Matrix</h5>
                                <p class="text-muted small">Our logic compilers are certified and structured to execute guidance vectors flawlessly.</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="icon-box me-3"><i class="bi bi-patch-check-fill text-primary fs-3"></i></div>
                            <div>
                                <h5 class="fw-bold text-dark text-base mb-1">Ecosystem Recognition Certification</h5>
                                <p class="text-muted small">Acquire robust validated credentials to verify systemic code mastery and database proficiencies.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="unique-cards-section py-5 bg-slate-50">                  
        <div class="container py-3">
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="custom-card card-1">
                        <div class="card-icon">🎓</div>
                        <h4 class="fw-bold text-base mb-2">Courses</h4>
                        <p class="small text-muted mb-4">Upgrade capabilities with backend specialized modules.</p>
                        <a href="{{ url('/courses') }}" class="card-btn">View More</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="custom-card card-2">
                        <div class="card-icon">💼</div>
                        <h4 class="fw-bold text-base mb-2">Internships</h4>
                        <p class="small text-muted mb-4">Gain hands-on local and remote enterprise execution skills.</p>
                        <a href="#" class="card-btn" style="background:#10b981;">Apply Now</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="custom-card card-3">
                        <div class="card-icon">🧠</div>
                        <h4 class="fw-bold text-base mb-2">AI Counseling</h4>
                        <p class="small text-muted mb-4">Book dynamic evaluation tracks to map operations.</p>
                        <a href="#" class="card-btn" style="background:#f59e0b;">Launch Bot</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="custom-card card-4">
                        <div class="card-icon">📜</div>
                        <h4 class="fw-bold text-base mb-2">Certificates</h4>
                        <p class="small text-muted mb-4">Claim cryptographically clear skill-barter hashes.</p>
                        <a href="#" class="card-btn" style="background:#ef4444;">Claim Ledger</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="internship-section py-5">
        <div class="container text-center mb-5 mt-3">
            <h6 class="text-primary fw-bold text-uppercase tracking-wider">Future-Ready Capabilities</h6>
            <h2 class="display-6 fw-bold text-dark">Remote Project-Based Internships</h2>
            <p class="text-muted mx-auto small mt-2" style="max-width: 580px;">Complete production-grade code assemblies from any terminal context. Enhance peer collaboration parameters reliably.</p>
        </div>

        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4">
                    <div class="intern-card">
                        <div class="intern-img-box">
                            <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c" alt="Project Coding">
                            <div class="badge-online">Online</div>
                        </div>
                        <div class="intern-body">
                            <div class="mini-icon"><i class="bi bi-laptop"></i></div>
                            <h5 class="text-md font-bold mb-2">Project Execution Engine</h5>
                            <p class="small text-muted">Build scalable production applications from absolute scratch with real industry criteria.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="intern-card">
                        <div class="intern-img-box">
                            <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085" alt="Remote Work">
                            <div class="badge-online" style="background-color:#10b981;">Remote</div>
                        </div>
                        <div class="intern-body">
                            <div class="mini-icon" style="color:#10b981; background:#f0fdf4;"><i class="bi bi-cloud-check"></i></div>
                            <h5 class="text-md font-bold mb-2">100% Session Persistence</h5>
                            <p class="small text-muted">Work fluidly from home while logging asynchronous pull requests into verified version panels.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="intern-card">
                        <div class="intern-img-box">
                            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" alt="Tech Stack Teamwork">
                            <div class="badge-online" style="background-color:#f59e0b;">Team</div>
                        </div>
                        <div class="intern-body">
                            <div class="mini-icon" style="color:#f59e0b; background:#fffbeb;"><i class="bi bi-cpu"></i></div>
                            <h5 class="text-md font-bold mb-2">Group Matrix Sync</h5>
                            <p class="small text-muted">Engage with cross-functional pipelines to strengthen backend architectural collaboration logs.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<br>
<br>
    <section class="testimonial-area bg-white border-top">
        <div class="container py-3">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase tracking-wider">Success Chronicles</h6>
                <h2 class="fw-bold display-6 text-dark">Compiled User Testimonials</h2>
                <div class="mx-auto mt-2" style="width: 50px; height: 3px; background: var(--primary-blue);"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testi-card">
                        <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="small text-muted">“The database tracking infrastructure and resume builder helped me structure my backend profile cleanly for enterprise evaluations.”</p>
                        <div class="student-info mt-4">
                            <img src="https://ui-avatars.com/api/?name=Anum+Zehra&background=2563eb&color=fff" alt="Student Anum">
                            <div style="font-size:13px;">
                                <h6 class="mb-0 font-bold text-dark">Anum Zehra</h6>
                                <span class="text-primary font-medium">Software Engineering Student</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="testi-card">
                        <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="small text-muted">“Navigating the credit-based course deployment ecosystem gave me immense structural experience matching real-world systems.”</p>
                        <div class="student-info mt-4">
                            <img src="https://ui-avatars.com/api/?name=Umar+Raza&background=2563eb&color=fff" alt="Student Umar">
                            <div style="font-size:13px;">
                                <h6 class="mb-0 font-bold text-dark">Umar Raza</h6>
                                <span class="text-primary font-medium">Business Graduate</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="testi-card">
                        <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="small text-muted">“Building scratch-level engineering workflows within group projects here clarified all my deployment protocol anxieties.”</p>
                        <div class="student-info mt-4">
                            <img src="https://ui-avatars.com/api/?name=Sara+Khan&background=2563eb&color=fff" alt="Student Sara">
                            <div style="font-size:13px;">
                                <h6 class="mb-0 font-bold text-dark">Sara Khan</h6>
                                <span class="text-primary font-medium">Web Developer</span>
                            </div>
                        </div>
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
                        <input type="text" class="form-control bg-dark border-0 text-white placeholder-slate-500 small" placeholder="Identity secure email..." style="border-radius: 6px 0 0 6px; font-size:13px;">
                        <button class="btn btn-primary px-4" type="button" style="border-radius: 0 6px 6px 0; background-color: var(--primary-blue); border:0;">Join</button>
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
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Intro layer triggers out
            setTimeout(() => {
                const intro = document.getElementById('intro-layer');
                const navbar = document.getElementById('myNavbar');

                if(intro) { intro.style.transform = 'translateY(-100%)'; }
                
                // FIXED UI: Navbar smoothly shifts DOWN from top layout after intro hides
                setTimeout(() => {
                    if(navbar) { navbar.classList.add('reveal-navbar'); }
                }, 300);
            }, 2000); // Intro screen active for exactly 2 seconds
        });

        // Hero Slider Dynamic Core Logic
        let heroSlides = document.querySelectorAll(".hero-slide");
        let current = 0;

        function changeSlide() {
            heroSlides.forEach(slide => {
                slide.classList.remove("active");
                // Reset text transformation vectors on active slide switchover
                slide.querySelectorAll(".animate-text").forEach(el => {
                    el.style.animation = "none";
                    el.offsetHeight; // Triggers browser reflow matrix
                    el.style.animation = "";
                });
            });

            current = (current + 1) % heroSlides.length;
            heroSlides[current].classList.add("active");
        }

        setInterval(changeSlide, 4000); // Automated rotation bound to 4 seconds interval
    </script>

    <!-- Chatbase Chatbot Widget -->
    <script>
    (function(){if(!window.chatbase||window.chatbase("getState")!=="initialized"){window.chatbase=(...arguments)=>{if(!window.chatbase.q){window.chatbase.q=[]}window.chatbase.q.push(arguments)};window.chatbase=new Proxy(window.chatbase,{get(target,prop){if(prop==="q"){return target.q}return(...args)=>target(prop,...args)}})}const onLoad=function(){const script=document.createElement("script");script.src="https://www.chatbase.co/embed.min.js";script.id="QHIDnuPjRgf2S5SHWG502";script.domain="www.chatbase.co";document.body.appendChild(script)};if(document.readyState==="complete"){onLoad()}else{window.addEventListener("load",onLoad)}})();
    </script>
</body>
</html>