<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeworkModel extends Model
{
    use HasFactory;
    protected $table = 'homework';

    static function getRecord()
    {
        $return =  self::select('homework.*', 'class.name as class_name', 'subjects.name as subject_name', 'users.name as created_by_name')
            ->join('users', 'users.id', '=', 'homework.created_by')
            ->join('class', 'class.id', '=', 'homework.class_id')
            ->join('subjects', 'subjects.id', '=', 'homework.subject_id')
            ->where('homework.is_delete', '=', 0)
            ->orderBy("homework.id", 'desc')
            ->paginate(20);
        return $return;
    }
    function getDocument()
    {
        if (!empty($this->document_file) && file_exists("uploade/homework/" . $this->document_file)) {
            return url("uploade/homework/" . $this->document_file);
        } else {
            return "";
        }
    }
    static function getSingle($id)
    {
        return self::find($id);
    }

    static function getRecordTeacher($class_ids)
    {

        $return =  self::select('homework.*', 'class.name as class_name', 'subjects.name as subject_name', 'users.name as created_by_name')
            ->join('users', 'users.id', '=', 'homework.created_by')
            ->join('class', 'class.id', '=', 'homework.class_id')
            ->join('subjects', 'subjects.id', '=', 'homework.subject_id')
            ->whereIn('homework.class_id', $class_ids)
            ->where('homework.is_delete', '=', 0)
            ->orderBy("homework.id", 'desc')
            ->paginate(20);
        return $return;
    }

    static function getRecordStudent($class_id, $student_id)
    {

        $return =  self::select('homework.*', 'class.name as class_name', 'subjects.name as subject_name', 'users.name as created_by_name')
            ->join('users', 'users.id', '=', 'homework.created_by')
            ->join('class', 'class.id', '=', 'homework.class_id')
            ->join('subjects', 'subjects.id', '=', 'homework.subject_id')
            ->where('homework.class_id', '=', $class_id)
            ->where('homework.is_delete', '=', 0)
            ->orderBy("homework.id", 'desc')
            //select all columns which are not in another table laravel
            ->whereNotIn('homework.id', function ($query) use ($student_id) {
                $query->select('homework_submit.homework_id')
                    ->from('homework_submit')
                    ->where('homework_submit.student_id', '=', $student_id);
            })
            ->paginate(20);
        return $return;
    }

    static function getRecordStudentCount($class_id, $student_id)
    {

        $return =  self::select('homework.id')
            ->join('users', 'users.id', '=', 'homework.created_by')
            ->join('class', 'class.id', '=', 'homework.class_id')
            ->join('subjects', 'subjects.id', '=', 'homework.subject_id')
            ->where('homework.class_id', '=', $class_id)
            ->where('homework.is_delete', '=', 0)
            //select all columns which are not in another table laravel
            ->whereNotIn('homework.id', function ($query) use ($student_id) {
                $query->select('homework_submit.homework_id')
                    ->from('homework_submit')
                    ->where('homework_submit.student_id', '=', $student_id);
            })
            ->count();
        return $return;
    }
}
