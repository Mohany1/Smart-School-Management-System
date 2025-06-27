@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Edit Exam </h3>
                <div class="card-tools">

                </div>
            </div>
            <div class="col-md-12">
                <div class="card card-primary card-outline mb-4">
                    <!--begin::Form-->
                    <form action="" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="mb-3"> <label class="form-label">Exam Name</label>
                                <input type="text" class="form-control" value="{{ $getRecord->name }}" name="name"
                                    placeholder="Enter Exam Name">

                            </div>

                            <div class="mb-3"> <label class="form-label">Not</label>
                                <textarea name="note" class="form-control" value="{{ $getRecord->note }}" placeholder="Note"></textarea>
                            </div>







                        </div>
                        <div class="card-footer"> <button type="submit" class="btn btn-primary">update</button> </div>
                        <!--end::Footer-->
                    </form> <!--end::Form-->
                </div>

            </div>
        </div>

    </div>
@endsection
@section('script')
@endsection
