<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CheckoutMail extends Mailable
{
    use Queueable, SerializesModels;
    public $cart;
    public $S;
    /**
     * Create a new message instance.
     */ 
    public function __construct($cart,$S)
    {
        $this->cart=$cart;
        $this->S=$S;
    }
    public function build(){
        // tiêu đề là Xác nhận đơn hàng 
        // còn giao diện sẽ lấy theo view('frontend.emails.order')
        return $this->subject('Xác nhận đơn hàng')->view('frontend.emails.order');
    }
    /**
     * Get the message envelope.
     */
    
}
