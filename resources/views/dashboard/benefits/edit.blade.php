@extends('dashboard.layouts.master')

@section('title', 'Edit Benefit')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
@endpush

@section('content')

    <div class="main-content">
        <div class="content-wrapper">
            <!-- Basic form layout section start -->
            <section id="basic-form-layouts">

                <!-- BEGIN :: include page content header -->
                @include('dashboard.components.pages.content-header', ['title' => 'Edit Benefit'])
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
                                    <form class="form" method="post" action="{{ route('benefits.update', $benefit->id) }}" enctype="multipart/form-data">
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
                                                               data-default-file="{{ asset($benefit->benefit_image) }}" />

                                                        @error('image')
                                                            <small class="help-block text-danger"> {{ $message }} </small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="title">@lang('system.title')</label>

                                                        <input type="text"
                                                               name="title"
                                                               placeholder="@lang('system.title')"
                                                               id="title"
                                                               value="{{ $benefit->title }}"
                                                               class="form-control @error('title') is-invalid @enderror" />

                                                        @error('title')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="description_input">@lang('system.description')</label>

                                                        <textarea
                                                            name="description"
                                                            id="description_input"
                                                            cols="30"
                                                            class="form-control @error('description') is-invalid @enderror"
                                                            rows="4">{{ $benefit->description }}</textarea>

                                                        @error('description')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- END :: include admin details section -->

                                        <!-- BEGIN :: include create btn group section -->
                                        @include('dashboard.components.btn.edit-btn-group',['url' => route("benefits.index")])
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

