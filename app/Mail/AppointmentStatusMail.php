<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $appointment;
    public $messageText;

    public function __construct($appointment, $messageText)
    {
        $this->appointment = $appointment;
        $this->messageText = $messageText;
    }

    public function build()
    {
        return $this->subject('Appointment Update - ClinicCare+')
                    ->view('emails.appointment_status');
    }
}