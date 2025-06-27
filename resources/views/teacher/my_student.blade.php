@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">My Student List </h3>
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


                            @include('layouts.message')

                            <div class="card mb-4">
                                <div class="card-header">

                                    <h3 class="card-title">Student List</h3>
                                </div> <!-- /.card-header -->
                                <div class="card-body p-0" style="overflow: auto;">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Profile Pic</th>
                                                <th>Student Name</th>
                                                <th>Email</th>
                                                <th>Admission Number</th>
                                                <th>Roll Number</th>
                                                <th>Class</th>
                                                <th>Gender</th>
                                                <th>Date of Birth</th>
                                                <th>Caste</th>
                                                <th>Religion</th>
                                                <th>Mobile Number</th>
                                                <th>Admission Date</th>
                                                <th>Blood Group</th>
                                                <th>Height</th>
                                                <th>Weight</th>
                                                <th>Create Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($getRecord as $value)
                                                <tr>
                                                    <td>{{ $value->id }}</td>
                                                    <td>
                                                        @if (!empty($value->getProfile()))
                                                            <img src="{{ $value->getProfile() }}"
                                                                style="height: 50px ; width:50px; border-radius:50px;">
                                                        @endif
                                                    </td>
                                                    <td>{{ $value->name }} {{ $value->last_name }}</td>

                                                    <td>{{ $value->email }}</td>
                                                    <td>{{ $value->admission_number }}</td>
                                                    <td>{{ $value->roll_number }}</td>
                                                    <td>{{ $value->class_name }}</td>
                                                    <td>{{ $value->gender }}</td>
                                                    <td>{{ $value->date_of_birth }}</td>
                                                    <td>{{ $value->caste }}</td>
                                                    <td>{{ $value->religion }}</td>
                                                    <td>{{ $value->mobile_number }}</td>
                                                    <td>{{ $value->admission_date }}</td>
                                                    <td>{{ $value->blood_group }}</td>
                                                    <td>{{ $value->height }}</td>
                                                    <td>{{ $value->weight }}</td>
                                                    <td>{{ date('d-m-y H:i A', strtotime($value->created_at)) }}
                                                    </td>


                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{-- <div style="padding: 10px; float:right;">
                                                {!! $getRecord->appends(Illuminate\Support\facades\Request::except('page'))->links() !!}
                                            </div> --}}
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
