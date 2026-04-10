<x-layouts.app>
    <x-slot:header>Service Records</x-slot:header>

    {{-- Filters --}}
    <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-6" x-data="{ status: '{{ request('status', '') }}' }">
        <p class="text-sm text-gray-500 flex-1">All vehicle service records</p>
        <form method="GET" action="{{ route('service-records.index') }}" class="flex items-center gap-2">
            <select name="status" x-model="status" @change="$el.form.submit()"
                    class="rounded-xl border border-gray-300 text-sm px-3 py-2 bg-white focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="diagnosed">Diagnosed</option>
                <option value="repairing">Repairing</option>
                <option value="done">Done</option>
            </select>
        </form>
    </div>

    <x-card padding="p-0">
        @if ($records->count())
            <x-table :headers="['Vehicle', 'KM', 'Gejala', 'Predicted Kerusakan', 'Waktu (min)', 'Status', 'Actions']">
                @foreach ($records as $record)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">
                            {{ $record->vehicle->merk ?? '-' }} {{ $record->vehicle->tipe_motor ?? '' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ number_format($record->km_tempuh) }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600 capitalize">{{ str_replace('_', ' ', $record->gejala_code) }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600 capitalize">{{ $record->predicted_kerusakan ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $record->predicted_waktu ?? '-' }}</td>
                        <td class="px-4 py-3"><x-badge :status="$record->status" /></td>
                        <td class="px-4 py-3">
                            <x-button variant="ghost" size="sm" href="{{ route('service-records.show', $record) }}">Detail</x-button>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="px-4 py-3 border-t border-gray-100">
                {{ $records->withQueryString()->links() }}
            </div>
        @else
            <div class="text-center py-16 text-gray-400">
                <svg class="w-14 h-14 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-sm">No service records found.</p>
            </div>
        @endif
    </x-card>
</x-layouts.app>
