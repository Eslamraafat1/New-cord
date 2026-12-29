{{-- One social account: $network; $extra = position in the added ones, or null for the eight the site has; $url, $name --}}
@php
    [$title, , $icon, $colour] = \App\Support\SocialLinks::NETWORKS[$network];
    $input = $extra === null ? $network : "social_extra[$extra][url]";
    $id = $extra === null ? "f-$network" : "f-social-$extra";
@endphp
<li class="set-net" data-net="{{ $network }}" style="--brand: {{ $colour }}" @if($extra === null && trim($url) === '') hidden @endif>
    <span class="set-net__icon" aria-hidden="true">@include('dashboard.settings.partials.network-icon')</span>
    @if($network === 'other')
        <input class="set-in" type="text" dir="auto" maxlength="60" name="social_extra[{{ $extra }}][name]" value="{{ $name ?? '' }}" placeholder="{{ $t('Name of the link', 'اسم اللينك') }}" aria-label="{{ $t('Name of the link', 'اسم اللينك') }}">
    @else<label for="{{ $id }}">{{ $title }}</label>@endif
    <a target="_blank" rel="noopener noreferrer" data-visit="{{ $input }}" hidden>{{ $t('Open', 'افتح') }}<span class="sr-only"> {{ $title }}</span> <i class="fa fa-external-link" aria-hidden="true"></i></a>
    <button type="button" class="set-remove" data-net-remove title="{{ $t('Remove', 'احذف') }}" aria-label="{{ $t('Remove', 'احذف') }} {{ $title }}"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
    @if($extra !== null)<input type="hidden" name="social_extra[{{ $extra }}][network]" value="{{ $network }}">@endif
    <input class="set-in" type="text" inputmode="url" dir="ltr" id="{{ $id }}" name="{{ $input }}" value="{{ $url }}" placeholder="https://" @if($network === 'other') aria-label="{{ $t('Link', 'اللينك') }}" @endif data-net-url @if($extra !== null) pattern="(https?://)?[^\s&lt;&gt;&quot;]+\.[^\s&lt;&gt;&quot;]+" title="{{ $t('Paste the whole link, for example https://example.com/page', 'الصق اللينك كله، زي https://example.com/page') }}" @endif data-find="{{ $title }}">
</li>
