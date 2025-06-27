<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentAttendanceModel;
use App\Models\AssignClassTeacherModel;

class AttendanceController extends Controller
{
    public function AttendanceStudent(Request $request)
    {
        $data['getClass'] = ClassModel::getClass();

        if (!empty($request->get('class_id')) && !empty($request->get('attendance_date'))) {
            $data['getStudent'] = User::getStudentClass($request->get('class_id'));
        }
        $data['header_title'] = 'Student Attendance';
        return view('admin.attendance.student', $data);
    }

    public function AttendanceStudentSubmit(Request $request)
    {
        $check_attendance = StudentAttendanceModel::CheckAlreadyAttendance($request->student_id, $request->class_id, $request->attendance_date);
        if (!empty($check_attendance)) {
            $attendance = $check_attendance;
        } else {
            $attendance = new StudentAttendanceModel();
            $attendance->student_id = $request->student_id;
            $attendance->attendance_type = $request->attendance_type;
            $attendance->class_id = $request->class_id;
            $attendance->attendance_day = $request->attendance_date;
            $attendance->created_by = Auth::id();
        }
        $attendance->attendance_type = $request->attendance_type;
        $attendance->save();

        $json['message'] = "Attendance Saved Successfully";
        echo json_encode($json);
    }

    public function AttendanceReport(Request $request)
    {
        $data['getClass'] = ClassModel::getClass();
        $data['getRecord'] = StudentAttendanceModel::getRecord();
        $data['header_title'] = 'Attendance Report';
        return view('admin.attendance.report', $data);
    }


    public function AttendanceStudentTeacher(Request $request)
    {
        $data['getClass'] = AssignClassTeacherModel::getMyClassSubjectGroup(Auth::id());
        if (!empty($request->get('class_id')) && !empty($request->get('attendance_date'))) {
            $data['getStudent'] = User::getStudentClass($request->get('class_id'));
        }
        $data['header_title'] = 'Student Attendance';
        return view('teacher.attendance.student', $data);
    }

    public function AttendanceReportTeacher(Request $request)
    {
        $getClass = AssignClassTeacherModel::getMyClassSubjectGroup(Auth::id());
        $classArray = [];
        foreach ($getClass as $value) {
            $classArray[] = $value->class_id;
        }
        $data['getClass'] = $getClass;
        $data['getRecord'] = StudentAttendanceModel::getRecordTeacher($classArray);
        $data['header_title'] = 'Attendance Report';
        return view('teacher.attendance.report', $data);
    }

    public function MyAttendanceStudent()
    {
        $data['getRecord'] = StudentAttendanceModel::getRecordStudent(Auth::id());
        $data['header_title'] = 'My Attendance';
        return view('student.my_attendance', $data);
    }

    public function MyAttendanceParent($student_id)
    {
        $data['getRecord'] = StudentAttendanceModel::getRecordStudent($student_id);
        $data['header_title'] = 'Student Attendance';
        return view('parent.my_attendance', $data);
    }
}
