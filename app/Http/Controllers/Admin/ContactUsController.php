<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Contactus;

class ContactUsController extends Controller
{

    public function contactUs()
    {
    $contact= ContactUs::all();
    return view('admin.admin.contact.contact_us')->withContact($contact);
    }

    public function deleteContact($id)
    {
    try{
        $contact=ContactUs::findOrfail($id);
        
        $contact->delete();

        $message="Data Deleted Successfully!";

        return redirect()->back()->withMessage($message);
        } catch (Exception $e) {

           return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }
}