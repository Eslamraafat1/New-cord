@extends('dashboard.layouts.master')

@section('title', __('Histories'))

@section('content')

    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header',['title' => __('Histories')])

            <section id="shopping-cart">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                @include('dashboard.components.alert.failed-alert')
                                @include('dashboard.components.alert.warning-alert')
                                @include('dashboard.components.alert.success-alert')

                                <h4 class="card-title" style="display: inline">@lang('Histories')</h4>

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('articles.create') }}">
                                    <i class="fa fa-plus"></i>
                                    @lang('system.create-new')
                                </a>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.search', ['found' => $articles])
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                            <tr>
                                                <th>#ID</th>
                                                <th>@lang('system.image')</th>
                                                <th>@lang('system.title_en')</th>
                                                <th>@lang('system.title_ar')</th>
                                                <th>@lang('system.category')</th>
                                                <th>@lang('system.status')</th>
                                                <th>@lang('system.tools')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($articles as $article)
                                                <tr>
                                                    <td>{{ $article->id }}</td>
                                                    <td>
                                                        <img class="media-object round-media" src="{{ $article->articleImage }}" alt="{{ $article->title_en }}" style="height: 50px;width: 75px">
                                                    </td>
                                                    <td>{{ $article->title_en }}</td>
                                                    <td>{{ $article->title_ar }}</td>
                                                    <td>{{ $article->category->name_en ?? 'N/A' }}/{{ $article->category->name_ar ?? 'N/A' }} </td>
                                                    <td>
                                                        <span class="badge" style="color:#fff; background-color: {{ $article->is_published ? 'green' : 'red' }};">
                                                            {{ $article->is_published ? __('Published') : __('Not Published') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('articles.edit', $article->id) }}"
                                                           class="btn btn-raised btn-info btn-min-width mr-1">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        @include('dashboard.components.btn.delete-btn', [
                                                            'modal_target' => '#delete-article-modal',
                                                            'name' => $article->title_en,
                                                            'url' => route('articles.destroy', $article->id),
                                                            'btn_id' => 'delete-article'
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

                                    {{ $articles->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    @include('dashboard.components.modals.delete-modal', [
        'modal_id' => 'delete-article-modal',
        'form_id' => 'delete-article-form',
        'delete_title' => __('system.article'),
        'btn_delete_id' => '#delete-article'
    ])
@stop
