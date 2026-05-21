<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ClinicCare+</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#0ea5e9',
                        primaryDark: '#0284c7',
                    }
                }
            }
        }
    </script>
</head>
<body class="flex h-screen bg-slate-50 antialiased font-sans">
    
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-12 bg-white overflow-y-auto">
        <div class="w-full max-w-md space-y-6">
            <div class="lg:hidden flex items-center justify-center space-x-3 mb-4">
                <i class="fa-solid fa-truck-medical text-4xl text-primary"></i>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">ClinicCare+</h1>
            </div>
            
            <div class="mb-4 pt-4">
                <h3 class="text-3xl font-bold text-slate-900 mb-2">Join Us</h3>
                <p class="text-slate-500 text-md">Fill in your details to create a new account.</p>
            </div>

<form method="POST" action="{{ route('register') }}" class="space-y-5">
    @csrf
    
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Full Name</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-regular fa-user text-slate-400"></i>
            </div>
            <input type="text" name="name" value="{{ old('name') }}" required class="block w-full pl-11 pr-4 py-3 border border-slate-200 rounded-xl text-md focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-slate-50 focus:bg-white shadow-sm" placeholder="Dr. John Doe">
        </div>
        @error('name') <p class="mt-1.5 text-sm text-red-500 font-medium">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Email Address</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-regular fa-envelope text-slate-400"></i>
            </div>
            <input type="email" name="email" value="{{ old('email') }}" required class="block w-full pl-11 pr-4 py-3 border border-slate-200 rounded-xl text-md focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-slate-50 focus:bg-white shadow-sm" placeholder="doctor@clinic.com">
        </div>
        @error('email') <p class="mt-1.5 text-sm text-red-500 font-medium">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Register As</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-user-tag text-slate-400"></i>
            </div>
            <select name="role" id="role_select" onchange="toggleFields()" required class="block w-full pl-11 pr-10 py-3 border border-slate-200 rounded-xl text-md focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-slate-50 focus:bg-white shadow-sm appearance-none cursor-pointer">
                <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select your role...</option>
                <option value="patient" {{ old('role') == 'patient' ? 'selected' : '' }}>Patient</option>
                <option value="doctor" {{ old('role') == 'doctor' ? 'selected' : '' }}>Doctor</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Setup)</option>
            </select>
        </div>
    </div>

    <div id="patient_fields" class="{{ old('role') == 'patient' ? '' : 'hidden' }} space-y-5 border-l-4 border-primary pl-4 py-2 bg-blue-50/30 rounded-r-xl">
        <p class="text-xs font-bold text-primary uppercase tracking-wider">Patient Information</p>
        
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Mobile Number *</label>
            <input type="text" name="mobile_no" value="{{ old('mobile_no') }}" class="block w-full px-4 py-3 border border-slate-200 rounded-xl text-md bg-slate-50 focus:bg-white" placeholder="9876543210">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Gender *</label>
                <select name="gender" class="block w-full px-4 py-3 border border-slate-200 rounded-xl text-md bg-slate-50">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Date of Birth *</label>
                <input type="date" name="dob" value="{{ old('dob') }}" class="block w-full px-4 py-3 border border-slate-200 rounded-xl text-md bg-slate-50">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">City/Address (Optional)</label>
            <input type="text" name="address" value="{{ old('address') }}" class="block w-full px-4 py-3 border border-slate-200 rounded-xl text-md bg-slate-50" placeholder="Mumbai, Maharashtra">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Aadhar Number (Optional)</label>
            <input type="text" name="aadhar_no" value="{{ old('aadhar_no') }}" class="block w-full px-4 py-3 border border-slate-200 rounded-xl text-md bg-slate-50" placeholder="1234 5678 9012">
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
        <input type="password" name="password" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl text-md bg-slate-50" placeholder="••••••••">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Confirm Password</label>
        <input type="password" name="password_confirmation" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl text-md bg-slate-50" placeholder="••••••••">
    </div>

    <button type="submit" class="w-full py-3.5 rounded-xl shadow-lg text-md font-bold text-white bg-primary hover:bg-primaryDark transition-all">
        Register Now <i class="fas fa-user-plus ml-2"></i>
    </button>
</form>

            <p class="text-center text-sm text-slate-600 mt-8 pb-4">
                Already a member? 
                <a href="{{ route('login') }}" class="font-bold text-primary hover:text-primaryDark hover:underline transition-colors">Login now</a>
            </p>
        </div>
    </div>

    <div class="hidden lg:flex w-1/2 relative bg-slate-900 overflow-hidden order-last shadow-[-20px_0_30px_-15px_rgba(0,0,0,0.3)] z-10">
        <div class="absolute inset-0 bg-gradient-to-l from-cyan-600/50 to-blue-900/80 z-10 mix-blend-multiply"></div>
        <img src="{{ asset('images/professional_doctor_hero.png') }}" class="absolute inset-0 w-full h-full object-cover z-0 filter brightness-90" alt="Medical Professionals" style="transform: scaleX(-1);">
        <div class="relative z-20 flex flex-col justify-end p-16 h-full text-white w-full items-end text-right">
            <div class="mb-6 flex items-center space-x-3 justify-end">
                <h1 class="text-3xl font-extrabold tracking-tight">ClinicCare+</h1>
                <i class="fa-solid fa-truck-medical text-4xl text-cyan-400"></i>
            </div>
            <h2 class="text-5xl font-bold mb-6 leading-tight drop-shadow-md">Empowering Your <br>Medical Journey</h2>
            <p class="text-xl text-slate-100 font-light max-w-lg mb-8 drop-shadow">Join the platform that connects healthcare professionals with patients seamlessly and effectively.</p>
        </div>
    </div>

</body>
<script>
    function toggleFields() {
        const role = document.getElementById('role_select').value;
        const patientFields = document.getElementById('patient_fields');
        
        if (role === 'patient') {
            patientFields.classList.remove('hidden');
        } else {
            patientFields.classList.add('hidden');
        }
    }
</script>
</html>