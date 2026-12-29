@extends('dashboard.layouts.master')

@section('title', __('Marketing News Categories'))

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => __('Marketing News Categories')])

            <section id="categories">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                @include('dashboard.components.alert.failed-alert')
                                @include('dashboard.components.alert.warning-alert')
                                @include('dashboard.components.alert.success-alert')

                                <a class="btn btn-raised btn-info btn-min-width mr-1 mb-1 float-right" href="{{ route('marketing_news_categories.create') }}">
                                    <i class="fa fa-plus"></i> @lang('system.create-new')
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
                                                <th>@lang('system.tools')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($categories as $category)
                                                <tr>
                                                    <td>{{ $category->id }}</td>
                                                    <td>{{ $category->name_en }}</td>
                                                    <td>{{ $category->name_ar }}</td>
                                                    <td>
                                                        <a href="{{ route('marketing_news_categories.edit', $category->id) }}" class="btn btn-raised btn-info btn-min-width mr-1">
                                                            <i class="fa fa-pencil"></i> @lang('system.edit')
                                                        </a>

                                                        <form action="{{ route('marketing_news_categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="fa fa-trash"></i> @lang('system.delete')
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4">@lang('messages.there_are_no_data')</td>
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
@endsection
