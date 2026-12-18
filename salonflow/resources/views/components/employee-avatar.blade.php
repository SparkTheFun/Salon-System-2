@props(['name'])
<span class="dot" aria-label="{{ $name }}">{{ strtoupper(substr($name, 0, 1)) }}</span>
