<x-layouts.app>
    <x-slot:header>Dashboard</x-slot:header>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @php
            $stats = [
                ['label' => 'Total Vehicles',    'value' => $totalVehicles,    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 4h8m-8 4h4M4 4h16a1 1 0 011 1v14a1 1 0 01-1 1H4a1 1 0 01-1-1V5a1 1 0 011-1z"/>', 'color' => 'blue'],
                ['label' => 'Service Records',   'value' => $totalRecords,     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>', 'color' => 'indigo'],
                ['label' => 'Diagnosed Today',   'value' => $diagnosedToday,   'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>', 'color' => 'green'],
                ['label' => 'Completed',         'value' => $completedServices,'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>', 'color' => 'emerald'],
            ];
        @endphp

        @foreach ($stats as $stat)
            <x-card class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-{{ $stat['color'] }}-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-{{ $stat['color'] }}-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $stat['icon'] !!}</svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $stat['value'] }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $stat['label'] }}</p>
                </div>
            </x-card>
        @endforeach
    </div>

    {{-- Recent Service Records --}}
    <x-card>
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-gray-800">Recent Service Records</h3>
            <x-button variant="ghost" size="sm" href="{{ route('service-records.index') }}">View All →</x-button>
        </div>

        @if ($recentRecords->count())
            <x-table :headers="['Vehicle', 'Gejala', 'Kerusakan', 'Status', 'Date']">
                @foreach ($recentRecords as $record)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">
                            {{ $record->vehicle->merk ?? '-' }} {{ $record->vehicle->tipe_motor ?? '' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ str_replace('_', ' ', $record->gejala_code) }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $record->predicted_kerusakan ?? '-' }}</td>
                        <td class="px-4 py-3"><x-badge :status="$record->status" /></td>
                        <td class="px-4 py-3 text-sm text-gray-400">{{ $record->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <div class="text-center py-12 text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="text-sm">No service records yet.</p>
            </div>
        @endif
    </x-card>
</x-layouts.app>
