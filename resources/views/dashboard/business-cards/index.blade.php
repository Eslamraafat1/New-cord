@extends('dashboard.layouts.master')
@section('title', 'QR Business Cards')
@section('content')
<div class="main-content">
    <div class="content-wrapper">
        <section>
            @include('dashboard.components.pages.content-header', ['title' => 'QR Business Cards'])
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <a href="{{ route('business-cards.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> Create New Card</a>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                @if(session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif
                                @include('dashboard.components.search', ['found' => $cards])
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Photo</th>
                                                <th>Name</th>
                                                <th>Job Title</th>
                                                <th>Email</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($cards as $card)
                                                <tr>
                                                    <td>{{ $card->id }}</td>
                                                    <td>
                                                        @if($card->photo)
                                                            <img src="{{ asset($card->photo) }}" alt="{{ $card->name }}" width="50" height="50" style="border-radius:50%;object-fit:cover;">
                                                        @else
                                                            <span class="text-muted">No photo</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $card->name }}</td>
                                                    <td>{{ $card->job_title }}</td>
                                                    <td>{{ $card->email }}</td>
                                                    <td>
                                                        <a href="{{ route('business-cards.show', $card->id) }}" class="btn btn-sm btn-info" title="View QR"><i class="fa fa-qrcode"></i></a>
                                                        <a href="{{ route('business-cards.edit', $card->id) }}" class="btn btn-sm btn-warning" title="Edit"><i class="fa fa-pencil"></i></a>
                                                        <a href="{{ route('business-cards.download-vcard', $card->id) }}" class="btn btn-sm btn-primary" title="Download vCard"><i class="fa fa-download"></i></a>
                                                        <form action="{{ route('business-cards.destroy', $card->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure?')">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete"><i class="fa fa-trash"></i></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="6" class="text-center">No business cards yet</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                {{ $cards->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
