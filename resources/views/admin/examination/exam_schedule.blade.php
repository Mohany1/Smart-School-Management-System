@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Exam Schedule </h3>
                        </div>



                        <div class="col-sm-6">

                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content Header--> <!--begin::App Content-->
            <div class="app-content"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">

                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Search Exam Schedule</h3>
                                    <div class="card-tools">

                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="card card-primary card-outline mb-4">
                                        <!--begin::Form-->
                                        <form action="" method="get">
                                            @csrf
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="form-group col-md-3"> <label class="form-label">Exam
                                                        </label>
                                                        <select class="form-select" name="exam_id" required>
                                                            <option value="">Select</option>
                                                            @foreach ($getExam as $exam)
                                                                <option
                                                                    {{ Request::get('exam_id') == $exam->id ? 'selected' : '' }}
                                                                    value="{{ $exam->id }}">{{ $exam->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-3"> <label class="form-label">Class
                                                        </label>
                                                        <select class="form-select" name="class_id" required>
                                                            <option value="">Select</option>
                                                            @foreach ($getClass as $class)
                                                                <option
                                                                    {{ Request::get('class_id') == $class->id ? 'selected' : '' }}
                                                                    value="{{ $class->id }}">{{ $class->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <button type="submit" style="margin-top: 30px;"
                                                            class="btn btn-primary">Search</button>
                                                        <a href="{{ url('admin/examination/exam_schedule') }}"
                                                            style="margin-top: 30px;" class="btn btn-success">Reset</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::Footer-->
                                        </form> <!--end::Form-->
                                    </div>
                                    @include('layouts.message')
                                    @if (!empty($getRecord))
                                        <form action="{{ url('admin/examination/exam_schedule_insert') }}" method="post">
                                            @csrf
                                            <input type="hidden" name="exam_id" value="{{ Request::get('exam_id') }}">
                                            <input type="hidden" name="class_id" value="{{ Request::get('class_id') }}">
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h3 class="card-title">Exam Schedule</h3>
                                                </div> <!-- /.card-header -->
                                                <div class="card-body p-0">
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>Subject Name</th>
                                                                <th>Exam Date</th>
                                                                <th>Start Time</th>
                                                                <th>End Time</th>
                                                                <th>Room Number</th>
                                                                <th>Full Marks</th>
                                                                <th>Passing Marks</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php
                                                                $i = 1;
                                                            @endphp
                                                            @foreach ($getRecord as $value)
                                                                <tr>
                                                                    <td> {{ $value['subject_name'] }}
                                                                        <input type="hidden" class="form-control"
                                                                            value="{{ $value['subject_id'] }}"
                                                                            name="schedule[{{ $i }}][subject_id]">
                                                                    </td>
                                                                    <td>
                                                                        <input value="{{ $value['exam_date'] }}"
                                                                            type="date" class="form-control"
                                                                            name="schedule[{{ $i }}][exam_date]">
                                                                    </td>
                                                                    <td>
                                                                        <input value="{{ $value['start_time'] }}"
                                                                            type="time" class="form-control"
                                                                            name="schedule[{{ $i }}][start_time]">
                                                                    </td>
                                                                    <td>
                                                                        <input value="{{ $value['end_time'] }}"
                                                                            type="time" class="form-control"
                                                                            name="schedule[{{ $i }}][end_time]">
                                                                    </td>
                                                                    <td>
                                                                        <input value="{{ $value['room_number'] }}"
                                                                            type="text" class="form-control"
                                                                            name="schedule[{{ $i }}][room_number]">
                                                                    </td>
                                                                    <td>
                                                                        <input value="{{ $value['full_marks'] }}"
                                                                            type="text" class="form-control"
                                                                            name="schedule[{{ $i }}][full_marks]">
                                                                    </td>
                                                                    <td>
                                                                        <input value="{{ $value['passing_marks'] }}"
                                                                            type="text" class="form-control"
                                                                            name="schedule[{{ $i }}][passing_marks]">
                                                                    </td>
                                                                </tr>
                                                                @php
                                                                    $i++;
                                                                @endphp
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                    <div style="text-align: center; padding: 20px;">
                                                        <button class="btn btn-primary">Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
        </main>

    </div>
@endsection
