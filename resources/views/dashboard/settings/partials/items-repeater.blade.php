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
@endphp

<div class="items-card" data-items-card data-next-index="{{ count($items) }}">
    <div class="items-card__head">
        <div>
            <h5 class="items-card__title"><i class="fa {{ $icon ?? 'fa-list' }}"></i> {{ $title }}</h5>
            <small class="items-card__hint">{{ $hint ?? 'Add as many points as you need. Each one shows as a separate bullet on the About page.' }}</small>
        </div>
        <button type="button" class="btn-add-item" data-add><i class="fa fa-plus"></i> Add {{ $title }}</button>
    </div>

    <input type="hidden" name="has_{{ $field }}" value="1">

    <div class="items-list" data-list>
        @foreach($items as $i => $item)
            <div class="item-row" data-row>
                <span class="item-row__num"></span>
                <div class="item-row__field">
                    <label>English</label>
                    <textarea rows="2" class="form-control rich-editor" name="{{ $field }}[{{ $i }}][en]" placeholder="{{ $title }} (EN)">{{ $item['en'] ?? '' }}</textarea>
                </div>
                <div class="item-row__field">
                    <label>العربية</label>
                    <textarea rows="2" class="form-control rich-editor" dir="rtl" name="{{ $field }}[{{ $i }}][ar]" placeholder="{{ $title }} (AR)">{{ $item['ar'] ?? '' }}</textarea>
                </div>
                <button type="button" class="btn-remove-item" data-remove title="Remove"><i class="fa fa-trash"></i></button>
            </div>
        @endforeach
    </div>

    <p class="items-empty" data-empty @if(count($items)) style="display:none" @endif>Nothing here yet. Click "Add {{ $title }}" to create the first one.</p>

    <template data-template>
        <div class="item-row" data-row>
            <span class="item-row__num"></span>
            <div class="item-row__field">
                <label>English</label>
                <textarea rows="2" class="form-control rich-editor" name="{{ $field }}[__INDEX__][en]" placeholder="{{ $title }} (EN)"></textarea>
            </div>
            <div class="item-row__field">
                <label>العربية</label>
                <textarea rows="2" class="form-control rich-editor" dir="rtl" name="{{ $field }}[__INDEX__][ar]" placeholder="{{ $title }} (AR)"></textarea>
            </div>
            <button type="button" class="btn-remove-item" data-remove title="Remove"><i class="fa fa-trash"></i></button>
        </div>
    </template>
</div>
