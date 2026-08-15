<?php

namespace App\Http\Controllers;
use App\Mail\MailNotify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function index() {
        $data=[
            'subject' => 'Can Tutoral Mail',
            'body'=> 'Hello this is my mail'
        ];
        try {
            Mail::to('vyphan59621@gmail.com')->send(new MailNotify($data));
            return response()->json(['Greate check your mail box']);
        } catch (\Throwable $th) {
            dd($th);
        }
    }
}
