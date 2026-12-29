@extends('dashboard.layouts.master')

@section('title', 'Sliders')

@section('content')

    <!-- BEGIN : Main Content-->
    <div class="main-content">
        <div class="content-wrapper">

            <!-- BEGIN :: include content header -->
            @include('dashboard.components.pages.content-header', ['title' => __('system.all-sliders')])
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

                                <h4 class="card-title" style="display: inline">@lang('system.all-sliders')</h4>

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('sliders.create')  }}">
                                    <i class="fa fa-plus"></i>
                                    @lang('system.create-new')
                                </a>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.search', ['found' => $sliders])
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                        <tr>
                                            <th>#ID</th>
                                            <th>@lang('system.image')</th>
                                            <th>@lang('system.title')</th>
                                            <th>@lang('system.tools')</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($sliders as $slider)
                                                <tr>
                                                    <td>{{ $slider->id }}</td>
                                                    <td>
                                                        <img class="media-object round-media" src="{{ $slider->slider_background_image }}" alt="{{ $slider->title_en }}" style="height: 50px;width: 75px">
                                                    </td>
                                                    <td>{{ $slider->title_en }} / {{ $slider->title_ar }}</td>
                                                    <td>
                                                        <a href="{{ route('sliders.edit', $slider->id) }}"
                                                           class="btn btn-raised btn-info btn-min-width mr-1">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        <!-- BEGIN :: include delete btn -->
                                                        @include('dashboard.components.btn.delete-btn', [
                                                            'modal_target' => '#delete-slider-modal',
                                                            'name' => $slider->title_en . ' / ' . $slider->title_ar,
                                                            'url' => route('sliders.destroy', $slider->id),
                                                            'btn_id' => 'delete-slider'
                                                        ])
                                                        <!-- END :: include delete btn -->
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td></td>
                                                    <td colspan="3"> @lang('messages.there_are_no_data') </td>
                                                    <td></td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    {{ $sliders->links() }}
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
        'modal_id' => 'delete-slider-modal',
        'form_id' => 'delete-slider-form',
        'delete_title' => __('system.slider'),
        'btn_delete_id' => '#delete-slider'
    ])
    <!-- End : include delete modal -->
@stop
