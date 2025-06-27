@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Add New Student </h3>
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
                                    <input type="text" class="form-control" name="name"
                                        placeholder="Enter first Name">

                                </div>
                                <div class="mb-3 col-md-6"> <label class="form-label">Last Name <span
                                            style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="last_name"
                                        placeholder="Enter Last Name">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Admission Number<span
                                            style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="admission_number"
                                        placeholder="Enter Admission Number">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Roll Number<span
                                            style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="roll_number"
                                        placeholder="Enter Roll Number">
                                </div>
                                <div class="mb-3 col-md-6"> <label class="form-label">Class<span
                                            style="color: red;">*</span></label>
                                    <select class="form-select" required name="class_id">
                                        <option value="">Select Class</option>
                                        @foreach ($getClass as $value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-6"> <label class="form-label">Gender<span
                                            style="color: red;">*</span></label>
                                    <select class="form-select" required name="gender">
                                        <option value="">Select Gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Date of Birth<span
                                            style="color: red;">*</span></label>
                                    <input type="date" class="form-control" name="date_of_birth" required>
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Caste<span
                                            style="color: red;"></span></label>
                                    <input type="text" class="form-control" name="caste" placeholder="Enter Caste">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Religion<span
                                            style="color: red;"></span></label>
                                    <input type="text" class="form-control" name="religion" placeholder="Enter Religion">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Mobile Number<span
                                            style="color: red;"></span></label>
                                    <input type="text" class="form-control" name="mobile_number"
                                        placeholder="Mobile Number">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Admission Date<span
                                            style="color: red;">*</span></label>
                                    <input type="date" class="form-control" name="admission_date" required>
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Profile Pic<span
                                            style="color: red;"></span></label>
                                    <input type="file" class="form-control" name="profile_pic">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Blood Group
                                        <span style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="blood_group"
                                        placeholder="Blood Group">
                                </div>
                                <div class="mb-3 col-md-6"> <label class="form-label">Height<span
                                            style="color: red;"></span></label>
                                    <input type="text" class="form-control" name="height" placeholder="Height">
                                </div>
                                <div class="mb-3 col-md-6"> <label class="form-label">Weight<span
                                            style="color: red;"></span></label>
                                    <input type="text" class="form-control" name="weight" placeholder="Weight">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Status<span
                                            style="color: red;">*</span></label>
                                    <select class="form-select" required name="status">
                                        <option value="">Select </option>
                                        <option value="0">Active</option>
                                        <option value="1">In Active</option>
                                    </select>
                                </div>

                            </div>


                            <hr>



                            <div class="mb-3"> <label class="form-label">Email <span style="color: red;">*</span>
                                </label>
                                <input type="email" class="form-control" name="email"
                                    placeholder="Enter valid email" required>

                            </div>




                            <div class="mb-3"> <label class="form-label">Password <span
                                        style="color: red;">*</span></label>
                                <input type="password" class="form-control" name="password"
                                    placeholder="Write Your password" required>
                            </div>



                        </div>
                        <div class="card-footer"> <button type="submit" class="btn btn-primary">Submit</button> </div>
                        <!--end::Footer-->
                    </form> <!--end::Form-->
                </div>

            </div>
        </div>

    </div>
@endsection
@section('script')
@endsection
