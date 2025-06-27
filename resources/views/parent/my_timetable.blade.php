@extends('layouts.app')

@section('content')
    <div class="app-wrapper">
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">My Class Timetable({{ $getClass->name }} - {{ $getSubject->name }})</h3>
                        </div>
                        <div class="col-sm-6">
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        @include('layouts.message')
                        <div class="col-md-12">




                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title"> {{ $getClass->name }} - {{ $getSubject->name }} </h3>
                                </div>
                                <div class="card-body p-0">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Week</th>
                                                <th>Start Time</th>
                                                <th>End Time</th>
                                                <th>Room Number</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($getRecord as $valuew)
                                                <tr>
                                                    <td>{{ $valuew['week_name'] }}</td>
                                                    <td>{{ !empty($valuew['start_time']) ? date('h:i A', strtotime($valuew['start_time'])) : '' }}
                                                    </td>
                                                    <td>{{ !empty($valuew['end_time']) ? date('h:i A', strtotime($valuew['end_time'])) : '' }}
                                                    </td>
                                                    <td>{{ $valuew['room_number'] }}</td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection

@section('script')
@endsection
