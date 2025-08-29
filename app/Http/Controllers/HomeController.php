<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Cart;
use DB;
use App\User;
use App\About;
use App\Gallery;
use App\page_contents;
use App\Contactus;
use App\OurNetwork;
use Validator;
use Response;
use Session;
use Redirect;
use App\butterflies_types;

class HomeController extends Controller
{
    // public function __construct(){
    //     $this->middleware('auth');
    // }
    public function index()
    {

        /* $url = 'https://bing-news-search1.p.rapidapi.com/news?safeSearch=Off&textFormat=Raw';

        $headers = array(
            'X-BingApis-SDK: true',
            'X-RapidAPI-Key: 9d35100f47msh8c8f1ff884860a4p153dd5jsn595cd3b79433',
            'X-RapidAPI-Host: bing-news-search1.p.rapidapi.com'
        );

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        $json = json_decode($response, true); */

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://weather338.p.rapidapi.com/news/list?offset=0&limit=10",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "X-RapidAPI-Host: weather338.p.rapidapi.com",
                "X-RapidAPI-Key: 8bf9c6ba60msha6bf0420ff39563p137db7jsn9bae606fee8a"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        /*  if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            echo $response;
        } */

        $json = json_decode($response, true);
        
        /* print_r($json);
        die;
         */
        $data = page_contents::first();
        $image = Gallery::get();

        $welcome_section = About::where(['title' => 'welcome_section'])->first();

        return view('home', compact('data', 'json', 'image', 'welcome_section'));
    }

    public function about_us()
    {
        $welcome_section = About::where(['title' => 'welcome_section'])->first();
        $data = page_contents::first();
        $our_network = OurNetwork::all()->where('status',1);
        //dd($our_network);
        return view('about_us', compact('welcome_section','data','our_network'));
    }

    public function contact_us()
    {
        $data = page_contents::first();
        $welcome_section = About::where(['title' => 'welcome_section'])->first();
        return view('contact_us', compact('data','welcome_section'));
    }

    public function gallery()
    {
        $image = Gallery::get();
        $data = page_contents::first();
        $welcome_section = About::where(['title' => 'welcome_section'])->first();
        return view('gallery', compact('image', 'data','welcome_section'));
    }

    public function login()
    {
        $data = page_contents::first();
        $welcome_section = About::where(['title' => 'welcome_section'])->first();
        return view('login', compact('data','welcome_section'));
    }

    public function vote_now()
    {
        $data = page_contents::first();
        $welcome_section = About::where(['title' => 'welcome_section'])->first();
        return view('vote_now', compact('data'));
    }

    public function otpverify(Request $request)
    {
        if ($request->has('user')) {
            $qry = $request->query('user');
            $querystring = Crypt::decryptString($qry);
        }
        //dd($querystring );
        $user = User::find($querystring);
        $user_email = $user->email;

        $expiryTime = Carbon::parse($user->verify_otp_timestamp)->addMinutes(1);

        if(Carbon::now() > $expiryTime->isFuture()){
            $otp_expire = 1;
        }else{
            $otp_expire = 0;
        }

        // die("otp_expire");

        $data = page_contents::first();

        return view('otp', compact('querystring', 'user_email', 'otp_expire'));
    }

    public function privacy_policy()
    {
        $data = page_contents::first();
        $details = DB::table('privacy_policies')->where('title','Privacy Policy')->first();
        $welcome_section = About::where(['title' => 'welcome_section'])->first();
        return view('privacy_policy', compact('data','details','welcome_section'));
    }

    public function register()
    {
        $data = page_contents::first();
        $welcome_section = About::where(['title' => 'welcome_section'])->first();
        return view('register', compact('data','welcome_section'));
    }

    public function badgeSelection(Request $request)
    {
        if ($request->has('user')) {
            $qry = $request->query('user');
            $querystring = Crypt::decryptString($qry);
        }

        $user = User::find($querystring);
        $butterflies_types = butterflies_types::where(['butterflies_type' => 1])->get();
        $data = page_contents::first();
        $welcome_section = About::where(['title' => 'welcome_section'])->first();
        return view('badge-selection', compact('user', 'butterflies_types', 'data','welcome_section'));
    }

    public function badgeSelectionSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'select_butterfly'          => 'required',
        ]);

        // dd($validator->errors()->first());

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors()->first());
        }

        try {
            $butterfly = User::where(['id' => $request->user_id])->update(['select_butterfly' => $request->select_butterfly]);

            if ($butterfly) {
                return redirect('/user/dashboard');
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function term_conditions()
    {
        $data = page_contents::first();
        // dd($data);
        $details = DB::table('terms_and_conditions')->where('title','Terms & Conditions')->first();
        $welcome_section = About::where(['title' => 'welcome_section'])->first();
        return view('term_conditions', compact('data','details','welcome_section'));
    }


    public function contact_submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required',
            'phone_number'  => 'required|max:15',
            'email'         => 'required|email',
            'message'       => 'required',
            'g-recaptcha-response' => 'recaptcha',
        ],[
            'g-recaptcha-response.recaptcha' => 'Needs to verify that you are not robot.'
        ]);
        
        
        if ($validator->fails()) {
            return redirect('contact_us')->withErrors($validator)->withInput();
        }
        
        try {
            $contacts = Contactus::create($request->all());
            return redirect()->back()->with('success', 'Thanks for your message! We will get back to you soon!');
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function homepage(Request $request)
    {
        $weatherkey = env('WEATHER_KEY');

        // dd($request->all());

        $url = "http://dataservice.accuweather.com/locations/v1/cities/geoposition/search?apikey=$weatherkey&q=$request->latitude,$request->longitude&language=en&details=true";


        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);

        $json_response = json_decode($resp);

        if ($json_response) {
            $full_address = $json_response->LocalizedName . ',' . $json_response->AdministrativeArea->LocalizedName . ',' . $json_response->Country->LocalizedName;
        } else {
            $full_address = '';
        }


        $full_address = $json_response->LocalizedName;

        $location_key = isset($json_response->Key) ? $json_response->Key : '0';


        curl_close($curl);

        $url = "http://dataservice.accuweather.com/currentconditions/v1/$location_key?apikey=$weatherkey&details=true";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        $weatherreport = json_decode($resp);
        if (isset($weatherreport->Code))
            $this->weather_result =  '';
        else
            $this->weather_result =  $weatherreport;

        $this->full_address =  $full_address;

        curl_close($curl);

        return $weatherreport[0]->Temperature->Metric->Value;
    }
}
