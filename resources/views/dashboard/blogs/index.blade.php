@extends('dashboard.layouts.master')

@section('title', __('system.blogs'))

@section('content')

    <!-- BEGIN : Main Content-->
    <div class="main-content">
        <div class="content-wrapper">

            <!-- BEGIN :: include content header -->
            @include('dashboard.components.pages.content-header',['title' => __('system.blogs')])
            <!-- END :: include content header -->

            <!-- Blogs section starts -->
            <section id="blogs-section">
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

                                <h4 class="card-title" style="display: inline">@lang('system.blogs')</h4>

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('blogs.create') }}">
                                    <i class="fa fa-plus"></i>
                                    @lang('system.create-new')
                                </a>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                            <tr>
                                                <th>#ID</th>
                                                <th>@lang('system.image')</th>
                                                <th>@lang('system.title')</th>
                                                <th>@lang('system.blog_type')</th>
                                                <th>@lang('system.status')</th>
                                                <th>@lang('system.tools')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($blogs as $blog)
                                                <tr>
                                                    <td>{{ $blog->id }}</td>
                                                    <td>
                                                        <img class="media-object round-media" src="{{ $blog->blogImage }}" alt="{{ $blog->title }}" style="height: 50px;width: 75px">
                                                    </td>
                                                    <td>{{ $blog->title }}</td>
                                                    <td>{{ $blog->blogType->name ?? 'N/A' }}</td>
                                                    <td>
                                                        <span class="badge" style="color:#fff; background-color: {{ $blog->is_published ? 'green' : 'red' }};">
                                                            {{ $blog->is_published ? __('Published') : __('Not Published') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('blogs.edit', $blog->id) }}"
                                                           class="btn btn-raised btn-info btn-min-width mr-1">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        <!-- BEGIN :: include delete btn -->
                                                        @include('dashboard.components.btn.delete-btn', [
                                                            'modal_target' => '#delete-blog-modal',
                                                            'name' => $blog->title,
                                                            'url' => route('blogs.destroy', $blog->id),
                                                            'btn_id' => 'delete-blog'
                                                        ])
                                                        <!-- END :: include delete btn -->
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td></td>
                                                    <td colspan="5">@lang('messages.there_are_no_data')</td> <!-- Update colspan to cover new columns -->
                                                    <td></td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    {{ $blogs->links() }}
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
        'modal_id' => 'delete-blog-modal',
        'form_id' => 'delete-blog-form',
        'delete_title' => __('system.blog'),
        'btn_delete_id' => '#delete-blog'
    ])
    <!-- End : include delete modal -->
@stop
