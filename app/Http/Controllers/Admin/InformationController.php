<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator;
use Exception;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\Information;
use App\page_contents;

class InformationController extends Controller
{
    public function informationList()
    {
        $information = Information::all();
        return view('admin.admin.information.information_list')->withInformation($information);
    }

    public function informationForm()
    {
        return view('admin.admin.information.add_information');
    }

    public function addInformation(Request $request)
    { 
    try{
        
        $validator = Validator::make($request->all(),[
        
        'title'=> '',
        'content' => 'required',
        'status' => 'required',

        ]);

        if ($validator->fails()) {
            
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $information = new Information();
        $information->title = $request->title;
        $information->content = $request->content;
        $information->status = $request->status;
        $information->save();

        return Redirect::to('admin/information_list')->withMessage("Information Created Successfully.");

        }catch(Exception $e){

            return redirect()->back()->withErrors($e->getMessage());
        }
        
    }


    public function editInformation(Request $request,$id)
    {
        try{

        $information = Information::query()->where(['id'=>$id])->first();
        
        return view('admin.admin.information.update_information')->withInformation($information);   
        }catch(Exception $e){

            return redirect()->back()->
            withErrors($e->getMessage());
        }

    }


    public function updateInformation(Request $request)
    {
        try{

            $validator = Validator::make($request->all(),[

            'title' => '',
            'content' => 'required',
            'status' => '',  

            ]);

            if ($validator->fails()) 
            {
               return redirect()->back()->withErrors($validator)->withInput();
            }

            $information = Information::findOrfail($request->id);
            $information->title = $request->title;
            $information->content = $request->content;
            $information->status = $request->status;
            $information->save();

            return Redirect::to('admin/information_list')->withMessage("Gallery Updated Successfully."); 
        }catch(Exception $e){

            return redirect()->back()
            ->withErrors($e->getMessage());
        }

    }

    public function deleteInformation($id)
    {
        try{

            $information = Information::findOrfail($id);
            $information->delete();

            $message="Information Deleted Successfully!";

            return redirect()->back()->withMessage($message);
        }catch(Exception $e){

            return redirect()->back()
            ->withErrors($e->getMessage());
        }

    }


    public function informationDeactive(Request $request, $id)
    {
        try {
            if (Information::where('id', $id)->update(['status' => 0])) {
                Session::flash('success', "Status has beed successfully changed.");

                    return redirect('admin/information_list');
                }
            } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
            }
    }


    public function informationActive(Request $request, $id)
    {

        try {
            if (Information::where('id', $id)->update(['status' => 1])) {
                Session::flash('success', "Status has beed successfully changed.");

                    return redirect('admin/information_list');
                }  
            } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }  
    }


    public function page_contents(Request $request)
    {
        try {
            

            Session::flash('success', "Status has beed successfully changed.");

            return redirect('admin/information_list');

        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }
    }

    public function pageContentForm()
    {
        return view('admin.admin.add_page_content');
    }

    public function addPageContent(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email' => 'email',
        ]);

        if ($validator->fails()) 
        {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $count = page_contents::count();

        if($count > 0){
            return redirect()->back()->withErrors("You already have information in database. please remove old infortion if you trying to insert new one!")->withInput();
        }

        $res = page_contents::create([
            'email'         => $request->get('email'),
            'phone'         => $request->get('phone'),
            'address'       => $request->get("address")
        ]);

        if($res){
            Session::flash('success', "Content added successfully.");

            return redirect('admin/page_content_list');
        }
    }

    public function PageContentList()
    {
        $page_contents = page_contents::first();
        return view('admin.admin.add_page_content_list',compact('page_contents'));
    }

    public function PageContentEditForm($id)
    {
        $page_contents = page_contents::find($id);

        return view('admin.admin.edit_page_content',compact('page_contents'));
    }

    public function PageContentEdit(Request $request)
    {
        $page_contents = page_contents::find($request->id);

        $page_contents->email       =   $request->email;
        $page_contents->address     =   $request->address;
        $page_contents->phone       =   $request->phone;

        if($page_contents->save()){
            Session::flash('success', "Content updated successfully.");

            return redirect('admin/page_content_list');
        }
    }
}
