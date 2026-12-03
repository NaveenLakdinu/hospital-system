<x-app-layout staff-portal="doctor">
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Send Medicine Note to Pharmacy</h2>
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-8">
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <a href="{{ route('doctor.dashboard') }}" class="text-sm font-medium text-emerald-700">Back to Doctor Dashboard</a>

            @if (session('success'))
                <p role="status" class="mt-4 text-sm text-emerald-700">{{ session('success') }}</p>
            @endif

            @if ($appointments->isEmpty() || $medicines->isEmpty())
                <p class="mt-4 text-sm text-gray-600">An appointment and an inventory medicine are required to send a note.</p>
            @else
                <form method="POST" action="{{ route('doctor.prescribe.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <x-input-label for="appointment_id" value="Appointment" />
                        <select id="appointment_id" name="appointment_id" required class="mt-1 w-full rounded-md border-gray-300">
                            <option value="">Select an appointment</option>
                            @foreach ($appointments as $appointment)
                                <option value="{{ $appointment->id }}" @selected((string) old('appointment_id', request('appointment')) === (string) $appointment->id)>
                                    {{ $appointment->patient->name }} · {{ $appointment->appointment_number }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('appointment_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="medicine_id" value="Medicine" />
                        <select id="medicine_id" name="medicine_id" required class="mt-1 w-full rounded-md border-gray-300">
                            <option value="">Select a medicine</option>
                            @foreach ($medicines as $medicine)
                                <option value="{{ $medicine->id }}" @selected((string) old('medicine_id') === (string) $medicine->id)>
                                    {{ $medicine->name }} · {{ $medicine->dosage_form }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('medicine_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="quantity" value="Quantity" />
                        <x-text-input id="quantity" name="quantity" type="number" class="mt-1 w-full" min="1" :value="old('quantity')" required />
                        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="instructions" value="Instructions" />
                        <textarea id="instructions" name="instructions" maxlength="2000" class="mt-1 w-full rounded-md border-gray-300">{{ old('instructions') }}</textarea>
                        <x-input-error :messages="$errors->get('instructions')" class="mt-2" />
                    </div>
                    <x-primary-button>Send to Pharmacy</x-primary-button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
