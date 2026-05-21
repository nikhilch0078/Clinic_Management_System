<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ClinicCare+</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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
    <div class="hidden lg:flex w-1/2 relative bg-slate-900 overflow-hidden shadow-2xl z-10">
        <div class="absolute inset-0 bg-gradient-to-r from-cyan-600/50 to-blue-900/80 z-10 mix-blend-multiply"></div>
        <img src="{{ asset('images/medical_login_hero.png') }}"
            class="absolute inset-0 w-full h-full object-cover z-0 filter brightness-90" alt="Medical Professionals">
        <div class="relative z-20 flex flex-col justify-end p-16 h-full text-white">
            <div class="mb-6 flex items-center space-x-3">
                <i class="fa-solid fa-truck-medical text-4xl text-cyan-400"></i>
                <h1 class="text-3xl font-extrabold tracking-tight">ClinicCare+</h1>
            </div>
            <h2 class="text-5xl font-bold mb-6 leading-tight drop-shadow-md">Advancing Healthcare <br>Together</h2>
            <p class="text-xl text-slate-100 font-light max-w-lg mb-8 drop-shadow">Access your clinic dashboard to
                manage appointments, patients, and staff efficiently in a secure environment.</p>
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-24 bg-white overflow-y-auto">
        <div class="w-full max-w-md space-y-8">
            <div class="lg:hidden flex items-center justify-center space-x-3 mb-8">
                <i class="fa-solid fa-truck-medical text-4xl text-primary"></i>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">ClinicCare+</h1>
            </div>

            <div>
                <h3 class="text-3xl font-bold text-slate-900 mb-2">Welcome Back</h3>
                <p class="text-slate-500 text-md">Please enter your details to sign in.</p>
            </div>

            @if (session('status'))
                <div
                    class="bg-emerald-50 text-emerald-600 p-4 rounded-xl text-sm font-medium border border-emerald-100 flex items-center shadow-sm">
                    <i class="fa-solid fa-check-circle mr-2 text-emerald-500 text-lg"></i> {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6 mt-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-regular fa-envelope text-slate-400"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            autocomplete="username"
                            class="block w-full pl-11 pr-4 py-3.5 border border-slate-200 rounded-xl text-md focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-slate-50 focus:bg-white shadow-sm"
                            placeholder="doctor@clinic.com">
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-500 font-medium"><i
                                class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-slate-400"></i>
                        </div>
                        <input type="password" name="password" required autocomplete="current-password"
                            class="block w-full pl-11 pr-4 py-3.5 border border-slate-200 rounded-xl text-md focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-slate-50 focus:bg-white shadow-sm"
                            placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-500 font-medium"><i
                                class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between mt-2 pt-2">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="h-4 w-4 text-primary focus:ring-primary border-slate-300 rounded cursor-pointer">
                        <label for="remember" class="ml-2 block text-sm text-slate-600 cursor-pointer">Remember
                            me</label>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm font-medium text-primary hover:text-primaryDark hover:underline transition-colors">Forgot
                            password?</a>
                    @endif
                </div>

                <button type="submit"
                    class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-lg shadow-primary/30 mt-8 text-md font-bold text-white bg-primary hover:bg-primaryDark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary active:scale-[0.98] transition-all flex items-center gap-2">
                    Sign In <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <p class="text-center text-sm text-slate-600 mt-10">
                Don't have an account?
                <a href="{{ route('register') }}"
                    class="font-bold text-primary hover:text-primaryDark hover:underline transition-colors">Create an
                    account</a>
            </p>
        </div>
    </div>
</body>
</html>