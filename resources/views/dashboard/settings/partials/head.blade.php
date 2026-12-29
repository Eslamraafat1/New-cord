<div class="set-head">
    <h1>{{ $title }}</h1>
    @if($url)<a class="btn btn-secondary" href="{{ $url }}" target="_blank" rel="noopener">{{ $t('See it on the site', 'شوفها على الموقع') }} <i class="fa fa-external-link" aria-hidden="true"></i></a>@endif
    <p>{{ $about }}</p>
</div>
