@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Add New Assign Subject </h3>
                <div class="card-tools">

                </div>
            </div>
            <div class="col-md-12">
                <div class="card card-primary card-outline mb-4">
                    <!--begin::Form-->
                    <form action="" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="mb-3"> <label class="form-label">Class Name</label>
                                <select class="form-select" name="class_id">
                                    <option value="">Select Class</option>
                                    @foreach ($getClass as $Class)
                                        <option value="{{ $Class->id }}">{{ $Class->name }}</option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="mb-3"> <label class="form-label">Subject Name</label>
                                @foreach ($getSubject as $subject)
                                    <div>
                                        </label style="font-weight : normal ;">
                                        <input type="checkbox" value="{{ $subject->id }}" name="subject_id[]">
                                        {{ $subject->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>



                            <div class="form-group"> <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="0">Active</option>
                                    <option value="1">inctive</option>
                                </select>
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
