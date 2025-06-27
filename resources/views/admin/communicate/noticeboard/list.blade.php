@extends('layouts.app')

@section('content')
    <div class="app-wrapper"> <!--begin::Header-->
        <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Notice Board </h3>
                        </div>

                        <div class="col-sm-6" style="text-align: right;">
                            <a href="{{ url('admin/communicate/notice_board/add') }}" class="btn btn-primary">Add New Notice
                                Board</a>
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
                                    <h3 class="card-title">Notice Board List</h3>
                                </div> <!-- /.card-header -->
                                <div class="card-body p-0">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Title</th>
                                                <th>Notice Date</th>
                                                <th>Publish Date</th>
                                                <th>Message To</th>
                                                <th>Created By</th>
                                                <th>Created Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($getRecord as $value)
                                                <tr>
                                                    <td>{{ $value->id }}</td>
                                                    <td>{{ $value->title }}</td>
                                                    <td>{{ date('d-m-Y', strtotime($value->notice_date)) }}</td>
                                                    <td>{{ date('d-m-Y', strtotime($value->publish_date)) }}</td>
                                                    <td>
                                                        @foreach ($value->getMessage as $message)
                                                            @if ($message->message_to == 2)
                                                                Teacher <br>
                                                            @elseif($message->message_to == 3)
                                                                Student <br>
                                                            @elseif($message->message_to == 4)
                                                                Parent <br>
                                                            @endif
                                                        @endforeach
                                                    </td>
                                                    <td>{{ $value->created_by_name }}</td>
                                                    <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                                    <td>
                                                        <a href="{{ url('/admin/communicate/notice_board/edit/' . $value->id) }}"
                                                            class="btn btn-primary">Edit</a>
                                                        <a href="{{ url('admin/communicate/notice_board/delete/' . $value->id) }}"
                                                            class="btn btn-danger">Delete</a>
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
