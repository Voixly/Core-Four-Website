@php($turnstileSiteKey = (string) config('services.turnstile.site_key'))
@if($turnstileSiteKey !== '')
    <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}" data-action="{{ $action }}"></div>
@endif
