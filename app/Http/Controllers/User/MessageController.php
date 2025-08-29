<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Message;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Push_notifications;
use Pusher\Pusher;
use Carbon\Carbon;
use App\Followers;
use App\butterflies_types;
use App\Post;

class MessageController extends Controller
{
    public $ipAddress;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Request $request)
    {
        $this->middleware('auth');
        $this->ipAddress = $request->ip();
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $users = Auth::user();
        // $users_list = User::where('id', '!=', Auth::id())->get();
        $postcount = Post::where(['user_id' => $users->id])->count();
        $followers = Followers::where(['followed_id' => $users->id])->count();
        $following = Followers::where(['user_id' => $users->id])->count();
        $users->last_active  = '2022-03-10 13:17:26';
        $users->followers    = $followers;
        $users->following    = $following;
        $users->post_count   = $postcount;

        if ($users->select_butterfly != null) {
            $butterflies_types = butterflies_types::select('id','butterflies_title','butterflies_image')->where(['sub_butterflies_type' => 0,'id' => $users->select_butterfly])->first();                
            
            $categories = butterflies_types::with('subbutterflies')->where('id',$butterflies_types->id)->get();
            
        } else {
            $categories = null;
        }
        
        $users->butterflies = $categories;

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();
        
        return view('home_message', ['user' => $users ,'categories' => $categories, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count]);
    }

    public function getMessage($user_id)
    {
        $my_id = Auth::id();

        $ip = $this->ipAddress;  //$_SERVER['REMOTE_ADDR']
        $ipInfo = file_get_contents('http://ip-api.com/json/' . $ip);
        $ipInfo = json_decode($ipInfo);
        $timezone = $ipInfo->timezone;

        // dd($timezone);
        /* date_default_timezone_set($timezone);
        echo date_default_timezone_get();
        echo date('Y/m/d H:i:s'); */

        // Make read all unread message
        $userdetails = User::find($user_id);
        Message::where(['from' => $user_id, 'to' => $my_id])->update(['is_read' => 1]);

        // Get all message from selected user
        $messages = Message::where(function ($query) use ($user_id, $my_id) {
            $query->where('from', $user_id)->where('to', $my_id);
        })->oRwhere(function ($query) use ($user_id, $my_id) {
            $query->where('from', $my_id)->where('to', $user_id);
        })->get();

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        return view('messages.index', ['messages' => $messages, 'userdetails' => $userdetails,'timezone' => $timezone, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count]);
    }

    public function sendMessage(Request $request)
    {
        $from = Auth::id();
        $to = $request->receiver_id;
        $message = $request->message;
        if ($request->type == 1) {
            $data = new Message();
            $data->from = $from;
            $data->to = $to;
            $data->message = $message;
            $data->is_read = 0; // message will be unread when sending message
            $data->message_type = 1;
            $data->message_time = $request->message_time;

            $push = 1;
        } else {
            $data = new Message();
            if ($request->hasFile('message')) {
                $files = $request->file('message');
                $filenameWithExt = $files->getClientOriginalName();
                $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                $extension = $files->getClientOriginalExtension();
                $mimeType = $files->getClientMimeType();
                $fileNameToStore = str_replace(" ", "-", $filename) . '_' . time() . '.' . $extension;
                $filePath = $files->storeAs('chat_image', $fileNameToStore);

                // $user->profile_image =  $filePath;
                $data->message = $filePath;
            }

            $push = 2;

            $data->from = $from;
            $data->to = $to;
            $data->is_read = 0;
            $data->message_type = 2;
            $data->message_time = $request->message_time;
        }
        $data->save();

        // pusher
        $options = array(
            'cluster' => 'ap2',
            'useTLS' => true
        );

        $pusher = new Pusher(
            env('PUSHER_APP_KEY'),
            env('PUSHER_APP_SECRET'),
            env('PUSHER_APP_ID'),
            $options
        );


        $data = ['from' => $from, 'to' => $to, 'message' => $data->message, "message_type" => $data->message_type, "message_time" => $data->message_time, "is_read" => $data->is_read]; // sending from and to user id when pressed enter
        $pusher->trigger('my-channel', 'my-event', $data);

        if($push == 2){
            $data['message'] = 'image';
        }

        $fromMsg = User::find($from);
        $rcvMsg = User::find($to);
        $title = "You have received a new message from " . $fromMsg->name;
        $fcm_key = env('FCM_KEY');
        $type = 5;
        $device_type = $rcvMsg->device_type;
        $datapayload = array('sender_id' => $from, 'receiver_id' => $to, 'sender_name' => $fromMsg->name, 'sender_image' => $fromMsg->profile_image, 'receiver_name' => $rcvMsg->name, 'receiver_image' => $rcvMsg->profile_image, 'user_type' => $fromMsg->user_type);

        // $data['user_type'] = $fromMsg->user_type;

        sendPushnotification($rcvMsg->device_token, $title, $data['message'], $fcm_key, $type, $datapayload, $device_type);
    }

    public function MessageWeb(Request $request)
    {
        // dd($request->all());
        $from = Auth::id();
        $to = $request->receiver_id;
        $message = $request->message;
        $data = new Message();
        if ($request->img_upload == 1) {
            if ($request->hasFile('chatfile')) {
                $files = $request->file('chatfile');
                $filenameWithExt = $files->getClientOriginalName();
                $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                $extension = $files->getClientOriginalExtension();
                $mimeType = $files->getClientMimeType();
                $fileNameToStore = str_replace(" ", "-", $filename) . '_' . time() . '.' . $extension;

                $filePath = $files->storeAs('chat_image', $fileNameToStore);

                // $user->profile_image =  $filePath;
                $data->message = $filePath;
                $data->from = $from;
                $data->to = $to;
                $data->is_read = 0;
                $data->message_type = 2;
                //$data->message_time = Carbon::now()->format('Y-m-d H:m:s');
            }
        } else {
            $data->from = $from;
            $data->to = $to;
            $data->message = $message;
            $data->is_read = 0; // message will be unread when sending message
            $data->message_type = 1;
            //$data->message_time = Carbon::now()->format('Y-m-d H:m:s');
        }
        //}   
        $data->save();
        $date = $data->created_at->toArray();
        $data->message_time = $date['formatted'];
        $data->save();
        // pusher
        $options = array(
            'cluster' => 'ap2',
            'useTLS' => true
        );

        $pusher = new Pusher(
            env('PUSHER_APP_KEY'),
            env('PUSHER_APP_SECRET'),
            env('PUSHER_APP_ID'),
            $options
        );

        $data_details = ['from' => $from, 'to' => $to, 'message' => $data->message, "message_type" => $data->message_type, "message_time" => $data->message_time, "is_read" => $data->is_read]; // sending from and to user id when pressed enter
        // dd($data_details);
        $pusher->trigger('my-channel', 'my-event', $data_details);
    }

    public function getallMessages(Request $request)
    {
        try {
            $my_id = Auth::id();
            // $chat = Message::where(['to' => $request->reciver_id])->get();
            $chat = Message::where(function ($query) use ($request, $my_id) {
                $query->where('from', $request->reciver_id)->where('to', $my_id);
            })->oRwhere(function ($query) use ($request, $my_id) {
                $query->where('from', $my_id)->where('to', $request->reciver_id);
            })->get();

            $result['code'] = 200;
            $result['error'] = false;
            $result['message'] = "Messages fetched successfully.";
            $result['data'] = $chat;
            return response()->json($result);
        } catch (QueryException $ex) {
            $result['code'] = 400;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }
}
