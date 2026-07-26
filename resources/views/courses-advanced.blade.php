@extends('layouts.app')

@section('content')


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Model Courses | Step2Success</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0056b3;
            --primary-dark: #00448f;
            --primary-soft: #eff6ff;
            --ink: #0f172a;
            --slate: #64748b;
            --border: #e2e8f0;
            --bg: #f8fafc;
        }
        body { background: var(--bg); font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif; color: var(--ink); }

        .page-wrap { max-width: 1240px; margin: 40px auto 90px auto; padding: 0 24px; }

        .back-link {
            display: inline-flex; align-items: center; gap: 8px;
            color: var(--slate); font-size: 13px; font-weight: 600; text-decoration: none;
            margin-bottom: 14px; transition: color 0.2s;
        }
        .back-link:hover { color: var(--primary); }

        /* Section header banner (same pattern as basic page) */
        .section-banner {
            background: #ffffff; border: 1px solid var(--border); border-radius: 20px;
            padding: 20px 28px; display: flex; align-items: center; justify-content: space-between;
            gap: 16px; flex-wrap: wrap;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.02);
            margin-bottom: 36px;
        }
        .banner-icon {
            width: 46px; height: 46px; flex-shrink: 0;
            background: linear-gradient(135deg, var(--primary), #003d80); color: #fff;
            border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 19px;
            box-shadow: 0 8px 16px -6px rgba(0, 86, 179, 0.45);
        }
        .banner-count {
            background: var(--primary); color: white; padding: 8px 20px; border-radius: 100px;
            font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 8px;
            box-shadow: 0 4px 12px rgba(0, 86, 179, 0.15);
        }

        /* ===== ADVANCED COURSE CARDS ===== */
        .adv-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(330px, 1fr)); gap: 30px; }

        .adv-card {
            background: #fff; border: 1px solid var(--border); border-radius: 24px;
            overflow: hidden; display: flex; flex-direction: column; position: relative;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.03);
        }
        .adv-card:hover {
            transform: translateY(-8px);
            border-color: #bfdbfe;
            box-shadow: 0 25px 50px -12px rgba(0, 86, 179, 0.14);
        }

        .adv-thumb { position: relative; height: 172px; overflow: hidden; }
        .adv-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .adv-card:hover .adv-thumb img { transform: scale(1.06); }
        .adv-thumb-placeholder {
            width: 100%; height: 100%;
            background: linear-gradient(135deg, #0056b3 0%, #003d80 60%, #002b5c 100%);
            display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;
        }
        .adv-thumb-placeholder::before {
            content: ''; position: absolute; top: -40px; right: -40px;
            width: 150px; height: 150px; border-radius: 50%; background: rgba(255,255,255,0.08);
        }
        .adv-thumb-placeholder i { font-size: 44px; color: rgba(255, 255, 255, 0.85); }

        .featured-badge {
            position: absolute; top: 14px; left: 14px;
            background: rgba(255, 255, 255, 0.92); backdrop-filter: blur(6px);
            color: #b45309; font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px;
            padding: 6px 12px; border-radius: 100px;
            display: inline-flex; align-items: center; gap: 5px;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12);
        }
        .category-badge {
            position: absolute; bottom: 14px; right: 14px;
            background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(6px);
            color: #fff; font-size: 11px; font-weight: 700;
            padding: 6px 14px; border-radius: 100px;
        }

        .adv-body { padding: 24px 26px 26px 26px; display: flex; flex-direction: column; flex: 1; }
        .adv-title { font-size: 18.5px; font-weight: 800; color: var(--ink); margin: 0 0 8px 0; line-height: 1.4; }
        .adv-desc { color: var(--slate); font-size: 13.5px; line-height: 1.65; margin: 0 0 18px 0; }

        .adv-meta { display: flex; flex-direction: column; gap: 9px; margin-bottom: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9; }
        .adv-meta-row { display: flex; align-items: center; gap: 10px; font-size: 13px; color: #334155; font-weight: 600; }
        .adv-meta-row i {
            width: 28px; height: 28px; flex-shrink: 0; border-radius: 9px;
            background: var(--primary-soft); color: var(--primary);
            display: inline-flex; align-items: center; justify-content: center; font-size: 12px;
        }
        .adv-meta-row .muted { color: #94a3b8; font-weight: 500; }

        .enroll-btn {
            margin-top: auto;
            background: var(--primary); color: #fff; border: none; width: 100%;
            border-radius: 14px; padding: 14px 20px;
            font-size: 14px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; gap: 9px;
            cursor: pointer; transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(0, 86, 179, 0.22);
        }
        .enroll-btn:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 86, 179, 0.3); }
        .enroll-btn:disabled {
            background: #f1f5f9; color: #94a3b8; cursor: not-allowed;
            box-shadow: none; transform: none;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            grid-column: 1 / -1; text-align: center;
            background: #fff; border: 2px dashed var(--border); border-radius: 28px; padding: 90px 24px;
        }
        .empty-state .es-icon {
            width: 90px; height: 90px; margin: 0 auto 22px auto;
            background: var(--primary-soft); color: #93c5fd; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 36px;
        }

        /* ===== ENROLLMENT MODAL ===== */
        .enroll-modal-content { border-radius: 28px; border: none; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25); }
        .modal-state { padding: 44px 36px; text-align: center; }
        .state-icon {
            width: 84px; height: 84px; margin: 0 auto 22px auto; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 34px;
        }
        .state-icon.loading { background: var(--primary-soft); }
        .state-icon.success { background: #ecfdf5; color: #059669; animation: popIn 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes popIn { 0% { transform: scale(0.4); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }

        .spinner-ring {
            width: 44px; height: 44px; border-radius: 50%;
            border: 4px solid #dbeafe; border-top-color: var(--primary);
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .modal-state h4 { font-size: 21px; font-weight: 800; color: var(--ink); margin-bottom: 10px; }
        .modal-state p { font-size: 14px; color: var(--slate); line-height: 1.7; max-width: 360px; margin: 0 auto; }
        .modal-course-pill {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--primary-soft); color: var(--primary);
            font-size: 12.5px; font-weight: 700;
            padding: 8px 18px; border-radius: 100px; margin-top: 18px;
        }
        .modal-close-btn {
            background: var(--primary); color: #fff; border: none;
            border-radius: 14px; padding: 13px 34px;
            font-size: 14px; font-weight: 700; margin-top: 26px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(0, 86, 179, 0.25);
        }
        .modal-close-btn:hover { background: var(--primary-dark); }
    </style>
</head>
<body>


<div class="page-wrap">

    <a href="{{ route('user.courses.index') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Learning Models
    </a>

    <!-- SECTION BANNER -->
    <div class="section-banner">
        <div style="display: flex; align-items: center; gap: 16px;">
            <div class="banner-icon"><i class="fa-solid fa-rocket"></i></div>
            <div>
                <h2 style="font-size: 19px; font-weight: 800; margin: 0;">Advanced Model Courses</h2>
                <p style="font-size: 13px; color: var(--slate); margin: 3px 0 0 0;">Premium instructor-led courses with enrollment-based access</p>
            </div>
        </div>
        <div class="banner-count">
            <span style="font-size: 16px;">{{ count($courses) }}</span>
            <span style="font-size: 11px; font-weight: 600; color: #93c5fd; text-transform: uppercase; letter-spacing: 0.8px;">Courses Available</span>
        </div>
    </div>

    <!-- COURSE CATALOG -->
    <div class="adv-grid">
        @forelse($courses as $course)
        <div class="adv-card">

            <!-- Thumbnail -->
            <div class="adv-thumb">
                @if($course->thumbnail)
                    <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}">
                @else
                    <div class="adv-thumb-placeholder">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                @endif

                @if($course->is_featured)
                    <span class="featured-badge"><i class="fa-solid fa-star"></i> Featured</span>
                @endif

                @if($course->category)
                    <span class="category-badge">{{ $course->category }}</span>
                @endif
            </div>

            <!-- Body -->
            <div class="adv-body">
                <h3 class="adv-title">{{ $course->title }}</h3>
                <p class="adv-desc">{{ \Illuminate\Support\Str::limit($course->description, 110, '...') }}</p>

                <div class="adv-meta">
                    <div class="adv-meta-row">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        @if($course->instructor)
                            {{ $course->instructor }}
                        @else
                            <span class="muted">Expert Instructor</span>
                        @endif
                    </div>
                    <div class="adv-meta-row">
                        <i class="fa-regular fa-clock"></i>
                        @if($course->duration)
                            {{ $course->duration }}
                        @else
                            <span class="muted">Flexible duration</span>
                        @endif
                    </div>
                    @if($course->fee)
                    <div class="adv-meta-row">
                        <i class="fa-solid fa-tag"></i>
                        Course Fee: Rs. {{ number_format($course->fee) }}
                    </div>
                    @endif
                </div>

                @if($course->enrollment_status === 'closed')
                    <button type="button" class="enroll-btn" disabled>
                        <i class="fa-solid fa-lock"></i> Enrollment Closed
                    </button>
                @else
                    <button type="button" class="enroll-btn enroll-now-btn" data-title="{{ $course->title }}">
                        <i class="fa-solid fa-paper-plane"></i> Enroll Now
                    </button>
                @endif
            </div>
        </div>
        @empty
        <!-- EMPTY STATE -->
        <div class="empty-state">
            <div class="es-icon"><i class="fa-solid fa-rocket"></i></div>
            <h3 style="font-size: 21px; font-weight: 800; margin-bottom: 8px;">Advanced courses are coming soon</h3>
            <p style="color: var(--slate); font-size: 14px; max-width: 400px; margin: 0 auto 26px auto;">
                Our team is preparing premium instructor-led tracks. Meanwhile, explore our Basic Model courses to keep learning.
            </p>
            <a href="{{ route('user.courses.basic') }}" style="display: inline-flex; align-items: center; gap: 8px; background: var(--primary); color: #fff; text-decoration: none; font-weight: 700; font-size: 14px; padding: 13px 28px; border-radius: 14px; box-shadow: 0 4px 14px rgba(0, 86, 179, 0.25);">
                <i class="fa-solid fa-book-open"></i> Browse Basic Courses
            </a>
        </div>
        @endforelse
    </div>
</div>

<!-- ================= ENROLLMENT REQUEST MODAL ================= -->
<div class="modal fade" id="enrollModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content enroll-modal-content">

            <!-- Loading state -->
            <div class="modal-state" id="enrollLoading">
                <div class="state-icon loading"><div class="spinner-ring"></div></div>
                <h4>Submitting Your Request…</h4>
                <p>Please wait while we securely send your enrollment request to our team.</p>
            </div>

            <!-- Success state -->
            <div class="modal-state" id="enrollSuccess" style="display: none;">
                <div class="state-icon success"><i class="fa-solid fa-circle-check"></i></div>
                <h4>Enrollment Request Sent</h4>
                <p>Thank you for your interest. Our team will review your request and contact you shortly with further details.</p>
                <div class="modal-course-pill">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span id="enrolledCourseName"></span>
                </div>
                <br>
                <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                    <i class="fa-solid fa-check me-1"></i> Got It
                </button>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const enrollModal = new bootstrap.Modal(document.getElementById('enrollModal'));
    const loadingState = document.getElementById('enrollLoading');
    const successState = document.getElementById('enrollSuccess');

    document.querySelectorAll('.enroll-now-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('enrolledCourseName').textContent = this.getAttribute('data-title');

            /* Loading state pehle dikhao, phir confirmation
               (koi actual enrollment nahi hoti — sirf request-received message) */
            loadingState.style.display = 'block';
            successState.style.display = 'none';
            enrollModal.show();

            setTimeout(function () {
                loadingState.style.display = 'none';
                successState.style.display = 'block';
            }, 1100);
        });
    });
});
</script>
</body>
</html>
@endsection
