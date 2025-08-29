<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Month_mayor;
use App\User;

class MonthMayorController extends Controller
{
    public function monthMayorList(){

    $mayor = Month_mayor::all();  

    return view('admin.admin.month-mayor.month_mayor_list')->withMayor($mayor);
    }


     public function deleteMonthMayor($id){

        try {

        $mayor=Month_mayor::findOrfail($id);
        
        $mayor->delete();

        $message="Month Mayor Deleted Successfully!"; 

        return redirect()->back()->withMessage($message);   
            
        } catch (Exception $e) {

           return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }


}



