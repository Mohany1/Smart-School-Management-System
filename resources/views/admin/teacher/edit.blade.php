@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Add New Teacher </h3>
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


                                <div class="mb-3 col-md-6"> <label class="form-label">Qualification<span
                                            style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="qualification"
                                        placeholder="Enter Qualification" value="{{ $getRecord->qualification }}">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Gender<span
                                            style="color: red;">*</span></label>
                                    <select class="form-select" required name="gender">
                                        <option {{ $getRecord->gender == 'male' ? 'selected' : '' }} value="male">Male
                                        </option>
                                        <option {{ $getRecord->gender == 'female' ? 'selected' : '' }} value="female">
                                            Female</option>
                                        <option {{ $getRecord->gender == 'other' ? 'selected' : '' }} value="other">Other
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Date of Birth<span
                                            style="color: red;">*</span></label>
                                    <input type="date" class="form-control" name="date_of_birth" required
                                        value="{{ $getRecord->date_of_birth }}">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Date of Joining<span
                                            style="color: red;">*</span></label>
                                    <input type="date" class="form-control" name="date_of_joining" required
                                        value="{{ $getRecord->date_of_joining }}">
                                </div>





                                <div class="mb-3 col-md-6"> <label class="form-label">Mobile Number<span
                                            style="color: red;"></span></label>
                                    <input type="text" class="form-control" name="mobile_number"
                                        placeholder="Mobile Number" value="{{ $getRecord->mobile_number }}">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Current Address<span
                                            style="color: red;"></span></label>
                                    <input type="text" class="form-control" name="adress" placeholder="Current Address"
                                        value="{{ $getRecord->adress }}">
                                </div>

                                <div class="mb-3 col-md-6"> <label class="form-label">Permanent Address<span
                                            style="color: red;"></span></label>
                                    <input type="text" class="form-control" name="permanent_address"
                                        placeholder="Current Address" value="{{ $getRecord->permanent_address }}">
                                </div>


                                <div class="mb-3 col-md-6"> <label class="form-label">Note<span
                                            style="color: red;"></span></label>
                                    <input type="text" class="form-control" name="note" placeholder="Note"
                                        value="{{ $getRecord->note }}">
                                </div>


                                <div class="mb-3 col-md-6"> <label class="form-label">Work Experience<span
                                            style="color: red;"></span></label>
                                    <input type="text" class="form-control" name="work_experience"
                                        placeholder="Work Experience" value="{{ $getRecord->work_experience }}">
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
                                        <option {{ $getRecord->status == 0 ? 'selected' : '' }} value="0">Active
                                        </option>
                                        <option {{ $getRecord->status == 1 ? 'selected' : '' }} value="1">In Active
                                        </option>
                                    </select>
                                </div>


                                <div class="mb-3 col-md-6"> <label class="form-label">Material Status<span
                                            style="color: red;">*</span></label>
                                    <select class="form-select" required name="material_status">
                                        <option {{ $getRecord->status == 0 ? 'selected' : '' }} value="0">Married
                                        </option>
                                        <option {{ $getRecord->status == 1 ? 'selected' : '' }} value="1">Single
                                        </option>
                                    </select>
                                </div>

                            </div>


                            <hr>



                            <div class="mb-3"> <label class="form-label">Email <span style="color: red;">*</span>
                                </label>
                                <input type="email" class="form-control" name="email"
                                    placeholder="Enter valid email" required value="{{ $getRecord->email }}">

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
