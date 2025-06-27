<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeMessageModel extends Model
{
    use HasFactory;
    protected $table = 'notice_board_message';

    static function deleteRecord($id)
    {
        self::where('notice_board_id', '=', $id)->delete();
    }
}
