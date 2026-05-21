<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - ClinicCare+</title>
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
                        primary: '#0ea5e9',
                        primaryDark: '#0284c7',
                        sidebar: '#0f172a',
                        sidebarHover: '#1e293b'
                    }
                }
            }
        }
    </script>
    <!-- Alpine JS for smooth tabs -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body @show-pusher-toast.window="showPusherToast($event.detail)" class="bg-slate-50 font-sans antialiased text-slate-800 h-screen flex overflow-hidden" x-data="{ 
    currentTab: 'dashboard', 
    sidebarOpen: false,
    prescriptionModalOpen: false,
    activeAppId: null,
    activePatientName: '',
    prescriptionText: '',
    doctorNotesText: '',
    rejectModalOpen: false,
    rejectAppId: null,
    rejectReason: 'Not available',
    rejectReason: 'Not available',
    pusherToastMsg: '',
    pusherToastVisible: false,
    showPusherToast(msg) {
        this.pusherToastMsg = msg;
        this.pusherToastVisible = true;
        setTimeout(() => { 
            this.pusherToastVisible = false; 
        }, 4000);
    },
    openPrescriptionModal(id, name, rx, notes) {
        this.activeAppId = id;
        this.activePatientName = name;
        this.prescriptionText = rx || '';
        this.doctorNotesText = notes || '';
        this.prescriptionModalOpen = true;
    },
    openRejectModal(id) {
        this.rejectAppId = id;
        this.rejectReason = 'Not available';
        this.rejectModalOpen = true;
    },
    async updateStatus(id, status, event, reason = '') {
        if(event) event.preventDefault();
        try {
            let formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('status', status);
            if(reason) formData.append('rejection_reason', reason);

            let url = `{{ url('/doctor/appointments') }}/${id}/status`;
            
            let response = await fetch(url, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            });

            if (response.ok) {
                if (status === 'cancelled') this.rejectModalOpen = false;
                
                // Refresh dashboard table and stats locally
                const dashUrl = window.location.href.split('?')[0] + '?t=' + new Date().getTime();
                const dashResponse = await fetch(dashUrl, { 
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }, 
                    cache: 'no-store'
                });
                const dashHtml = await dashResponse.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(dashHtml, 'text/html');
                
                const parts = ['appointments-tbody', 'recent-appointments-list', 'dashboard-stats'];
                parts.forEach(partId => {
                    const newPart = doc.getElementById(partId);
                    if (newPart && document.getElementById(partId)) {
                        document.getElementById(partId).innerHTML = newPart.innerHTML;
                    }
                });

                window.dispatchEvent(
                    new CustomEvent('show-pusher-toast', { detail: `Appointment marked as ${status}` })
                );
            } else {
                alert('Failed to update status.');
            }
        } catch (error) {
            console.error('Update failed:', error);
            alert('An error occurred.');
        }
    }
}">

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
                <h4 class="font-bold text-slate-800">New Notification</h4>
                <p class="text-sm text-slate-600 mt-1" x-text="pusherToastMsg"></p>
                <p class="text-xs text-primary mt-1 font-bold">Refreshing data...</p>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <aside class="bg-sidebar w-72 flex-shrink-0 h-full flex flex-col transition-transform duration-300 z-20 absolute lg:relative transform lg:translate-x-0"
           :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
        <!-- Sidebar Header -->
        <div class="h-20 flex items-center px-8 bg-slate-900 border-b border-slate-800">
            <i class="fa-solid fa-truck-medical text-3xl text-primary mr-3"></i>
            <span class="text-2xl font-bold text-white tracking-tight">ClinicCare+</span>
        </div>

        <!-- User Info Component -->
        <div class="px-8 py-6 border-b border-slate-800 flex items-center gap-4">
            @if(Auth::user()->profile_image)
                <img src="{{ asset(Auth::user()->profile_image) }}" class="h-12 w-12 rounded-full object-cover shadow-lg border-2 border-emerald-200" alt="Profile Image">
            @else
                <div class="h-12 w-12 rounded-full bg-gradient-to-tr from-primary to-cyan-300 flex items-center justify-center text-white text-xl font-bold shadow-lg">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            @endif
            <div>
                <p class="text-white font-semibold text-sm">Dr. {{ Auth::user()->name }}</p>
                <p class="text-slate-400 text-xs">{{ $profile->specialization ?? 'Specialization Not Set' }}</p>
            </div>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <button @click="currentTab = 'dashboard'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200"
                    :class="currentTab === 'dashboard' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-solid fa-house w-6 text-center mr-2"></i>
                <span class="font-medium">Dashboard</span>
            </button>

            <button @click="currentTab = 'appointments'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200"
                    :class="currentTab === 'appointments' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-regular fa-calendar-check w-6 text-center mr-2"></i>
                <span class="font-medium">My Appointments</span>
            </button>

            <button @click="currentTab = 'schedule'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200"
                    :class="currentTab === 'schedule' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-regular fa-clock w-6 text-center mr-2"></i>
                <span class="font-medium">Work Schedule</span>
            </button>

            <button @click="currentTab = 'patients'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200"
                    :class="currentTab === 'patients' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-solid fa-users w-6 text-center mr-2"></i>
                <span class="font-medium">My Patients</span>
            </button>

            <button @click="currentTab = 'settings'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 mt-8"
                    :class="currentTab === 'settings' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-300 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-solid fa-gear w-6 text-center mr-2"></i>
                <span class="font-medium">Profile Settings</span>
            </button>
        </nav>

        <!-- Logout out -->
        <div class="px-4 py-6 border-t border-slate-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all duration-200">
                    <i class="fa-solid fa-arrow-right-from-bracket w-6 text-center mr-2"></i>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Overlay for mobile sidebar -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-10 lg:hidden backdrop-blur-sm transition-opacity" x-transition></div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-hidden bg-slate-50/50">
        <!-- Top Header -->
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-0">
            <div class="flex items-center">
                <!-- Mobile menu button -->
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-500 hover:text-slate-700 focus:outline-none mr-4">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight" x-text="
                    currentTab === 'dashboard' ? 'Overview' : 
                    currentTab === 'appointments' ? 'Appointments Management' : 
                    currentTab === 'schedule' ? 'Work Schedule' : 
                    currentTab === 'patients' ? 'Patient History' : 'Profile Settings'
                "></h2>
            </div>
            
            <div class="flex items-center gap-4">
                <button class="relative p-2 text-slate-400 hover:text-primary transition-colors">
                    <i class="fa-regular fa-bell text-xl"></i>
                    <span class="absolute top-1 right-2 w-2.5 h-2.5 bg-red-500 rounded-full border border-white"></span>
                </button>
            </div>
        </header>

        <!-- Scrollable Content Area -->
        <div class="flex-1 overflow-y-auto p-8 relative">

            <!-- ALERTS -->
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded shadow-sm mb-6 flex items-center" x-data="{ show: true }" x-show="show">
                    <i class="fa-solid fa-check-circle text-xl mr-3 text-emerald-500"></i>
                    <p class="font-medium">{{ session('success') }}</p>
                    <button @click="show = false" class="ml-auto text-emerald-400 hover:text-emerald-600"><i class="fa-solid fa-times"></i></button>
                </div>
            @endif

            <!-- 1. DASHBOARD TAB -->
            <div x-show="currentTab === 'dashboard'" x-transition.opacity.duration.300ms>
                
                @if(!$profile)
                    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 mb-8 flex items-start gap-4">
                        <div class="bg-amber-100 rounded-full p-3 text-amber-600 mt-1">
                            <i class="fa-solid fa-circle-exclamation text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-amber-800 mb-2">Profile Incomplete!</h4>
                            <p class="text-amber-700 mb-4">Please complete your profile settings to start receiving appointments and managing patients.</p>
                            <button @click="currentTab = 'settings'" class="bg-amber-600 hover:bg-amber-700 text-white font-medium py-2 px-5 rounded-lg transition-colors shadow-sm">
                                Go to Settings <i class="fa-solid fa-arrow-right ml-1"></i>
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8" id="dashboard-stats">
                    <!-- Today's Appointments -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center justify-between group hover:shadow-md transition-shadow">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-1">Today's Appointments</p>
                            <h3 class="text-3xl font-bold text-slate-800">{{ $todayAppointments }}</h3>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-blue-50 flex items-center justify-center text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                            <i class="fa-regular fa-calendar-check text-2xl"></i>
                        </div>
                    </div>

                    <!-- Total Patients -->
                    <div @click="currentTab = 'patients'" 
                        class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center justify-between group hover:shadow-md transition-all cursor-pointer hover:border-emerald-200">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-1">Total Patients</p>
                            <h3 class="text-3xl font-bold text-slate-800">{{ $totalPatients }}</h3>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-users text-2xl"></i>
                        </div>
                    </div>

                    <!-- Revenue / Fees Info -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center justify-between group hover:shadow-md transition-shadow">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-1">Consultation Fee</p>
                            <h3 class="text-3xl font-bold text-slate-800">₹{{ $profile->fees ?? '0' }}</h3>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-purple-50 flex items-center justify-center text-purple-500 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-wallet text-2xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Recent Upcoming Activity -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <h4 class="font-bold text-slate-800 text-lg">Upcoming Appointments</h4>
                        <button @click="currentTab = 'appointments'" class="text-sm text-primary font-medium hover:underline">View All</button>
                    </div>
                    <div class="divide-y divide-slate-100" id="recent-appointments-list">
                        @forelse($appointments->where('appointment_date', '>=', now()->format('Y-m-d'))->take(5) as $app)
                        <div class="flex items-center justify-between p-6 hover:bg-slate-50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="h-12 w-12 rounded-full bg-slate-200 overflow-hidden border-2 border-white shadow-sm flex-shrink-0">
                                    @if($app->patient && $app->patient->profile_image)
                                        <img src="{{ asset($app->patient->profile_image) }}" alt="Patient" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-emerald-100 flex items-center justify-center text-emerald-600 font-bold">
                                            {{ substr($app->patient->name ?? 'P', 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h5 class="font-bold text-slate-800">{{ $app->patient->name ?? 'Unknown Patient' }}</h5>
                                    <p class="text-sm text-slate-500">{{ \Carbon\Carbon::parse($app->appointment_date)->format('M d, Y') }} at {{ $app->appointment_time }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $app->status === 'pending' ? 'bg-amber-100 text-amber-700' : ($app->status === 'accepted' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600') }}">
                                {{ ucfirst($app->status) }}
                            </span>
                        </div>
                        @empty
                        <div class="p-12 text-center flex flex-col items-center justify-center text-slate-500 hover:bg-slate-50 transition-colors">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="No appointments" class="w-24 h-24 mb-4 opacity-50 grayscale">
                            <p class="text-lg font-medium text-slate-600">No appointments scheduled.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- 2. APPOINTMENTS TAB (Placeholder) -->
            <!-- 2. APPOINTMENTS TAB -->
            <div x-show="currentTab === 'appointments'" style="display: none;" x-transition.opacity.duration.300ms>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-slate-800">Manage Appointments</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider font-semibold border-b border-slate-100">
                                    <th class="px-6 py-4">Patient Info</th>
                                    <th class="px-6 py-4 border-l border-slate-100">Date & Time</th>
                                    <th class="px-6 py-4 border-l border-slate-100">Health Profile</th>
                                    <th class="px-6 py-4 border-l border-slate-100">Live Status</th>
                                    <th class="px-6 py-4 border-l border-slate-100 text-center">Prescription</th>
                                    <th class="px-6 py-4 text-center border-l border-slate-100">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm" id="appointments-tbody">
                                @forelse($appointments as $app)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full bg-slate-200 overflow-hidden flex-shrink-0">
                                                @if($app->patient && $app->patient->profile_image)
                                                    <img src="{{ asset($app->patient->profile_image) }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full bg-emerald-100 flex items-center justify-center text-emerald-600 font-bold">
                                                        {{ substr($app->patient->name ?? 'P', 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800">{{ $app->patient->name ?? 'Unknown' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 border-l border-slate-100">
                                        <p class="font-semibold text-slate-800"><i class="fa-regular fa-calendar text-slate-400 mr-2"></i> {{ \Carbon\Carbon::parse($app->appointment_date)->format('d M, Y') }}</p>
                                        <p class="text-xs text-slate-500 mt-1"><i class="fa-regular fa-clock text-slate-400 mr-2"></i> {{ $app->appointment_time }}</p>
                                    </td>
                                    <td class="px-6 py-4 border-l border-slate-100">
                                        <p class="text-xs text-slate-600">Age: <span class="font-semibold">{{ $app->patient->patientProfile->age ?? 'N/A' }}</span></p>
                                        <p class="text-xs text-slate-600 mt-1">Blood: <span class="font-semibold text-red-500">{{ $app->patient->patientProfile->blood_group ?? 'N/A' }}</span></p>
                                        @if($app->medical_report_path)
                                            <a href="{{ asset($app->medical_report_path) }}" target="_blank" class="mt-2 inline-flex items-center px-3 py-1.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-500 hover:text-white rounded-lg text-[11px] font-bold transition-colors shadow-sm border border-indigo-100 hover:border-indigo-500">
                                                <i class="fa-solid fa-file-medical mr-1.5"></i> View Report
                                            </a>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 border-l border-slate-100">
                                        @if($app->status === 'pending')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">Pending</span>
                                        @elseif($app->status === 'accepted')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200">Accepted</span>
                                        @elseif($app->status === 'completed')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Completed</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200">Cancelled</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 border-l border-slate-100 text-center">
                                        @if($app->status === 'completed' && $app->prescription)
                                            <button @click="openPrescriptionModal({{ $app->id }}, '{{ addslashes($app->patient->name ?? '') }}', {{ json_encode($app->prescription) }}, {{ json_encode($app->doctor_notes) }})" class="inline-flex items-center text-[11px] font-bold text-primary bg-primary/10 px-2.5 py-1.5 rounded hover:bg-primary hover:text-white transition-colors" title="View/Edit Prescription">
                                                <i class="fa-solid fa-file-prescription mr-1.5"></i> View / Edit
                                            </button>
                                        @elseif($app->status === 'accepted')
                                            <button @click="openPrescriptionModal({{ $app->id }}, '{{ addslashes($app->patient->name ?? '') }}', '', '')" class="inline-flex items-center text-[11px] font-bold text-slate-500 bg-slate-100 px-2.5 py-1.5 rounded hover:bg-slate-200 transition-colors" title="Write Prescription">
                                                <i class="fa-solid fa-pen mr-1.5"></i> Write
                                            </button>
                                        @else
                                            <p class="text-xs text-slate-400">-</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 border-l border-slate-100">
                                        @if($app->status === 'pending')
                                            <div class="flex gap-2 justify-center">
                                                <button type="button" @click="updateStatus({{ $app->id }}, 'accepted', $event)" class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-lg transition-colors" title="Accept"><i class="fa-solid fa-check"></i></button>
                                                <button @click="openRejectModal({{ $app->id }})" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition-colors" title="Reject"><i class="fa-solid fa-xmark"></i></button>
                                            </div>
                                        @elseif($app->status === 'accepted')
                                            <div class="flex gap-2 justify-center">
                                                <button type="button" @click="updateStatus({{ $app->id }}, 'completed', $event)" class="bg-slate-200 hover:bg-emerald-500 hover:text-white text-slate-600 py-1.5 px-3 rounded-lg text-xs font-bold transition-all" title="Mark Done without Prescription">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </div>
                                        @else
                                            <p class="text-center text-xs text-slate-400">-</p>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                        <i class="fa-regular fa-folder-open text-4xl mb-3 opacity-50"></i>
                                        <p>No appointments to manage yet.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Prescription Modal -->
                <div x-show="prescriptionModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" x-transition.opacity style="display: none;">
                    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="prescriptionModalOpen = false" x-transition.scale.origin.bottom>
                        <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                            <div>
                                <h3 class="text-xl font-bold text-slate-800">Write E-Prescription</h3>
                                <p class="text-sm text-slate-500 font-medium mt-1">For Patient: <span x-text="activePatientName" class="text-primary font-bold"></span></p>
                            </div>
                            <button type="button" @click="prescriptionModalOpen = false" class="text-slate-400 hover:text-red-500 bg-white shadow-sm rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-times"></i>
                            </button>
                        </div>
                        
                        <form :action="`{{ url('/doctor/appointments') }}/${activeAppId}/prescription`" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden">
                            @csrf
                            <div class="p-8 overflow-y-auto flex-1">
                                <div class="mb-6">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Prescribed Medicines & Dosage <span class="text-red-500">*</span></label>
                                    <textarea name="prescription" x-model="prescriptionText" rows="6" class="w-full p-4 border border-slate-200 rounded-xl outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 bg-slate-50 focus:bg-white transition-all resize-none" placeholder="1. Paracetamol 500mg (1-0-1) after meal&#10;2. Vitamin C Celin 500mg (1-0-0) morning" required></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Doctor's Notes / Advice (Optional)</label>
                                    <textarea name="doctor_notes" x-model="doctorNotesText" rows="3" class="w-full p-4 border border-slate-200 rounded-xl outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 bg-slate-50 focus:bg-white transition-all resize-none" placeholder="Drink plenty of water. Return for checkup after 3 days."></textarea>
                                </div>
                                <div class="mt-4">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Attach File / Medical Record <span class="text-xs font-normal text-slate-500">(Optional)</span></label>
                                    <div class="relative">
                                        <i class="fa-solid fa-paperclip absolute left-4 top-3.5 text-slate-400"></i>
                                        <input type="file" name="doctor_attachment" accept=".pdf,.jpg,.jpeg,.png" class="block w-full pl-11 pr-4 py-2 border border-slate-200 rounded-xl text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all cursor-pointer">
                                    </div>
                                    <p class="text-xs text-slate-500 mt-2">Max limit: 5MB formats allowed PDF, JPG, PNG.</p>
                                </div>
                            </div>
                            <div class="px-8 py-5 border-t border-slate-100 bg-slate-50 flex justify-end gap-3">
                                <button type="button" @click="prescriptionModalOpen = false" class="px-6 py-2.5 rounded-xl font-semibold text-slate-600 hover:bg-slate-200 transition-colors">Cancel</button>
                                <button type="submit" class="px-8 py-2.5 rounded-xl font-bold text-white bg-primary hover:bg-primaryDark transition-all shadow-md active:scale-95 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-paper-plane"></i> Send & Complete
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Reject Appointment Modal -->
            <div x-show="rejectModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" x-transition.opacity style="display: none;">
                <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden flex flex-col" @click.away="rejectModalOpen = false" x-transition.scale.origin.bottom>
                    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-red-50">
                        <div>
                            <h3 class="text-lg font-bold text-red-700"><i class="fa-solid fa-triangle-exclamation mr-2"></i> Reject Appointment</h3>
                        </div>
                        <button type="button" @click="rejectModalOpen = false" class="text-slate-400 hover:text-red-500 bg-white shadow-sm rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                            <i class="fa-solid fa-times"></i>
                        </button>
                    </div>
                    
                    <form @submit.prevent="updateStatus(rejectAppId, 'cancelled', $event, rejectReason)" class="flex flex-col">
                        @csrf
                        <input type="hidden" name="status" value="cancelled">
                        
                        <div class="p-6">
                            <p class="text-sm text-slate-600 mb-6 font-medium">Are you sure you want to reject this appointment? Please provide a reason to notify the patient.</p>
                            
                            <label class="block text-sm font-bold text-slate-700 mb-2">Reason for rejection <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="rejection_reason" x-model="rejectReason" class="w-full pl-4 pr-10 py-3 rounded-xl border border-slate-200 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition-all text-sm outline-none bg-slate-50 appearance-none cursor-pointer" required>
                                    <option value="Not available">Not available</option>
                                    <option value="Emergency">Emergency</option>
                                    <option value="Fully booked">Fully booked</option>
                                    <option value="Out of town">Out of town</option>
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-4 top-4 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>
                        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end gap-3">
                            <button type="button" @click="rejectModalOpen = false" class="px-5 py-2 font-semibold text-slate-600 hover:bg-slate-200 rounded-lg transition-colors">Cancel</button>
                            <button type="submit" class="px-5 py-2 font-bold text-white bg-red-500 hover:bg-red-600 rounded-lg shadow-md transition-all active:scale-95">Confirm Rejection</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- 3. SCHEDULE TAB (Placeholder) -->
            <div x-show="currentTab === 'schedule'" style="display: none;" x-transition.opacity.duration.300ms>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center">
                    <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-amber-50 text-amber-500 mb-6">
                        <i class="fa-regular fa-clock text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-2">Work Schedule</h3>
                    <p class="text-slate-500 max-w-md mx-auto">Set your available timings for each day. This feature will allow patients to book slots only when you are available.</p>
                </div>
            </div>

            <!-- 4. PATIENTS TAB -->
            <div x-show="currentTab === 'patients'" style="display: none;" x-transition.opacity.duration.300ms>
                <div class="mb-6 flex justify-between items-center">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-800">My Patients</h3>
                        <p class="text-slate-500 mt-1 text-sm">Directory of all existing patients with accepted or completed appointments.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($myPatients as $p)
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col group hover:shadow-md transition-shadow hover:-translate-y-1 duration-300">
                            <div class="p-6 flex-1 text-center">
                                <div class="h-20 w-20 mx-auto rounded-full bg-slate-100 overflow-hidden border-4 border-emerald-50 mb-4 shadow-sm">
                                    @if($p->profile_image)
                                        <img src="{{ asset($p->profile_image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-emerald-100 flex items-center justify-center text-emerald-600 font-bold text-2xl">
                                            {{ substr($p->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <h4 class="text-lg font-bold text-slate-800">{{ $p->name }}</h4>
                                <p class="text-xs text-slate-500 mt-1 mb-4">{{ $p->email }}</p>
                                
                                <div class="grid grid-cols-2 gap-2 text-left bg-slate-50 rounded-xl p-3 border border-slate-100">
                                    <div class="text-xs">
                                        <span class="block text-slate-400 mb-0.5">Blood Group</span>
                                        <span class="font-bold text-red-500"><i class="fa-solid fa-droplet text-[10px] mr-1"></i>{{ $p->patientProfile->blood_group ?? 'N/A' }}</span>
                                    </div>
                                    <div class="text-xs">
                                        <span class="block text-slate-400 mb-0.5">Age</span>
                                        <span class="font-bold text-slate-700">{{ $p->patientProfile->age ?? 'N/A' }} yrs</span>
                                    </div>
                                    <div class="text-xs">
                                        <span class="block text-slate-400 mb-0.5">Weight</span>
                                        <span class="font-bold text-slate-700">{{ $p->patientProfile->weight ?? 'N/A' }} kg</span>
                                    </div>
                                    <div class="text-xs">
                                        <span class="block text-slate-400 mb-0.5">Allergies</span>
                                        <span class="font-bold text-slate-700 truncate block" title="{{ $p->patientProfile->allergies ?? 'None' }}">{{ $p->patientProfile->allergies ?? 'None' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-emerald-50/50 border-t border-emerald-100/50 p-4 flex justify-between items-center text-sm">
                                <div>
                                    <span class="block text-xs font-semibold text-slate-400 tracking-wider uppercase mb-0.5">Total Visits</span>
                                    <span class="font-bold text-emerald-700 flex items-center"><i class="fa-solid fa-stethoscope mr-1.5 opacity-70"></i>{{ $p->total_visits }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="block text-xs font-semibold text-slate-400 tracking-wider uppercase mb-0.5">Latest Visit</span>
                                    <span class="font-semibold text-slate-700">{{ $p->last_visit ? \Carbon\Carbon::parse($p->last_visit)->format('M d, Y') : 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center">
                            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-emerald-50 text-emerald-500 mb-6">
                                <i class="fa-solid fa-users text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">No Patients Yet</h3>
                            <p class="text-slate-500 max-w-md mx-auto">Patients will automatically appear here as soon as you accept their appointments.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 5. SETTINGS TAB -->
            <div x-show="currentTab === 'settings'" style="display: none;" x-transition.opacity.duration.300ms>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50">
                        <h4 class="font-bold text-slate-800 text-xl">Professional Setup</h4>
                        <p class="text-slate-500 text-sm mt-1">Update your specialization, consultation fees, and clinic details to attract more patients.</p>
                    </div>

                    <form action="{{ route('doctor.profile.save') }}" method="POST" enctype="multipart/form-data" class="p-8">
                        @csrf
                        
                        <!-- Profile Image Upload Area -->
                        <div class="mb-8 p-6 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50 flex flex-col sm:flex-row items-center gap-6" x-data="{ imagePreview: '{{ Auth::user()->profile_image ? asset(Auth::user()->profile_image) : '' }}' }">
                            <div class="h-24 w-24 rounded-full bg-slate-200 overflow-hidden flex-shrink-0 border-4 border-white shadow-md">
                                <template x-if="imagePreview">
                                    <img :src="imagePreview" class="h-full w-full object-cover" alt="Preview">
                                </template>
                                <template x-if="!imagePreview">
                                    <div class="h-full w-full flex items-center justify-center text-slate-400">
                                        <i class="fa-solid fa-user text-3xl"></i>
                                    </div>
                                </template>
                            </div>
                            <div class="flex-1 text-center sm:text-left">
                                <h5 class="text-slate-800 font-bold mb-1">Profile Photo</h5>
                                <p class="text-slate-400 text-xs mb-3">Upload a professional portrait. Max size 2MB (JPEG, PNG).</p>
                                <label class="cursor-pointer inline-flex items-center gap-2 bg-white border border-slate-300 text-slate-700 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-slate-50 transition-colors">
                                    <i class="fa-solid fa-cloud-arrow-up text-primary"></i> Choose Image
                                    <input type="file" name="profile_image" class="hidden" accept="image/*" @change="const file = $event.target.files[0]; if(file) { imagePreview = URL.createObjectURL(file); }">
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            
                            <!-- Specialization -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Specialization <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-stethoscope text-slate-400"></i>
                                    </div>
                                    <input type="text" name="specialization" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-md focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all shadow-sm" value="{{ $profile->specialization ?? '' }}" placeholder="e.g. Cardiologist, Dentist" required>
                                </div>
                            </div>
                            
                            <!-- Gender -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Gender <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                                        <i class="fa-solid fa-venus-mars text-slate-400"></i>
                                    </div>
                                    <select name="gender" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-md focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all shadow-sm appearance-none cursor-pointer" required>
                                        <option value="" disabled {{ Auth::user()->gender ? '' : 'selected' }}>Select Gender</option>
                                        <option value="Male" {{ Auth::user()->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ Auth::user()->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other" {{ Auth::user()->gender == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    <i class="fa-solid fa-chevron-down absolute right-4 top-4 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>

                            <!-- Consultation Fees -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Consultation Fees (₹) <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-indian-rupee-sign text-slate-400"></i>
                                    </div>
                                    <input type="number" name="fees" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-md focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all shadow-sm" value="{{ $profile->fees ?? '' }}" placeholder="e.g. 500" required>
                                </div>
                            </div>

                            <!-- Experience -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Experience (Years)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-briefcase-medical text-slate-400"></i>
                                    </div>
                                    <input type="text" name="experience" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-md focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all shadow-sm" value="{{ $profile->experience ?? '' }}" placeholder="e.g. 5 Years">
                                </div>
                            </div>

                            <!-- Clinic Address -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Clinic Address</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-location-dot text-slate-400"></i>
                                    </div>
                                    <input type="text" name="clinic_address" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-md focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all shadow-sm" value="{{ $profile->clinic_address ?? '' }}" placeholder="Enter clinic complete address">
                                </div>
                            </div>

                            <!-- Bio -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Short Professional Bio</label>
                                <textarea name="bio" rows="4" class="block w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-md focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all shadow-sm" placeholder="Write a few sentences about your professional background and approach to patient care...">{{ $profile->bio ?? '' }}</textarea>
                                <p class="text-xs text-slate-500 mt-2">This will be shown on your public profile card when patients search for doctors.</p>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end">
                            <button type="submit" class="bg-primary hover:bg-primaryDark text-white font-bold py-3.5 px-8 rounded-xl shadow-lg shadow-primary/30 transition-all flex items-center gap-2 active:scale-95">
                                <i class="fa-solid fa-floppy-disk"></i> Save Profile Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </main>

</body>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
<script>
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: '{{ env("PUSHER_APP_KEY") }}',
        cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
        forceTLS: true
    });

    window.Echo
        .channel(`doctor-channel.{{ Auth::id() }}`)
        .listen('.AppointmentBooked', (e) => {
            console.log('Realtime Appointment:', e);

            // Toast Notification
            window.dispatchEvent(
                new CustomEvent('show-pusher-toast', {
                    detail: `New appointment booked by ${e.appointment?.patient?.name ?? 'Patient'}`
                })
            );

            // Notification Sound
            try {
                const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
                audio.play();
            } catch (err) {
                console.log(err);
            }

            try {
                // Instantly inject the pre-rendered HTML from the backend
                const tbody = document.getElementById('appointments-tbody');

                if (tbody && e.html) {
                    // Prevent duplicate rows
                    if (!document.getElementById(`appointment-row-${e.appointment.id}`)) {
                        tbody.insertAdjacentHTML('afterbegin', e.html);
                    }
                }

                // Update dashboard stats & recent list asynchronously without blocking
                setTimeout(async () => {
                    try {
                        const url = window.location.href.split('?')[0] + '?t=' + new Date().getTime();
                        const dashResponse = await fetch(url, { 
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }, 
                            cache: 'no-store',
                            credentials: 'same-origin'
                        });
                        const dashHtml = await dashResponse.text();
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(dashHtml, 'text/html');
                        
                        const newRecentList = doc.getElementById('recent-appointments-list');
                        if (newRecentList) {
                            document.getElementById('recent-appointments-list').innerHTML = newRecentList.innerHTML;
                        }

                        const newStats = doc.getElementById('dashboard-stats');
                        if (newStats) {
                            document.getElementById('dashboard-stats').innerHTML = newStats.innerHTML;
                        }
                    } catch (fetchError) {
                        console.error('Async stats update failed:', fetchError);
                    }
                }, 100); // Small delay to let the UI breathe

            } catch (error) {
                console.error('Realtime update failed:', error);
            }
        });
</script>
</html>