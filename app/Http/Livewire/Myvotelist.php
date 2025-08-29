<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use App\User;
use Livewire\Component;
use App\weathervote as votemodel;
use DB;
use DateTime;

class Myvotelist extends Component
{
    public $votes;
    public $filter;
    public $percentage;

    protected $listeners = ['refresh-me' => '$refresh'];

    public function mount()
    {
        $user=Auth::user();
        $this->votes = votemodel::with('precipitation')->where(['user_id' => $user->id])->orderBy('id', 'DESC')->get();

        $vote_count = votemodel::where(['user_id' => $user->id])->count();

        $vote_accu_count = votemodel::where(['user_id' => $user->id, 'vote_accurate' => 1])->count();

        if($vote_count > 0 && $vote_accu_count > 0){
            $this->percentage = $vote_accu_count/$vote_count * 100;
        }else{
            $this->percentage = 0;
        }
        
        /* $vote_count = votemodel::where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($monday, $friday))->count();

        $vote_accu_count = votemodel::where(['user_id' => $user->id, 'vote_accurate' => 1])->whereBetween(DB::raw('DATE(weatherdate)'), array($monday, $friday))->count();

        if($vote_accu_count > 0 && $vote_accu_count > 0){
            $percentage = $vote_accu_count/$vote_count * 100;
        }else{
            $percentage = null;
        } */
    }

    public function render()
    {
        // $user=Auth::user();
        // $votes = votemodel::with('precipitation')->where(['user_id' => $user->id])->orderBy('id', 'DESC')->get();
        return view('livewire.myvotelist');
    }

    public function updatedFilter()
    {
        // dd($this->filter);
        $user=Auth::user();
        switch ($this->filter) {
            case '0':
                $this->votes  = votemodel::with('precipitation')->where(['user_id' => $user->id])->orderBy('id', 'DESC')->get();

                $vote_count = votemodel::where(['user_id' => $user->id])->count();

                $vote_accu_count = votemodel::where(['user_id' => $user->id, 'vote_accurate' => 1])->count();

                if($vote_count > 0 && $vote_accu_count > 0){
                    $this->percentage = $vote_accu_count/$vote_count * 100;
                }else{
                    $this->percentage = 0;
                }$this->percentage = $vote_accu_count/$vote_count * 100;

                break;
            case '1':
                // $query->where('cat_id', $value);
                $monday = date('Y-m-d', strtotime('monday this week'));
                // $friday = date('Y-m-d', strtotime('friday this week'));
                $friday = date('Y-m-d');

                $this->votes  = votemodel::where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($monday, $friday))->get();

                $vote_count = votemodel::where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($monday, $friday))->count();

                $vote_accu_count = votemodel::where(['user_id' => $user->id, 'vote_accurate' => 1])->whereBetween(DB::raw('DATE(weatherdate)'), array($monday, $friday))->count();

                if($vote_count > 0 && $vote_accu_count > 0){
                    $this->percentage = $vote_accu_count/$vote_count * 100;
                }else{
                    $this->percentage = 0;
                }

                break;
            case '2':
                $currentDate = date('Y-m-d');
                $previousDate = date('Y-m-d', strtotime('-15 days', strtotime($currentDate)));

                $this->votes  = votemodel::where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($previousDate, $currentDate))->get();

                $vote_count = votemodel::where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($previousDate, $currentDate))->count();

                $vote_accu_count = votemodel::where(['user_id' => $user->id, 'vote_accurate' => 1])->whereBetween(DB::raw('DATE(weatherdate)'), array($previousDate, $currentDate))->count();

                if($vote_count > 0 && $vote_accu_count > 0){
                    $this->percentage = $vote_accu_count/$vote_count * 100;
                }else{
                    $this->percentage = 0;
                }

                break;
            case '3':
                $currentDate = date('Y-m-d');
                // $monthStartDate = date('Y-m-01');
                $monthStartDate = date('Y-m-d', strtotime('-30 days', strtotime($currentDate)));
                // $currentDate = date("Y-n-j", strtotime("last day of this month"));

                
                $this->votes  = votemodel::where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($monthStartDate, $currentDate))->get();

                $vote_count = votemodel::where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($monthStartDate, $currentDate))->count();

                $vote_accu_count = votemodel::where(['user_id' => $user->id, 'vote_accurate' => 1])->whereBetween(DB::raw('DATE(weatherdate)'), array($monthStartDate, $currentDate))->count();

                if($vote_count > 0 && $vote_accu_count > 0){
                    $this->percentage = $vote_accu_count/$vote_count * 100;
                }else{
                    $this->percentage = 0;
                }
                break;
        }
    }

    public function changeEvent()
    {
        $user=Auth::user();
        // $this->selectvalue = $value;
        // dd($this->filter);
        /* switch ($value) {
            case '0':
                $votes = votemodel::with('precipitation')->where(['user_id' => $user->id])->orderBy('id', 'DESC')->get();

                break;
            case '1':
                // $query->where('cat_id', $value);
                $monday = date('Y-m-d', strtotime('monday this week'));
                $friday = date('Y-m-d', strtotime('friday this week'));

                $votes = votemodel::where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($monday, $friday))->get();

                break;
            case '2':
                $currentDate = date('Y-m-d');
                $previousDate = date('Y-m-d', strtotime('-15 days', strtotime($currentDate)));
                $votes = votemodel::where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($previousDate, $currentDate))->get();
                break;
            case '3':
                $monthStartDate = date('Y-m-01');
                $currentDate = date('Y-m-d');

                $votes = votemodel::where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($monthStartDate, $currentDate))->get();
                break;
            } */

        // return view('livewire.myvotelist',['votes' => $votes]);
        // $this->reset();
        // $this->emit('refresh-me');
    }
}
