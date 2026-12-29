{{-- Texts in both languages: $part, $texts key => [en, ar] --}}
@foreach($texts as $key => $sides)
    <div class="set-duo part-text">
        @foreach($sides as $side => $text)
            <div class="set-side-field">
                <span aria-hidden="true">{{ $side === 'ar' ? 'ع' : 'EN' }}</span>
                <input type="text" class="set-in" dir="{{ $side === 'ar' ? 'rtl' : 'ltr' }}" name="{{ $part }}[{{ $key }}][{{ $side }}]" value="{{ $saved[$part][$key][$side] ?? $text }}" placeholder="{{ $text }}" aria-label="{{ $text }}">
            </div>
        @endforeach
    </div>
@endforeach
