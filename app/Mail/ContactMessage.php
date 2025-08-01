<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessage extends Mailable
{
    use Queueable, SerializesModels;

    public $name, $email, $subjectText, $body;

    public function __construct($name, $email, $subjectText, $body)
    {
        $this->name = $name;
        $this->email = $email;
        $this->subjectText = $subjectText;
        $this->body = $body;
    }

    public function build()
    {
        return $this->subject("New Contact Message from: {$this->name}")
                    ->replyTo($this->email)
                    ->markdown('emails.contact');
    }
}
