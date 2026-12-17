@extends('dashboard.layouts.master')

@section('title', 'Contact Us Details')

@section('content')
    <div class="main-content">

        <div class="content-wrapper">
            <div class="row">
                <div class="col-sm-12">
                    <div class="content-header">Contact Us Details</div>
                </div>
            </div>

            <section id="grid-option">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4 class="card-title">@lang('system.details')</h4>
                                    </div>

                                    <div class="col-md-6">
                                        <a href="https://mail.google.com/mail/?view=cm&fs=1&su=Silverman fences&to={{ $contact_us->email }}"
                                           target="_blank"
                                           class="btn btn-info"
                                           style="float: right">
                                            <i class="fa fa-envelope-open-o"></i>
                                            Send Email
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">@lang('system.name')</th>
                                                    <th class="text-center">@lang('system.phone')</th>
                                                    <th class="text-center">@lang('system.email')</th>
                                                    <th class="text-center">@lang('system.subject')</th>
                                                    <th class="text-center">@lang('system.created_at')</th>
                                                    <th class="text-center">Resume</th> <!-- إضافة عمود للسيرة الذاتية -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-center">{{ $contact_us->name }}</td>
                                                    <td class="text-center">{{ $contact_us->phone }}</td>
                                                    <td class="text-center">{{ $contact_us->email ?? '-' }}</td>
                                                    <td class="text-center">{{ $contact_us->subject ?? '-' }}</td>
                                                    <td class="text-center">{{ $contact_us->created_at }}</td>
                                                    <td class="text-center">
                                                    @if($contact_us->resume)
                                                        <a href="{{ asset('storage/' . $contact_us->resume) }}" download>Download Resume</a>
                                                    @else
                                                        No resume uploaded
                                                    @endif
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <section id="auto-layout-columns" class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Message</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-content">
                                <p>
                                    {{ $contact_us->message }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@stop
