<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Mail;
use Validator;
use App\PrivacyPolicy;
use Illuminate\Support\Facades\Session;

class PrivacPolicyController extends Controller
{

    public function privacyPolicyList()
    {
        $policy = PrivacyPolicy::all();

        return view('admin.admin.privacy-policy.privacy_and_policy_list')->withPolicy($policy);
    }

    public function addPrivacyPolicyForm()
    {
        return view('admin.admin.privacy-policy.add_privacy_and_policy');
    }

    public function addPrivacyPolicy(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'content' => 'required',
                'image' => 'mimes:jpeg,jpg,png,gif|max:10000',
                'status' => '',

            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $policy = new PrivacyPolicy();
            $policy->title = $request->title;
            $policy->content = $request->content;
            $policy->status = $request->status;
            if ($request->hasFile('image')) {

                $image = $request->file('image');

                $name = $image->getClientOriginalName();
                $destinationFolder = "public/images/about/";
                if (file_exists($destinationFolder . $name)) {
                    unlink($destinationFolder . $name);
                }
                $image->move($destinationFolder, $name);
                $image = "public/images/about/" . $name;
                $policy->image = $image;
            }
            $policy->save();
            return Redirect::to('admin/privacy_and_policy_list')->withMessage("Privacy And Policy Created Successfully.");
        } catch (Exception $e) {

            return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }

    public function editPrivacyPolicy(Request $request, $id)
    {
        try {

            $policy = PrivacyPolicy::query()->where(['id' => $id])->first();

            return view('admin.admin.privacy-policy.update_privacy_and_policy')->withPolicy($policy);
        } catch (Exception $e) {

            return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }


    public function updatePrivacyPolicy(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'content' => 'required',
                'image' => 'mimes:jpeg,jpg,png,gif|max:10000',
                'status' => '',

            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $policy = PrivacyPolicy::findOrfail($request->id);
            $policy->title = $request->title;
            $policy->content = $request->content;
            $policy->status = $request->status;

            // dd($request->all());
            /* if ($request->hasFile('image')) {

                $image = $request->file('image');

                $name = $image->getClientOriginalName();
                $destinationFolder = "public/images/about/";
                if (file_exists($destinationFolder . $name)) {
                    unlink($destinationFolder . $name);
                }
                $image->move($destinationFolder, $name);
                $image = "public/images/about/" . $name;
                $policy->image = $image;
            } */
            $policy->save();

            return Redirect::to('admin/privacy_and_policy_list')->withMessage("Privacy And Policy Updated Successfully.");
        } catch (Exception $e) {

            return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }


    public function deletePrivacyPolicy($id)
    {
        try {

            $policy = PrivacyPolicy::findOrfail($id);

            $policy->delete();

            $message = "Privacy And Policy Deleted Successfully!";

            return redirect()->back()->withMessage($message);
        } catch (Exception $e) {

            return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }

    public function privacyPolicyDeactive(Request $request, $id)
    {
        try {
            if (PrivacyPolicy::where('id', $id)->update(['status' => 0])) {
                Session::flash('success', "Status has beed successfully changed.");

                return redirect('admin/privacy_and_policy_list');
            }
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }
    }


    public function privacyPolicyActive(Request $request, $id)
    {

        try {
            if (PrivacyPolicy::where('id', $id)->update(['status' => 1])) {
                Session::flash('success', "Status has beed successfully changed.");
                return redirect('admin/privacy_and_policy_list');
            }
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }
    }
}
