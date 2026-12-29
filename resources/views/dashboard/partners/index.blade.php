@extends('dashboard.layouts.master')

@section('title', 'All Board')

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => 'All Board'])

            <section id="shopping-cart">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                @include('dashboard.components.alert.failed-alert')
                                @include('dashboard.components.alert.warning-alert')
                                @include('dashboard.components.alert.success-alert')

                                <a class="btn btn-info float-right" href="{{ route('partners.create') }}">
                                    <i class="fa fa-plus"></i> @lang('system.create-new')
                                </a>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    @include('dashboard.components.search', ['found' => $partners])
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                            <tr>
                                                <th>#ID</th>
                                                <th>@lang('system.image')</th>
                                                <th>@lang('system.name') (AR)</th>
                                                <th>@lang('system.name') (EN)</th>
                                                <th>@lang('system.position') (AR)</th>
                                                <th>@lang('system.position') (EN)</th>
                                                <th>@lang('system.content') (AR)</th>
                                                <th>@lang('system.content') (EN)</th>
                                                <th>@lang('system.linkedin_url')</th>
                                                <th>@lang('system.tools')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($partners as $partner)
                                                <tr>
                                                    <td>{{ $partner->id }}</td>
                                                    <td>
                                                        <img src="{{ $partner->partner_image }}" alt="{{ $partner->name_en }}" style="height: 50px;width: 75px">
                                                    </td>
                                                    <td>{{ $partner->name_ar }}</td>
                                                    <td>{{ $partner->name_en }}</td>
                                                    <td>{{ $partner->position_ar }}</td>
                                                    <td>{{ $partner->position_en }}</td>
                                                    <td>{{ \App\Support\PlainText::preview($partner->content_ar) }}</td>
                                                    <td>{{ \App\Support\PlainText::preview($partner->content_en) }}</td>
                                                    <td><a href="{{ $partner->linkedin_url }}" target="_blank">LinkedIn</a></td>
                                                    <td>
                                                        <a href="{{ route('partners.edit', $partner->id) }}" class="btn btn-info">
                                                            <i class="fa fa-pencil"></i> Edit
                                                        </a>
                                                        <form action="{{ route('partners.destroy', $partner->id) }}" method="POST" style="display:inline-block;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                                                                <i class="fa fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="10">@lang('messages.there_are_no_data')</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    {{ $partners->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@stop
