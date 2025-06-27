@extends('layouts.app')
@section('style')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Edit Homework </h3>
                <div class="card-tools">

                </div>
            </div>
            <div class="col-md-12">
                <div class="card card-primary card-outline mb-4">
                    <!--begin::Form-->
                    <form action="" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Class <span style="color: red;">*</span></label>
                                <select class="form-select" id="getClass" name="class_id" required>
                                    <option value="">Select Class</option>
                                    @foreach ($getClass as $class)
                                        <option {{ $getRecord->class_id == $class->class_id ? 'selected' : '' }}
                                            value="{{ $class->class_id }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Subject <span style="color: red;">*</span></label>
                                <select class="form-select" id="getSubject" name="subject_id" required>
                                    <option value="">Select Subject</option>
                                    @foreach ($getSubject as $subject)
                                        <option {{ $getRecord->subject_id == $subject->subject_id ? 'selected' : '' }}
                                            value="{{ $subject->subject_id }}">{{ $subject->subject_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3"> <label class="form-label">Homework Date <span
                                        style="color: red;">*</span></label>
                                <input type="date" value="{{ $getRecord->homework_date }}" class="form-control"
                                    name="homework_date" required>
                            </div>

                            <div class="mb-3"> <label class="form-label">Submission Date <span
                                        style="color: red;">*</span></label>
                                <input type="date" value="{{ $getRecord->submission_date }}" class="form-control"
                                    name="submission_date" required>
                            </div>


                            <div class="mb-3"> <label class="form-label">Document <span
                                        style="color: red;">*</span></label>
                                <input type="file" class="form-control" name="document_file">

                                @if (!empty($getRecord->getDocument()))
                                    <a href="{{ $getRecord->getDocument() }}" class="btn btn-primary"
                                        download="">Download</a>
                                @endif
                            </div>



                            <div class="mb-3"> <label class="form-label">Description <span
                                        style="color: red;">*</span></label>
                                <textarea id="compose-textarea" name="description" class="form-control" style="height: 300px">
                                    {{ $getRecord->description }}
                                </textarea>
                            </div>

                        </div>
                        <div class="card-footer"> <button type="submit" class="btn btn-primary">Update</button> </div>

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

            $('#getClass').change(function() {
                var class_id = $(this).val();
                $.ajax({
                    type: "POST",
                    url: "{{ url('teacher/ajax_get_subject') }}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        class_id: class_id,

                    },
                    dataType: "json",
                    success: function(data) {
                        $('#getSubject').html(data.success);
                    }
                });
            });
        });
    </script>
@endsection
