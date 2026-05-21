@extends('layouts.admin')

@section('title', 'Manage Doctors')

@section('content')

@if (session('success'))
    <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl text-sm font-medium border border-emerald-200 flex items-center shadow-sm mb-6">
        <i class="fa-solid fa-check-circle mr-2 text-emerald-500 text-lg"></i> {{ session('success') }}
    </div>
@endif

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
                    <th class="px-6 py-4">Consultation Fee</th>
                    <th class="px-6 py-4 text-center">System Access</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($doctors as $doctor)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-slate-100 overflow-hidden shrink-0 border border-slate-200 shadow-sm">
                                @if($doctor->profile_image)
                                    <img src="{{ asset($doctor->profile_image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-primary font-bold text-base bg-blue-50">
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
                        <p><i class="fa-regular fa-envelope mr-1.5 text-slate-400"></i>{{ $doctor->email }}</p>
                    </td>
                    <td class="px-6 py-4 font-semibold text-slate-700">
                        {{ $doctor->doctorProfile->specialization ?? 'Not Set' }}
                    </td>
                    <td class="px-6 py-4 font-bold text-emerald-600">
                        ₹{{ $doctor->doctorProfile->fees ?? '0' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($doctor->is_approved)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                <i class="fa-solid fa-shield-check mr-1.5"></i> Approved
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200">
                                <i class="fa-solid fa-lock mr-1.5"></i> Blocked/Pending
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <form action="{{ route('admin.doctor.toggle-approve', $doctor->id) }}" method="POST" class="inline-block">
                            @csrf
                            @if($doctor->is_approved)
                                <button type="submit" onclick="return confirm('Are you sure you want to pause/block this doctor\'s access?')" class="bg-red-50 text-red-600 hover:bg-red-500 hover:text-white px-3 py-1.5 rounded-lg transition-colors font-medium text-xs border border-red-200 hover:border-red-500 flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-ban"></i> Block Access
                                </button>
                            @else
                                <button type="submit" onclick="return confirm('Are you sure you want to approve this doctor?')" class="bg-primary hover:bg-primaryDark text-white px-3 py-1.5 rounded-lg transition-colors font-medium text-xs flex items-center justify-center gap-1.5 shadow-sm shadow-primary/30">
                                    <i class="fa-solid fa-check"></i> Approve Doctor
                                </button>
                            @endif
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                        <div class="bg-slate-50 inline-block p-4 rounded-full mb-3 border border-slate-100">
                            <i class="fa-solid fa-user-doctor text-3xl text-slate-400"></i>
                        </div>
                        <p class="font-medium text-lg">No doctors registered yet.</p>
                        <p class="text-sm">When doctors register, they will appear here for your approval.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
