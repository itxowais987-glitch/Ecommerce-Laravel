<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    /**
     * Create a new message instance.
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Get the message envelope. (Yahan Subject set hota hai)
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to Owais Website 🎉',
        );
    }

    /**
     * Get the message content definition. (Yahan Blade View connect hota hai)
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.welcomeemail', // Agar folder 'emails' hai toh 'emails.welcomeemail' karna
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}