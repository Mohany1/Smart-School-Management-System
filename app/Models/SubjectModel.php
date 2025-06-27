<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

class SubjectModel extends Model
{
    use HasFactory;
    protected $table = "subjects";
    static function getRecord()
    {
        $return = SubjectModel::select('subjects.*', 'users.name as created_by_name')
            ->join('users', 'users.id', 'subjects.created_by');
        if (!empty(Request::get('name'))) {
            $return = $return->where('subjects.name', 'like', '%' . Request::get('name') . '%');
        }
        if (!empty(Request::get('type'))) {
            $return = $return->where('subjects.type', '=',   Request::get('type'));
        }
        if (!empty(Request::get('date'))) {
            $return = $return->where('subjects.created_at', 'like', '%' . Request::get('date') . '%');
        }
        $return = $return->where('subjects.is_deleted', "=", 0)
            ->orderBy('subjects.id', 'desc')
            ->paginate(2);
        return $return;
    }
    static public function getSingle($id)
    {
        return self::find($id);
    }
    static function getSubject()
    {
        $return = SubjectModel::select('subjects.*')
            ->join('users', 'users.id', 'subjects.created_by')
            ->where('subjects.is_deleted', "=", 0)
            ->where('subjects.status', "=", 0)
            ->orderBy('subjects.name', 'asc')
            ->get();
        return $return;
    }

    static function getTotalSubject()
    {
        $return = SubjectModel::select('subjects.id')
            ->join('users', 'users.id', 'subjects.created_by')
            ->where('subjects.is_deleted', "=", 0)
            ->where('subjects.status', "=", 0)
            ->count();
        return $return;
    }
}
