<?php

namespace App\Mail;

use App\Models\CourseApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public CourseApplication $application)
    {
    }

    public function envelope(): Envelope
    {
        $labels = [
            CourseApplication::STATUS_UNDER_REVIEW => 'Application Under Review',
            CourseApplication::STATUS_APPROVED => 'Application Approved',
            CourseApplication::STATUS_REJECTED => 'Application Update',
        ];

        return new Envelope(
            subject: ($labels[$this->application->status] ?? 'Application Update') . ' - ' . $this->application->applicationNo,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.application-status-updated',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
