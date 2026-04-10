@props(['status'])

@php
    $styles = [
        'pending'   => 'bg-gray-100 text-gray-600',
        'diagnosed' => 'bg-blue-100 text-blue-700',
        'repairing' => 'bg-yellow-100 text-yellow-700',
        'done'      => 'bg-green-100 text-green-700',
    ];

    $class = $styles[$status] ?? 'bg-gray-100 text-gray-600';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {$class}"]) }}>
    {{ $slot->isEmpty() ? $status : $slot }}
</span>
