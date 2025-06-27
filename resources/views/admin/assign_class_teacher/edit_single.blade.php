@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Edit Assign Class Teacher</h3>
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
                                        <option {{ $getRecord->class_id == $Class->id ? 'selected' : '' }}
                                            value="{{ $Class->id }}">{{ $Class->name }}</option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="mb-3"> <label class="form-label">Teacher Name</label>
                                <select class="form-select" name="teacher_id">
                                    <option value="">Select Teacher</option>
                                    @foreach ($getTeacher as $teacher)
                                        <option {{ $getRecord->teacher_id == $teacher->id ? 'selected' : '' }}
                                            value="{{ $teacher->id }}"> {{ $teacher->name }} {{ $teacher->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>



                            <div class="form-group"> <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option {{ $getRecord->status == 0 ? 'selected' : '' }} value="0">Active</option>
                                    <option {{ $getRecord->status == 1 ? 'selected' : '' }} value="1">inctive</option>
                                </select>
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
