<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Support\Facades\Session;

class MeteorologistsController extends Controller
{

    public function meteorologistsList()
    {
        
        $meteorologists = User::where('user_type',3)->get();

        return view('admin.admin.meteorologists.meteorologists_list')->withMeteorologists($meteorologists);
    }


    public function deleteMeteorologist($id){

        try {

        $meteorologists=User::findOrfail($id);
        
        $meteorologists->delete();

        $message="Meteorologist Deleted Successfully!"; 

        return redirect()->back()->withMessage($message);   
            
        } catch (Exception $e) {

           return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }

    public function meteorologistsDeactive(Request $request, $id)
    {
        try {
            if (User::where('id', $id)->update(['status' => 2])) {
                Session::flash('success', "Status has beed successfully changed.");

                if (User::find($id)->user_type == 3) {
                    return redirect('admin/meteorologists_list');
                } 
            }
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }
    }

    public function meteorologistsActive(Request $request, $id)
    {

        try {
            if (User::where('id', $id)->update(['status' => 1])) {
                Session::flash('success', "Status has beed successfully changed.");
                if (User::find($id)->user_type == 3) {
                    return redirect('admin/meteorologists_list');
                }  
            }
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect('users');
    }  
}   



    public function meteorologistsInapprove(Request $request, $id)
    {
        try {
            if (User::where('id', $id)->update(['is_approve' => 2])) {
                Session::flash('success', "Status has beed successfully changed.");

                if (User::find($id)->user_type == 3) {
                    return redirect('admin/meteorologists_list');
                } 
            }
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }
    }

    public function meteorologistsApprove(Request $request, $id)
    {

        try {
            if (User::where('id', $id)->update(['is_approve' => 1,'status' => 1])) {
                Session::flash('success', "Status has beed successfully changed.");
                if (User::find($id)->user_type == 3) {
                    return redirect('admin/meteorologists_list');
                }  
            }
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect('users');
    }  
} 


    
}
