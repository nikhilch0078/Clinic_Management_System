<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - ClinicCare+</title>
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
                        primary: '#10b981', // Emerald 500
                        primaryDark: '#059669', // Emerald 600
                        sidebar: '#022c22', // Emerald 950
                        sidebarHover: '#064e3b' // Emerald 900
                    }
                }
            }
        }
    </script>
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Razorpay Checkout -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800 h-screen flex overflow-hidden" 
      x-data="patientApp()" 
      @booking-success.window="showSuccessNotif = true; setTimeout(() => window.location.reload(), 2000)"
      @patient-pusher-toast.window="showPusherToast($event.detail.message)">

    <!-- Sidebar -->
    <aside class="bg-sidebar w-72 flex-shrink-0 h-full flex flex-col transition-transform duration-300 z-30 absolute lg:relative transform lg:translate-x-0"
           :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
        
        <div class="h-20 flex items-center px-8 bg-emerald-900 border-b border-emerald-800/50 shadow-sm">
            <i class="fa-solid fa-heart-pulse text-3xl text-emerald-400 mr-3"></i>
            <span class="text-2xl font-bold text-white tracking-tight">ClinicCare+</span>
        </div>

        <div class="px-8 py-6 border-b border-emerald-800/50 flex items-center gap-4">
            @if(Auth::check() && Auth::user()->profile_image)
                <img src="{{ asset(Auth::user()->profile_image) }}" class="h-12 w-12 rounded-full object-cover shadow-lg border-2 border-emerald-200" alt="Profile Image">
            @else
                <div class="h-12 w-12 rounded-full bg-gradient-to-tr from-emerald-400 to-teal-300 flex items-center justify-center text-sidebar text-xl font-bold shadow-lg border-2 border-emerald-200">
                    {{ substr(Auth::user()->name ?? 'P', 0, 1) }}
                </div>
            @endif
            <div>
                <p class="text-white font-semibold text-sm">{{ Auth::user()->name ?? 'Patient' }}</p>
                <p class="text-emerald-300 text-xs">Patient Account</p>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <button @click="currentTab = 'discover'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200"
                    :class="currentTab === 'discover' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-emerald-100 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-solid fa-user-doctor w-6 text-center mr-2"></i>
                <span class="font-medium">Discover Doctors</span>
            </button>

            <button @click="currentTab = 'appointments'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200"
                    :class="currentTab === 'appointments' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-emerald-100 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-regular fa-calendar-check w-6 text-center mr-2"></i>
                <span class="font-medium">My Appointments</span>
            </button>

            <button @click="currentTab = 'prescriptions'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200"
                    :class="currentTab === 'prescriptions' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-emerald-100 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-solid fa-pills w-6 text-center mr-2"></i>
                <span class="font-medium">Prescription Vault</span>
            </button>

            <button @click="currentTab = 'profile'; sidebarOpen = false" 
                    class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 mt-8"
                    :class="currentTab === 'profile' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-emerald-100 hover:bg-sidebarHover hover:text-white'">
                <i class="fa-solid fa-file-medical w-6 text-center mr-2"></i>
                <span class="font-medium">Health Profile</span>
            </button>
        </nav>

        <div class="px-4 py-6 border-t border-emerald-800/50">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all duration-200">
                    <i class="fa-solid fa-arrow-right-from-bracket w-6 text-center mr-2"></i>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-20 lg:hidden backdrop-blur-sm transition-opacity" x-transition></div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-hidden bg-slate-50 relative">
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-10 flex-shrink-0">
            <div class="flex items-center">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-500 hover:text-primary focus:outline-none mr-4">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight" x-text="
                    currentTab === 'discover' ? 'Find a Specialist' : 
                    currentTab === 'appointments' ? 'Appointment Tracking' : 
                    currentTab === 'prescriptions' ? 'Digital Prescription Vault' : 'Personal Health Profile'
                "></h2>
            </div>
            
            <div class="flex items-center gap-4">
                <button class="relative p-2 text-slate-400 hover:text-primary transition-colors">
                    <i class="fa-regular fa-bell text-xl"></i>
                    <span class="absolute top-1 right-2 w-2.5 h-2.5 bg-red-500 rounded-full border border-white"></span>
                </button>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 md:p-8 relative">
            @if (session('success'))
                <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl text-sm font-medium border border-emerald-200 flex items-center shadow-sm mb-6">
                    <i class="fa-solid fa-check-circle mr-2 text-emerald-500 text-lg"></i> {{ session('success') }}
                </div>
            @endif

            <!-- 1. DISCOVER DOCTORS -->
            <div x-show="currentTab === 'discover'" x-transition.opacity.duration.300ms>
                
                <!-- Practo-Style Search Banner -->
                <div class="bg-white px-4 md:px-8 py-6 border-b border-slate-200">
                    <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center border border-slate-300 rounded-md shadow-sm overflow-visible bg-white">
                        
                        <!-- Left Location -->
                        <div class="w-full md:w-1/3 relative flex items-center border-b md:border-b-0 md:border-r border-slate-300">
                            <i class="fa-solid fa-location-dot absolute left-4 text-slate-400"></i>
                            <input type="text" x-model="searchLocation" placeholder="Location, e.g. Bangalore" class="w-full pl-10 pr-4 py-3.5 outline-none text-slate-700 font-medium bg-transparent">
                        </div>

                        <!-- Right Search/Specialization -->
                        <div class="w-full md:w-2/3 relative flex items-center" x-data="{ listOpen: false }" @click.away="listOpen = false">
                            <i class="fa-solid fa-magnifying-glass absolute left-4 text-slate-400"></i>
                            <input type="text" x-model="searchQuery" @focus="listOpen = true" placeholder="Search doctors, clinics, hospitals, etc." class="w-full pl-10 pr-4 py-3.5 outline-none text-slate-700 font-medium bg-transparent autocomplete-off">
                            
                            <!-- Dropdown Specialities -->
                            <div x-show="listOpen" class="absolute top-full left-0 w-full mt-0 bg-white border-x border-b border-slate-300 shadow-xl rounded-b-md z-50 max-h-64 overflow-y-auto" style="display: none;">
                                <div class="px-4 py-2 bg-slate-50 text-xs font-bold text-slate-500 uppercase tracking-wider">Popular Specialties</div>
                                <template x-for="specialty in allSpecialties" :key="specialty">
                                    <button type="button" @click="searchQuery = specialty; listOpen = false" class="w-full text-left px-4 py-3 hover:bg-blue-50 border-t border-slate-100 flex items-center gap-3 transition-colors">
                                        <i class="fa-solid fa-stethoscope text-primary/60"></i>
                                        <span x-text="specialty" class="text-slate-700 font-medium"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dark Blue Navbar for Advanced Filters -->
                <div class="bg-[#28328c] w-full border-b border-[#1f2873] z-40 relative">
                    <div class="max-w-6xl mx-auto px-4 md:px-8 py-3 flex items-center justify-between">
                        
                        <!-- Left Side Filters -->
                        <div class="flex flex-wrap items-center gap-6 text-sm">
                            
                            <!-- Gender Dropdown -->
                            <div class="relative flex-shrink-0" x-data="{ open: false }" @click.away="open = false">
                                <button type="button" @click="open = !open" class="text-white hover:text-white/80 flex items-center gap-2 font-medium tracking-wide">
                                    <span x-text="filterGender === 'any' ? 'Gender' : filterGender"></span> <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                </button>
                                <div x-show="open" class="absolute top-full left-0 mt-3 w-48 bg-white rounded shadow-xl py-1 z-50 border border-slate-100" style="display: none;">
                                    <button type="button" @click="filterGender = 'any'; open = false" class="w-full text-left px-4 py-2.5 text-slate-700 hover:bg-slate-50 border-b border-slate-100">Any Gender</button>
                                    <button type="button" @click="filterGender = 'Male'; open = false" class="w-full text-left px-4 py-2.5 text-slate-700 hover:bg-slate-50 border-b border-slate-100">Male Doctor</button>
                                    <button type="button" @click="filterGender = 'Female'; open = false" class="w-full text-left px-4 py-2.5 text-slate-700 hover:bg-slate-50">Female Doctor</button>
                                </div>
                            </div>

                            <!-- Experience Dropdown -->
                            <div class="relative flex-shrink-0" x-data="{ open: false }" @click.away="open = false">
                                <button type="button" @click="open = !open" class="text-white hover:text-white/80 flex items-center gap-2 font-medium tracking-wide whitespace-nowrap">
                                    <span x-text="filterExp === 'any' ? 'Experience' : (filterExp === '<=5' ? 'Up to 5 Years' : (filterExp === '<=10' ? 'Up to 10 Years' : (filterExp === '>10' ? '10+ Years' : '15+ Years')))"></span> <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                </button>
                                <div x-show="open" class="absolute top-full left-0 mt-3 w-56 bg-white rounded shadow-xl py-1 z-50 border border-slate-100" style="display: none;">
                                    <button type="button" @click="filterExp = 'any'; open = false" class="w-full text-left px-4 py-2.5 text-slate-700 hover:bg-slate-50 border-b border-slate-100">Any Experience</button>
                                    <button type="button" @click="filterExp = '<=5'; open = false" class="w-full text-left px-4 py-2.5 text-slate-700 hover:bg-slate-50 border-b border-slate-100">Up to 5 Years (<= 5)</button>
                                    <button type="button" @click="filterExp = '<=10'; open = false" class="w-full text-left px-4 py-2.5 text-slate-700 hover:bg-slate-50 border-b border-slate-100">Up to 10 Years (<= 10)</button>
                                    <button type="button" @click="filterExp = '>10'; open = false" class="w-full text-left px-4 py-2.5 text-slate-700 hover:bg-slate-50 border-b border-slate-100">10+ Years of experience</button>
                                    <button type="button" @click="filterExp = '>15'; open = false" class="w-full text-left px-4 py-2.5 text-slate-700 hover:bg-slate-50 border-b border-slate-100">15+ Years of experience</button>
                                </div>
                            </div>

                            <!-- Consultation Fee -->
                            <div class="relative flex-shrink-0" x-data="{ open: false }" @click.away="open = false">
                                <button type="button" @click="open = !open" class="text-white hover:text-white/80 flex items-center gap-2 font-medium tracking-wide whitespace-nowrap">
                                    All Filters <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                </button>
                                <div x-show="open" class="absolute top-full left-0 mt-3 w-72 bg-white rounded shadow-xl p-5 z-50 border border-slate-100" style="display: none;">
                                    <p class="font-bold text-slate-700 mb-3 text-sm">Max Consultation Fee</p>
                                    <input type="range" x-model="maxFee" min="100" max="5000" step="100" class="w-full h-1 bg-slate-200 rounded appearance-none cursor-pointer accent-primary">
                                    <div class="flex justify-between items-center mt-3">
                                        <p class="text-xs font-semibold text-slate-500 border border-slate-200 px-3 py-1.5 rounded bg-slate-50">₹<span x-text="maxFee"></span></p>
                                        <button type="button" @click="open = false" class="text-xs bg-primary text-white font-bold px-3 py-1.5 rounded hover:bg-primaryDark transition-colors">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right Side Reset -->
                        <div>
                            <button type="button" @click="searchQuery=''; searchLocation=''; filterGender='any'; filterExp='any'; maxFee=5000" class="text-white/70 hover:text-white flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider transition-colors">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Main Listing Area -->
                <div class="max-w-5xl mx-auto px-4 md:px-8 py-8 w-full">
                    
                    <div class="mb-6 pb-4 border-b border-slate-200">
                        <h2 class="text-2xl font-bold text-slate-800">
                            <span x-text="filteredDoctors.length"></span> doctors available <span x-show="searchLocation" x-text="'in ' + searchLocation"></span>
                        </h2>
                        <div class="flex items-center gap-2 mt-2 text-slate-600 font-medium">
                            <i class="fa-solid fa-circle-check text-[#14b8a6]"></i> Book appointments with minimum wait-time & verified details
                        </div>
                    </div>

                <!-- Doctors List -->
                <div class="flex flex-col gap-6 w-full -mx-4 px-4 sm:mx-0 sm:px-0">
                    <template x-for="doctor in filteredDoctors" :key="doctor.id">
                        <div class="bg-white p-4 sm:p-6 shadow-sm border border-slate-200 rounded-md sm:rounded-xl flex flex-col md:flex-row gap-6 md:items-start hover:shadow-md transition-shadow">
                            
                            <!-- Left: Profile Image -->
                            <div class="flex-shrink-0 w-28 h-28 mx-auto md:mx-0 rounded-full bg-slate-100 overflow-hidden shadow border border-slate-200">
                                <img :src="doctor.profile_image" :alt="doctor.name" class="w-full h-full object-cover">
                            </div>

                            <!-- Middle: Doctor Info -->
                            <div class="flex-1 text-center md:text-left">
                                <h4 class="font-bold text-2xl text-primary" x-text="'Dr. ' + doctor.name"></h4>
                                <span class="inline-block mt-1 px-2.5 py-0.5 rounded text-[11px] font-bold tracking-wider bg-slate-50 border border-slate-200 text-slate-600 mb-2" x-text="doctor.gender"></span>
                                
                                <p class="text-sm font-semibold text-slate-600 mb-2" x-text="doctor.specialty"></p>
                                
                                <p class="text-xs text-slate-500 mb-1"><span x-text="doctor.exp"></span> years experience overall</p>
                                
                                <p class="text-xs font-bold text-slate-700 mb-1"><span x-text="doctor.address || 'Location Unknown'"></span></p>
                                
                                <p class="text-sm font-medium text-slate-700 mt-2">₹<span x-text="doctor.fee"></span> Consultation Fees at clinic</p>
                                
                                <div class="mt-4 flex flex-wrap gap-2 justify-center md:justify-start">
                                    <div class="bg-[#14b8a6] text-white px-2 py-1 rounded shadow-sm text-xs font-bold flex items-center">
                                        <i class="fa-solid fa-thumbs-up mr-1.5"></i> 98%
                                    </div>
                                    <a href="#" class="text-xs font-bold text-slate-600 hover:underline border-b border-dashed border-slate-400 flex items-center">
                                        <span x-text="Math.floor(Math.random() * 150) + 20"></span> Patient Stories
                                    </a>
                                </div>
                            </div>

                            <!-- Right: Action Buttons -->
                            <div class="flex flex-col w-full md:w-auto items-end gap-3 mt-4 md:mt-0 pt-4 md:pt-0 border-t md:border-t-0 border-slate-100">
                                <div class="w-full text-center md:text-right hidden md:block">
                                    <div class="text-[#14b8a6] font-bold text-sm mb-1"><i class="fa-regular fa-calendar-check"></i> Available Today</div>
                                </div>
                                <button type="button" @click="openBookingModal(doctor)" class="w-full md:w-56 bg-[#0ea5e9] hover:bg-[#0284c7] text-white font-bold py-3 px-6 rounded-md shadow transition-all active:scale-95 flex justify-center items-center gap-2">
                                    Book Appointment
                                </button>
                                <button type="button" class="w-full md:w-56 bg-white border border-[#0ea5e9] text-[#0ea5e9] hover:bg-slate-50 font-bold py-2.5 px-6 rounded-md transition-all hidden md:flex justify-center items-center gap-2">
                                    <i class="fa-solid fa-square-phone"></i> Video Consult
                                </button>
                            </div>
                        </div>
                    </template>
                    
                    <div x-show="filteredDoctors.length === 0" class="col-span-full py-16 text-center" style="display: none;">
                        <i class="fa-solid fa-user-doctor text-6xl text-slate-200 mb-4 block"></i>
                        <h4 class="text-xl font-bold text-slate-400">No doctors found</h4>
                        <p class="text-slate-500 mt-2">Try adjusting your filters or search criteria.</p>
                        <button @click="searchQuery=''; searchLocation=''; filterGender='any'; filterExp='any'; maxFee=5000" class="text-primary mt-4 font-bold hover:underline text-sm"><i class="fa-solid fa-rotate-left mr-1"></i>Clear all filters</button>
                    </div>
                    </div>
                </div>
            </div>
            <!-- END OF DISCOVER TAB -->
            <!-- Booking Modal Overlay -->
            <div x-show="bookingModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" x-transition.opacity style="display: none;">
                <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="bookingModalOpen = false" x-transition.scale.origin.bottom>
                    <!-- Header -->
                    <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                        <div>
                            <h3 class="text-xl font-bold text-slate-800">Book Appointment</h3>
                            <p class="text-sm text-slate-500 font-medium mt-1">with Dr. <span x-text="selectedDoctor?.name"></span> (<span x-text="selectedDoctor?.specialty"></span>)</p>
                        </div>
                        <button @click="bookingModalOpen = false" class="text-slate-400 hover:text-red-500 bg-white shadow-sm rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                            <i class="fa-solid fa-times"></i>
                        </button>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-8 overflow-y-auto flex-1">
                        <!-- Date Picker -->
                        <div class="mb-8">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Select Date</label>
                            <div class="relative">
                                <i class="fa-regular fa-calendar absolute left-4 top-3.5 text-slate-400"></i>
                                <input type="date" x-model="selectedDate" :min="todayDate()" @change="generateSlots()" class="w-full pl-11 pr-4 py-3 border border-slate-200 rounded-xl outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 bg-slate-50 focus:bg-white transition-all cursor-pointer">
                            </div>
                            <p class="text-xs text-slate-500 mt-2"><i class="fa-solid fa-circle-info mr-1"></i>Past dates are not available for booking.</p>
                        </div>

                        <!-- Time Slots -->
                        <div x-show="selectedDate">
                            <div class="flex justify-between items-center mb-4">
                                <label class="block text-sm font-bold text-slate-700">Available Slots</label>
                                <div class="flex gap-3 text-xs font-medium">
                                    <span class="flex items-center"><span class="w-3 h-3 rounded-full bg-slate-100 border border-slate-200 mr-1"></span> Available</span>
                                    <span class="flex items-center"><span class="w-3 h-3 rounded-full bg-red-100 border border-red-200 mr-1"></span> Booked</span>
                                    <span class="flex items-center"><span class="w-3 h-3 rounded-full bg-primary mr-1"></span> Selected</span>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                                <template x-for="slot in availableSlots" :key="slot.time">
                                    <button 
                                        @click="if(!slot.booked) selectedSlot = slot.time"
                                        :disabled="slot.booked"
                                        class="py-2.5 rounded-xl text-sm font-medium transition-all border outline-none"
                                        :class="
                                            slot.booked ? 'bg-red-50/50 border-red-100 text-red-400 cursor-not-allowed opacity-60' : 
                                            selectedSlot === slot.time ? 'bg-primary border-primary text-white shadow-md shadow-primary/30 transform scale-105' : 
                                            'bg-white border-slate-200 text-slate-700 hover:border-primary/50 hover:bg-emerald-50'
                                        "
                                        x-text="slot.time">
                                    </button>
                                </template>
                            </div>
                        </div>
                        
                        <div x-show="!selectedDate" class="text-center py-8 text-slate-500 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50">
                            Please select a date to view available time slots.
                        </div>

                        <!-- Medical Report Upload -->
                        <div class="mt-8 border-t border-slate-100 pt-6">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Upload Medical Report <span class="text-xs text-slate-400 font-normal">(Optional)</span></label>
                            <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-slate-200 border-dashed rounded-xl cursor-pointer bg-slate-50 hover:bg-emerald-50 transition-colors">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <i class="fa-solid fa-file-medical text-primary text-xl mb-2"></i>
                                    <p class="text-xs text-slate-500 font-medium" x-show="!medicalReportFile"><span class="text-primary font-bold">Click to upload</span> (PDF, JPG, PNG)</p>
                                    <p class="text-xs text-primary font-bold" x-show="medicalReportFile" x-text="medicalReportFile?.name"></p>
                                </div>
                                <input type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png" @change="medicalReportFile = $event.target.files[0]">
                            </label>
                            <p class="text-xs text-slate-500 mt-2"><i class="fa-solid fa-shield-halved mr-1"></i>Securely shared with your doctor for review before consultation.</p>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="px-8 py-5 border-t border-slate-100 bg-slate-50 flex justify-end gap-3">
                        <button @click="bookingModalOpen = false" class="px-6 py-2.5 rounded-xl font-semibold text-slate-600 hover:bg-slate-200 transition-colors">Cancel</button>
                        <button 
                            @click="confirmBooking()"
                            :disabled="!selectedDate || !selectedSlot"
                            class="px-8 py-2.5 rounded-xl font-bold text-white transition-all shadow-md active:scale-95 flex items-center justify-center gap-2"
                            :class="(!selectedDate || !selectedSlot) ? 'bg-slate-300 cursor-not-allowed shadow-none' : 'bg-primary hover:bg-primaryDark shadow-primary/30'">
                            <span x-show="!isBooking">Confirm Booking</span>
                            <span x-show="isBooking"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Processing...</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Booking Success Notification -->
            <div x-show="showSuccessNotif" class="fixed top-6 right-6 bg-white border-l-4 border-emerald-500 shadow-xl rounded-xl p-4 pr-12 z-50 transform transition-all duration-300" 
                 x-transition:enter="translate-x-10 opacity-0" 
                 x-transition:enter-end="translate-x-0 opacity-100"
                 x-transition:leave="translate-x-10 opacity-0"
                 style="display: none;">
                <div class="flex items-start">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xl font-bold mt-0.5 mr-3"></i>
                    <div>
                        <h4 class="font-bold text-slate-800">Booking Confirmed!</h4>
                        <p class="text-sm text-slate-500 mt-1">Your appointment has been successfully booked. You can track its status in the Appointments tab.</p>
                    </div>
                </div>
            </div>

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
                        <h4 class="font-bold text-slate-800">New Update</h4>
                        <p class="text-sm text-slate-600 mt-1" x-text="pusherToastMsg"></p>
                        <p class="text-xs text-primary mt-1 font-bold">Refreshing data...</p>
                    </div>
                </div>
            </div>

            <!-- 2. APPOINTMENTS TRACKING -->
            <div x-show="currentTab === 'appointments'" style="display: none;" x-transition.opacity.duration.300ms>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50">
                        <h3 class="text-lg font-bold text-slate-800">Appointment History & Tracking</h3>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider font-semibold border-b border-slate-100">
                                    <th class="px-6 py-4">Doctor Info</th>
                                    <th class="px-6 py-4 border-l border-slate-100">Date & Time</th>
                                    <th class="px-6 py-4 border-l border-slate-100">Consultation Fee</th>
                                    <th class="px-6 py-4 border-l border-slate-100">Live Status</th>
                                    <th class="px-6 py-4 text-center border-l border-slate-100">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm" id="patient-appointments-list">
                                @forelse($appointments as $app)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full bg-slate-100 overflow-hidden flex-shrink-0 border shadow-sm">
                                                @if($app->doctor && $app->doctor->profile_image)
                                                    <img src="{{ asset($app->doctor->profile_image) }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                                                        {{ substr($app->doctor->name ?? 'D', 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800">Dr. {{ $app->doctor->name }}</p>
                                                <p class="text-xs text-slate-500 mt-0.5">Visit ID: #{{ $app->id }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 border-l border-slate-100">
                                        <p class="font-semibold text-slate-800"><i class="fa-regular fa-calendar text-slate-400 mr-2"></i> {{ \Carbon\Carbon::parse($app->appointment_date)->format('d M, Y') }}</p>
                                        <p class="text-xs text-slate-500 mt-1"><i class="fa-regular fa-clock text-slate-400 mr-2"></i> {{ $app->appointment_time }}</p>
                                    </td>
                                    <td class="px-6 py-4 border-l border-slate-100 font-semibold text-slate-700">₹{{ $app->doctor->doctorProfile->fees ?? 0 }}</td>
                                    <td class="px-6 py-4 border-l border-slate-100">
                                        @if($app->status === 'pending')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
                                                <i class="fa-solid fa-hourglass-half mr-1.5"></i> Pending
                                            </span>
                                        @elseif($app->status === 'accepted')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200">
                                                <i class="fa-solid fa-thumbs-up mr-1.5"></i> Accepted
                                            </span>
                                        @elseif($app->status === 'completed')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                                <i class="fa-solid fa-check-double mr-1.5"></i> Completed
                                            </span>
                                        @else
                                            <div class="flex flex-col items-start gap-1">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200">
                                                    <i class="fa-solid fa-times mr-1.5"></i> Cancelled
                                                </span>
                                                @if($app->rejection_reason)
                                                    <span class="text-[10px] font-semibold text-red-400">Reason: {{ $app->rejection_reason }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center border-l border-slate-100">
                                        @if($app->status === 'completed')
                                            <button @click="currentTab='prescriptions'" class="text-primary hover:bg-emerald-50 px-3 py-1.5 rounded-lg transition-colors font-medium text-xs">See Record</button>
                                        @elseif($app->status === 'pending')
                                            <span class="text-xs text-slate-400">Awaiting Doctor</span>
                                        @else
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                        <i class="fa-regular fa-calendar-xmark text-4xl mb-3"></i>
                                        <p>No appointments found.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 3. PRESCRIPTION VAULT -->
            <div x-show="currentTab === 'prescriptions'" style="display: none;" x-transition.opacity.duration.300ms>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-slate-800">Digital Prescription Vault</h3>
                        <p class="text-sm text-slate-500"><i class="fa-solid fa-lock text-slate-400 mr-1"></i> Securely Stored</p>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="patient-prescriptions-list">
                            @forelse($appointments->whereNotNull('prescription') as $app)
                            <!-- Prescription Card -->
                            <div class="border border-slate-200 rounded-xl p-5 hover:border-primary/40 hover:shadow-md transition-all relative overflow-hidden group bg-white">
                                <div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-full -mr-10 -mt-10 transition-transform group-hover:scale-150"></div>
                                
                                <div class="flex justify-between items-start mb-4 relative z-10">
                                    <div class="flex items-center gap-3">
                                        <div class="h-12 w-12 rounded-full bg-slate-100 overflow-hidden flex-shrink-0 shadow-sm border border-slate-200">
                                            @if($app->doctor && $app->doctor->profile_image)
                                                <img src="{{ asset($app->doctor->profile_image) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-primary/10 flex items-center justify-center text-primary font-bold text-lg">
                                                    {{ substr($app->doctor->name ?? 'D', 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-800 text-lg">Dr. {{ $app->doctor->name }}</h4>
                                            <p class="text-sm text-slate-500 mt-0.5">{{ $app->doctor->doctorProfile->specialization ?? 'Consulting Physician' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-semibold text-slate-700">{{ \Carbon\Carbon::parse($app->appointment_date)->format('d M, Y') }}</p>
                                        <p class="text-xs font-bold text-emerald-500 mt-1"><i class="fa-solid fa-check-circle"></i> Completed</p>
                                    </div>
                                </div>
                                
                                <div class="bg-slate-50 rounded-lg p-4 mb-4 border border-slate-100 text-sm relative z-10 max-h-32 overflow-y-hidden relative">
                                    <p class="text-xs text-slate-400 font-bold tracking-wider mb-2 uppercase">Prescribed Details</p>
                                    <div class="font-medium text-slate-600 line-clamp-3">
                                        {!! nl2br(e($app->prescription)) !!}
                                    </div>
                                    <div class="absolute bottom-0 left-0 right-0 h-8 bg-gradient-to-t from-slate-50 to-transparent"></div>
                                </div>
                                
                                <div class="space-y-2 relative z-10">
                                    <a href="{{ route('patient.prescription.download', $app->id) }}" class="w-full flex items-center justify-center gap-2 border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 hover:text-primary hover:border-primary py-2.5 rounded-lg font-bold text-sm transition-colors">
                                        <i class="fa-solid fa-download"></i> Download E-Prescription
                                    </a>
                                    @if($app->doctor_attachment_path)
                                        <a href="{{ asset($app->doctor_attachment_path) }}" target="_blank" class="w-full flex items-center justify-center gap-2 border border-indigo-200 text-indigo-700 bg-indigo-50 hover:bg-indigo-500 hover:text-white py-2.5 rounded-lg font-bold text-sm transition-colors">
                                            <i class="fa-solid fa-file-medical"></i> Doctor's Attachment
                                        </a>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="col-span-full py-12 text-center text-slate-500 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50 group">
                                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-500 flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-file-prescription text-2xl"></i>
                                </div>
                                <h4 class="text-lg font-bold text-slate-700 mb-1">No Prescriptions Found</h4>
                                <p class="text-sm">Your digital prescriptions will securely appear here after consultations.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. HEALTH PROFILE -->
            <div x-show="currentTab === 'profile'" style="display: none;" x-transition.opacity.duration.300ms>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden max-w-4xl mx-auto">
                    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50">
                        <h4 class="font-bold text-slate-800 text-xl">Personal Health Brief</h4>
                        <p class="text-slate-500 text-sm mt-1">Keep this updated. Your doctors will view this brief instantly when your checkup starts.</p>
                    </div>

                    <form action="{{ route('patient.profile.save') }}" method="POST" enctype="multipart/form-data" class="p-8">
                        @csrf
                        <input type="hidden" name="tab" value="profile">
                        
                        <!-- Profile Image Upload Area -->
                        <div class="mb-8 p-6 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50 flex flex-col sm:flex-row items-center gap-6" x-data="{ imagePreview: '{{ Auth::check() && Auth::user()->profile_image ? asset(Auth::user()->profile_image) : '' }}' }">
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
                                <p class="text-slate-400 text-xs mb-3">Upload your real photo so doctors can verify your identity. Max size 2MB.</p>
                                <label class="cursor-pointer inline-flex items-center gap-2 bg-white border border-slate-300 text-slate-700 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-slate-50 transition-colors">
                                    <i class="fa-solid fa-cloud-arrow-up text-primary"></i> Choose Image
                                    <input type="file" name="profile_image" class="hidden" accept="image/*" @change="const file = $event.target.files[0]; if(file) { imagePreview = URL.createObjectURL(file); }">
                                </label>
                            </div>
                        </div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    
    <div>
        <label class="block text-sm font-bold text-slate-700 mb-2">Patient Age</label>
        <div class="relative">
            <i class="fa-solid fa-calendar-days absolute left-4 top-3.5 text-slate-400"></i>
            <input type="number" name="age" value="{{ Auth::user()->age ?? '' }}" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="e.g. 28">
        </div>
    </div>

    <div>
        <label class="block text-sm font-bold text-slate-700 mb-2">Gender *</label>
        <div class="relative">
            <i class="fa-solid fa-venus-mars absolute left-4 top-3.5 text-slate-400"></i>
            <select name="gender" required class="block w-full pl-11 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all appearance-none cursor-pointer">
                <option value="Male" {{ Auth::user()->gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ Auth::user()->gender == 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ Auth::user()->gender == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
            <i class="fa-solid fa-chevron-down absolute right-4 top-4 text-slate-400 pointer-events-none text-xs"></i>
        </div>
    </div>

    <div>
        <label class="block text-sm font-bold text-slate-700 mb-2">Mobile Number *</label>
        <div class="relative">
            <i class="fa-solid fa-phone absolute left-4 top-3.5 text-slate-400"></i>
            <input type="text" name="mobile_no" value="{{ Auth::user()->mobile_no ?? '' }}" required class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="9876543210">
        </div>
    </div>

    <div>
        <label class="block text-sm font-bold text-slate-700 mb-2">Date of Birth *</label>
        <div class="relative">
            <i class="fa-solid fa-cake-candles absolute left-4 top-3.5 text-slate-400"></i>
            <input type="date" name="dob" value="{{ Auth::user()->dob ?? '' }}" required class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
        </div>
    </div>

    <div>
        <label class="block text-sm font-bold text-slate-700 mb-2">Blood Group</label>
        <div class="relative">
            <i class="fa-solid fa-droplet absolute left-4 top-3.5 text-red-400"></i>
            <select name="blood_group" class="block w-full pl-11 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all appearance-none cursor-pointer">
                <option value="" disabled {{ !isset($profile) ? 'selected' : '' }}>Select Blood Group</option>
                <option value="A+" {{ ($profile->blood_group ?? '') == 'A+' ? 'selected' : '' }}>A+</option>
                <option value="B+" {{ ($profile->blood_group ?? '') == 'B+' ? 'selected' : '' }}>B+</option>
                <option value="O+" {{ ($profile->blood_group ?? '') == 'O+' ? 'selected' : '' }}>O+</option>
                <option value="AB+" {{ ($profile->blood_group ?? '') == 'AB+' ? 'selected' : '' }}>AB+</option>
                </select>
            <i class="fa-solid fa-chevron-down absolute right-4 top-4 text-slate-400 pointer-events-none text-xs"></i>
        </div>
    </div>

    <div>
        <label class="block text-sm font-bold text-slate-700 mb-2">Weight (kg)</label>
        <div class="relative">
            <i class="fa-solid fa-weight-scale absolute left-4 top-3.5 text-slate-400"></i>
            <input type="number" step="0.1" name="weight" value="{{ $profile->weight ?? '' }}" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="e.g. 65.5">
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-bold text-slate-700 mb-2">Address / City</label>
        <div class="relative">
            <i class="fa-solid fa-location-dot absolute left-4 top-3.5 text-slate-400"></i>
            <input type="text" name="address" value="{{ Auth::user()->address ?? '' }}" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="Mumbai, Maharashtra">
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-bold text-slate-700 mb-2">Govt ID / Aadhar Number</label>
        <div class="relative">
            <i class="fa-solid fa-id-card absolute left-4 top-3.5 text-slate-400"></i>
            <input type="text" name="aadhar_no" value="{{ Auth::user()->aadhar_no ?? '' }}" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="1234 5678 9012">
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-bold text-slate-700 mb-2">Allergies / Existing Conditions</label>
        <textarea name="allergies" rows="4" class="block w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="List any medicine allergies (e.g., Penicillin)...">{{ $profile->allergies ?? '' }}</textarea>
    </div>
</div>

                        <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end">
                            <button type="submit" class="bg-primary hover:bg-primaryDark text-white font-bold py-3.5 px-8 rounded-xl shadow-lg shadow-primary/30 transition-all flex items-center gap-2 active:scale-95">
                                <i class="fa-solid fa-floppy-disk"></i> Save Health Info
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Account Settings Section -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden max-w-4xl mx-auto mt-8">
                    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50">
                        <h4 class="font-bold text-slate-800 text-xl">Account Settings</h4>
                        <p class="text-slate-500 text-sm mt-1">Update your login credentials and security details.</p>
                    </div>

                    <form action="{{ route('patient.account.save') }}" method="POST" class="p-8">
                        @csrf
                        <input type="hidden" name="tab" value="profile">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            
                            @if(str_ends_with(Auth::user()->email, '@walkin.local'))
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-slate-700 mb-2">Update Email Address *</label>
                                <div class="relative">
                                    <i class="fa-solid fa-envelope absolute left-4 top-3.5 text-slate-400"></i>
                                    <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                </div>
                                <p class="text-xs text-amber-600 mt-2 font-medium"><i class="fa-solid fa-triangle-exclamation"></i> You are currently using a temporary Walk-In ID. Please update this to your real email address.</p>
                                @error('email')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                            @else
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-slate-700 mb-2">Email Address</label>
                                <div class="relative">
                                    <i class="fa-solid fa-envelope absolute left-4 top-3.5 text-slate-400"></i>
                                    <input type="email" value="{{ Auth::user()->email }}" disabled class="block w-full pl-11 pr-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-sm text-slate-500 cursor-not-allowed">
                                </div>
                                <p class="text-xs text-slate-400 mt-2"><i class="fa-solid fa-circle-info"></i> Your email address cannot be changed.</p>
                            </div>
                            @endif

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">New Password (Optional)</label>
                                <div class="relative">
                                    <i class="fa-solid fa-lock absolute left-4 top-3.5 text-slate-400"></i>
                                    <input type="password" name="password" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="Leave blank to keep current">
                                </div>
                                @error('password')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Confirm New Password</label>
                                <div class="relative">
                                    <i class="fa-solid fa-lock absolute left-4 top-3.5 text-slate-400"></i>
                                    <input type="password" name="password_confirmation" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="Confirm new password">
                                </div>
                            </div>

                        </div>

                        <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end">
                            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-bold py-3.5 px-8 rounded-xl shadow-lg transition-all flex items-center gap-2 active:scale-95">
                                <i class="fa-solid fa-shield-halved"></i> Update Account Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </main>

    <script>
        // Alpine App Component Logic
        function patientApp() {
            return {
                currentTab: '{{ old('tab', session('tab', 'discover')) }}',
                sidebarOpen: false,
                
                // Discovery Data
                searchQuery: '',
                searchLocation: '',
                selectedSpecialty: 'All',
                filterGender: 'any',
                filterExp: 'any',
                maxFee: 5000,
                
                doctorsDatabase: @json($doctors),
                
                // Booking Modal State
                bookingModalOpen: false,
                selectedDoctor: null,
                selectedDate: '',
                selectedSlot: null,
                availableSlots: [],
                medicalReportFile: null,
                isBooking: false,
                showSuccessNotif: false,
                pusherToastMsg: '',
                pusherToastVisible: false,
                showPusherToast(msg) {
                    this.pusherToastMsg = msg;
                    this.pusherToastVisible = true;
                    setTimeout(() => { 
                        this.pusherToastVisible = false; 
                    }, 4000);
                },

                // Computed Properties 
                // Computed Properties 
                get allSpecialties() {
                    let specialties = new Set();
                    this.doctorsDatabase.forEach(doc => {
                        if (doc.specialty) {
                            let specs = doc.specialty.split(',').map(s => s.trim()).filter(s => s);
                            specs.forEach(s => specialties.add(s));
                        }
                    });
                    const arr = Array.from(specialties).sort();
                    return arr.length > 0 ? arr : ['General Physician', 'Cardiologist', 'Dentist', 'Eye Specialist'];
                },

                get filteredDoctors() {
                    return this.doctorsDatabase.filter(doc => {
                        const searchLower = this.searchQuery.toLowerCase();
                        const matchSearch = searchLower === '' || 
                            doc.name.toLowerCase().includes(searchLower) || 
                            (doc.specialty && doc.specialty.toLowerCase().includes(searchLower));
                        
                        const matchLocation = this.searchLocation === '' || (doc.address && doc.address.toLowerCase().includes(this.searchLocation.toLowerCase()));
                        
                        // We no longer use selectedSpecialty as an exact match since searchQuery handles both name and specialty flexibly.
                        
                        const matchGender = this.filterGender === 'any' || doc.gender === this.filterGender;
                        
                        let matchExp = true;
                        if (this.filterExp === '<=5') matchExp = doc.exp <= 5;
                        else if (this.filterExp === '<=10') matchExp = doc.exp <= 10;
                        else if (this.filterExp === '>10') matchExp = doc.exp > 10;
                        else if (this.filterExp === '>15') matchExp = doc.exp > 15;
                        
                        const matchFee = doc.fee <= this.maxFee;

                        return matchSearch && matchLocation && matchGender && matchExp && matchFee;
                    });
                },

                // Functions
                todayDate() {
                    const today = new Date();
                    return today.toISOString().split('T')[0];
                },

                openBookingModal(doctor) {
                    this.selectedDoctor = doctor;
                    this.selectedDate = '';
                    this.selectedSlot = null;
                    this.medicalReportFile = null;
                    this.availableSlots = [];
                    this.bookingModalOpen = true;
                },

                async generateSlots() {
                    this.selectedSlot = null;
                    
                    if(!this.selectedDate) {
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
                        let response = await fetch(`{{ url('/patient/api/doctor-slots') }}?doctor_id=${this.selectedDoctor.id}&date=${this.selectedDate}`);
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
                    } catch(e) {
                        console.error('Error fetching slots:', e);
                    }
                },

                async confirmBooking() {
                    this.isBooking = true;
                    try {
                        let formData = new FormData();
                        formData.append('doctor_id', this.selectedDoctor.id);
                        formData.append('date', this.selectedDate);
                        formData.append('time', this.selectedSlot);
                        if (this.medicalReportFile) {
                            formData.append('medical_report', this.medicalReportFile);
                        }

                        let response = await fetch(`{{ route('patient.appointments.book') }}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: formData
                        });
                        
                        let result = await response.json();
                        this.isBooking = false;
                        
                        if (response.ok && result.success) {
                            // Initialize Razorpay
                            var options = {
                                "key": result.key,
                                "amount": result.amount, 
                                "currency": "INR",
                                "name": "ClinicCare+",
                                "description": "Consultation Fee - " + result.doctor_name,
                                "order_id": result.razorpay_order_id,
                                "handler": async function (response) {
                                    // Verify Payment
                                    let verifyData = new FormData();
                                    verifyData.append('razorpay_payment_id', response.razorpay_payment_id);
                                    verifyData.append('razorpay_order_id', response.razorpay_order_id);
                                    verifyData.append('razorpay_signature', response.razorpay_signature);
                                    verifyData.append('appointment_id', result.appointment_id);

                                    let verifyResp = await fetch(`{{ route('patient.payment.verify') }}`, {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                        },
                                        body: verifyData
                                    });

                                    let verifyResult = await verifyResp.json();
                                    if(verifyResp.ok && verifyResult.success) {
                                        // Show success and reload
                                        window.dispatchEvent(new CustomEvent('booking-success'));
                                    } else {
                                        alert("Payment verification failed. Please contact support.");
                                    }
                                },
                                "prefill": {
                                    "name": "{{ Auth::user()->name }}",
                                    "email": "{{ Auth::user()->email }}",
                                    "contact": "{{ Auth::user()->mobile_no }}"
                                },
                                "theme": {
                                    "color": "#10b981"
                                },
                                "modal": {
                                    "ondismiss": function() {
                                        alert("Payment was cancelled. Your appointment is pending. Please complete payment to confirm.");
                                    }
                                }
                            };
                            
                            var rzp = new Razorpay(options);
                            rzp.on('payment.failed', function (response){
                                alert(response.error.description);
                            });
                            rzp.open();
                            this.bookingModalOpen = false;

                        } else {
                            alert(result.error || "Failed to book slot.");
                        }
                    } catch(e) {
                        console.error('Error booking:', e);
                        this.isBooking = false;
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

        // Add Pusher Listener
        @if(Auth::check())
        window.Echo.channel(`patient-channel.{{ Auth::id() }}`)
            .listen('.AppointmentStatusUpdated', async (e) => {
                console.log("Appointment Status Updated:", e);

                // Notification Sound
                try {
                    const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
                    audio.play();
                } catch (err) {
                    console.log(err);
                }

                // Show Toast
                window.dispatchEvent(new CustomEvent('patient-pusher-toast', { 
                    detail: { message: e.message } 
                }));

                // Update Table without reloading the page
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
                    
                    const newList = doc.getElementById('patient-appointments-list');
                    if (newList) {
                        document.getElementById('patient-appointments-list').innerHTML = newList.innerHTML;
                    }

                    const newPrescriptionList = doc.getElementById('patient-prescriptions-list');
                    if (newPrescriptionList) {
                        document.getElementById('patient-prescriptions-list').innerHTML = newPrescriptionList.innerHTML;
                    }
                } catch (error) {
                    console.error("Failed to fetch updated data:", error);
                }
            });
        @endif
    </script>
</body>
</html>