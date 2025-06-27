@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Edit Parent </h3>
                <div class="card-tools">

                </div>
            </div>
            <div class="col-md-12">
                <div class="card card-primary card-outline mb-4">
                    <!--begin::Form-->
                    <form action="" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <div class="mb-3 col-md-6"> <label class="form-label">first Name <span
                                            style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="name" placeholder="Enter first Name"
                                        value="{{ $getRecord->name }}">

                                </div>
                                <div class="mb-3 col-md-6"> <label class="form-label">Last Name <span
                                            style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="last_name"
                                        placeholder="Enter Last Name" value="{{ $getRecord->last_name }}">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Address <span
                                            style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="adress" placeholder="Enter Address"
                                        value="{{ $getRecord->adress }}">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Occupation <span
                                            style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="occupation"
                                        placeholder="Enter Occupation" value="{{ $getRecord->occupation }}">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Admission Number<span
                                            style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="admission_number"
                                        placeholder="Enter Admission Number" value="{{ $getRecord->admission_number }}">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Roll Number<span
                                            style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="roll_number"
                                        placeholder="Enter Roll Number" value="{{ $getRecord->roll_number }}">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Gender<span
                                            style="color: red;">*</span></label>
                                    <select class="form-select" required name="gender">
                                        <option value="">Select Gender</option>
                                        <option {{ $getRecord->gender == 'male' ? 'selected' : '' }} value="male">Male
                                        </option>
                                        <option {{ $getRecord->gender == 'female' ? 'selected' : '' }} value="female">Female
                                        </option>
                                        <option {{ $getRecord->gender == 'other' ? 'selected' : '' }} value="other">Other
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Phone<span
                                            style="color: red;"></span></label>
                                    <input type="text" class="form-control" name="mobile_number"
                                        placeholder="Mobile Number"value="{{ $getRecord->mobile_number }}">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Profile Pic<span
                                            style="color: red;"></span></label>
                                    <input type="file" class="form-control" name="profile_pic">
                                    @if (!empty($getRecord->getProfile()))
                                        <img src="{{ $getRecord->getProfile() }}" style="width:100px;">
                                    @endif
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Status<span
                                            style="color: red;">*</span></label>
                                    <select class="form-select" required name="status">
                                        <option value="">Select </option>
                                        <option {{ $getRecord->status == 0 ? 'selected' : '' }} value="0">Active
                                        </option>
                                        <option {{ $getRecord->status == 1 ? 'selected' : '' }} value="1">In Active
                                        </option>
                                    </select>
                                </div>

                            </div>


                            <hr>



                            <div class="mb-3"> <label class="form-label">Email <span style="color: red;">*</span>
                                </label>
                                <input type="email" class="form-control" name="email" placeholder="Enter valid email"
                                    required value="{{ $getRecord->email }}">

                            </div>




                            <div class="mb-3"> <label class="form-label">Password <span
                                        style="color: red;">*</span></label>
                                <input type="password" class="form-control" name="password"
                                    placeholder="Write Your password" required value="{{ $getRecord->password }}">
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
