<div role="dialog" aria-modal="true" aria-labelledby="{{ $labelledby ?? 'modal-title' }}" {{ $attributes->merge(['class' => 'modal']) }}>{{ $slot }}</div>
