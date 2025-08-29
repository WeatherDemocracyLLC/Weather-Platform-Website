<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Post;
use Illuminate\Support\Facades\Session;

class PostManagementController extends Controller
{

    public function postList()
    {
    $post = Post::all(); 
     
    return view('admin.admin.post.post_list')->withPost($post);
    }


    public function deletePost($id){

        try {

        $post=Post::findOrfail($id);
        
        $post->delete();

        $message="Post Deleted Successfully!"; 

        return redirect()->back()->withMessage($message);   
            
        } catch (Exception $e) {

           return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }


    public function postDeactive(Request $request, $id)
    {
        try {
            if (Post::where('id', $id)->update(['is_active' => 2])) {
                Session::flash('success', "Status has beed successfully changed.");

                if (Post::find($id)) {
                    return redirect('admin/post_list');
                } 
            }
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }
    }

    public function postActive(Request $request, $id)
    {

        try {
            if (Post::where('id', $id)->update(['is_active' => 1])) {
                Session::flash('success', "Status has beed successfully changed.");
                if (Post::find($id)) {
                    return redirect('admin/post_list');
                }  
            }
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect('users');
    }  
} 

    
}
