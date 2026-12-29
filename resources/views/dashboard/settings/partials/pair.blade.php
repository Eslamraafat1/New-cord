{{-- One text in English and Arabic: $key, $label (null = none), optional $hint, $type (line, text or rich), $find --}}
@php
    $type ??= 'line';
    $find ??= $label;
@endphp
<div class="set-field" @if($label) role="group" aria-label="{{ $label }}" @endif>
    @if($label)<p class="set-label">{{ $label }}@if($hint ?? null)<small>{{ $hint }}</small>@endif</p>@endif
    <div class="set-duo">
        @foreach($sides as $side => $sideName)
            @php($attributes = new \Illuminate\View\ComponentAttributeBag(['class' => 'set-in', 'id' => "f-$key-$side", 'name' => "{$key}[$side]", 'dir' => $side === 'ar' ? 'rtl' : 'ltr', 'aria-label' => "$find ($sideName)", 'data-find' => "$find ($sideName)"]))
            <div class="set-side-field">
                <span aria-hidden="true">{{ $side === 'ar' ? 'ع' : 'EN' }}</span>
                @if($type === 'line')<input type="text" {{ $attributes }} value="{{ $value($key, $side) }}">
                @else<textarea rows="3" {{ $attributes }} @if($type === 'rich') data-rich @endif>{{ $value($key, $side) }}</textarea>@endif
            </div>
        @endforeach
    </div>
</div>
