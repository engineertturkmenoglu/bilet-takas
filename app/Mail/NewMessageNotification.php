<?php

namespace App\Mail;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewMessageNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $sender,
        public User $recipient,
        public string $messageBody,
        public Conversation $conversation
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bilet Takas – Yeni mesaj: ' . $this->sender->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-message',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
