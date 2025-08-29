<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Mail;
use Validator;
use App\TermsAndCondition;
use Illuminate\Support\Facades\Session;

class TermAndConditionController extends Controller
{
    public function termConditionList(){

        $terms=TermsAndCondition::all();
        return view('admin.admin.term-and-condition.term_and_condition_list')->withTerms($terms);
    }

    

    public function addtermConditionForm()
    {
       return view('admin.admin.term-and-condition.add_term_and_condition');
    }

   
    public function addtermCondition(Request $request)
    {
        try{
            $rules=array(
       'title' => 'required',
       'content' => 'required',
       'image' => 'mimes:jpeg,jpg,png,gif|max:10000',
       'status' => 'required',
        );

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails())
        {
        return redirect()->back()->withErrors($validator)->withInput();
        }
          
        $terms = new TermsAndCondition();
        $terms->title = $request->title;
        $terms->content = $request->content;
        $terms->status = $request->status;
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
        $terms->image=$image;
        } 
        $terms->save();
          
        return Redirect::to('admin/term_and_condition_list')->withMessage("Terms & Conditions Created Successfully."); 
            
        }catch(Exception $e){

        return redirect()->back()
            ->withErrors($e->getMessage());
        }
    }

    public function editTermCondition(Request $request, $id)
    {
        try{
           
           $terms = TermsAndCondition::query()->where(['id' => $id])->first();
          
           return view('admin.admin.term-and-condition.update_term_and_condition')->withTerms($terms);
            
           }catch(Exception $e){

            return redirect()->back()
            ->withErrors($e->getMessage());
        }  
    }

    public function updateTermCondition(Request $request)
    {
        try{
            $rules=array(
       'title' => 'required',
       'content' => 'required',
       'image' => 'mimes:jpeg,jpg,png,gif|max:10000',
       'status' => 'required',
        );

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails())
        {
        return redirect()->back()->withErrors($validator)->withInput();
        }
          
        $terms = TermsAndCondition::findOrfail($request->id); 
        $terms->title = $request->title;
        $terms->content = $request->content;
        $terms->status = $request->status;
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
        $terms->image=$image;
        } 
        $terms->save();
          
        return Redirect::to('admin/term_and_condition_list')->withMessage("Terms & Conditions Updated Successfully."); 
            
        }catch(Exception $e){

        return redirect()->back()
            ->withErrors($e->getMessage());
        }
    }

    public function deleteTermCondition($id)
    {
    try {

        $terms=TermsAndCondition::findOrfail($id);
        
        $terms->delete();

        $message="Terms & Conditions Deleted Successfully!"; 

        return redirect()->back()->withMessage($message);   
            
        } catch (Exception $e) {

           return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }

    public function termConditionDeactive(Request $request, $id)
    {
        try {
            if (TermsAndCondition::where('id', $id)->update(['status' => 0])) {
                Session::flash('success', "Status has beed successfully changed.");

                    return redirect('admin/term_and_condition_list');
            }
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }
    }


    public function termConditionActive(Request $request, $id)
    {

        try {
            if (TermsAndCondition::where('id', $id)->update(['status' => 1])) {
                Session::flash('success', "Status has beed successfully changed.");
                    return redirect('admin/term_and_condition_list');
                }  
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect('users');
    }  
}


}
