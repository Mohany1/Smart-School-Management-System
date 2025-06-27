@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Student Attendance </h3>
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
                                    <h3 class="card-title">Search Student Attendance </h3>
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
                                                        <select class="form-select" name="class_id" required id="getClass">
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
                                                        <input type="date" name="attendance_date" id="getAttendanceDate"
                                                            value="{{ Request::get('attendance_date') }}" required
                                                            class="form-control">
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <button type="submit" style="margin-top: 30px;"
                                                            class="btn btn-primary">Search</button>
                                                        <a href="{{ url('teacher/attendance/student') }}"
                                                            style="margin-top: 30px;" class="btn btn-success">Reset</a>
                                                    </div>
                                                </div>
                                            </div>

                                        </form>
                                    </div>

                                    @if (!empty(Request::get('class_id')) && !empty(Request::get('attendance_date')))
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
                                                            <th>Attendance</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if (!empty($getStudent) && !empty($getStudent->count()))
                                                            @foreach ($getStudent as $value)
                                                                @php
                                                                    $attendance_type = '';
                                                                    $getAttendance = $value->getAttendance(
                                                                        $value->id,
                                                                        Request::get('class_id'),
                                                                        Request::get('attendance_date'),
                                                                    );
                                                                    if (!empty($getAttendance->attendance_type)) {
                                                                        $attendance_type =
                                                                            $getAttendance->attendance_type;
                                                                    }
                                                                @endphp
                                                                <tr>
                                                                    <td>{{ $value->id }}</td>
                                                                    <td>{{ $value->name }} {{ $value->last_name }}</td>
                                                                    <td>
                                                                        <label>
                                                                            <input style="margin-right: 10px;"
                                                                                type="radio" value="1"
                                                                                {{ $attendance_type == 1 ? 'checked' : '' }}
                                                                                class="SaveAttendance"
                                                                                id="{{ $value->id }}"
                                                                                name="attendance{{ $value->id }}">Present
                                                                        </label>
                                                                        <label>
                                                                            <input style="margin-right: 10px;"
                                                                                type="radio" value="2"
                                                                                {{ $attendance_type == 2 ? 'checked' : '' }}
                                                                                class="SaveAttendance"
                                                                                id="{{ $value->id }}"
                                                                                name="attendance{{ $value->id }}">Late
                                                                        </label>
                                                                        <label>
                                                                            <input style="margin-right: 10px;"
                                                                                type="radio" value="3"
                                                                                {{ $attendance_type == 3 ? 'checked' : '' }}
                                                                                class="SaveAttendance"
                                                                                id="{{ $value->id }}"
                                                                                name="attendance{{ $value->id }}">Absent
                                                                        </label>
                                                                        <label>
                                                                            <input type="radio" value="4"
                                                                                class="SaveAttendance"
                                                                                {{ $attendance_type == 4 ? 'checked' : '' }}
                                                                                id="{{ $value->id }}"
                                                                                name="attendance{{ $value->id }}">Half
                                                                            Day
                                                                        </label>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
        </main>

    </div>
@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"></script>
    <script>
        $('.SaveAttendance').change(function(e) {
            var student_id = $(this).attr('id');
            var attendance_type = $(this).val();
            var class_id = $("#getClass").val();
            var attendance_date = $("#getAttendanceDate").val();
            $.ajax({
                type: "POST",
                url: "{{ url('teacher/attendance/student/save') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    student_id: student_id,
                    attendance_type: attendance_type,
                    class_id: class_id,
                    attendance_date: attendance_date,

                },
                dataType: "json",
                success: function(data) {
                    alert(data.message);
                }
            });
        });
    </script>
@endsection
