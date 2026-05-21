@extends('layouts.admin')

@section('title', 'All Clinic Appointments')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="flex items-center">
            <div class="h-10 w-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center mr-3 border border-purple-200">
                <i class="fa-solid fa-calendar-check text-lg"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-800">Global Appointment Ledger</h3>
                <p class="text-xs text-slate-500 font-medium">Tracking all past and future clinic visits</p>
            </div>
        </div>
        
        <form action="{{ route('admin.appointments') }}" method="GET" class="flex items-center gap-2">
            <select name="status" class="bg-white border border-slate-300 text-slate-700 text-sm rounded-lg focus:ring-primary focus:border-primary block p-2 font-medium shadow-sm outline-none">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="p-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg transition-colors shadow-sm">
                <i class="fa-solid fa-filter"></i>
            </button>
        </form>
    </div>
    
    <div class="overflow-x-auto min-h-[400px]">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider font-semibold border-b border-slate-100">
                    <th class="px-6 py-4">Appointment ID</th>
                    <th class="px-6 py-4">Patient Details</th>
                    <th class="px-6 py-4">Assigned Doctor</th>
                    <th class="px-6 py-4 border-l border-slate-100">Schedule</th>
                    <th class="px-6 py-4 text-center border-l border-slate-100">Status</th>
                    <th class="px-6 py-4 text-center border-l border-slate-100">Payment</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($appointments as $app)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <span class="font-bold text-slate-700">#{{ $app->id }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-full bg-slate-200 overflow-hidden shrink-0">
                                @if($app->patient && $app->patient->profile_image)
                                    <img src="{{ asset($app->patient->profile_image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-500 font-bold text-xs">
                                        {{ substr($app->patient->name ?? 'P', 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-slate-800">{{ $app->patient->name ?? 'Deleted User' }}</p>
                                <p class="text-[10px] text-slate-500">{{ $app->patient->mobile_no ?? '' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-bold text-slate-700"><i class="fa-solid fa-user-doctor text-slate-400 mr-1.5"></i>Dr. {{ $app->doctor->name ?? 'N/A' }}</p>
                        <p class="text-[10px] text-slate-500 ml-5">{{ $app->doctor->doctorProfile->specialization ?? '' }}</p>
                    </td>
                    <td class="px-6 py-4 border-l border-slate-100">
                        <p class="font-bold text-slate-800"><i class="fa-regular fa-calendar-days text-slate-400 mr-1.5"></i>{{ \Carbon\Carbon::parse($app->appointment_date)->format('d M, Y') }}</p>
                        <p class="text-xs text-slate-500 mt-1"><i class="fa-regular fa-clock text-slate-400 mr-1.5"></i>{{ $app->appointment_time }}</p>
                    </td>
                    <td class="px-6 py-4 text-center border-l border-slate-100">
                        @if($app->status === 'pending')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
                                <i class="fa-solid fa-circle-notch fa-spin mr-1.5 text-[10px]"></i> Pending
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
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200">
                                <i class="fa-solid fa-times-circle mr-1.5"></i> Cancelled
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center border-l border-slate-100">
                        @if($app->payment_status === 'paid')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-50 text-green-600 border border-green-200">
                                <i class="fa-solid fa-check-circle mr-1.5"></i> Paid
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-50 text-slate-500 border border-slate-200">
                                <i class="fa-solid fa-clock mr-1.5"></i> Pending
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                        <div class="bg-slate-50 inline-block p-5 rounded-full mb-3 border border-slate-100 shadow-inner">
                            <i class="fa-solid fa-calendar-xmark text-4xl text-slate-300"></i>
                        </div>
                        <p class="font-medium text-lg text-slate-600">No appointments found.</p>
                        <p class="text-sm">Adjust your status filter or wait for new bookings.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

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
            console.log("New Appointment Detected in Admin Dashboard:", e);
            
            // Audio alert
            const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
            audio.play().catch(err => console.log("Audio play blocked", err));

            // Reload the table without full page refresh
            try {
                const url = window.location.href.split('?')[0] + '?t=' + new Date().getTime();
                fetch(url, { 
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }, 
                    cache: 'no-store',
                    credentials: 'same-origin'
                }).then(response => response.text()).then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    const tbody = document.querySelector('tbody');
                    const newTbody = doc.querySelector('tbody');
                    if (tbody && newTbody) {
                        tbody.innerHTML = newTbody.innerHTML;
                    }
                });
            } catch (error) {
                console.error("Failed to fetch updated data:", error);
            }
        });
</script>

@endsection
