@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step2Success - Internship Portal</title>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Leaflet OpenStreetMap CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --cobalt-blue: #004aad;
            --indigo-purple: #7052d8;
            --emerald-green: #10b981;
            --light-bg: #f8fafc;
            --footer-bg: #0f172a;
        }

        body { 
            background-color: var(--light-bg); 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            color: #1e293b; 
        }
        
        /* HERO SECTION */
        .hero-section {
            background: linear-gradient(135deg, var(--cobalt-blue) 0%, #002b66 100%);
            color: white;
            padding: 50px 0;
            border-radius: 0 0 24px 24px;
        }
        .hero-title { font-size: 2.3rem; font-weight: 800; line-height: 1.2; }
        .hero-subtitle { color: #cbd5e1; font-size: 1rem; }
        .hero-img { width: 100%; max-height: 300px; object-fit: cover; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.25); }

        /* FEATURE CARDS (3 ICONS) */
        .feature-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border: 1px solid #e2e8f0;
            height: 100%;
            transition: transform 0.2s ease;
        }
        .feature-card:hover { transform: translateY(-4px); }
        .feature-icon-box {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin: 0 auto 15px auto;
        }
        .feature-icon-blue { background: #e0f2fe; color: var(--cobalt-blue); }
        .feature-icon-purple { background: #f3e8ff; color: var(--indigo-purple); }
        .feature-icon-green { background: #d1fae5; color: var(--emerald-green); }

        /* INTERNSHIP CARDS & MAP */
        .internship-card { border: none; border-radius: 12px; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .internship-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.12); }
        .badge-custom { background-color: #f3e8ff; color: var(--indigo-purple); font-weight: 600; padding: 6px 12px; border-radius: 20px; }
        
        .btn-cobalt { background-color: var(--cobalt-blue); color: white; font-weight: 600; }
        .btn-cobalt:hover { background-color: #003680; color: white; }

        /* Tailwind's "collapse" utility (visibility:collapse) clashes with Bootstrap's
           accordion "collapse" state class and hides the answer right after it opens. */
        #faqAccordion .accordion-collapse.show {
            visibility: visible !important;
        }
        
        .btn-purple { background-color: var(--indigo-purple); color: white; font-weight: 600; }
        .btn-purple:hover { background-color: #593cb8; color: white; }

        .check-green { color: var(--emerald-green); }

        #map { height: 100%; min-height: 580px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }

        /* LIFE AS AN INTERN SECTION (UPDATED LAYOUT STYLES) */
        .intern-img-large {
            width: 100%;
            height: 380px;
            object-fit: cover;
            border-radius: 16px;
        }
        .intern-img-small {
            width: 100%;
            height: 182px;
            object-fit: cover;
            border-radius: 12px;
        }
        .testimonial-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            border-left: 4px solid var(--indigo-purple);
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* HOW TO APPLY STEPS */
        .step-number {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--cobalt-blue);
            color: white;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px auto;
        }

        /* FOOTER */
        footer {
            background-color: var(--footer-bg);
            color: #94a3b8;
        }
        footer h6 { color: #ffffff; font-weight: 600; }
        footer a { color: #94a3b8; text-decoration: none; }
        footer a:hover { color: #ffffff; }
    </style>
</head>
<body>

    <!-- 1. TOP HERO SECTION -->
    <section class="hero-section mb-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="badge mb-2 px-3 py-2 rounded-pill" style="background-color: var(--indigo-purple);">Unlock Your Potential</span>
                    <h1 class="hero-title mb-3">STEP2SUCCESS INTERNSHIP PROGRAM</h1>
                    <p class="hero-subtitle mb-4">Start Your Journey in Education & Innovation. Gain hands-on exposure alongside top experts.</p>
                    <a href="#search-section" class="btn btn-cobalt fw-bold px-4 py-2 rounded-pill shadow-sm">
                        Explore Opportunities <i class="fa-solid fa-arrow-down ms-1"></i>
                    </a>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=800&auto=format&fit=crop" alt="Students Studying" class="hero-img">
                </div>
            </div>
        </div>
    </section>

    <!-- 2. SHAPE THE FUTURE OF LEARNING -->
    <section class="container mb-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark">Shape the Future of Learning</h2>
            <p class="text-secondary">Inspiring the future management of our education system through mentorship and hands-on exposure.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon-box feature-icon-blue">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <h5 class="fw-bold">Explore Educational Careers</h5>
                    <p class="text-muted small">Access career opportunities across leading institutions and technology platforms.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon-box feature-icon-green">
                        <i class="fa-solid fa-circle-check check-green"></i>
                    </div>
                    <h5 class="fw-bold">Gain Hands-On Experience</h5>
                    <p class="text-muted small">Work on live projects, curriculum designs, and real software products during your tenure.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon-box feature-icon-purple">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <h5 class="fw-bold">Mentorship & Growth</h5>
                    <p class="text-muted small">Direct guidance from industry leaders and experts to help build your professional profile.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. MAIN SECTION: SEARCH BAR + CARDS + MAP -->
    <div class="container-fluid px-4 mb-5" id="search-section">
        
        <!-- Success Alert Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2 check-green"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('internships.index') }}" class="row g-3 mb-4 bg-white p-3 rounded-3 shadow-sm border">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-lg" placeholder="Search by role or company..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select form-select-lg">
                    <option value="">All Categories</option>
                    <option value="Education" {{ request('category') == 'Education' ? 'selected' : '' }}>Education</option>
                    <option value="Tech" {{ request('category') == 'Tech' ? 'selected' : '' }}>Tech & Software</option>
                    <option value="Design" {{ request('category') == 'Design' ? 'selected' : '' }}>UI/UX & Design</option>
                    <option value="Marketing" {{ request('category') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-cobalt btn-lg w-100"><i class="fa-solid fa-magnifying-glass me-2"></i>Search</button>
            </div>
        </form>

        <!-- Main Content Area: Cards + Map -->
        <div class="row">
            <!-- Left Side: Internship Cards List -->
            <div class="col-lg-7" style="max-height: 600px; overflow-y: auto;">
                @forelse($internships as $internship)
                    <div class="card internship-card mb-3 p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="fw-bold text-dark mb-1">{{ $internship->title }}</h5>
                                <p class="text-muted mb-2"><i class="fa-solid fa-building me-1"></i> {{ $internship->company }}</p>
                            </div>
                            <span class="badge badge-custom">{{ $internship->type }}</span>
                        </div>
                        
                        <p class="text-secondary small mb-2">
                            <i class="fa-solid fa-location-dot me-1 text-danger"></i> {{ $internship->location }}
                        </p>
                        
                        <p class="card-text text-truncate" style="max-width: 90%;">
                            {{ $internship->description }}
                        </p>

                        <div class="d-flex gap-2 mt-2">
                            <!-- View Details Button -->
                           <button type="button" 
        class="btn btn-outline-secondary btn-sm rounded-pill px-3" 
        data-bs-toggle="modal" 
        data-bs-target="#viewDetailsModal{{ $internship->id ?? $loop->index }}">
    <i class="fa-solid fa-circle-info me-1"></i> View Details
</button>





                            <!-- Apply Button -->
                            <button class="btn btn-cobalt btn-sm rounded-pill px-4" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#applyModal{{ $internship->id }}">
                                <i class="fa-solid fa-paper-plane me-1"></i> Apply
                            </button>
                        </div>
                    </div>



                    
                    <<!-- ENHANCED APPLY MODAL -->
<div class="modal fade" id="applyModal{{ $internship->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            
            <!-- Modal Header -->
            <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, var(--cobalt-blue) 0%, #002b66 100%);">
                <div>
                    <h5 class="modal-title fw-bold mb-0">Apply for {{ $internship->title }}</h5>
                    <small class="text-white-50"><i class="fa-solid fa-building me-1"></i> {{ $internship->company }} &bull; {{ $internship->location }}</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Form Start -->
            <form action="{{ route('internships.index') }}" method="GET" enctype="multipart/form-data">
                <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto; background-color: #f8fafc;">
                    
                    <!-- SECTION 1: PERSONAL INFORMATION -->
                    <div class="bg-white p-3 rounded-3 border mb-3 shadow-sm">
                        <h6 class="fw-bold mb-3" style="color: var(--cobalt-blue);">
                            <i class="fa-solid fa-user me-2"></i>Personal Information
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-secondary">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" placeholder="e.g. Your Name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-secondary">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-secondary">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" placeholder="03xx-xxxxxxx" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-secondary">City / Region <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control" placeholder="e.g. Karachi, Lahore, Islamabad" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small text-secondary">Full Residential Address <span class="text-danger">*</span></label>
                                <input type="text" name="address" class="form-control" placeholder="House/Flat No., Street, Sector/Area" required>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: ACADEMIC & EDUCATION DETAILS -->
                    <div class="bg-white p-3 rounded-3 border mb-3 shadow-sm">
                        <h6 class="fw-bold mb-3" style="color: var(--indigo-purple);">
                            <i class="fa-solid fa-graduation-cap me-2"></i>Academic & Education Background
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-secondary">Degree Program <span class="text-danger">*</span></label>
                                <select name="qualification" class="form-select" required>
                                    <option value="" selected disabled>Select Current Qualification</option>
                                    <option value="BS CS / IT">BS Computer Science / Software Engineering</option>
                                    <option value="BS Education">BS Education / Curriculum Design</option>
                                    <option value="BBA / Business">BBA / Business Administration</option>
                                    <option value="BS Fine Arts">BS Design / Fine Arts</option>
                                    <option value="Other">Other / Master Degree</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-secondary">University / Institution <span class="text-danger">*</span></label>
                                <input type="text" name="institution" class="form-control" placeholder="e.g. University of Karachi, FAST, NUST" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-secondary">Current Semester / Year <span class="text-danger">*</span></label>
                                <select name="current_year" class="form-select" required>
                                    <option value="" selected disabled>Select Progress</option>
                                    <option value="1st / 2nd Semester">1st / 2nd Semester (Freshman)</option>
                                    <option value="3rd / 4th Semester">3rd / 4th Semester (Sophomore)</option>
                                    <option value="5th / 6th Semester">5th / 6th Semester (Junior)</option>
                                    <option value="7th / 8th Semester">7th / 8th Semester (Senior)</option>
                                    <option value="Graduated">Recent Graduate</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-secondary">CGPA / Percentage (Optional)</label>
                                <input type="text" name="cgpa" class="form-control" placeholder="e.g. 3.4 / 4.0 or 80%">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: RESUME, LINKS & ADDITIONAL DETAILS -->
                    <div class="bg-white p-3 rounded-3 border mb-2 shadow-sm">
                        <h6 class="fw-bold mb-3 text-dark">
                            <i class="fa-solid fa-file-lines me-2" style="color: var(--emerald-green);"></i>Application Attachments
                        </h6>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold small text-secondary">Upload CV / Resume (PDF Only) <span class="text-danger">*</span></label>
                                <input type="file" name="cv" class="form-control" accept=".pdf" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-secondary">LinkedIn Profile URL</label>
                                <input type="url" name="linkedin_url" class="form-control" placeholder="https://linkedin.com/in/username">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-secondary">Portfolio / GitHub Link</label>
                                <input type="url" name="portfolio_url" class="form-control" placeholder="https://github.com/username">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small text-secondary">Cover Note / Why should we hire you?</label>
                                <textarea name="cover_note" class="form-control" rows="3" placeholder="Briefly describe your relevant skills and interest in this role..."></textarea>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="modal-footer bg-white px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-cobalt px-4 rounded-pill"><i class="fa-solid fa-paper-plane me-2"></i>Submit Application</button>
                </div>
            </form>
            
        </div>
    </div>
</div>

                    <!-- MODAL 2: APPLICATION FORM -->
                    <div class="modal fade" id="applyModal{{ $internship->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header text-white" style="background-color: var(--cobalt-blue);">
                                    <h5 class="modal-title fw-bold">Apply for {{ $internship->title }}</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('internships.index') }}" method="GET" enctype="multipart/form-data">
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Full Name</label>
                                            <input type="text" name="full_name" class="form-control" placeholder="Enter your full name" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Email Address</label>
                                            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Phone Number</label>
                                            <input type="text" name="phone" class="form-control" placeholder="03xx-xxxxxxx" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Upload CV / Resume (PDF Only)</label>
                                            <input type="file" name="cv" class="form-control" accept=".pdf" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Cover Note (Optional)</label>
                                            <textarea name="cover_note" class="form-control" rows="3" placeholder="Why are you a good fit for this role?"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-cobalt px-4"><i class="fa-solid fa-paper-plane me-1"></i> Apply Now</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                    <!-- DYNAMIC VIEW DETAILS MODAL -->
<div class="modal fade" id="viewDetailsModal{{ $internship->id ?? $loop->index }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            
            <!-- Modal Header -->
            <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, var(--cobalt-blue, #004aad) 0%, #002b66 100%);">
                <div>
                    <h5 class="modal-title fw-bold mb-1">{{ $internship->title ?? 'Curriculum Development Intern' }}</h5>
                    <div class="d-flex align-items-center gap-2 text-white-50 fs-7">
                        <span><i class="fa-solid fa-building me-1"></i> {{ $internship->company ?? 'Step2Success Org' }}</span>
                        <span>&bull;</span>
                        <span><i class="fa-solid fa-location-dot me-1"></i> {{ $internship->location ?? 'Karachi, Pakistan' }}</span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto; background-color: #f8fafc;">
                
                <!-- KEY HIGHLIGHTS BADGES -->
                <div class="row g-2 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-white rounded-3 border text-center shadow-sm h-100">
                            <span class="d-block text-muted small fw-semibold">Job Type</span>
                            <span class="badge bg-primary-subtle text-primary mt-1 px-2 py-1 fs-7">
                                {{ $internship->type ?? 'Remote / Full-time' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-white rounded-3 border text-center shadow-sm h-100">
                            <span class="d-block text-muted small fw-semibold">Experience</span>
                            <span class="badge bg-success-subtle text-success mt-1 px-2 py-1 fs-7">
                                {{ $internship->experience ?? 'Freshers Allowed' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-white rounded-3 border text-center shadow-sm h-100">
                            <span class="d-block text-muted small fw-semibold">Stipend / Pay</span>
                            <span class="badge bg-warning-subtle text-dark mt-1 px-2 py-1 fs-7">
                                {{ $internship->stipend ?? 'Paid (PKR 25,000/mo)' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-white rounded-3 border text-center shadow-sm h-100">
                            <span class="d-block text-muted small fw-semibold">Duration</span>
                            <span class="badge bg-info-subtle text-info-emphasis mt-1 px-2 py-1 fs-7">
                                {{ $internship->duration ?? '3 Months' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- DESCRIPTION SECTION -->
                <div class="bg-white p-3 rounded-3 border mb-3 shadow-sm">
                    <h6 class="fw-bold mb-2" style="color: var(--cobalt-blue, #004aad);">
                        <i class="fa-solid fa-align-left me-2"></i>Role Overview & Description
                    </h6>
                    <p class="text-secondary small mb-0" style="line-height: 1.6;">
                        {{ $internship->description ?? 'Help us design and structure interactive learning modules for school students. You will collaborate closely with product managers and subject experts to create engageable course content and learning materials.' }}
                    </p>
                </div>

                <!-- ELIGIBILITY & REQUIREMENTS -->
                <div class="bg-white p-3 rounded-3 border mb-3 shadow-sm">
                    <h6 class="fw-bold mb-2" style="color: var(--indigo-purple, #7052d8);">
                        <i class="fa-solid fa-user-check me-2"></i>Who Can Apply?
                    </h6>
                    <ul class="text-secondary small mb-0 ps-3" style="line-height: 1.7;">
                        <li>Fresh graduates or current university students in final semesters.</li>
                        <li>Strong communication skills in English and Urdu.</li>
                        <li>Basic understanding of curriculum planning and learning tools.</li>
                        <li>Ability to work dedicatedly 20–30 hours per week.</li>
                    </ul>
                </div>

                <!-- REQUIRED SKILLS -->
                <div class="bg-white p-3 rounded-3 border shadow-sm">
                    <h6 class="fw-bold mb-2 text-dark">
                        <i class="fa-solid fa-tags me-2 text-warning"></i>Required Skills
                    </h6>
                    <div class="d-flex flex-wrap gap-2 pt-1">
                        <span class="badge bg-light text-dark border fw-normal px-3 py-2">Curriculum Design</span>
                        <span class="badge bg-light text-dark border fw-normal px-3 py-2">Content Writing</span>
                        <span class="badge bg-light text-dark border fw-normal px-3 py-2">MS Office / Google Docs</span>
                        <span class="badge bg-light text-dark border fw-normal px-3 py-2">Research</span>
                    </div>
                </div>

            </div>

            <!-- Modal Footer -->
            <div class="modal-footer bg-white px-4 py-3 d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" data-bs-dismiss="modal">Close</button>
                <button type="button" 
                        class="btn btn-primary px-4 rounded-pill" 
                        style="background-color: var(--cobalt-blue, #004aad); border: none;"
                        data-bs-dismiss="modal"
                        data-bs-toggle="modal" 
                        data-bs-target="#applyModal{{ $internship->id ?? $loop->index }}">
                    <i class="fa-solid fa-paper-plane me-2"></i>Apply Now
                </button>
            </div>

        </div>
    </div>
</div>

                @empty
                    <div class="alert alert-info">No internships found matching your criteria.</div>
                @endforelse
            </div>

            <!-- Right Side: Interactive Map -->
            <div class="col-lg-5">
                <div id="map"></div>
            </div>
        </div>
    </div>

    <!-- 4. LIFE AS AN STEP2SUCCESS INTERN SECTION (UPDATED LAYOUT) -->
    <section class="container my-5 py-4">
        <h3 class="fw-bold text-center mb-4 text-dark">Life as an Step2Success Intern</h3>
        
        <div class="row g-4 align-items-center">
            <!-- Left: Large Featured Image -->
            <div class="col-lg-5 col-md-6">
                <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?q=80&w=600&auto=format&fit=crop" class="intern-img-large shadow-sm" alt="Intern Working">
            </div>

            <!-- Middle: Two Stacked Small Images -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex flex-column gap-3">
                    <img src="https://i.pinimg.com/1200x/ff/b1/60/ffb160f3eaa7bf0570a5707f361919e4.jpg" class="intern-img-small shadow-sm" alt="Team Discussion">
                    <img src="https://i.pinimg.com/736x/11/dd/7a/11dd7aa204e74f40f12f40b76640174d.jpg" class="intern-img-small shadow-sm" alt="Intern Presentation">
                </div>
            </div>

            <!-- Right: Testimonial Card -->
            <div class="col-lg-3 col-md-12">
                <div class="testimonial-card">
                    <div class="text-warning mb-2">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p class="small text-muted italic mb-3">"Incredible learning experience! Worked with passionate teams on real educational tools."</p>
                    <h6 class="fw-bold mb-0 text-dark">Jane D.</h6>
                    <small class="text-secondary">UI Design Intern</small>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. FAQS & HOW TO APPLY SECTION -->
    <section class="container my-5 py-3">
        <div class="row g-5">
            
            <!-- Left: FAQs Accordion -->
            <div class="col-lg-6">
                <h4 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-circle-question me-2" style="color: var(--cobalt-blue);"></i>FAQs</h4>
                <div class="accordion" id="faqAccordion">
                    
                    <div class="accordion-item border-0 mb-2 shadow-sm rounded">
                        <h2 class="accordion-header" id="faqHeading1">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                What is a Remote Internship?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                A remote internship allows you to work online from anywhere with flexible schedules and mentorship.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 mb-2 shadow-sm rounded">
                        <h2 class="accordion-header" id="faqHeading2">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Who can apply to Step2Success?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Any enrolled university student or recent graduate passionate about tech and education.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 mb-2 shadow-sm rounded">
                        <h2 class="accordion-header" id="faqHeading3">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How does selection work?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Applications are reviewed within 5 days, followed by an online interview and task assessment.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right: How To Apply (Steps) -->
            <div class="col-lg-6">
                <h4 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-route me-2" style="color: var(--indigo-purple);"></i>How To Apply</h4>
                
                <div class="row text-center g-3">
                    <div class="col-3">
                        <div class="step-number">1</div>
                        <h6 class="fw-bold small mb-1">Browse Roles</h6>
                        <p class="text-muted extra-small" style="font-size: 11px;">Find matching opportunities</p>
                    </div>
                    <div class="col-3">
                        <div class="step-number" style="background-color: var(--indigo-purple);">2</div>
                        <h6 class="fw-bold small mb-1">Submit App</h6>
                        <p class="text-muted extra-small" style="font-size: 11px;">Upload CV & details</p>
                    </div>
                    <div class="col-3">
                        <div class="step-number" style="background-color: var(--emerald-green);">3</div>
                        <h6 class="fw-bold small mb-1">Interview</h6>
                        <p class="text-muted extra-small" style="font-size: 11px;">Meet team online</p>
                    </div>
                    <div class="col-3">
                        <div class="step-number" style="background-color: #0284c7;">4</div>
                        <h6 class="fw-bold small mb-1">Offer</h6>
                        <p class="text-muted extra-small" style="font-size: 11px;">Start your internship</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

   
            
          @include('layouts.footer')

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Leaflet Map Script -->
    <script>
        var map = L.map('map').setView([30.3753, 69.3451], 5);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        @foreach($internships as $intern)
            @if($intern->latitude && $intern->longitude)
                L.marker([{{ $intern->latitude }}, {{ $intern->longitude }}]).addTo(map)
                    .bindPopup("<b>{{ $intern->title }}</b><br>{{ $intern->company }}<br><span class='text-muted'>{{ $intern->location }}</span>");
            @endif
        @endforeach
    </script>
</body>
</html>
@endsection