@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Setting</h3>
                <div class="card-tools">

                </div>
            </div>
            <div class="col-md-12">
                @include('layouts.message')
                <div class="card card-primary card-outline mb-4">
                    <!--begin::Form-->
                    <form action="" method="POST">
                        @csrf
                        <div class="card-body">

                            <div class="form-group">
                                <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Paypal Business
                                        Email </label>
                                    <input type="email" class="form-control" name="paypal_email" required
                                        value="{{ $getRecord->paypal_email }}" placeholder="Paypal Business Email">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Stripe Public Key
                                    </label>
                                    <input type="text" class="form-control" name="stripe_key"
                                        value="{{ $getRecord->stripe_key }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Stripe Secret Key
                                    </label>
                                    <input type="text" class="form-control" name="stripe_secret"
                                        value="{{ $getRecord->stripe_secret }}">
                                </div>
                            </div>



                        </div>
                        <div class="card-footer"> <button type="submit" class="btn btn-primary">Save</button> </div>
                        <!--end::Footer-->
                    </form> <!--end::Form-->
                </div>

            </div>
        </div>

    </div>
@endsection
@section('script')
@endsection
