@extends('layouts.app')
@section('style')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Add Notice Board </h3>
                <div class="card-tools">

                </div>
            </div>
            <div class="col-md-12">
                <div class="card card-primary card-outline mb-4">
                    <!--begin::Form-->
                    <form action="" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="mb-3"> <label class="form-label">Title</label>
                                <input type="text" class="form-control" value="{{ $getRecord->title }}" name="title"
                                    placeholder="Title">
                            </div>

                            <div class="mb-3"> <label class="form-label">Notice Date</label>
                                <input type="date" class="form-control" value="{{ $getRecord->notice_date }}"
                                    name="notice_date" required>
                            </div>

                            <div class="mb-3"> <label class="form-label">Publish Date</label>
                                <input type="date" class="form-control" value="{{ $getRecord->publish_date }}"
                                    name="publish_date" required>
                            </div>
                            @php
                                $message_to_student = $getRecord->getMessageToSingle($getRecord->id, 3);
                                $message_to_parent = $getRecord->getMessageToSingle($getRecord->id, 4);
                                $message_to_teacher = $getRecord->getMessageToSingle($getRecord->id, 2);
                            @endphp
                            <div class="mb-3"> <label style="display: block;" class="form-label">Message To</label>
                                <label style="margin-right: 50px;">
                                    <input type="checkbox" value="3" {{ !empty($message_to_student) ? 'checked' : '' }}
                                        name="message_to[]">Student</label>
                                <label style="margin-right: 50px;">
                                    <input type="checkbox" value="4" {{ !empty($message_to_parent) ? 'checked' : '' }}
                                        name="message_to[]">Parent</label>
                                <label>
                                    <input type="checkbox" {{ !empty($message_to_teacher) ? 'checked' : '' }} value="2"
                                        name="message_to[]">Teacher</label>
                            </div>

                            <div class="mb-3"> <label class="form-label">Message</label>
                                <textarea id="compose-textarea" name="message" class="form-control" style="height: 300px">
                                        {{ $getRecord->message }}
                                </textarea>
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
