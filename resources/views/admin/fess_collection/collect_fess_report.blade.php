@extends('layouts.app')

@section('content')
    <div class="app-wrapper">
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Collect Fess Report</h3>
                        </div>


                    </div>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">

                        <div class="col-md-12">

                            @include('layouts.message')

                            <div class="card mb-4">
                                <div class="card-header">
                                    <h3 class="card-title">Collect Fess Report</h3>
                                </div>
                                <div class="card-body p-0">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Student Name</th>
                                                <th>Class Name</th>
                                                <th>Total Amount</th>
                                                <th>Paid Amount</th>
                                                <th>Remaning Amount</th>
                                                <th>Payment Type</th>
                                                <th>Remark</th>
                                                <th>Created By</th>
                                                <th>Create Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($getRecord as $value)
                                                <tr>
                                                    <td>{{ $value->id }}</td>
                                                    <td>{{ $value->student_first_name }} {{ $value->student_last_name }}
                                                    </td>
                                                    <td>{{ $value->class_name }} </td>
                                                    <td>{{ number_format($value->total_amount, 2) }} </td>
                                                    <td>{{ number_format($value->paid_amount, 2) }} </td>
                                                    <td>{{ number_format($value->remaning_amount, 2) }} </td>
                                                    <td>{{ $value->payment_type }} </td>
                                                    <td>{{ $value->remark }} </td>
                                                    <td>{{ $value->created_by_name }} </td>
                                                    <td> {{ date('d-m-Y H:i A'), strtotime($value->created_at) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="100%">Record Not Found</td>
                                                </tr>
                                            @endforelse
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
