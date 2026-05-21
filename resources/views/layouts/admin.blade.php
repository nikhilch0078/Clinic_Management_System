<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - ClinicCare+</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#3b82f6', // Blue 500
                        primaryDark: '#2563eb', // Blue 600
                        sidebar: '#0f172a', // Slate 900
                        sidebarHover: '#1e293b' // Slate 800
                    }
                }
            }
        }
    </script>
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800 h-screen flex overflow-hidden" x-data="{ sidebarOpen: false }">

    <!-- Sidebar -->
    <aside class="bg-sidebar w-72 flex-shrink-0 h-full flex flex-col transition-transform duration-300 z-30 absolute lg:relative transform lg:translate-x-0 shadow-xl"
           :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
        
        <div class="h-20 flex items-center px-8 bg-slate-950 border-b border-slate-800 shadow-sm">
            <i class="fa-solid fa-truck-medical text-3xl text-blue-500 mr-3"></i>
            <span class="text-2xl font-bold text-white tracking-tight">ClinicCare+</span>
        </div>

        <div class="px-8 py-6 border-b border-slate-800 flex items-center gap-4">
            @if(Auth::check() && Auth::user()->profile_image)
                <img src="{{ asset(Auth::user()->profile_image) }}" class="h-12 w-12 rounded-full object-cover shadow-lg border-2 border-blue-300" alt="Admin Image">
            @else
                <div class="h-12 w-12 rounded-full bg-gradient-to-tr from-blue-500 to-cyan-400 flex items-center justify-center text-white text-xl font-bold shadow-lg border-2 border-blue-300">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
            @endif
            <div>
                <p class="text-white font-semibold text-sm">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                <p class="text-blue-400 text-xs text-center rounded-full bg-blue-900/50 mt-1 px-2 py-0.5 capitalize">{{ Auth::user()->role ?? 'Admin' }} Mode</p>
            </div>
        </div>

        <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" 
               class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white' }}">
                <i class="fa-solid fa-chart-pie w-6 text-center mr-2"></i>
                <span class="font-medium">Dashboard Overview</span>
            </a>

            <a href="{{ route('admin.doctors') }}" 
               class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.doctors') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white' }}">
                <i class="fa-solid fa-user-doctor w-6 text-center mr-2"></i>
                <span class="font-medium">Manage Doctors</span>
            </a>
            
            <a href="{{ route('admin.patients') }}" 
               class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.patients') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white' }}">
                <i class="fa-solid fa-hospital-user w-6 text-center mr-2"></i>
                <span class="font-medium">Manage Patients</span>
            </a>

            <a href="{{ route('admin.appointments') }}" 
               class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.appointments') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white' }}">
                <i class="fa-regular fa-calendar-check w-6 text-center mr-2"></i>
                <span class="font-medium">All Appointments</span>
            </a>
        </nav>

        <div class="px-4 py-6 border-t border-slate-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all duration-200">
                    <i class="fa-solid fa-arrow-right-from-bracket w-6 text-center mr-2"></i>
                    <span class="font-medium">Secure Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-20 lg:hidden backdrop-blur-sm transition-opacity" x-transition></div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-hidden relative">
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-10 flex-shrink-0 shadow-sm">
            <div class="flex items-center">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-500 hover:text-primary focus:outline-none mr-4">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
                <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">@yield('title')</h2>
            </div>
            
            <div class="flex items-center gap-4">
                <p class="text-sm text-slate-500 font-medium hidden md:block">
                    <i class="fa-regular fa-clock mr-1"></i> {{ now()->format('d M, Y') }}
                </p>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">
            @yield('content')
        </div>
    </main>
</body>
</html>
