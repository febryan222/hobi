<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable implements ShouldQueue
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
        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->replyTo($this->data['email'], $this->data['name'])
                    ->subject('📨 Pesan Kontak Baru dari HOBI Website: ' . $this->data['subject'])
                    ->view('emails.contact')
                    ->with([
                        'data' => $this->data,
                        'current_time' => now()->format('d M Y, H:i')
                    ]);
    }
}