<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ClinicCare+</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#3b82f6',
                        primaryDark: '#2563eb',
                        sidebar: '#0f172a',
                        sidebarHover: '#1e293b'
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800 h-screen flex overflow-hidden" 
      x-data="adminApp('{{ request('tab', 'overview') }}')"
      @admin-pusher-toast.window="showPusherToast($event.detail.message)">

    <!-- Pusher Toast Notification -->
    <div x-show="pusherToastVisible" class="fixed top-6 right-6 bg-white border-l-4 border-primary shadow-xl rounded-xl p-4 pr-12 z-[9999] transform transition-all duration-300" 
         x-transition:enter="translate-x-10 opacity-0" 
         x-transition:enter-end="translate-x-0 opacity-100"
         x-transition:leave="translate-x-10 opacity-0"
         style="display: none;">
        <div class="flex items-start">
            <div class="h-8 w-8 rounded-full bg-primary/10 flex items-center justify-center mr-3 mt-0.5">
                <i class="fa-solid fa-bell text-primary"></i>
            </div>
            <div>
                <h4 class="font-bold text-slate-800">Admin Notification</h4>
                <p class="text-sm text-slate-600 mt-1" x-text="pusherToastMsg"></p>
                <p class="text-xs text-primary mt-1 font-bold">Refreshing live stats...</p>
            </div>
        </div>
    </div>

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
                <p class="text-blue-400 text-xs text-center rounded-full bg-blue-900/50 mt-1 px-2 py-0.5 capitalize">{{ Auth::user()->role ?? 'Admin' }}</p>
            </div>
        </div>

        <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto">
            <button @click="currentTab = 'overview'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200"
                    :class="currentTab === 'overview' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-solid fa-chart-pie w-6 text-center mr-2"></i>
                <span class="font-medium">Dashboard Overview</span>
            </button>

            <button @click="currentTab = 'doctors'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200"
                    :class="currentTab === 'doctors' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-solid fa-user-doctor w-6 text-center mr-2"></i>
                <span class="font-medium">Manage Doctors</span>
            </button>
            
            <button @click="currentTab = 'patients'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200"
                    :class="currentTab === 'patients' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-solid fa-hospital-user w-6 text-center mr-2"></i>
                <span class="font-medium">Manage Patients</span>
            </button>

            <button @click="currentTab = 'appointments'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200"
                    :class="currentTab === 'appointments' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-regular fa-calendar-check w-6 text-center mr-2"></i>
                <span class="font-medium">All Appointments</span>
            </button>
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

    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-20 lg:hidden backdrop-blur-sm transition-opacity" x-transition style="display: none;"></div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-hidden relative">
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-10 flex-shrink-0 shadow-sm">
            <div class="flex items-center">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-500 hover:text-primary focus:outline-none mr-4">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
                <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight" x-text="getPageTitle()"></h2>
            </div>
            
            <div class="flex items-center gap-4">
                <p class="text-sm text-slate-500 font-medium hidden md:block">
                    <i class="fa-regular fa-clock mr-1"></i> {{ now()->format('d M, Y') }}
                </p>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">
            
            @if (session('success'))
                <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl text-sm font-medium border border-emerald-200 flex items-center shadow-sm mb-6">
                    <i class="fa-solid fa-check-circle mr-2 text-emerald-500 text-lg"></i> {{ session('success') }}
                </div>
            @endif

            @if (session('new_patient_credentials'))
                <div class="bg-amber-50 text-amber-700 p-5 rounded-xl border-2 border-amber-400 shadow-md mb-6 relative overflow-hidden">
                    <div class="absolute right-0 top-0 h-full w-24 bg-amber-400/20 transform -skew-x-12 translate-x-4"></div>
                    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h4 class="font-extrabold text-lg mb-1 flex items-center"><i class="fa-solid fa-key mr-2 text-amber-500"></i> New Patient Portal Account Created!</h4>
                            <p class="text-sm font-medium">Please provide these login credentials to the patient so they can access their digital prescriptions and records online.</p>
                        </div>
                        <div class="bg-white p-3 rounded-lg border border-amber-200 inline-block font-mono text-sm shadow-sm shrink-0">
                            <span class="text-slate-500">Login ID:</span> <strong class="text-slate-800">{{ session('new_patient_credentials')['username'] }}</strong><br>
                            <span class="text-slate-500">Password:</span> <strong class="text-slate-800">{{ session('new_patient_credentials')['password'] }}</strong>
                        </div>
                    </div>
                </div>
            @endif

            <!-- 1. OVERVIEW TAB -->
            <div x-show="currentTab === 'overview'" x-transition.opacity.duration.300ms style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Total Doctors -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center justify-between group hover:shadow-md transition-shadow relative overflow-hidden">
                        <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10">
                            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Total Doctors</p>
                            <h3 class="text-3xl font-extrabold text-slate-800">{{ $totalDoctors }}</h3>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-2xl relative z-10 shadow-inner">
                            <i class="fa-solid fa-user-doctor"></i>
                        </div>
                    </div>

                    <!-- Total Patients -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center justify-between group hover:shadow-md transition-shadow relative overflow-hidden">
                        <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10">
                            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Total Patients</p>
                            <h3 class="text-3xl font-extrabold text-slate-800">{{ $totalPatients }}</h3>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl relative z-10 shadow-inner">
                            <i class="fa-solid fa-hospital-user"></i>
                        </div>
                    </div>

                    <!-- Total Records -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center justify-between group hover:shadow-md transition-shadow relative overflow-hidden">
                        <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10" id="stat-records">
                            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Total Records</p>
                            <h3 class="text-3xl font-extrabold text-slate-800">{{ $totalAppointments }}</h3>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-2xl relative z-10 shadow-inner">
                            <i class="fa-solid fa-clipboard-list"></i>
                        </div>
                    </div>

                    <!-- Today's Revenue -->
                    <div class="bg-gradient-to-r from-emerald-500 to-teal-400 rounded-2xl p-6 shadow-md border border-emerald-400 flex items-center justify-between group hover:shadow-lg transition-shadow relative overflow-hidden text-white">
                        <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/10 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10" id="stat-today-revenue">
                            <p class="text-sm font-bold text-emerald-50 uppercase tracking-wider mb-1">Today's Revenue</p>
                            <h3 class="text-3xl font-extrabold text-white">₹{{ number_format($todayRevenue) }}</h3>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-white/20 text-white flex items-center justify-center text-2xl relative z-10 shadow-inner">
                            <i class="fa-solid fa-indian-rupee-sign"></i>
                        </div>
                    </div>

                    <!-- Total Revenue -->
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-500 rounded-2xl p-6 shadow-md border border-blue-500 flex items-center justify-between group hover:shadow-lg transition-shadow relative overflow-hidden text-white">
                        <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/10 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10" id="stat-total-revenue">
                            <p class="text-sm font-bold text-blue-100 uppercase tracking-wider mb-1">Total Revenue</p>
                            <h3 class="text-3xl font-extrabold text-white">₹{{ number_format($totalRevenue) }}</h3>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-white/20 text-white flex items-center justify-center text-2xl relative z-10 shadow-inner">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                    </div>

                    <!-- Today's Appointments -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center justify-between group hover:shadow-md transition-shadow relative overflow-hidden">
                        <div class="absolute -right-6 -top-6 w-24 h-24 bg-amber-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10" id="stat-today-appointments">
                            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Today's Visits</p>
                            <h3 class="text-3xl font-extrabold text-slate-800">{{ $todayAppointments }}</h3>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-2xl relative z-10 shadow-inner">
                            <i class="fa-solid fa-calendar-day"></i>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-slate-800"><i class="fa-solid fa-bolt text-amber-500 mr-2"></i>Recent Appointments Activity</h3>
                        <span class="text-xs font-semibold bg-white border border-slate-200 px-3 py-1 rounded-full text-slate-500 shadow-sm">Last 5 records</span>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider font-semibold border-b border-slate-100">
                                    <th class="px-6 py-4">Patient details</th>
                                    <th class="px-6 py-4">Assigned Doctor</th>
                                    <th class="px-6 py-4">Date & Time</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4">Payment</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm" id="recent-appointments-tbody">
                                @forelse($recentAppointments as $app)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-8 w-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs shrink-0">
                                                {{ substr($app->patient->name ?? 'P', 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800">{{ $app->patient->name }}</p>
                                                <p class="text-[10px] text-slate-500 mt-0.5">ID: #{{ $app->patient_id }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-slate-700">Dr. {{ $app->doctor->name ?? 'N/A' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($app->appointment_date)->format('d M, Y') }}</p>
                                        <p class="text-xs text-slate-500 mt-1">{{ $app->appointment_time }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($app->status === 'pending')
                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">Pending</span>
                                        @elseif($app->status === 'accepted')
                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200">Accepted</span>
                                        @elseif($app->status === 'completed')
                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Completed</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-red-50 text-red-600 border border-red-200">Cancelled</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($app->payment_status === 'paid')
                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-green-50 text-green-600 border border-green-200">Paid</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-slate-50 text-slate-500 border border-slate-200">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                        <p class="font-medium">No recent activity found.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 2. DOCTORS TAB -->
            <div x-show="currentTab === 'doctors'" x-transition.opacity.duration.300ms style="display: none;">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-slate-800"><i class="fa-solid fa-user-doctor text-primary mr-2"></i>Registered Doctors</h3>
                        <span class="text-xs font-semibold bg-white border border-slate-200 px-3 py-1 rounded-full text-slate-500 shadow-sm">Total: {{ $doctors->count() }}</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider font-semibold border-b border-slate-100">
                                    <th class="px-6 py-4">Profile</th>
                                    <th class="px-6 py-4">Contact</th>
                                    <th class="px-6 py-4">Specialization</th>
                                    <th class="px-6 py-4 text-center">System Access</th>
                                    <th class="px-6 py-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @forelse($doctors as $doctor)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full overflow-hidden shrink-0 border border-slate-200">
                                                @if($doctor->profile_image)
                                                    <img src="{{ asset($doctor->profile_image) }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center bg-blue-50 text-primary font-bold">
                                                        {{ substr($doctor->name, 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800">Dr. {{ $doctor->name }}</p>
                                                <p class="text-xs text-slate-500 mt-0.5">Joined: {{ $doctor->created_at->format('d M, Y') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <p><i class="fa-regular fa-envelope mr-1 text-slate-400"></i>{{ $doctor->email }}</p>
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-slate-700">
                                        {{ $doctor->doctorProfile->specialization ?? 'Not Set' }} <br>
                                        <span class="text-emerald-600 text-[10px]">₹{{ $doctor->doctorProfile->fees ?? '0' }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($doctor->is_approved)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Approved</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200">Blocked</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <form action="{{ route('admin.doctor.toggle-approve', $doctor->id) }}" method="POST">
                                            @csrf
                                            @if($doctor->is_approved)
                                                <button type="submit" onclick="return confirm('Block this doctor?')" class="bg-red-50 text-red-600 hover:bg-red-500 hover:text-white px-3 py-1.5 rounded-lg transition-colors font-medium text-xs border border-red-200">Block</button>
                                            @else
                                                <button type="submit" onclick="return confirm('Approve this doctor?')" class="bg-primary hover:bg-primaryDark text-white px-3 py-1.5 rounded-lg transition-colors font-medium text-xs shadow-sm">Approve</button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">No doctors registered yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 3. PATIENTS TAB -->
            <div x-show="currentTab === 'patients'" x-transition.opacity.duration.300ms style="display: none;">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-slate-800"><i class="fa-solid fa-hospital-user text-emerald-500 mr-2"></i>Registered Patients</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider font-semibold border-b border-slate-100">
                                    <th class="px-6 py-4">Patient Info</th>
                                    <th class="px-6 py-4">Contact Details</th>
                                    <th class="px-6 py-4">Health Profile</th>
                                    <th class="px-6 py-4 text-center">Total Visits</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @forelse($patients as $patient)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 border rounded-full overflow-hidden shrink-0 bg-emerald-50 flex justify-center items-center font-bold text-emerald-600">
                                                @if($patient->profile_image)
                                                    <img src="{{ asset($patient->profile_image) }}" class="w-full h-full object-cover">
                                                @else
                                                    {{ substr($patient->name, 0, 1) }}
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800">{{ $patient->name }}</p>
                                                <p class="text-[10px] text-slate-500 tracking-wider">ID: #{{ $patient->id }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <p><i class="fa-regular fa-envelope mr-1"></i> {{ $patient->email }}</p>
                                        <p class="text-xs"><i class="fa-solid fa-phone mr-1"></i> {{ $patient->mobile_no ?? 'N/A' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-2 py-1 bg-slate-100 text-xs rounded border border-slate-200">Age: <b>{{ $patient->age ?? 'N/A' }}</b></span>
                                        <span class="inline-block px-2 py-1 bg-red-50 text-red-600 text-xs rounded border border-red-100">Blood: <b>{{ $patient->patientProfile->blood_group ?? 'N/A' }}</b></span>
                                    </td>
                                     <td class="px-6 py-4 text-center">
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="inline-block bg-indigo-50 text-indigo-700 font-bold px-3 py-1 rounded-full">{{ $patient->total_visits ?? 0 }} Visits</span>
                                            <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">₹{{ number_format($patient->total_spent ?? 0) }} Spent</span>
                                        </div>
                                     </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">No patients registered.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 4. APPOINTMENTS TAB (WITH JS FILTERING) -->
            <div x-show="currentTab === 'appointments'" x-transition.opacity.duration.300ms style="display: none;">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="flex items-center">
                            <i class="fa-solid fa-calendar-check text-purple-600 text-xl mr-3"></i>
                            <h3 class="text-lg font-bold text-slate-800">Global Appointment Ledger</h3>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <button @click="openWalkinModal()" class="bg-[#0ea5e9] hover:bg-[#0284c7] text-white font-bold py-2 px-4 rounded-lg shadow-sm text-sm transition-colors flex items-center">
                                <i class="fa-solid fa-plus mr-2"></i> Quick Book
                            </button>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-slate-500">Filter Status:</span>
                                <select x-model="filterStatus" class="bg-white border border-slate-300 text-slate-700 text-sm rounded-lg focus:ring-primary outline-none block p-2 cursor-pointer shadow-sm">
                                    <option value="all">All Appointments</option>
                                    <option value="pending">Pending</option>
                                    <option value="accepted">Accepted</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto min-h-[400px]">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider font-semibold border-b border-slate-100">
                                    <th class="px-6 py-4">ID</th>
                                    <th class="px-6 py-4">Patient</th>
                                    <th class="px-6 py-4">Doctor</th>
                                    <th class="px-6 py-4">Schedule</th>
                                    <th class="px-6 py-4 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm" id="global-appointments-tbody">
                                @forelse($appointments as $app)
                                <tr class="hover:bg-slate-50 transition-colors" 
                                    x-show="filterStatus === 'all' || filterStatus === '{{ $app->status }}'" x-transition>
                                    <td class="px-6 py-4 font-bold text-slate-700">#{{ $app->id }}</td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-slate-800">{{ $app->patient->name ?? 'Deleted' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-slate-700">Dr. {{ $app->doctor->name ?? 'N/A' }}</p>
                                    </td>
                                    <td class="px-6 py-4 border-l border-slate-100">
                                        <p class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($app->appointment_date)->format('d M, Y') }}</p>
                                        <p class="text-xs text-slate-500 mt-1">{{ $app->appointment_time }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-center border-l border-slate-100">
                                        @if($app->status === 'pending')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">Pending</span>
                                        @elseif($app->status === 'accepted')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200">Accepted</span>
                                        @elseif($app->status === 'completed')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Completed</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200">Cancelled</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-500 font-medium">No appointments stored in the database yet.</td>
                                </tr>
                                @endforelse
                                
                                <!-- Dynamic Empty State when filtered -->
                                <tr x-show="!$el.parentNode.querySelector('tr[x-show]:not([style*=\'display: none\'])')" x-cloak style="display: none;">
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-500 font-medium">
                                        No appointments match the selected filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- Admin Walk-In Booking Modal -->
        <div x-show="walkinModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" x-transition.opacity style="display: none;">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="walkinModalOpen = false" x-transition.scale.origin.bottom>
                <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                    <h3 class="text-xl font-bold text-slate-800"><i class="fa-solid fa-bolt text-amber-500 mr-2"></i> Book Walk-In Appointment</h3>
                    <button @click="walkinModalOpen = false" class="text-slate-400 hover:text-red-500 bg-white shadow-sm rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
                
                <div class="p-8 overflow-y-auto flex-1">
                    <form id="walkinForm" method="POST" action="{{ route('admin.appointments.walkin') }}">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Patient Name -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Patient Name *</label>
                                <input type="text" name="patient_name" value="{{ old('patient_name') }}" required class="w-full px-4 py-3 border border-slate-200 rounded-xl outline-none focus:border-primary bg-slate-50 focus:bg-white" placeholder="Full Name">
                            </div>
                            <!-- Mobile -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Mobile Number *</label>
                                <input type="text" name="mobile_no" value="{{ old('mobile_no') }}" required class="w-full px-4 py-3 border border-slate-200 rounded-xl outline-none focus:border-primary bg-slate-50 focus:bg-white" placeholder="10-digit number">
                                <p class="text-[10px] text-slate-400 mt-1">If patient exists, this links to their account.</p>
                            </div>
                        </div>

                        <!-- Doctor Selection -->
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Select Doctor *</label>
                            <select name="doctor_id" x-model="selectedDoctorId" @change="generateSlots()" required class="w-full px-4 py-3 border border-slate-200 rounded-xl outline-none focus:border-primary bg-slate-50 focus:bg-white cursor-pointer">
                                <option value="">-- Choose a Doctor --</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}">Dr. {{ $doc->name }} ({{ $doc->doctorProfile->specialization ?? 'General' }}) - ₹{{ $doc->doctorProfile->fees ?? 0 }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date Selection -->
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Select Date *</label>
                            <input type="date" name="date" x-model="selectedDate" :min="todayDate()" @change="generateSlots()" required class="w-full px-4 py-3 border border-slate-200 rounded-xl outline-none focus:border-primary bg-slate-50 focus:bg-white cursor-pointer">
                        </div>

                        <!-- Time Slots Grid -->
                        <div x-show="selectedDate && selectedDoctorId" class="mb-6 border border-slate-100 rounded-xl p-4 bg-slate-50">
                            <label class="block text-sm font-bold text-slate-700 mb-3">Available Time Slots *</label>
                            <input type="hidden" name="time" x-model="selectedSlot" required>
                            
                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                                <template x-for="slot in availableSlots" :key="slot.time">
                                    <button type="button"
                                        @click="if(!slot.booked) selectedSlot = slot.time"
                                        :disabled="slot.booked"
                                        class="py-2.5 rounded-xl text-sm font-medium transition-all"
                                        :class="
                                            slot.booked ? 'bg-red-50/50 border border-red-100 text-red-300 cursor-not-allowed opacity-60' : 
                                            selectedSlot === slot.time ? 'bg-primary border border-primary text-white shadow-md' : 
                                            'bg-white border border-slate-200 text-slate-700 hover:border-primary/50 hover:bg-emerald-50'
                                        "
                                        x-text="slot.time">
                                    </button>
                                </template>
                            </div>
                            <div x-show="availableSlots.length > 0 && !selectedSlot" class="text-xs text-red-500 mt-2">Please select a time slot.</div>
                            <div x-show="isFetchingSlots" class="text-xs text-blue-500 mt-2"><i class="fa-solid fa-spinner fa-spin mr-1"></i> Checking slots...</div>
                        </div>

                        <!-- Submit Button inside form -->
                        <div class="flex justify-end gap-3 mt-8">
                            <button type="button" @click="walkinModalOpen = false" class="px-6 py-2.5 rounded-xl font-semibold text-slate-600 hover:bg-slate-200 transition-colors">Cancel</button>
                            <button type="submit" 
                                class="px-8 py-2.5 rounded-xl font-bold text-white transition-all shadow-md active:scale-95 bg-primary hover:bg-primaryDark disabled:opacity-50 disabled:cursor-not-allowed"
                                :disabled="!selectedDate || !selectedDoctorId || !selectedSlot">
                                Confirm Walk-In
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        function adminApp(initialTab) {
            return {
                sidebarOpen: false,
                currentTab: initialTab || 'overview',
                filterStatus: 'all',
                
                // Toast State
                pusherToastVisible: false,
                pusherToastMsg: '',
                showPusherToast(msg) {
                    this.pusherToastMsg = msg;
                    this.pusherToastVisible = true;
                    setTimeout(() => { 
                        this.pusherToastVisible = false; 
                    }, 4000);
                },

                // Walk-in booking state
                walkinModalOpen: false,
                selectedDoctorId: '',
                selectedDate: '',
                selectedSlot: null,
                availableSlots: [],
                isFetchingSlots: false,
                
                getPageTitle() {
                    if(this.currentTab === 'overview') return 'Dashboard Overview';
                    if(this.currentTab === 'doctors') return 'Manage Doctors';
                    if(this.currentTab === 'patients') return 'Manage Patients';
                    if(this.currentTab === 'appointments') return 'Global Appointments';
                    return 'Admin Dashboard';
                },

                openWalkinModal() {
                    this.walkinModalOpen = true;
                    this.selectedDoctorId = '';
                    this.selectedDate = this.todayDate();
                    this.selectedSlot = null;
                    this.availableSlots = [];
                },

                todayDate() {
                    return new Date().toISOString().split('T')[0];
                },

                async generateSlots() {
                    this.selectedSlot = null;
                    
                    if(!this.selectedDate || !this.selectedDoctorId) {
                        this.availableSlots = [];
                        return;
                    }

                    const times = [
                        "10:00 AM", "10:30 AM", "11:00 AM", "11:30 AM", 
                        "12:00 PM", "12:30 PM", "01:00 PM", "01:30 PM", 
                        "02:00 PM", "02:30 PM", "03:00 PM", "03:30 PM", 
                        "04:00 PM", "04:30 PM", "05:00 PM"
                    ];

                    try {
                        this.isFetchingSlots = true;
                        let response = await fetch(`{{ route('admin.api.doctor-slots') }}?doctor_id=${this.selectedDoctorId}&date=${this.selectedDate}`);
                        let bookedSlots = await response.json();
                        
                        const now = new Date();
                        const isToday = this.selectedDate === this.todayDate();
                        
                        this.availableSlots = times.map(timeStr => {
                            let booked = bookedSlots.includes(timeStr);
                            
                            // Smart Validation: Disable past slots if checking today's schedule
                            if (isToday && !booked) {
                                let timeParts = timeStr.match(/(\d+):(\d+)\s(AM|PM)/);
                                if (timeParts) {
                                    let hours = parseInt(timeParts[1], 10);
                                    let minutes = parseInt(timeParts[2], 10);
                                    let modifier = timeParts[3];
                                    
                                    if (modifier === 'PM' && hours < 12) hours += 12;
                                    if (modifier === 'AM' && hours === 12) hours = 0;
                                    
                                    let slotTime = new Date();
                                    slotTime.setHours(hours, minutes, 0, 0);
                                    
                                    if (slotTime < now) {
                                        booked = true;
                                    }
                                }
                            }
                            
                            return { time: timeStr, booked: booked };
                        });
                        this.isFetchingSlots = false;
                    } catch(e) {
                        console.error('Error fetching slots:', e);
                        this.isFetchingSlots = false;
                    }
                }
            }
        }
    </script>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
    <script>
        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: '{{ env("PUSHER_APP_KEY") }}',
            cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
            forceTLS: true
        });

        window.Echo.channel('admin-channel')
            .listen('.AppointmentBooked', (e) => {
                handleAdminRealtimeEvent('New Appointment Booked', e);
            })
            .listen('.AppointmentStatusUpdated', (e) => {
                let msg = 'Appointment status changed';
                if(e.appointment && e.appointment.status) {
                    msg = `Appointment marked as ${e.appointment.status}`;
                }
                handleAdminRealtimeEvent(msg, e);
            });

        function handleAdminRealtimeEvent(toastMessage, eventData) {
            console.log("Admin Dashboard Event Received:", eventData);
            
            // Audio alert
            try {
                const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
                audio.play().catch(e => console.log(e));
            } catch (err) {}

            // Show Toast
            window.dispatchEvent(
                new CustomEvent('admin-pusher-toast', { detail: { message: toastMessage } })
            );

            // Fetch latest DOM asynchronously to update stats and tables silently
            setTimeout(async () => {
                try {
                    const url = window.location.href.split('?')[0] + '?t=' + new Date().getTime();
                    const response = await fetch(url, { 
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }, 
                        cache: 'no-store',
                        credentials: 'same-origin'
                    });
                    const html = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    // Replace elements by ID
                    const elementsToUpdate = [
                        'stat-records', 
                        'stat-today-revenue', 
                        'stat-total-revenue', 
                        'stat-today-appointments',
                        'recent-appointments-tbody',
                        'global-appointments-tbody'
                    ];

                    elementsToUpdate.forEach(id => {
                        const newEl = doc.getElementById(id);
                        const oldEl = document.getElementById(id);
                        if (newEl && oldEl) {
                            oldEl.innerHTML = newEl.innerHTML;
                        }
                    });
                } catch (error) {
                    console.error("Failed to update admin dashboard:", error);
                }
            }, 500); // slight delay to let backend finish writing if needed
        }
    </script>
</body>
</html>