@php
    $brandLength = mb_strlen($brand);
    $sizeClass = $brandLength > 38 ? 'is-xl' : ($brandLength > 20 ? 'is-l' : '');
@endphp
<h1 class="pd-title {{ $sizeClass }} {{ $titleClass ?? '' }}" data-pd-title>
    <span class="pd-title__main">{!! $maskWords($brand) !!}</span>
    @if($service)<span class="pd-sr"> – </span><span class="pd-title__sub">{!! $maskWords($service, $brandWordCount) !!}</span>@endif
</h1>
