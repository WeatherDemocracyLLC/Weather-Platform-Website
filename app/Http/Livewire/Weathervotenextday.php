<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\precipitation;
use App\weathervote as votemodel;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DateTime;
class Weathervotenextday extends Component
{
    public $is_temp;

    public $temp_value;

    public $precipitation_id;

    public $precipitation;
    // protected $rules = [
    //     'temp' => 'required',
    //     'temp_value' => 'required',
    //     'precipitation' => 'required',
    // ];
    private function resetInput()
    {
        $this->is_temp = null;
        $this->temp_value = null;
        $this->precipitation_id = null;
    }

    public function mount()
    {
        $this->precipitation=precipitation::get();
    }
   
    public function submit() {
        $user=Auth::user();
        $this->city_code = $user->city_code;
        if($user!=null){
        $validatedData = $this->validate( [
            'is_temp' => 'required',
            'temp_value' => 'required',
            'precipitation_id' => 'required',
        ],
        [
            'is_temp.required' => ' The is Temprature field is required.',
            'temp_value.required' => ' The is Temprature value is required.',
            'precipitation_id.required' => ' The Precipitation field is required. '
        ]);

        $dateaftertommorow = new DateTime('tomorrow + 1day');            
        $dateofaftertommorow = $dateaftertommorow->format('Y-m-d');
        $dt = Carbon::now()->addDay(2);
        $dd = $dt->toDateString();
        
        /* min/max weather code start */

            $userip = $_SERVER['REMOTE_ADDR'];
           
            $weatherkey = env('WEATHER_KEY');
            /* $url = "http://dataservice.accuweather.com/locations/v1/cities/ipaddress?apikey=$weatherkey&q=$userip&language=en&details=true";
            

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            //for debug only!
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $resp = curl_exec($curl);

            $json_response = json_decode($resp);

            $location_key = isset($json_response->Key) ? $json_response->Key : '0';

            curl_close($curl); */


            // $url = "http://dataservice.accuweather.com/currentconditions/v1/$location_key?apikey=$weatherkey&details=true";
            // $url = "https://dataservice.accuweather.com/forecasts/v1/daily/5day/$location_key?apikey=$weatherkey&language=en-us&details=true&metric=true";
            $url = "https://dataservice.accuweather.com/forecasts/v1/daily/5day/".$this->city_code."?apikey=$weatherkey&language=en-us&details=true&metric=true";

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            //for debug only!
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $resp = curl_exec($curl);
            $weather_result = json_decode($resp);
            
            curl_close($curl);
            // return $weather_result;

        /* min/max weather code start */

        // if($request->input('weatherdate') == $dateofaftertommorow){
            $voteDotm = votemodel::where(['weatherdate' => $dd , 'user_id' =>  $user->id])->whereDate('created_at', '=', date('Y-m-d'))->count();

            if($voteDotm > 0){
                session()->flash('error', 'You already vote for date after tommorow!');
                // return response()->json(['success'=>true,'message'=> 'You already vote for date after tommorow!','code'=>200]);
            }else{

                if ($dd == $dateofaftertommorow) {

                    /* $temprature = round($weather_result->DailyForecasts[1]->Temperature->Minimum->Value);
                    $minueone   = $temprature-1;
                    $minuetwo   = $temprature-2;
                    $plusone    = $temprature+1;
                    $plustwo    = $temprature+2; */

                    if($this->is_temp == 1){
                        /* if($this->temp_value == round($weather_result->DailyForecasts[2]->Temperature->Minimum->Value)){
                            $vote_accurate = 1;
                        }else{
                            $vote_accurate = 2;
                        } */

                        $max_temprature = round($weather_result->DailyForecasts[1]->Temperature->Maximum->Value);
                        $minueone   = $max_temprature-1;
                        $minuetwo   = $max_temprature-2;
                        $plusone    = $max_temprature+1;
                        $plustwo    = $max_temprature+2;

                        if ($minuetwo <= $this->temp_value && $this->temp_value <= $plustwo) {
                            $vote_accurate = 1;
                        }else{
                            $vote_accurate = 2;
                        }


                    }else{
                        /* if($this->temp_value == round($weather_result->DailyForecasts[2]->Temperature->Maximum->Value)){
                            $vote_accurate = 1;
                        }else{
                            $vote_accurate = 2;
                        } */

                        $min_temprature = round($weather_result->DailyForecasts[1]->Temperature->Minimum->Value);
                        $minueone   = $min_temprature-1;
                        $minuetwo   = $min_temprature-2;
                        $plusone    = $min_temprature+1;
                        $plustwo    = $min_temprature+2;

                        if ($minuetwo <= $this->temp_value && $this->temp_value <= $plustwo) {
                            $vote_accurate = 1;
                        }else{
                            $vote_accurate = 2;
                        }
                    }
                }

                votemodel::create([
                    'is_temp'=>$this->is_temp,
                    'temp_value'=>$this->temp_value,
                    'precipitation_id'=>$this->precipitation_id,
                    'user_id'=>$user->id,
                    'weatherdate'=>Carbon::now()->addDay(2),
                    'max_weather' => round($weather_result->DailyForecasts[2]->Temperature->Maximum->Value),
                    'min_weather' => round($weather_result->DailyForecasts[2]->Temperature->Minimum->Value),
                    'vote_accurate' => $vote_accurate  
        
                ]);
                session()->flash('message', 'Voted successfully.');
            }
        // }

        $this->resetInput();
    }else{
        redirect('/login'); 
    }
        
    }
    public function render()
    {
        return view('livewire.weathervotenextday');
    }
}
