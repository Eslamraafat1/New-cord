@extends('dashboard.layouts.master')

@section('title', 'Create Package')

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            <section id="basic-form-layouts">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Create Package</h4>
                            </div>
                            <div class="card-content">
                                <div class="px-3">
                                    <form class="form" method="post" action="{{ route('dashboard.packages.store') }}">
                                        @csrf
                                        <div class="form-body">
                                            <div class="form-group">
                                                <label for="category_id">Category</label>
                                                <select id="category_id" class="form-control" name="category_id" required>
                                                    <option value="">Select Category</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}">{{ $category->name_en }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="number">Number</label>
                                                <input type="number" id="number" class="form-control" name="number" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="title_en">Title (English)</label>
                                                <input type="text" id="title_en" class="form-control" name="title_en" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="title_ar">Title (Arabic)</label>
                                                <input type="text" id="title_ar" class="form-control" name="title_ar" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="header_content_en">Header Content (English)</label>
                                                <textarea id="header_content_en" class="form-control" name="header_content_en" required></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="header_content_ar">Header Content (Arabic)</label>
                                                <textarea id="header_content_ar" class="form-control" name="header_content_ar" required></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="features_en">Features (English)</label>
                                                <div id="features_en">
                                                    <input type="text" name="features_en[]" class="form-control mb-2" placeholder="Feature 1">
                                                </div>
                                                <button type="button" id="add-feature-en" class="btn btn-primary">Add Feature</button>
                                            </div>

                                            <div class="form-group">
                                                <label for="features_ar">Features (Arabic)</label>
                                                <div id="features_ar">
                                                    <input type="text" name="features_ar[]" class="form-control mb-2" placeholder="Feature 1">
                                                </div>
                                                <button type="button" id="add-feature-ar" class="btn btn-primary">Add Feature</button>
                                            </div>
                                        </div>

                                        <div class="form-actions">
                                            <button type="submit" class="btn btn-primary">Create</button>
                                            <a href="{{ route('dashboard.packages.index') }}" class="btn btn-warning">Cancel</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    @push('js')
        <script>
            document.getElementById('add-feature-en').addEventListener('click', function () {
                const featureField = document.createElement('input');
                featureField.setAttribute('type', 'text');
                featureField.setAttribute('name', 'features_en[]');
                featureField.classList.add('form-control', 'mb-2');
                featureField.setAttribute('placeholder', 'New Feature');
                document.getElementById('features_en').appendChild(featureField);
            });

            document.getElementById('add-feature-ar').addEventListener('click', function () {
                const featureField = document.createElement('input');
                featureField.setAttribute('type', 'text');
                featureField.setAttribute('name', 'features_ar[]');
                featureField.classList.add('form-control', 'mb-2');
                featureField.setAttribute('placeholder', 'New Feature');
                document.getElementById('features_ar').appendChild(featureField);
            });
        </script>
    @endpush
@endsection
