@extends('dashboard.layouts.master')

@section('title', 'Manage Page Settings')

@section('content')
    <div class="container" style="width: 75%; right:0; margin-right:40px;">
        <h1 class="text-center my-12">Manage Page Settings</h1>
        @include('dashboard.components.alert.success-alert')
        @include('dashboard.components.search', ['found' => $pageSettings])
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Page Name</th>
                        <th>Canonical URL (EN)</th>
                        <th>Canonical URL (AR)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pageSettings as $pageSetting)
                        <tr>
                            <td>{{ $pageSetting->page_name }}</td>
                            <td>{{ $pageSetting->canonical_url_en }}</td>
                            <td>{{ $pageSetting->canonical_url_ar }}</td>
                            <td>
                                <a href="{{ route('page-settings.edit', $pageSetting->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
