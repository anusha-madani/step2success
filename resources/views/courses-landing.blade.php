@extends('layouts.app')

@section('title', 'Courses - Step2Success')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Your Learning Model | Step2Success</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #004aad;
            --primary-light: #3b82f6;
            --indigo: #7052d8;
            --bg-dark: #0b0f19;
            --card-bg: rgba(255, 255, 255, 0.85);
            --ink: #0f172a;
            --slate: #475569;
        }

        body { 
            background: #f1f5f9;
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: var(--ink); 
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Dynamic Background Blur Orbs */
        .bg-glow-1 {
            position: absolute;
            top: -100px;
            left: 50%;
            transform: translateX(-50%);
            width: 600px;
            height: 400px;
            background: radial-gradient(circle, rgba(0, 74, 173, 0.18) 0%, rgba(112, 82, 216, 0.08) 50%, transparent 80%);
            filter: blur(60px);
            z-index: -1;
            pointer-events: none;
        }

        /* Hero Styling */
        .landing-hero { 
            text-align: center; 
            max-width: 780px; 
            margin: 50px auto 40px auto; 
            padding: 0 24px;
            animation: fadeInDown 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .hero-eyebrow {
            display: inline-flex; 
            align-items: center; 
            gap: 8px;
            background: #ffffff; 
            color: var(--primary);
            border: 1px solid rgba(0, 74, 173, 0.2); 
            border-radius: 100px;
            font-size: 12px; 
            font-weight: 800; 
            letter-spacing: 1.2px; 
            text-transform: uppercase;
            padding: 8px 22px; 
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(0, 74, 173, 0.08);
        }

        .landing-hero h1 { 
            font-size: clamp(32px, 4.5vw, 48px); 
            font-weight: 800; 
            margin-bottom: 16px; 
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .landing-hero h1 span { 
            background: linear-gradient(135deg, var(--primary) 0%, var(--indigo) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .landing-hero p { 
            color: var(--slate); 
            font-size: 16.5px; 
            line-height: 1.7; 
            font-weight: 500;
        }

        /* Grid & Cards Container */
        .model-grid {
            max-width: 1040px; 
            margin: 0 auto 90px auto; 
            padding: 0 24px;
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr)); 
            gap: 32px;
            animation: fadeInUp 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }

        /* Premium Card Layout */
        .model-card {
            position: relative; 
            background: #ffffff;
            border: 1.5px solid #e2e8f0; 
            border-radius: 30px;
            padding: 44px 38px; 
            text-decoration: none; 
            color: inherit;
            display: flex; 
            flex-direction: column;
            overflow: hidden; 
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.05);
        }

        /* Glow border effects on hover */
        .model-card::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 30px;
            padding: 2px;
            background: linear-gradient(135deg, var(--primary), var(--indigo));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .model-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 30px 60px -15px rgba(0, 74, 173, 0.22);
            border-color: transparent;
        }

        .model-card:hover::after {
            opacity: 1;
        }

        /* Top Color Accent Line */
        .model-card::before {
            content: ''; 
            position: absolute; 
            top: 0; 
            left: 0; 
            right: 0; 
            height: 6px;
            transition: height 0.3s ease;
        }
        .basic-card::before { background: linear-gradient(90deg, #3b82f6, #004aad); }
        .advanced-card::before { background: linear-gradient(90deg, #004aad, #7052d8); }

        .model-card:hover::before {
            height: 8px;
        }

        /* Animated Icon Frames */
        .model-icon {
            width: 76px; 
            height: 76px; 
            border-radius: 24px;
            display: flex; 
            align-items: center; 
            justify-content: center;
            font-size: 30px; 
            margin-bottom: 24px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .model-card:hover .model-icon { 
            transform: scale(1.12) rotate(-4deg); 
        }

        .model-icon.basic { 
            background: #eff6ff; 
            color: var(--primary); 
            border: 1px solid #bfdbfe;
        }

        .model-icon.advanced { 
            background: linear-gradient(135deg, var(--primary) 0%, var(--indigo) 100%); 
            color: #ffffff; 
            box-shadow: 0 14px 28px -6px rgba(0, 74, 173, 0.45); 
        }

        /* Badge Tags */
        .model-tag {
            font-size: 11px; 
            font-weight: 800; 
            text-transform: uppercase; 
            letter-spacing: 1.2px;
            margin-bottom: 12px; 
            display: inline-flex; 
            align-items: center; 
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            width: fit-content;
        }

        .model-tag.basic { background: #eff6ff; color: var(--primary); }
        .model-tag.advanced { background: #f3e8ff; color: var(--indigo); }

        .model-card h2 { 
            font-size: 25px; 
            font-weight: 800; 
            margin-bottom: 12px; 
            color: var(--ink);
            letter-spacing: -0.3px;
        }

        .model-card > p { 
            color: var(--slate); 
            font-size: 14.5px; 
            line-height: 1.7; 
            margin-bottom: 26px; 
        }

        /* Bullet Points */
        .model-features { 
            list-style: none; 
            padding: 0; 
            margin: 0 0 32px 0; 
        }

        .model-features li {
            display: flex; 
            align-items: center; 
            gap: 12px;
            font-size: 14px; 
            font-weight: 600; 
            color: #334155;
            padding: 9px 0;
            border-bottom: 1px dashed #f1f5f9;
            transition: transform 0.2s ease;
        }

        .model-card:hover .model-features li {
            transform: translateX(4px);
        }

        .model-features li i {
            width: 22px; 
            height: 22px; 
            border-radius: 50%; 
            flex-shrink: 0;
            background: #10b981; 
            color: #ffffff;
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 10px;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);
        }

        /* Buttons */
        .model-cta {
            margin-top: auto;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            gap: 10px;
            border-radius: 18px; 
            padding: 16px 24px;
            font-size: 15px; 
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .model-cta.basic { 
            background: #eff6ff; 
            color: var(--primary); 
            border: 1.5px solid #bfdbfe; 
        }

        .model-card:hover .model-cta.basic { 
            background: var(--primary); 
            color: #ffffff; 
            border-color: var(--primary); 
            box-shadow: 0 10px 25px -5px rgba(0, 74, 173, 0.4);
        }

        .model-cta.advanced { 
            background: linear-gradient(135deg, var(--primary) 0%, var(--indigo) 100%); 
            color: #ffffff; 
            box-shadow: 0 10px 25px -5px rgba(112, 82, 216, 0.4); 
        }

        .model-card:hover .model-cta.advanced { 
            background: linear-gradient(135deg, var(--indigo) 0%, var(--primary) 100%); 
            box-shadow: 0 14px 30px -5px rgba(0, 74, 173, 0.5);
        }

        .model-cta i { 
            transition: transform 0.3s ease; 
        }

        .model-card:hover .model-cta i { 
            transform: translateX(6px); 
        }

        /* Entrance Animations */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Loading Screen Overlay */
        .loading-overlay {
            position: fixed; 
            inset: 0; 
            z-index: 3000;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px); 
            -webkit-backdrop-filter: blur(10px);
            display: none; 
            align-items: center; 
            justify-content: center; 
            flex-direction: column; 
            gap: 18px;
        }

        .loading-overlay.show { display: flex; }

        .spinner-ring {
            width: 60px; 
            height: 60px; 
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.2); 
            border-top-color: #ffffff;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .loading-overlay p { 
            font-weight: 700; 
            color: #ffffff; 
            font-size: 16px; 
            letter-spacing: 0.5px; 
            margin: 0; 
        }
    </style>
</head>
<body>

<div class="bg-glow-1"></div>

<!-- HERO SECTION -->
<header class="landing-hero">
    <span class="hero-eyebrow"><i class="fa-solid fa-graduation-cap"></i> Step2Success Academy</span>
    <h1>Choose Your <span>Learning Model</span></h1>
    <p>We offer two distinct learning experiences. Pick the model that matches your goals — you can always explore both.</p>
</header>

<!-- MODEL SELECTION CARDS -->
<div class="model-grid">

    <!-- BASIC MODEL -->
    <a href="{{ route('user.basic.courses') }}" class="model-card basic-card" onclick="showLoading(event, this, 'Loading Basic Model courses…')">
        <div class="model-icon basic"><i class="fa-solid fa-book-open"></i></div>
        <span class="model-tag basic"><i class="fa-solid fa-bolt" style="font-size: 9px;"></i> Self-Paced Learning</span>
        <h2>📘 Basic Model Courses</h2>
        <p>Structured learning with videos, notes, assignments, quizzes, and complete learning materials — everything you need to learn independently at your own pace.</p>
        <ul class="model-features">
            <li><i class="fa-solid fa-check"></i> Complete study materials &amp; PDF notes</li>
            <li><i class="fa-solid fa-check"></i> Practice assignments &amp; exercises</li>
            <li><i class="fa-solid fa-check"></i> Instant access with credits</li>
            <li><i class="fa-solid fa-check"></i> Learn anytime, at your own speed</li>
        </ul>
        <span class="model-cta basic">Browse Basic Courses <i class="fa-solid fa-arrow-right"></i></span>
    </a>

    <!-- ADVANCED MODEL -->
    <a href="{{ route('user.courses.advanced') }}" class="model-card advanced-card" onclick="showLoading(event, this, 'Loading Advanced Model courses…')">
        <div class="model-icon advanced"><i class="fa-solid fa-rocket"></i></div>
        <span class="model-tag advanced"><i class="fa-solid fa-crown" style="font-size: 9px;"></i> Premium &middot; Instructor-Led</span>
        <h2>🚀 Advanced Model Courses</h2>
        <p>Premium instructor-led courses with enrollment-based access. Submit an enrollment request and our team will guide you through the onboarding process.</p>
        <ul class="model-features">
            <li><i class="fa-solid fa-check"></i> Expert instructors &amp; mentorship</li>
            <li><i class="fa-solid fa-check"></i> Curated professional curriculum</li>
            <li><i class="fa-solid fa-check"></i> Enrollment-based personalized access</li>
            <li><i class="fa-solid fa-check"></i> Career-focused specialized tracks</li>
        </ul>
        <span class="model-cta advanced">Explore Advanced Courses <i class="fa-solid fa-arrow-right"></i></span>
    </a>

</div>

<!-- LOADING OVERLAY -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner-ring"></div>
    <p id="loadingText">Loading courses…</p>
</div>

@include('layouts.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showLoading(event, link, message) {
    document.getElementById('loadingText').textContent = message;
    document.getElementById('loadingOverlay').classList.add('show');
}
</script>
</body>
</html>
@endsection