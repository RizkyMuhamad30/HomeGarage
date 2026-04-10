@props([
    'label' => '',
    'name',
    'options' => [],
    'selected' => '',
    'placeholder' => '— Select —',
    'required' => false,
    'error' => null,
])

<div>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-1.5">
            {{ $label }}
            @if ($required)<span class="text-red-500">*</span>@endif
        </label>
    @endif
    <select
        name="{{ $name }}"
        id="{{ $name }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'w-full rounded-xl border ' . ($error ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500') . ' shadow-sm px-4 py-2.5 text-sm text-gray-800 bg-white transition focus:outline-none focus:ring-2']) }}
    >
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $key => $val)
            <option value="{{ $key }}" {{ old($name, $selected) == $key ? 'selected' : '' }}>{{ $val }}</option>
        @endforeach
    </select>
    @if ($error)
        <p class="mt-1 text-xs text-red-500">{{ $error }}</p>
    @endif
</div>
