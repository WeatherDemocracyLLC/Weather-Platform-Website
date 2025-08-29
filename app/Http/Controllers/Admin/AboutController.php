<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Mail;
use Validator;
use App\About;
use Illuminate\Support\Facades\Session;

class AboutController extends Controller
{
    public function aboutList()
    {

    $about = About::all();  

    return view('admin.admin.about-us.about_list')->withAbout($about); 
    }

    public function addAboutForm(){

    return view('admin.admin.about-us.add_about');    
    }

    public function addAbout(Request $request)
    {
     try{

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required',
            'image' => 'mimes:jpeg,jpg,png,gif|max:10000',
            'status' => 'required',  
                
        ]);
   
            if($validator->fails())
            {
            return redirect()->back()->withErrors($validator)->withInput();
            }

        $about = new About();
        $about->title = $request->title;
        $about->content = $request->content;
        $about->status = $request->status;
        if ($request->hasFile('image')) 
        {

        $image = $request->file('image');

        $name = $image->getClientOriginalName();
        $destinationFolder = "public/images/about/";
        if(file_exists($destinationFolder.$name))
        {
        unlink($destinationFolder.$name);
        }
        $image->move($destinationFolder,$name);  
        $image ="public/images/about/".$name;
        $about->image=$image;
        } 
        $about->save();   
        return Redirect::to('admin/about_list')->withMessage("About Us Created Successfully."); 
            
        }catch(Exception $e){

        return redirect()->back()
            ->withErrors($e->getMessage());
        }  
    }

    public function editAbout(Request $request, $id)
    {
        try{
           
           $about = About::query()->where(['id' => $id])->first();
          
           return view('admin.admin.about-us.update_about')->withAbout($about);
            
           }catch(Exception $e){

            return redirect()->back()
            ->withErrors($e->getMessage());
        }  
    }

    public function updateAbout(Request $request)
    {
        try{

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required',
            'image' => 'mimes:jpeg,jpg,png,gif|max:10000',
            'status' => '',  
                
        ]);
   
            if($validator->fails())
            {
            return redirect()->back()->withErrors($validator)->withInput();
            }
          
        $about = About::findOrfail($request->id); 
        $about->title = $request->title;
        $about->content = $request->content;
        $about->status = $request->status;
        if ($request->hasFile('image')) 
        {

        $image = $request->file('image');

        $name = $image->getClientOriginalName();
        $destinationFolder = "public/images/about/";
        if(file_exists($destinationFolder.$name))
        {
        unlink($destinationFolder.$name);
        }
        $image->move($destinationFolder,$name);  
        $image ="public/images/about/".$name;
        $about->image=$image;
        } 
        $about->save();
          
        return Redirect::to('admin/about_list')->withMessage("About Updated Successfully."); 
            
        }catch(Exception $e){

        return redirect()->back()
            ->withErrors($e->getMessage());
        }
    }


    public function deleteAbout($id)
    {
    try {

        $about=About::findOrfail($id);
        
        $about->delete();

        $message="About Us Deleted Successfully!"; 

        return redirect()->back()->withMessage($message);   
            
        } catch (Exception $e) {

           return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }

    public function aboutDeactive(Request $request, $id)
    {
        try {
            if (About::where('id', $id)->update(['status' => 0])) {
                Session::flash('success', "Status has beed successfully changed.");

                    return redirect('admin/about_list');
                }
            } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
            }
    }


    public function aboutActive(Request $request, $id)
    {

        try {
            if (About::where('id', $id)->update(['status' => 1])) {
                Session::flash('success', "Status has beed successfully changed.");
                    return redirect('admin/about_list');
                }  
            } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }  
    }
}
