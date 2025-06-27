<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ExamModel extends Model
{
    use HasFactory;
    protected $table = 'exam';

    static public function getRecord(Request $request)
    {
        $query = self::select('exam.*', 'users.name as created_name')
            ->join('users', 'users.id', '=', 'exam.created_by');

        if ($request->filled('name')) {
            $query->where('exam.name', 'like', '%' . $request->input('name') . '%');
        }
        if ($request->filled('date')) {
            $query->whereDate('exam.created_at', 'like', '%' . $request->input('date') . '%');
        }

        return $query->where('exam.is_deleted', '=', 0)
            ->orderBy('exam.id', 'desc')
            ->paginate(50);
    }

    static public function getSingle($id)
    {
        return self::findOrFail($id);
    }

    static public function getExam()
    {
        return self::select('exam.*')
            ->join('users', 'users.id', '=', 'exam.created_by')
            ->where('exam.is_deleted', '=', 0)
            ->orderBy('exam.name', 'asc')
            ->get();
    }

    static function getTotalExam()
    {
        return self::select('exam.id')
            ->join('users', 'users.id', '=', 'exam.created_by')
            ->where('exam.is_deleted', '=', 0)
            ->count();
    }
}
