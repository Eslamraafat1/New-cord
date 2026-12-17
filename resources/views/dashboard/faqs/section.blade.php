@extends('dashboard.layouts.master')

@section('title', 'FAQ Section')

@section('content')

<div class="main-content">
    <div class="content-wrapper">

        @include('dashboard.components.pages.content-header', ['title' => 'FAQ Section'])

        <section id="faq-section">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-12">
                    <div class="card shadow-sm border-0 rounded-3">

                        <!-- Alerts -->
                        <div class="card-header bg-white border-bottom">
                            @include('dashboard.components.alert.failed-alert')
                            @include('dashboard.components.alert.warning-alert')
                            @include('dashboard.components.alert.success-alert')
                        </div>

                        <div class="card-body p-4">

                            <h4 class="mb-4 fw-bold text-primary">Manage FAQ Section</h4>

                            <form action="{{ isset($section) ? route('faqs.updateSection', $section->id) : route('faqs.updateSection') }}"
                                  method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Section Image <span class="text-muted">(optional)</span></label>
                                    <input type="file"
                                           name="image"
                                           class="dropify"
                                           data-default-file="{{ isset($section) && $section->image ? asset('storage/'.$section->image) : '' }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Section Title (EN)</label>
                                    <input type="text"
                                           name="title_en"
                                           value="{{ old('title_en', $section->title_en ?? '') }}"
                                           class="form-control form-control-lg @error('title_en') is-invalid @enderror"
                                           placeholder="Enter section title in English"
                                           required>
                                    @error('title_en')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Section Title (AR)</label>
                                    <input type="text"
                                           name="title_ar"
                                           value="{{ old('title_ar', $section->title_ar ?? '') }}"
                                           class="form-control form-control-lg @error('title_ar') is-invalid @enderror"
                                           placeholder="اكتب عنوان القسم بالعربي"
                                           dir="rtl"
                                           required>
                                    @error('title_ar')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <a href="{{ route('faqs.index') }}" class="btn btn-light border px-4 me-2 shadow-sm">
                                        Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                                        {{ isset($section) ? 'Update Section' : 'Create Section' }}
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>

@stop

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
<style>
.card {
    border-radius: 15px;
}
.form-control {
    border-radius: 10px;
    border: 1px solid #d1d5db;
    transition: 0.2s;
}
.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}
.btn-primary {
    border-radius: 10px;
    font-weight: 600;
    transition: 0.2s;
}
.btn-primary:hover {
    background-color: #1d4ed8;
}
.dropify-wrapper {
    border-radius: 10px;
}
</style>
@endpush

@push('js')
<script src="{{ asset('assets/admin/custom/dropify/dist/js/dropify.min.js') }}"></script>
<script>
$(document).ready(function(){
    $('.dropify').dropify();
});
</script>
@endpush