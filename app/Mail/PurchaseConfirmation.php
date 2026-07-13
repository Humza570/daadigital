<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PurchaseConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $products, $user, $totalAmount, $order;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($products, $user, $totalAmount, $order)
    {
        $this->products = $products;
        $this->user = $user;
        $this->totalAmount = $totalAmount;
        $this->order = $order;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.purchase.confirmation');
    }
}
