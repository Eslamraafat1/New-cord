{{-- One section of the packages page: $packageCategory --}}
@php
    $sides = ['en' => 'English', 'ar' => 'Arabic'];
@endphp
<div class="row">
    @foreach($sides as $side => $language)
        <div class="col-md-6 form-group">
            <label for="name_{{ $side }}">Category name ({{ $language }})</label>
            <input type="text" id="name_{{ $side }}" class="form-control" name="name_{{ $side }}" dir="{{ $side === 'ar' ? 'rtl' : 'ltr' }}" value="{{ old("name_$side", $packageCategory->{"name_$side"}) }}" maxlength="191" required>
        </div>
    @endforeach
    @foreach($sides as $side => $language)
        <div class="col-md-6 form-group">
            <label for="description_{{ $side }}">Text under the name ({{ $language }})</label>
            <textarea id="description_{{ $side }}" class="form-control" name="description_{{ $side }}" rows="3" dir="{{ $side === 'ar' ? 'rtl' : 'ltr' }}">{{ old("description_$side", $packageCategory->{"description_$side"}) }}</textarea>
        </div>
    @endforeach
    <div class="col-md-6 form-group">
        <label for="image">Icon at the top of the page</label>
        <input type="file" id="image" class="form-control" name="image" accept="image/png,image/jpeg,image/gif">
        @if($packageCategory->image_url)<img src="{{ $packageCategory->image_url }}" alt="" style="width: 72px; margin-top: 10px;">@endif
    </div>
    <div class="col-12 form-group">
        <label><input type="checkbox" name="is_published" value="1" @checked(old('_token') ? old('is_published') : $packageCategory->is_published)> <span>Show it on the site, with its packages</span></label>
    </div>
</div>
