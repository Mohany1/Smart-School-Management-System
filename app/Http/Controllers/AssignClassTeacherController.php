<?php

namespace App\Http\Controllers;

use App\Models\AssignClassTeacherModel;
use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AssignClassTeacherController extends Controller
{
    public function list(Request $request)
    {
        $data['getRecord'] = AssignClassTeacherModel::getRecord();
        $data['header_title'] = 'Assign Class Teacher';
        return view('admin.assign_class_teacher.list', $data);
    }
    public function add(Request $request)
    {
        $data['getClass'] = ClassModel::getClass();
        $data['getTeacher'] = User::getTeacherClass();
        $data['header_title'] = 'Add Assign Class Teacher';
        return view('admin.assign_class_teacher.add', $data);
    }
    public function insert(Request $request)
    {
        if (!empty($request->teacher_id)) {
            foreach ($request->teacher_id as  $teacher_id) {
                $getAlreadyFirst = AssignClassTeacherModel::getAlreadyFirst($request->class_id, $teacher_id);
                if (!empty($getAlreadyFirst)) {
                    $getAlreadyFirst->status = $request->status;
                    $getAlreadyFirst->save();
                } else {

                    $AssignClass = new AssignClassTeacherModel();
                    $AssignClass->class_id = $request->class_id;
                    $AssignClass->teacher_id = $teacher_id;
                    $AssignClass->status = $request->status;
                    $AssignClass->created_by = Auth::user()->id;
                    $AssignClass->save();
                }
            }
            return redirect(url('admin/assign_class_teacher/list'))->with('success', 'Class Assign to Teacher Successfully');
        } else {
            return redirect()->back()->with('error', 'Due to Some error Plz try again');
        }
    }
    public function edit($id)
    {
        $getRecord = AssignClassTeacherModel::getSingle($id);
        if (!empty($getRecord)) {
            $data['getRecord'] = $getRecord;
            $data['getAssignTeacherId'] = AssignClassTeacherModel::getAssignTeacherId($getRecord->class_id);
            $data['getClass'] = ClassModel::getClass();
            $data['getTeacher'] = User::getTeacherClass();
            $data['header_title'] = 'Edit Assign Class Teacher';
            return view('admin.assign_class_teacher.edit', $data);
        } else {
            abort(404);
        }
    }
    public function update($id, Request $request)
    {
        AssignClassTeacherModel::deleteTeacher($request->class_id);
        if (!empty($request->teacher_id)) {
            foreach ($request->teacher_id as  $teacher_id) {
                $getAlreadyFirst = AssignClassTeacherModel::getAlreadyFirst($request->class_id, $teacher_id);
                if (!empty($getAlreadyFirst)) {
                    $getAlreadyFirst->status = $request->status;
                    $getAlreadyFirst->save();
                } else {

                    $AssignClass = new AssignClassTeacherModel();
                    $AssignClass->class_id = $request->class_id;
                    $AssignClass->teacher_id = $teacher_id;
                    $AssignClass->status = $request->status;
                    $AssignClass->created_by = Auth::user()->id;
                    $AssignClass->save();
                }
            }
        }
        return redirect(url('admin/assign_class_teacher/list'))->with('success', 'Class Assign to Teacher Successfully');
    }
    public function edit_single($id)
    {
        $getRecord = AssignClassTeacherModel::getSingle($id);
        if (!empty($getRecord)) {
            $data['getRecord'] = $getRecord;
            $data['getClass'] = ClassModel::getClass();
            $data['getTeacher'] = User::getTeacherClass();
            $data['header_title'] = 'Edit Assign Class Teacher';
            return view('admin.assign_class_teacher.edit_single', $data);
        } else {
            abort(404);
        }
    }
    function update_single($id, Request $request)
    {

        $getAlreadyFirst = AssignClassTeacherModel::getAlreadyFirst($request->class_id, $request->teacher_id);
        if (!empty($getAlreadyFirst)) {
            $getAlreadyFirst->status = $request->status;
            $getAlreadyFirst->save();
            return redirect(url('admin/assign_class_teacher/list'))->with('success', 'Status Updated Successfully');
        } else {

            $AssignClass = AssignClassTeacherModel::getSingle($id);
            $AssignClass->class_id = $request->class_id;
            $AssignClass->teacher_id = $request->teacher_id;
            $AssignClass->status = $request->status;
            $AssignClass->created_by = Auth::user()->id;
            $AssignClass->save();
            return redirect(url('admin/assign_class_teacher/list'))->with('success', 'Class Assign to Teacher Successfully Updated');
        }
    }
    public function delete($id)
    {
        $delete = AssignClassTeacherModel::getSingle($id);
        $delete->is_deleted = 1;
        $delete->save();
        return redirect()->back()->with('success', 'Record deleted Successfully');
    }

    //Teacher Side Work
    public function MyClassSubject()
    {
        $data['getRecord'] = AssignClassTeacherModel::getMyClassSubject(Auth::user()->id);
        $data['header_title'] = 'My Class Subject';
        return view('teacher.my_class_subject', $data);
    }
}
