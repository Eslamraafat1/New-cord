@extends('dashboard.layouts.master')

@section('title', 'De-Puzzle Leads')

@push('styles')
<style>
    .depuzzle-reward-badge {
        display: inline-flex; align-items: center; gap: .35rem;
        padding: .3rem .7rem; border-radius: 999px;
        background: linear-gradient(135deg, rgba(6,40,66,.08), rgba(209,111,43,.1));
        border: 1px solid rgba(6,40,66,.15);
        font-size: .82rem; font-weight: 600;
    }
    .depuzzle-reward-percent {
        color: #d16f2b; font-weight: 800; font-size: .95rem;
    }
    .depuzzle-reward-bonus {
        color: #062842; opacity: .75; font-size: .78rem;
        border-inline-start: 1px solid rgba(6,40,66,.2); padding-inline-start: .5rem;
    }
    .depuzzle-reward-hero {
        padding: 1.25rem 1.5rem; border-radius: .85rem;
        background: linear-gradient(135deg, #062842 0%, #22435c 100%);
        color: #fff; box-shadow: 0 6px 20px rgba(6,40,66,.2);
        display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;
    }
    .depuzzle-reward-hero-percent {
        font-size: 2.5rem; font-weight: 900;
        background: linear-gradient(135deg, #d16f2b, #d16f2b);
        -webkit-background-clip: text; background-clip: text;
        -webkit-text-fill-color: transparent; color: transparent;
        line-height: 1;
    }
    .depuzzle-reward-hero-body { flex: 1; min-width: 180px; }
    .depuzzle-reward-hero-label {
        font-size: .72rem; text-transform: uppercase; letter-spacing: .08em;
        color: rgba(255,255,255,.55); margin-bottom: .15rem;
    }
    .depuzzle-reward-hero-bonus {
        color: #d16f2b; font-weight: 600; font-size: .95rem; margin-top: .3rem;
    }
</style>
@endpush

@section('content')
<div class="main-content">
<div class="content-wrapper">
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="m-0">De-Puzzle Leads</h2>
        <a href="{{ route('dashboard.depuzzle.leads.export', request()->query()) }}" class="btn btn-outline-primary">Export CSV</a>
    </div>

    <form method="GET" class="mb-3">
        <input type="search" name="q" class="form-control" placeholder="Search name, phone, email"
               value="{{ request('q') }}">
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Campaign</th>
                        <th>Reward</th>
                        <th>Attempts</th>
                        <th>When</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr>
                            <td>{{ $lead->id }}</td>
                            <td>{{ $lead->full_name }}</td>
                            <td>{{ $lead->phone_number }}</td>
                            <td>{{ $lead->email ?? '—' }}</td>
                            <td>{{ $lead->gameSession?->campaign?->name ?? '—' }}</td>
                            <td>
                                @if($lead->rewardPiece)
                                    <span class="depuzzle-reward-badge">
                                        <span class="depuzzle-reward-percent">{{ $lead->rewardPiece->discount_percentage }}%</span>
                                        @if($lead->rewardPiece->bonus_type !== 'none')
                                            <span class="depuzzle-reward-bonus">+ {{ $lead->rewardPiece->bonus_type }}</span>
                                        @endif
                                    </span>
                                @else
                                    <span class="text-muted">none</span>
                                @endif
                            </td>
                            <td>{{ $lead->gameSession?->attempts_used ?? 0 }}</td>
                            <td><small>{{ $lead->created_at?->diffForHumans() }}</small></td>
                            <td><a href="{{ route('dashboard.depuzzle.leads.show', $lead) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">No leads yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $leads->links() }}</div>
</div>
</div>
</div>
@endsection
