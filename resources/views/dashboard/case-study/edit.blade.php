@extends('dashboard.layouts.master')

@section('title', 'Edit Case Study')

@section('content')

<div class="main-content">
    <div class="content-wrapper">

        @include('dashboard.components.pages.content-header', ['title' => 'Edit Case Study: ' . $caseStudy->title_en])

        <section id="edit-case-study">
            <div class="row">
                <div class="col-12">
                    <div class="card p-4" style="border-radius:16px; box-shadow:0 5px 15px rgba(0,0,0,0.08);">

                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <a href="{{ route('dashboard.case-study.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                            @if($caseStudy->slug_en)
                                <a href="{{ url('case-study/' . $caseStudy->slug_en) }}" target="_blank" class="btn btn-outline-primary">
                                    <i class="fas fa-eye"></i> View Live
                                </a>
                            @endif
                        </div>

                        <div class="mb-3">
                            @include('dashboard.components.alert.failed-alert')
                            @include('dashboard.components.alert.warning-alert')
                            @include('dashboard.components.alert.success-alert')
                        </div>

                        <form action="{{ route('dashboard.case-study.update', $caseStudy->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">

                                <!-- Title EN -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Title (English) *</label>
                                    <input type="text" name="title_en" class="form-control @error('title_en') is-invalid @enderror"
                                           value="{{ old('title_en', $caseStudy->title_en) }}">
                                    @error('title_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <!-- Title AR -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Title (Arabic) *</label>
                                    <input type="text" name="title_ar" dir="rtl" class="form-control @error('title_ar') is-invalid @enderror"
                                           value="{{ old('title_ar', $caseStudy->title_ar) }}">
                                    @error('title_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <!-- Client Name EN -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Client Name (English)</label>
                                    <input type="text" name="client_name_en" class="form-control"
                                           value="{{ old('client_name_en', $caseStudy->client_name_en) }}">
                                </div>

                                <!-- Client Name AR -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Client Name (Arabic)</label>
                                    <input type="text" name="client_name_ar" dir="rtl" class="form-control"
                                           value="{{ old('client_name_ar', $caseStudy->client_name_ar) }}">
                                </div>

                                <!-- Description EN -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Short Description (English)</label>
                                    <textarea name="description_en" class="form-control" rows="3">{{ old('description_en', $caseStudy->description_en) }}</textarea>
                                </div>

                                <!-- Description AR -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Short Description (Arabic)</label>
                                    <textarea name="description_ar" dir="rtl" class="form-control" rows="3">{{ old('description_ar', $caseStudy->description_ar) }}</textarea>
                                </div>

                                <!-- Services Provided -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Services Provided <small class="text-muted">(comma-separated, e.g.: SEO, Web Development, Google Ads)</small></label>
                                    <input type="text" name="services_provided" class="form-control"
                                           value="{{ old('services_provided', $caseStudy->services_provided) }}">
                                </div>

                                <!-- Header Image -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Header Image</label>
                                    <input type="file" name="header_image" class="form-control">
                                    @if($caseStudy->header_image)
                                        <img src="{{ asset('storage/'.$caseStudy->header_image) }}" alt="Header"
                                             style="max-width:200px; max-height:150px; margin-top:10px; border-radius:8px; object-fit:cover;">
                                    @endif
                                </div>

                                <!-- Project URL -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Project URL</label>
                                    <input type="url" name="project_url" class="form-control"
                                           value="{{ old('project_url', $caseStudy->project_url) }}" placeholder="https://...">
                                </div>

                                <!-- YouTube -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">YouTube Link</label>
                                    <input type="url" name="youtube_link" class="form-control"
                                           value="{{ old('youtube_link', $caseStudy->youtube_link) }}">
                                </div>

                                <!-- TikTok -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">TikTok Link</label>
                                    <input type="url" name="tiktok_link" class="form-control"
                                           value="{{ old('tiktok_link', $caseStudy->tiktok_link) }}">
                                </div>

                                <!-- Publish Date -->
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Publish Date *</label>
                                    @php $publishDate = $caseStudy->publish_date ? \Carbon\Carbon::parse($caseStudy->publish_date)->format('Y-m-d') : now()->format('Y-m-d'); @endphp
                                    <input type="date" name="publish_date" class="form-control"
                                           value="{{ old('publish_date', $publishDate) }}">
                                </div>

                                <!-- Display Order -->
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Display Order</label>
                                    <input type="number" name="display_order" class="form-control"
                                           value="{{ old('display_order', $caseStudy->display_order ?? 0) }}">
                                </div>

                                <!-- Start Date -->
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Start Date</label>
                                    <input type="date" name="start_date" class="form-control"
                                           value="{{ old('start_date', $caseStudy->start_date ? \Carbon\Carbon::parse($caseStudy->start_date)->format('Y-m-d') : '') }}">
                                </div>

                                <!-- End Date -->
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">End Date <small class="text-muted">(leave empty if ongoing)</small></label>
                                    <input type="date" name="end_date" class="form-control" id="end_date_field"
                                           value="{{ old('end_date', $caseStudy->end_date ? \Carbon\Carbon::parse($caseStudy->end_date)->format('Y-m-d') : '') }}"
                                           {{ old('is_ongoing', $caseStudy->is_ongoing) ? 'disabled' : '' }}>
                                </div>

                                <!-- Is Ongoing -->
                                <div class="col-md-3 d-flex align-items-end">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_ongoing" value="1" class="form-check-input"
                                               id="is_ongoing" {{ old('is_ongoing', $caseStudy->is_ongoing) ? 'checked' : '' }}
                                               onchange="document.getElementById('end_date_field').disabled = this.checked; if(this.checked) document.getElementById('end_date_field').value = '';">
                                        <label for="is_ongoing" class="form-check-label fw-semibold">Still Ongoing</label>
                                    </div>
                                </div>

                                <!-- Is Published -->
                                <div class="col-md-3 d-flex align-items-end">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_published" value="1" class="form-check-input"
                                               id="is_published" {{ old('is_published', $caseStudy->is_published) ? 'checked' : '' }}>
                                        <label for="is_published" class="form-check-label fw-semibold">Published</label>
                                    </div>
                                </div>

                                <hr class="my-3">

                                <!-- SEO Section -->
                                <div class="col-12"><h5 class="text-muted">SEO Settings</h5></div>

                                <!-- Meta Title EN -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Meta Title (English)</label>
                                    <input type="text" name="meta_title_en" class="form-control"
                                           value="{{ old('meta_title_en', $caseStudy->meta_title_en) }}">
                                </div>

                                <!-- Meta Title AR -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Meta Title (Arabic)</label>
                                    <input type="text" name="meta_title_ar" dir="rtl" class="form-control"
                                           value="{{ old('meta_title_ar', $caseStudy->meta_title_ar) }}">
                                </div>

                                <!-- Meta Description EN -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Meta Description (English)</label>
                                    <textarea name="meta_description_en" class="form-control" rows="2">{{ old('meta_description_en', $caseStudy->meta_description_en) }}</textarea>
                                </div>

                                <!-- Meta Description AR -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Meta Description (Arabic)</label>
                                    <textarea name="meta_description_ar" dir="rtl" class="form-control" rows="2">{{ old('meta_description_ar', $caseStudy->meta_description_ar) }}</textarea>
                                </div>

                                <hr class="my-3">

                                <!-- Content EN -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Content (English) *</label>
                                    <textarea name="content_en" id="content_en" class="form-control summernote" rows="8">{{ old('content_en', $caseStudy->content_en) }}</textarea>
                                    @error('content_en') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <!-- Content AR -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Content (Arabic) *</label>
                                    <textarea name="content_ar" id="content_ar" dir="rtl" class="form-control summernote" rows="8">{{ old('content_ar', $caseStudy->content_ar) }}</textarea>
                                    @error('content_ar') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <!-- Submit -->
                                <div class="col-12 d-flex justify-content-end mt-3">
                                    <button type="submit" class="btn btn-primary px-4 py-2">
                                        <i class="fas fa-save"></i> Update Case Study
                                    </button>
                                </div>
                            </div>
                        </form>

                        {{-- Images Section --}}
                        <div class="mt-5">
                            <h5>Images Gallery</h5>
                            <form action="{{ route('dashboard.case-study.addImage', $caseStudy->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <input type="file" name="image_path" class="form-control">
                                </div>
                                <button type="submit" class="btn btn-secondary">Add Image</button>
                            </form>

                            <div class="mt-3 d-flex flex-wrap gap-2">
                                @foreach($caseStudy->images as $image)
                                    <div class="position-relative" style="width:120px; height:100px;">
                                        <img src="{{ asset('storage/'.$image->image_path) }}" class="rounded w-100 h-100" style="object-fit:cover;">
                                        <form action="{{ route('dashboard.case-study.deleteImage', $image->id) }}" method="POST" class="position-absolute top-0 end-0 m-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger p-1" onclick="return confirm('Delete this image?')">&times;</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>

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
        ],
        callbacks: {
            onPaste: function(e) {
                var clipboardData = (e.originalEvent || e).clipboardData || window.clipboardData;
                var pastedData = clipboardData.getData('text/html') || clipboardData.getData('text/plain');
                e.preventDefault();
                document.execCommand('insertHTML', false, pastedData);
            }
        }
    });
});
</script>
@endpush