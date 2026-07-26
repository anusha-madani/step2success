<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Step2Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8fafc;
            font-family: system-ui, -apple-system, sans-serif;
            color: #1e293b;
        }
        .dashboard-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            padding: 24px;
            box-shadow: 0 4px 20px -2px rgba(0,0,0,0.03);
            margin-bottom: 24px;
        }
        .brand-color {
            color: #004aad;
        }
        .btn-primary-custom {
            background-color: #004aad;
            border-color: #004aad;
            color: #ffffff;
        }
        .btn-primary-custom:hover {
            background-color: #003680;
            border-color: #003680;
            color: #ffffff;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    
    <!-- Top Bar Navigation & Teacher Greeting -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Welcome back, <span class="brand-color">{{ Auth::user()->name }}</span> 👋</h3>
            <p class="text-muted small mb-0">Manage your course lectures, live classes, monthly targets, and payment info.</p>
        </div>
        <a href="/" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">
            <i class="fa-solid fa-arrow-left me-2"></i>Back to Home
        </a>
    </div>

    <!-- Stats & Monthly Target Overview -->
    <div class="row g-3 mb-2">
        
        <!-- Target Progress Card -->
        <div class="col-md-3">
            <div class="dashboard-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold small">Monthly Target</span>
                    <div class="stat-icon bg-primary-subtle text-primary"><i class="fa-solid fa-bullseye"></i></div>
                </div>
                <h3 class="fw-bold mb-1">8 / 10</h3>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 80%;"></div>
                </div>
                <small class="text-muted mt-2 d-block">80% Monthly Target Completed</small>
            </div>
        </div>

        <!-- Approved Lectures -->
        <div class="col-md-3">
            <div class="dashboard-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold small">Approved Lectures</span>
                    <div class="stat-icon bg-success-subtle text-success"><i class="fa-solid fa-circle-check"></i></div>
                </div>
                <h3 class="fw-bold mb-1">16</h3>
                <small class="text-success fw-semibold"><i class="fa-solid fa-check me-1"></i>Live for students</small>
            </div>
        </div>

        <!-- Pending Admin Approval -->
        <div class="col-md-3">
            <div class="dashboard-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold small">Pending Approval</span>
                    <div class="stat-icon bg-warning-subtle text-warning"><i class="fa-solid fa-clock"></i></div>
                </div>
                <h3 class="fw-bold mb-1">2</h3>
                <small class="text-warning fw-semibold"><i class="fa-solid fa-hourglass-half me-1"></i>Awaiting Admin Review</small>
            </div>
        </div>

        <!-- Online Live Classes -->
        <div class="col-md-3">
            <div class="dashboard-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold small">Live Classes Held</span>
                    <div class="stat-icon bg-info-subtle text-info"><i class="fa-solid fa-video"></i></div>
                </div>
                <h3 class="fw-bold mb-1">5</h3>
                <small class="text-muted d-block">Total online sessions completed</small>
            </div>
        </div>
    </div>

    <!-- Main Section -->
    <div class="row g-4">
        
        <!-- Left Side: Operations (Uploads & Schedule) -->
        <div class="col-lg-8">
            
            <!-- Upload Recorded Lecture Form -->
            <div class="dashboard-card">
                <h5 class="fw-bold mb-3 brand-color"><i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload Recorded Lecture</h5>
                <p class="text-muted small mb-4">Note: Uploaded lectures will be submitted for Admin approval before publishing.</p>
                
                <form action="{{ Route::has('teacher.lecture.store') ? route('teacher.lecture.store') : '#' }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Select Course</label>
                            <select class="form-select rounded-3" name="course_id" required>
                                <option value="">Choose Course...</option>
                                <option value="1">Frontend Development</option>
                                <option value="2">Microsoft Office Masterclass</option>
                                <option value="3">UI/UX Design</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Lecture Title</label>
                            <input type="text" class="form-control rounded-3" name="title" placeholder="e.g. Introduction to CSS Grid" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Select Video File (.mp4)</label>
                            <input type="file" class="form-control rounded-3" name="video_file" accept="video/*" required>
                        </div>
                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-primary-custom rounded-pill px-4 fw-bold">
                                Submit for Admin Approval
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Schedule Online Live Class -->
            <div class="dashboard-card">
                <h5 class="fw-bold mb-3 brand-color"><i class="fa-solid fa-headset me-2"></i>Schedule Online Live Class</h5>
                
                <form action="{{ Route::has('teacher.online-class.store') ? route('teacher.online-class.store') : '#' }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Topic / Class Title</label>
                            <input type="text" class="form-control rounded-3" name="topic" placeholder="e.g. Weekly Live Q&A Session" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Meeting Link (Zoom / Google Meet)</label>
                            <input type="url" class="form-control rounded-3" name="meeting_link" placeholder="https://meet.google.com/..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Date & Time</label>
                            <input type="datetime-local" class="form-control rounded-3" name="scheduled_at" required>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-dark w-100 rounded-3 fw-bold">
                                Schedule Live Class
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>

        <!-- Right Side: Teacher Profile & Payment Details -->
        <div class="col-lg-4">
            
            <!-- Payment Method Form -->
            <div class="dashboard-card">
                <h5 class="fw-bold mb-3 brand-color"><i class="fa-solid fa-wallet me-2"></i>Payment Details</h5>
                <p class="text-muted small mb-3">Set your account details to receive monthly payouts upon target completion.</p>

                <form action="{{ Route::has('teacher.payment.update') ? route('teacher.payment.update') : '#' }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Payout Method</label>
                        <select class="form-select rounded-3" name="payment_method">
                            <option value="bank">Bank Transfer</option>
                            <option value="easypaisa">EasyPaisa</option>
                            <option value="jazzcash">JazzCash</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Account Title</label>
                        <input type="text" class="form-control rounded-3" name="account_title" value="{{ Auth::user()->name }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Account / IBAN Number</label>
                        <input type="text" class="form-control rounded-3" name="account_number" placeholder="03XXXXXXXXX / PK00XXXX...">
                    </div>
                    <button type="submit" class="btn btn-outline-primary w-100 rounded-pill fw-bold">
                        Save Payment Info
                    </button>
                </form>
            </div>

            <!-- Profile Summary Card -->
            <div class="dashboard-card">
                <h5 class="fw-bold mb-3 brand-color"><i class="fa-solid fa-id-card me-2"></i>Profile Info</h5>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width: 45px; height: 45px; border-radius: 50%; background-color: #004aad; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">{{ Auth::user()->name }}</h6>
                        <small class="text-primary fw-semibold">{{ ucfirst(Auth::user()->role ?? 'Mentor') }}</small>
                    </div>
                </div>
                <div class="border-top pt-2">
                    <small class="text-muted d-block">Email: <strong>{{ Auth::user()->email }}</strong></small>
                    <small class="text-muted d-block mt-1">Status: <span class="badge bg-success-subtle text-success">Active Teacher</span></small>
                </div>
            </div>

        </div>

    </div>
</div>

</body>
</html>