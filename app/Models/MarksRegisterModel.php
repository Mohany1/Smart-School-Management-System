<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarksRegisterModel extends Model
{
    use HasFactory;
    protected $table = 'marks_rigester';
    static function CheckAlreadyMark($student_id, $class_id, $exam_id, $subject_id)
    {
        return self::where('student_id', '=', $student_id)
            ->where('class_id', '=', $class_id)
            ->where('exam_id', '=', $exam_id)
            ->where('subject_id', '=', $subject_id)
            ->first();
    }
    static function getExam($student_id)
    {
        return self::select('marks_rigester.*', 'exam.name as exam_name')
            ->join('exam', 'exam.id', '=', 'marks_rigester.exam_id')
            ->where('marks_rigester.student_id', '=', $student_id)
            ->groupBy('marks_rigester.exam_id')
            ->get();
    }

    static function getExamSubject($exam_id, $student_id)
    {
        return self::select('marks_rigester.*', 'exam.name as exam_name', 'subjects.name as subject_name')
            ->join('exam', 'exam.id', '=', 'marks_rigester.exam_id')
            ->join('subjects', 'subjects.id', '=', 'marks_rigester.subject_id')
            ->where('marks_rigester.student_id', '=', $student_id)
            ->where('marks_rigester.exam_id', '=', $exam_id)
            ->get();
    }
}
