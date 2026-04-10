<x-layouts.app>
    <x-slot:header>New Diagnosis</x-slot:header>

    <div class="max-w-2xl">
        <x-card>
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-800">Run Diagnosis</h3>
                    <p class="text-xs text-gray-400">Select a vehicle and describe symptoms for AI analysis</p>
                </div>
            </div>

            <form method="POST" action="{{ route('diagnosis.store') }}" x-data="{ loading: false }" @submit="loading = true" class="space-y-5">
                @csrf

                <x-select
                    label="Vehicle"
                    name="vehicle_id"
                    :options="$vehicles"
                    :required="true"
                    :error="$errors->first('vehicle_id')"
                    placeholder="— Select Vehicle —"
                />

                <x-input
                    label="Kilometer Tempuh (KM)"
                    name="km"
                    type="number"
                    placeholder="e.g. 33098"
                    :required="true"
                    :error="$errors->first('km')"
                />

                <x-select
                    label="Gejala (Symptom)"
                    name="gejala"
                    :options="[
                        'tenaga_melemah'  => 'Tenaga Melemah',
                        'starter_lemah'   => 'Starter Lemah',
                        'mesin_tersendat' => 'Mesin Tersendat',
                        'suara_kasar'     => 'Suara Kasar',
                    ]"
                    :required="true"
                    :error="$errors->first('gejala')"
                    placeholder="— Select Symptom —"
                />

                <div class="bg-blue-50 border border-blue-200 rounded-xl px-4 py-3 text-sm text-blue-700">
                    <strong>Note:</strong> The diagnosis will be processed by the AI engine. This may take a few seconds.
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-button type="submit" variant="primary" ::disabled="loading">
                        <template x-if="loading">
                            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        </template>
                        <span x-text="loading ? 'Analyzing...' : 'Run Diagnosis'"></span>
                    </x-button>
                    <x-button variant="secondary" href="{{ route('dashboard') }}">Cancel</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>
