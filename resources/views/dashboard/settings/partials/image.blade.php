{{-- A picture to replace: $key, $label, $hint, $ground (what it stands on: light, dark, tab, badge or photo) --}}
<div class="set-image is-{{ $ground }}" data-picture>
    <label for="f-{{ $key }}">
        <span class="set-image__stage">
            @if($ground === 'tab')<span class="set-tab"><img src="{{ $value($key) ? asset($value($key)) : '' }}" alt=""><bdi>{{ $value('website_name', 'en') }}</bdi><i aria-hidden="true">×</i></span>
            @else<img src="{{ $value($key) ? asset($value($key)) : '' }}" alt="">@endif
            <span class="set-image__do"><i class="fa fa-camera" aria-hidden="true"></i> {{ $t('Change', 'غيّر') }}</span>
        </span>
        <b>{{ $label }}</b>@if($hint)<small>{{ $hint }}</small>@endif
    </label>
    <input type="file" accept="image/*" id="f-{{ $key }}" name="images[{{ $key }}]" data-find="{{ $label }}">
    <button type="button" class="set-image__undo" hidden>{{ $t('Keep the old picture', 'سيب الصورة القديمة') }}</button>
    @error($key)<p class="text-danger">{{ $message }}</p>@enderror
</div>
