@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Edit Class </h3>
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
                                <input type="text" class="form-control" value="{{ $getRecord->name }}" name="name"
                                    placeholder="Enter Class Name">

                            </div>

                            <div class="mb-3"> <label class="form-label">Amount($)</label>
                                <input type="number" class="form-control" value="{{ $getRecord->amount }}" name="amount"
                                    placeholder="Amount">

                            </div>

                            <div class="mb-3"> <label class="form-label">Status</label>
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
