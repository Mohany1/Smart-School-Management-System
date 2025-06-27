<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeworkSubmitModel extends Model
{
    use HasFactory;
    protected $table = 'homework_submit';

    static function getRecordStudent($student_id)
    {
        return self::select('homework_submit.*', 'class.name as class_name', 'subjects.name as subject_name')
            ->join('homework', 'homework.id', '=', 'homework_submit.homework_id')
            ->join('class', 'class.id', '=', 'homework.class_id')
            ->join('subjects', 'subjects.id', '=', 'homework.subject_id')
            ->where('homework_submit.student_id', '=', $student_id)
            ->orderBy('homework_submit.id', 'desc')
            ->paginate(20);
    }



    static function getRecordStudentCount($student_id)
    {
        return self::select('homework_submit.id')
            ->join('homework', 'homework.id', '=', 'homework_submit.homework_id')
            ->join('class', 'class.id', '=', 'homework.class_id')
            ->join('subjects', 'subjects.id', '=', 'homework.subject_id')
            ->where('homework_submit.student_id', '=', $student_id)
            ->count();
    }

    static function getRecordStudentParentCount($student_ids)
    {
        return self::select('homework_submit.id')
            ->join('homework', 'homework.id', '=', 'homework_submit.homework_id')
            ->join('class', 'class.id', '=', 'homework.class_id')
            ->join('subjects', 'subjects.id', '=', 'homework.subject_id')
            ->whereIn('homework_submit.student_id', $student_ids)
            ->count();
    }

    function getDocument()
    {
        if (!empty($this->document_file) && file_exists("uploade/homework/" . $this->document_file)) {
            return url("uploade/homework/" . $this->document_file);
        } else {
            return "";
        }
    }
    public function getHomework()
    {
        return $this->belongsTo(HomeworkModel::class, 'homework_id');
    }

    static function getRecord($homework_id)
    {
        return self::select('homework_submit.*', 'users.name as first_name', 'users.last_name as last_name')
            ->join('users', 'users.id', '=', 'homework_submit.student_id')
            ->where('homework_submit.homework_id', '=', $homework_id)
            ->orderBy('homework_submit.id', 'desc')
            ->paginate(20);
    }

    public function getStudent()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    static function getHomeworkReport()
    {
        return self::select(
            'homework_submit.*',
            'class.name as class_name',
            'subjects.name as subject_name',
            'users.name as first_name',
            'users.last_name as last_name'
        )
            ->join('users', 'users.id', '=', 'homework_submit.student_id')
            ->join('homework', 'homework.id', '=', 'homework_submit.homework_id')
            ->join('class', 'class.id', '=', 'homework.class_id')
            ->join('subjects', 'subjects.id', '=', 'homework.subject_id')
            ->orderBy('homework_submit.id', 'desc')
            ->paginate(20);
    }
}
