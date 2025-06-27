@extends('layouts.app')

@section('content')
    <div class="app-wrapper">

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Marks Register </h3>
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
                                    <h3 class="card-title">Search Marks Register </h3>
                                    <div class="card-tools">

                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="card card-primary card-outline mb-4">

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
                                                                    {{ Request::get('exam_id') == $exam->exam_id ? 'selected' : '' }}
                                                                    value="{{ $exam->exam_id }}">{{ $exam->exam_name }}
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
                                                                    {{ Request::get('class_id') == $class->class_id ? 'selected' : '' }}
                                                                    value="{{ $class->class_id }}">{{ $class->class_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <button type="submit" style="margin-top: 30px;"
                                                            class="btn btn-primary">Search</button>
                                                        <a href="{{ url('teacher/marks_register') }}"
                                                            style="margin-top: 30px;" class="btn btn-success">Reset</a>
                                                    </div>
                                                </div>
                                            </div>

                                        </form>
                                    </div>
                                    @include('layouts.message')
                                    @if (!empty($getSubject) && !empty($getSubject->count()))
                                        <div class="card mb-4">
                                            <div class="card-header">
                                                <h3 class="card-title">Marks Register</h3>
                                            </div>
                                            <div class="card-body p-0">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th> Student Name</th>
                                                            @foreach ($getSubject as $subject)
                                                                <th>{{ $subject->subject_name }}
                                                                    <br>
                                                                    ({{ $subject->subject_type }})
                                                                    :
                                                                    ({{ $subject->passing_marks }}/{{ $subject->full_marks }})
                                                                </th>
                                                            @endforeach
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if (!empty($getStudent) && !empty($getStudent->count()))
                                                            @foreach ($getStudent as $student)
                                                                <form method="POST" action="" id="SubmitForm">
                                                                    @csrf
                                                                    <input type="hidden" name="student_id"
                                                                        value="{{ $student->id }}">
                                                                    <input type="hidden" name="class_id"
                                                                        value="{{ Request::get('class_id') }}">
                                                                    <input type="hidden" name="exam_id"
                                                                        value="{{ Request::get('exam_id') }}">
                                                                    <tr>
                                                                        <td>{{ $student->name }} {{ $student->last_name }}
                                                                        </td>
                                                                        @php
                                                                            $i = 1;
                                                                            $totalStudentMark = 0;
                                                                            $totalFullMark = 0;
                                                                            $totalPassingMark = 0;
                                                                            $pass_fail_vail = 0;
                                                                        @endphp
                                                                        @foreach ($getSubject as $subject)
                                                                            @php
                                                                                $totalMark = 0;
                                                                                $getMark = $subject->getMark(
                                                                                    $student->id,
                                                                                    Request::get('class_id'),
                                                                                    Request::get('exam_id'),
                                                                                    $subject->subject_id,
                                                                                );
                                                                                if (!empty($getMark)) {
                                                                                    $totalMark =
                                                                                        $getMark->class_work +
                                                                                        $getMark->home_work +
                                                                                        $getMark->test_work +
                                                                                        $getMark->exam;
                                                                                }
                                                                                $totalStudentMark += $totalMark;
                                                                                $totalFullMark += $subject->full_marks;
                                                                                $totalPassingMark +=
                                                                                    $subject->passing_marks;

                                                                            @endphp
                                                                            <td>
                                                                                <div style="margin-bottom: 10px;">
                                                                                    class work

                                                                                    <input type="hidden"
                                                                                        name="mark[{{ $i }}][full_mark]"
                                                                                        value="{{ $subject->full_marks }}">

                                                                                    <input type="hidden"
                                                                                        name="mark[{{ $i }}][passing_mark]"
                                                                                        value="{{ $subject->passing_marks }}">

                                                                                    <input type="hidden"
                                                                                        name="mark[{{ $i }}][id]"
                                                                                        value="{{ $subject->id }}">

                                                                                    <input type="hidden"
                                                                                        name="mark[{{ $i }}][subject_id]"
                                                                                        value="{{ $subject->subject_id }}">
                                                                                    <input type="text"
                                                                                        id="class_work_{{ $student->id }}{{ $subject->subject_id }}"
                                                                                        name="mark[{{ $i }}][class_work]"
                                                                                        placeholder="Enter Marks"
                                                                                        value="{{ !empty($getMark->class_work) ? $getMark->class_work : '' }}"
                                                                                        class="form-control">
                                                                                </div>
                                                                                <div style="margin-bottom: 10px;">
                                                                                    Home work
                                                                                    <input type="text"
                                                                                        id="home_work_{{ $student->id }}{{ $subject->subject_id }}"
                                                                                        name="mark[{{ $i }}][home_work]"
                                                                                        placeholder="Enter Marks"
                                                                                        value="{{ !empty($getMark->home_work) ? $getMark->home_work : '' }}"
                                                                                        class="form-control">
                                                                                </div>
                                                                                <div style="margin-bottom: 10px;">
                                                                                    Test work
                                                                                    <input type="text"
                                                                                        id="test_work_{{ $student->id }}{{ $subject->subject_id }}"
                                                                                        name="mark[{{ $i }}][test_work]"
                                                                                        placeholder="Enter Marks"
                                                                                        value="{{ !empty($getMark->test_work) ? $getMark->test_work : '' }}"
                                                                                        class="form-control">
                                                                                </div>

                                                                                <div style="margin-bottom: 10px;">
                                                                                    Exam
                                                                                    <input type="text"
                                                                                        id="exam_{{ $student->id }}{{ $subject->subject_id }}"
                                                                                        name="mark[{{ $i }}][exam]"
                                                                                        placeholder="Enter Marks"
                                                                                        value="{{ !empty($getMark->exam) ? $getMark->exam : '' }}"
                                                                                        class="form-control">
                                                                                </div>
                                                                                <div style="margin-bottom: 10px;">
                                                                                    <button type="button"
                                                                                        class="btn btn-primary saveSingelSubject"
                                                                                        id="{{ $student->id }}"
                                                                                        data-val="{{ $subject->subject_id }}"
                                                                                        data-exam="{{ Request::get('exam_id') }}"
                                                                                        data-class="{{ Request::get('class_id') }}"
                                                                                        data-schedule="{{ $subject->id }}">Save</button>
                                                                                </div>
                                                                                @if (!empty($getMark))
                                                                                    <div style="margin-bottom: 10px;">
                                                                                        <b>TotalMark
                                                                                            :</b>{{ $totalMark }}
                                                                                        <br>
                                                                                        <b>PassingMark
                                                                                            :</b>{{ $subject->passing_marks }}
                                                                                        <br>
                                                                                        @if ($totalMark >= $subject->passing_marks)
                                                                                            <span
                                                                                                style="color: green; font-weight:bold;">Pass</span>
                                                                                        @else
                                                                                            <span
                                                                                                style="color: red; font-weight:bold;">Fail</span>
                                                                                            @php
                                                                                                $pass_fail_vail = 1;
                                                                                            @endphp
                                                                                        @endif
                                                                                    </div>
                                                                                @endif
                                                                            </td>
                                                                            @php
                                                                                $i++;
                                                                            @endphp
                                                                        @endforeach


                                                                        <td> <button type="submit"
                                                                                class="btn btn-success">Save</button>
                                                                            @if (!empty($totalStudentMark))
                                                                                <br>

                                                                                <br>
                                                                                <b>Total Subject Mark
                                                                                    :</b>{{ $totalFullMark }}
                                                                                <br>
                                                                                <b>Total Student Mark :
                                                                                </b>{{ $totalStudentMark }}
                                                                                <br>
                                                                                <b> Total Passing Mark :</b>
                                                                                {{ $totalPassingMark }}
                                                                                <br>
                                                                                @if ($pass_fail_vail == 0)
                                                                                    <span
                                                                                        style="color: green; font-weight:bold;">Pass</span>
                                                                                @else
                                                                                    <span
                                                                                        style="color: red; font-weight:bold;">Fail</span>
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                </form>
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
        $('#SubmitForm').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('teacher/submit_marks_rigester') }}",
                data: $(this).serialize(),
                dataType: "json",
                success: function(data) {
                    alert(data.message);
                }
            });
        });

        $('.saveSingelSubject').click(function(e) {
            var student_id = $(this).attr('id');
            var subject_id = $(this).attr('data-val');
            var class_id = $(this).attr('data-class');
            var exam_id = $(this).attr('data-exam');
            var id = $(this).attr('data-schedule');
            var class_work = $('#class_work_' + student_id + subject_id).val();
            var home_work = $('#home_work_' + student_id + subject_id).val();
            var test_work = $('#test_work_' + student_id + subject_id).val();
            var exam = $('#exam_' + student_id + subject_id).val();

            $.ajax({
                type: "POST",
                url: "{{ url('teacher/single_submit_marks_rigester') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    id: id,
                    student_id: student_id,
                    subject_id: subject_id,
                    class_id: class_id,
                    exam_id: exam_id,
                    class_work: class_work,
                    home_work: home_work,
                    test_work: test_work,
                    exam: exam
                },
                dataType: "json",
                success: function(data) {
                    alert(data.message);
                }
            });
        });
    </script>
@endsection
