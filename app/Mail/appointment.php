<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class appointment extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $mailmessage;
    public $mailsubject;
    public $maildate;
    public $mailtime;
    public $mailname;
    public $mailservicename;
    public $mailemployeename;

    public function __construct($message, $subject ,$date, $time,$name, $servicename, $employeename)
    {
        $this->mailmessage=$message;
        $this->mailsubject=$subject;
        $this->maildate=$date;
        $this->mailtime=$time;
        $this->mailname=$name;
        $this->mailservicename=$servicename;
        $this->mailemployeename=$employeename;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->mailsubject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.appointment',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
