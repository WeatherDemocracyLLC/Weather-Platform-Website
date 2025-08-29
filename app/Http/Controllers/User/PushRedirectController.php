<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Push_notifications;

class PushRedirectController extends Controller
{
    public function noti_redir(Request $request)
    {
        try {
            $data = Push_notifications::find($request->noti_id);

            
            if($data->notification_type == 7){
                $notify_data = json_decode($data->notification_data);
                $requestFrom = $notify_data->requestFrom;

                $url = url('user/user-profile').'/'.$requestFrom;

                return response()->json(['success' => true, 'message' => 'data fetched successfully!','redirect_url' => $url, 'noti_type' => $data->notification_type], 200);
            }

        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
