@props(['class' => '', 'padding' => 'p-6'])

<div {{ $attributes->merge(['class' => "bg-white rounded-xl shadow-md {$padding} {$class}"]) }}>
    {{ $slot }}
</div>
