<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\ClassSubjectController;
use App\Http\Controllers\ClassTimetableController;
use App\Http\Controllers\AssignClassTeacherController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CalenderController;
use App\Http\Controllers\CommunicatedController;
use App\Http\Controllers\FessCollectionController;
use App\Http\Controllers\HomeworkController;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get("/", [AuthController::class, 'login']);
Route::post("login", [AuthController::class, 'Authlogin'])->name('login');
Route::get("logout", [AuthController::class, 'logout'])->name('logout');
Route::get("forget_password", [AuthController::class, 'ForgetPassword'])->name('forget');
Route::post("forget_password", [AuthController::class, 'PostForgetPassword']);



Route::group(['middleware' => 'admin'], function () {

    Route::get('admin/account', [UserController::class, 'MyAccount']);
    Route::post('admin/account', [UserController::class, 'UpdateMyAccountAdmin']);

    Route::get('admin/setting', [UserController::class, 'Setting']);
    Route::post('admin/setting', [UserController::class, 'UpdateSetting']);


    Route::get('admin/dashboard', [DashboardController::class, 'dashboard']);
    Route::get('/admin/admin/list', [AdminController::class, 'list'])->name('admin_list');
    Route::get('/admin/admin/add', [AdminController::class, 'add'])->name('admin_add');
    Route::post('/admin/admin/add', [AdminController::class, 'insert'])->name('admin_insert');
    Route::get('/admin/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin_edit');
    Route::post('/admin/admin/edit/{id}', [AdminController::class, 'update']);
    Route::get('/admin/admin/delete/{id}', [AdminController::class, 'delete']);

    //Route for Teacher
    Route::get('/admin/teacher/list', [TeacherController::class, 'list'])->name('teacher_list');
    Route::get('/admin/teacher/add', [TeacherController::class, 'add'])->name('teacher_add');
    Route::post('/admin/teacher/add', [TeacherController::class, 'insert'])->name('teacher_insert');
    Route::get('/admin/teacher/edit/{id}', [TeacherController::class, 'edit']);
    Route::post('/admin/teacher/edit/{id}', [TeacherController::class, 'update']);
    Route::get('/admin/teacher/delete/{id}', [TeacherController::class, 'delete']);

    //Route for student
    Route::get('/admin/student/list', [StudentController::class, 'list'])->name('student_list');
    Route::get('/admin/student/add', [StudentController::class, 'add'])->name('student_add');
    Route::post('/admin/student/add', [StudentController::class, 'insert'])->name('student_insert');
    Route::get('/admin/student/edit/{id}', [StudentController::class, 'edit']);
    Route::post('/admin/student/edit/{id}', [StudentController::class, 'update']);
    Route::get('/admin/student/delete/{id}', [StudentController::class, 'delete']);

    //Route for Parent
    Route::get('/admin/parent/list', [ParentController::class, 'list'])->name('parent_list');
    Route::get('/admin/parent/add', [ParentController::class, 'add'])->name('parent_add');
    Route::post('/admin/parent/add', [ParentController::class, 'insert'])->name('parent_insert');
    Route::get('/admin/parent/edit/{id}', [ParentController::class, 'edit']);
    Route::post('/admin/parent/edit/{id}', [ParentController::class, 'update']);
    Route::get('/admin/parent/delete/{id}', [ParentController::class, 'delete']);
    Route::get('/admin/parent/my_student/{id}', [ParentController::class, 'myStudent']);
    Route::get('admin/parent/assign_student_parent/{student_id}/{parent_id}', [ParentController::class, 'AssignStudentParent']);
    Route::get('admin/parent/assign_student_parent_delete/{student_id}/', [ParentController::class, 'AssignStudentParentDelete']);


    // Route of  Class

    Route::get('admin/class/list', [ClassController::class, 'list'])->name('class_list');
    Route::get('/admin/class/add', [ClassController::class, 'add'])->name('class_add');
    Route::post('/admin/class/add', [ClassController::class, 'insert'])->name('class_insert');
    Route::get('/admin/class/edit/{id}', [ClassController::class, 'edit']);
    Route::post('/admin/class/edit/{id}', [ClassController::class, 'update']);
    Route::get('/admin/class/delete/{id}', [ClassController::class, 'delete']);

    // Route of  subject
    Route::get('admin/subject/list', [SubjectController::class, 'list'])->name('subject_list');
    Route::get('/admin/subject/add', [SubjectController::class, 'add'])->name('subject_add');
    Route::post('/admin/subject/add', [SubjectController::class, 'insert'])->name('subject_insert');
    Route::get('/admin/subject/edit/{id}', [SubjectController::class, 'edit']);
    Route::post('/admin/subject/edit/{id}', [SubjectController::class, 'update']);
    Route::get('/admin/subject/delete/{id}', [SubjectController::class, 'delete']);


    // Route of  Assign Subject
    Route::get('admin/assign_subject/list', [ClassSubjectController::class, 'list']);
    Route::get('/admin/assign_subject/add', [ClassSubjectController::class, 'add']);
    Route::post('/admin/assign_subject/add', [ClassSubjectController::class, 'insert']);
    Route::get('/admin/assign_subject/edit/{id}', [ClassSubjectController::class, 'edit']);
    Route::post('/admin/assign_subject/edit/{id}', [ClassSubjectController::class, 'update']);
    Route::get('/admin/assign_subject/delete/{id}', [ClassSubjectController::class, 'delete']);
    Route::get('/admin/assign_subject/edit_single/{id}', [ClassSubjectController::class, 'edit_single']);
    Route::post('/admin/assign_subject/edit_single/{id}', [ClassSubjectController::class, 'update_single']);

    //Route of Class Timetable
    Route::get('admin/class_timetable/list', [ClassTimetableController::class, 'list']);
    Route::post('admin/class_timetable/get_subject', [ClassTimetableController::class, 'get_subject']);
    Route::post('admin/class_timetable/add', [ClassTimetableController::class, 'insert_update']);

    //Route for Assign Class Teacher
    Route::get('admin/assign_class_teacher/list', [AssignClassTeacherController::class, 'list']);
    Route::get('/admin/assign_class_teacher/add', [AssignClassTeacherController::class, 'add']);
    Route::post('/admin/assign_class_teacher/add', [AssignClassTeacherController::class, 'insert']);
    Route::get('/admin/assign_class_teacher/edit/{id}', [AssignClassTeacherController::class, 'edit']);
    Route::post('/admin/assign_class_teacher/edit/{id}', [AssignClassTeacherController::class, 'update']);
    Route::get('/admin/assign_class_teacher/edit_single/{id}', [AssignClassTeacherController::class, 'edit_single']);
    Route::post('/admin/assign_class_teacher/edit_single/{id}', [AssignClassTeacherController::class, 'update_single']);
    Route::get('/admin/assign_class_teacher/delete/{id}', [AssignClassTeacherController::class, 'delete']);

    //Route for Examination
    Route::get('admin/examination/exam/list', [ExaminationController::class, 'exam_list'])->name('exam_list');
    Route::get('admin/examination/exam/add', [ExaminationController::class, 'exam_add']);
    Route::post('admin/examination/exam/add', [ExaminationController::class, 'exam_insert']);
    Route::get('admin/examination/exam/edit/{id}', [ExaminationController::class, 'exam_edit']);
    Route::post('admin/examination/exam/edit/{id}', [ExaminationController::class, 'exam_update']);
    Route::get('admin/examination/exam/delete/{id}', [ExaminationController::class, 'exam_delete']);

    Route::get('admin/examination/exam_schedule', [ExaminationController::class, 'exam_schedule']);
    Route::post('admin/examination/exam_schedule_insert', [ExaminationController::class, 'exam_schedule_insert']);
    Route::get('admin/examination/marks_rigester', [ExaminationController::class, 'marks_rigester']);
    Route::post('admin/examination/submit_marks_rigester', [ExaminationController::class, 'submit_marks_rigester']);
    Route::post('admin/examination/single_submit_marks_rigester', [ExaminationController::class, 'single_submit_marks_rigester']);

    //Route of Marks Grade
    Route::get('/admin/examination/marks_grade', [ExaminationController::class, 'marks_grade']);
    Route::get('/admin/examination/marks_grade/add', [ExaminationController::class, 'marks_grade_add']);
    Route::post('/admin/examination/marks_grade/add', [ExaminationController::class, 'marks_grade_insert']);
    Route::get('/admin/examination/marks_grade/edit/{id}', [ExaminationController::class, 'marks_grade_edit']);
    Route::post('/admin/examination/marks_grade/edit/{id}', [ExaminationController::class, 'marks_grade_update']);
    Route::get('/admin/examination/marks_grade/delete/{id}', [ExaminationController::class, 'marks_grade_delete']);

    //Route for Attendance
    Route::get('/admin/attendance/student', [AttendanceController::class, 'AttendanceStudent']);
    Route::post('/admin/attendance/student/save', [AttendanceController::class, 'AttendanceStudentSubmit']);
    Route::get('/admin/attendance/report', [AttendanceController::class, 'AttendanceReport']);

    //Route For Communicate
    Route::get('admin/communicate/notice_board', [CommunicatedController::class, 'NoticeBoard']);
    Route::get('admin/communicate/notice_board/add', [CommunicatedController::class, 'AddNoticeBoard']);
    Route::post('admin/communicate/notice_board/add', [CommunicatedController::class, 'InsertNoticeBoard']);
    Route::get('admin/communicate/notice_board/edit/{id}', [CommunicatedController::class, 'EditNoticeBoard']);
    Route::post('admin/communicate/notice_board/edit/{id}', [CommunicatedController::class, 'UpdateNoticeBoard']);
    Route::get('admin/communicate/notice_board/delete/{id}', [CommunicatedController::class, 'deleteNoticeBoard']);

    //Route for Homework
    Route::get('admin/homework/homework', [HomeworkController::class, 'homework']);
    Route::get('admin/homework/homework/add', [HomeworkController::class, 'AddHomework']);
    Route::post('admin/ajax_get_subject', [HomeworkController::class, 'ajax_get_subject']);
    Route::post('admin/homework/homework/add', [HomeworkController::class, 'insert']);
    Route::get('admin/homework/homework/edit/{id}', [HomeworkController::class, 'Edit']);
    Route::post('admin/homework/homework/edit/{id}', [HomeworkController::class, 'Update']);
    Route::get('admin/homework/homework/delete/{id}', [HomeworkController::class, 'Delete']);
    Route::get('admin/homework/homework/submitted/{id}', [HomeworkController::class, 'SubmittedAdmin']);
    Route::get('admin/homework/homework_report', [HomeworkController::class, 'homework_report']);

    //Route For Fess Collection
    Route::get('admin/fess_collection/collect_fess', [FessCollectionController::class, 'collect_fess']);
    Route::get('admin/fess_collection/collect_fess_report', [FessCollectionController::class, 'collect_fess_report']);
    Route::get('admin/fess_collection/collect_fess/add_fess/{id}', [FessCollectionController::class, 'AddCollectFess']);
    Route::post('admin/fess_collection/collect_fess/add_fess/{id}', [FessCollectionController::class, 'AddCollectFessInsert']);



    // Route of Change Password
    Route::get('/admin/change_password', [UserController::class, 'change_password']);
    Route::post('/admin/change_password', [UserController::class, 'update_change_password']);
});
Route::group(['middleware' => 'teacher'], function () {
    Route::get('teacher/dashboard', [DashboardController::class, 'dashboard']);
    Route::get('teacher/account', [UserController::class, 'MyAccount']);
    Route::post('teacher/account', [UserController::class, 'UpdateMyAccountTeacher']);

    // Route of Change Password
    Route::get('/teacher/change_password', [UserController::class, 'change_password']);
    Route::post('/teacher/change_password', [UserController::class, 'update_change_password']);

    Route::get('/teacher/my_class_subject', [AssignClassTeacherController::class, 'MyClassSubject']);
    Route::get('/teacher/my_student', [StudentController::class, 'MyStudent']);

    Route::get('teacher/my_exam_timetable', [ExaminationController::class, 'MyExamTimetableTeacher']);

    Route::get('teacher/marks_register', [ExaminationController::class, 'marks_register_teacher']);
    Route::post('teacher/submit_marks_rigester', [ExaminationController::class, 'submit_marks_rigester']);
    Route::post('teacher/single_submit_marks_rigester', [ExaminationController::class, 'single_submit_marks_rigester']);


    //Route for Attendance
    Route::get('teacher/attendance/student', [AttendanceController::class, 'AttendanceStudentTeacher']);
    Route::post('/teacher/attendance/student/save', [AttendanceController::class, 'AttendanceStudentSubmit']);
    Route::get('/teacher/attendance/report', [AttendanceController::class, 'AttendanceReportTeacher']);

    //Route for Homework
    Route::get('teacher/homework/homework', [HomeworkController::class, 'HomeworkTeacher']);
    Route::get('teacher/homework/homework/add', [HomeworkController::class, 'AddHomeworkTeacher']);
    Route::post('teacher/ajax_get_subject', [HomeworkController::class, 'ajax_get_subject']);
    Route::post('teacher/homework/homework/add', [HomeworkController::class, 'insertTeacher']);
    Route::get('teacher/homework/homework/edit/{id}', [HomeworkController::class, 'EditTeacher']);
    Route::post('teacher/homework/homework/edit/{id}', [HomeworkController::class, 'UpdateTeacher']);
    Route::get('teacher/homework/homework/delete/{id}', [HomeworkController::class, 'Delete']);
    Route::get('teacher/homework/homework/submitted/{id}', [HomeworkController::class, 'SubmittedTeacher']);

    Route::get('teacher/my_notice_board', [CommunicatedController::class, 'MyNoticeBoardTeacher']);


    Route::get('teacher/my_class_subject/class_timetable/{class_id}/{subject_id}', [ClassTimetableController::class, 'MyTimetableTeacher']);
});



Route::group(['middleware' => 'student'], function () {
    Route::get('student/dashboard', [DashboardController::class, 'dashboard']);
    Route::get('student/account', [UserController::class, 'MyAccount']);
    Route::post('student/account', [UserController::class, 'UpdateMyAccountStudent']);

    Route::get('student/my_subject', [SubjectController::class, 'MySubject']);
    Route::get('student/my_timetable', [ClassTimetableController::class, 'MyTimetable']);

    Route::get('student/my_exam_timetable', [ExaminationController::class, 'MyExamTimetable']);
    Route::get('student/my_calender', [CalenderController::class, 'MyCalender']);

    Route::get('student/my_exam_result', [ExaminationController::class, 'my_exam_result']);

    Route::get('student/my_attendance', [AttendanceController::class, 'MyAttendanceStudent']);
    Route::get('student/my_notice_board', [CommunicatedController::class, 'MyNoticeBoardStudent']);

    Route::get('student/my_homework', [HomeworkController::class, 'MyHomeworkStudent']);
    Route::get('student/my_homework/submit_homework/{id}', [HomeworkController::class, 'SubmitHomework']);
    Route::post('student/my_homework/submit_homework/{id}', [HomeworkController::class, 'SubmitHomeworkInsert']);
    Route::get('student/my_submit_homework', [HomeworkController::class, 'HomeworkSubmitedStudent']);

    Route::get('student/fees_collection', [FessCollectionController::class, 'CollectFessStudent']);
    Route::post('student/fees_collection', [FessCollectionController::class, 'CollectFessStudentPayment']);

    Route::get('student/paypal/payment-error', [FessCollectionController::class, 'PaymentError']);
    Route::get('student/paypal/payment-success', [FessCollectionController::class, 'PaymentSuccess']);

    Route::get('student/stripe/payment-error', [FessCollectionController::class, 'PaymentError']);
    Route::get('student/stripe/payment-success', [FessCollectionController::class, 'PaymentSuccessStripe']);



    // Route of Change Password
    Route::get('/student/change_password', [UserController::class, 'change_password']);
    Route::post('/student/change_password', [UserController::class, 'update_change_password']);
});



Route::group(['middleware' => 'parent'], function () {
    Route::get('parent/dashboard', [DashboardController::class, 'dashboard']);
    Route::get('parent/account', [UserController::class, 'MyAccount']);
    Route::post('parent/account', [UserController::class, 'UpdateMyAccountParent']);
    // Route of Change Password
    Route::get('/parent/change_password', [UserController::class, 'change_password']);
    Route::post('/parent/change_password', [UserController::class, 'update_change_password']);
    Route::get('parent/my_student/subject/{subject_id}', [SubjectController::class, 'ParentStudentSubject']);

    Route::get('parent/my_student/exam_timetable/{subject_id}', [ExaminationController::class, 'ParentMyExamTimetable']);
    Route::get('parent/my_student/subject/class_timetable/{class_id}/{subject_id}', [ClassTimetableController::class, 'MyTimetableParent']);

    //Show My Student in Parent Side
    Route::get('/parent/my_student', [ParentController::class, 'myStudentParent']);
    Route::get('parent/my_student/exam_timetable/{subject_id}', [ExaminationController::class, 'ParentMyExamTimetable']);
    Route::get('parent/my_student/subject/class_timetable/{class_id}/{subject_id}', [ClassTimetableController::class, 'MyTimetableParent']);
    Route::get('parent/my_student/exam_result/{student_id}', [ExaminationController::class, 'MyExamResultParent']);
    Route::get('parent/my_student/my_attendance/{student_id}', [AttendanceController::class, 'MyAttendanceParent']);

    Route::get('parent/my_notice_board', [CommunicatedController::class, 'MyNoticeBoardParent']);
    Route::get('parent/my_student/homework/{id}', [HomeworkController::class, 'HomeworkStudentParent']);
    Route::get('parent/my_student/submitted_homework/{id}', [HomeworkController::class, 'SubmittedHomeworkStudentParent']);

    Route::get('parent/my_student/fess_collection/{student_id}', [FessCollectionController::class, 'FessCollectionParent']);
    Route::post('parent/my_student/fees_collection/{student_id}', [FessCollectionController::class, 'CollectFessStudentPaymentParent']);

    Route::get('parent/paypal/payment-error/{student_id}', [FessCollectionController::class, 'PaymentErrorParent']);
    Route::get('parent/paypal/payment-success/{student_id}', [FessCollectionController::class, 'PaymentSuccessParent']);
});

Route::group(['middleware' => 'common'], function () {
    Route::get('chat', [ChatController::class, 'chat']);
    Route::post('Submit_message', [ChatController::class, 'submit_message']);
});
