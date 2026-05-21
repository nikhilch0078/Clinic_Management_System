
{{-- <tr class="hover:bg-slate-50/50 transition-colors"> --}}
<tr id="appointment-row-{{ $appointment->id }}" class="hover:bg-slate-50/50 transition-colors">

    <!-- Patient -->
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">

            <div class="h-10 w-10 rounded-full bg-slate-200 overflow-hidden flex-shrink-0">

                @if($appointment->patient && $appointment->patient->profile_image)

                    <img src="{{ asset($appointment->patient->profile_image) }}"
                         class="w-full h-full object-cover">

                @else

                    <div class="w-full h-full bg-emerald-100 flex items-center justify-center text-emerald-600 font-bold">
                        {{ substr($appointment->patient->name ?? 'P', 0, 1) }}
                    </div>

                @endif

            </div>

            <div>
                <p class="font-bold text-slate-800">
                    {{ $appointment->patient->name ?? 'Unknown' }}
                </p>
            </div>

        </div>
    </td>

    <!-- Date -->
    <td class="px-6 py-4 border-l border-slate-100">

        <p class="font-semibold text-slate-800">
            <i class="fa-regular fa-calendar text-slate-400 mr-2"></i>

            {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M, Y') }}
        </p>

        <p class="text-xs text-slate-500 mt-1">
            <i class="fa-regular fa-clock text-slate-400 mr-2"></i>

            {{ $appointment->appointment_time }}
        </p>

    </td>

    <!-- Health -->
    <td class="px-6 py-4 border-l border-slate-100">

        <p class="text-xs text-slate-600">
            Age:
            <span class="font-semibold">
                {{ $appointment->patient->patientProfile->age ?? 'N/A' }}
            </span>
        </p>

        <p class="text-xs text-slate-600 mt-1">
            Blood:
            <span class="font-semibold text-red-500">
                {{ $appointment->patient->patientProfile->blood_group ?? 'N/A' }}
            </span>
        </p>

    </td>

    <!-- Status -->
    <td class="px-6 py-4 border-l border-slate-100">

        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
            Pending
        </span>

    </td>

    <!-- Prescription -->
    <td class="px-6 py-4 border-l border-slate-100 text-center">

        <p class="text-xs text-slate-400">-</p>

    </td>

    <!-- Actions -->
    <td class="px-6 py-4 border-l border-slate-100">

        <div class="flex gap-2 justify-center">

            <form action="{{ route('doctor.appointments.status', $appointment->id) }}"
                  method="POST">

                @csrf

                <input type="hidden" name="status" value="accepted">

                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-lg transition-colors">

                    <i class="fa-solid fa-check"></i>

                </button>

            </form>

        </div>

    </td>

</tr>
