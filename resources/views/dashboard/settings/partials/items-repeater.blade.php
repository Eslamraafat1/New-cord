{{-- A list the user can lengthen: $key, $title, $add (button wording), $legacy (older single settings to start from) --}}
@php
    $field = $key . '_items';
    $items = $setting[$field] ?? null;
    if (!is_array($items)) {
        $items = [];
        foreach ($legacy as $legacyKey) {
            $v = $setting[$legacyKey] ?? null;
            if (is_array($v) && (($v['en'] ?? '') !== '' || ($v['ar'] ?? '') !== '')) {
                $items[] = ['en' => $v['en'] ?? '', 'ar' => $v['ar'] ?? ''];
            }
        }
    }
    $items = array_values($items);
    $rows = $items + ['__INDEX__' => []]; // the last one is the empty row that "add" copies
@endphp
<fieldset class="set-block" data-list data-next="{{ count($items) }}">
    <legend>{{ $title }}</legend>
    <input type="hidden" name="has_{{ $field }}" value="1">
    <ol class="set-shift">
        @foreach($rows as $i => $item)
            @if($i === '__INDEX__')</ol><template>@endif
            <li>
                <div class="set-duo">
                    @foreach($sides as $side => $sideName)
                        <div class="set-side-field">
                            <span aria-hidden="true">{{ $side === 'ar' ? 'ع' : 'EN' }}</span>
                            <textarea class="set-in" rows="3" name="{{ $field }}[{{ $i }}][{{ $side }}]" dir="{{ $side === 'ar' ? 'rtl' : 'ltr' }}" aria-label="{{ $title }} ({{ $sideName }})" data-rich data-find="{{ $title }} ({{ $sideName }})">{{ $item[$side] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="set-remove" data-remove title="{{ $t('Remove', 'شيل') }}" aria-label="{{ $t('Remove', 'شيل') }}"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
            </li>
            @if($i === '__INDEX__')</template>@endif
        @endforeach
    <button type="button" class="btn btn-secondary" data-add><i class="fa fa-plus" aria-hidden="true"></i> {{ $add }}</button>
</fieldset>
