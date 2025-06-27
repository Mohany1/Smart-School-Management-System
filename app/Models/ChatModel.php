<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChatModel extends Model
{
    use HasFactory;
    protected $table = 'chat';

    static public function getChat($sender_id, $reciever_id)
    {
        $query = self::select('chat.*')
            ->where(function ($q) use ($reciever_id, $sender_id) {
                $q->where(function ($q) use ($reciever_id, $sender_id) {
                    $q->where('receiver_id', $sender_id)
                        ->where('sender_id', $reciever_id)
                        ->where('status', '>', -1);
                })->orWhere(function ($q) use ($reciever_id, $sender_id) {
                    $q->where('receiver_id', $reciever_id)
                        ->where('sender_id', $sender_id)
                        ->where('status', '>', -1);
                });
            })
            ->where('message', '!=', '')
            ->orderBy('id', 'asc')
            ->get();

        return $query;
    }
    public function getConnectUser()
    {
        return $this->belongsTo(User::class, 'connect_user_id');
    }

    static public function getChatUser($user_id)
    {
        $getuserchat = self::select("chat.*", DB::raw("(CASE WHEN chat.sender_id = '" . $user_id . "'
        THEN chat.receiver_id ELSE chat.sender_id END) as connect_user_id"))
            ->join('users as sender', 'sender.id', '=', 'chat.sender_id')
            ->join('users as receiver', 'receiver.id', '=', 'chat.receiver_id');

        $getuserchat = $getuserchat->whereIn('chat.id', function ($query) use ($user_id) {
            $query->selectRaw('max(chat.id)')->from('chat')
                ->where('chat.status', '<', 2)
                ->where(function ($query) use ($user_id) {
                    $query->where('chat.receiver_id', '=', $user_id)
                        ->orWhere(function ($query) use ($user_id) {
                            $query->where('chat.receiver_id', '!=', $user_id)
                                ->where('chat.status', '>', -1);
                        });
                })
                ->groupBy(DB::raw("(CASE WHEN chat.sender_id = '" . $user_id . "' THEN chat.receiver_id
            ELSE chat.sender_id END)"));
        })
            ->orderBy('chat.id', 'desc')
            ->get();

        $result = array();

        foreach ($getuserchat as $value) {
            $data = array();
            $data['id'] = $value->id;
            $data['message'] = $value->message;
            $data['created_date'] = $value->created_date;
            $data['user_id'] = $value->connect_user_id;
            $data['name'] = $value->getConnectUser->name . ' ' . $value->getConnectUser->last_name;
            $data['messagecount'] = $value->CountMessage($value->connect_user_id, $user_id);
            $result[] = $data;
        }

        return $result;
    }

    static public function CountMessage($connect_user_id, $user_id)
    {
        return self::where('sender_id', '=', $connect_user_id)
            ->where('receiver_id', '=', $user_id)
            ->where('status', '=', 0)
            ->count();
    }
}
