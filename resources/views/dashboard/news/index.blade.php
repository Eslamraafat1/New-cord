@extends('dashboard.layouts.master')

@section('title', __('All News'))

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => __('All News')])

            <section id="news">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                @include('dashboard.components.alert.failed-alert')
                                @include('dashboard.components.alert.warning-alert')
                                @include('dashboard.components.alert.success-alert')

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('news.create') }}">
                                    <i class="fa fa-plus"></i>
                                    @lang('system.create-new')
                                </a>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.search', ['found' => $news])
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                            <tr>
                                                <th>#ID</th>
                                                <th>@lang('system.image')</th>
                                                <th>@lang('system.title') (EN)</th>
                                                <th>@lang('system.title') (AR)</th>
                                                <th>@lang('system.category')</th>
                                                <th>@lang('system.status')</th>
                                                <th>@lang('system.tools')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($news as $singleNews)
                                                <tr>
                                                    <td>{{ $singleNews->id }}</td>
                                                    <td>
                                                        <img class="media-object round-media" src="{{ $singleNews->image_url }}" alt="{{ $singleNews->title_en }}" style="height: 50px;width: 75px">
                                                    </td>
                                                    <td>{{ $singleNews->title_en }}</td>
                                                    <td>{{ $singleNews->title_ar }}</td>
                                                    <td>{{ $singleNews->category->name_en ?? 'Uncategorized' }}</td>
                                                    <td>
                                                        @if($singleNews->is_published)
                                                            <span class="badge badge-success">Published</span>
                                                        @else
                                                            <span class="badge badge-secondary">Draft</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route(app()->getLocale() == 'ar' ? 'news.edit' : 'news.edit', $singleNews->{'slug_' . app()->getLocale()}) }}" class="btn btn-raised btn-info btn-min-width mr-1">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>

                                                        @include('dashboard.components.btn.delete-btn', [
                                                            'modal_target' => '#delete-news-modal',
                                                            'name' => $singleNews->title_en,
                                                            'url' => route('news.destroy', $singleNews->{'slug_' . app()->getLocale()}),
                                                            'btn_id' => 'delete-news'
                                                        ])
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td></td>
                                                    <td colspan="6">@lang('messages.there_are_no_data')</td>
                                                    <td></td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    {{ $news->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    @include('dashboard.components.modals.delete-modal', [
        'modal_id' => 'delete-news-modal',
        'form_id' => 'delete-news-form',
        'delete_title' => 'News',
        'btn_delete_id' => '#delete-news'
    ])
@stop
