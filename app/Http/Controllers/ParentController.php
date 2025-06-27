<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ParentController extends Controller
{
    public function list()
    {
        $data['getRecord'] = User::getParent();
        $data['header_title'] = 'Parent List';
        return view('admin.parent.list', $data);
    }
    public function add()
    {
        $data['header_title'] = 'Add New Parent';
        return view('admin.parent.add', $data);
    }
    public function insert(Request $request)
    {

        $student = new User;
        $student->name = trim($request->name);
        $student->last_name = trim($request->last_name);
        $student->admission_number = trim($request->admission_number);
        $student->roll_number = trim($request->roll_number);
        $student->occupation = trim($request->occupation);
        $student->adress = $request->adress;
        $student->gender = trim($request->gender);

        if (!empty($request->file('profile_pic'))) {
            if (!empty($student->getProfile())) {
                unlink('uploade/profile/' . $student->profile_pic);
            }
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = Str::random(20);
            $fileName = strtolower($randomStr) . "." . $ext;
            $file->move('uploade/profile/', $fileName);
            $student->profile_pic = $fileName;
        }
        $student->mobile_number = trim($request->mobile_number);


        $student->status = trim($request->status);
        $student->email = $request->email;
        $student->password = Hash::make($request->password);
        $student->user_type = 4;

        $student->save();
        return redirect('admin/parent/list')->with('success', 'Parent created successfully');
    }
    public function edit($id)
    {
        $data['getRecord'] = User::getSingle($id);
        if (!empty($data['getRecord'])) {
            $data['header_title'] = 'Edit Parent';
            return view('admin.parent.edit', $data);
        }
        abort(404);
    }
    public function update($id, Request $request)
    {

        $student = User::getSingle($id);
        $student->name = trim($request->name);
        $student->last_name = trim($request->last_name);
        $student->admission_number = trim($request->admission_number);
        $student->roll_number = trim($request->roll_number);
        $student->occupation = trim($request->occupation);
        $student->adress = $request->adress;
        $student->gender = trim($request->gender);

        if (!empty($request->file('profile_pic'))) {
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = Str::random(20);
            $fileName = strtolower($randomStr) . "." . $ext;
            $file->move('uploade/profile/', $fileName);
            $student->profile_pic = $fileName;
        }

        $student->mobile_number = trim($request->mobile_number);


        $student->status = trim($request->status);
        $student->email = $request->email;
        if (!empty($request->password)) {
            $student->password = Hash::make($request->password);
        }


        $student->save();
        return redirect('admin/parent/list')->with('success', 'Parent Updated successfully');
    }
    public function delete($id)
    {
        $getRecord = User::getSingle($id);
        if ($getRecord) {
            $getRecord->is_deleted = 1;
            $getRecord->save();
            return redirect()->back()->with('success', 'Parent deleted successfully');
        } else {
            abort(404);
        }
    }
    public function myStudent($id)
    {
        $data['getParent'] = User::getSingle($id);
        $data['parent_id'] = $id;
        $data['getSearchStudent'] = User::getSearchStudent();
        $data['getRecord'] = User::getMyStudent($id);
        $data['header_title'] = 'Parent Student List';
        return view('admin.parent.my_student', $data);
    }
    public function AssignStudentParent($student_id, $parent_id)
    {
        $student = User::getSingle($student_id);
        $student->parent_id = $parent_id;
        $student->save();
        return redirect()->back()->with('success', 'Student Assign successfully');
    }
    public function AssignStudentParentDelete($student_id)
    {
        $student = User::getSingle($student_id);
        $student->parent_id = null;
        $student->save();
        return redirect()->back()->with('success', 'Student Assign deleted successfully');
    }
    // Parent Side
    public function myStudentParent()
    {
        $id = Auth::user()->id;
        $data['getRecord'] = User::getMyStudent($id);
        $data['header_title'] = 'My Student';
        return view('parent.my_student', $data);
    }
}
