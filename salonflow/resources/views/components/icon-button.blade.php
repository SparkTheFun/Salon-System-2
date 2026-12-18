<button aria-label="{{ $label ?? 'Action' }}" {{ $attributes->merge(['type' => 'button', 'class' => 'icon-button']) }}>{{ $slot }}</button>
