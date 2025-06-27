<?php

namespace App\Http\Controllers;

use App\Models\SettingModel;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function MyAccount()
    {
        $data['getRecord'] = User::getSingle(Auth::user()->id);
        $data['header_title'] = "My Account";
        if (Auth::user()->user_type == 2) {
            return view('teacher.my_account', $data);
        } elseif (Auth::user()->user_type == 3) {
            return view('student.my_account', $data);
        } elseif (Auth::user()->user_type == 4) {
            return view('parent.my_account', $data);
        } else {
            return view('admin.my_account', $data);
        }
    }
    public function UpdateMyAccountTeacher(Request $request)
    {
        $id = Auth::user()->id;

        $teacher = User::getSingle($id);

        if (!empty($request->date_of_birth)) {
            $teacher->date_of_birth = trim($request->date_of_birth);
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
        $teacher->work_experience = trim($request->work_experience);
        $teacher->qualification = trim($request->qualification);
        $teacher->gender = trim($request->gender);
        $teacher->mobile_number = trim($request->mobile_number);
        $teacher->material_status = trim($request->material_status);
        $teacher->email = $request->email;

        $teacher->save();


        return redirect()->back()->with('success', 'Account Updated successfully');
    }
    public function UpdateMyAccountStudent(Request $request)
    {
        $id = Auth::user()->id;
        $student = User::getSingle($id);
        $student->name = trim($request->name);
        $student->last_name = trim($request->last_name);
        $student->gender = trim($request->gender);
        if (!empty($request->date_of_birth)) {
            $student->date_of_birth = trim($request->date_of_birth);
        }
        if (!empty($request->file('profile_pic'))) {
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = Str::random(20);
            $fileName = strtolower($randomStr) . "." . $ext;
            $file->move('uploade/profile/', $fileName);
            $student->profile_pic = $fileName;
        }
        $student->caste = trim($request->caste);
        $student->religion = trim($request->religion);
        $student->mobile_number = trim($request->mobile_number);

        $student->blood_group = trim($request->blood_group);
        $student->height = trim($request->height);
        $student->weight = trim($request->weight);
        $student->email = $request->email;



        $student->save();
        return redirect()->back()->with('success', 'Account Updated successfully');
    }
    public function UpdateMyAccountParent(Request $request)
    {
        $id = Auth::user()->id;

        $student = User::getSingle($id);
        $student->name = trim($request->name);
        $student->last_name = trim($request->last_name);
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


        $student->email = $request->email;



        $student->save();
        return redirect()->back()->with('success', 'Account Updated successfully');
    }
    public function UpdateMyAccountAdmin(Request $request)
    {
        $id = Auth::user()->id;
        $user = User::getSingle($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();
        return redirect()->back()->with('success', 'Admin Uppdated successfully');
    }

    public function change_password()
    {
        $data['header_title'] = "Change Password";
        return view('profile.change_password', $data);
    }
    public function update_change_password(Request $request)
    {
        $user = User::getSingle(Auth::user()->id);
        if (Hash::check($request->old_password, $user->password)) {
            $user->password = hash::make($request->new_password);
            $user->save();
            return redirect()->back()->with('success', 'Password updated Successfully');
        } else {
            return redirect()->back()->with('error', 'Old Password is not correct');
        }
    }

    public function Setting()
    {
        $data['getRecord'] = SettingModel::getSingle();
        $data['header_title'] = "Setting";
        return view('admin.setting', $data);
    }

    public function UpdateSetting(Request $request)
    {
        $setting = SettingModel::getSingle();
        $setting->paypal_email = trim($request->paypal_email);
        $setting->stripe_key = trim($request->stripe_key);
        $setting->stripe_secret = trim($request->stripe_secret);
        $setting->save();
        return redirect()->back()->with('success', 'Setting Uppdated successfully');
    }
}
