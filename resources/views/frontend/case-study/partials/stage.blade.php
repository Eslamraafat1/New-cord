{{--
    Media stage shared by the case-study listing and detail pages.
    Header images are a mix of wide banners, photos and transparent logos, so the
    frame always takes the image's own aspect ratio (nothing is cropped or
    letterboxed) and sits on an ambient, blurred wash of the same picture.
    Transparent formats (png/svg/gif) are treated as logos and get a light plate.

    @param string|null $path   storage path of the image
    @param string      $alt    alt text
    @param bool        $eager  load eagerly (above the fold)
    @param string      $class  extra classes on the stage
    @param string      $initial fallback letter when there is no image
    @param bool        $amb    draw the blurred ambient wash (default true)
--}}
@php
    $stagePath = $path ?? null;
    $stage = null;
    if ($stagePath) {
        $stageFile = public_path('storage/' . $stagePath);
        $stageSize = is_file($stageFile) ? @getimagesize($stageFile) : false;
        $stageExt = strtolower(pathinfo($stagePath, PATHINFO_EXTENSION));
        $stage = [
            // A pre-encoded .webp sibling is a fraction of the size of the original.
            'src' => asset('storage/' . $stagePath . (is_file($stageFile . '.webp') ? '.webp' : '')),
            'w' => $stageSize[0] ?? null,
            'h' => $stageSize[1] ?? null,
            'logo' => in_array($stageExt, ['png', 'svg', 'gif'], true),
        ];
        $stage['ar'] = ($stage['w'] && $stage['h']) ? round($stage['w'] / $stage['h'], 4) : 1.6;
    }
    $stageEager = !empty($eager);
@endphp
<span class="cs-stage {{ $stage ? ($stage['logo'] ? 'cs-stage--logo' : 'cs-stage--photo') : 'cs-stage--empty' }} {{ $class ?? '' }}" style="--ar: {{ $stage['ar'] ?? 1.6 }}">
    @if($stage)
        @if(!$stage['logo'] && ($amb ?? true))
            <span class="cs-stage__amb" style="background-image: url('{{ $stage['src'] }}')" aria-hidden="true"></span>
        @endif
        <span class="cs-stage__frame"><img src="{{ $stage['src'] }}" alt="{{ $alt ?? '' }}" @if($stage['w']) width="{{ $stage['w'] }}" height="{{ $stage['h'] }}" @endif loading="{{ $stageEager ? 'eager' : 'lazy' }}" decoding="async" @if($stageEager) fetchpriority="high" @endif></span>
    @else
        <span class="cs-stage__fallback" aria-hidden="true">{{ $initial ?? 'C' }}</span>
    @endif
</span>
