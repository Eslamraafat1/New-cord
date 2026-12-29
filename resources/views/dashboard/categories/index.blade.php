@extends('dashboard.layouts.master')

@section('title', 'All Categories')

@section('content')
    <!-- BEGIN : Main Content-->
    <div class="main-content">
        <div class="content-wrapper">
            <!-- BEGIN :: include content header -->
            @include('dashboard.components.pages.content-header', ['title' => 'All Categories'])
            <!-- END :: include content header -->

            <!-- Shopping cart starts -->
            <section id="shopping-cart">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <!-- BEGIN :: include alert sections -->
                                @include('dashboard.components.alert.failed-alert')
                                @include('dashboard.components.alert.warning-alert')
                                @include('dashboard.components.alert.success-alert')
                                <!-- END :: include alert sections -->

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('categories.create') }}">
                                    <i class="fa fa-plus"></i>
                                    @lang('system.create-new')
                                </a>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.search', ['found' => $categories])
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                        <tr>
                                            <th>#ID</th>
                                            <th>@lang('system.image')</th>
                                            <th>@lang('Name(EN)')</th>
                                            <th>@lang('Name(AR)')</th>
                                            <th>@lang('system.tools')</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($categories as $category)
                                            <tr>
                                                <td>{{ $category->id }}</td>
                                                <td>
                                                    <img class="media-object round-media" src="{{ $category->category_image }}" alt="{{ $category->name_en }}" style="height: 50px;width: 75px">
                                                </td>
                                                <td>{{ $category->name_en }}</td>
                                                <td>{{ $category->name_ar }}</td>
                                                <td>
                                                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-raised btn-info btn-min-width mr-1">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>

                                                    <!-- BEGIN :: include delete btn -->
                                                    @include('dashboard.components.btn.delete-btn', [
                                                        'modal_target' => '#delete-category-modal',
                                                        'name' => $category->name_en,
                                                        'url' => route('categories.destroy', $category->id),
                                                        'btn_id' => 'delete-category'
                                                    ])
                                                    <!-- END :: include delete btn -->
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5">@lang('messages.there_are_no_data')</td>
                                            </tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                    {{ $categories->links() }}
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
        'modal_id' => 'delete-category-modal',
        'form_id' => 'delete-category-form',
        'delete_title' => 'Category',
        'btn_delete_id' => '#delete-category'
    ])
    <!-- End : include delete modal -->
@stop
