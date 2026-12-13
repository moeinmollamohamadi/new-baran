<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\CopmpanyApi;
use Kavoshgaran\Validators\Mobile;
use Livewire\Component;

class EditAPI extends Component
{
    public $api;
    public $start_date = '';
    public $expire_date = '';

    protected $listeners = ['setStartDate', 'setExpireDate'];

    protected $rules = [

        'api.name' => 'required|string|min:3|max:200',
        'api.tel' => 'required|string',
        'api.contact_mobile' => 'required|mobile',
        'api.contact_name' => 'nullable|string|min:3|max:100',
    ];

    public function mount(CopmpanyApi $api)
    {
        $this->api = $api;
        $this->start_date = $api->start_date;
        $this->expire_date = $api->expire_date;
    }

    public function setStartDate($unix)
    {
        $this->start_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function setExpireDate($unix)
    {
        $this->expire_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function store()
    {
        $this->validate();

        $this->api->start_date = $this->start_date;
        $this->api->expire_date = $this->expire_date;
        $this->api->contact_mobile = Mobile::refactor($this->api->contact_mobile);

        $this->api->save();

        $this->redirectRoute('nAdmin.apis');
    }


    public function render()
    {
        return view('livewire.admin.forms.edit-api')
            ->layout('layouts.tailwind-admin');

    }
}
