@extends('layouts.app')
@section('style')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Submit My Homework </h3>
                <div class="card-tools">

                </div>
            </div>
            <div class="col-md-12">
                <div class="card card-primary card-outline mb-4">
                    <!--begin::Form-->
                    <form action="" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">



                            <div class="mb-3"> <label class="form-label">Document <span
                                        style="color: red;">*</span></label>
                                <input type="file" class="form-control" name="document_file" required>
                            </div>



                            <div class="mb-3"> <label class="form-label">Description <span
                                        style="color: red;">*</span></label>
                                <textarea id="compose-textarea" name="description" class="form-control" style="height: 300px">

                                </textarea>
                            </div>

                        </div>
                        <div class="card-footer"> <button type="submit" class="btn btn-primary">Submit</button> </div>

                    </form>
                </div>

            </div>
        </div>

    </div>
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#compose-textarea').summernote({
                height: 300
            });


        });
    </script>
@endsection
