<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class EmployeeQrCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $employeeName;
    public $employeeId;
public $department;
    public $position;
    public $authorityLevel;
    public $qrCodePath;
    
    public function __construct($employee, $qrCodePath)
    {
        $this->employeeName = $employee->name;
        $this->employeeId = $employee->employee_id;
        $this->department = $employee->department;
        $this->position = $employee->position;
        $this->authorityLevel = $employee->authority_level;
        $this->qrCodePath = $qrCodePath;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your E-Tracker Employee QR Code',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.employee-qr-code',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromStorageDisk('public', $this->qrCodePath)
                ->as('employee-qr-code.png')
                ->withMime('image/png'),
        ];
    }
}
