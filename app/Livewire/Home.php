<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Home extends Component
{
    #[Computed()]
    public function users()
    {
        return User::all();
    }

    public function render()
    {
        return view('livewire.home');
    }
}
