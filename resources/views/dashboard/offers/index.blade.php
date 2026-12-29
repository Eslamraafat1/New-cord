@extends('dashboard.layouts.master')

@section('title', __('Services'))

@section('content')

    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => __('Services')])

            <section id="shopping-cart">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                @include('dashboard.components.alert.failed-alert')
                                @include('dashboard.components.alert.warning-alert')
                                @include('dashboard.components.alert.success-alert')

                                <h4 class="card-title" style="display: inline">Services</h4>

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('offers.create') }}">
                                    <i class="fa fa-plus"></i>
                                    @lang('system.create-new')
                                </a>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.search', ['found' => $offers])
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                            <tr>
                                                <th>#ID</th>
                                                <th>@lang('system.image')</th>
                                                <th>@lang('system.name') (EN)</th>
                                                <th>@lang('system.name') (AR)</th>
                                                <th>@lang('system.tools')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($offers as $offer)
                                                <tr>
                                                    <td>{{ $offer->id }}</td>
                                                    <td>
                                                        <img class="media-object round-media" src="{{ $offer->image }}" alt="{{ $offer->name_en }}" style="height: 50px;width: 75px">
                                                    </td>
                                                    <td>{{ $offer->name_en }}</td>
                                                    <td>{{ $offer->name_ar }}</td>
                                                    <td>
                                                        <a href="{{ route('offers.products.index', $offer->id) }}"
                                                           class="btn btn-raised btn-secondary btn-min-width mr-1">
                                                            <i class="fa fa-list"></i>
                                                        </a>

                                                        <a href="{{ route('offers.edit', $offer->id) }}"
                                                           class="btn btn-raised btn-info btn-min-width mr-1">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        @include('dashboard.components.btn.delete-btn', [
                                                            'modal_target' => '#delete-offer-modal',
                                                            'name' => $offer->name_en . ' / ' . $offer->name_ar,
                                                            'url' => route('offers.destroy', $offer->id),
                                                            'btn_id' => 'delete-offer'
                                                        ])
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5">@lang('messages.there_are_no_data')</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    {{ $offers->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    @include('dashboard.components.modals.delete-modal', [
        'modal_id' => 'delete-offer-modal',
        'form_id' => 'delete-offer-form',
        'delete_title' => __('system.offer'),
        'btn_delete_id' => '#delete-offer'
    ])
@stop
