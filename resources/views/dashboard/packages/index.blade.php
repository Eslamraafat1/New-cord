@extends('dashboard.layouts.master')

@section('title', 'Packages')

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            <section id="basic-form-layouts">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Packages</h4>
                                <a href="{{ route('dashboard.packages.create') }}" class="btn btn-primary">Create New Package</a>
                            </div>
                            <div class="card-content">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Number</th>
                                                <th>Title (EN)</th>
                                                <th>Title (AR)</th>
                                                <th>Category</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($packages as $package)
                                                <tr>
                                                    <td>{{ $package->number }}</td>
                                                    <td>{{ $package->title_en }}</td>
                                                    <td>{{ $package->title_ar }}</td>
                                                    <td>{{ $package->category->name }}</td>
                                                    <td>
                                                        <a href="{{ route('dashboard.packages.edit', $package->id) }}" class="btn btn-info">Edit</a>
                                                        <form action="{{ route('dashboard.packages.destroy', $package->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Delete</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{ $packages->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
