<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Mail;
use Validator;
use App\Alert;
use Illuminate\Support\Facades\Session;

class WeatherAlertController extends Controller
{
  public function alertList()
  {

    $alert = Alert::query()->get(); 

    return view('admin.admin.weather-alert.weather_alert_list')->withAlert($alert);
  } 

  public function deleteAlert($id)
    {
    try {

        $terms=Alert::findOrfail($id);
        
        $terms->delete();

        $message="Weather Alert Deleted Successfully!"; 

        return redirect()->back()->withMessage($message);   
            
        } catch (Exception $e) {

           return redirect()->back()
                ->withErrors($e->getMessage());
        }
    } 
}
