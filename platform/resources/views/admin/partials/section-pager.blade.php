@php
    $keys = array_keys($sections);
    $index = array_search($section, $keys, true);
    $prev = $index > 0 ? $keys[$index - 1] : null;
    $next = $index !== false && $index < count($keys) - 1 ? $keys[$index + 1] : null;
@endphp
<div class="section-pager">
    @if($prev)
        <a class="btn btn-ghost" href="{{ $url($prev) }}">{{ $sections[$prev] }}</a>
    @else
        <span></span>
    @endif
    @if($next)
        <a class="btn" href="{{ $url($next) }}">{{ $sections[$next] }}</a>
    @endif
</div>
