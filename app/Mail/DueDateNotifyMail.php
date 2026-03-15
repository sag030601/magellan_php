<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DueDateNotifyMail extends Mailable
{
    use Queueable, SerializesModels;
    
    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // dd(env('MAIL_USERNAME'));
        return $this->from(config('app.mail_from_address'), config('app.mail_from_name'))
                    ->subject('SEA/Contract Expiry Alert – Crew Sign-Off Due Within 30 Days')
                    ->view('email_templates.due_date_email')
                    ->with([
                        'data' => $this->data ?? [],
                    ]);
    }
}
