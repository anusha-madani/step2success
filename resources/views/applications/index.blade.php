@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications | Step2Success</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0056b3; --primary-dark: #00448f; --primary-soft: #eff6ff;
            --ink: #0f172a; --slate: #64748b; --border: #e2e8f0; --bg: #f8fafc;
        }
        body { background: var(--bg); font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif; color: var(--ink); }
        .page-wrap { max-width: 900px; margin: 40px auto 90px auto; padding: 0 24px; }
        .page-header { margin-bottom: 28px; }
        .page-header h1 { font-size: 24px; font-weight: 800; margin-bottom: 4px; }
        .page-header p { color: var(--slate); font-size: 13.5px; }

        .app-card {
            background: #fff; border: 1px solid var(--border); border-radius: 18px;
            padding: 20px 24px; margin-bottom: 16px; display: flex; align-items: center;
            justify-content: space-between; gap: 16px; flex-wrap: wrap;
            transition: all 0.25s ease; text-decoration: none; color: inherit;
        }
        .app-card:hover { box-shadow: 0 12px 28px -8px rgba(0,86,179,0.15); transform: translateY(-2px); color: inherit; }
        .app-card h4 { font-size: 15.5px; font-weight: 800; margin: 0 0 4px 0; }
        .app-card .meta { font-size: 12.5px; color: var(--slate); }
        .status-pill {
            font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;
            padding: 6px 14px; border-radius: 100px;
        }
        .status-pill.pending { background: #fef9c3; color: #b45309; }
        .status-pill.under_review { background: var(--primary-soft); color: var(--primary); }
        .status-pill.approved { background: #ecfdf5; color: #059669; }
        .status-pill.rejected { background: #fef2f2; color: #dc2626; }

        .empty-state { text-align: center; padding: 70px 24px; background: #fff; border: 2px dashed var(--border); border-radius: 24px; }
        .empty-state i { font-size: 40px; color: #93c5fd; margin-bottom: 16px; }
    </style>
</head>
<body>

<div class="page-wrap">
    <div class="page-header">
        <h1>My Applications</h1>
        <p>Track the status of your Advanced Course admission applications</p>
    </div>

    @forelse($applications as $application)
        <a href="{{ route('applications.status', $application->id) }}" class="app-card">
            <div>
                <h4>{{ $application->course->title }}</h4>
                <div class="meta">{{ $application->applicationNo }} &middot; Submitted {{ $application->created_at->format('d M Y') }}</div>
            </div>
            <span class="status-pill {{ $application->status }}">{{ ucwords(str_replace('_', ' ', $application->status)) }}</span>
        </a>
    @empty
        <div class="empty-state">
            <i class="fa-solid fa-file-circle-question"></i>
            <h3 style="font-weight:800; margin-bottom:6px;">No applications yet</h3>
            <p style="color:var(--slate); font-size:14px;">Apply to an Advanced Course to see your application status here.</p>
        </div>
    @endforelse
</div>

</body>
</html>
@endsection
