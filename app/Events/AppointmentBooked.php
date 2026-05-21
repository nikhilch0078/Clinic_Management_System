<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AppointmentBooked implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public $appointment;
    public $html;

    public function __construct($appointment)
    {
        // Eager load relationships needed for the view
        $appointment->loadMissing('patient.patientProfile');
        $this->appointment = $appointment;
        $this->html = \Illuminate\Support\Facades\View::make('doctor.partials.appointment_row', compact('appointment'))->render();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('doctor-channel.' . $this->appointment->doctor_id),
            new Channel('admin-channel'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'AppointmentBooked';
    }
}
