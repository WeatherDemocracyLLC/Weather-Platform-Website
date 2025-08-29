<?php

use App\User;
use App\Followers;
use Edujugon\PushNotification\PushNotification;

function followByMeProfile($user_id, $loginuser)
{
    $data = [];
    $res1 = Followers::where(['followed_id' => (int)$user_id, 'user_id' => (int)$loginuser])->first();

    if($res1 != null){
        if ($res1['is_request_accept'] == 1) {
            $data['followbyme'] = true;
        }else{
            $data['followbyme'] = false;
        }
        
        if($res1['is_request_accept'] == 1){
            // Accept
            $data['followrequest'] = 1;
        }
        
        if($res1['is_request_accept'] == 2){
            //Pending
            $data['followrequest'] = 2;
        }

        if($res1['is_request_accept'] == null){
            $data['followrequest'] = 0;
        }
    }else{
        $data['followbyme'] = false;
        $data['followrequest'] = 0;
    }
        
    return $data;
}


function minmaxweather($city_code)
{
    try {
        $userip = $_SERVER['REMOTE_ADDR'];

        $weatherkey = env('WEATHER_KEY');
        /* $url = "http://dataservice.accuweather.com/locations/v1/cities/ipaddress?apikey=$weatherkey&q=$userip&language=en&details=true";
          $url = "http://dataservice.accuweather.com/locations/v1/cities/geoposition/search?apikey=$weatherkey&q=$lat%2C$long&language=en-us";

          $curl = curl_init($url);
          curl_setopt($curl, CURLOPT_URL, $url);
          curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

          //for debug only!
          curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
          curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

          $resp = curl_exec($curl);

          $json_response = json_decode($resp);

          $location_key = isset($json_response->Key) ? $json_response->Key : '0';

          curl_close($curl); */


        // $url = "http://dataservice.accuweather.com/currentconditions/v1/$location_key?apikey=$weatherkey&details=true";
        // $url = "https://dataservice.accuweather.com/forecasts/v1/daily/1day/3588318?apikey=wkw7ho4Gya6HakuE7dNcEVEHIVJMZAhU&language=en-us&details=true&metric=true";
        $url = "https://dataservice.accuweather.com/forecasts/v1/daily/5day/$city_code?apikey=$weatherkey&language=en-us&details=true&metric=true";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        $weather_result = json_decode($resp);
        // dd($weather_result);
        curl_close($curl);

        return $weather_result;
    } catch (\Throwable $th) {
        //throw $th;
    }
}

function sendPushnotification($device_token, $title, $message = '', $fcm_key, $type, $data, $device_type = '',$badge = 0)
{
    $push = new PushNotification('fcm');
    $push->setConfig([
        'priority' => 'high',
        'time_to_live' => 5,
        'dry_run' => false
    ]);

    try {

        if ($device_type == 2) {

            $extraNotificationData = [
                'title'                 => $title,
                'body'                  => $message,
                'sound'                 => 'default',
                'notificationType'      => $type,
                'badge'                 => $badge,
                //   'click_action'          => 'com.webmob.xtrapal',
            ];

            // dd($data);

            $push->setMessage([
                'notification' => [
                    'title'             => $title,
                    'body'              => $message,
                    'sound'             => 'default',
                    'user_id'           => (isset($data['user_id'])) ? $data['user_id'] : '',
                    'post_id'           => (isset($data['post_id'])) ? $data['post_id'] : '',
                    'sender_id'         => (isset($data['sender_id'])) ? $data['sender_id'] : '',
                    'receiver_id'       => (isset($data['receiver_id'])) ? $data['receiver_id'] : '',
                    'sender_name'       => (isset($data['sender_name'])) ? $data['sender_name'] : '',
                    'sender_image'      => (isset($data['sender_image'])) ? $data['sender_image'] : '',
                    'receiver_name'     => (isset($data['receiver_name'])) ? $data['receiver_name'] : '',
                    'receiver_image'    => (isset($data['receiver_image'])) ? $data['receiver_image'] : '',
                    'user_type'         => (isset($data['user_type'])) ? $data['user_type'] : '',
                ], 'data' =>  $extraNotificationData
            ])
                ->setApiKey($fcm_key)
                ->setDevicesToken($device_token)
                ->send();
            // print_r($push->getFeedback());
            // die("--------------");
        } else {
            $extraNotificationData = [
                'title'                 => $title,
                'body'                  => $message,
                'sound'                 => 'default',
                'notificationType'      => $type,
                'badge'                 => $badge,
                'user_id'               => (isset($data['user_id'])) ? $data['user_id'] : '',
                'post_id'               => (isset($data['post_id'])) ? $data['post_id'] : '',
                'sender_id'             => (isset($data['sender_id'])) ? $data['sender_id'] : '',
                'receiver_id'           => (isset($data['receiver_id'])) ? $data['receiver_id'] : '',
                'sender_name'           => (isset($data['sender_name'])) ? $data['sender_name'] : '',
                'sender_image'          => (isset($data['sender_image'])) ? $data['sender_image'] : '',
                'receiver_name'         => (isset($data['receiver_name'])) ? $data['receiver_name'] : '',
                'receiver_image'        => (isset($data['receiver_image'])) ? $data['receiver_image'] : '',
                'user_type'             => (isset($data['user_type'])) ? $data['user_type'] : '',
            ];

            $push->setMessage([
                'data' =>  $extraNotificationData
            ])

            ->setApiKey($fcm_key)
            ->setDevicesToken($device_token)
            ->send();
        }
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}


function pushAlert($device_token, $title, $message, $fcm_key, $type, $device_type = '')
{
        $push = new PushNotification('fcm');
        $push->setConfig([
            'priority' => 'high',
            'time_to_live' => 5,
            'dry_run' => false
        ]);


        $extraNotificationData = [
            'title'                 => $title,
            'body'                  => $message,
            'sound'                 => 'default',
            'notificationType'      => $type,
        ];

        $push->setMessage([
            'notification' => [
                'title'             => $title,
                'body'              => $message,
                'sound'             => 'default',
            ], 'data' =>  $extraNotificationData
        ])
            
        ->setApiKey($fcm_key)
        ->setDevicesToken($device_token)
        ->send();
}