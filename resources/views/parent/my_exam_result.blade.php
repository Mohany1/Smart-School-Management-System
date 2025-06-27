@extends('layouts.app')

@section('content')
    <div class="app-wrapper">

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">My Exam Result <span style="color: red;"> ({{ $getStudent->name }}
                                    {{ $getStudent->last_name }}) </span> </h3>
                        </div>



                        <div class="col-sm-6">

                        </div>
                    </div>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        @foreach ($getRecord as $value)
                            <div class="col-md-12">


                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="card-title"> {{ $value['exam_name'] }} </h3>
                                    </div>

                                    <div class="card-body p-0">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Subject Name</th>
                                                    <th>Class Work</th>
                                                    <th>Test Work</th>
                                                    <th>Home Work</th>
                                                    <th>Exam</th>
                                                    <th>Total Score</th>
                                                    <th>Passing Marks</th>
                                                    <th>Full Marks</th>
                                                    <th>Results</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $total_score = 0;
                                                    $full_marks = 0;
                                                    $result_validation = 0;
                                                @endphp
                                                @foreach ($value['subject'] as $exam)
                                                    @php
                                                        $total_score += $exam['total_score'];
                                                        $full_marks += $exam['full_marks'];
                                                    @endphp
                                                    <tr>
                                                        <td> {{ $exam['subject_name'] }} </td>
                                                        <td> {{ $exam['class_work'] }} </td>
                                                        <td> {{ $exam['test_work'] }} </td>
                                                        <td> {{ $exam['home_work'] }} </td>
                                                        <td> {{ $exam['exam'] }} </td>
                                                        <td> {{ $exam['total_score'] }} </td>
                                                        <td> {{ $exam['passing_marks'] }} </td>
                                                        <td> {{ $exam['full_marks'] }} </td>
                                                        <td>
                                                            @if ($exam['total_score'] >= $exam['passing_marks'])
                                                                <span style="color: green; font-weight:bold;">Pass</span>
                                                            @else
                                                                @php
                                                                    $result_validation = 1;
                                                                @endphp
                                                                <span style="color: red; font-weight:bold;">Fail</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                <tr>
                                                    <td colspan="2">
                                                        <b>Grand Total : {{ $total_score }}/ {{ $full_marks }} </b>
                                                    </td>
                                                    <td colspan="2">
                                                        <b>Percentage: {{ round(($total_score * 100) / $full_marks, 2) }}%
                                                        </b>
                                                    </td>
                                                    <td colspan="2">
                                                        <b>
                                                            Result : @if ($result_validation == 0)
                                                                <span style="color:green ;">Pass</span>
                                                            @else
                                                                <span style="color:red;">Fail</span>
                                                            @endif
                                                        </b>
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>

                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </main>

    </div>
@endsection
