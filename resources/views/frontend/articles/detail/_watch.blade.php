@if(count($videos))
    <button type="button" class="pd-watch {{ $watchClass ?? '' }}" data-pd-video="{{ $videos[0]['id'] }}" data-pd-vertical="{{ $videos[0]['vertical'] ? 1 : 0 }}" data-pd-title="{{ $videos[0]['title'] ?: $title }}">
        <span class="pd-watch__icon" aria-hidden="true"></span>
        <span>{{ $watchLabel ?? ($ar ? 'شاهد الفيديو' : 'Watch the video') }}</span>
    </button>
@endif
