<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Mail;
use Validator;
use App\OurNetwork;
use Illuminate\Support\Facades\Session;

class OurNetworkController extends Controller
{
    public function ourNetworkList()
    {
    $network = OurNetwork::all();

    return view('admin.admin.our-network.our_network_list')->withNetwork($network);

    }

    public function ourNetworkForm()
    {
    
    return view('admin.admin.our-network.add_our_network');
    }

    public function addOurNetwork(Request $request){

        try{

            $validator = Validator::make($request->all(), [
            'image' => 'mimes:jpeg,jpg,png,gif|required|max:10000',
            'status' => '',  
                
        ]);
   
            if($validator->fails())
            {
            return redirect()->back()->withErrors($validator)->withInput();
            }
       
        $network = new OurNetwork();
        $network->status = $request->status;
        if ($request->hasFile('image')) 
        {

        $image = $request->file('image');

        $name = $image->getClientOriginalName();
        $destinationFolder = "public/images/network/";
        if(file_exists($destinationFolder.$name))
        {
        unlink($destinationFolder.$name);
        }
        $image->move($destinationFolder,$name);  
        $image ="public/images/network/".$name;
        $network->image=$image;
        } 
        $network->save();   
        return Redirect::to('admin/our_network_list')->withMessage("Our Network Created Successfully."); 
            
        }catch(Exception $e){

        return redirect()->back()
            ->withErrors($e->getMessage());
        }  
    }

    public function editOurNetwork(Request $request, $id)
    {
        try{
           
           $network = OurNetwork::query()->where(['id' => $id])->first();
          
           return view('admin.admin.our-network.update_our_network')->withNetwork($network);
            
           }catch(Exception $e){

            return redirect()->back()
            ->withErrors($e->getMessage());
        }  
    }

    public function updateOurNetwork(Request $request)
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
       
        $network = OurNetwork::findOrfail($request->id);
        $network->status = $request->status;
        if ($request->hasFile('image')) 
        {

        $image = $request->file('image');

        $name = $image->getClientOriginalName();
        $destinationFolder = "public/images/network/";
        if(file_exists($destinationFolder.$name))
        {
        unlink($destinationFolder.$name);
        }
        $image->move($destinationFolder,$name);  
        $image ="public/images/network/".$name;
        $network->image=$image;
        } 
        $network->save();   
        return Redirect::to('admin/our_network_list')->withMessage("Our Network Updated Successfully."); 
            
        }catch(Exception $e){

        return redirect()->back()
            ->withErrors($e->getMessage());
        }  
    }

    public function deleteOurNetwork($id)
    {
    try {

        $network=OurNetwork::findOrfail($id);
        
        $network->delete();

        $message="Our Network Deleted Successfully!"; 

        return redirect()->back()->withMessage($message);   
            
        } catch (Exception $e) {

           return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }

    public function ourNetworkDeactive(Request $request, $id)
    {
        try {
            if (OurNetwork::where('id', $id)->update(['status' => 0])) {
                Session::flash('success', "Status has beed successfully changed.");

                    return redirect('admin/our_network_list');
                }
            } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
            }
    }


    public function ourNetworkActive(Request $request, $id)
    {

        try {
            if (OurNetwork::where('id', $id)->update(['status' => 1])) {
                Session::flash('success', "Status has beed successfully changed.");

                    return redirect('admin/our_network_list');
                }  
            } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }  
    }
  
}
