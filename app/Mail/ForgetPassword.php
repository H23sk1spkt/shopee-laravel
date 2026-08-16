<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ForgetPassword extends Mailable
{
    use Queueable, SerializesModels;
    public $cart;
    public $S;
    /**
     * Create a new message instance.
     */ 
    public $data;
    public function __construct(array $data)
    {
        $this->data=$data;
    }
    public function build(){
        // tiêu đề là Xác nhận đơn hàng 
        // còn giao diện sẽ lấy theo view('frontend.emails.order')
        return $this->subject('Xác nhận email thành công')->view('frontend.emails.forgot')->with(['data'=>$this->data]);
    }
    /**
     * Get the message envelope.
     */
    
}
