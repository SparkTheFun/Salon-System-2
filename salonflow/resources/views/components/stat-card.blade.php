@props(['label', 'value', 'trend' => null])
<article {{ $attributes->merge(['class' => 'card kpi']) }}><div class="kpi-label">{{ $label }}</div><div class="kpi-value">{{ $value }}</div>@if($trend)<div class="trend">{{ $trend }}</div>@endif</article>
