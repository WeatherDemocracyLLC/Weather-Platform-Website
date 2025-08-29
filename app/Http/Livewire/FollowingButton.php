<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Followers;
use App\User;
use App\Push_notifications;
use Pusher\Pusher;
use Pusher\PushNotifications\PushNotifications;

class FollowingButton extends Component
{
    public $top5;
    public $follow_id;
    public $top5user;

    protected $listeners = ['refresh-me' => '$refresh'];

    public function mount($top5)
    {
        $this->top5 = $top5;
    }

    public function follow($var = null)
    {
        $user = Auth::user();

        // dd($this->top5);
        
        // ---------------------------------------------

        if($this->top5->profile_status == 1){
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

        // ---------------------------------------------


        /* $data = array('user_id' => $user->id, 'followed_id' => $var,'is_request_accept' => 2);
        $res = Followers::create($data);

        $fcmkey = env('FCM_KEY');

        $dataReq = array('requestFrom' => $user->id, 'requestTo' => $var); */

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

        $pusher = new Pusher(
            env('PUSHER_APP_KEY'),
            env('PUSHER_APP_SECRET'),
            env('PUSHER_APP_ID'),
            [
                'cluster' => env('PUSHER_APP_CLUSTER'),
                'useTLS' => true,
            ]
        );
        
        // replace with the authenticated user's ID
        
        $beams = new PushNotifications(array(
            "instanceId" => env('INSTANCE_ID'),
            "secretKey" => env('SECRET_KEY'),
        ));

        (string)$strId = "hello_".$var;

        $publishResponse = $beams->publishToInterests(
            array($strId),
            array(
              /* "fcm" => array(
                "notification" => array(
                  "title" => "Hi!",
                  "body" => "This is my first Push Notification!"
                )
              ),
              "apns" => array("aps" => array(
                "alert" => array(
                  "title" => "Hi!",
                  "body" => "This is my first Push Notification!"
                )
              )), */
              "web" => array(
                "notification" => array(
                  "title" => "Hi!",
                  "body" => "This is my first Push Notification!"
                )
              )
          ));
        

        $this->emit('refresh-me');
    }

    public function unfollow($var = null)
    {
        $user = Auth::user();
        $data = array('user_id' => $user->id, 'followed_id' => $var);
        $res = $res = Followers::where(['user_id' => $user->id, 'followed_id' => $var])->delete();
        $this->emit('refresh-me');
    }

    public function render()
    {
        $user = Auth::user();
        $var = followByMeProfile($this->top5->id, $user->id);
        // dd($var);
          $this->top5->followbyme     = $var['followbyme'];
          $this->top5->followrequest  = $var['followrequest'];
        $res = $this->top5;
       
        return view('livewire.following-button',['top5user' => $res]);
    }
}
