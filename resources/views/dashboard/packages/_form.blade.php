{{-- One plan of the packages page: $package, $categories --}}
@php
    $sides = ['en' => 'English', 'ar' => 'Arabic'];
    $lines = fn ($side) => implode("\n", (array) $package->{"features_$side"});
@endphp
<div class="row">
    <div class="col-md-6 form-group">
        <label for="category_id">Category</label>
        <select id="category_id" class="form-control" name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $package->category_id) == $category->id)>{{ $category->name_en }} / {{ $category->name_ar }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 form-group">
        <label for="number">Number on the card</label>
        <input type="number" min="0" id="number" class="form-control" name="number" value="{{ old('number', $package->number) }}" required>
        <small class="form-text text-muted">Cards are ordered by this number.</small>
    </div>
    @foreach($sides as $side => $language)
        <div class="col-md-6 form-group">
            <label for="title_{{ $side }}">Package name ({{ $language }})</label>
            <input type="text" id="title_{{ $side }}" class="form-control" name="title_{{ $side }}" dir="{{ $side === 'ar' ? 'rtl' : 'ltr' }}" value="{{ old("title_$side", $package->{"title_$side"}) }}" maxlength="191" required>
        </div>
    @endforeach
    @foreach($sides as $side => $language)
        <div class="col-md-6 form-group">
            <label for="header_content_{{ $side }}">Line under the name ({{ $language }})</label>
            <input type="text" id="header_content_{{ $side }}" class="form-control" name="header_content_{{ $side }}" dir="{{ $side === 'ar' ? 'rtl' : 'ltr' }}" value="{{ old("header_content_$side", $package->{"header_content_$side"}) }}">
        </div>
    @endforeach
    @foreach($sides as $side => $language)
        <div class="col-md-6 form-group">
            <label for="features_{{ $side }}">What it includes ({{ $language }})</label>
            <textarea id="features_{{ $side }}" class="form-control" name="features_{{ $side }}" rows="14" dir="{{ $side === 'ar' ? 'rtl' : 'ltr' }}">{{ old("features_$side", $lines($side)) }}</textarea>
            <small class="form-text text-muted">One item on each line. Add or delete lines freely.</small>
        </div>
    @endforeach
    <div class="col-12 form-group">
        <label><input type="checkbox" name="is_published" value="1" @checked(old('_token') ? old('is_published') : $package->is_published)> <span>Show it on the site</span></label><br>
        <label><input type="checkbox" name="is_featured" value="1" @checked(old('_token') ? old('is_featured') : $package->is_featured)> <span>Highlighted card</span></label>
    </div>
</div>
