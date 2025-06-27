<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;


class AssignClassTeacherModel extends Model
{
    use HasFactory;
    protected $table = "assign_class_teacher";

    static function getAlreadyFirst($class_id, $teacher_id)
    {
        return self::where('class_id', '=', $class_id)
            ->where('teacher_id', '=', $teacher_id)
            ->first();
    }
    static public function getRecord()
    {
        $return = self::select('assign_class_teacher.*', "class.name as class_name", "teacher.name as teacher_name", "users.name as created_by_name")
            ->join("users as teacher", "teacher.id", "=", "assign_class_teacher.teacher_id")
            ->join("class", "class.id", "=", "assign_class_teacher.class_id")
            ->join("users", "users.id", "=", "assign_class_teacher.created_by")
            ->where('assign_class_teacher.is_deleted', "=", 0);
        if (!empty(Request::get('class_name'))) {
            $return = $return->where('class.name', 'like', '%' . Request::get('class_name') . '%');
        }
        if (!empty(Request::get('teacher_name'))) {
            $return = $return->where('teacher.name', 'like', '%' . Request::get('teacher_name') . '%');
        }
        if (!empty(Request::get('date'))) {
            $return = $return->where('class_subject.created_at', 'like', '%' . Request::get('date') . '%');
        }
        $return = $return->orderBy("assign_class_teacher.id", "desc")
            ->paginate(100);
        return $return;
    }
    static function getSingle($id)
    {
        return self::find($id);
    }
    static function getAssignTeacherId($class_id)
    {
        return self::where('class_id', '=', $class_id)
            ->where('is_deleted', "=", 0)
            ->get();
    }
    static function deleteTeacher($class_id)
    {
        return self::where('class_id', '=', $class_id)->delete();
    }
    static public function getMyClassSubject($teacher_id)
    {
        return self::select(
            'assign_class_teacher.*',
            "class.name as class_name",
            "subjects.name as subject_name",
            "subjects.type as subject_type",
            "class.id as class_id",
            "subjects.id as subject_id",
        )
            ->join("class", "class.id", "=", "assign_class_teacher.class_id")
            ->join("class_subject", "class_subject.class_id", "=", "class.id")
            ->join("subjects", "subjects.id", "=", "class_subject.subject_id")
            ->where('assign_class_teacher.is_deleted', "=", 0)
            ->where('assign_class_teacher.status', "=", 0)
            ->where('class_subject.status', "=", 0)
            ->where('class_subject.is_deleted', "=", 0)
            ->where('subjects.is_deleted', "=", 0)
            ->where('subjects.status', "=", 0)
            ->where('assign_class_teacher.teacher_id', "=", $teacher_id)
            ->get();
    }

    static public function getMyClassSubjectCount($teacher_id)
    {
        return self::select(
            'assign_class_teacher.id',

        )
            ->join("class", "class.id", "=", "assign_class_teacher.class_id")
            ->join("class_subject", "class_subject.class_id", "=", "class.id")
            ->join("subjects", "subjects.id", "=", "class_subject.subject_id")
            ->where('assign_class_teacher.is_deleted', "=", 0)
            ->where('assign_class_teacher.status', "=", 0)
            ->where('class_subject.status', "=", 0)
            ->where('class_subject.is_deleted', "=", 0)
            ->where('subjects.is_deleted', "=", 0)
            ->where('subjects.status', "=", 0)
            ->where('assign_class_teacher.teacher_id', "=", $teacher_id)
            ->count();
    }

    static public function getMyClassSubjectGroup($teacher_id)
    {
        return self::select(
            'assign_class_teacher.*',
            "class.name as class_name",
            "class.id as class_id",
        )
            ->join("class", "class.id", "=", "assign_class_teacher.class_id")
            ->where('assign_class_teacher.is_deleted', "=", 0)
            ->where('assign_class_teacher.status', "=", 0)
            ->where('assign_class_teacher.teacher_id', "=", $teacher_id)
            ->groupBy('assign_class_teacher.class_id')
            ->get();
    }

    static public function getMyClassSubjectGroupCount($teacher_id)
    {
        return self::select(
            'assign_class_teacher.id',
        )
            ->join("class", "class.id", "=", "assign_class_teacher.class_id")
            ->where('assign_class_teacher.is_deleted', "=", 0)
            ->where('assign_class_teacher.status', "=", 0)
            ->where('assign_class_teacher.teacher_id', "=", $teacher_id)
            ->count();
    }
}
