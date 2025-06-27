@extends('layouts.app')
@section('style')
    <style>
        .content-wrapper {
            background-color: #f4f6f9;
            padding: 20px;
        }

        .content-header h1 {
            font-size: 28px;
            font-weight: 600;
            color: #343a40;
            margin-bottom: 20px;
        }


        .card {
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: #007bff;
            color: #fff;
            font-size: 18px;
            padding: 15px;
            border-radius: 10px 10px 0 0;
        }

        .card-body {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 0 0 10px 10px;
        }

        .mailbox-read-info h5 {
            font-size: 22px;
            font-weight: 600;
            color: #333;
        }

        .mailbox-read-time {
            font-size: 16px;
            color: #777;
            font-weight: normal;
        }

        .mailbox-read-message {
            margin-top: 20px;
            font-size: 16px;
            color: #555;
            line-height: 1.6;
        }


        .pagination {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .pagination a {
            color: #007bff;
            padding: 8px 15px;
            border: 1px solid #ddd;
            margin: 0 5px;
            border-radius: 5px;
            text-decoration: none;
        }

        .pagination a:hover {
            background-color: #007bff;
            color: #fff;
        }

        .pagination .active a {
            background-color: #007bff;
            color: #fff;
        }
    </style>
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1>My Notice Board</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    @foreach ($getRecord as $value)
                        <div class="col-md-12">
                            <div class="card card-primary card-outline">
                                <div class="card-body p-0">
                                    <div class="mailbox-read-info">
                                        <h5>{{ $value->title }}</h5>
                                        <h6>
                                            <span class="mailbox-read-time float-right"
                                                style="font-weight: bold;color:#000;font-size:16px;">
                                                {{ date('d-m-Y', strtotime($value->notice_date)) }}
                                            </span>
                                        </h6>
                                    </div>
                                    <div class="mailbox-read-message">
                                        {!! $value->message !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="col-md-12">
                        <div style="padding: 10px; float:right;">
                            {!! $getRecord->appends(Illuminate\Support\facades\Request::except('page'))->links() !!}
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </div>
@endsection
@section('script')
@endsection
