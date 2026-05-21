<h2>Appointment Confirmed ✔</h2>

<p>Dear {{ $appointment->patient->name }},</p>

<p>Greetings from <b>ClinicCare+</b> 👨‍⚕️</p>

<p>We are happy to inform you that your appointment has been <b>accepted by the doctor</b>.</p>

<p><b>Appointment Details:</b></p>

<p>Date: {{ $appointment->appointment_date }}</p>
<p>Time: {{ $appointment->appointment_time }}</p>

<br>

<p>Please arrive on time for your consultation.</p>

<p>If you have any questions, feel free to contact ClinicCare+ support.</p>

<br>

<p>Thank you for choosing <b>ClinicCare+</b> 💙</p>