<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoctorProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentAcceptedMail;
use App\Mail\AppointmentStatusMail;
class DoctorController extends Controller
{
    public function index()
    {
        if (!Auth::user()->is_approved) {
            Auth::logout();
            return redirect()->route('login')->with('status', 'Your account is under review by the Admin. You will be able to login once approved.');
        }

        $profile = DoctorProfile::where('user_id', Auth::id())->first();

        // Get all appointments where this doctor is the target
        $appointments = \App\Models\Appointment::with('patient', 'patient.patientProfile')
            ->where('doctor_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        $todayAppointments = $appointments->where('appointment_date', now()->format('Y-m-d'))->count();
        $totalPatients = $appointments->pluck('patient_id')->unique()->count();

        // Extract "Existing Patients" - Patients who have at least one accepted or completed appointment (highly optimized query)
        $myPatients = \App\Models\User::whereHas('appointmentsAsPatient', function ($q) {
                $q->where('doctor_id', Auth::id())->whereIn('status', ['accepted', 'completed']);
            })
            ->withCount(['appointmentsAsPatient as total_visits' => function ($q) {
                $q->where('doctor_id', Auth::id())->whereIn('status', ['accepted', 'completed']);
            }])
            ->withMax(['appointmentsAsPatient as last_visit' => function ($q) {
                $q->where('doctor_id', Auth::id())->whereIn('status', ['accepted', 'completed']);
            }], 'appointment_date')
            ->get();

        return view('doctor.dashboard', compact('profile', 'appointments', 'todayAppointments', 'totalPatients', 'myPatients'));
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,completed,cancelled',
            'rejection_reason' => 'nullable|string'
        ]);
        
        $appointment = \App\Models\Appointment::where('doctor_id', Auth::id())->findOrFail($id);
        $appointment->status = $request->status;
        if($request->status === 'cancelled' && $request->has('rejection_reason')){
            $appointment->rejection_reason = $request->rejection_reason;
        }
        $appointment->save();

        $statusMsg = '';
        if ($request->status === 'accepted') {
            $statusMsg = 'Your appointment has been accepted by Dr. ' . Auth::user()->name;
        } elseif ($request->status === 'cancelled') {
            $statusMsg = 'Your appointment has been cancelled by Dr. ' . Auth::user()->name;
        } elseif ($request->status === 'completed') {
            $statusMsg = 'Your appointment has been marked as completed by Dr. ' . Auth::user()->name;
        }

        if ($statusMsg) {
            broadcast(new \App\Events\AppointmentStatusUpdated($appointment, $statusMsg));
        }

        if ($request->status === 'accepted') {

        Mail::to($appointment->patient->email)
        ->send(new AppointmentAcceptedMail($appointment));
        }
        if ($request->status === 'cancelled') {

    $text = 'Your appointment has been cancelled by the doctor.';

    if ($request->has('rejection_reason')) {
        $text .= ' Reason: ' . $request->rejection_reason;
    }

    Mail::to($appointment->patient->email)
        ->send(new AppointmentStatusMail($appointment, $text));
        }
        return redirect()->back()->with('success', 'Appointment marked as ' . ucfirst($request->status) . '!');
    }

    public function storeProfile(Request $request)
    {
        $request->validate([
            'specialization' => 'required',
            'fees' => 'required|numeric',
            'gender' => 'required|in:Male,Female,Other',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120'
        ]);

        $user = Auth::user();

        // Handling Profile Image
        if ($request->hasFile('profile_image')) {
            // Delete old profile image to avoid storage bloat
            if ($user->profile_image) {
                $oldPath = public_path($user->profile_image);
                if (file_exists($oldPath) && is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file = $request->file('profile_image');
            $sourceImage = null;
            $mime = $file->getClientMimeType();

            // Load image using appropriate GD function
            if ($mime === 'image/jpeg' || $mime === 'image/jpg') {
                $sourceImage = @imagecreatefromjpeg($file->getRealPath());
            } elseif ($mime === 'image/png') {
                $sourceImage = @imagecreatefrompng($file->getRealPath());
            } elseif ($mime === 'image/webp') {
                $sourceImage = @imagecreatefromwebp($file->getRealPath());
            }

            if ($sourceImage) {
                $origWidth = imagesx($sourceImage);
                $origHeight = imagesy($sourceImage);

                // Resize boundaries (max 300x300 for premium rendering speeds)
                $maxWidth = 300;
                $maxHeight = 300;
                $ratio = min($maxWidth / $origWidth, $maxHeight / $origHeight, 1);
                $newWidth = (int)($origWidth * $ratio);
                $newHeight = (int)($origHeight * $ratio);

                $targetImage = imagecreatetruecolor($newWidth, $newHeight);

                // Preserve transparency
                if ($mime === 'image/png' || $mime === 'image/webp') {
                    imagealphablending($targetImage, false);
                    imagesavealpha($targetImage, true);
                    $transparent = imagecolorallocatealpha($targetImage, 255, 255, 255, 127);
                    imagefilledrectangle($targetImage, 0, 0, $newWidth, $newHeight, $transparent);
                }

                imagecopyresampled($targetImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

                $fileName = 'profile_' . $user->id . '_' . time() . '.webp';
                $storagePath = public_path('storage/profile_images');
                if (!file_exists($storagePath)) {
                    @mkdir($storagePath, 0755, true);
                }

                $outputPath = $storagePath . '/' . $fileName;

                // Compress as WebP at 75% quality for lightning-fast speeds
                imagewebp($targetImage, $outputPath, 75);

                imagedestroy($sourceImage);
                imagedestroy($targetImage);

                $user->profile_image = 'storage/profile_images/' . $fileName;
            } else {
                // Fallback upload
                $imagePath = $file->store('profile_images', 'public');
                $user->profile_image = 'storage/' . $imagePath;
            }
        }
        
        $user->gender = $request->gender;
        $user->save();

        DoctorProfile::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'specialization' => $request->specialization,
                'experience' => $request->experience,
                'fees' => $request->fees,
                'bio' => $request->bio,
                'clinic_address' => $request->clinic_address,
            ]
        );

        return redirect()->back()->with('success', 'Profile configuration (including Gender) saved successfully!');
    }

    public function savePrescription(Request $request, $id)
    {
        $request->validate([
            'prescription' => 'required|string',
            'doctor_notes' => 'nullable|string',
            'doctor_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        $appointment = \App\Models\Appointment::with('patient')->where('doctor_id', Auth::id())->findOrFail($id);
        
        if ($request->hasFile('doctor_attachment')) {
            $attachmentPath = 'storage/' . $request->file('doctor_attachment')->store('doctor_attachments', 'public');
            $appointment->doctor_attachment_path = $attachmentPath;
        }
        
        $appointment->prescription = $request->prescription;
        $appointment->doctor_notes = $request->doctor_notes;
        $appointment->status = 'completed';
        $appointment->save();

        broadcast(new \App\Events\AppointmentStatusUpdated($appointment, 'Dr. ' . Auth::user()->name . ' has completed your appointment and added a prescription.'))->toOthers();

        return redirect()->back()->with('success', 'Prescription saved and appointment marked as completed for ' . $appointment->patient->name . '!');
    }

    public function downloadPrescriptionPdf($id)
    {
        $appointment = \App\Models\Appointment::with('doctor.doctorProfile', 'patient.patientProfile')
            ->where('doctor_id', Auth::id())
            ->whereNotNull('prescription')
            ->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('patient.prescription_pdf', compact('appointment'));
        
        return $pdf->download('Prescription_#' . $appointment->id . '_' . \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') . '.pdf');
    }
    public function appointmentRow($id) { $appointment = \App\Models\Appointment::with([ 'patient.patientProfile' ])->findOrFail($id); return view('doctor.partials.appointment_row', compact('appointment')); }
}