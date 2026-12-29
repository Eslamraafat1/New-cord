@php
    $id = $row['id'];
    $base = $own[$id] ?? null;
    $field = "lists[$list][$i]";
    $name = $base[$arabic ? 1 : 0] ?? ($row[$arabic ? 'ar' : 'en'] ?? $t('New link', 'لينك جديد'));
    $fixed = $list === 'home' && $id === 'slider';
    $named = $base && ! $plain && $id !== 'cordiana';
@endphp
<li class="part-row {{ $base ? '' : 'is-added' }}">
    <input type="hidden" name="{{ $field }}[id]" value="{{ $id }}">
    <span class="part-move">
        <button type="button" data-up @disabled($fixed) aria-label="{{ $t('Move up', 'طلّعه فوق') }}: {{ $name }}"><i class="fa fa-chevron-up" aria-hidden="true"></i></button>
        <button type="button" data-down @disabled($fixed) aria-label="{{ $t('Move down', 'نزّله تحت') }}: {{ $name }}"><i class="fa fa-chevron-down" aria-hidden="true"></i></button>
    </span>
    @if($named || ! $base)
        <div class="part-fields">
            @foreach(['en' => 0, 'ar' => 1] as $side => $n)
                <input type="text" class="set-in" maxlength="80" name="{{ $field }}[{{ $side }}]" dir="{{ $side === 'ar' ? 'rtl' : 'ltr' }}" value="{{ $row[$side] ?? $base[$n] ?? '' }}"
                       placeholder="{{ $side === 'ar' ? 'الاسم بالعربي' : 'Name in English' }}" aria-label="{{ $name }}: {{ $side === 'ar' ? $t('name in Arabic', 'الاسم بالعربي') : $t('name in English', 'الاسم بالإنجليزي') }}">
            @endforeach
            @unless($base)
                @foreach(['en', 'ar'] as $side)
                    <input type="text" class="set-in" dir="ltr" name="{{ $field }}[url_{{ $side }}]" value="{{ $row["url_$side"] ?? '' }}"
                           placeholder="{{ $side === 'en' ? 'https://…  /About' : $t('Arabic page link, if different', 'لينك الصفحة العربي لو مختلف') }}" aria-label="{{ $side === 'en' ? $t('Link', 'اللينك') : $t('Arabic page link, if different', 'لينك الصفحة العربي لو مختلف') }}">
                @endforeach
            @endunless
        </div>
    @else
        <b class="part-name">{{ $name }}@if($fixed)<small>{{ $t('Always first', 'دايمًا الأول') }}</small>@endif</b>
    @endif
    @if($base)
        <label class="part-on"><input type="checkbox" name="{{ $field }}[on]" value="1" @checked(empty($row['hide']))> <span>{{ $t('Show', 'ظاهر') }}</span><span class="sr-only"> {{ $name }}</span></label>
    @else
        <input type="hidden" name="{{ $field }}[on]" value="1">
        <button type="button" class="set-remove" data-remove aria-label="{{ $t('Remove', 'احذف') }}: {{ $name }}"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
    @endif
</li>
