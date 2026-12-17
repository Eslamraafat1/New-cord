@extends('dashboard.layouts.master')

@section('title', 'Reservation Details')

@section('content')
    <div class="main-content">

        <div class="content-wrapper"><div class="row">
            <div class="col-sm-12">
                <div class="content-header">Reservation Details</div>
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
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&su=Al Anees&to={{ $reservation->email }}"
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
                                                <th class="text-center">@lang('system.created_at')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center">{{ $reservation->name }}</td>
                                                <td class="text-center">{{ $reservation->phone }}</td>
                                                <td class="text-center">{{ $reservation->email }}</td>
                                                <td class="text-center">{{ $reservation->created_at }}</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <table class="table table-bordered table-striped">
                                        <thead>
                                        <tr>
                                            <th class="text-center">Travel date</th>
                                            <th class="text-center">Return date</th>
                                            <th class="text-center">People</th>
                                            <th class="text-center">Hotel</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="text-center">{{ $reservation->travel_date ?? ' - ' }}</td>
                                            <td class="text-center">{{ $reservation->return_date ?? ' - ' }}</td>
                                            <td class="text-center">{{ $reservation->people }}</td>
                                            <td class="text-center">{{ $reservation->hotel_name }}</td>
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
                                {{ $reservation->message }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@stop
