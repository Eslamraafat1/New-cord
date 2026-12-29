@extends('dashboard.layouts.master')

@section('title', 'Edit package')

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => 'Edit package'])
            <div class="card">
                <div class="card-body">
                    @include('dashboard.components.alert.failed-alert')
                    <form method="post" action="{{ route('dashboard.packages.update', $package->id) }}">
                        @csrf
                        @method('PUT')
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
