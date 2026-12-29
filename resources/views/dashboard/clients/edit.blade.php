@extends('dashboard.layouts.master')

@section('title', 'Edit Client')

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => 'Edit Client'])

            <section id="form-action-layouts">
                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                <form action="{{ route('clients.update', $client->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="name_ar">Client Name (Arabic)</label>
        <input type="text" id="name_ar" class="form-control" name="name_ar" value="{{ $client->name_ar }}" required>
    </div>
    
    <div class="form-group">
        <label for="name_en">Client Name (English)</label>
        <input type="text" id="name_en" class="form-control" name="name_en" value="{{ $client->name_en }}" required>
    </div>

    <div class="form-group">
        <label for="image">Client Image</label>
        <input type="file" id="image" class="form-control" name="image">
        <img src="{{ $client->client_image_url }}" alt="{{ $client->name_en }}" style="width: 75px; height: 50px;" class="mt-2">
    </div>
    <div class="form-group" hidden>
    <label for="alt_image_ar">Alt Image (Arabic)</label>
    <input type="text" id="alt_image_ar" class="form-control" name="alt_image_ar" value="{{ old('alt_image_ar', $client->alt_image_ar ?? '') }}">
</div>

<div class="form-group" hidden>
    <label for="alt_image_en">Alt Image (English)</label>
    <input type="text" id="alt_image_en" class="form-control" name="alt_image_en" value="{{ old('alt_image_en', $client->alt_image_en ?? '') }}">
</div>

<div class="form-group" hidden>
    <label for="slug_ar">Slug (Arabic)</label>
    <input type="text" id="slug_ar" class="form-control" name="slug_ar" value="{{ old('slug_ar', $client->slug_ar ?? '') }}">
</div>

<div class="form-group" hidden>
    <label for="slug_en">Slug (English)</label>
    <input type="text" id="slug_en" class="form-control" name="slug_en" value="{{ old('slug_en', $client->slug_en ?? '') }}">
</div>

<div class="form-group" hidden>
    <label for="meta_description_ar">Meta Description (Arabic)</label>
    <textarea id="meta_description_ar" class="form-control" name="meta_description_ar">{{ old('meta_description_ar', $client->meta_description_ar ?? '') }}</textarea>
</div>

<div class="form-group" hidden>
    <label for="meta_description_en">Meta Description (English)</label>
    <textarea id="meta_description_en" class="form-control" name="meta_description_en">{{ old('meta_description_en', $client->meta_description_en ?? '') }}</textarea>
</div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <i class="fa fa-check-square-o"></i> Update
        </button>
        <a href="{{ route('clients.index') }}" class="btn btn-warning">
            <i class="ft-x"></i> Cancel
        </a>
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
