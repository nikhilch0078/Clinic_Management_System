<h2>Appointment Update ⚠</h2>

<p>Dear {{ $appointment->patient->name }},</p>

<p>Greetings from <b>ClinicCare+</b></p>

<p>{{ $messageText }}</p>

<p><b>Appointment Details:</b></p>

<p>Date: {{ $appointment->appointment_date }}</p>
<p>Time: {{ $appointment->appointment_time }}</p>

<br>

<p>Thank you for choosing ClinicCare+</p>