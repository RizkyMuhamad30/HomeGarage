<x-layouts.app>
    <x-slot:header>Diagnosis Result</x-slot:header>

    <div class="max-w-3xl space-y-6">
        {{-- Result Card --}}
        <x-card class="relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-green-400 to-blue-500"></div>

            <div class="flex items-center gap-3 mb-6 pt-2">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-800">Diagnosis Complete</h3>
                    <p class="text-xs text-gray-400">AI has analyzed the vehicle symptoms</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div class="bg-blue-50 rounded-xl p-4">
                    <p class="text-xs text-blue-500 font-medium uppercase tracking-wider mb-1">Predicted Kerusakan</p>
                    <p class="text-lg font-bold text-blue-800 capitalize">{{ $record->predicted_kerusakan ?? 'N/A' }}</p>
                </div>
                <div class="bg-indigo-50 rounded-xl p-4">
                    <p class="text-xs text-indigo-500 font-medium uppercase tracking-wider mb-1">Estimated Service Time</p>
                    <p class="text-lg font-bold text-indigo-800">{{ $record->predicted_waktu ?? '—' }} <span class="text-sm font-normal">minutes</span></p>
                </div>
            </div>

            {{-- Vehicle & Input Summary --}}
            <div class="border-t border-gray-100 pt-4">
                <h4 class="text-sm font-semibold text-gray-600 mb-3">Input Summary</h4>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs">Vehicle</p>
                        <p class="font-medium text-gray-800">{{ $record->vehicle->merk }} {{ $record->vehicle->tipe_motor }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Kategori</p>
                        <p class="font-medium text-gray-800 capitalize">{{ $record->vehicle->kategori }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">KM Tempuh</p>
                        <p class="font-medium text-gray-800">{{ number_format($record->km_tempuh) }} km</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Gejala</p>
                        <p class="font-medium text-gray-800 capitalize">{{ str_replace('_', ' ', $record->gejala_code) }}</p>
                    </div>
                </div>
            </div>
        </x-card>

        {{-- Actions --}}
        <div class="flex items-center gap-3">
            @if ($record->status === 'diagnosed')
                <form method="POST" action="{{ route('service-records.update-status', $record->id) }}" x-data="{ confirming: false }">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="repairing">
                    <template x-if="!confirming">
                        <x-button type="button" variant="warning" @click="confirming = true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Start Repair
                        </x-button>
                    </template>
                    <template x-if="confirming">
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-600">Confirm?</span>
                            <x-button type="submit" variant="warning" size="sm">Yes, Start</x-button>
                            <x-button type="button" variant="ghost" size="sm" @click="confirming = false">Cancel</x-button>
                        </div>
                    </template>
                </form>
            @endif
            <x-button variant="secondary" href="{{ route('service-records.index') }}">
                ← Back to Records
            </x-button>
        </div>
    </div>
</x-layouts.app>
