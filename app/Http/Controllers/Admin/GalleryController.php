<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Mail;
use Validator;
use App\Gallery;
use Illuminate\Support\Facades\Session;

class GalleryController extends Controller
{
    public function galleryList()
    {
    $gallery = Gallery::all();

    return view('admin.admin.gallery.gallery_list')->withGallery($gallery);
    }

    public function addGalleryForm()
    {
    return view('admin.admin.gallery.add_gallery');
    }

    public function addGallery(Request $request)
    {
     try{

        $validator = Validator::make($request->all(), [
            'image' => 'mimes:jpeg,jpg,png,gif|required|max:10000',
            'status' => '',  
                
        ]);
   
            if($validator->fails())
            {
            return redirect()->back()->withErrors($validator)->withInput();
            }

        $gallery = new Gallery();
        $gallery->status = $request->status;
        if ($request->hasFile('image')) 
        {

        $image = $request->file('image');

        $name = $image->getClientOriginalName();
        $destinationFolder = "public/images/gallery/";
        if(file_exists($destinationFolder.$name))
        {
        unlink($destinationFolder.$name);
        }
        $image->move($destinationFolder,$name);  
        $image ="public/images/gallery/".$name;
        $gallery->image=$image;
        } 
        $gallery->save();   
        return Redirect::to('admin/gallery_list')->withMessage("Gallery Created Successfully."); 
            
        }catch(Exception $e){

        return redirect()->back()
            ->withErrors($e->getMessage());
        }  
    }

    public function editGallery(Request $request, $id)
    {
        try{
           
           $gallery = Gallery::query()->where(['id' => $id])->first();
          
           return view('admin.admin.gallery.update_gallery')->withGallery($gallery);
            
           }catch(Exception $e){

            return redirect()->back()
            ->withErrors($e->getMessage());
        }  
    }

    public function updateGallery(Request $request)
    {
     try{

        $validator = Validator::make($request->all(), [
            'image' => 'mimes:jpeg,jpg,png,gif|max:10000',
            'status' => '',  
                
        ]);
   
            if($validator->fails())
            {
            return redirect()->back()->withErrors($validator)->withInput();
            }

        $gallery = Gallery::findOrfail($request->id);
        $gallery->status = $request->status;
        if ($request->hasFile('image')) 
        {

        $image = $request->file('image');

        $name = $image->getClientOriginalName();
        $destinationFolder = "public/images/gallery/";
        if(file_exists($destinationFolder.$name))
        {
        unlink($destinationFolder.$name);
        }
        $image->move($destinationFolder,$name);  
        $image ="public/images/gallery/".$name;
        $gallery->image=$image;
        } 
        $gallery->save();   
        return Redirect::to('admin/gallery_list')->withMessage("Gallery Updated Successfully."); 
            
        }catch(Exception $e){

        return redirect()->back()
            ->withErrors($e->getMessage());
        }  
    }

    public function deleteGallery($id)
    {
    try {

        $gallery=Gallery::findOrfail($id);
        
        $gallery->delete();

        $message="Gallery Deleted Successfully!"; 

        return redirect()->back()->withMessage($message);   
            
        } catch (Exception $e) {

           return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }

    public function galleryDeactive(Request $request, $id)
    {
        try {
            if (Gallery::where('id', $id)->update(['status' => 0])) {
                Session::flash('success', "Status has beed successfully changed.");

                    return redirect('admin/gallery_list');
                }
            } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
            }
    }


    public function galleryActive(Request $request, $id)
    {

        try {
            if (Gallery::where('id', $id)->update(['status' => 1])) {
                Session::flash('success', "Status has beed successfully changed.");

                    return redirect('admin/gallery_list');
                }  
            } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }  
    }
}
