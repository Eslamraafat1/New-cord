@extends('dashboard.layouts.master')

@section('title', 'Lead #' . $lead->id)

@push('styles')
<style>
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
    <a href="{{ route('dashboard.depuzzle.leads.index') }}" class="btn btn-link">← All leads</a>

    <div class="card p-4 mt-3">
        <h3>{{ $lead->full_name }}</h3>
        <dl class="row mb-0">
            <dt class="col-sm-3">Phone</dt><dd class="col-sm-9">{{ $lead->phone_number }}</dd>
            <dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $lead->email ?? '—' }}</dd>
            <dt class="col-sm-3">Campaign</dt><dd class="col-sm-9">{{ $lead->gameSession?->campaign?->name }}</dd>
            <dt class="col-sm-3">Session status</dt><dd class="col-sm-9">{{ $lead->gameSession?->status }}</dd>
            <dt class="col-sm-3">Attempts used</dt><dd class="col-sm-9">{{ $lead->gameSession?->attempts_used }}</dd>
            <dt class="col-sm-3">Reward</dt>
            <dd class="col-sm-9">
                @if($lead->rewardPiece)
                    <div class="depuzzle-reward-hero">
                        <div class="depuzzle-reward-hero-percent">{{ $lead->rewardPiece->discount_percentage }}%</div>
                        <div class="depuzzle-reward-hero-body">
                            <div class="depuzzle-reward-hero-label">Final reward</div>
                            <div>Discount off</div>
                            @if($lead->rewardPiece->bonus_type !== 'none')
                                <div class="depuzzle-reward-hero-bonus">
                                    + {{ $lead->rewardPiece->bonus_description_en ?? $lead->rewardPiece->bonus_type }}
                                </div>
                            @endif
                            @if(!empty($lead->rewardPiece->bonus_payload['code']))
                                <div class="mt-2"><small class="text-white-50">Code:</small>
                                    <code class="text-warning">{{ $lead->rewardPiece->bonus_payload['code'] }}</code>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <span class="text-muted">—</span>
                @endif
            </dd>
            <dt class="col-sm-3">Submitted</dt><dd class="col-sm-9">{{ $lead->created_at }}</dd>
        </dl>
    </div>

    <h4 class="mt-4">Attempt history</h4>
    <div class="card">
        <table class="table mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Piece</th><th>Outcome</th><th>Discount snapshot</th><th>Bonus snapshot</th><th>When</th></tr>
            </thead>
            <tbody>
                @foreach($lead->gameSession?->attempts ?? [] as $a)
                    <tr>
                        <td>{{ $a->id }}</td>
                        <td>{{ $a->piece?->label }}</td>
                        <td>{{ $a->outcome }}</td>
                        <td>{{ $a->discount_snapshot }}%</td>
                        <td>{{ $a->bonus_snapshot }}</td>
                        <td><small>{{ $a->created_at }}</small></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
</div>
@endsection
