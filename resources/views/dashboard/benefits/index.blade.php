@extends('dashboard.layouts.master')

@section('title', 'All benefits')

@section('content')

    <!-- BEGIN : Main Content-->
    <div class="main-content">
        <div class="content-wrapper">

            <!-- BEGIN :: include content header -->
            @include('dashboard.components.pages.content-header', ['title' => 'All benefits'])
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

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('benefits.create')  }}">
                                    <i class="fa fa-plus"></i>
                                    @lang('system.create-new')
                                </a>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.search', ['found' => $benefits])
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
                                            @forelse($benefits as $benefit)
                                                <tr>
                                                    <td>{{ $benefit->id }}</td>
                                                    <td>
                                                        <img class="media-object round-media" src="{{ $benefit->benefitImage }}" alt="{{ $benefit->title }}" style="height: 50px;width: 75px">
                                                    </td>
                                                    <td>{{ $benefit->title }}</td>
                                                    <td>
                                                        <a href="{{ route('benefits.edit', $benefit->id) }}"
                                                           class="btn btn-raised btn-info btn-min-width mr-1">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        <!-- BEGIN :: include delete btn -->
                                                        @include('dashboard.components.btn.delete-btn', [
                                                            'modal_target' => '#delete-benefit-modal',
                                                            'name' => $benefit->name,
                                                            'url' => route('benefits.destroy', $benefit->id),
                                                            'btn_id' => 'delete-benefit'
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

                                    {{ $benefits->links() }}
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
        'modal_id' => 'delete-benefit-modal',
        'form_id' => 'delete-benefit-form',
        'delete_title' => 'benefit',
        'btn_delete_id' => '#delete-benefit'
    ])
    <!-- End : include delete modal -->
@stop
