<?php

namespace App\Jobs;

use App\Mail\OrderPlaced;
use App\Models\Customer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

/**
 * Sends the order confirmation to the customer.
 */
class SendMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Customer $customer) {}

    public function handle(): void
    {
        Mail::to($this->customer->email)->send(new OrderPlaced($this->customer));
    }
}
