@extends('layouts.admin')

@section('title', 'Manage Patients')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
        <h3 class="text-lg font-bold text-slate-800"><i class="fa-solid fa-hospital-user text-emerald-500 mr-2"></i>Registered Patients Database</h3>
        <span class="text-xs font-semibold bg-white border border-slate-200 px-3 py-1 rounded-full text-slate-500 shadow-sm">Total: {{ $patients->count() }}</span>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider font-semibold border-b border-slate-100">
                    <th class="px-6 py-4">Patient Info</th>
                    <th class="px-6 py-4">Contact Details</th>
                    <th class="px-6 py-4">Health Profile</th>
                    <th class="px-6 py-4 text-center">Total Visits</th>
                    <th class="px-6 py-4 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($patients as $patient)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-emerald-50 overflow-hidden shrink-0 border border-emerald-100 shadow-sm flex items-center justify-center text-emerald-600 font-bold text-lg">
                                @if($patient->profile_image)
                                    <img src="{{ asset($patient->profile_image) }}" class="w-full h-full object-cover">
                                @else
                                    {{ substr($patient->name, 0, 1) }}
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-slate-800">{{ $patient->name }}</p>
                                <p class="text-[10px] uppercase font-bold text-slate-500 mt-0.5 tracking-wider">Patient ID: #{{ $patient->id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-600">
                        <p class="mb-1"><i class="fa-regular fa-envelope w-4 text-slate-400"></i> {{ $patient->email }}</p>
                        <p class="text-xs"><i class="fa-solid fa-phone w-4 text-slate-400"></i> {{ $patient->mobile_no ?? 'Not provided' }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <span class="inline-block px-2 py-1 bg-slate-100 text-slate-600 text-xs rounded border border-slate-200">
                                Age: <span class="font-bold">{{ $patient->age ?? 'N/A' }}</span>
                            </span>
                            <span class="inline-block px-2 py-1 bg-red-50 text-red-600 text-xs rounded border border-red-100">
                                Blood: <span class="font-bold">{{ $patient->patientProfile->blood_group ?? 'N/A' }}</span>
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-block bg-indigo-50 text-indigo-700 font-bold px-3 py-1 rounded-full border border-indigo-100">
                            {{ $patient->total_visits ?? 0 }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] uppercase font-bold tracking-wider bg-emerald-50 text-emerald-600 border border-emerald-200">
                            Active User
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                        <div class="bg-slate-50 inline-block p-4 rounded-full mb-3 border border-slate-100">
                            <i class="fa-solid fa-users-slash text-3xl text-slate-400"></i>
                        </div>
                        <p class="font-medium text-lg">No patients found in the system.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
