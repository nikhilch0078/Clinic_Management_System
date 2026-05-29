<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AppointmentStatusMail extends Mailable implements ShouldQueue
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