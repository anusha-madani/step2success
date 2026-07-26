<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; margin: 0; padding: 0; line-height: 1.5; }
        .sidebar { width: 30%; background-color: #1e40af; color: white; height: 100%; position: absolute; padding: 30px 20px; }
        .main { width: 60%; margin-left: 35%; padding: 40px 20px; }
        .profile-img { width: 110px; height: 110px; border-radius: 50%; border: 3px solid white; margin-bottom: 20px; object-fit: cover; }
        h1 { color: #1e40af; margin-bottom: 5px; text-transform: uppercase; font-size: 26px; letter-spacing: 1px; }
        h2 { font-size: 16px; border-bottom: 1px solid #ffffff44; padding-bottom: 5px; margin-top: 25px; text-transform: uppercase; }
        .section-title { border-bottom: 2px solid #1e40af; color: #1e40af; padding-bottom: 3px; margin-top: 25px; font-weight: bold; font-size: 15px; text-transform: uppercase; }
        .content-box { margin-top: 10px; font-size: 12px; color: #444; }
        .education-item { margin-bottom: 12px; }
        .course-tag { color: #666; font-style: italic; font-size: 11px; display: block; margin-top: 2px; }
        .contact-info p { font-size: 11px; margin: 8px 0; word-wrap: break-word; }
        .text-white { color: white; }
    </style>
</head>
<body>
    <div class="sidebar">
        @if(isset($photo) && $photo)
            <img src="{{ public_path('storage/' . $photo) }}" class="profile-img">
        @endif

        <h2>CONTACT</h2>
        <div class="contact-info">
            <p><strong>Email:</strong><br>{{ $email ?? 'N/A' }}</p>
            <p><strong>Phone:</strong><br>{{ $phone ?? 'N/A' }}</p>
            <p><strong>Address:</strong><br>{{ $address ?? 'N/A' }}</p>
        </div>

        <h2>SKILLS</h2>
        <p style="font-size: 11px; white-space: pre-wrap; line-height: 1.6;">{{ $skills ?? '' }}</p>

        @if(isset($languages) && $languages)
            <h2>LANGUAGES</h2>
            <p style="font-size: 11px; line-height: 1.6;">{{ $languages }}</p>
        @endif
    </div>

    <div class="main">
        <h1>{{ $name ?? 'Your Name' }}</h1>
        <p style="color: #666; font-size: 14px; margin-top: 0;">Professional Portfolio Resume</p>

        <div class="section-title">WORK EXPERIENCE</div>
        <div class="content-box">
            <p style="white-space: pre-wrap;">{{ $experience ?? 'No experience listed.' }}</p>
        </div>

        <div class="section-title">EDUCATION & CERTIFICATIONS</div>
        <div class="content-box">
            @if(isset($education) && is_array($education))
                @foreach($education as $key => $edu)
                    <div class="education-item">
                        <strong style="color: #1e40af;">{{ $edu }}</strong>
                        @if(isset($courses[$key]) && $courses[$key])
                            <span class="course-tag">{{ $courses[$key] }}</span>
                        @endif
                    </div>
                @endforeach
            @else
                <p>No education details provided.</p>
            @endif
        </div>

        <div class="section-title">PROJECTS</div>
        <div class="content-box">
            <p style="white-space: pre-wrap;">{{ $projects ?? 'No projects listed.' }}</p>
        </div>
    </div>
</body>
</html>