@extends('dashboard.layouts.master')

@section('title', __('All News Categories'))

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => __('All News Categories')])

            <section id="categories">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                @include('dashboard.components.alert.failed-alert')
                                @include('dashboard.components.alert.warning-alert')
                                @include('dashboard.components.alert.success-alert')

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('news-categories.create') }}">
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
                                                <th>@lang('system.name') (EN)</th>
                                                <th>@lang('system.name') (AR)</th>
                                                <th>@lang('system.description') (EN)</th>
                                                <th>@lang('system.description') (AR)</th>
                                                <th>@lang('system.tools')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($categories as $category)
                                                <tr>
                                                    <td>{{ $category->id }}</td>
                                                    <td>{{ $category->name_en }}</td>
                                                    <td>{{ $category->name_ar }}</td>
                                                    <td>{{ \App\Support\PlainText::preview($category->description_en) }}</td>
                                                    <td>{{ \App\Support\PlainText::preview($category->description_ar) }}</td>
                                                    <td>
                                                        <a href="{{ route('news-categories.edit', $category->id) }}" class="btn btn-raised btn-info btn-min-width mr-1">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        @include('dashboard.components.btn.delete-btn', [
                                                            'modal_target' => '#delete-category-modal',
                                                            'name' => $category->name_en,
                                                            'url' => route('news-categories.destroy', $category->id),
                                                            'btn_id' => 'delete-category'
                                                        ])
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td></td>
                                                    <td colspan="5">@lang('messages.there_are_no_data')</td>
                                                    <td></td>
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

    @include('dashboard.components.modals.delete-modal', [
        'modal_id' => 'delete-category-modal',
        'form_id' => 'delete-category-form',
        'delete_title' => 'News Category',
        'btn_delete_id' => '#delete-category'
    ])
@stop
