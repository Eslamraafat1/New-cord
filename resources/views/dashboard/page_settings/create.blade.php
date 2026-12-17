@extends('dashboard.layouts.master')

@section('title', 'Create Page Setting')

@section('content')
    <div class="container" style="width: 75%; right:0; margin-right:40px;">
        <h1 class="text-center my-4">Create Page Setting</h1>
        <form action="{{ route('page-settings.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="page_name">Page Name</label>
                        <input type="text" name="page_name" id="page_name" class="form-control @error('page_name') is-invalid @enderror" value="{{ old('page_name') }}">
                        @error('page_name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="canonical_url_en">Canonical URL (EN)</label>
                        <input type="url" name="canonical_url_en" id="canonical_url_en" class="form-control @error('canonical_url_en') is-invalid @enderror" value="{{ old('canonical_url_en') }}">
                        @error('canonical_url_en')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="canonical_url_ar">Canonical URL (AR)</label>
                        <input type="url" name="canonical_url_ar" id="canonical_url_ar" class="form-control @error('canonical_url_ar') is-invalid @enderror" value="{{ old('canonical_url_ar') }}">
                        @error('canonical_url_ar')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-success">Create Page Setting</button>
            </div>
        </form>
    </div>
@endsection
