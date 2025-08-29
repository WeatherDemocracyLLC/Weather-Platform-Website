<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\Auth;
use App\weathervote as votemodel;
use App\precipitation;
use App\User;
use App\topMeteorologist;
use DB;



class Weathervote extends Controller
{
    public function weathervoteApi(Request $request){
        try
        {
            $validator = Validator::make($request->all(), [
                'is_temp' => 'required',
                'temp_value' => 'required',
                'precipitation_id' => 'required',
                'weatherdate'=>'required'
                
            ]);
            if ($validator->fails()) {
                return response()->json(['error'=>true,'message'=>$validator->messages()->first(),'code'=>422]);
            }
            else{
                $user = Auth::user();

                $weathervote = new votemodel();
                $weathervote->is_temp = $request->input('is_temp');
                $weathervote->temp_value = $request->input('temp_value');
                $weathervote->precipitation_id = $request->input('precipitation_id');
                $weathervote->user_id = $user->id;
                $weathervote->weatherdate = $request->input('weatherdate');


                // $weathervote = weathervote::create([
                //     'is_temp'=>$request->input('is_temp'),
                //     'temp_value'=> $request->input('temp_value'),
                //     'precipitation_id'=>$request->input('precipitation_id'),
                //     'user_id'=>$user->id
        
                // ]);
                // $user->status = '2';
                // $user->password = bcrypt($request->input('password'));
                if($weathervote->save())
                {
                    $result['code'] = 200;
                    $result['error'] = false;
                    $result['message'] = "Voted Successfully.";
                    $result['data'] = $weathervote;
                    return response()->json($result);
                }
                else
                {
                    $result['code'] = 500;
                    $result['error'] = true;
                    $result['message'] = 'Something Went wrong please try again';
                    return response()->json($result);
                }
            }
        }
        catch(QueryException $ex){ 
            $result['code'] = 400;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function precipitations(Request $request)
    {
        try
        {
            $precipitation=precipitation::all();
           
                if($precipitation)
                {
                    $result['code'] = 200;
                    $result['error'] = false;
                    $result['message'] = "precipitation Successfully.";
                    $result['data'] = $precipitation;
                    return response()->json($result);
                }
                else
                {
                    $result['code'] = 500;
                    $result['error'] = true;
                    $result['message'] = 'Something Went wrong please try again';
                    return response()->json($result);
                }
            
        }
        catch(QueryException $ex){ 
            $result['code'] = 400;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function topMetrologist()
    {
        $month = date('m');
        $year = date('Y');
        $numberOfDaysInMonths = date('t');
        $a = array();

        $metrologist = User::where(["user_type" => 3, 'status' => 1, 'is_approve' => 1])->pluck('id');
 
        $totalVote = votemodel::select("user_id", DB::raw("count(*) as vote_count"))->whereIn('user_id',$metrologist)->whereMonth('created_at', '=', $month)->groupBy('user_id')->get();

        $totalVotesByAllUsrs = votemodel::select("user_id", DB::raw("count(*) as vote_count"))->whereIn('user_id',$metrologist)->whereMonth('created_at', '=', $month)->count();
        

       foreach ($totalVote as $key => $value) {
            topMeteorologist::insert( array(
                'user_id'                   =>  $value->user_id, 
                'number_of_votes'           =>  $value->vote_count,
                'month_year'                =>  "$year-04",
            )); 
        }

        $data = topMeteorologist::where('month_year', '=', "$year-$month")->pluck('user_id');
        $details  = votemodel::whereIn('user_id',$data)->whereMonth('created_at', '=', $month)->get();
        

        // $a = array();
        $i=1;
        $final_array = array();
        if(!empty($data)){
            foreach ($details->toArray() as $node => $value) {
                if(isset($a[$value['user_id']])){
                    if($value['vote_accurate'] == 1){
                        $a[$value['user_id']]++;
                    }
                } else {
                    if($value['vote_accurate'] == 1){
                        $a[$value['user_id']]=1;
                    }else{
                        $a[$value['user_id']]=0;
                    }
                }
            }

            foreach ($a as $node => $result) {
                if($result > 0){
                    $res = topMeteorologist::where(['user_id' => $node,'month_year' => "$year-$month"])->update(['number_of_accurate_votes' => $result]);
                }else{
                    $res = topMeteorologist::where(['user_id' => $node,'month_year' => "$year-$month"])->delete();
                }
            }

            $resultBeforePerc = topMeteorologist::where(['month_year' => "$year-$month"])->get();

            foreach ($resultBeforePerc as $node => $result) {

                $voting_percentage = ($result->number_of_accurate_votes / $totalVotesByAllUsrs) * ($result->number_of_votes / 30) * 100;

                $final = topMeteorologist::where(['user_id' => $result->user_id,'month_year' => "$year-$month"])->update(['vote_accuracy' => round($voting_percentage,2)]);

            }
        }
    }
}
