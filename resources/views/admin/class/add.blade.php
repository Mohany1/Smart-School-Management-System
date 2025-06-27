@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Add New Class </h3>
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
                                <input type="text" class="form-control" name="name" placeholder="Enter Class Name">

                            </div>


                            <div class="mb-3"> <label class="form-label">Amount($)</label>
                                <input type="number" class="form-control" name="amount" placeholder="Amount">

                            </div>



                            <div class="mb-3"> <label class="form-label">Status</label>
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
