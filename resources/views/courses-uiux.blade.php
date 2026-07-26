<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frontend Dev - Step2Success</title>
    
    <!-- Bootstrap 5, FontAwesome & Google Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        :root {
            /* Original Royal / Bootstrap Blue */
            --primary-blue: #0d6efd;
            --dark-blue: #0a4b9c;
            --gradient-sidebar: linear-gradient(180deg, #0d6efd 0%, #0a4b9c 100%);
            --sidebar-blue: linear-gradient(180deg, #0d6efd 0%, #084298 100%);
            --accent-glow: rgba(13, 110, 253, 0.35);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            color: #0f172a;
            overflow-x: hidden;
            height: 100vh;
        }

        /* 2-Column Split Layout */
        .app-layout {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        /* Fixed Animated Blue Sidebar */
        .sidebar {
            width: 320px;
            background: var(--sidebar-blue);
            box-shadow: 10px 0 30px rgba(13, 110, 253, 0.15);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            padding: 32px 20px;
            color: #ffffff;
        }

        /* Scrollable Right Content Area */
        .content-area {
            margin-left: 320px;
            flex-grow: 1;
            height: 100vh;
            overflow-y: auto;
            background: #f8fafc;
            padding: 50px 80px;
            scroll-behavior: smooth;
        }

        /* Sidebar Links & Headers */
        .sidebar-brand-link {
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
            padding: 8px 14px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            backdrop-filter: blur(8px);
            transition: all 0.3s ease;
        }
        .sidebar-brand-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.25);
            transform: translateX(-3px);
        }

        .track-label {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #9ec5fe;
            margin-bottom: 4px;
        }
        .track-title {
            font-size: 24px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 28px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .section-header-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #cfe2ff;
            margin: 20px 0 10px 4px;
            opacity: 0.9;
        }

        .module-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .module-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            border-radius: 14px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            width: 100%;
            text-align: left;
            position: relative;
        }
        .module-item:hover {
            background: rgba(255, 255, 255, 0.22);
            transform: translateX(4px);
        }
        .module-item.active {
            background: #ffffff;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            border-color: #ffffff;
        }

        .module-info {
            display: flex;
            flex-direction: column;
        }
        .module-name {
            font-size: 13.5px;
            font-weight: 700;
            color: #ffffff;
        }
        .module-item.active .module-name {
            color: #0a4b9c;
        }
        .module-meta {
            font-size: 11px;
            color: #cfe2ff;
            margin-top: 3px;
        }
        .module-item.active .module-meta {
            color: #6c757d;
        }

        /* Status Badges & Pure Green Completed Ticks */
        .status-badge {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.4);
            transition: all 0.3s ease;
        }
        .module-item.active .status-badge {
            color: #adb5bd;
        }
        
        /* STRICTLY GREEN COLOR FOR COMPLETED TICKS */
        .status-badge.completed,
        .module-item.active .status-badge.completed {
            color: #10b981 !important; /* Pure Emerald Green */
            filter: drop-shadow(0 0 6px rgba(16, 185, 129, 0.5));
        }

        /* Animated Main Content Box */
        .content-wrapper {
            max-width: 850px;
            margin: 0 auto;
            position: relative;
            padding-bottom: 100px;
            animation: fadeInSlide 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInSlide {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .content-kicker {
            display: inline-block;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #0d6efd;
            background: #e7f1ff;
            padding: 6px 14px;
            border-radius: 20px;
            margin-bottom: 16px;
        }
        .content-kicker.video-type {
            color: #7c3aed;
            background: #f3e8ff;
        }
        .main-heading {
            font-size: 34px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 28px;
            line-height: 1.25;
            letter-spacing: -0.5px;
        }

        /* Article Card Enclosure */
        .article-body {
            background: #ffffff;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
        }
        .article-body h3 {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-top: 28px;
            margin-bottom: 12px;
        }
        .article-body h3:first-child {
            margin-top: 0;
        }
        .article-body p, .article-body ul {
            font-size: 15.5px;
            color: #475569;
            line-height: 1.8;
            margin-bottom: 20px;
        }
        .article-body li {
            margin-bottom: 8px;
        }

        /* Action Buttons */
        .footer-action-row {
            display: flex;
            justify-content: flex-end;
            margin-top: 36px;
            border-top: 1px solid #e2e8f0;
            padding-top: 24px;
        }

        .action-btn-premium {
            background: linear-gradient(135deg, #0d6efd 0%, #0a4b9c 100%);
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 14.5px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 10px 20px -5px rgba(13, 110, 253, 0.4);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
        }
        .action-btn-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(13, 110, 253, 0.5);
            color: white;
        }

        /* Animated Video Container */
        .video-container {
            width: 100%;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
            background: #000;
            margin-bottom: 32px;
            border: 4px solid #ffffff;
        }
        video {
            width: 100%;
            height: 450px;
            display: block;
            object-fit: cover;
        }

        /* Modern Reward / Credits Box */
        .certificate-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 28px;
            padding: 50px 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        @keyframes pulseBounce {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-10px) scale(1.05); }
        }

        .reward-icon-box {
            animation: pulseBounce 2s infinite ease-in-out;
            box-shadow: 0 15px 30px rgba(217, 119, 6, 0.2);
        }
    </style>
</head>
<body>

<div class="app-layout">
    
    <!-- FIXED BLUE SIDEBAR -->
    <aside class="sidebar">
        <div>
            <!-- Back to Dash Link -->
            <a href="/basic-courses" class="sidebar-brand-link">
                <i class="fa-solid fa-arrow-left-long"></i> Back to Courses
            </a>

            <!-- Heading Track Metadata -->
            <div class="track-label">Track 01</div>
            <h1 class="track-title">UI/UX Design</h1>

            <!-- Navigation Sections -->
            <div class="section-header-title">Reading Modules</div>
            <ul class="module-list">
                <li class="module-item active" id="menu-mod-1" onclick="selectModule(1)">
                    <div class="module-info">
                        <span class="module-name">1. Introduction to UI/UX Design</span>
                        <span class="module-meta">10 mins read</span>
                    </div>
                    <i class="fa-solid fa-circle-check status-badge" id="badge-mod-1"></i>
                </li>
                <li class="module-item" id="menu-mod-2" onclick="selectModule(2)">
                    <div class="module-info">
                        <span class="module-name">2. Design Principles & Wireframing</span>
                        <span class="module-meta">15 mins read</span>
                    </div>
                    <i class="fa-solid fa-circle-check status-badge" id="badge-mod-2"></i>
                </li>
                <li class="module-item" id="menu-mod-3" onclick="selectModule(3)">
                    <div class="module-info">
                        <span class="module-name">3. Prototyping with Figma</span>
                        <span class="module-meta">12 mins read</span>
                    </div>
                    <i class="fa-solid fa-circle-check status-badge" id="badge-mod-3"></i>
                </li>
            </ul>

            <div class="section-header-title">Video Lectures</div>
            <ul class="module-list">
                <li class="module-item" id="menu-mod-4" onclick="selectModule(4)">
                    <div class="module-info">
                        <span class="module-name">4. UI Design with Figma</span>
                        <span class="module-meta">08:45 Mins</span>
                    </div>
                    <i class="fa-solid fa-circle-check status-badge" id="badge-mod-4"></i>
                </li>
                <li class="module-item" id="menu-mod-5" onclick="selectModule(5)">
                    <div class="module-info">
                        <span class="module-name">5. UX Design & Interactive Prototyping</span>
                        <span class="module-meta">14:20 Mins</span>
                    </div>
                    <i class="fa-solid fa-circle-check status-badge" id="badge-mod-5"></i>
                </li>
            </ul>
        </div>
    </aside>

    <!-- CONTENT RIGHT SCROLLABLE WINDOW -->
    <main class="content-area" id="scrollContainer">
        
        <!-- MODULE 1: Introduction to UI/UX Design -->
        <div class="content-wrapper module-content-block" id="content-mod-1">
            <div class="content-kicker"><i class="fa-regular fa-file-lines me-1"></i> Reading Module 01</div>
            <h2 class="main-heading">Introduction to UI/UX Design</h2>
            
            <div class="article-body">
                <h3>What is UI/UX Design?</h3>
                <p>UI (User Interface) and UX (User Experience) Design are two essential aspects of creating digital products such as websites, mobile applications, and software. UI Design focuses on the visual appearance of a product, while UX Design focuses on how users interact with it and ensures that the overall experience is simple, smooth, and enjoyable.</p>
                <p>A well-designed user interface combined with a great user experience helps users complete tasks easily and increases customer satisfaction.</p>

                <h3>Difference Between UI and UX</h3>
                <p>Although UI and UX work together, they have different roles.</p>

                <h4>User Interface (UI)</h4>
                <p>UI Design focuses on the visual elements of a product, including:</p>
                <ul>
                    <li>Colors</li>
                    <li>Typography</li>
                    <li>Buttons</li>
                    <li>Icons</li>
                    <li>Images</li>
                    <li>Layouts</li>
                    <li>Navigation</li>
                </ul>

                <h4>User Experience (UX)</h4>
                <p>UX Design focuses on improving the user's overall experience by making products easy to understand and use. It includes:</p>
                <ul>
                    <li>User Research</li>
                    <li>User Journey</li>
                    <li>Information Architecture</li>
                    <li>Wireframing</li>
                    <li>Prototyping</li>
                    <li>Usability Testing</li>
                </ul>

                <h3>Importance of UI/UX Design</h3>
                <p>Good UI/UX design improves customer satisfaction, increases engagement, builds trust, and helps businesses create products that users enjoy using.</p>
            </div>

            <div class="footer-action-row">
                <button class="action-btn-premium" onclick="completeAndNext(1, 2)">
                    Next Module <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- MODULE 2: Design Principles & Wireframing -->
        <div class="content-wrapper module-content-block d-none" id="content-mod-2">
            <div class="content-kicker"><i class="fa-regular fa-file-lines me-1"></i> Reading Module 02</div>
            <h2 class="main-heading">Design Principles & Wireframing</h2>
            
            <div class="article-body">
                <h3>Design Principles</h3>
                <p>Successful interfaces follow basic design principles to create visually attractive and user-friendly experiences.</p>

                <h4>Consistency</h4>
                <p>Maintain the same colors, fonts, buttons, and layouts throughout the application.</p>

                <h4>Simplicity</h4>
                <p>Keep designs clean and avoid unnecessary elements that may confuse users.</p>

                <h4>Visual Hierarchy</h4>
                <p>Arrange content so that important information attracts attention first.</p>

                <h4>Contrast</h4>
                <p>Use contrasting colors and font sizes to improve readability and highlight important elements.</p>

                <h4>White Space</h4>
                <p>Leave enough empty space between elements to create a clean and organized layout.</p>

                <h4>Accessibility</h4>
                <p>Design products that are easy to use for everyone, including users with disabilities.</p>

                <h3>Wireframing</h3>
                <p>A wireframe is a simple blueprint that shows the structure of a website or mobile application before adding colors, images, and other visual elements.</p>

                <h4>Benefits of Wireframing</h4>
                <ul>
                    <li>Organizes page layout</li>
                    <li>Saves development time</li>
                    <li>Improves communication</li>
                    <li>Identifies usability issues early</li>
                    <li>Makes planning easier</li>
                </ul>
            </div>

            <div class="footer-action-row">
                <button class="action-btn-premium" onclick="completeAndNext(2, 3)">
                    Next Module <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- MODULE 3: Figma, Prototyping & Best Practices -->
        <div class="content-wrapper module-content-block d-none" id="content-mod-3">
            <div class="content-kicker"><i class="fa-regular fa-file-lines me-1"></i> Reading Module 03</div>
            <h2 class="main-heading">Figma, Prototyping & Best Practices</h2>
            
            <div class="article-body">
                <h3>What is Figma?</h3>
                <p>Figma is one of the most popular UI/UX design tools used to create wireframes, user interfaces, prototypes, and design systems. It allows designers and developers to collaborate in real time from anywhere.</p>

                <h4>Features of Figma</h4>
                <p>Figma provides many powerful features, including:</p>
                <ul>
                    <li>Frames</li>
                    <li>Components</li>
                    <li>Auto Layout</li>
                    <li>Design Systems</li>
                    <li>Interactive Prototypes</li>
                    <li>Team Collaboration</li>
                    <li>Real-Time Editing</li>
                </ul>

                <h3>Prototyping</h3>
                <p>A prototype is an interactive version of a design that simulates how a website or application will work before development begins. Prototypes help designers test navigation, user flows, and interactions without writing code.</p>

                <h3>Best Practices</h3>
                <p>Professional UI/UX designers should always:</p>
                <ul>
                    <li>Keep interfaces simple and clean.</li>
                    <li>Use consistent colors and typography.</li>
                    <li>Design for different screen sizes.</li>
                    <li>Focus on user needs and feedback.</li>
                    <li>Test designs before development.</li>
                    <li>Maintain proper spacing and alignment.</li>
                    <li>Create reusable design components.</li>
                </ul>

                <h3>Career Opportunities</h3>
                <p>UI/UX Design is one of the fastest-growing fields in the technology industry. Popular career options include:</p>
                <ul>
                    <li>UI Designer</li>
                    <li>UX Designer</li>
                    <li>Product Designer</li>
                    <li>Interaction Designer</li>
                    <li>Web Designer</li>
                    <li>Mobile App Designer</li>
                    <li>UX Researcher</li>
                    <li>Design Consultant</li>
                </ul>
            </div>

            <div class="footer-action-row">
                <button class="action-btn-premium" onclick="completeAndNext(3, 4)">
                    Next Module <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- MODULE 4: Responsive Design Crash (Video) -->
        <div class="content-wrapper module-content-block d-none" id="content-mod-4">
            <div class="content-kicker video-type"><i class="fa-solid fa-circle-play me-1"></i> Video Lecture 04</div>
            <h2 class="main-heading">UI Design with Figma<</h2>
            
            <div class="video-container">
                <video id="mod-4-video" controls controlsList="nodownload">
                    <source src="{{ asset('videos/videoplayback (1).mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>

            <div class="footer-action-row d-none" id="mod-4-action-row">
                <button class="action-btn-premium" onclick="completeAndNext(4, 5)">
                    Next Module <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- MODULE 5: JavaScript DOM Basics (Video) -->
        <div class="content-wrapper module-content-block d-none" id="content-mod-5">
            <div class="content-kicker video-type"><i class="fa-solid fa-circle-play me-1"></i> Video Lecture 05</div>
            <h2 class="main-heading">UX Design & Interactive Prototyping</h2>
            
            <div class="video-container">
                <video id="mod-5-video" controls controlsList="nodownload">
                    <source src="{{ asset('videos/Figma UX tutorial for beginners - Prototype.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>

            <div class="mt-5 text-center">
                <a href="/course-uiux-test" class="action-btn-premium py-3 px-5 shadow-lg" style="background: linear-gradient(135deg, #0d6efd 0%, #0a4b9c 100%); font-size: 16px;">
                    Give Final Course Test & Earn Credits <i class="fa-solid fa-file-signature ms-2"></i>
                </a>
            </div>
        </div>

        <!-- REWARD PANEL -->
        <div class="content-wrapper d-none" id="credits-reward-block">
            <div class="certificate-card text-center">
                <div class="reward-icon-box" style="width: 100px; height: 100px; background: #fef3c7; color: #d97706; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px auto; font-size: 45px;">
                    <i class="fa-solid fa-gift"></i>
                </div>

                <h2 class="fw-bold text-dark mb-2" style="font-size: 28px;">Unbelievable Job! 🎉</h2>
                <p class="text-muted mb-4" style="font-size: 15.5px; max-width: 500px; margin: 0 auto 30px auto;">
                    Aapne is course ke saare modules aur lectures successfully complete kar liye hain. Reward ke taur par aapko milte hain extra credits!
                </p>

                <div class="p-4 mb-4" style="background: #f8fafc; border-radius: 20px; display: inline-block; min-width: 280px; border: 1px solid #e2e8f0;">
                    <span style="font-size: 12px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 5px;">Credits Claimable</span>
                    <span style="font-size: 42px; font-weight: 800; color: #d97706; display: flex; align-items: center; justify-content: center; gap: 10px;">
                        +25 <i class="fa-solid fa-database"></i>
                    </span>
                </div>

                <div>
                    <button class="action-btn-premium w-100 justify-content-center py-3" style="background: linear-gradient(135deg, #d97706 0%, #b45309 100%); font-size: 16px;" onclick="claimCreditsAndExit()">
                        Claim Credits & Unlock Next Course
                    </button>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Canvas Confetti Library for Ribbons Animation -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<script>
    const courseSlug = "frontend-dev";
    const authUserId = "{{ Auth::id() }}"; 

    document.addEventListener("DOMContentLoaded", function() {
        if (localStorage.getItem('completed_' + courseSlug + '_' + authUserId) === 'true') {
            alert('This course is completed and permanently locked!');
            window.location.href = '/courses';
        }
    });

    // Switching Modules Logic
    function selectModule(moduleId) {
        document.querySelectorAll('.module-content-block').forEach(el => el.classList.add('d-none'));
        const rewardBlock = document.getElementById('credits-reward-block');
        if (rewardBlock) rewardBlock.classList.add('d-none');

        const targetContent = document.getElementById('content-mod-' + moduleId);
        if (targetContent) targetContent.classList.remove('d-none');

        document.querySelectorAll('.module-item').forEach(el => el.classList.remove('active'));
        const targetMenu = document.getElementById('menu-mod-' + moduleId);
        if (targetMenu) targetMenu.classList.add('active');

        const scrollContainer = document.getElementById('scrollContainer');
        if (scrollContainer) scrollContainer.scrollTop = 0;

        const v4 = document.getElementById('mod-4-video');
        const v5 = document.getElementById('mod-5-video');
        if (v4 && moduleId !== 4) { v4.pause(); }
        if (v5 && moduleId !== 5) { v5.pause(); }
    }

    // Complete & Next Button (Green Tick Trigger)
    function completeAndNext(currentId, nextId) {
        const currentBadge = document.getElementById('badge-mod-' + currentId);
        if (currentBadge) {
            currentBadge.classList.add('completed');
        }
        selectModule(nextId);
    }

    // Dynamic Video Triggers
    const video4 = document.getElementById('mod-4-video');
    const video5 = document.getElementById('mod-5-video');

    if (video4) {
        video4.ontimeupdate = function() {
            const remaining = video4.duration - video4.currentTime;
            if (remaining <= 10 && remaining > 0) {
                const actionRow4 = document.getElementById('mod-4-action-row');
                if (actionRow4) actionRow4.classList.remove('d-none');
            }
        };
    }

    if (video5) {
        video5.ontimeupdate = function() {
            const remaining = video5.duration - video5.currentTime;
            if (remaining <= 10 && remaining > 0) {
                const actionRow5 = document.getElementById('mod-5-action-row');
                if (actionRow5) actionRow5.classList.remove('d-none');
            }
        };
    }

    // Final Reward Panel
    function showCreditsRewardPanel() {
        const finalBadge = document.getElementById('badge-mod-5');
        if (finalBadge) {
            finalBadge.classList.add('completed');
        }

        const video5 = document.getElementById('mod-5-video');
        if (video5) {
            video5.pause();
            video5.currentTime = 0;
        }

        document.querySelectorAll('.module-content-block').forEach(el => el.classList.add('d-none'));
        
        const rewardBlock = document.getElementById('credits-reward-block');
        if (rewardBlock) {
            rewardBlock.classList.remove('d-none');
        }

        const scrollContainer = document.getElementById('scrollContainer');
        if (scrollContainer) {
            scrollContainer.scrollTop = 0;
        }
    }

    function claimCreditsAndExit() {
        alert("Abhi tak ke saare credits aapko mil chukay hain!");

        var duration = 4 * 1000;
        var end = Date.now() + duration;

        (function frame() {
            confetti({
                particleCount: 5,
                angle: 60,
                spread: 55,
                origin: { x: 0, y: 0.8 }
            });
            confetti({
                particleCount: 5,
                angle: 120,
                spread: 55,
                origin: { x: 1, y: 0.8 }
            });

            if (Date.now() < end) {
                requestAnimationFrame(frame);
            }
        }());

        const currentCourseId = "1";
        localStorage.setItem('completed_course_' + currentCourseId + '_' + authUserId, 'true');

        setTimeout(function() {
            window.location.href = '/courses';
        }, 3000);
    }
</script>

</body>
</html>