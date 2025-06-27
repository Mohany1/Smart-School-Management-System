<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SubjectModel;
use Illuminate\Http\Request;
use App\Models\ClassSubjectModel;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    public function list()
    {
        $data['getRecord'] = SubjectModel::getRecord();
        $data['header_title'] = 'Subject List';
        return view('admin.subject.list', $data);
    }
    public function add()
    {
        $data['header_title'] = 'Add subject';
        return view('admin.subject.add', $data);
    }
    public function insert(Request $request)
    {
        $subject = new SubjectModel;
        $subject->name = trim($request->name);
        $subject->type = trim($request->type);
        $subject->status = trim($request->status);
        $subject->created_by = Auth::user()->id;
        $subject->save();
        return redirect()->route('subject_list')->with('success', 'Subject Created Successfully');
    }
    public function edit($id)
    {
        $data['getRecord'] = SubjectModel::getSingle($id);
        if (!empty($data['getRecord'])) {
            $data['header_title'] = 'Edit Subject';
            return view('admin.subject.edit', $data);
        } else {
            abort(404);
        }
    }
    public function update($id, Request $request)
    {
        $subject = SubjectModel::getSingle($id);
        $subject->name = trim($request->name);
        $subject->type = trim($request->type);
        $subject->status = trim($request->status);
        $subject->save();
        return redirect()->route('subject_list')->with('success', 'Subject Updated successfully');
    }
    public function delete($id)
    {
        $subject = SubjectModel::getSingle($id);
        $subject->is_deleted = 1;
        $subject->save();
        return redirect()->route('subject_list')->with('success', 'Subject deleted successfully');
    }
    //Student Part
    public function MySubject()
    {
        $data['getRecord'] = ClassSubjectModel::MySubject(Auth::user()->class_id);
        $data['header_title'] = 'My Subject';
        return view('student.my_subject', $data);
    }
    //Parent Side
    public function ParentStudentSubject($student_id)
    {
        $user = User::getSingle($student_id);
        $data['getUser'] = $user;
        $data['getRecord'] = ClassSubjectModel::MySubject($user->class_id);
        $data['header_title'] = 'Student Subject';
        return view('parent.my_student_subject', $data);
    }
}
