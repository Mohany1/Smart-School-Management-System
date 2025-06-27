@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Parent List(Total: {{ $getRecord->total() }}) </h3>
                        </div>

                        <div class="col-sm-6" style="text-align: right;">
                            <a href="{{ route('parent_add') }}" class="btn btn-primary">Parent New list</a>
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
                                    <h3 class="card-title">Search Parent </h3>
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
                                                        <a href="{{ route('parent_list') }}" style="margin-top: 30px;"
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
                                            <h3 class="card-title">Parent List</h3>
                                        </div> <!-- /.card-header -->
                                        <div class="card-body p-0">
                                            <table class="table table-striped">
                                                <thead>
                                                    <th>#</th>
                                                    <th>Profile Pic</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Admission Number</th>
                                                    <th>Roll Number</th>
                                                    <th>Gender</th>
                                                    <th>Occupation</th>
                                                    <th>Adress</th>
                                                    <th>Phone</th>
                                                    <th>Status</th>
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
                                                            <td>{{ $value->admission_number }}</td>
                                                            <td>{{ $value->roll_number }}</td>
                                                            <td>{{ $value->gender }}</td>
                                                            <td>{{ $value->occupation }}</td>
                                                            <td>{{ $value->adress }}</td>
                                                            <td>{{ $value->mobile_number }}</td>
                                                            <td>{{ $value->status == 0 ? 'Active' : 'inActive' }}</td>

                                                            <td>{{ date('d-m-y H:i A', strtotime($value->created_at)) }}
                                                            </td>
                                                            <td style="min-width: 350px;">
                                                                <a href="{{ url('/admin/parent/edit/' . $value->id) }}"
                                                                    class="btn btn-primary btn-sm">Edit</a>

                                                                <a href="{{ url('/admin/parent/delete/' . $value->id) }}"
                                                                    class="btn btn-danger btn-sm">Delete</a>

                                                                <a href="{{ url('/admin/parent/my_student/' . $value->id) }}"
                                                                    class="btn btn-primary btn-sm">My Student</a>

                                                                <a href="{{ url('chat?reciever_id=' . base64_encode($value->id)) }}"
                                                                    class="btn btn-success btn-sm">Send Message</a>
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
