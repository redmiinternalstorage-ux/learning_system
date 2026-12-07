<?php

namespace App\Mail;

use App\Models\TechnicalReport;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TechReportStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly TechnicalReport $report,
        public readonly string $newStatusLabel,
        public readonly ?string $note,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[ALERT] Report #' . $this->report->id . ' is now ' . $this->newStatusLabel . ' | Learning Curve',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.tech-report-status',
        );
    }
}
