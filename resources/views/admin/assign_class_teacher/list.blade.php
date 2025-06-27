@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Assign Class Teacher </h3>
                        </div>

                        <div class="col-sm-6" style="text-align: right;">
                            <a href="{{ url('admin/assign_class_teacher/add') }}" class="btn btn-primary">Add New Assign
                                Class
                                Teacher
                            </a>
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
                                    <h3 class="card-title">Search Assign Subject </h3>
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
                                                    <div class="form-group col-md-3"> <label class="form-label">Class
                                                            Name</label>
                                                        <input type="text" class="form-control" name="class_name"
                                                            value="{{ Request::get('class_name') }}"
                                                            placeholder="Enter Class Name">
                                                    </div>

                                                    <div class="form-group col-md-3"> <label class="form-label">Teacher
                                                            Name</label>
                                                        <input type="text" class="form-control" name="teacher_name"
                                                            value="{{ Request::get('teacher_name') }}"
                                                            placeholder="Enter Subject Name">
                                                    </div>

                                                    <div class="form-group col-md-3"> <label class="form-label">date
                                                        </label>
                                                        <input type="date" class="form-control" name="date"
                                                            value="{{ Request::get('date') }}">

                                                    </div>

                                                    <div class="form-group col-md-3">
                                                        <button type="submit" style="margin-top: 30px;"
                                                            class="btn btn-primary">Search</button>
                                                        <a href="{{ url('admin/assign_class_teacher/list') }}"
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
                                            <h3 class="card-title">Subject Assign List</h3>
                                        </div> <!-- /.card-header -->
                                        <div class="card-body p-0">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Class Name</th>
                                                        <th>Teacher Name</th>
                                                        <th>Status</th>
                                                        <th>Created_by</th>
                                                        <th>Create Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($getRecord as $value)
                                                        <tr>
                                                            <td>{{ $value->id }}</td>
                                                            <td>{{ $value->class_name }}</td>
                                                            <td>{{ $value->teacher_name }}</td>
                                                            <td>
                                                                @if ($value->status == 0)
                                                                    Active
                                                                @else
                                                                    inactive
                                                                @endif
                                                            </td>
                                                            <td>{{ $value->created_by_name }}</td>
                                                            <td>{{ date('d-m-y H:i A', strtotime($value->created_at)) }}
                                                            </td>
                                                            <td>
                                                                <a href="{{ url('/admin/assign_class_teacher/edit/' . $value->id) }}"
                                                                    class="btn btn-primary">Edit</a>

                                                                <a href="{{ url('/admin/assign_class_teacher/edit_single/' . $value->id) }}"
                                                                    class="btn btn-primary">Edit Single</a>

                                                                <a href="{{ url('/admin/assign_class_teacher/delete/' . $value->id) }}"
                                                                    class="btn btn-danger">Delete</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <div style="padding: 10px; float:right;">
                                                {!! $getRecord->appends(Illuminate\Support\facades\Request::except('page'))->links() !!}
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
