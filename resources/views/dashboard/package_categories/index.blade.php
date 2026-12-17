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
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                            <th>Image</th>

                                                <th>Name (EN)</th>
                                                <th>Name (AR)</th>
                                                <th>Description (EN)</th>
                                                <th>Description (AR)</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($packageCategories as $category)
                                                <tr>
                                                <td><img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name_en }}" style="width: 100px;"></td>

                                                    <td>{{ $category->name_en }}</td>
                                                    <td>{{ $category->name_ar }}</td>
                                                    <td>{{ $category->description_en }}</td>
                                                    <td>{{ $category->description_ar }}</td>
                                                    <td>
                                                        <a href="{{ route('dashboard.package_categories.edit', $category->id) }}" class="btn btn-info">Edit</a>
                                                        <form action="{{ route('dashboard.package_categories.destroy', $category->id) }}" method="POST" style="display:inline;">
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
