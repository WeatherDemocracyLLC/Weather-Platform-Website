<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Month_mayor;
use App\User;
use Illuminate\Support\Facades\Auth;

class SearchMayor extends Component
{
    public $searchTerm;
    public $mayor;

    public function render()
    {
        $month = date("m", strtotime("first day of previous month"));
        $year = date('Y');
        $month_year =  "$year-$month";

        $searchTerm = '%'.$this->searchTerm.'%';
        $mayor = Month_mayor::with(array('mayor' => function ($query) use($searchTerm){
            $query->where('name', 'like', $searchTerm);
        }))->where(['is_mayor' => 1, 'month_year' => $month_year])->orderBy('id', 'desc')->get();
        $data = array();

        

        if(!empty($mayor)){

            foreach ($mayor as $key => $value) {
                if($value->mayor != null){
                    if($value->mayor->city == Auth::user()->city){
                        $data[] = $value;
                    }
                }else{
                    $data[] = '';
                }                
            }
    
            $this->mayor = $data;
        }

        return view('livewire.search-mayor',['mayor' => $this->mayor]);
    }
}
