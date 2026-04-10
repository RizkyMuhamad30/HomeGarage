<x-layouts.app>
    <x-slot:header>Service Record Detail</x-slot:header>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-6xl">
        {{-- LEFT: Prediction Result --}}
        <div class="space-y-4">
            <x-card>
                <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    ML Prediction
                </h3>

                <div class="space-y-3">
                    <div class="bg-blue-50 rounded-xl p-4">
                        <p class="text-xs text-blue-500 font-medium uppercase tracking-wider mb-1">Predicted Kerusakan</p>
                        <p class="text-lg font-bold text-blue-800 capitalize">{{ $record->predicted_kerusakan ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-indigo-50 rounded-xl p-4">
                        <p class="text-xs text-indigo-500 font-medium uppercase tracking-wider mb-1">Predicted Waktu</p>
                        <p class="text-lg font-bold text-indigo-800">{{ $record->predicted_waktu ?? '—' }} <span class="text-sm font-normal">minutes</span></p>
                    </div>
                </div>
            </x-card>

            <x-card>
                <h3 class="text-sm font-semibold text-gray-600 mb-3">Vehicle & Service Info</h3>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Vehicle</dt>
                        <dd class="font-medium text-gray-800">{{ $record->vehicle->merk }} {{ $record->vehicle->tipe_motor }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Kategori</dt>
                        <dd class="font-medium text-gray-800 capitalize">{{ $record->vehicle->kategori }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Tahun</dt>
                        <dd class="font-medium text-gray-800">{{ $record->vehicle->tahun }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-400">KM Tempuh</dt>
                        <dd class="font-medium text-gray-800">{{ number_format($record->km_tempuh) }} km</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Gejala</dt>
                        <dd class="font-medium text-gray-800 capitalize">{{ str_replace('_', ' ', $record->gejala_code) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Status</dt>
                        <dd><x-badge :status="$record->status" /></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Created</dt>
                        <dd class="font-medium text-gray-800">{{ $record->created_at->format('d M Y, H:i') }}</dd>
                    </div>
                </dl>
            </x-card>

            {{-- Status Update Actions --}}
            @if (in_array($record->status, ['diagnosed', 'repairing']))
                <x-card>
                    <h3 class="text-sm font-semibold text-gray-600 mb-3">Update Status</h3>
                    <form method="POST" action="{{ route('service-records.update-status', $record->id) }}" x-data="{ confirming: false }">
                        @csrf
                        @method('PATCH')

                        @if ($record->status === 'diagnosed')
                            <input type="hidden" name="status" value="repairing">
                            <template x-if="!confirming">
                                <x-button type="button" variant="warning" class="w-full" @click="confirming = true">
                                    Start Repair
                                </x-button>
                            </template>
                        @elseif ($record->status === 'repairing')
                            <input type="hidden" name="status" value="done">
                            <template x-if="!confirming">
                                <x-button type="button" variant="success" class="w-full" @click="confirming = true">
                                    Mark as Done
                                </x-button>
                            </template>
                        @endif

                        <template x-if="confirming">
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-600">Are you sure?</span>
                                <x-button type="submit" variant="primary" size="sm">Yes</x-button>
                                <x-button type="button" variant="ghost" size="sm" @click="confirming = false">No</x-button>
                            </div>
                        </template>
                    </form>
                </x-card>
            @endif
        </div>

        {{-- RIGHT: Validation Form --}}
        <div>
            <x-card>
                <h3 class="text-base font-semibold text-gray-800 mb-1 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Mechanic Validation
                </h3>
                <p class="text-xs text-gray-400 mb-6">Compare and correct ML prediction with actual results</p>

                @if ($record->validated_by_mechanic)
                    {{-- Already Validated --}}
                    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4">
                        <p class="text-sm text-green-700 font-medium">✓ This record has been validated</p>
                    </div>
                    <div class="space-y-3">
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Actual Kerusakan</p>
                            <p class="text-lg font-bold text-gray-800 capitalize">{{ $record->actual_kerusakan ?? '-' }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Actual Waktu</p>
                            <p class="text-lg font-bold text-gray-800">{{ $record->actual_waktu ?? '-' }} <span class="text-sm font-normal">minutes</span></p>
                        </div>

                        {{-- Accuracy Comparison --}}
                        @if ($record->predicted_kerusakan && $record->actual_kerusakan)
                            <div class="border-t border-gray-200 pt-3">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Accuracy</p>
                                <div class="flex items-center gap-2">
                                    @if (strtolower($record->predicted_kerusakan) === strtolower($record->actual_kerusakan))
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            Prediction Match
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Prediction Mismatch
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    {{-- Validation Form --}}
                    <form method="POST" action="{{ route('service-records.validate', $record->id) }}" x-data="{ loading: false }" @submit="loading = true" class="space-y-5">
                        @csrf
                        @method('PATCH')

                        <x-input
                            label="Actual Kerusakan"
                            name="actual_kerusakan"
                            placeholder="e.g. injektor, busi, oli"
                            :value="$record->actual_kerusakan"
                            :required="true"
                            :error="$errors->first('actual_kerusakan')"
                        />

                        <x-input
                            label="Actual Waktu (minutes)"
                            name="actual_waktu"
                            type="number"
                            placeholder="e.g. 45"
                            :value="$record->actual_waktu"
                            :required="true"
                            :error="$errors->first('actual_waktu')"
                        />

                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
                            <input type="checkbox" name="validated_by_mechanic" id="validated_by_mechanic" value="1" required
                                   class="mt-0.5 h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="validated_by_mechanic" class="text-sm text-gray-700">
                                I confirm the actual results above are correct
                                <span class="text-red-500">*</span>
                            </label>
                        </div>

                        @if ($errors->first('validated_by_mechanic'))
                            <p class="text-xs text-red-500">{{ $errors->first('validated_by_mechanic') }}</p>
                        @endif

                        <x-button type="submit" variant="success" class="w-full" ::disabled="loading">
                            <template x-if="loading">
                                <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            </template>
                            <span x-text="loading ? 'Submitting...' : 'Submit Validation'"></span>
                        </x-button>
                    </form>
                @endif
            </x-card>
        </div>
    </div>

    <div class="mt-6">
        <x-button variant="secondary" href="{{ route('service-records.index') }}">← Back to Records</x-button>
    </div>
</x-layouts.app>
