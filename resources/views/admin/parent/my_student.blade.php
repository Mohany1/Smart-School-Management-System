@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Parent Student List ({{ $getParent->name }} {{ $getParent->last_name }})</h3>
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
                                    <h3 class="card-title">Search Student </h3>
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
                                                    <div class="form-group col-md-2"> <label class="form-label">Student
                                                            ID</label>
                                                        <input type="text" class="form-control" name="id"
                                                            value="{{ Request::get('id') }}" placeholder="Student ID">
                                                    </div>

                                                    <div class="form-group col-md-2"> <label class="form-label">Name</label>
                                                        <input type="text" class="form-control" name="name"
                                                            value="{{ Request::get('name') }}" placeholder="Enter Name">

                                                    </div>

                                                    <div class="form-group col-md-2"> <label class="form-label">Last
                                                            Name</label>
                                                        <input type="text" class="form-control" name="last_name"
                                                            value="{{ Request::get('last_name') }}"
                                                            placeholder="Enter Last Name">

                                                    </div>

                                                    <div class="form-group col-md-2"> <label class="form-label">Email
                                                        </label>
                                                        <input type="text" class="form-control" name="email"
                                                            value="{{ Request::get('email') }}"
                                                            placeholder="Enter valid email">

                                                    </div>

                                                    <div class="form-group col-md-3">
                                                        <button type="submit" style="margin-top: 30px;"
                                                            class="btn btn-primary">Search</button>
                                                        <a href="{{ url('admin/parent/my_student/' . $parent_id) }}"
                                                            style="margin-top: 30px;" class="btn btn-success">Reset</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::Footer-->
                                        </form> <!--end::Form-->
                                    </div>
                                    @include('layouts.message')
                                    @if (!empty($getSearchStudent))
                                        <div class="card mb-4">
                                            <div class="card-header">
                                                <h3 class="card-title"> Student List</h3>
                                            </div> <!-- /.card-header -->
                                            <div class="card-body p-0">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <th>#</th>
                                                        <th>Profile Pic</th>
                                                        <th>Student Name</th>
                                                        <th>Email</th>
                                                        <th>Parent Name</th>
                                                        <th>Create Date</th>
                                                        <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($getSearchStudent as $value)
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
                                                                <td>{{ $value->parent_name }}</td>

                                                                <td>{{ date('d-m-y H:i A', strtotime($value->created_at)) }}
                                                                </td>
                                                                <td style="min-width: 150px;">
                                                                    <a href="{{ url('/admin/parent/assign_student_parent/' . $value->id . '/' . $parent_id) }}"
                                                                        class="btn btn-primary btn-sm">Add Student To
                                                                        Parnet</a>

                                                                </td>

                                                            </tr>
                                                        @endforeach

                                                    </tbody>
                                                </table>
                                                {{-- <div style="padding: 10px; float:right;">
                                                {!! $getRecord->appends(Illuminate\Support\facades\Request::except('page'))->links() !!}
                                            </div> --}}
                                            </div> <!-- /.card-body -->
                                        </div>
                                    @endif
                                    <!-- /.card -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h3 class="card-title">Parent Student List</h3>
                                        </div> <!-- /.card-header -->
                                        <div class="card-body p-0">
                                            <table class="table table-striped">
                                                <thead>
                                                    <th>#</th>
                                                    <th>Profile Pic</th>
                                                    <th>Student Name</th>
                                                    <th>Email</th>
                                                    <th>Parent Name</th>
                                                    <th>Create Date</th>
                                                    <th>Action</th>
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
                                                            <td>{{ $value->parent_name }}</td>

                                                            <td>{{ date('d-m-y H:i A', strtotime($value->created_at)) }}
                                                            </td>
                                                            <td style="min-width: 150px;">
                                                                <a href="{{ url('/admin/parent/assign_student_parent_delete/' . $value->id) }}"
                                                                    class="btn btn-danger btn-sm">Delete</a>

                                                            </td>

                                                        </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>
                                            {{-- <div style="padding: 10px; float:right;">
                                                {!! $getRecord->appends(Illuminate\Support\facades\Request::except('page'))->links() !!}
                                            </div> --}}
                                        </div> <!-- /.card-body -->
                                    </div>
                                </div> <!-- /.col -->
                            </div> <!--end::Row-->
                        </div> <!--end::Container-->
                    </div> <!--end::App Content-->
        </main> <!--end::App Main--> <!--begin::Footer-->
        <!--end::Footer-->
    </div>
@endsection
