@extends('dashboard.layouts.master')

@section('title', 'Contact Us')

@section('content')

    <!-- BEGIN : Main Content-->
    <div class="main-content">
        <div class="content-wrapper">

            <!-- BEGIN :: include content header -->
            @include('dashboard.components.pages.content-header',['title' => 'Contact Us'])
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

                                <h4 class="card-title" style="display: inline">Contact Us</h4>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.search', ['found' => $contact_us])
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                        <tr>
                                            <th class="text-center">ID#</th>
                                            <th class="text-center">@lang('system.name')</th>
                                            <th class="text-center">@lang('system.phone')</th>
                                            <th class="text-center">@lang('system.email')</th>
                                            <th class="text-center">@lang('system.subject')</th>
                                            <th class="text-center">@lang('system.seen')</th>
                                            <th class="text-center">@lang('system.date')</th>
                                            <th class="text-center">@lang('system.tools')</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($contact_us as $data)
                                            <tr>
                                                <td class="text-center">{{ $data->id }}</td>
                                                <td class="text-center">{{ $data->name }}</td>
                                                <td class="text-center">{{ $data->phone }}</td>
                                                <td class="text-center">{{ $data->email ?? '-' }}</td>
                                                <td class="text-center">{{ $data->subject }}</td>
                                                <td class="text-center">
                                                    <button type="button" class="btn {{ $data->show == 1 ? 'btn-info' : 'btn-warning' }}">
                                                        {{ $data->show == 1 ? __('system.new') : __('system.seen') }}
                                                    </button>
                                                </td>

                                                <td class="text-center">{{ $data->created_at }}</td>

                                                <td class="text-center">
                                                    <a href="{{ route('contact-us.show', $data->id) }}"
                                                       data-placement="top"
                                                       data-toggle="tooltip"
                                                       title=" @lang('system.message-details') "
                                                       class="btn btn-raised btn-icon btn-info mr-1">
                                                        <i class="fa fa-eye"></i>
                                                    </a>

                                                    <!-- BEGIN :: include delete btn -->
                                                    @include('dashboard.components.btn.delete-btn', [
                                                        'modal_target' => '#delete-contact-us-modal',
                                                        'name' => $data->name,
                                                        'url' => route('contact-us.destroy', $data->id),
                                                        'btn_id' => 'delete-contact-us'
                                                    ])
                                                    <!-- END :: include delete btn -->
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3"></td>
                                                <td class="text-center"> @lang('messages.there_are_no_data') </td>
                                                <td colspan="3"></td>
                                            </tr>
                                        @endforelse
                                        </tbody>
                                    </table>

                                    {{ $contact_us->links() }}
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
        'modal_id' => 'delete-contact-us-modal',
        'form_id' => 'delete-contact-us-form',
        'delete_title' => 'Contact us',
        'btn_delete_id' => '#delete-contact-us'
    ])
    <!-- End : include delete modal -->
@stop
