@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form action="{{ $action }}" method="POST" class="card p-4">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Name in the dashboard (English)</label>
            <input type="text" name="name_en" class="form-control" required
                   value="{{ old('name_en', $campaign->name_en ?? $campaign->name ?? '') }}">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Name in the dashboard (Arabic)</label>
            <input type="text" name="name_ar" class="form-control" required dir="rtl"
                   value="{{ old('name_ar', $campaign->name_ar ?? $campaign->name ?? '') }}">
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Max attempts</label>
            <input type="number" name="max_attempts" class="form-control" min="1" max="10" required
                   value="{{ old('max_attempts', $campaign->max_attempts ?? 2) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Starts at</label>
            <input type="datetime-local" name="starts_at" class="form-control"
                   value="{{ old('starts_at', optional($campaign?->starts_at)->format('Y-m-d\TH:i')) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Ends at</label>
            <input type="datetime-local" name="ends_at" class="form-control"
                   value="{{ old('ends_at', optional($campaign?->ends_at)->format('Y-m-d\TH:i')) }}">
        </div>
    </div>

    <div class="form-check mb-3">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
               {{ old('is_active', $campaign?->is_active) ? 'checked' : '' }}>
        <label for="is_active" class="form-check-label">Active</label>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('dashboard.depuzzle.campaigns.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
