<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\CopmpanyApi;
use App\Models\User;
use Kavoshgaran\Services\NotificationService;
use Kavoshgaran\Validators\Mobile;
use Livewire\Component;

class AddAPI extends Component
{
    public $api;
    public $start_date = '';
    public $expire_date = '';
    public $contact_mobile = '';

    protected $listeners = ['setStartDate', 'setExpireDate'];

    protected $rules = [

        'api.name' => 'required|string|min:3|max:200',
        'api.tel' => 'required|string',
        'api.contact_mobile' => 'required|mobile',
        'api.contact_name' => 'nullable|string|min:3|max:100',
    ];

    public function mount()
    {
        $this->api = new CopmpanyApi();
        $this->api->start_date = date('Y-m-d');
        $this->api->expire_date = date('Y-m-d');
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

        $mobile = Mobile::refactor(en_num($this->api->contact_mobile));

        $this->api->start_date = $this->start_date;
        $this->api->expire_date = $this->expire_date;
        $this->api->contact_mobile = $mobile;
        $this->api->key = CopmpanyApi::generateKey();

        $this->api->save();

        $user = User::getOrCreateUserRecord($mobile);

        NotificationService::welcomeNewUser($user);
        NotificationService::loginInfo($user);

        NotificationService::informAdminAboutNewApi($this->api);

        $this->redirectRoute('nAdmin.apis');
    }

    public function render()
    {
        return view('livewire.admin.forms.add-api')
            ->layout('layouts.tailwind-admin');
    }
}
