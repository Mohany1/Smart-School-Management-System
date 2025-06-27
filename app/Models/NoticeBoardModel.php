<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeBoardModel extends Model
{
    use HasFactory;
    protected $table = 'notice_board';

    static function getRecord()
    {
        return self::select('notice_board.*', 'users.name as created_by_name')
            ->join('users', 'users.id', '=', 'notice_board.created_by')
            ->orderBy('notice_board.id', 'desc')
            ->paginate(50);
    }

    public function getMessage()
    {
        return $this->hasMany(NoticeMessageModel::class, "notice_board_id");
    }

    static function getSingle($id)
    {
        return self::find($id);
    }

    static function getMessageToSingle($notice_board_id, $message_to)
    {
        return NoticeMessageModel::where('notice_board_id', "=", $notice_board_id)
            ->where('message_to', '=', $message_to)
            ->first();
    }

    static function getRecordUser($message_to)
    {
        return self::select('notice_board.*', 'users.name as created_by_name')
            ->join('users', 'users.id', '=', 'notice_board.created_by')
            ->join('notice_board_message', 'notice_board_message.notice_board_id', '=', 'notice_board.id')
            ->where('notice_board_message.message_to', '=', $message_to)
            ->where('notice_board.publish_date', '>=', date('d-m-Y'))
            ->orderBy('notice_board.id', 'desc')
            ->paginate(50);
    }

    static function getRecordUserCount($message_to)
    {
        return self::select('notice_board.id')
            ->join('users', 'users.id', '=', 'notice_board.created_by')
            ->join('notice_board_message', 'notice_board_message.notice_board_id', '=', 'notice_board.id')
            ->where('notice_board_message.message_to', '=', $message_to)
            ->where('notice_board.publish_date', '>=', date('d-m-Y'))
            ->count();
    }
}
