<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
Use App\Push_notifications;

class PushnofificationContreoller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        try {
            $notification = Push_notifications::where(['user_id' => $user->id])->orderBy('id', 'DESC')->get();

            if($notification->isNotEmpty()){ 
                $farray = array();
                foreach ($notification as $key => $value) {
                    $value->notification_data = json_decode($value->notification_data,TRUE);
                    $value->user_type = Auth::user()->user_type;
                    $farray[] = $value;
                }


                return response()->json(['success' => true, 'message' => "Notification fetched successfully!", 'notifications' => $farray], 200);
            }else{
                return response()->json(['success' => false, 'message' => "data not found!"], 404);
            }
            
		} catch (Exception $e) {
			return response()->json(['success' => false, 'message' => 'Failed to fetch notifications!'], 404);
		}
    }


    public function all_notification()
    {
        $user = Auth::user();
        try {
            $notification = Push_notifications::where(['user_id' => $user->id])->orderBy('id', 'DESC')->get();

            if($notification->isNotEmpty()){ 
                $farray = array();
                foreach ($notification as $key => $value) {
                    $value->notification_data = json_decode($value->notification_data,TRUE);
                    $farray[] = $value;
                }


                return response()->json(['success' => true, 'message' => "Notification fetched successfully!", 'notifications' => $farray], 200);
            }else{
                return response()->json(['success' => false, 'message' => "data not found!"], 404);
            }
            
		} catch (Exception $e) {
			return response()->json(['success' => false, 'message' => 'Failed to fetch notifications!'], 404);
		}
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
}
