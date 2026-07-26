@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply Now - {{ $course->title }} | Step2Success</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0056b3; --primary-dark: #00448f; --primary-soft: #eff6ff;
            --ink: #0f172a; --slate: #64748b; --border: #e2e8f0; --bg: #f8fafc;
        }
        body { background: var(--bg); font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif; color: var(--ink); }
        .page-wrap { max-width: 880px; margin: 40px auto 90px auto; padding: 0 24px; }

        .back-link {
            display: inline-flex; align-items: center; gap: 8px;
            color: var(--slate); font-size: 13px; font-weight: 600; text-decoration: none;
            margin-bottom: 24px; transition: color 0.2s;
        }
        .back-link:hover { color: var(--primary); }

        .page-header { text-align: center; margin-bottom: 8px; }
        .page-header h1 { font-size: 26px; font-weight: 800; margin-bottom: 6px; }
        .page-header p { color: var(--slate); font-size: 14px; }

        .form-card {
            background: #fff; border: 1px solid var(--border); border-radius: 24px;
            padding: 36px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.03);
            animation: fadeSlideIn 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes fadeSlideIn { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }

        .form-section { margin-bottom: 32px; }
        .form-section:last-of-type { margin-bottom: 0; }
        .form-section-title {
            display: flex; align-items: center; gap: 10px;
            font-size: 15.5px; font-weight: 800; color: var(--ink);
            margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;
        }
        .form-section-title i {
            width: 32px; height: 32px; border-radius: 10px;
            background: var(--primary-soft); color: var(--primary);
            display: inline-flex; align-items: center; justify-content: center; font-size: 13.5px;
        }

        .form-label { font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px; display: block; }
        .form-control, .form-select {
            border: 1.5px solid var(--border); border-radius: 12px; padding: 11px 14px;
            font-size: 13.8px; transition: all 0.2s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary); box-shadow: 0 0 0 4px var(--primary-soft); outline: none;
        }
        .is-invalid { border-color: #dc2626 !important; }
        .invalid-feedback { font-size: 12px; font-weight: 600; }

        .course-info-box {
            background: var(--primary-soft); border: 1px solid #bfdbfe; border-radius: 16px;
            padding: 18px 20px; display: flex; align-items: center; gap: 14px;
        }
        .course-info-box i { font-size: 22px; color: var(--primary); }
        .course-info-box h4 { font-size: 15px; font-weight: 800; margin: 0; }
        .course-info-box p { font-size: 12.5px; color: var(--slate); margin: 2px 0 0 0; }

        .declaration-box {
            background: #f8fafc; border: 1px solid var(--border); border-radius: 14px;
            padding: 16px 18px; display: flex; align-items: start; gap: 12px;
        }
        .declaration-box input { margin-top: 4px; }
        .declaration-box label { font-size: 13px; color: #334155; line-height: 1.6; }

        .submit-btn {
            width: 100%; background: var(--primary); color: #fff; border: none;
            border-radius: 14px; padding: 15px 20px; font-size: 15px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; gap: 9px;
            cursor: pointer; transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(0, 86, 179, 0.22);
        }
        .submit-btn:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 86, 179, 0.3); }

        @media (max-width: 576px) {
            .form-card { padding: 24px 18px; }
        }
    </style>
</head>
<body>

<div class="page-wrap">

    <a href="{{ route('user.courses.advanced') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Advanced Courses
    </a>

    <div class="page-header">
        <h1>Admission Application</h1>
        <p>Complete this form to apply for the <strong>{{ $course->title }}</strong> program</p>
    </div>

    @include('applications.partials.stepper', ['currentStep' => 1])

    <div class="form-card">
        <form method="POST" action="{{ route('applications.store', $course->id) }}" novalidate>
            @csrf

            <!-- Personal Information -->
            <div class="form-section">
                <div class="form-section-title"><i class="fa-solid fa-user"></i> Personal Information</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control @error('full_name') is-invalid @enderror" required>
                        @error('full_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number *</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required>
                        @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Country *</label>
                        <input type="text" name="country" value="{{ old('country') }}" class="form-control @error('country') is-invalid @enderror" required>
                        @error('country')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">City *</label>
                        <input type="text" name="city" value="{{ old('city') }}" class="form-control @error('city') is-invalid @enderror" required>
                        @error('city')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <!-- Educational Background -->
            <div class="form-section">
                <div class="form-section-title"><i class="fa-solid fa-graduation-cap"></i> Educational Background</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Highest Qualification *</label>
                        <input type="text" name="highest_qualification" value="{{ old('highest_qualification') }}" placeholder="e.g. Bachelor's in Computer Science" class="form-control @error('highest_qualification') is-invalid @enderror" required>
                        @error('highest_qualification')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Current Status *</label>
                        <select name="current_status" class="form-select @error('current_status') is-invalid @enderror" required>
                            <option value="">Select...</option>
                            @foreach(['student' => 'Student', 'employed' => 'Employed', 'freelancer' => 'Freelancer', 'business_owner' => 'Business Owner', 'other' => 'Other'] as $val => $label)
                                <option value="{{ $val }}" {{ old('current_status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('current_status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <!-- Technical Background -->
            <div class="form-section">
                <div class="form-section-title"><i class="fa-solid fa-laptop-code"></i> Technical Background</div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Previous Experience</label>
                        <textarea name="previous_experience" rows="3" placeholder="Briefly describe any relevant experience you have (optional)" class="form-control @error('previous_experience') is-invalid @enderror">{{ old('previous_experience') }}</textarea>
                        @error('previous_experience')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Current Skill Level *</label>
                        <select name="skill_level" class="form-select @error('skill_level') is-invalid @enderror" required>
                            <option value="">Select...</option>
                            <option value="beginner" {{ old('skill_level') === 'beginner' ? 'selected' : '' }}>Beginner</option>
                            <option value="intermediate" {{ old('skill_level') === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                            <option value="advanced" {{ old('skill_level') === 'advanced' ? 'selected' : '' }}>Advanced</option>
                        </select>
                        @error('skill_level')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <!-- Course Information -->
            <div class="form-section">
                <div class="form-section-title"><i class="fa-solid fa-book-open"></i> Course Information</div>
                <div class="course-info-box mb-3">
                    <i class="fa-solid fa-rocket"></i>
                    <div>
                        <h4>{{ $course->title }}</h4>
                        <p>{{ $course->price_credits }} Credits &middot; Advanced Model</p>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Preferred Learning Mode *</label>
                        <select name="preferred_learning_mode" class="form-select @error('preferred_learning_mode') is-invalid @enderror" required>
                            <option value="">Select...</option>
                            <option value="online" {{ old('preferred_learning_mode') === 'online' ? 'selected' : '' }}>Online</option>
                            <option value="on_campus" {{ old('preferred_learning_mode') === 'on_campus' ? 'selected' : '' }}>On-Campus</option>
                            <option value="hybrid" {{ old('preferred_learning_mode') === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        </select>
                        @error('preferred_learning_mode')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Preferred Batch Timing *</label>
                        <select name="preferred_batch_timing" class="form-select @error('preferred_batch_timing') is-invalid @enderror" required>
                            <option value="">Select...</option>
                            <option value="morning" {{ old('preferred_batch_timing') === 'morning' ? 'selected' : '' }}>Morning</option>
                            <option value="evening" {{ old('preferred_batch_timing') === 'evening' ? 'selected' : '' }}>Evening</option>
                            <option value="weekend" {{ old('preferred_batch_timing') === 'weekend' ? 'selected' : '' }}>Weekend</option>
                        </select>
                        @error('preferred_batch_timing')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <!-- Motivation -->
            <div class="form-section">
                <div class="form-section-title"><i class="fa-solid fa-lightbulb"></i> Motivation</div>
                <label class="form-label">Why do you want to join this course? *</label>
                <textarea name="motivation" rows="4" class="form-control @error('motivation') is-invalid @enderror" required>{{ old('motivation') }}</textarea>
                @error('motivation')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <!-- Declaration -->
            <div class="form-section">
                <div class="declaration-box">
                    <input type="checkbox" name="declaration_accepted" value="1" id="declaration" {{ old('declaration_accepted') ? 'checked' : '' }} required>
                    <label for="declaration">I hereby declare that all the information provided above is true and accurate to the best of my knowledge.</label>
                </div>
                @error('declaration_accepted')<div class="invalid-feedback d-block mt-2">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-paper-plane"></i> Submit Application
            </button>
        </form>
    </div>
</div>

</body>
</html>
@endsection
