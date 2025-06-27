@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Edit Admin </h3>
                <div class="card-tools">

                </div>
            </div>
            <div class="col-md-12">
                <div class="card card-primary card-outline mb-4">
                    <!--begin::Form-->
                    <form action="" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" required
                                        value="{{ $getRecord->name }}" placeholder="Enter Full Name">

                                </div>
                            </div>
                            <div class="form-group">
                                <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Email </label>
                                    <input type="email" class="form-control" value="{{ $getRecord->email }}"
                                        name="email" required placeholder="Enter valid email">

                                </div>
                            </div>




                            <div class="form-group">
                                <div class="mb-3"> <label class="form-label">Password</label>
                                    <input type="password" class="form-control" required name="password"
                                        placeholder="Write Your password">
                                    <p>Do you want to change password,so please add </p>
                                </div>
                            </div>



                        </div>
                        <div class="card-footer"> <button type="submit" class="btn btn-primary">Update</button> </div>
                        <!--end::Footer-->
                    </form> <!--end::Form-->
                </div>

            </div>
        </div>

    </div>
@endsection
@section('script')
@endsection
