@extends('layouts.app')

@section('content')
<!-- Custom Styles & Animations for UI (Pure CSS without touching backend logic) -->
<style>
    /* Card Hover Lift & Glow Effect */
    .custom-course-card {
        background: #ffffff;
        border: 1px solid rgba(0, 74, 173, 0.08) !important;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .custom-course-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #004aad, #10b981);
        opacity: 0;
        transition: opacity 0.35s ease;
    }

    .custom-course-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 30px rgba(0, 74, 173, 0.12) !important;
        border-color: rgba(0, 74, 173, 0.2) !important;
    }

    .custom-course-card:hover::before {
        opacity: 1;
    }

    /* Top Left Logo Circle Styling */
    .card-logo-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #f0f7ff;
        border: 2px solid #e0edff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease;
    }

    .custom-course-card:hover .card-logo-circle {
        transform: scale(1.08) rotate(5deg);
    }

    /* Animated Button Styling */
    .btn-action-primary {
        background: linear-gradient(135deg, #004aad 0%, #0066ff 100%);
        border: none;
        color: #ffffff !important;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 74, 173, 0.25);
    }

    .btn-action-primary:hover {
        background: linear-gradient(135deg, #003680 0%, #004aad 100%);
        box-shadow: 0 6px 20px rgba(0, 74, 173, 0.4);
        transform: translateY(-2px);
    }

    .btn-action-locked {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        color: #ffffff !important;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.25);
    }

    .btn-action-locked:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        transform: translateY(-2px);
    }

    /* Glassmorphism Badge styling */
    .badge-level {
        background-color: #eef5ff;
        color: #004aad;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }

    .badge-credits {
        background-color: #ecfdf5;
        color: #059669;
        font-size: 0.75rem;
        border: 1px solid #a7f3d0;
    }

    /* =======================================
       CUSTOM ANIMATED MODAL UI STYLES
    ======================================= */
    .animated-modal .modal-content {
        background: #ffffff;
        border-radius: 28px !important;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
        overflow: hidden;
        animation: modalZoomIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes modalZoomIn {
        from { opacity: 0; transform: scale(0.92) translateY(10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }

    .modal-icon-badge {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #d97706;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        box-shadow: 0 10px 25px rgba(217, 119, 6, 0.2);
        animation: pulseLock 2s infinite cubic-bezier(0.4, 0, 0.6, 1);
    }

    @keyframes pulseLock {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.08); }
    }

    .modal-credits-info {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px 20px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #475569;
        font-weight: 600;
        font-size: 0.92rem;
    }

    .btn-modal-cancel {
        background: #f1f5f9;
        color: #64748b;
        border: none;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 700;
        transition: all 0.2s ease;
    }
    .btn-modal-cancel:hover {
        background: #e2e8f0;
        color: #334155;
    }
</style>

<div class="container my-4">

    <!-- Success & Error Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert" style="background-color: #ecfdf5; color: #065f46;">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Explore Header -->
    <div class="card p-4 mb-4 shadow-sm border-0 bg-white rounded-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="p-3 rounded-circle text-primary me-3" style="background: #eef5ff;">
                    <i class="fa-solid fa-graduation-cap fs-3" style="color: #004aad;"></i>
                </div>
                <div>
                    <h4 class="mb-1 fw-bold text-dark">Explore Specialized Tracks</h4>
                    <p class="text-muted mb-0">Accelerate your journey with our handpicked professional courses</p>
                </div>
            </div>
            <span class="badge px-4 py-2 rounded-pill fs-6 fw-semibold text-white shadow-sm" style="background-color: #004aad;">
                {{ count($courses) }} COURSES AVAILABLE
            </span>
        </div>
    </div>

    <!-- Courses Dynamic Grid -->
    <div class="row g-4">
        @foreach($courses as $course)
            @php
                $isUnlocked = in_array($course->id, $unlockedCourseIds ?? []);
                $isCompleted = in_array($course->id, $completedCourseIds ?? []);
            @endphp

            <div class="col-md-4">
                <div class="card h-100 rounded-4 p-4 position-relative custom-course-card shadow-sm" id="course-card-{{ $course->id }}">
                    
                    <!-- Top Bar: Left Circle Logo & Right Badges -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="card-logo-circle">
                            <img src="https://i.pinimg.com/1200x/4f/2d/4a/4f2d4a7edcb6e10edc2cb270a285bb20.jpg" alt="Logo" class="img-fluid p-1" style="object-fit: contain;">
                        </div>

                        <div class="d-flex gap-2">
                            <span class="badge badge-level px-3 py-2 rounded-pill fw-bold">
                                {{ strtoupper($course->level ?? 'BASIC') }}
                            </span>
                            <span class="badge badge-credits px-3 py-2 rounded-pill fw-bold">
                                <i class="fa-solid fa-coins me-1 text-success"></i> 10 Credits
                            </span>
                        </div>
                    </div>

                    <!-- Course Title & Description -->
                    <h4 class="fw-bold mb-2 text-dark mt-2" style="font-size: 1.25rem;">{{ $course->title }}</h4>
                    <p class="text-muted flex-grow-1" style="font-size: 0.9rem; line-height: 1.6;">{{ $course->description }}</p>

                    <!-- Info Badges (Hours & Status) -->
                    <div class="d-flex align-items-center text-secondary gap-3 mb-4 pt-2 border-top border-light small fw-medium">
                        <span><i class="fa-regular fa-clock me-1 text-primary"></i> 6 Hours</span>
                        <span class="course-status-badge">
                            <i class="fa-solid @if($isCompleted) fa-circle-check text-success @elseif($isUnlocked) fa-unlock text-primary @else fa-lock text-muted @endif me-1"></i> 
                            @if($isCompleted) Completed @elseif($isUnlocked) Unlocked @else Locked @endif
                        </span>
                    </div>

                    <!-- Action Buttons Based on Status -->
                    <div class="action-btn-container">
                        @if($isCompleted)
                            <!-- 1. COMPLETED & LOCKED -->
                            <button type="button" class="btn btn-light text-muted w-100 py-2.5 rounded-pill fw-bold border" disabled style="background-color: #f3f4f6;">
                                <i class="fa-solid fa-lock me-2"></i>Course Completed & Locked
                            </button>

                        @elseif($isUnlocked)
                            <!-- 2. UNLOCKED -->
                            @php
                                $courseRoute = match((int)$course->id) {
                                    2 => route('course.frontend'),
                                    3 => route('course.msoffice'),
                                    4 => route('course.uiux'),
                                    5 => route('course.wordpress'),
                                    6 => route('course.github'),
                                    7 => route('course.marketing'),
                                    8 => route('course.graphic'),
                                    9 => route('course.sql'),
                                    default => route('course.frontend'),
                                };
                            @endphp

                            <a href="{{ $courseRoute }}" class="btn btn-action-primary w-100 py-2.5 rounded-pill fw-bold">
                                Start Learning Path <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>

                        @else
                            <!-- 3. LOCKED (Unlock Modal Trigger) -->
                            <button type="button" class="btn btn-action-locked w-100 py-2.5 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#unlockConfirmModal{{ $course->id }}">
                                Unlock Course <i class="fa-solid fa-lock-open ms-2"></i>
                            </button>
                        @endif
                    </div>

                </div>
            </div>

            <!-- ANIMATED UNIQUE UNLOCK MODAL -->
            <div class="modal fade animated-modal" id="unlockConfirmModal{{ $course->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content p-4 text-center">
                        <div class="modal-body p-2">
                            
                            <!-- Animated Lock Badge -->
                            <div class="modal-icon-badge">
                                <i class="fa-solid fa-lock fs-2"></i>
                            </div>

                            <h3 class="fw-800 text-dark mb-2" style="font-weight: 800;">Unlock This Course?</h3>
                            
                            <!-- Credit Deduction Highlight Pill -->
                            <div class="modal-credits-info my-3">
                                <span>Wallet deduction:</span>
                                <span class="badge bg-warning text-dark px-2.5 py-1.5 rounded-pill fw-bold fs-7">
                                    <i class="fa-solid fa-coins me-1"></i> 10 Credits
                                </span>
                            </div>

                            <p class="text-muted fs-6 mb-4" style="line-height: 1.5;">
                              Press Confirm to start access. Credits will be deducted automatically
                            </p>
                            
                            <!-- Unchanged Laravel Post Form Logic -->
                            <form action="{{ route('course.unlock', $course->id) }}" method="POST">
                                @csrf
                                <div class="d-flex gap-3 justify-content-center align-items-center">
                                    <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-action-primary px-4 py-2.5 rounded-pill fw-bold shadow-sm">
                                        Confirm Unlock <i class="fa-solid fa-bolt ms-1"></i>
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        @endforeach
    </div>

</div>


@include('layouts.footer')
<!-- Client-Side Completion Sync Script -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const authUserId = "{{ Auth::id() }}";

    @foreach($courses as $course)
        (function() {
            const courseId = "{{ $course->id }}";
            // LocalStorage Keys (Dono check karega ID aur Slug formats)
            const isCompleted = localStorage.getItem('completed_course_' + courseId + '_' + authUserId) === 'true' ||
                                localStorage.getItem('completed_' + courseId + '_' + authUserId) === 'true';

            if (isCompleted) {
                const card = document.getElementById('course-card-' + courseId);
                if (card) {
                    // Status Badge Ko Completed Mein Change Karein
                    const statusBadge = card.querySelector('.course-status-badge');
                    if (statusBadge) {
                        statusBadge.innerHTML = '<i class="fa-solid fa-circle-check text-success me-1"></i> Completed';
                    }

                    // Button ko Disabled Completed State Banayein
                    const btnContainer = card.querySelector('.action-btn-container');
                    if (btnContainer) {
                        btnContainer.innerHTML = `
                            <button type="button" class="btn btn-light text-muted w-100 py-2.5 rounded-pill fw-bold border" disabled style="background-color: #f3f4f6;">
                                <i class="fa-solid fa-lock me-2"></i>Course Completed & Locked
                            </button>
                        `;
                    }
                }
            }
        })();
    @endforeach
});
</script>


@endsection