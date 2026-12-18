<details {{ $attributes->merge(['class' => 'dropdown']) }}><summary>{{ $label ?? 'Options' }}</summary><div class="dropdown-menu">{{ $slot }}</div></details>
