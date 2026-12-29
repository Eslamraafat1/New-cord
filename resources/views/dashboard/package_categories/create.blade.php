@extends('dashboard.layouts.master')

@section('title', 'Add a package category')

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => 'Add a package category'])
            <div class="card">
                <div class="card-body">
                    @include('dashboard.components.alert.failed-alert')
                    <form method="post" action="{{ route('dashboard.package_categories.store') }}" enctype="multipart/form-data">
                        @csrf
                        @include('dashboard.package_categories._form')
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <a href="{{ route('dashboard.package_categories.index') }}" class="btn btn-warning">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
