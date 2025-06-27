<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAddFessModel extends Model
{
    use HasFactory;
    protected $table = 'student_add_fess';
    static public function getSingle($id)
    {
        return self::find($id);
    }

    static function getFess($student_id)
    {
        return self::select("student_add_fess.*", 'class.name as class_name', 'users.name as created_by_name')
            ->join('class', 'class.id', '=', 'student_add_fess.class_id')
            ->join('users', 'users.id', '=', 'student_add_fess.created_by')
            ->where('student_add_fess.student_id', '=', $student_id)
            ->where('student_add_fess.is_payment', '=', 1)
            ->get();
    }

    static function getPaidAmount($student_id, $class_id)
    {
        return self::where('student_add_fess.class_id', '=', $class_id)
            ->where('student_add_fess.student_id', '=', $student_id)
            ->where('student_add_fess.is_payment', '=', 1)
            ->sum('student_add_fess.paid_amount');
    }

    static function getTotalTodayFess()
    {
        return self::where('student_add_fess.is_payment', '=', 1)
            ->whereDate('student_add_fess.created_at', '=', date('Y-m-d'))
            ->sum('student_add_fess.paid_amount');
    }

    static function getTotalFess()
    {
        return self::where('student_add_fess.is_payment', '=', 1)
            ->sum('student_add_fess.paid_amount');
    }

    static function TotalPaidAmountStudent($student_id)
    {
        return self::where('student_add_fess.is_payment', '=', 1)
            ->where('student_add_fess.student_id', '=', $student_id)
            ->sum('student_add_fess.paid_amount');
    }


    static function TotalPaidAmountStudentParent($student_ids)
    {
        return self::where('student_add_fess.is_payment', '=', 1)
            ->whereIn('student_add_fess.student_id', $student_ids)
            ->sum('student_add_fess.paid_amount');
    }

    static function getRecord()
    {
        return self::select("student_add_fess.*", 'class.name as class_name', 'users.name as created_by_name', 'student.name as student_first_name', 'student.last_name as student_last_name')
            ->join('class', 'class.id', '=', 'student_add_fess.class_id')
            ->join('users', 'users.id', '=', 'student_add_fess.created_by')
            ->join('users as student', 'student.id', '=', 'student_add_fess.student_id')
            ->where('student_add_fess.is_payment', '=', 1)
            ->orderBy('student_add_fess.id', 'desc')
            ->paginate(20);
    }
}
