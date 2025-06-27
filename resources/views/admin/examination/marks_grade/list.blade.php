@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Marks Grade </h3>
                        </div>

                        <div class="col-sm-6" style="text-align: right;">
                            <a href="{{ url('admin/examination/marks_grade/add') }}" class="btn btn-primary">Add New Marks
                                Grade</a>
                        </div>


                    </div>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">

                        <div class="col-md-12">
                            <div class="card">



                                @include('layouts.message')

                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="card-title">Marks Grade List</h3>
                                    </div> <!-- /.card-header -->
                                    <div class="card-body p-0">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Grade Name</th>
                                                    <th>Percent From</th>
                                                    <th>Percent To</th>
                                                    <th>created By</th>
                                                    <th>Created Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($getRecord as $value)
                                                    <tr>
                                                        <td>{{ $value->name }}</td>
                                                        <td>{{ $value->percent_from }}</td>
                                                        <td>{{ $value->percent_to }}</td>
                                                        <td>{{ $value->created_name }}</td>
                                                        <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}
                                                        </td>
                                                        <td>
                                                            <a href="{{ url('/admin/examination/marks_grade/edit/' . $value->id) }}"
                                                                class="btn btn-primary">Edit</a>
                                                            <a href="{{ url('/admin/examination/marks_grade/delete/' . $value->id) }}"
                                                                class="btn btn-danger">Delete</a>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
        </main>

    </div>
@endsection
