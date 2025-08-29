<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Followers;
use App\User;
Use App\Push_notifications;
use Pusher\PushNotifications\PushNotifications;
use Pusher\Pusher;

class MetrologistFollowUnfollow extends Component
{
    
    public $profile;
    protected $listeners = ['refresh-me' => '$refresh'];

    public function mount($profile)
    {
        $this->profile = $profile;
    }

    public function follow($var = null)
    {
        $user = Auth::user();
        // $data = array('user_id' => $user->id, 'followed_id' => $var);

        if($this->profile->profile_status == 1){
            $data = array('user_id' => $user->id, 'followed_id' => $var, 'is_request_accept' => 2);

            $msg = 'You have received a new follow request from '.$user->name.'. Please check.';

            $title = "You have received a new follow request from ".$user->name;

        }else{
            $data = array('user_id' => $user->id, 'followed_id' => $var, 'is_request_accept' => 1);

            $msg = "Follow successfully!";   

            $title = "You have received a new follow request from ".$user->name;
        }

        $dataPayload = array('requestFrom' => $user->id, 'requestTo' => $var, 'user_type' => Auth::user()->user_type);

        $res = Followers::create($data);

        if($res){
            // sendPushnotification($user->device_token, 'New follow request received.', $msg,$fcmkey,1,$data,$user->device_type);

            $push = new Push_notifications;
            $push->user_id              = $var;
            $push->message              = $msg;
            $push->notification_data    = json_encode($dataPayload);
            $push->notification_type    = 7;
            $push->sender_id            = $user->id;
            $push->save();
        }

        $userData = User::find($var);
        
        $fcm_key = env('FCM_KEY');
        $type = 7;

        $badge = Push_notifications::where(['user_id' => $var, 'status' => null])->count();
        
        sendPushnotification($userData->device_token, $title, $msg, $fcm_key, $type, $dataPayload, $userData->device_type, $badge);

        $pusher = new Pusher(
            env('PUSHER_APP_KEY'),
            env('PUSHER_APP_SECRET'),
            env('PUSHER_APP_ID'),
            [
                'cluster' => env('PUSHER_APP_CLUSTER'),
                'useTLS' => true,
            ]
        );

        // $userId = $request->user_id; // replace with the authenticated user's ID
        
        $beams = new PushNotifications(array(
            "instanceId" => env('INSTANCE_ID'),
            "secretKey" => env('SECRET_KEY'),
        ));

        ///$id = Auth::id();

        (string)$strId = "hello_".$var;
        

        $publishResponse = $beams->publishToInterests(
            array($strId),
            array(
              "web" => array(
                "notification" => array(
                  "title" => $title,
                  "body" => $msg,
                //   "icon" => "https://www.gravatar.com/avatar/".$user->gravatar,
                  "sound" => "default",
                //   "badge" => 1,
                //   "tag" => "follow",
                  "url" => env('APP_URL'),
                )
              )
          ));
        
        // $this->emit('refresh-me');
    }

    public function unfollow($var = null)
    {
        $user = Auth::user();

        // dd($var);
        $data = array('user_id' => $user->id, 'followed_id' => $var);
        $res = $res = Followers::where(['user_id' => $user->id, 'followed_id' => $var])->delete();

        $badge = Push_notifications::where(['user_id' => $var, 'sender_id' => Auth::id(), 'notification_type' => 7])->delete();
    
        // $this->emit('refresh-me');
    }

    public function render()
    {
        $user = Auth::user();
        $var = followByMeProfile($this->profile->id, $user->id);
        $this->profile->followbyloginuser = $var['followrequest'];
        // $this->user->followRequest = $var['followrequest'];
        $res = $this->profile;
        return view('livewire.metrologist-follow-unfollow',['profile' => $res]);
    }
}
