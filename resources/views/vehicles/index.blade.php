<x-layouts.app>
    <x-slot:header>Vehicles</x-slot:header>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <p class="text-sm text-gray-500">Manage all registered vehicles</p>
        <x-button variant="primary" href="{{ route('vehicles.create') }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add Vehicle
        </x-button>
    </div>

    <x-card padding="p-0">
        @if ($vehicles->count())
            <x-table :headers="['#', 'Merk', 'Tipe Motor', 'Kategori', 'Tahun', 'Actions']">
                @foreach ($vehicles as $i => $vehicle)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm text-gray-400">{{ $vehicles->firstItem() + $i }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">{{ $vehicle->merk }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $vehicle->tipe_motor }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize
                                {{ $vehicle->kategori === 'sport' ? 'bg-red-100 text-red-700' : ($vehicle->kategori === 'matic' ? 'bg-purple-100 text-purple-700' : 'bg-orange-100 text-orange-700') }}">
                                {{ $vehicle->kategori }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $vehicle->tahun }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <x-button variant="ghost" size="sm" href="{{ route('vehicles.show', $vehicle) }}">View</x-button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="px-4 py-3 border-t border-gray-100">
                {{ $vehicles->links() }}
            </div>
        @else
            <div class="text-center py-16 text-gray-400">
                <svg class="w-14 h-14 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 4h8m-8 4h4M4 4h16a1 1 0 011 1v14a1 1 0 01-1 1H4a1 1 0 01-1-1V5a1 1 0 011-1z"/></svg>
                <p class="text-sm mb-4">No vehicles registered yet.</p>
                <x-button variant="primary" size="sm" href="{{ route('vehicles.create') }}">Add Your First Vehicle</x-button>
            </div>
        @endif
    </x-card>
</x-layouts.app>
