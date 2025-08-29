<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\precipitation;
use App\weathervote as votemodel;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DateTime;

// php artisan make:livewire ForgetPassword
class Weathervote extends Component
{
    public $is_temp;
    public $temp_value;
    public $precipitation_id;
    public $precipitation;
    public $vote_accurate;
    // public $isDisabled = false;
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
        $this->city_code = null;
        // $this->isDisabled = false;
    }

    public function mount()
    {
        $this->precipitation=precipitation::get();
    }

    public function refreshComponent() {
        $this->render();
        // $this->update = !$this->update;
        // $this->is_temp = null;
        // $this->temp_value = null;
        // $this->precipitation_id = null;
    }

    public function submit() {
        $user=Auth::user();
        $this->city_code = $user->city_code;
        // dd($user);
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

            $datetime = new DateTime('tomorrow');
            $dateoftommorow =  $datetime->format('Y-m-d');

            $dateaftertommorow = new DateTime('tomorrow + 1day');            
            $dateofaftertommorow = $dateaftertommorow->format('Y-m-d');
            $dt = Carbon::now()->addDay();
            $dd = $dt->toDateString();
    
            /* $weathervote = new votemodel();
            $weathervote->is_temp = $this->is_temp;
            $weathervote->temp_value = $this->temp_value;
            $weathervote->precipitation_id = $this->precipitation_id;
            $weathervote->user_id = $user->id;
            $weathervote->weatherdate = $dd; */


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

           
            // if($request->input('weatherdate') == $dateoftommorow){
                $voteTm = votemodel::where(['weatherdate' => $dd , 'user_id' =>  $user->id])->whereDate('created_at', '=',  date('Y-m-d') )->count();
                $voteTm1 = votemodel::where(['weatherdate' => $dd , 'user_id' =>  $user->id])->count();
                
                if($voteTm > 0){
                    session()->flash('error', 'You already vote for tommorow!');
                }elseif($voteTm1 > 0){
                        session()->flash('error', 'You already vote for today!');
                }else{

                    if ($dd == $dateoftommorow) {

                        if($this->is_temp == 1){
                            // high temp vote
                            
                            /* if($this->temp_value == round($weather_result->DailyForecasts[1]->Temperature->Minimum->Value)){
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
                            /* if($this->temp_value == round($weather_result->DailyForecasts[1]->Temperature->Maximum->Value)){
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

                    
                    $data = votemodel::create([
                        'is_temp'=>$this->is_temp,
                        'temp_value'=>$this->temp_value,
                        'precipitation_id'=>$this->precipitation_id,
                        'user_id'=>$user->id,
                        'weatherdate'=>Carbon::now()->addDay(),
                        'max_weather' => round($weather_result->DailyForecasts[1]->Temperature->Maximum->Value),
                        'min_weather' => round($weather_result->DailyForecasts[1]->Temperature->Minimum->Value),
                        'vote_accurate' => $vote_accurate                        
                    ]);
                    session()->flash('message', 'Voted successfully.');
                }
           
            $this->resetInput();
            // return redirect()->to('/user/dashboard');
            // $this->emit('refreshProducts');
            // redirect()->to('/user/dashboard');
        }else{
           redirect('/login'); 
        }
    }
    public function render()
    {
        return view('livewire.weathervote');
    }
}
