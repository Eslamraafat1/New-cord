@extends('dashboard.layouts.master')

@section('title', __('system.galleries'))

@section('content')

    <!-- BEGIN : Main Content-->
    <div class="main-content">
        <div class="content-wrapper">

            <!-- BEGIN :: include content header -->
            @include('dashboard.components.pages.content-header',['title' => __('system.galleries')])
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

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('galleries.create')  }}">
                                    <i class="fa fa-plus"></i>
                                    @lang('system.create-new')
                                </a>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.search', ['found' => $galleries])
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                        <tr>
                                            <th>#ID</th>
                                            <th>@lang('system.video')</th>
                                            <th>@lang('system.title')</th>
                                            <th>@lang('system.tools')</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($galleries as $gallery)
                                                <tr>
                                                    <td>{{ $gallery->id }}</td>
                                                    <td>
                                                    <video class="media-object round-media" style="height: 50px; width: 75px" controls>
        <source src="{{ $gallery->galleryVideo ?? asset('path/to/default/video/placeholder.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>
                                                    </td>
                                                    <td>{{ $gallery->title }}</td>
                                                    <td>
                                                        <a href="{{ route('galleries.edit', $gallery->id) }}"
                                                           class="btn btn-raised btn-info btn-min-width mr-1">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        <!-- BEGIN :: include delete btn -->
                                                        @include('dashboard.components.btn.delete-btn', [
                                                            'modal_target' => '#delete-gallery-modal',
                                                            'name' => $gallery->name,
                                                            'url' => route('galleries.destroy',$gallery->id),
                                                            'btn_id' => 'delete-gallery'
                                                        ])
                                                        <!-- END :: include delete btn -->
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td></td>
                                                    <td colspan="2"> @lang('messages.there_are_no_data') </td>
                                                    <td></td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    {{ $galleries->links() }}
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
        'modal_id' => 'delete-gallery-modal',
        'form_id' => 'delete-gallery-form',
        'delete_title' => 'Video',
        'btn_delete_id' => '#delete-gallery'
    ])
    <!-- End : include delete modal -->
@stop
