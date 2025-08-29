<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
Use App\Push_notifications;
use Illuminate\Http\Request;
use App\Followers;
use App\User;
use Pusher\PushNotifications\PushNotifications;
use Pusher\Pusher;


class FollowersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /* ----------------------API section---------------------- */

    public function follow_unfollow(Request $request)
    {
        try {
            $user = Auth::user();
            // 1 => follow , 2 => unfollow
            if ($request->event == 1) {
                $followed_user = User::find($request->followed_id);
                if($followed_user->profile_status == 1){
                    $data = array('user_id' => $user->id, 'followed_id' => $request->followed_id,'is_request_accept' => 2);

                    $res = Followers::create($data);

                    $fcmkey = env('FCM_KEY');

                    $dataPayload = array('requestFrom' => $user->id, 'requestTo' => $request->followed_id, 'user_type' => Auth::user()->user_type);

                    if($res){
                        $msg = 'You have received a new follow request from '.$user->name.'. Please check.';
                        // sendPushnotification($user->device_token, 'New follow request received.', $msg,$fcmkey,1,$data,$user->device_type);

                        $push = new Push_notifications;
                        $push->user_id              = $request->followed_id;
                        $push->message              = $msg;
                        $push->notification_data    = json_encode($dataPayload);
                        $push->notification_type    = 7;
                        $push->sender_id            = $user->id;
                        $push->save();
                    }
                    // $message = "Follow successfully!";                   

                    $userData = User::find($request->followed_id);
                    $title = "You have received a new follow request from ".$user->name;
                    $fcm_key = env('FCM_KEY');
                    $type = 7;

                    $badge = Push_notifications::where(['user_id' => $request->followed_id, 'status' => null])->count();
                    
                    sendPushnotification($userData->device_token, $title, $msg, $fcm_key, $type, $dataPayload, $userData->device_type, $badge);

                    $message = "Request sent successfully!";
                }else{
                    $data = array('user_id' => $user->id, 'followed_id' => $request->followed_id,'is_request_accept' => 1);
                    $res = Followers::create($data);

                    $fcmkey = env('FCM_KEY');

                    /* $data = array('requestFrom' => $user->id, 'requestTo' => $request->followed_id);

                    if($res){
                        sendPushnotification($user->device_token, 'New follow request received.', 'You have received a new follow request from '.$user->name.'. Please check.',$fcmkey,1,$data,$user->device_type);
                    } */
                    $message = "Follow successfully!";
                    // $message = "Request sent successfully!";

                    $data = array('requestFrom' => $user->id, 'requestTo' => $request->followed_id, 'user_type' => Auth::user()->user_type);

                    if($res){
                        $msg = 'You followed by '.$user->name.'. Please check.';
                        // sendPushnotification($user->device_token, 'New follow request received.', $msg,$fcmkey,1,$data,$user->device_type);

                        $push = new Push_notifications;
                        $push->user_id              = $request->followed_id;
                        $push->message              = $msg;
                        // $push->notification_data    = json_encode($data);
                        $push->notification_data    = null;
                        $push->notification_type    = 11;
                        $push->sender_id            = $user->id;
                        $push->save();
                    }

                    $userData = User::find($request->followed_id);
                    $title = $user->name." followed you!";
                    $fcm_key = env('FCM_KEY');
                    $type = 7;
                    $badge = Push_notifications::where(['user_id' => $request->followed_id, 'status' => null])->count();
                    sendPushnotification($userData->device_token, $title, $title, $fcm_key, $type, $data , $userData->device_type, $badge);
                }
                
            } else {
                $res = Followers::where(['user_id' => $user->id, 'followed_id' => $request->followed_id])->delete();

                $push = Push_notifications::where(['user_id' => $request->followed_id, 'sender_id' => $user->id])->delete();
                
                $message = "Unfollow successfully!";
            }
            return response()->json(['success' => true, 'message' => $message], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }

    public function follower_list(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $followerList = Followers::where(['followed_id' => $user_id,'is_request_accept' => 1])->pluck('user_id');
            if ($followerList) {
                $list = User::select('id','name','email','profile_image','city','user_type')->whereIn('id', $followerList)->get();

                return response()->json(['success' => true, 'message' => 'data fetched successfully!','follower_list' => $list], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'data not found!'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }

    public function following_list(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $followingList = Followers::where(['user_id' => $user_id,'is_request_accept' => 1])->pluck('followed_id');
            if ($followingList) {
                $list = User::select('id','name','email','profile_image','city','user_type')->whereIn('id', $followingList)->get();
                return response()->json(['success' => true, 'message' => 'data fetched successfully!','following_list' => $list], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'data not found!'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }

    public function followRequestAccepted(Request $request)
    {
        $user = Auth::user();
        try {
            $user_id = Auth::user()->id;

            if($request->status == 1){
                $followingList = Followers::where(['user_id' => $request->requestFrom, 'followed_id' => $user->id])->update(['is_request_accept' => 1]);
                if ($followingList) {

                    $push = Push_notifications::where(['sender_id' => $request->requestFrom, 'user_id' => $user_id])->delete();
                    $userData = User::find($request->requestFrom);
                    $title = $user->name." accept your follow request!";
                    $fcm_key = env('FCM_KEY');
                    $type = 8;
                    $data = array('user_id' => $user_id, 'user_type' => Auth::user()->user_type);

                    $push = new Push_notifications;
                    $push->user_id              = $request->requestFrom;
                    $push->message              = $title;
                    $push->notification_data    = null;
                    $push->notification_type    = 8;
                    $push->sender_id            = null;
                    $push->save();

                    $badge = Push_notifications::where(['user_id' => $request->requestFrom, 'status' => null])->count();
                    
                    sendPushnotification($userData->device_token, $title, $title, $fcm_key, $type, $data, $userData->device_type,$badge);

                    return response()->json(['success' => true, 'message' => 'Request accepted!'], 200);
                } else {
                    return response()->json(['success' => false, 'message' => 'Accept follow request failed!'], 404);
                }
            }else{
                $res = Followers::where(['user_id' => $request->requestFrom, 'followed_id' => $user->id])->delete();
                if ($res) {
                    $push = Push_notifications::where(['sender_id' => $request->requestFrom, 'user_id' => $user_id])->delete();
                    return response()->json(['success' => true, 'message' => 'Request rejected!'], 200);
                } else {
                    return response()->json(['success' => false, 'message' => 'Reject follow request failed!'], 404);
                }
            }
            
        } catch (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }

    public function followRequestsList(Request $request)
    {
        $user = Auth::user();
        try {
            $followingList = Followers::where(['followed_id' => $user->id,'is_request_accept' => 2])->pluck('user_id');
            if ($followingList) {
                $list = User::select('id','name','email','profile_image','city','user_type')->whereIn('id', $followingList)->get();
                return response()->json(['success' => true, 'message' => 'data fetched successfully!','requests' => $list], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'data not found!'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }

    public function acceptRequest(Request $request)
    {
        $user = Auth::user();
        $push_data = Push_notifications::find($request->noti_id);
        $dataP = json_decode($push_data->notification_data);

        $followingList = Followers::where(['user_id' => $dataP->requestFrom, 'followed_id' => $dataP->requestTo])->update(['is_request_accept' => 1]);

        // dd($followingList);

        if($followingList){
            $push = Push_notifications::where(['sender_id' => $dataP->requestFrom, 'user_id' => $dataP->requestTo])->delete();

            $userData = User::find($dataP->requestFrom);
            $title = $user->name." accept your follow request!";
            $fcm_key = env('FCM_KEY');
            $type = 8;
            $data = array('user_id' => $dataP->requestTo, 'user_type' => Auth::user()->user_type);

            $push = new Push_notifications;
            $push->user_id              = $dataP->requestFrom;
            $push->message              = $title;
            $push->notification_data    = null;
            $push->notification_type    = 8;
            $push->sender_id            = null;
            
            sendPushnotification($userData->device_token, $title, $title, $fcm_key, $type, $data, $userData->device_type,0);

            $pusher = new Pusher(
                env('PUSHER_APP_KEY'),
                env('PUSHER_APP_SECRET'),
                env('PUSHER_APP_ID'),
                [
                    'cluster' => env('PUSHER_APP_CLUSTER'),
                    'useTLS' => true,
                ]
            );
            
            $beams = new PushNotifications(array(
                "instanceId" => env('INSTANCE_ID'),
                "secretKey" => env('SECRET_KEY'),
            ));
    
            (string)$strId = "hello_".$dataP->requestFrom;
            
    
            $publishResponse = $beams->publishToInterests(
                array($strId),
                array(
                  "web" => array(
                    "notification" => array(
                      "title" => $title,
                      "body" => $title,
                    //   "icon" => "https://www.gravatar.com/avatar/".$user->gravatar,
                      "sound" => "default",
                    //   "badge" => 1,
                    //   "tag" => "follow",
                    //   "url" => env('APP_URL'),
                    )
                  )
            ));

            return response()->json(['success' => true, 'message' => 'Request accepted!'],200);
        }else{
            return response()->json(['success' => false, 'message' => "Something went wrong!"],500);
        }
    }


    public function rejectRequest(Request $request)
    {
        $user = Auth::user();
        $push_data = Push_notifications::find($request->noti_id);
        $dataP = json_decode($push_data->notification_data);
        
        $followingList = Followers::where(['user_id' => $dataP->requestFrom, 'followed_id' => $dataP->requestTo])->delete();

        $push = Push_notifications::where(['sender_id' => $dataP->requestFrom, 'user_id' => $dataP->requestTo])->delete();

        if($followingList){
            return response()->json(['success' => true, 'message' => 'Request rejected!'],200);
        }else{
            return response()->json(['success' => false, 'message' => "Something went wrong!"],500);
        }
    }
}
