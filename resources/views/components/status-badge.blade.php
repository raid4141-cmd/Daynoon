@php
    $color = match($color ?? 'gray') {
        'green' => 'badge-green',
        'red' => 'badge-red',
        'yellow' => 'badge-yellow',
        'blue' => 'badge-blue',
        default => 'badge-gray',
    };
@endphp
<span {{ $attributes->merge(['class' => $color]) }}>{{ $slot }}</span>
