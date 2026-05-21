<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Prescription #{{ $appointment->id }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.5; font-size: 14px; }
        .header { border-bottom: 2px solid #0ea5e9; padding-bottom: 20px; margin-bottom: 20px; }
        .clinic-name { font-size: 28px; font-weight: bold; color: #10b981; }
        .tagline { color: #666; font-size: 12px; }
        .info-table { width: 100%; margin-bottom: 30px; }
        .info-table td { vertical-align: top; width: 50%; }
        .section-title { font-size: 16px; font-weight: bold; color: #0284c7; border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 10px; }
        .rx-symbol { font-size: 40px; font-family: serif; font-weight: bold; line-height: 1; margin-bottom: 15px; color: #333; }
        .medicines { margin-bottom: 30px; font-size: 15px; min-height: 100px; }
        .footer { position: fixed; bottom: -30px; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td>
                    <div class="clinic-name">ClinicCare+</div>
                    <div class="tagline">Digital Health Records</div>
                </td>
                <td style="text-align: right; font-size: 12px;">
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M, Y') }}<br>
                    <strong>Time:</strong> {{ $appointment->appointment_time }}<br>
                    <strong>Consultation ID:</strong> #{{ $appointment->id }}
                </td>
            </tr>
        </table>
    </div>

    <table class="info-table">
        <tr>
            <td style="padding-right: 20px;">
                <div class="section-title">Patient Details</div>
                <strong>Name:</strong> {{ $appointment->patient->name }}<br>
                <strong>Age/Gender:</strong> {{ $appointment->patient->patientProfile->age ?? 'N/A' }} Yrs<br>
                <strong>Blood Group:</strong> {{ $appointment->patient->patientProfile->blood_group ?? 'N/A' }}<br>
                <strong>Weight:</strong> {{ $appointment->patient->patientProfile->weight ?? 'N/A' }} Kg
            </td>
            <td style="padding-left: 20px; border-left: 1px solid #eee;">
                <div class="section-title">Consulting Physician</div>
                <strong>Dr. {{ $appointment->doctor->name }}</strong><br>
                <span style="color: #666;">{{ $appointment->doctor->doctorProfile->specialization ?? 'Specialist' }}</span><br>
                Experience: {{ $appointment->doctor->doctorProfile->experience ?? 'N/A' }}
            </td>
        </tr>
    </table>

    <div class="rx-symbol">Rx</div>

    <div class="medicines">
        {!! nl2br(e($appointment->prescription)) !!}
    </div>

    @if($appointment->doctor_notes)
    <div style="background-color: #f8fafc; padding: 15px; border-left: 4px solid #0ea5e9; border-radius: 4px; margin-top: 40px; font-size: 13px;">
        <strong style="color: #0284c7;">Doctor's Advice & Notes:</strong><br><br>
        {!! nl2br(e($appointment->doctor_notes)) !!}
    </div>
    @endif

    @if(str_ends_with($appointment->patient->email, '@walkin.local'))
    <div style="background-color: #fffbeb; padding: 15px; border-left: 4px solid #f59e0b; border-radius: 4px; margin-top: 20px; font-size: 13px;">
        <strong style="color: #d97706;">Patient Portal Access:</strong><br>
        You can access your complete digital health records, including this prescription, by logging into our patient portal.<br>
        <strong>Login ID:</strong> {{ $appointment->patient->email }}<br>
        <strong>Default Password:</strong> password123<br>
        <em>* Please log in and change your password for security purposes.</em>
    </div>
    @endif

    <div style="margin-top: 80px; text-align: right;">
        <span style="color: #ccc;">___________________________</span><br>
        <strong>Signature</strong><br>
        Dr. {{ $appointment->doctor->name }}
    </div>

    <div class="footer">
        This is a digitally generated e-prescription. Clinic Address: {{ $appointment->doctor->doctorProfile->clinic_address ?? 'Not provided' }}.
    </div>
</body>
</html>
