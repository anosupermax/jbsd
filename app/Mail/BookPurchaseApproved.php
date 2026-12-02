<?php

namespace App\Mail;

use App\Models\BookOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookPurchaseApproved extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public BookOrder $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your copy of '.$this->order->book->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.book-purchase-approved',
        );
    }

    public function attachments(): array
    {
        $path = $this->order->book->pdf;

        if (! $path || ! Storage::disk('local')->exists($path)) {
            return [];
        }

        return [
            Attachment::fromPath(Storage::disk('local')->path($path))
                ->as(Str::slug($this->order->book->title).'.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
