<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Register Form dikhane ke liye
    public function showRegister() {
        return view('auth.register');
    }

    // 2. Naya User (Doctor/Patient/Admin) register karne ke liye
    public function register(Request $request) {
        // Validation Rules
        $rules = [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required'
        ];

        // Agar role 'patient' hai, toh extra fields mandatory karo
        if ($request->role == 'patient') {
            $rules['mobile_no'] = 'required|digits:10';
            $rules['gender'] = 'required';
            $rules['dob'] = 'required|date';
            // Optional fields (no extra rules needed, but you can add 'nullable')
            $rules['address'] = 'nullable';
            $rules['aadhar_no'] = 'nullable';
        }

        $request->validate($rules);

        // User Create Logic
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 1, // By default active
            // Naye fields yahan add kiye gaye hain
            'mobile_no' => $request->mobile_no,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'address' => $request->address,
            'aadhar_no' => $request->aadhar_no,
        ]);

        return redirect('/login')->with('success', 'Registration Successful! Ab Login karein.');
    }

    // 3. Login Form dikhane ke liye
    public function showLogin() {
        return view('auth.login');
    }

    // 4. Login karne ka logic (Role-based redirect)
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();

            if($user->role == 'admin') {
                return redirect('/admin/dashboard');
            } elseif($user->role == 'doctor') {
                return redirect('/doctor/dashboard');
            } else {
                return redirect('/patient/dashboard');
            }
        }

        return back()->withErrors(['email' => 'Email ya Password galat hai!']);
    }

    // 5. Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}