<nav class="page-tabs" aria-label="{{ $label }}">
    @foreach($tabs as $key => $tab)
        <a class="{{ $current === $key ? 'is-on' : '' }}" href="{{ $tab['href'] }}" @if($current === $key) aria-current="page" @endif>{{ $tab['label'] }}</a>
    @endforeach
</nav>
