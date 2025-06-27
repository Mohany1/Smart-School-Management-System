@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Add New Marks Grade </h3>
                <div class="card-tools">

                </div>
            </div>
            <div class="col-md-12">
                <div class="card card-primary card-outline mb-4">
                    <!--begin::Form-->
                    <form action="" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="mb-3"> <label class="form-label">Grade Name</label>
                                <input type="text" class="form-control" value="{{ $getRecord->name }}" name="name"
                                    placeholder="Enter Grade Name">
                            </div>

                            <div class="mb-3"> <label class="form-label">Percent From</label>
                                <input type="number" class="form-control" value="{{ $getRecord->percent_from }}"
                                    name="percent_from" placeholder="">
                            </div>

                            <div class="mb-3"> <label class="form-label">Percent To</label>
                                <input type="number" class="form-control" value="{{ $getRecord->percent_to }}"
                                    name="percent_to" placeholder="">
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
