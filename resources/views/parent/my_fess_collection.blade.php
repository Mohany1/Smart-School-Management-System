@extends('layouts.app')

@section('content')
    <div class="app-wrapper">
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Fess Collection <span
                                    style="color: blue;">({{ $getStudent->name }}{{ $getStudent->last_name }})</span></h3>
                        </div>

                        <div class="col-sm-6" style="text-align: right;">
                            <button type="button" class="btn btn-primary" id="AddFess">Add Fess</button>
                        </div>


                    </div>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">

                        <div class="col-md-12">

                            @include('layouts.message')

                            <div class="card mb-4">
                                <div class="card-header">
                                    <h3 class="card-title">Payment Details</h3>
                                </div>
                                <div class="card-body p-0">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>

                                                <th>Class Name</th>
                                                <th>Total Amount</th>
                                                <th>Paid Amount</th>
                                                <th>Remaning Amount</th>
                                                <th>Payment Type</th>
                                                <th>Remark</th>
                                                <th>Created By</th>
                                                <th>Create Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($getFess as $value)
                                                <tr>
                                                    <td>{{ $value->class_name }}</td>
                                                    <td>${{ number_format($value->total_amount, 2) }}</td>
                                                    <td>${{ number_format($value->paid_amount, 2) }}</td>
                                                    <td>${{ number_format($value->remaning_amount, 2) }}</td>
                                                    <td>{{ $value->payment_type }}</td>
                                                    <td>{{ $value->remark }}</td>
                                                    <td>{{ $value->created_by_name }}</td>
                                                    <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="100%">Record Not Found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    {{-- <div style="padding: 10px; float:right;">
                                                @if (!empty($getRecord))
                                                    {!! $getRecord->appends(Illuminate\Support\facades\Request::except('page'))->links() !!}
                                                @endif
                                            </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <div class="modal fade" id="AddFessModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Fess</h5>

                </div>
                <form action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="col-form-label">Class Name: {{ $getStudent->class_name }}</label>
                        </div>

                        <div class="form-group">
                            <label class="col-form-label">Total Amount:
                                ${{ number_format($getStudent->amount, 2) }}</label>
                        </div>

                        <div class="form-group">
                            <label class="col-form-label">Paid Amount: ${{ number_format($PaidAmount, 2) }}</label>
                        </div>

                        <div class="form-group">
                            @php
                                $RemaningAmount = $getStudent->amount - $PaidAmount;
                            @endphp
                            <label class="col-form-label">Remaning Amount:${{ number_format($RemaningAmount, 2) }} </label>
                        </div>

                        <div class="form-group">
                            <label class="col-form-label">Amount <span style="color: red;">*</span></label>
                            <input type="number" class="form-control" name="amount">
                        </div>

                        <div class="form-group">
                            <label class="col-form-label">Payment <span style="color: red;">*</span></label>
                            <select name="payment_type" class="form-select" required>
                                <option value="">Select</option>
                                <option value="paypal">Paypal</option>
                                <option value="stripe">Stripe</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="col-form-label">Remark </label>
                            <textarea class="form-control" name="remark"></textarea>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $('#AddFess').click(function() {
            $("#AddFessModal").modal('show');
        });
    </script>
@endsection
