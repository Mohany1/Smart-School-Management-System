<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ExamModel;
use App\Models\ClassModel;
use App\Models\SubjectModel;
use Illuminate\Http\Request;
use App\Models\NoticeBoardModel;
use App\Models\StudentAddFessModel;
use Illuminate\Support\Facades\Auth;
use App\Models\AssignClassTeacherModel;
use App\Models\ClassSubjectModel;
use App\Models\HomeworkModel;
use App\Models\HomeworkSubmitModel;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $data['header_title'] = 'Dashboard';
        if (Auth::user()->user_type == 1) {
            $data['getTotalTodayFess'] = StudentAddFessModel::getTotalTodayFess();
            $data['getTotalFess'] = StudentAddFessModel::getTotalFess();
            $data['TotalExam'] = ExamModel::getTotalExam();
            $data['TotalClass'] = ClassModel::getTotalClass();
            $data['TotalSubject'] = SubjectModel::getTotalSubject();
            $data['TotalAdmin'] = User::getTotalUser(1);
            $data['TotalTeacher'] = User::getTotalUser(2);
            $data['TotalStudent'] = User::getTotalUser(3);
            $data['TotalParent'] = User::getTotalUser(4);
            return view('admin.dashboard', $data);
        } elseif (Auth::user()->user_type == 2) {
            $data['TotalClass'] = AssignClassTeacherModel::getMyClassSubjectGroupCount(Auth::id());
            $data['TotalSubject'] = AssignClassTeacherModel::getMyClassSubjectCount(Auth::id());
            $data['TotalStudent'] = User::getTeacherStudentCount(Auth::id());
            $data['TotalNoticeBoard'] = NoticeBoardModel::getRecordUserCount(Auth::user()->user_type);
            return view('teacher.dashboard', $data);
        } elseif (Auth::user()->user_type == 3) {
            $data['TotalPaidAmount'] = StudentAddFessModel::TotalPaidAmountStudent(Auth::id());
            $data['TotalSubject'] = ClassSubjectModel::MySubjectTotal(Auth::user()->class_id);
            $data['TotalNoticeBoard'] = NoticeBoardModel::getRecordUserCount(Auth::user()->user_type);
            $data['TotalHomework'] = HomeworkModel::getRecordStudentCount(Auth::user()->class_id, Auth::id());
            $data['TotalSubmittedHomework'] = HomeworkSubmitModel::getRecordStudentCount(Auth::id());
            return view('student.dashboard', $data);
        } elseif (Auth::user()->user_type == 4) {
            $student_Ids = User::getMyStudentIds(Auth::id());
            if (!empty($student_Ids)) {
                $data['TotalPaidAmount'] = StudentAddFessModel::TotalPaidAmountStudentParent($student_Ids);
                $data['TotalSubmittedHomework'] = HomeworkSubmitModel::getRecordStudentParentCount($student_Ids);
            } else {
                $data['TotalPaidAmount'] = 0;
                $data['TotalSubmittedHomework'] = 0;
            }
            $data['getTotalFess'] = StudentAddFessModel::getTotalFess();
            $data['TotalStudent'] = User::getMyStudentCount(Auth::id());
            $data['TotalNoticeBoard'] = NoticeBoardModel::getRecordUserCount(Auth::user()->user_type);
            return view('parent.dashboard', $data);
        }
    }
}
