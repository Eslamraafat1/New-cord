{{-- A list to arrange: $list, $title, $about --}}
@php
    $own = $lists[$list];
    $rows = $saved['lists'][$list] ?? array_map(fn ($id) => ['id' => $id], array_keys($own));
    $known = array_column($rows, 'id');
    foreach (array_keys($own) as $id) {
        if (! in_array($id, $known, true)) {
            $rows[] = ['id' => $id];
        }
    }
    $rows = array_filter($rows, fn ($row) => isset($own[$row['id']]) || str_starts_with($row['id'], 'x'));
    $plain = in_array($list, \App\Support\SiteMenu::ORDER_ONLY, true);
@endphp
<fieldset class="set-block" data-arrange data-next="{{ count($rows) }}">
    <legend>{{ $title }}</legend>
    @if($about)<p class="set-hint">{{ $about }}</p>@endif
    <ol class="part-list">
        @foreach($rows as $i => $row)
            @include('dashboard.site-parts._row', ['i' => $loop->index])
        @endforeach
    </ol>
    @unless($plain)
        <button type="button" class="btn btn-secondary" data-add><i class="fa fa-plus" aria-hidden="true"></i> {{ $t('Add a link', 'ضيف لينك') }}</button>
        <template>@include('dashboard.site-parts._row', ['i' => '__INDEX__', 'row' => ['id' => 'x__INDEX__']])</template>
    @endunless
</fieldset>
