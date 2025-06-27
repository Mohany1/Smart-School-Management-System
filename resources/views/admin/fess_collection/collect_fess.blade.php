@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-12">
                            <h3 class="mb-0">Collect Fess List </h3>
                        </div>

                        <div class="col-sm-6" style="text-align: right;">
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
                                    <h3 class="card-title">Search Collect Fess Student </h3>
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
                                                    <div class="form-group col-md-2"> <label
                                                            class="form-label">Class</label>
                                                        <select class="form-select" name="class_id">
                                                            <option value="">Select Class</option>
                                                            @foreach ($getClass as $class)
                                                                <option
                                                                    {{ Request::get('class_id') == $class->id ? 'selected' : '' }}
                                                                    value="{{ $class->id }}">{{ $class->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="form-group col-md-2"> <label class="form-label">Student ID
                                                        </label>
                                                        <input type="text" class="form-control" name="student_id"
                                                            value="{{ Request::get('student_id') }}"
                                                            placeholder="Student ID">

                                                    </div>

                                                    <div class="form-group col-md-3"> <label class="form-label">Student
                                                            First Name</label>
                                                        <input type="text" class="form-control" name="first_name"
                                                            value="{{ Request::get('first_name') }}"
                                                            placeholder="Student First Name">
                                                    </div>

                                                    <div class="form-group col-md-3"> <label class="form-label">Student Last
                                                            Name</label>
                                                        <input type="text" class="form-control" name="last_name"
                                                            value="{{ Request::get('last_name') }}"
                                                            placeholder="Student Last Name">
                                                    </div>


                                                    <div class="form-group col-md-2">
                                                        <button type="submit" style="margin-top: 30px;"
                                                            class="btn btn-primary">Search</button>
                                                        <a href="{{ url('admin/fess_collection/collect_fess') }}"
                                                            style="margin-top: 30px;" class="btn btn-success">Reset</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::Footer-->
                                        </form> <!--end::Form-->
                                    </div>
                                    @include('layouts.message')

                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h3 class="card-title">Student List</h3>
                                        </div> <!-- /.card-header -->
                                        <div class="card-body p-0">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Student ID</th>
                                                        <th>Student Name</th>
                                                        <th>Class Name</th>
                                                        <th>Total Amount</th>
                                                        <th>Paid Amount</th>
                                                        <th>Remaning Amount</th>
                                                        <th>Create Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if (!empty($getRecord))
                                                        @forelse ($getRecord as $value)
                                                            @php
                                                                $paid_amount = $value->getPaidAmount(
                                                                    $value->id,
                                                                    $value->class_id,
                                                                );
                                                                $RemaningAmount = $value->amount - $paid_amount;
                                                            @endphp
                                                            <tr>
                                                                <td>{{ $value->id }}</td>
                                                                <td>{{ $value->name }} {{ $value->last_name }}</td>
                                                                <td>{{ $value->class_name }} </td>
                                                                <td>${{ number_format($value->amount, 2) }} </td>
                                                                <td>${{ number_format($paid_amount, 2) }} </td>
                                                                <td>${{ number_format($RemaningAmount, 2) }} </td>

                                                                <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}
                                                                </td>
                                                                <td>
                                                                    <a href="{{ url('admin/fess_collection/collect_fess/add_fess/' . $value->id) }}"
                                                                        class="btn btn-success">Collect
                                                                        Fess</a>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="100%">Record Not Found</td>
                                                            </tr>
                                                        @endforelse
                                                    @else
                                                        <tr>
                                                            <td colspan="100%">Record Not Found</td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                            <div style="padding: 10px; float:right;">
                                                @if (!empty($getRecord))
                                                    {!! $getRecord->appends(Illuminate\Support\facades\Request::except('page'))->links() !!}
                                                @endif
                                            </div>
                                        </div> <!-- /.card-body -->
                                    </div> <!-- /.card -->
                                </div> <!-- /.col -->
                            </div> <!--end::Row-->
                        </div> <!--end::Container-->
                    </div> <!--end::App Content-->
        </main> <!--end::App Main--> <!--begin::Footer-->
        <!--end::Footer-->
    </div>
@endsection
