@props(['status' => 'default'])
<span {{ $attributes->merge(['class' => 'status ' . $status]) }} role="status">{{ $slot }}</span>
