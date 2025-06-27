@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Homework </h3>
                        </div>

                        <div class="col-sm-6" style="text-align: right;">
                            <a href="{{ url('teacher/homework/homework/add') }}" class="btn btn-primary">Add New Homework
                            </a>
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
                                    <h3 class="card-title">Homework List</h3>
                                </div> <!-- /.card-header -->
                                <div class="card-body p-0">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Class</th>
                                                <th>Subject</th>
                                                <th>Homework Date</th>
                                                <th>Submission Date</th>
                                                <th>Document </th>
                                                <th>Created_by</th>
                                                <th>Created Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($getRecord as $value)
                                                <tr>
                                                    <td>{{ $value->id }}</td>
                                                    <td>{{ $value->class_name }}</td>
                                                    <td>{{ $value->subject_name }}</td>
                                                    <td>{{ date('d-m-Y', strtotime($value->homework_date)) }}</td>
                                                    <td>{{ date('d-m-Y', strtotime($value->submission_date)) }}</td>
                                                    <td>

                                                        @if (!empty($value->getDocument()))
                                                            <a href="{{ $value->getDocument() }}" class="btn btn-primary"
                                                                download="">Download</a>
                                                        @endif
                                                    </td>
                                                    <td>{{ $value->created_by_name }}</td>
                                                    <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                                    <td>
                                                        <a href="{{ url('/teacher/homework/homework/edit/' . $value->id) }}"
                                                            class="btn btn-primary">Edit</a>
                                                        <a href="{{ url('/teacher/homework/homework/delete/' . $value->id) }}"
                                                            class="btn btn-danger">Delete</a>

                                                        <a href="{{ url('/teacher/homework/homework/submitted/' . $value->id) }}"
                                                            class="btn btn-success">Submitted Homework</a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="100%">Record Not Found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    <div style="padding: 10px; float:right;">
                                        {!! $getRecord->appends(Illuminate\Support\facades\Request::except('page'))->links() !!}
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

    </div>
@endsection
