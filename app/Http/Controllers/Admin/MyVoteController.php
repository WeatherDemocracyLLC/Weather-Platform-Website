<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\weathervote;

class MyVoteController extends Controller
{
    public function userVoteList($id){
    
       // $myvote = Weathervote::where('user_id',auth()->user()->id)->get();

        $myvote=Weathervote::where('user_id',$id)->get();
      
        return view('admin.admin.vote.user_vote_list')->withMyvote($myvote);
    }

      public function deleteUserVote($id){

        try {

        $mayor=Weathervote::findOrfail($id);
        
        $mayor->delete();

        $message="User Vote Deleted Successfully!"; 

        return redirect()->back()->withMessage($message);   
            
        } catch (Exception $e) {

           return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }


    public function meteorologistVoteList($id){

        $meteorologistVote = Weathervote::where('user_id',$id)->get();

        return view('admin.admin.vote.meteorologist_vote_list')->withMeteorologistVote($meteorologistVote);
    }


    public function deleteMeteorologistVote($id){

        try {

        $mayor=Weathervote::findOrfail($id);
        
        $mayor->delete();

        $message="Meteorologis Vote Deleted Successfully!"; 

        return redirect()->back()->withMessage($message);   
            
        } catch (Exception $e) {

           return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }
}
