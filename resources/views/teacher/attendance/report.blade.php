@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0"> Attendance Report </h3>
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
                                <div class="card-header">
                                    <h3 class="card-title">Search Attendance Report </h3>
                                    <div class="card-tools">

                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="card card-primary card-outline mb-4">

                                        <form action="" method="get">
                                            @csrf
                                            <div class="card-body">
                                                <div class="row">

                                                    <div class="form-group col-md-3"> <label class="form-label">Class
                                                        </label>
                                                        <select class="form-select" name="class_id">
                                                            <option value="">Select</option>
                                                            @foreach ($getClass as $class)
                                                                <option
                                                                    {{ Request::get('class_id') == $class->class_id ? 'selected' : '' }}
                                                                    value="{{ $class->class_id }}">{{ $class->class_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label class="form-label">Attendance Date</label>
                                                        <input type="date" name="attendance_date"
                                                            value="{{ Request::get('attendance_date') }}"
                                                            class="form-control">
                                                    </div>

                                                    <div class="form-group col-md-3">
                                                        <label class="form-label">Attendance Type</label>
                                                        <select class="form-select" name="attendance_type">
                                                            <option value="">Select</option>
                                                            <option value="1"
                                                                {{ Request::get('attendance_type') == 1 ? 'selected' : '' }}>
                                                                Persent</option>
                                                            <option value="2"
                                                                {{ Request::get('attendance_type') == 2 ? 'selected' : '' }}>
                                                                Late</option>
                                                            <option value="3"
                                                                {{ Request::get('attendance_type') == 3 ? 'selected' : '' }}>
                                                                Absent</option>
                                                            <option value=""
                                                                {{ Request::get('attendance_type') == 4 ? 'selected' : '' }}>
                                                                Half Day</option>
                                                        </select>
                                                    </div>

                                                    <div class="form-group col-md-3">
                                                        <button type="submit" style="margin-top: 30px;"
                                                            class="btn btn-primary">Search</button>
                                                        <a href="{{ url('teacher/attendance/report') }}"
                                                            style="margin-top: 30px;" class="btn btn-success">Reset</a>
                                                    </div>
                                                </div>
                                            </div>

                                        </form>
                                    </div>

                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h3 class="card-title">Student List</h3>
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Student ID</th>
                                                        <th>Student Name</th>
                                                        <th>Class Name</th>
                                                        <th>Attendance Type</th>
                                                        <th>Ceated By</th>
                                                        <th>Attendance Date</th>
                                                        <th>Created Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if (!empty($getRecord))
                                                        @forelse ($getRecord as $value)
                                                            <tr>
                                                                <td> {{ $value->student_id }} </td>
                                                                <td> {{ $value->student_name }}
                                                                    {{ $value->student_last_name }} </td>
                                                                <td> {{ $value->class_name }} </td>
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
                                                                <td>{{ $value->created_name }}</td>
                                                                <td> {{ date('d-m-Y', strtotime($value->attendance_day)) }}
                                                                </td>
                                                                <td> {{ date('d-m-Y H:i A', strtotime($value->created_at)) }}
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="100%">Record not found</td>
                                                            </tr>
                                                        @endforelse
                                                    @else
                                                        <tr>
                                                            <td colspan="100%">Record not found</td>
                                                        </tr>
                                                    @endif

                                                </tbody>
                                            </table>
                                            @if (!empty($getRecord))
                                                <div style="padding: 10px; float:right;">
                                                    {!! $getRecord->appends(Illuminate\Support\facades\Request::except('page'))->links() !!}
                                                </div>
                                            @endif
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
