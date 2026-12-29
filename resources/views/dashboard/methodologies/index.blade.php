@extends('dashboard.layouts.master')

@section('title', 'All Methodologies')

@section('content')

    <!-- BEGIN : Main Content-->
    <div class="main-content">
        <div class="content-wrapper">

            <!-- BEGIN :: include content header -->
            @include('dashboard.components.pages.content-header', ['title' => 'All Methodologies'])
            <!-- END :: include content header -->

            <!--Shopping cart starts-->
            <section id="methodologies">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <!-- BEGIN :: include alert error section -->
                                @include('dashboard.components.alert.failed-alert')
                                <!-- END :: include alert error section -->

                                <!-- BEGIN :: include alert warning section -->
                                @include('dashboard.components.alert.warning-alert')
                                <!-- END :: include alert warning section -->

                                <!-- BEGIN :: include alert success section -->
                                @include('dashboard.components.alert.success-alert')
                                <!-- END :: include alert success section -->

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('methodologies.create') }}">
                                    <i class="fa fa-plus"></i>
                                    @lang('system.create-new')
                                </a>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.search', ['found' => $methodologies])
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                            <tr>
                                                <th>#ID</th>
                                                <th>@lang('system.image')</th>
                                                <th>@lang('system.title') (EN)</th>
                                                <th>@lang('system.title') (AR)</th>
                                                <th>@lang('system.description') (EN)</th>
                                                <th>@lang('system.description') (AR)</th>
                                                <th>@lang('system.status')</th> <!-- Added column for Publish Status -->
                                                <th>@lang('system.tools')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($methodologies as $methodology)
                                                <tr>
                                                    <td>{{ $methodology->id }}</td>
                                                    <td>
                                                        <img class="media-object round-media" src="{{ asset('storage/' . $methodology->image) }}" alt="{{ $methodology->title_en }}" style="height: 50px;width: 75px">
                                                    </td>
                                                    <td>{{ $methodology->title_en }}</td>
                                                    <td>{{ $methodology->title_ar }}</td>
                                                    <td>{{ \App\Support\PlainText::preview($methodology->description_en) }}</td>
                                                    <td>{{ \App\Support\PlainText::preview($methodology->description_ar) }}</td>
                                                    <td>
                                                        @if($methodology->is_published)
                                                            <span class="badge badge-success">Published</span>
                                                        @else
                                                            <span class="badge badge-secondary">Draft</span>
                                                        @endif
                                                    </td> <!-- Display publish status -->
                                                    <td>
                                                        <a href="{{ route('methodologies.edit', $methodology->id) }}"
                                                           class="btn btn-raised btn-info btn-min-width mr-1">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        <!-- Toggle publish status -->
                                                        <form action="{{ route('methodologies.toggle', $methodology->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit" class="btn btn-raised btn-warning btn-min-width mr-1">
                                                                @if($methodology->is_published)
                                                                    <i class="fa fa-eye-slash"></i> Unpublish
                                                                @else
                                                                    <i class="fa fa-eye"></i> Publish
                                                                @endif
                                                            </button>
                                                        </form>

                                                        <!-- BEGIN :: include delete btn -->
                                                        @include('dashboard.components.btn.delete-btn', [
                                                            'modal_target' => '#delete-methodology-modal',
                                                            'name' => $methodology->title_en,
                                                            'url' => route('methodologies.destroy', $methodology->id),
                                                            'btn_id' => 'delete-methodology'
                                                        ])
                                                        <!-- END :: include delete btn -->
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td></td>
                                                    <td colspan="7"> @lang('messages.there_are_no_data') </td> <!-- Updated colspan -->
                                                    <td></td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    {{ $methodologies->links() }}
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
        'modal_id' => 'delete-methodology-modal',
        'form_id' => 'delete-methodology-form',
        'delete_title' => 'Methodology',
        'btn_delete_id' => '#delete-methodology'
    ])
    <!-- End : include delete modal -->
@stop
