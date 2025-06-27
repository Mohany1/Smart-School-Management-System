<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    static public function getSingle($id)
    {
        return self::find($id);
    }

    static public function getSingleClass($id)
    {
        return self::select("users.*", 'class.amount', "class.name as class_name")
            ->join('class', 'class.id', '=', 'users.class_id')
            ->where('users.id', '=', $id)
            ->first();
    }

    static public function getAdmin()
    {
        $return = self::select('users.*')
            ->where('user_type', "=", 1)
            ->where('is_deleted', "=", 0);
        if (!empty(Request::get('email'))) {
            $return = $return->where('email', 'like', '%' . Request::get('email') . '%');
        }
        if (!empty(Request::get('name'))) {
            $return = $return->where('name', 'like', '%' . Request::get('name') . '%');
        }
        if (!empty(Request::get('date'))) {
            $return = $return->where('created_at', 'like', '%' . Request::get('date') . '%');
        }
        $return = $return->orderBy('id', 'desc')->paginate(10);
        return $return;
    }
    static public function getParent()
    {
        $return = self::select('users.*')
            ->where('user_type', "=", 4)
            ->where('is_deleted', "=", 0);
        if (!empty(Request::get('email'))) {
            $return = $return->where('email', 'like', '%' . Request::get('email') . '%');
        }
        if (!empty(Request::get('name'))) {
            $return = $return->where('name', 'like', '%' . Request::get('name') . '%');
        }
        if (!empty(Request::get('date'))) {
            $return = $return->where('created_at', 'like', '%' . Request::get('date') . '%');
        }

        $return = $return->orderBy('id', 'desc')->paginate(10);
        return $return;
    }
    static public function getSingleEmail($email)
    {
        return User::where('email', '=', $email)->first();
    }


    static function getCollectFessStudent()
    {
        $return = self::select(
            'users.*',
            "class.name as class_name",
            'class.amount'
        )

            ->join('class', 'class.id', '=', 'users.class_id')
            ->where('users.user_type', "=", 3)
            ->where('users.is_deleted', "=", 0);
        if (!empty(Request::get('class_id'))) {
            $return = $return->where('users.class_id', '=',  Request::get('class_id'));
        }

        if (!empty(Request::get('student_id'))) {
            $return = $return->where('users.id', '=',  Request::get('student_id'));
        }

        if (!empty(Request::get('first_name'))) {
            $return = $return->where('users.name', 'like', '%' . Request::get('first_name') . '%');
        }

        if (!empty(Request::get('last_name'))) {
            $return = $return->where('users.last_name', 'like', '%' . Request::get('last_name') . '%');
        }

        $return = $return->orderBy('users.name', 'asc')
            ->paginate(10);
        return $return;
    }
    static function getStudent()
    {
        $return = self::select('users.*', "class.name as class_name", "parent.name as parent_name", "parent.last_name as parent_last_name")
            ->join('class', 'class.id', '=', 'users.class_id', 'left')
            ->join("users as parent", "parent.id", "=", "users.parent_id", 'left')

            ->where('users.user_type', "=", 3)
            ->where('users.is_deleted', "=", 0);
        if (!empty(Request::get('email'))) {
            $return = $return->where('users.email', 'like', '%' . Request::get('email') . '%');
        }
        if (!empty(Request::get('name'))) {
            $return = $return->where('users.name', 'like', '%' . Request::get('name') . '%');
        }
        if (!empty(Request::get('date'))) {
            $return = $return->where('created_at', 'like', '%' . Request::get('date') . '%');
        }
        $return = $return->orderBy('users.id', 'desc')->paginate(10);
        return $return;
    }
    static function getTeacher()
    {
        $return = self::select('users.*', "class.name as class_name", "parent.name as parent_name", "parent.last_name as parent_last_name")
            ->join('class', 'class.id', '=', 'users.class_id', 'left')
            ->join("users as parent", "parent.id", "=", "users.parent_id", 'left')

            ->where('users.user_type', "=", 2)
            ->where('users.is_deleted', "=", 0);
        if (!empty(Request::get('email'))) {
            $return = $return->where('users.email', 'like', '%' . Request::get('email') . '%');
        }
        if (!empty(Request::get('material_status'))) {
            $return = $return->where('users.material_status', 'like', '%' . Request::get('material_status') . '%');
        }
        if (!empty(Request::get('adress'))) {
            $return = $return->where('users.adress', 'like', '%' . Request::get('adress') . '%');
        }
        if (!empty(Request::get('name'))) {
            $return = $return->where('users.name', 'like', '%' . Request::get('name') . '%');
        }
        if (!empty(Request::get('date'))) {
            $return = $return->where('created_at', 'like', '%' . Request::get('date') . '%');
        }
        $return = $return->orderBy('users.id', 'desc')->paginate(10);
        return $return;
    }

    static public function getTeacherClass()
    {
        return self::select('users.*')
            ->where('users.user_type', "=", 2)
            ->where('users.is_deleted', "=", 0)
            ->orderBy('users.id', 'desc')
            ->get();
    }
    static public function getSearchStudent()
    {
        if (!empty(Request::get('id')) || !empty(Request::get('name')) || !empty(Request::get('last_name')) || !empty(Request::get('email'))) {
            $return = self::select('users.*', "class.name as class_name", "parent.name as parent_name")
                ->join("users as parent", "parent.id", "=", "users.parent_id", 'left')
                ->join('class', 'class.id', '=', 'users.class_id', 'left')
                ->where('users.user_type', "=", 3)
                ->where('users.is_deleted', "=", 0);

            if (!empty(Request::get('id'))) {
                $return = $return->where('users.id', '=',  Request::get('id'));
            }

            if (!empty(Request::get('email'))) {
                $return = $return->where('users.email', 'like', '%' . Request::get('email') . '%');
            }
            if (!empty(Request::get('name'))) {
                $return = $return->where('users.name', 'like', '%' . Request::get('name') . '%');
            }
            if (!empty(Request::get('last_name'))) {
                $return = $return->where('users.last_name', 'like', '%' . Request::get('last_name') . '%');
            }

            $return = $return->orderBy('users.id', 'desc')
                ->limit(10)
                ->get();
            return $return;
        }
    }
    static function getMyStudent($parent_id)
    {
        $return = self::select('users.*', "class.name as class_name", "parent.name as parent_name")
            ->join("users as parent", "parent.id", "=", "users.parent_id", 'left')
            ->join('class', 'class.id', '=', 'users.class_id', 'left')
            ->where('users.user_type', "=", 3)
            ->where('users.is_deleted', "=", 0)
            ->where('users.parent_id', "=", $parent_id)

            ->orderBy('users.id', 'desc')
            ->get();
        return $return;
    }

    static function getMyStudentCount($parent_id)
    {
        $return = self::select('users.id')
            ->join("users as parent", "parent.id", "=", "users.parent_id", 'left')
            ->join('class', 'class.id', '=', 'users.class_id', 'left')
            ->where('users.user_type', "=", 3)
            ->where('users.is_deleted', "=", 0)
            ->where('users.parent_id', "=", $parent_id)
            ->count();
        return $return;
    }

    static function getMyStudentIds($parent_id)
    {
        $return = self::select('users.id')
            ->join("users as parent", "parent.id", "=", "users.parent_id", 'left')
            ->join('class', 'class.id', '=', 'users.class_id', 'left')
            ->where('users.user_type', "=", 3)
            ->where('users.is_deleted', "=", 0)
            ->where('users.parent_id', "=", $parent_id)
            ->orderBy('users.id', 'desc')
            ->get();

        $student_ids = [];
        foreach ($student_ids as $value) {
            $student_ids[] = $value->id;
        }
        return $student_ids;
    }

    public function getProfile()
    {
        if (!empty($this->profile_pic) && file_exists('uploade/profile/' . $this->profile_pic)) {
            return url('uploade/profile/' . $this->profile_pic);
        } else {
            return "";
        }
    }
    static public function getTeacherStudent($teacher_id)
    {
        return self::select('users.*', "class.name as class_name")
            ->join('class', 'class.id', '=', 'users.class_id')
            ->join('assign_class_teacher', 'assign_class_teacher.class_id', '=', 'class.id')
            ->where('assign_class_teacher.teacher_id', "=", $teacher_id)
            ->where('users.user_type', "=", 3)
            ->where('users.is_deleted', "=", 0)
            ->where('assign_class_teacher.is_deleted', "=", 0)
            ->where('assign_class_teacher.status', "=", 0)
            ->orderBy('users.id', 'desc')
            ->groupBy('users.id')
            ->paginate(10);
    }

    static public function getTeacherStudentCount($teacher_id)
    {
        return self::select('users.id')
            ->join('class', 'class.id', '=', 'users.class_id')
            ->join('assign_class_teacher', 'assign_class_teacher.class_id', '=', 'class.id')
            ->where('assign_class_teacher.teacher_id', "=", $teacher_id)
            ->where('users.user_type', "=", 3)
            ->where('users.is_deleted', "=", 0)
            ->where('assign_class_teacher.is_deleted', "=", 0)
            ->where('assign_class_teacher.status', "=", 0)
            ->orderBy('users.id', 'desc')
            ->count();
    }

    static function getStudentClass($class_id)
    {
        return  self::select('users.id', 'users.name', 'users.last_name')
            ->where('users.user_type', "=", 3)
            ->where('users.is_deleted', "=", 0)
            ->where('users.class_id', "=", $class_id)

            ->orderBy('users.id', 'desc')
            ->get();
    }

    static function getAttendance($student_id, $class_id, $attendance_date)
    {
        return StudentAttendanceModel::CheckAlreadyAttendance($student_id, $class_id, $attendance_date);
    }
    static function getPaidAmount($student_id, $class_id)
    {
        return StudentAddFessModel::getPaidAmount($student_id, $class_id);
    }

    static function getTotalUser($userType)
    {
        return self::select('users.id')
            ->where('user_type', "=", $userType)
            ->where('is_deleted', "=", 0)
            ->orderBy('id', 'desc')
            ->count();
    }
}
