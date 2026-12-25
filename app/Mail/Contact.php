<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * A visitor's message. Answering it writes to the visitor.
 */
class Contact extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $name, public string $email, public string $body) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->email, $this->name)],
            subject: "Jauna ziņa no yvettaphoto.com: {$this->name}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.contact', text: 'mail.contact-text');
    }
}
