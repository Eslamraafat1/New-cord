@extends('dashboard.layouts.master')

@section('title', 'Edit certification')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
@endpush

@section('content')

    <div class="main-content">
        <div class="content-wrapper">
            <!-- Basic form layout section start -->
            <section id="basic-form-layouts">

                <!-- BEGIN :: include page content header -->
                @include('dashboard.components.pages.content-header', ['title' => 'Edit certification'])
                <!-- END :: include page content header -->

                <div class="row">
                    <div class="col-md-12">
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
                            </div>

                            <div class="card-content">
                                <div class="px-3">
                                    <form class="form" method="post" action="{{ route('certifications.update', $certification->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')

                                        <!-- BEGIN :: include admin details section -->
                                        <div class="form-body">

                                            <div class="row justify-content-center">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="phone">@lang('system.image')</label>

                                                        <input type="file"
                                                               name="image"
                                                               id="input-file-now-custom-1"
                                                               class="dropify @error('image') is-invalid @enderror"
                                                               data-default-file="{{ $certification->certification_image }}" />

                                                        @error('image')
                                                            <small class="help-block text-danger"> {{ $message }} </small>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="phone">@lang('system.file')</label>

                                                        <input type="file"
                                                               name="file"
                                                               id="input-file-now-custom-1"
                                                               class="dropify @error('file') is-invalid @enderror"
                                                               data-default-file="{{ $certification->certification_file }}" />

                                                        @error('file')
                                                            <small class="help-block text-danger"> {{ $message }} </small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="name">@lang('system.name')</label>

                                                        <input type="text"
                                                               name="name"
                                                               placeholder="@lang('system.name')"
                                                               id="name"
                                                               value="{{ $certification->name }}"
                                                               class="form-control @error('name') is-invalid @enderror" />

                                                        @error('name')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- END :: include admin details section -->

                                        <!-- BEGIN :: include create btn group section -->
                                        @include('dashboard.components.btn.edit-btn-group',['url' => route("certifications.index")])
                                        <!-- END :: include create btn group section -->
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@stop

@push('js')
    <script src="{{ asset('assets/admin/custom/dropify/dist/js/dropify.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Basic
            $('.dropify').dropify();
        });
    </script>
@endpush

