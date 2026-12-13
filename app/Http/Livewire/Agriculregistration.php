<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Agriculregistration extends Component
{
    public $name = '';
    public $last_name = '';
    public $national_code = null;
    public $madrak = null;
    public $mobile = '';

    public function mount()
    {
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();


        $count = \App\Models\AgriculRegistration::query()->where('mobile', $this->mobile)->count();
        if ($count == 0) {
            \App\Models\AgriculRegistration::query()
                ->create([
                    'first_name' => $this->name,
                    'last_name' => $this->last_name,
                    'mobile' => $this->mobile,
                    'madrak' => $this->madrak,
                    'national_code' => $this->national_code,
                    'updated_at' => now(),
                    'created_at' => now(),

                ]);
        } else {
            session()->flash('error', 'شماره مورد وارد شده قبلا در سیستم ثبت شده است.');

        }

        $this->redirectRoute('home');
    }

    public function render()
    {
        return view('livewire.agriculregistration');
    }

    protected function getRules(): array
    {
        return [
            'name' => 'required|string',
            'last_name' => 'required|string',
            'mobile' => 'required|mobile|unique:agriculs,Mobile',
        ];
    }
}
