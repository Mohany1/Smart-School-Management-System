<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClassController extends Controller
{
    public function list()
    {
        $data['getRecord'] = ClassModel::getRecord();
        $data['header_title'] = 'Class List';
        return view('admin.class.list', $data);
    }
    public function add()
    {
        $data['header_title'] = 'Add Class';
        return view('admin.class.add', $data);
    }
    public function insert(Request $request)
    {
        $class = new ClassModel;
        $class->name = $request->name;
        $class->amount = $request->amount;
        $class->status = $request->status;
        $class->created_by = Auth::user()->id;
        $class->save();
        return redirect()->route('class_list')->with('success', 'Class Created Successfully');
    }
    public function edit($id)
    {
        $data['getRecord'] = ClassModel::getSingle($id);
        if (!empty($data['getRecord'])) {
            $data['header_title'] = 'Edit Class';
            return view('admin.class.edit', $data);
        } else {
            abort(404);
        }
    }
    public function update($id, Request $request)
    {
        $Class = ClassModel::getSingle($id);
        $Class->name = $request->name;
        $Class->amount = $request->amount;
        $Class->status = $request->status;

        $Class->save();
        return redirect('admin/class/list')->with('success', 'Class Uppdated successfully');
    }
    public function delete($id)
    {
        $Class = ClassModel::getSingle($id);
        $Class->is_deleted = 1;
        $Class->save();
        return redirect('admin/class/list')->with('success', 'Class deleted successfully');
    }
}
