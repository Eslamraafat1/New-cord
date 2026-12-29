@extends('dashboard.layouts.master')

@section('title', __('Product Items'))

@section('content')
    <!-- BEGIN : Main Content-->
    <div class="main-content">
        <div class="content-wrapper">
            <!-- BEGIN :: include content header -->
            @include('dashboard.components.pages.content-header',['title' => __('Product Items')])
            <!-- END :: include content header -->

            <!--Shopping cart starts-->
            <section id="shopping-cart">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <!-- BEGIN :: include alert error section -->
                                @include('dashboard.components.alert.failed-alert')
                                <!-- END :: include alert error section -->

                                <!-- BEGIN :: include alert error section -->
                                @include('dashboard.components.alert.warning-alert')
                                <!-- END :: include alert error section -->

                                <!-- BEGIN :: include alert success section -->
                                @include('dashboard.components.alert.success-alert')
                                <!-- END :: include alert success section -->

                                <h4 class="card-title" style="display: inline">@lang('Product Items')</h4>

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('offers.products.create', $offer->id) }}">
                                    <i class="fa fa-plus"></i>
                                    @lang('system.create-new')
                                </a>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.search', ['found' => $products])
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                            <tr>
                                                <th>#ID</th>
                                                <th>@lang('system.image')</th>
                                                <th>@lang('Title (EN)')</th>
                                                <th>@lang('Title (AR)')</th>
                                                <th>@lang('system.tools')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($products as $product)
                                                <tr>
                                                    <td>{{ $product->id }}</td>
                                                    <td>
                                                    <img class="media-object round-media" src="{{ $product->offer_product_image  }}" alt="{{ $product->name_en }}" style="height: 50px;width: 75px" />
                                                    </td>
                                                    <td>{{ $product->name_en }}</td>
                                                    <td>{{ $product->name_ar }}</td>
                                                    <td>
                                                        <a href="{{ route('offers.products.edit', [$offer->id, $product->id]) }}" class="btn btn-raised btn-info btn-min-width mr-1">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        <!-- BEGIN :: include delete btn -->
                                                        @include('dashboard.components.btn.delete-btn', [
                                                            'modal_target' => '#delete-offer-modal',
                                                            'name' => $product->name_en,
                                                            'url' => route('offers.products.destroy', [$offer->id, $product->id]),
                                                            'btn_id' => 'delete-offer'
                                                        ])
                                                        <!-- END :: include delete btn -->
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4">@lang('messages.there_are_no_data')</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    {{ $products->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <!-- END : End Main Content-->

    <!-- Begin : include delete modal -->
    @include('dashboard.components.modals.delete-modal', [
        'modal_id' => 'delete-offer-modal',
        'form_id' => 'delete-offer-form',
        'delete_title' => __('system.offer'),
        'btn_delete_id' => '#delete-offer'
    ])
    <!-- End : include delete modal -->
@stop
