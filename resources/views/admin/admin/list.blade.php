@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Admin List(Total: {{ $getRecord->total() }}) </h3>
                        </div>

                        <div class="col-sm-6" style="text-align: right;">
                            <a href="{{ route('admin_add') }}" class="btn btn-primary">Admin New list</a>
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
                                    <h3 class="card-title">Search Admin </h3>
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
                                                    <div class="form-group col-md-3"> <label class="form-label">Name</label>
                                                        <input type="text" class="form-control" name="name"
                                                            value="{{ Request::get('name') }}"
                                                            placeholder="Enter Full Name">

                                                    </div>

                                                    <div class="form-group col-md-3"> <label class="form-label">Email
                                                        </label>
                                                        <input type="text" class="form-control" name="email"
                                                            value="{{ Request::get('email') }}"
                                                            placeholder="Enter valid email">

                                                    </div>
                                                    <div class="form-group col-md-3"> <label class="form-label">date
                                                        </label>
                                                        <input type="date" class="form-control" name="date"
                                                            value="{{ Request::get('date') }}">

                                                    </div>





                                                    <div class="form-group col-md-3">
                                                        <button type="submit" style="margin-top: 30px;"
                                                            class="btn btn-primary">Search</button>
                                                        <a href="{{ route('admin_list') }}" style="margin-top: 30px;"
                                                            class="btn btn-success">Reset</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::Footer-->
                                        </form> <!--end::Form-->
                                    </div>
                                    @include('layouts.message')

                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h3 class="card-title">Admin List</h3>
                                        </div> <!-- /.card-header -->
                                        <div class="card-body p-0">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Create Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($getRecord as $value)
                                                        <tr>
                                                            <td>{{ $value->id }}</td>
                                                            <td>{{ $value->name }}</td>
                                                            <td>{{ $value->email }}</td>
                                                            <td>{{ date('d-m-y H:i A', strtotime($value->created_at)) }}
                                                            </td>
                                                            <td>
                                                                <a href="{{ url('/admin/admin/edit/' . $value->id) }}"
                                                                    class="btn btn-primary">Edit</a>
                                                                <a href="{{ url('/admin/admin/delete/' . $value->id) }}"
                                                                    class="btn btn-danger">Delete</a>

                                                                <a href="{{ url('chat?reciever_id=' . base64_encode($value->id)) }}"
                                                                    class="btn btn-success">Send Message</a>
                                                            </td>

                                                        </tr>
                                                    @endforeach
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
