@extends('dashboard.layouts.master')

@section('title', 'Create Case Study')

@section('content')

<div class="main-content">
    <div class="content-wrapper">

        @include('dashboard.components.pages.content-header', ['title' => 'Create New Case Study'])

        <section>
            <div class="row">
                <div class="col-12">
                    <div class="card p-4" style="border-radius:16px; box-shadow:0 5px 15px rgba(0,0,0,0.08);">

                        <div class="mb-3">
                            <a href="{{ route('dashboard.case-study.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                        </div>

                        <div class="mb-3">
                            @include('dashboard.components.alert.failed-alert')
                            @include('dashboard.components.alert.warning-alert')
                        </div>

                        <form action="{{ route('dashboard.case-study.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Title (English) *</label>
                                    <input type="text" name="title_en" class="form-control @error('title_en') is-invalid @enderror" value="{{ old('title_en') }}">
                                    @error('title_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Title (Arabic) *</label>
                                    <input type="text" name="title_ar" dir="rtl" class="form-control @error('title_ar') is-invalid @enderror" value="{{ old('title_ar') }}">
                                    @error('title_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Client Name (English)</label>
                                    <input type="text" name="client_name_en" class="form-control" value="{{ old('client_name_en') }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Client Name (Arabic)</label>
                                    <input type="text" name="client_name_ar" dir="rtl" class="form-control" value="{{ old('client_name_ar') }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Short Description (English)</label>
                                    <textarea name="description_en" class="form-control" rows="3">{{ old('description_en') }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Short Description (Arabic)</label>
                                    <textarea name="description_ar" dir="rtl" class="form-control" rows="3">{{ old('description_ar') }}</textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Services Provided <small class="text-muted">(comma-separated)</small></label>
                                    <input type="text" name="services_provided" class="form-control" value="{{ old('services_provided') }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Header Image</label>
                                    <input type="file" name="header_image" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Project URL</label>
                                    <input type="url" name="project_url" class="form-control" value="{{ old('project_url') }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">YouTube Link</label>
                                    <input type="url" name="youtube_link" class="form-control" value="{{ old('youtube_link') }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">TikTok Link</label>
                                    <input type="url" name="tiktok_link" class="form-control" value="{{ old('tiktok_link') }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Publish Date *</label>
                                    <input type="date" name="publish_date" class="form-control" value="{{ old('publish_date', now()->format('Y-m-d')) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Display Order</label>
                                    <input type="number" name="display_order" class="form-control" value="{{ old('display_order', 0) }}">
                                </div>

                                <!-- Start Date -->
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Start Date</label>
                                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
                                </div>

                                <!-- End Date -->
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">End Date <small class="text-muted">(leave empty if ongoing)</small></label>
                                    <input type="date" name="end_date" class="form-control" id="end_date_field"
                                           value="{{ old('end_date') }}">
                                </div>

                                <!-- Is Ongoing -->
                                <div class="col-md-3 d-flex align-items-end">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_ongoing" value="1" class="form-check-input"
                                               id="is_ongoing"
                                               onchange="document.getElementById('end_date_field').disabled = this.checked; if(this.checked) document.getElementById('end_date_field').value = '';">
                                        <label for="is_ongoing" class="form-check-label fw-semibold">Still Ongoing</label>
                                    </div>
                                </div>

                                <!-- Is Published -->
                                <div class="col-md-3 d-flex align-items-end">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_published" value="1" class="form-check-input" id="is_published" checked>
                                        <label for="is_published" class="form-check-label fw-semibold">Published</label>
                                    </div>
                                </div>

                                <hr class="my-3">
                                <div class="col-12"><h5 class="text-muted">SEO Settings</h5></div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Meta Title (English)</label>
                                    <input type="text" name="meta_title_en" class="form-control" value="{{ old('meta_title_en') }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Meta Title (Arabic)</label>
                                    <input type="text" name="meta_title_ar" dir="rtl" class="form-control" value="{{ old('meta_title_ar') }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Meta Description (English)</label>
                                    <textarea name="meta_description_en" class="form-control" rows="2">{{ old('meta_description_en') }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Meta Description (Arabic)</label>
                                    <textarea name="meta_description_ar" dir="rtl" class="form-control" rows="2">{{ old('meta_description_ar') }}</textarea>
                                </div>

                                <hr class="my-3">

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Content (English) *</label>
                                    <textarea name="content_en" class="form-control summernote" rows="8">{{ old('content_en') }}</textarea>
                                    @error('content_en') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Content (Arabic) *</label>
                                    <textarea name="content_ar" dir="rtl" class="form-control summernote" rows="8">{{ old('content_ar') }}</textarea>
                                    @error('content_ar') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 d-flex justify-content-end mt-3">
                                    <button type="submit" class="btn btn-primary px-4 py-2">
                                        <i class="fas fa-save"></i> Create Case Study
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </section>

    </div>
</div>

@stop

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
<script>
$(document).ready(function() {
    $('.summernote').summernote({
        height: 300,
        placeholder: 'Write content here...',
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['fontname', 'fontsize', 'color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link', 'picture', 'video', 'table', 'hr']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ]
    });
});
</script>
@endpush