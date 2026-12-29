@php
    $payload = $piece?->bonus_payload ?? [];
@endphp

<form action="{{ $action }}" method="POST">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    <div class="row">
        <div class="col-md-3 mb-3">
            <label class="form-label">Label (internal)</label>
            <input type="text" name="label" class="form-control" required maxlength="64"
                   value="{{ old('label', $piece->label ?? '') }}">
        </div>
        <div class="col-md-2 mb-3">
            <label class="form-label">Discount %</label>
            <input type="number" name="discount_percentage" class="form-control" min="0" max="100" required
                   value="{{ old('discount_percentage', $piece->discount_percentage ?? 10) }}">
        </div>
        <div class="col-md-2 mb-3">
            <label class="form-label">Bonus type</label>
            <select name="bonus_type" class="form-select">
                @foreach(['none','video','ebook','coupon','free_service'] as $opt)
                    <option value="{{ $opt }}" @selected(old('bonus_type', $piece->bonus_type ?? 'none') === $opt)>{{ $opt }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 mb-3" hidden>
            <label class="form-label">Bonus URL</label>
            <input type="url" name="bonus_url" class="form-control"
                   value="{{ old('bonus_url', $payload['url'] ?? '') }}">
        </div>
        <div class="col-md-2 mb-3">
            <label class="form-label">Bonus code</label>
            <input type="text" name="bonus_code" class="form-control"
                   value="{{ old('bonus_code', $payload['code'] ?? '') }}">
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Bonus description (English)</label>
            <textarea name="bonus_description_en" class="form-control" rows="2" maxlength="500"
                      placeholder="e.g. 1 free consultation">{{ old('bonus_description_en', $piece->bonus_description_en ?? '') }}</textarea>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">وصف المكافأة (عربي)</label>
            <textarea name="bonus_description_ar" class="form-control" rows="2" maxlength="500" dir="rtl"
                      placeholder="مثال: استشارة مجانية">{{ old('bonus_description_ar', $piece->bonus_description_ar ?? '') }}</textarea>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-3" hidden>
            <label class="form-label">Sort order</label>
            <input type="number" name="sort_order" class="form-control" min="0" max="255"
                   value="{{ old('sort_order', $piece->sort_order ?? 0) }}">
        </div>
        <div class="col-md-3 mb-3 d-flex align-items-end">
            <div class="form-check">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="form-check-input"
                       {{ old('is_active', $piece?->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label">Active</label>
            </div>
        </div>
    </div>

    <button class="btn btn-primary btn-sm">{{ $piece ? 'Update piece' : 'Add piece' }}</button>
</form>
