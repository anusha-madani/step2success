@php
    $statusMeta = [
        'under_review' => ['label' => 'Under Review', 'color' => '#0056b3'],
        'approved' => ['label' => 'Approved', 'color' => '#059669'],
        'rejected' => ['label' => 'Not Approved', 'color' => '#dc2626'],
    ];
    $meta = $statusMeta[$application->status] ?? ['label' => ucfirst($application->status), 'color' => '#334155'];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Status Updated</title>
</head>
<body style="margin:0; padding:0; background:#f8fafc; font-family: 'Segoe UI', Arial, sans-serif; color:#0f172a;">
    <div style="max-width:560px; margin:0 auto; padding:32px 24px;">
        <div style="background:#0056b3; border-radius:16px 16px 0 0; padding:24px 28px;">
            <h1 style="color:#fff; font-size:20px; margin:0;">Step2Success</h1>
        </div>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-top:none; border-radius:0 0 16px 16px; padding:28px;">
            <h2 style="font-size:18px; margin:0 0 12px 0;">Your Application Status Has Been Updated</h2>
            <p style="font-size:14px; line-height:1.7; color:#334155;">
                Dear {{ $application->full_name }},<br><br>
                @if($application->status === 'approved')
                    Congratulations! Your application for <strong>{{ $application->course->title }}</strong> has been <strong style="color:#059669;">approved</strong>. Our team will contact you shortly with more details regarding enrollment and payment.
                @elseif($application->status === 'rejected')
                    We appreciate your interest in <strong>{{ $application->course->title }}</strong>. After careful review, we are unable to move forward with your application at this time.
                @else
                    Your application for <strong>{{ $application->course->title }}</strong> is now <strong>under review</strong> by our admissions team.
                @endif
            </p>

            <table style="width:100%; border-collapse:collapse; margin:20px 0; font-size:13.5px;">
                <tr>
                    <td style="padding:8px 0; color:#64748b;">Application ID</td>
                    <td style="padding:8px 0; font-weight:700; text-align:right;">{{ $application->applicationNo }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0; color:#64748b; border-top:1px solid #f1f5f9;">Course</td>
                    <td style="padding:8px 0; font-weight:700; text-align:right; border-top:1px solid #f1f5f9;">{{ $application->course->title }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0; color:#64748b; border-top:1px solid #f1f5f9;">Current Status</td>
                    <td style="padding:8px 0; font-weight:700; text-align:right; border-top:1px solid #f1f5f9; color:{{ $meta['color'] }};">{{ $meta['label'] }}</td>
                </tr>
            </table>

            @if($application->admin_notes)
            <p style="font-size:13.5px; color:#64748b; line-height:1.7; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:12px 16px;">
                <strong>Note from our team:</strong> {{ $application->admin_notes }}
            </p>
            @endif
        </div>
    </div>
</body>
</html>
