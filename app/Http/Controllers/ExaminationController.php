<?php

namespace App\Http\Controllers;

use App\Models\AssignClassTeacherModel;
use App\Models\ClassModel;
use App\Models\ClassSubjectModel;
use App\Models\ExamModel;
use App\Models\ExamScheduleModel;
use App\Models\MarksGradeModel;
use App\Models\MarksRegisterModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExaminationController extends Controller
{
    public function exam_list(Request $request)
    {
        $data['getRecord'] = ExamModel::getRecord($request);
        $data['header_title'] = 'Exam List';
        return view('admin.examination.exam.list', $data);
    }

    public function exam_add()
    {
        $data['header_title'] = 'Add New Exam';
        return view('admin.examination.exam.add', $data);
    }
    public function exam_insert(Request $request)
    {
        $exam = new ExamModel();
        $exam->name = $request->name;
        $exam->note = $request->note;
        $exam->created_by = Auth::user()->id;

        $exam->save();
        return redirect('admin/examination/exam/list')->with('success', 'Exam created successfully');
    }
    public function exam_edit($id)
    {
        $data['getRecord'] = ExamModel::getSingle($id);
        $data['header_title'] = 'Edit Exam';
        return view('admin.examination.exam.edit', $data);
    }

    public function exam_update($id, Request $request)
    {
        $exam =  ExamModel::getSingle($id);
        $exam->name = $request->name;
        $exam->note = $request->note;

        $exam->save();
        return redirect('admin/examination/exam/list')->with('success', 'Exam Updated successfully');
    }
    public function exam_delete($id)
    {
        $exam =  ExamModel::getSingle($id);
        $exam->is_deleted = 1;
        $exam->save();
        return redirect()->back()->with('success', 'Exam Deleted successfully');
    }
    public function exam_schedule(Request $request)
    {
        $data['getClass'] = ClassModel::getClass();
        $data['getExam'] = ExamModel::getExam();
        $result = [];
        if (!empty($request->get('exam_id')) && !empty($request->get('class_id'))) {
            $getSubject = ClassSubjectModel::MySubject($request->get('class_id'));
            foreach ($getSubject as $value) {
                $dataS = [];
                $dataS['subject_id'] = $value->subject_id;
                $dataS['class_id'] = $value->class_id;
                $dataS['subject_name'] = $value->subject_name;
                $dataS['subject_type'] = $value->subject_type;

                $ExamSchedule = ExamScheduleModel::getRecordSingle($request->get('exam_id'), $request->get('class_id'), $value->subject_id);
                if (!empty($ExamSchedule)) {
                    $dataS['exam_date'] = $ExamSchedule->exam_date;
                    $dataS['start_time'] = $ExamSchedule->start_time;
                    $dataS['end_time'] = $ExamSchedule->end_time;
                    $dataS['room_number'] = $ExamSchedule->room_number;
                    $dataS['full_marks'] = $ExamSchedule->full_marks;
                    $dataS['passing_marks'] = $ExamSchedule->passing_marks;
                } else {
                    $dataS['exam_date'] = "";
                    $dataS['start_time'] = "";
                    $dataS['end_time'] = "";
                    $dataS['room_number'] = "";
                    $dataS['full_marks'] = "";
                    $dataS['passing_marks'] = "";
                }

                $result[] = $dataS;
            }
        }

        $data['getRecord'] = $result;


        $data['header_title'] = 'Exam Schedule';
        return view('admin.examination.exam_schedule', $data);
    }
    public function marks_rigester(Request $request)
    {
        $data['getClass'] = ClassModel::getClass();
        $data['getExam'] = ExamModel::getExam();
        if (!empty($request->get('exam_id')) && !empty($request->get('class_id'))) {
            $data['getSubject'] = ExamScheduleModel::getSubject($request->get('exam_id'), $request->get('class_id'));
            $data['getStudent'] = User::getStudentClass($request->get('class_id'));
        }
        $data['header_title'] = 'Marks Rigester';
        return view('admin.examination.marks_rigester', $data);
    }

    public function exam_schedule_insert(Request $request)
    {
        ExamScheduleModel::deleteRecord($request->exam_id, $request->class_id);
        if (!empty($request->schedule)) {
            foreach ($request->schedule as $Schedule) {
                if (
                    !empty($Schedule["subject_id"]) &&
                    !empty($Schedule["exam_date"]) &&
                    !empty($Schedule["start_time"]) &&
                    !empty($Schedule["end_time"]) &&
                    !empty($Schedule["room_number"]) &&
                    !empty($Schedule["full_marks"]) &&
                    !empty($Schedule["passing_marks"])
                ) {
                    $exam = new ExamScheduleModel();
                    $exam->exam_id = $request->exam_id;
                    $exam->class_id = $request->class_id;
                    $exam->subject_id = $Schedule["subject_id"];
                    $exam->exam_date = $Schedule["exam_date"];
                    $exam->start_time = $Schedule["start_time"];
                    $exam->end_time = $Schedule["end_time"];
                    $exam->room_number = $Schedule["room_number"];
                    $exam->full_marks = $Schedule["full_marks"];
                    $exam->passing_marks = $Schedule["passing_marks"];
                    $exam->created_by = Auth::user()->id;
                    $exam->save();
                }
            }
        }
        return redirect()->back()->with('success', 'Exam Schedule Saved successfully');
    }

    public function MyExamTimetable(Request $request)
    {
        $class_id = Auth::user()->class_id;
        $getExam = ExamScheduleModel::getExam($class_id);
        $result = [];
        foreach ($getExam as $value) {
            $dataE = [];
            $dataE['name'] = $value->exam_name;
            $getExamTimetable = ExamScheduleModel::getExamTimetable($value->exam_id, $class_id);
            $resultS = [];
            foreach ($getExamTimetable as $valueS) {
                $dataS = [];
                $dataS['subject_name'] = $valueS->subject_name;
                $dataS['exam_date'] = $valueS->exam_date;
                $dataS['start_time'] = $valueS->start_time;
                $dataS['end_time'] = $valueS->end_time;
                $dataS['room_number'] = $valueS->room_number;
                $dataS['passing_marks'] = $valueS->passing_marks;
                $dataS['full_marks'] = $valueS->full_marks;
                $resultS[] = $dataS;
            }
            $dataE['exam'] = $resultS;
            $result[] = $dataE;
        }
        $data['getRecord'] = $result;
        $data['header_title'] = 'My Exam Timetable';
        return view('student.my_exam_timetable', $data);
    }

    public function MyExamTimetableTeacher()
    {
        $result = [];
        $getClass = AssignClassTeacherModel::getMyClassSubjectGroup(Auth::id());
        foreach ($getClass as $class) {
            $dataC = [];
            $dataC['class_name'] = $class->class_name;
            $getExam = ExamScheduleModel::getExam($class->class_id);
            $examArray = [];
            foreach ($getExam as $exam) {
                $dataE = [];
                $dataE['exam_name'] = $exam->exam_name;
                $getExamTimetable = ExamScheduleModel::getExamTimetable($exam->exam_id, $class->class_id);
                $subjectArray = [];
                foreach ($getExamTimetable as $valueS) {
                    $dataS = [];
                    $dataS['subject_name'] = $valueS->subject_name;
                    $dataS['exam_date'] = $valueS->exam_date;
                    $dataS['start_time'] = $valueS->start_time;
                    $dataS['end_time'] = $valueS->end_time;
                    $dataS['room_number'] = $valueS->room_number;
                    $dataS['passing_marks'] = $valueS->passing_marks;
                    $dataS['full_marks'] = $valueS->full_marks;
                    $subjectArray[] = $dataS;
                }
                $dataE['subject'] = $subjectArray;
                $examArray[] = $dataE;
            }
            $dataC['exam'] = $examArray;
            $result[] = $dataC;
        }
        $data['getRecord'] = $result;
        $data['header_title'] = 'My Exam Timetable';
        return view('teacher.my_exam_timetable', $data);
    }

    public function ParentMyExamTimetable($student_id)
    {
        $getStudent = User::getSingle($student_id);
        $class_id = $getStudent->class_id;
        $getExam = ExamScheduleModel::getExam($class_id);
        $result = [];
        foreach ($getExam as $value) {
            $dataE = [];
            $dataE['name'] = $value->exam_name;
            $getExamTimetable = ExamScheduleModel::getExamTimetable($value->exam_id, $class_id);
            $resultS = [];
            foreach ($getExamTimetable as $valueS) {
                $dataS = [];
                $dataS['subject_name'] = $valueS->subject_name;
                $dataS['exam_date'] = $valueS->exam_date;
                $dataS['start_time'] = $valueS->start_time;
                $dataS['end_time'] = $valueS->end_time;
                $dataS['room_number'] = $valueS->room_number;
                $dataS['passing_marks'] = $valueS->passing_marks;
                $dataS['full_marks'] = $valueS->full_marks;
                $resultS[] = $dataS;
            }
            $dataE['exam'] = $resultS;
            $result[] = $dataE;
        }
        $data['getRecord'] = $result;
        $data['getStudent'] = $getStudent;
        $data['header_title'] = 'My Exam Timetable';
        return view('parent.my_exam_timetable', $data);
    }

    public  function submit_marks_rigester(Request $request)
    {
        $validation = 0;


        if (!empty($request->mark)) {

            foreach ($request->mark as $mark) {
                $getExameSchedule = ExamScheduleModel::getSingle($mark['id']);
                $full_marks = $getExameSchedule->full_marks;
                $class_work = !empty($mark['class_work']) ? $mark['class_work'] : 0;
                $home_work = !empty($mark['home_work']) ? $mark['home_work'] : 0;
                $test_work = !empty($mark['test_work']) ? $mark['test_work'] : 0;
                $exam = !empty($mark['exam']) ? $mark['exam'] : 0;

                $full_marks = !empty($mark['full_marks']) ? $mark['full_marks'] : 0;
                $passing_marks = !empty($mark['passing_marks']) ? $mark['passing_marks'] : 0;


                $total_marks = $class_work + $home_work + $test_work + $exam;
                if ($full_marks >= $total_marks) {

                    $getMark =  MarksRegisterModel::CheckAlreadyMark($request->student_id, $request->class_id, $request->exam_id, $mark['subject_id']); // عشان ميحصلش تكرار في التخزين
                    if (!empty($getMark)) {
                        $save = $getMark;
                    } else {
                        $save = new MarksRegisterModel();
                        $save->created_by = Auth::user()->id;
                    }
                    $save->student_id = $request->student_id;
                    $save->class_id = $request->class_id;
                    $save->exam_id = $request->exam_id;
                    $save->subject_id = $mark['subject_id'];
                    $save->class_work = $class_work;
                    $save->home_work = $home_work;
                    $save->test_work = $test_work;
                    $save->full_marks = $full_marks;
                    $save->passing_marks = $passing_marks;
                    $save->exam = $exam;
                    $save->save();
                } else {
                    $validation = 1;
                }
            }
        }
        if ($validation == 0) {
            $json['message'] = "Mark Register Saved Successfully";
        } else {
            $json['message'] = "Mark Register Saved Successfully But Some SubjectMark Greater than full Mark";
        }
        echo json_encode($json);
    }

    public function single_submit_marks_rigester(Request $request)
    {
        $id = $request->id;
        $getExameSchedule = ExamScheduleModel::getSingle($id);
        $full_marks = $getExameSchedule->full_marks;
        $class_work = !empty($request->class_work) ? $request->class_work : 0;
        $home_work = !empty($request->home_work) ? $request->home_work : 0;
        $test_work = !empty($request->test_work) ? $request->test_work : 0;
        $exam = !empty($request->exam) ? $request->exam : 0;
        $total_marks = $class_work + $home_work + $test_work + $exam;
        if ($full_marks >= $total_marks) {
            $getMark =  MarksRegisterModel::CheckAlreadyMark($request->student_id, $request->class_id, $request->exam_id, $request->subject_id);
            if (!empty($getMark)) {
                $save = $getMark;
            } else {
                $save = new MarksRegisterModel();
                $save->created_by = Auth::user()->id;
            }
            $save->student_id = $request->student_id;
            $save->class_id = $request->class_id;
            $save->exam_id = $request->exam_id;
            $save->subject_id = $request->subject_id;
            $save->class_work = $class_work;
            $save->home_work = $home_work;
            $save->test_work = $test_work;
            $save->exam = $exam;
            $save->full_marks = $getExameSchedule->full_marks;
            $save->passing_marks = $getExameSchedule->passing_marks;
            $save->save();

            $json['message'] = "Mark Register Saved Successfully";
        } else {
            $json['message'] = "Your TotalMark greater than FullMark";
        }
        echo json_encode($json);
    }
    public function marks_register_teacher(Request $request)
    {
        $data['getClass'] = AssignClassTeacherModel::getMyClassSubjectGroup(Auth::id());
        $data['getExam'] = ExamScheduleModel::getExamTeacher(Auth::id());

        if (!empty($request->get('exam_id')) && !empty($request->get('class_id'))) {
            $data['getSubject'] = ExamScheduleModel::getSubject($request->get('exam_id'), $request->get('class_id'));
            $data['getStudent'] = User::getStudentClass($request->get('class_id'));
        }
        $data['header_title'] = 'Marks Rigester';
        return view('teacher.marks_rigester', $data);
    }
    //Studnet Side
    public function my_exam_result()
    {
        $result = [];
        $getExam = MarksRegisterModel::getExam(Auth::id());
        foreach ($getExam as $value) {
            $dataE = [];
            $dataE['exam_name'] = $value->exam_name;
            $getExamSubject = MarksRegisterModel::getExamSubject($value->exam_id, Auth::id());
            $dataSubject = [];
            foreach ($getExamSubject as $exam) {
                $total_score = $exam['class_work'] + $exam['home_work'] + $exam['test_work'] + $exam['exam'];
                $dataS = [];
                $dataS['subject_name'] = $exam['subject_name'];
                $dataS['class_work'] = $exam['class_work'];
                $dataS['home_work'] = $exam['home_work'];
                $dataS['test_work'] = $exam['test_work'];
                $dataS['exam'] = $exam['exam'];
                $dataS['total_score'] = $total_score;
                $dataS['full_marks'] = $exam['full_marks'];
                $dataS['passing_marks'] = $exam['passing_marks'];
                $dataSubject[] = $dataS;
            }
            $dataE['subject'] = $dataSubject;
            $result[] = $dataE;
        }
        $data['getRecord'] = $result;
        $data['header_title'] = 'My Exam Result';
        return view('student.my_exam_result', $data);
    }

    public function MyExamResultParent($student_id)
    {
        $data['getStudent'] = User::getSingle($student_id);
        $result = [];
        $getExam = MarksRegisterModel::getExam($student_id);
        foreach ($getExam as $value) {
            $dataE = [];
            $dataE['exam_name'] = $value->exam_name;
            $getExamSubject = MarksRegisterModel::getExamSubject($value->exam_id, $student_id);
            $dataSubject = [];
            foreach ($getExamSubject as $exam) {
                $total_score = $exam['class_work'] + $exam['home_work'] + $exam['test_work'] + $exam['exam'];
                $dataS = [];
                $dataS['subject_name'] = $exam['subject_name'];
                $dataS['class_work'] = $exam['class_work'];
                $dataS['home_work'] = $exam['home_work'];
                $dataS['test_work'] = $exam['test_work'];
                $dataS['exam'] = $exam['exam'];
                $dataS['total_score'] = $total_score;
                $dataS['full_marks'] = $exam['full_marks'];
                $dataS['passing_marks'] = $exam['passing_marks'];
                $dataSubject[] = $dataS;
            }
            $dataE['subject'] = $dataSubject;
            $result[] = $dataE;
        }
        $data['getRecord'] = $result;
        $data['header_title'] = 'My Exam Result';
        return view('parent.my_exam_result', $data);
    }
    public function marks_grade()
    {
        $data['getRecord'] = MarksGradeModel::getRecord();
        $data['header_title'] = 'Marks Grade';
        return view('admin.examination.marks_grade.list', $data);
    }

    public function marks_grade_add()
    {
        $data['header_title'] = 'Add New Marks Grade';
        return view('admin.examination.marks_grade.add', $data);
    }

    public function marks_grade_insert(Request $request)
    {
        $mark = new MarksGradeModel();
        $mark->name = trim($request->name);
        $mark->percent_from = trim($request->percent_from);
        $mark->percent_to = trim($request->percent_to);
        $mark->created_by = Auth::id();
        $mark->save();
        return redirect('admin/examination/marks_grade')->with('success', 'Marks Grade Created Successfully');
    }

    public function marks_grade_edit($id)
    {
        $data['getRecord'] = MarksGradeModel::getSingle($id);
        $data['header_title'] = 'Edit Marks Grade';
        return view('admin.examination.marks_grade.edit', $data);
    }

    public function marks_grade_update($id, Request $request)
    {
        $mark =  MarksGradeModel::getSingle($id);
        $mark->name = trim($request->name);
        $mark->percent_from = trim($request->percent_from);
        $mark->percent_to = trim($request->percent_to);
        $mark->save();
        return redirect('admin/examination/marks_grade')->with('success', 'Marks Grade Updated Successfully');
    }

    public function marks_grade_delete($id)
    {
        $mark =  MarksGradeModel::getSingle($id);
        $mark->delete();
        return redirect()->back()->with('success', 'Exam Deleted successfully');
    }
}
