@extends('dashboard.layouts.master')

@section('title', 'All Clients')

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => 'All Clients'])

            <section id="shopping-cart">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <a class="btn btn-info float-right" href="{{ route('clients.create') }}">
                                    <i class="fa fa-plus"></i> Add New Client
                                </a>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.alert.success-alert')
                                    @include('dashboard.components.search', ['found' => $clients])
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                            <tr>
                                                <th>#ID</th>
                                                <th>Image</th>
                                                <th>Name (EN)</th>
                                                <th>Name (AR)</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    @foreach($clients as $client)
        <tr>
            <td>{{ $client->id }}</td>
            <td>
                <img src="{{ $client->client_image_url }}" alt="{{ $client->name_en }}" style="width: 75px; height: 50px;">
            </td>
            <td>{{ $client->name_en }} (EN)</td>
            <td>{{ $client->name_ar }} (AR)</td>
            <td>
                <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-info">
                    <i class="fa fa-pencil"></i> Edit
                </a>
                <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                        <i class="fa fa-trash"></i> Delete
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody>

                                    </table>
                                    <!-- This is where the pagination links will be displayed -->
                                    {{ $clients->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
