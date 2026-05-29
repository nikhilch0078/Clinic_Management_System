<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Appointment;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $totalDoctors = User::where('role', 'doctor')->count();
        $totalPatients = User::where('role', 'patient')->count();
        $totalAppointments = Appointment::count();
        $todayAppointments = Appointment::whereDate('appointment_date', now()->format('Y-m-d'))->count();

        // Calculate Revenues
        $totalRevenue = Appointment::whereIn('appointments.status', ['accepted', 'completed', 'prescription_shared'])
            ->leftJoin('doctor_profiles', 'appointments.doctor_id', '=', 'doctor_profiles.user_id')
            ->sum('doctor_profiles.fees') ?? 0;

        $todayRevenue = Appointment::whereIn('appointments.status', ['accepted', 'completed', 'prescription_shared'])
            ->whereDate('appointments.appointment_date', now()->format('Y-m-d'))
            ->leftJoin('doctor_profiles', 'appointments.doctor_id', '=', 'doctor_profiles.user_id')
            ->sum('doctor_profiles.fees') ?? 0;

        // Recent alerts/activity: Get last 5 appointments
        $recentAppointments = Appointment::with(['patient', 'doctor'])->orderBy('id', 'desc')->take(5)->get();

        // Doctors Data
        $doctors = User::where('role', 'doctor')->with('doctorProfile')->get();
        
        // Patients Data
        $patientStats = Appointment::whereIn('appointments.status', ['accepted', 'completed', 'prescription_shared'])
            ->leftJoin('doctor_profiles', 'appointments.doctor_id', '=', 'doctor_profiles.user_id')
            ->select('appointments.patient_id')
            ->selectRaw('COUNT(appointments.id) as total_visits')
            ->selectRaw('SUM(COALESCE(doctor_profiles.fees, 0)) as total_spent')
            ->groupBy('appointments.patient_id')
            ->get()
            ->keyBy('patient_id');

        $patients = User::where('role', 'patient')->with('patientProfile')->get();
        foreach($patients as $patient) {
            $stats = $patientStats->get($patient->id);
            $patient->total_visits = $stats ? $stats->total_visits : 0;
            $patient->total_spent = $stats ? $stats->total_spent : 0;
        }

        // All Appointments Data
        $appointments = Appointment::with(['patient', 'doctor'])->orderBy('appointment_date', 'desc')->get();

        return view('admin.dashboard', compact(
            'totalDoctors', 
            'totalPatients', 
            'totalAppointments', 
            'todayAppointments',
            'totalRevenue',
            'todayRevenue',
            'recentAppointments',
            'doctors',
            'patients',
            'appointments'
        ));
    }

    public function toggleDoctorApproval(Request $request, $id)
    {
        $doctor = User::where('role', 'doctor')->findOrFail($id);
        $doctor->is_approved = !$doctor->is_approved;
        $doctor->save();

        $status = $doctor->is_approved ? 'approved' : 'blocked';
        return redirect()->route('admin.dashboard', ['tab' => 'doctors'])->with('success', "Doctor has been successfully {$status}!");
    }

    public function getDoctorSlots(Request $request) 
    {
        $bookedSlots = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->date)
            ->where('status', '!=', 'cancelled')
            ->pluck('appointment_time')
            ->toArray();
        
        return response()->json($bookedSlots);
    }

    public function bookWalkInAppointment(Request $request)
    {
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'mobile_no' => 'required|string|max:15',
            'doctor_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'time' => 'required',
        ]);

        $doctor = User::where('id', $request->doctor_id)->where('role', 'doctor')->firstOrFail();

        // Check if slot is already booked
        $exists = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->date)
            ->where('appointment_time', $request->time)
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($exists) {
            return back()->with('error', 'The selected slot is already booked. Please choose another time.');
        }

        // Find or create patient
        $patient = User::where('role', 'patient')
            ->where(function($q) use ($request) {
                $q->where('mobile_no', $request->mobile_no)
                  ->orWhere('email', $request->mobile_no . '@walkin.local');
            })->first();

        if (!$patient) {
            $password = 'password123';
            // Create a new patient
            $patient = User::create([
                'name' => $request->patient_name,
                'email' => $request->mobile_no . '@walkin.local', // Dummy email required by unique constraint
                'password' => bcrypt($password), // Default password
                'role' => 'patient',
                'mobile_no' => $request->mobile_no,
            ]);
            
            // Create empty profile
            \App\Models\PatientProfile::create([
                'user_id' => $patient->id
            ]);

            $isNewPatient = true;
            $newCredentials = [
                'username' => $request->mobile_no . '@walkin.local',
                'password' => $password
            ];
        } else {
            $isNewPatient = false;
        }

        // Create appointment
        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => $request->date,
            'appointment_time' => $request->time,
            'status' => 'pending' // Or 'accepted' directly since admin booked it? Let's leave it pending for doctor to accept. OR accepted. Quick book implies accepted. I will make it 'accepted'.
        ]);

        $appointment->load(['patient', 'doctor']);
        broadcast(new \App\Events\AppointmentBooked($appointment));

        if ($isNewPatient) {
            return redirect()->route('admin.dashboard', ['tab' => 'appointments'])
                ->with('success', 'Walk-In Appointment successfully booked!')
                ->with('new_patient_credentials', $newCredentials);
        }

        return redirect()->route('admin.dashboard', ['tab' => 'appointments'])->with('success', 'Walk-In Appointment successfully booked!');
    }
}
