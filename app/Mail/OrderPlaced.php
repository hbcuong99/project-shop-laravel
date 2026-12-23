<?php

namespace App\Mail;

use App\Models\Customer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderPlaced extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Customer $customer) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'We received your order #'.$this->customer->id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.success',
            with: ['carts' => $this->customer->carts()->with('product')->get()],
        );
    }
}
