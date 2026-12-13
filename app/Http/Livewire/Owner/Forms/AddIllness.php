<?php

namespace App\Http\Livewire\Owner\Forms;

use Livewire\Component;

class AddIllness extends Component
{
    public $image;
    public $title;
    public $description;
    protected $rules = [

//        'title' => 'required|min:3|max:500',
        'image' => 'nullable|image|max:10240',
    ];

    public function store()
    {
        session()->flash('error', 'با عرض پوزش این قسمت در دست تدوین می باشد.');

    }


    public function render()
    {
        return view('livewire.owner.forms.add-illness')->layout('layouts.tailwind-owner');
    }
}
