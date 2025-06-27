<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function list()
    {
        $data['getRecord'] = User::getTeacher();

        $data['header_title'] = 'Teacher List';
        return view('admin.teacher.list', $data);
    }
    public function add()
    {
        $data['header_title'] = 'Add New Teacher';
        return view('admin.teacher.add', $data);
    }
    public function insert(Request $request)
    {

        $teacher = new User;

        if (!empty($request->date_of_birth)) {
            $teacher->date_of_birth = trim($request->date_of_birth);
        }

        if (!empty($request->date_of_joining)) {
            $teacher->date_of_joining = trim($request->date_of_joining);
        }
        if (!empty($request->file('profile_pic'))) {
            if (!empty($teacher->getProfile())) {
                unlink('uploade/profile/' . $teacher->profile_pic);
            }
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = Str::random(20);
            $fileName = strtolower($randomStr) . "." . $ext;
            $file->move('uploade/profile/', $fileName);
            $teacher->profile_pic = $fileName;
        }

        $teacher->name = trim($request->name);
        $teacher->last_name = trim($request->last_name);
        $teacher->adress = trim($request->adress);
        $teacher->permanent_address = trim($request->permanent_address);
        $teacher->note = trim($request->note);
        $teacher->work_experience = trim($request->work_experience);
        $teacher->qualification = trim($request->qualification);
        $teacher->gender = trim($request->gender);
        $teacher->mobile_number = trim($request->mobile_number);
        $teacher->status = trim($request->status);
        $teacher->material_status = trim($request->material_status);
        $teacher->email = $request->email;
        $teacher->password = Hash::make($request->password);
        $teacher->user_type = 2;
        $teacher->save();


        return redirect('admin/teacher/list')->with('success', 'Teacher created successfully');
    }
    public function edit($id)
    {
        $data['getRecord'] = User::getSingle($id);
        if (!empty($data['getRecord'])) {
            $data['header_title'] = 'Edit Teacher';
            return view('admin.teacher.edit', $data);
        }
        abort(404);
    }
    public function update($id, Request $request)
    {

        $teacher = User::getSingle($id);

        if (!empty($request->date_of_birth)) {
            $teacher->date_of_birth = trim($request->date_of_birth);
        }

        if (!empty($request->date_of_joining)) {
            $teacher->date_of_joining = trim($request->date_of_joining);
        }
        if (!empty($request->file('profile_pic'))) {
            if (!empty($teacher->getProfile())) {
                unlink('uploade/profile/' . $teacher->profile_pic);
            }
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = Str::random(20);
            $fileName = strtolower($randomStr) . "." . $ext;
            $file->move('uploade/profile/', $fileName);
            $teacher->profile_pic = $fileName;
        }

        $teacher->name = trim($request->name);
        $teacher->last_name = trim($request->last_name);
        $teacher->adress = trim($request->adress);
        $teacher->permanent_address = trim($request->permanent_address);
        $teacher->note = trim($request->note);
        $teacher->work_experience = trim($request->work_experience);
        $teacher->qualification = trim($request->qualification);
        $teacher->gender = trim($request->gender);
        $teacher->mobile_number = trim($request->mobile_number);
        $teacher->status = trim($request->status);
        $teacher->material_status = trim($request->material_status);
        $teacher->email = $request->email;
        if (!empty($request->password)) {
            $teacher->password = Hash::make($request->password);
        }
        $teacher->save();


        return redirect('admin/teacher/list')->with('success', 'Teacher Updated successfully');
    }
    public function delete($id)
    {
        $getRecord = User::getSingle($id);
        if ($getRecord) {
            $getRecord->is_deleted = 1;
            $getRecord->save();
            return redirect()->back()->with('success', 'Teacher deleted successfully');
        } else {
            abort(404);
        }
    }
}
