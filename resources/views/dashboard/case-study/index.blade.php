@extends('dashboard.layouts.master')

@section('title', 'Case Studies')

@section('content')

<div class="main-content">
    <div class="content-wrapper">

        @include('dashboard.components.pages.content-header', ['title' => 'Case Studies'])

        <section>
            <div class="row">
                <div class="col-12">
                    <div class="card p-4" style="border-radius:16px; box-shadow:0 5px 15px rgba(0,0,0,0.08);">

                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">All Case Studies</h4>
                            <a href="{{ route('dashboard.case-study.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add New Case Study
                            </a>
                        </div>

                        @include('dashboard.components.alert.success-alert')

                        @include('dashboard.components.search', ['found' => $caseStudies])
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Title (EN)</th>
                                        <th>Client</th>
                                        <th>Published</th>
                                        <th>Order</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($caseStudies as $cs)
                                        <tr>
                                            <td>{{ $cs->id }}</td>
                                            <td>
                                                @if($cs->header_image)
                                                    <img src="{{ asset('storage/' . $cs->header_image) }}" style="width:60px; height:45px; object-fit:cover; border-radius:6px;">
                                                @else
                                                    <span class="badge bg-secondary">No Image</span>
                                                @endif
                                            </td>
                                            <td>{{ Str::limit($cs->title_en, 40) }}</td>
                                            <td>{{ $cs->client_name_en ?? '-' }}</td>
                                            <td>
                                                @if($cs->is_published)
                                                    <span class="badge bg-success">Published</span>
                                                @else
                                                    <span class="badge bg-warning">Draft</span>
                                                @endif
                                            </td>
                                            <td>{{ $cs->display_order }}</td>
                                            <td>
                                                <a href="{{ route('dashboard.case-study.edit', $cs->id) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                @if($cs->slug_en)
                                                    <a href="{{ url('case-study/' . $cs->slug_en) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </section>

    </div>
</div>

@stop