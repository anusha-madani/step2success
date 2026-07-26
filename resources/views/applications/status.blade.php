@extends('layouts.app')

@section('content')

@php
    $currentStep = match(true) {
        $application->status === 'approved' && $application->enrollment_requested_at => 4,
        $application->status === 'approved' => 3,
        default => 2,
    };
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status | Step2Success</title>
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
        .page-wrap { max-width: 680px; margin: 40px auto 90px auto; padding: 0 24px; }

        .back-link {
            display: inline-flex; align-items: center; gap: 8px;
            color: var(--slate); font-size: 13px; font-weight: 600; text-decoration: none;
            margin-bottom: 24px; transition: color 0.2s;
        }
        .back-link:hover { color: var(--primary); }

        .status-card {
            background: #fff; border: 1px solid var(--border); border-radius: 24px;
            padding: 40px 36px; text-align: center;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.03);
            animation: popIn 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes popIn { 0% { transform: scale(0.92); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }

        .status-icon {
            width: 84px; height: 84px; margin: 0 auto 20px auto; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 34px;
        }
        .status-icon.pending { background: var(--primary-soft); color: var(--primary); }
        .status-icon.success { background: #ecfdf5; color: #059669; }
        .status-icon.danger { background: #fef2f2; color: #dc2626; }

        .status-card h2 { font-size: 22px; font-weight: 800; margin-bottom: 10px; }
        .status-card p.desc { font-size: 14px; color: var(--slate); line-height: 1.7; max-width: 440px; margin: 0 auto 24px auto; }

        .status-badge {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;
            padding: 7px 16px; border-radius: 100px; margin-bottom: 4px;
        }
        .status-badge.pending { background: #fef9c3; color: #b45309; }
        .status-badge.under_review { background: var(--primary-soft); color: var(--primary); }
        .status-badge.approved { background: #ecfdf5; color: #059669; }
        .status-badge.rejected { background: #fef2f2; color: #dc2626; }

        .detail-list { text-align: left; margin: 24px 0; border-top: 1px solid #f1f5f9; padding-top: 20px; }
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 13.5px; }
        .detail-row .label { color: var(--slate); font-weight: 600; }
        .detail-row .value { font-weight: 800; color: var(--ink); }

        .action-btn {
            background: var(--primary); color: #fff; border: none;
            border-radius: 14px; padding: 14px 32px; font-size: 14px; font-weight: 700;
            display: inline-flex; align-items: center; gap: 9px; cursor: pointer;
            transition: all 0.25s ease; text-decoration: none;
            box-shadow: 0 4px 14px rgba(0, 86, 179, 0.22);
        }
        .action-btn:hover { background: var(--primary-dark); color: #fff; transform: translateY(-2px); }

        .note-box {
            background: #f8fafc; border: 1px solid var(--border); border-radius: 14px;
            padding: 14px 18px; font-size: 13px; color: #334155; text-align: left; margin-top: 20px;
        }
        .contact-box {
            background: var(--primary-soft); border: 1px solid #bfdbfe; border-radius: 16px;
            padding: 20px 22px; margin-top: 8px; text-align: left; display: flex; gap: 14px; align-items: start;
        }
        .contact-box i { font-size: 20px; color: var(--primary); margin-top: 2px; }
        .contact-box p { font-size: 13.5px; color: #334155; margin: 0; line-height: 1.6; }
    </style>
</head>
<body>

<div class="page-wrap">

    <a href="{{ route('user.courses.advanced') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Advanced Courses
    </a>

    @include('applications.partials.stepper', ['currentStep' => $currentStep])

    <div class="status-card">
        @if($application->status === 'rejected')
            <div class="status-icon danger"><i class="fa-solid fa-circle-xmark"></i></div>
            <span class="status-badge rejected">Not Approved</span>
            <h2>Application Not Approved</h2>
            <p class="desc">
                We appreciate your interest in <strong>{{ $application->course->title }}</strong>. After careful review,
                we are unable to move forward with your application at this time.
            </p>
            @if($application->admin_notes)
                <div class="note-box"><strong>Note from our team:</strong> {{ $application->admin_notes }}</div>
            @endif

        @elseif($application->status === 'approved' && $application->enrollment_requested_at)
            <div class="status-icon success"><i class="fa-solid fa-circle-check"></i></div>
            <span class="status-badge approved">Approved</span>
            <h2>You're All Set!</h2>
            <p class="desc">Thank you for confirming. Here's what happens next:</p>
            <div class="contact-box">
                <i class="fa-solid fa-headset"></i>
                <p>Our team will contact you shortly and share further details regarding enrollment and payment for <strong>{{ $application->course->title }}</strong>.</p>
            </div>

        @elseif($application->status === 'approved')
            <div class="status-icon success"><i class="fa-solid fa-circle-check"></i></div>
            <span class="status-badge approved">Approved</span>
            <h2>Congratulations! You're Approved</h2>
            <p class="desc">
                Your application for <strong>{{ $application->course->title }}</strong> has been approved.
                Course fee: <strong>{{ $application->course->price_credits }} Credits</strong>.
                Click below to proceed to the next step.
            </p>
            <form method="POST" action="{{ route('applications.proceed', $application->id) }}">
                @csrf
                <button type="submit" class="action-btn"><i class="fa-solid fa-arrow-right"></i> Enroll Now</button>
            </form>

        @else
            <div class="status-icon pending"><i class="fa-solid fa-hourglass-half"></i></div>
            <span class="status-badge {{ $application->status }}">{{ $application->status === 'under_review' ? 'Under Review' : 'Pending Review' }}</span>
            <h2>Application Submitted Successfully!</h2>
            <p class="desc">
                Thank you for applying. Your application has been received and is currently under review by our admissions team.
                You will be notified once your application has been reviewed.
            </p>
        @endif

        <div class="detail-list">
            <div class="detail-row"><span class="label">Application ID</span><span class="value">{{ $application->applicationNo }}</span></div>
            <div class="detail-row"><span class="label">Selected Course</span><span class="value">{{ $application->course->title }}</span></div>
            <div class="detail-row"><span class="label">Submission Date</span><span class="value">{{ $application->created_at->format('d M Y, h:i A') }}</span></div>
            <div class="detail-row"><span class="label">Current Status</span><span class="value">{{ ucwords(str_replace('_', ' ', $application->status)) }}</span></div>
        </div>
    </div>
</div>

</body>
</html>
@endsection
