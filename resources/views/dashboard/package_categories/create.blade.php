@extends('dashboard.layouts.master')

@section('title', 'Create Package Category')

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            <section id="basic-form-layouts">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Create Package Category</h4>
                            </div>
                            <div class="card-content">
                                <div class="px-3">
                                    <form class="form" method="post" action="{{ route('dashboard.package_categories.store') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-body">
                                            <div class="form-group">
                                                <label for="name_en">Name (EN)</label>
                                                <input type="text" id="name_en" class="form-control" name="name_en" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="name_ar">Name (AR)</label>
                                                <input type="text" id="name_ar" class="form-control" name="name_ar" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="image">Image</label>
                                                <input type="file" id="image" class="form-control" name="image">
                                            </div>

                                            <div class="form-group">
                                                <label for="description_en">Description (EN)</label>
                                                <textarea id="description_en" class="form-control" name="description_en"></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="description_ar">Description (AR)</label>
                                                <textarea id="description_ar" class="form-control" name="description_ar"></textarea>
                                            </div>
                                        </div>

                                        <div class="form-actions">
                                            <button type="submit" class="btn btn-primary">Create</button>
                                            <a href="{{ route('dashboard.package_categories.index') }}" class="btn btn-warning">Cancel</a>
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
@endsection
