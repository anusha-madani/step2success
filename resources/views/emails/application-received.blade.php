<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Received</title>
</head>
<body style="margin:0; padding:0; background:#f8fafc; font-family: 'Segoe UI', Arial, sans-serif; color:#0f172a;">
    <div style="max-width:560px; margin:0 auto; padding:32px 24px;">
        <div style="background:#0056b3; border-radius:16px 16px 0 0; padding:24px 28px;">
            <h1 style="color:#fff; font-size:20px; margin:0;">Step2Success</h1>
        </div>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-top:none; border-radius:0 0 16px 16px; padding:28px;">
            <h2 style="font-size:18px; margin:0 0 12px 0;">Application Received Successfully!</h2>
            <p style="font-size:14px; line-height:1.7; color:#334155;">
                Dear {{ $application->full_name }},<br><br>
                Thank you for applying to <strong>{{ $application->course->title }}</strong>. Your application has been received and is currently under review by our admissions team.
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
                    <td style="padding:8px 0; color:#64748b; border-top:1px solid #f1f5f9;">Submitted On</td>
                    <td style="padding:8px 0; font-weight:700; text-align:right; border-top:1px solid #f1f5f9;">{{ $application->created_at->format('d M Y, h:i A') }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0; color:#64748b; border-top:1px solid #f1f5f9;">Status</td>
                    <td style="padding:8px 0; font-weight:700; text-align:right; border-top:1px solid #f1f5f9; color:#b45309;">Pending Review</td>
                </tr>
            </table>

            <p style="font-size:13.5px; color:#64748b; line-height:1.7;">
                You will be notified as soon as your application has been reviewed. Thank you for your patience.
            </p>
        </div>
    </div>
</body>
</html>
