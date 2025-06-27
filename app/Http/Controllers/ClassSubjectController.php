<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use Illuminate\Http\Request;
use App\Models\ClassSubjectModel;
use App\Models\SubjectModel;
use Illuminate\Support\Facades\Auth;

class ClassSubjectController extends Controller
{
    public function list(Request $request)
    {
        $data['getRecord'] = ClassSubjectModel::getRecord();
        $data['header_title'] = 'Assign Subject List';
        return view('admin.assign_subject.list', $data);
    }
    public function add(Request $request)
    {
        $data['getClass'] = ClassModel::getClass();
        $data['getSubject'] = SubjectModel::getSubject();
        $data['header_title'] = 'Add Assign Subject ';
        return view('admin.assign_subject.add', $data);
    }
    public function insert(Request $request)
    {
        if (!empty($request->subject_id)) {
            foreach ($request->subject_id as  $subject_id) {
                $getAlreadyFirst = ClassSubjectModel::getAlreadyFirst($request->class_id, $subject_id);
                if (!empty($getAlreadyFirst)) {
                    $getAlreadyFirst->status = $request->status;
                    $getAlreadyFirst->save();
                } else {

                    $AssignClass = new ClassSubjectModel();
                    $AssignClass->class_id = $request->class_id;
                    $AssignClass->subject_id = $subject_id;
                    $AssignClass->status = $request->status;
                    $AssignClass->created_by = Auth::user()->id;
                    $AssignClass->save();
                }
            }
            return redirect(url('admin/assign_subject/list'))->with('success', 'Subject Assign to Class Successfully');
        } else {
            return redirect()->back()->with('error', 'Due to Some error Plz try again');
        }
    }
    public function edit($id)
    {
        $getRecord = ClassSubjectModel::getSingle($id);
        if (!empty($getRecord)) {
            $data['getRecord'] = $getRecord;
            $data['getAssignSubjectId'] = ClassSubjectModel::getAssignSubjectId($getRecord->class_id);
            $data['getClass'] = ClassModel::getClass();
            $data['getSubject'] = SubjectModel::getSubject();
            $data['header_title'] = 'Edit Assign Subject ';
            return view('admin.assign_subject.edit', $data);
        } else {
            abort(404);
        }
    }
    public function update($id, Request $request)
    {
        ClassSubjectModel::deleteSubject($request->class_id);
        if (!empty($request->subject_id)) {
            foreach ($request->subject_id as  $subject_id) {
                $getAlreadyFirst = ClassSubjectModel::getAlreadyFirst($request->class_id, $subject_id);
                if (!empty($getAlreadyFirst)) {
                    $getAlreadyFirst->status = $request->status;
                    $getAlreadyFirst->save();
                } else {

                    $AssignClass = new ClassSubjectModel;
                    $AssignClass->class_id = $request->class_id;
                    $AssignClass->subject_id = $subject_id;
                    $AssignClass->status = $request->status;
                    $AssignClass->created_by = Auth::user()->id;
                    $AssignClass->save();
                }
            }
        }
        return redirect(url('admin/assign_subject/list'))->with('success', 'Subject Assign to Class Successfully');
    }
    public function delete($id)
    {
        $delete = ClassSubjectModel::getSingle($id);
        $delete->is_deleted = 1;
        $delete->save();
        return redirect()->back()->with('success', 'Record deleted Successfully');
    }
    public function edit_single($id)
    {
        $getRecord = ClassSubjectModel::getSingle($id);
        if (!empty($getRecord)) {
            $data['getRecord'] = $getRecord;
            $data['getClass'] = ClassModel::getClass();
            $data['getSubject'] = SubjectModel::getSubject();
            $data['header_title'] = 'Edit Assign Subject ';
            return view('admin.assign_subject.edit_single', $data);
        } else {
            abort(404);
        }
    }
    function update_single($id, Request $request)
    {

        $getAlreadyFirst = ClassSubjectModel::getAlreadyFirst($request->class_id, $request->subject_id);
        if (!empty($getAlreadyFirst)) {
            $getAlreadyFirst->status = $request->status;
            $getAlreadyFirst->save();
            return redirect(url('admin/assign_subject/list'))->with('success', 'Status Updated Successfully');
        } else {

            $AssignClass = ClassSubjectModel::getSingle($id);
            $AssignClass->class_id = $request->class_id;
            $AssignClass->subject_id = $request->subject_id;
            $AssignClass->status = $request->status;
            $AssignClass->save();
            return redirect(url('admin/assign_subject/list'))->with('success', 'Subject Assign to Class Successfully');
        }
    }
}
