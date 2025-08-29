<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\User;

class Search extends Component
{
    public $searchTerm;
    public $mayor;
    use WithPagination;

    public function render()
    {
        $searchTerm = '%'.$this->searchTerm.'%';
        $this->metrologistList = User::where(['user_type' => 3 ])->where('name', 'like', $searchTerm)->orWhere('email', 'like', $searchTerm)->whereNotIn('user_type',[1,2])->paginate(10);

        return view('livewire.search',['metrologistList' => $this->metrologistList]);
    }
}
