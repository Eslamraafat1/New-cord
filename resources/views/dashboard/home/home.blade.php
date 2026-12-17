@extends('dashboard.layouts.master')

@section('title', 'Dashboard')

@section('content')
    <div class="main-content">
        <div class="content-wrapper"><!--Statistics cards Starts-->
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                    <div class="card gradient-blackberry">
                        <div class="card-content">
                            <div class="card-body pt-2 pb-0">
                                <div class="media">
                                    <div class="media-body white text-left">
                                        <h3 class="font-large-1 mb-0">{{ \DB::table('users')->where('hidden', 2)->count() }}</h3>
                                        <span>@lang('system.all-admins')</span>
                                    </div>
                                    <div class="media-right white text-right">
                                        <i class="icon-pie-chart font-large-1"></i>
                                    </div>
                                </div>
                            </div>
                            <div id="Widget-line-chart" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                    <div class="card gradient-ibiza-sunset">
                        <div class="card-content">
                            <div class="card-body pt-2 pb-0">
                                <div class="media">
                                    <div class="media-body white text-left">
                                        <h3 class="font-large-1 mb-0">{{ DB::table('categories')->count() }}</h3>
                                        <span>Categories</span>
                                    </div>
                                    <div class="media-right white text-right">
                                        <i class="icon-bulb font-large-1"></i>
                                    </div>
                                </div>
                            </div>
                            <div id="Widget-line-chart1" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                    <div class="card gradient-green-tea">
                        <div class="card-content">
                            <div class="card-body pt-2 pb-0">
                                <div class="media">
                                    <div class="media-body white text-left">
                                        <h3 class="font-large-1 mb-0">{{ DB::table('galleries')->count() }}</h3>
                                        <span>Videos</span>
                                    </div>
                                    <div class="media-right white text-right">
                                        <i class="icon-graph font-large-1"></i>
                                    </div>
                                </div>
                            </div>
                            <div id="Widget-line-chart2" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                    <div class="card gradient-pomegranate">
                        <div class="card-content">
                            <div class="card-body pt-2 pb-0">
                                <div class="media">
                                    <div class="media-body white text-left">
                                        <h3 class="font-large-1 mb-0">{{ DB::table('articles')->count() }}</h3>
                                        <span>Articles</span>
                                    </div>
                                    <div class="media-right white text-right">
                                        <i class="icon-wallet font-large-1"></i>
                                    </div>
                                </div>
                            </div>
                            <div id="Widget-line-chart3" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Statistics cards Ends-->
            <div class="report-container">
                <div class="report-header">
                    <h1 class="recent-Articles">Recent Histories</h1>
                    <a href="{{ route('articles.index') }}" class="view">All Histories</a>
                </div>

                <div class="report-body">
    <div class="report-topic-heading">
        <h3 class="t-op"># ID</h3>
        <h3 class="t-op">Article</h3>
        <h3 class="t-op">Date</h3>
        <h3 class="t-op">Status</h3>
    </div>

    <div class="items">
    @foreach($articles as $article)
    <div class="item1">
        <h3 class="t-op-nextlvl">{{ $article->id }}</h3>
        <h3 class="t-op-nextlvl">{{ $article->title }}</h3>
        <h3 class="t-op-nextlvl">{{ $article->created_at->format('d/m/Y') }}</h3>
        <h3 class="t-op-nextlvl label-tag {{ $article->is_published ? 'bg-success' : 'bg-danger' }}">
            {{ $article->is_published ? 'Published' : 'Not Published' }}
        </h3>
    </div>
@endforeach

    </div>
</div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
