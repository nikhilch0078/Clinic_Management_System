<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PatientProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    public function index()
    {
        $profile = PatientProfile::where('user_id', Auth::id())->first();
        
        $doctors = \App\Models\User::where('role', 'doctor')
            ->leftJoin('doctor_profiles', 'users.id', '=', 'doctor_profiles.user_id')
            ->select('users.id', 'users.name', 'users.profile_image', 'users.gender', 'doctor_profiles.specialization', 'doctor_profiles.experience', 'doctor_profiles.fees', 'doctor_profiles.clinic_address')
            ->get()->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'name' => $doc->name,
                    'specialty' => $doc->specialization ?? 'General Physician',
                    'exp' => $doc->experience ?? 0,
                    'fee' => $doc->fees ?? 0,
                    'gender' => $doc->gender ?? 'Other',
                    'address' => $doc->clinic_address ?? 'Not Specified',
                    'profile_image' => $doc->profile_image ? asset($doc->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($doc->name).'&background=10b981&color=fff&size=128'
                ];
            });

        $appointments = \App\Models\Appointment::with('doctor')
            ->where('patient_id', Auth::id())
            ->orderBy('appointment_date', 'desc')
            ->get();

        return view('patient.dashboard', compact('profile', 'doctors', 'appointments'));
    }

   public function storeProfile(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'mobile_no' => 'nullable|string|max:15',
        'gender'    => 'nullable|string',
        'dob'       => 'nullable|date',
        'address'   => 'nullable|string',
        'aadhar_no' => 'nullable|string',
        'age'       => 'nullable|integer',
        'weight'    => 'nullable|numeric',
        'blood_group' => 'nullable|string',
        'allergies' => 'nullable|string',
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', 
    ]);

    if ($request->hasFile('profile_image')) {
        // Delete old profile image if it exists to avoid storage bloat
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

            // Maximum bounds 300x300 for premium loading times
            $maxWidth = 300;
            $maxHeight = 300;
            $ratio = min($maxWidth / $origWidth, $maxHeight / $origHeight, 1);
            $newWidth = (int)($origWidth * $ratio);
            $newHeight = (int)($origHeight * $ratio);

            $targetImage = imagecreatetruecolor($newWidth, $newHeight);

            // Maintain transparency for PNG and WebP images
            if ($mime === 'image/png' || $mime === 'image/webp') {
                imagealphablending($targetImage, false);
                imagesavealpha($targetImage, true);
                $transparent = imagecolorallocatealpha($targetImage, 255, 255, 255, 127);
                imagefilledrectangle($targetImage, 0, 0, $newWidth, $newHeight, $transparent);
            }

            imagecopyresampled($targetImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

            // Generate unique name and make sure target directory exists
            $fileName = 'profile_' . $user->id . '_' . time() . '.webp';
            $storagePath = public_path('storage/profile_images');
            if (!file_exists($storagePath)) {
                @mkdir($storagePath, 0755, true);
            }

            $outputPath = $storagePath . '/' . $fileName;

            // Compress to WebP at 75% quality for ultra-fast, premium performance
            imagewebp($targetImage, $outputPath, 75);

            imagedestroy($sourceImage);
            imagedestroy($targetImage);

            $user->profile_image = 'storage/profile_images/' . $fileName;
        } else {
            // Graceful fallback to default Laravel file storage if GD fails
            $imagePath = $file->store('profile_images', 'public');
            $user->profile_image = 'storage/' . $imagePath;
        }
    }
    $user->update([
        'name'      => $user->name, 
        'mobile_no' => $request->mobile_no,
        'gender'    => $request->gender,
        'dob'       => $request->dob,
        'address'   => $request->address,
        'aadhar_no' => $request->aadhar_no,
        'profile_image' => $user->profile_image, 
    ]);

    $user->patientProfile()->updateOrCreate(
        ['user_id' => $user->id],
        [
            'age'         => $request->age,
            'blood_group' => $request->blood_group,
            'weight'      => $request->weight,
            'allergies'   => $request->allergies,
        ]
    );

    return back()->with('success', 'Profile & Health Info updated successfully!')->with('tab', 'profile');
}

    public function getDoctorSlots(Request $request) 
    {
        $bookedSlots = \App\Models\Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->date)
            ->where('status', '!=', 'cancelled')
            ->pluck('appointment_time')
            ->toArray();
        
        return response()->json($bookedSlots);
    }

    public function bookAppointment(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'medical_report' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        $exists = \App\Models\Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->date)
            ->where('appointment_time', $request->time)
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($exists) {
            return response()->json(['error' => 'Slot already booked'], 400);
        }

        // Get doctor's fee
        $doctorProfile = \App\Models\DoctorProfile::where('user_id', $request->doctor_id)->first();
        $fee = $doctorProfile ? $doctorProfile->fees : 500; // default 500 if not set

        // Razorpay API Credentials loaded securely from configuration
        $keyId = config('services.razorpay.key_id');
        $keySecret = config('services.razorpay.key_secret');

        // Create Order via HTTP Facade
        $amountInPaise = $fee * 100;
        $response = \Illuminate\Support\Facades\Http::withBasicAuth($keyId, $keySecret)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => $amountInPaise,
                'currency' => 'INR',
                'receipt' => 'rcpt_' . Auth::id() . '_' . time(),
            ]);

        $orderData = $response->json();
        
        if (!isset($orderData['id'])) {
            return response()->json(['error' => 'Failed to initiate payment gateway.'], 500);
        }

        $razorpayOrderId = $orderData['id'];

        $reportPath = null;
        if ($request->hasFile('medical_report')) {
            $reportPath = 'storage/' . $request->file('medical_report')->store('medical_reports', 'public');
        }

        $appointment = \App\Models\Appointment::create([
            'patient_id' => Auth::id(),
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->date,
            'appointment_time' => $request->time,
            'medical_report_path' => $reportPath,
            'status' => 'pending',
            'payment_status' => 'pending',
            'razorpay_order_id' => $razorpayOrderId
        ]);

        return response()->json([
            'success' => true,
            'razorpay_order_id' => $razorpayOrderId,
            'amount' => $amountInPaise,
            'key' => $keyId,
            'appointment_id' => $appointment->id,
            'doctor_name' => \App\Models\User::find($request->doctor_id)->name ?? 'Doctor'
        ]);
    }

    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
            'appointment_id' => 'required'
        ]);

        $keySecret = config('services.razorpay.key_secret');

        $attributes = $request->razorpay_order_id . '|' . $request->razorpay_payment_id;
        $expectedSignature = hash_hmac('sha256', $attributes, $keySecret);

        if ($expectedSignature === $request->razorpay_signature) {
            $appointment = \App\Models\Appointment::where('id', $request->appointment_id)
                ->where('patient_id', Auth::id())
                ->firstOrFail();

            $appointment->update([
                'payment_status' => 'paid',
                'status' => 'pending', // Do not auto-accept, let doctor decide
                'razorpay_payment_id' => $request->razorpay_payment_id
            ]);
            $appointment->load(['patient', 'doctor']);
            broadcast(new \App\Events\AppointmentBooked($appointment));
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'error' => 'Payment verification failed'], 400);
    }

    public function downloadPrescriptionPdf($id)
    {
        $appointment = \App\Models\Appointment::with('doctor.doctorProfile', 'patient.patientProfile')
            ->where('patient_id', Auth::id())
            ->whereNotNull('prescription')
            ->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('patient.prescription_pdf', compact('appointment'));
        
        return $pdf->download('Prescription_#' . $appointment->id . '_' . \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') . '.pdf');
    }

    public function updateAccount(Request $request)
    {
        $user = auth()->user();

        $rules = [];
        
        // If walk-in user, validate email update
        if (str_ends_with($user->email, '@walkin.local') && $request->filled('email') && $request->email !== $user->email) {
            $rules['email'] = 'required|email|unique:users,email';
        }

        if ($request->filled('password')) {
            $rules['password'] = 'required|min:8|confirmed';
        }

        $request->validate($rules);

        if (isset($rules['email'])) {
            $user->email = $request->email;
        }

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return back()->with('success', 'Account settings updated successfully!')->with('tab', 'profile');
    }
}
