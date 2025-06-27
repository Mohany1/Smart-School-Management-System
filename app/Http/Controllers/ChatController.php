<?php

namespace App\Http\Controllers;

use App\Models\ChatModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $data['header_title'] = 'My Chat';

        $sender_id = Auth::id();
        if (!empty($request->receiver_id)) {
            $reciever_id = base64_decode($request->receiver_id);
            if ($reciever_id == $sender_id) {
                return redirect()->back()->with('error', 'Due To Some Error Please Try Again');
                exit();
            }
            $data['getReceiver'] = User::getSingle($reciever_id);
            $data['getChat'] = ChatModel::getChat($sender_id, $reciever_id);
        }
        $data['getChatUser'] = ChatModel::getChatUser($sender_id);
        return view('chat.list', $data);
    }
    public function submit_message(Request $request)
    {
        $chat = new ChatModel();
        $chat->sender_id = Auth::id();
        $chat->receiver_id = $request->receiver_id;
        $chat->message = $request->message;
        $chat->created_date = time();
        $chat->save();
        $getChat = ChatModel::where('id', '=', $chat->id)->get();
        return response()->json([
            'status' => true,
            'success' => view('chat._single', [
                'getChat' => $getChat
            ])->render(),
        ], 200);
    }
}
