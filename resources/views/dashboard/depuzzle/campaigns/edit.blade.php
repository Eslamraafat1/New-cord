@extends('dashboard.layouts.master')

@section('title', 'Edit Campaign')

@section('content')
<div class="main-content">
<div class="content-wrapper">
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="m-0">{{ $campaign->name_en ?? $campaign->name }} <small class="text-muted">— {{ $campaign->name_ar }}</small></h2>
        <a href="{{ route('dashboard.depuzzle.campaigns.index') }}" class="btn btn-link">← Back</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some errors:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    @include('dashboard.depuzzle.campaigns._form', [
        'action' => route('dashboard.depuzzle.campaigns.update', $campaign),
        'method' => 'PUT',
        'campaign' => $campaign,
    ])

    <hr class="my-4">

    <h3>Logo pieces</h3>
    <p class="text-muted">
        Upload 3 pieces of the logo. Choose <strong>which one</strong> will be the missing slot
        (the other two display on the board; the missing one is what players drag in).
    </p>

    @php
        $logoPieces = $campaign->logoPieces->keyBy('position');
        $currentMissing = optional($campaign->missingLogoPiece())->position ?? 1;
    @endphp

    <form action="{{ route('dashboard.depuzzle.campaigns.logo-pieces.save', $campaign) }}"
          method="POST" enctype="multipart/form-data" class="card p-4 mb-4">
        @csrf
        <div class="row">
            @for ($i = 1; $i <= 3; $i++)
                @php $existing = $logoPieces->get($i); @endphp
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 text-center">
                        <strong class="d-block mb-2">Position {{ $i }}</strong>

                        <div style="height: 140px; display:flex; align-items:center; justify-content:center; background:#f5f5f5; border-radius:.5rem; margin-bottom:.5rem;">
                            @if($existing && $existing->asset_path)
                                <img src="{{ $existing->asset_url }}" alt="piece-{{ $i }}"
                                     style="max-width:100%; max-height:130px; object-fit:contain;">
                            @else
                                <span class="text-muted small">No image</span>
                            @endif
                        </div>

                        <input type="hidden" name="pieces[{{ $i - 1 }}][position]" value="{{ $i }}">
                        <input type="file" name="pieces[{{ $i - 1 }}][image]"
                               accept="image/png,image/jpeg,image/webp,image/svg+xml"
                               class="form-control form-control-sm">

                        <div class="form-check mt-2">
                            <input type="radio" name="missing_position" value="{{ $i }}"
                                   class="form-check-input" id="missing_{{ $i }}"
                                   {{ $currentMissing === $i ? 'checked' : '' }}>
                            <label for="missing_{{ $i }}" class="form-check-label">
                                Missing slot (players drag a piece here)
                            </label>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
        <button class="btn btn-primary">Save logo pieces</button>
    </form>

    <hr class="my-4">

    <h3>Reward options ({{ $campaign->pieces->count() }}/3 required)</h3>
    <p class="text-muted">
        All three reward options look identical to the player (the missing logo piece image).
        The only difference is the reward each one grants.
    </p>
    <p class="text-muted">Each piece is visually identical but tied to a unique reward. Need at least 3 active to run the campaign.</p>

    <div class="card p-3 mb-3">
        <h5>Add a piece</h5>
        @include('dashboard.depuzzle.pieces._form', [
            'action' => route('dashboard.depuzzle.campaigns.pieces.store', $campaign),
            'method' => 'POST',
            'piece' => null,
        ])
    </div>

    @foreach($campaign->pieces as $piece)
        <div class="card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-start">
                <h5 class="m-0">Piece #{{ $piece->id }} — {{ $piece->label }}</h5>
                <form action="{{ route('dashboard.depuzzle.campaigns.pieces.destroy', [$campaign, $piece]) }}" method="POST" onsubmit="return confirm('Remove this piece?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Remove</button>
                </form>
            </div>
            @include('dashboard.depuzzle.pieces._form', [
                'action' => route('dashboard.depuzzle.campaigns.pieces.update', [$campaign, $piece]),
                'method' => 'PUT',
                'piece' => $piece,
            ])
        </div>
    @endforeach
</div>
</div>
</div>
@endsection
