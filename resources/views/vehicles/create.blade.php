<x-layouts.app>
    <x-slot:header>Add Vehicle</x-slot:header>

    <div class="max-w-2xl">
        <x-card>
            <h3 class="text-base font-semibold text-gray-800 mb-6">Vehicle Information</h3>

            <form method="POST" action="{{ route('vehicles.store') }}" x-data="{ loading: false }" @submit="loading = true" class="space-y-5">
                @csrf

                <x-input
                    label="Merk"
                    name="merk"
                    placeholder="e.g. Honda, Yamaha, Suzuki"
                    :required="true"
                    :error="$errors->first('merk')"
                />

                <x-input
                    label="Tipe Motor"
                    name="tipe_motor"
                    placeholder="e.g. CB150R, NMAX, Beat"
                    :required="true"
                    :error="$errors->first('tipe_motor')"
                />

                <x-select
                    label="Kategori"
                    name="kategori"
                    :options="['sport' => 'Sport', 'bebek' => 'Bebek', 'matic' => 'Matic']"
                    :required="true"
                    :error="$errors->first('kategori')"
                />

                <x-input
                    label="Tahun"
                    name="tahun"
                    type="number"
                    placeholder="e.g. 2022"
                    :required="true"
                    :error="$errors->first('tahun')"
                />

                <div class="flex items-center gap-3 pt-2">
                    <x-button type="submit" variant="primary" ::disabled="loading">
                        <template x-if="loading">
                            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        </template>
                        <span x-text="loading ? 'Saving...' : 'Save Vehicle'"></span>
                    </x-button>
                    <x-button variant="secondary" href="{{ route('vehicles.index') }}">Cancel</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>
