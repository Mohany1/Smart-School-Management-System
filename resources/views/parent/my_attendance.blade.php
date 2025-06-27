@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0"> My Attendance </h3>
                        </div>



                        <div class="col-sm-6">

                        </div>
                    </div>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">

                        <div class="col-md-12">
                            <div class="card">

                            </div>
                            <div class="col-md-12">


                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="card-title">My Attendance </h3>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>

                                                    <th>Class Name</th>
                                                    <th>Attendance Type</th>
                                                    <th>Attendance Date</th>
                                                    <th>Created Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($getRecord as $value)
                                                    <tr>
                                                        <td>{{ $value->class_name }}</td>
                                                        <td>
                                                            @if ($value->attendance_type == 1)
                                                                Persent
                                                            @elseif ($value->attendance_type == 2)
                                                                Late
                                                            @elseif ($value->attendance_type == 3)
                                                                Absent
                                                            @elseif ($value->attendance_type == 4)
                                                                Half Day
                                                            @endif
                                                        </td>
                                                        <td>{{ date('d-m-Y', strtotime($value->attendance_day)) }}</td>
                                                        <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="100%">Record Not Found</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                        <div style="padding: 10px; float:right;">
                                            {!! $getRecord->appends(Illuminate\Support\facades\Request::except('page'))->links() !!}
                                        </div>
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
