@extends('dashboard.layouts.master')

@section('title', 'De-Puzzle Campaigns')

@section('content')
<div class="main-content">
<div class="content-wrapper">
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="m-0">De-Puzzle Campaigns</h2>
        <div class="d-flex gap-2 flex-wrap">
            <form action="{{ route('dashboard.depuzzle.sessions.reset') }}" method="POST"
                  onsubmit="return confirm('Delete ALL game sessions, attempts, and leads? This cannot be undone.')"
                  class="d-inline">
                @csrf
                <button class="btn btn-outline-danger">🗑 Reset all sessions</button>
            </form>
            <a href="{{ route('dashboard.depuzzle.leads.index') }}" class="btn btn-outline-secondary">View Leads</a>
            <a href="{{ route('dashboard.depuzzle.campaigns.create') }}" class="btn btn-primary">+ New Campaign</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @include('dashboard.components.search', ['found' => $campaigns])
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Max attempts</th>
                        <th>Pieces</th>
                        <th>Sessions</th>
                        <th>Window</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($campaigns as $c)
                        <tr>
                            <td>{{ $c->id }}</td>
                            <td>{{ $c->name_en ?? $c->name }} <small class="text-muted d-block">{{ $c->name_ar }}</small></td>
                            <td><code>{{ $c->slug }}</code></td>
                            <td>
                                @if($c->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                            <td>{{ $c->max_attempts }}</td>
                            <td>{{ $c->pieces_count }}</td>
                            <td>{{ $c->sessions_count }}</td>
                            <td>
                                <small>
                                    {{ optional($c->starts_at)->format('Y-m-d') ?? '—' }}
                                    →
                                    {{ optional($c->ends_at)->format('Y-m-d') ?? '—' }}
                                </small>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('dashboard.depuzzle.campaigns.edit', $c) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('dashboard.depuzzle.campaigns.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this campaign and all its pieces?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">No campaigns yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $campaigns->links() }}</div>
</div>
</div>
</div>
@endsection
