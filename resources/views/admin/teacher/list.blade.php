@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Teacher List(Total: {{ $getRecord->total() }}) </h3>
                        </div>

                        <div class="col-sm-6" style="text-align: right;">
                            <a href="{{ route('teacher_add') }}" class="btn btn-primary">Teacher New list</a>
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
                                    <h3 class="card-title">Search Teacher </h3>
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
                                                    <div class="form-group col-md-3"> <label
                                                            class="form-label">Email</label>
                                                        <input type="text" class="form-control" name="email"
                                                            value="{{ Request::get('email') }}"
                                                            placeholder="Enter correct email">
                                                    </div>
                                                    <div class="form-group col-md-3"> <label class="form-label">Matrial
                                                            Status</label>
                                                        <input type="text" class="form-control" name="material_status"
                                                            value="{{ Request::get('material_status') }}"
                                                            placeholder="Enter Matrial Status">
                                                    </div>
                                                    <div class="form-group col-md-3"> <label class="form-label">Current
                                                            Address</label>
                                                        <input type="text" class="form-control" name="adress"
                                                            value="{{ Request::get('adress') }}"
                                                            placeholder="Enter Current Addressl">
                                                    </div>
                                                    <div class="form-group col-md-3"> <label class="form-label">date
                                                        </label>
                                                        <input type="date" class="form-control" name="date"
                                                            value="{{ Request::get('date') }}">
                                                    </div>

                                                    <div class="form-group col-md-3">
                                                        <button type="submit" style="margin-top: 30px;"
                                                            class="btn btn-primary">Search</button>
                                                        <a href="{{ route('teacher_list') }}" style="margin-top: 30px;"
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

                                            <h3 class="card-title">Teacher List</h3>
                                        </div> <!-- /.card-header -->
                                        <div class="card-body p-0" style="overflow: auto;">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Profile Pic</th>
                                                        <th>Teacher Name</th>
                                                        <th>Email</th>
                                                        <th>Gender</th>
                                                        <th>Date of Birth</th>
                                                        <th>Date of Joing</th>
                                                        <th>Mobile Number</th>
                                                        <th>Material Status</th>
                                                        <th>Current Adress</th>
                                                        <th>Permanent Adress</th>
                                                        <th>Qualification</th>
                                                        <th>Work Experience</th>
                                                        <th>Note</th>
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
                                                            <td>{{ $value->gender }}</td>
                                                            <td>{{ $value->date_of_birth }}</td>
                                                            <td>{{ $value->date_of_joining }}</td>
                                                            <td>{{ $value->mobile_number }}</td>
                                                            <td>{{ $value->matrial_status == 0 ? 'Married' : 'Single' }}
                                                            </td>
                                                            <td>{{ $value->adress }}</td>
                                                            <td>{{ $value->permanent_address }}</td>
                                                            <td>{{ $value->qualification }}</td>
                                                            <td>{{ $value->work_experience }}</td>
                                                            <td>{{ $value->note }}</td>
                                                            <td>{{ $value->status == 0 ? 'Active' : 'inActive' }}</td>
                                                            <td>{{ date('d-m-y H:i A', strtotime($value->created_at)) }}
                                                            </td>
                                                            <td style="min-width: 250px;">
                                                                <a href="{{ url('/admin/teacher/edit/' . $value->id) }}"
                                                                    class="btn btn-primary btn-sm">Edit</a>
                                                                <a href="{{ url('/admin/teacher/delete/' . $value->id) }}"
                                                                    class="btn btn-danger btn-sm">Delete</a>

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
