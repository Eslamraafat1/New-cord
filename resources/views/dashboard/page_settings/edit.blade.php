@extends('dashboard.layouts.master')

@section('title', 'Edit Page Settings')

@section('content')
    <div class="container" style="width: 75%; right:0; margin-right:40px;">
        <h1 class="text-center my-4">Edit Page Settings</h1>
        <form action="{{ route('page-settings.update', $pageSetting->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="canonical_url_en">Canonical URL (EN)</label>
                        <input type="url" name="canonical_url_en" id="canonical_url_en" value="{{ old('canonical_url_en', $pageSetting->canonical_url_en) }}" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="canonical_url_ar">Canonical URL (AR)</label>
                        <input type="url" name="canonical_url_ar" id="canonical_url_ar" value="{{ old('canonical_url_ar', $pageSetting->canonical_url_ar) }}" class="form-control">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-success">Save Changes</button>
            </div>
        </form>
    </div>
@endsection
