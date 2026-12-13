<?php

namespace App\Http\Livewire\Auth;

use App\Rules\MobileExistsRule;
use Livewire\Component;

class Login extends Component
{
    public $mobile = '';

    public function mount()
    {
    }

    public function updated()
    {
        $this->validate();
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('layouts.tailwind-auth');
    }

    protected function getRules()
    {
        return [
            'mobile' => ['mobile', new MobileExistsRule],
        ];
    }
}
