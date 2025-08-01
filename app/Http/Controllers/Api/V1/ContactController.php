<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|regex:/^[\p{Arabic} ]{6,}$/u',
            'email' => 'required|email',
            'subject' => 'required|string|regex:/^[\p{Arabic} ]{6,}$/u',
            'message' => 'required|string|regex:/^[\p{Arabic} ]{6,}$/u',
        ]);

        Mail::to('admin@example.com')->send(new ContactMessage(
            $request->name,
            $request->email,
            $request->subject,
            $request->message
        ));

        return response()->json([
            'message' => 'Message sent successfully.'
        ]);
    }
}
