@extends('dashboard.layouts.master')

@section('title', 'Add a package')

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => 'Add a package'])
            <div class="card">
                <div class="card-body">
                    @include('dashboard.components.alert.failed-alert')
                    <form method="post" action="{{ route('dashboard.packages.store') }}">
                        @csrf
                        @include('dashboard.packages._form')
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <a href="{{ route('dashboard.packages.index') }}" class="btn btn-warning">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
