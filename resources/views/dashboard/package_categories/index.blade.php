@extends('dashboard.layouts.master')

@section('title', 'Package Categories')

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            <section id="basic-form-layouts">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Package Categories</h4>
                                <a href="{{ route('dashboard.package_categories.create') }}" class="btn btn-primary">Create New Category</a>
                            </div>
                            <div class="card-content">
                                @include('dashboard.components.alert.success-alert')
                                @include('dashboard.components.search', ['found' => $packageCategories])
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                            <th>Image</th>

                                                <th>Name (EN)</th>
                                                <th>Name (AR)</th>
                                                <th>Description (EN)</th>
                                                <th>Description (AR)</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($packageCategories as $category)
                                                <tr>
                                                <td>@if($category->image_url)<img src="{{ $category->image_url }}" alt="" style="width: 56px;">@endif</td>

                                                    <td>{{ $category->name_en }}</td>
                                                    <td>{{ $category->name_ar }}</td>
                                                    <td>{{ $category->description_en }}</td>
                                                    <td>{{ $category->description_ar }}</td>
                                                    <td>@if($category->is_published)<span class="badge badge-success">Shown on the site</span>@else<span class="badge badge-secondary">Hidden</span>@endif</td>
                                                    <td>
                                                        <a href="{{ route('dashboard.package_categories.edit', $category->id) }}" class="btn btn-info">Edit</a>
                                                        <form action="{{ route('dashboard.package_categories.destroy', $category->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('{{ app('translator')->getLocale() === 'ar' ? 'تمسح القسم ده بكل الباقات اللي فيه من الموقع؟' : 'Delete this category with all its packages from the site?' }}')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Delete</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{ $packageCategories->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
