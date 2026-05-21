<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_date',
        'appointment_time',
        'status',
        'medical_report_path',
        'prescription',
        'doctor_notes',
        'rejection_reason',
        'doctor_attachment_path',
        'payment_status',
        'razorpay_order_id',
        'razorpay_payment_id',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * Automatically mark past pending appointments as cancelled.
     */
    public static function autoExpirePastPending()
    {
        self::where('status', 'pending')
            ->whereDate('appointment_date', '<', now()->toDateString())
            ->update([
                'status' => 'cancelled',
                'rejection_reason' => 'Auto-expired: The appointment date has passed without confirmation.'
            ]);
    }
}
