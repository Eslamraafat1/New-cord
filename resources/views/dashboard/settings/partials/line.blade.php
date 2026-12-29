{{-- One value, the same in both languages: $key, $label, $icon, $mode (tel, email or url) --}}
<div class="set-field set-line">
    <label for="f-{{ $key }}">{{ $label }}</label>
    <i class="fa fa-{{ $icon }}" aria-hidden="true"></i>
    <input class="set-in" type="text" inputmode="{{ $mode }}" dir="ltr" id="f-{{ $key }}" name="{{ $key }}" value="{{ $value($key) }}" data-find="{{ $label }}">
</div>
