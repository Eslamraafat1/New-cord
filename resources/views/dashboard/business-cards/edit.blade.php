@extends('dashboard.layouts.master')
@section('title', 'Edit Business Card')
@section('content')
<div class="main-content">
    <div class="content-wrapper">
        <section>
            @include('dashboard.components.pages.content-header', ['title' => 'Edit Business Card'])
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-content">
                            <div class="px-3">
                                <form class="form" method="POST" action="{{ route('business-cards.update', $card->id) }}" enctype="multipart/form-data">
                                    @csrf @method('PUT')
                                    @include('dashboard.business-cards._form')
                                    <div class="form-actions text-right py-2">
                                        <a href="{{ route('business-cards.index') }}" class="btn btn-secondary mr-1"><i class="fa fa-arrow-left"></i> Back</a>
                                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update & Regenerate QR</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
