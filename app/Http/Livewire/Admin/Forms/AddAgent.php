<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agent;
use App\Models\User;
use Illuminate\Validation\Rule;
use Kavoshgaran\Services\NotificationService;
use Kavoshgaran\Validators\Mobile;
use Livewire\Component;

class AddAgent extends Component
{
    public string $name = '';
    public string $mobile = '';
    public string $national_code = '';
    public string $address = '';
    public string $birthday;

    protected $listeners = ['setBirthday'];

    public function mount()
    {
        $this->birthday = (now())->format('Y-m-d');
    }

    public function updated()
    {
        $this->validate();
    }

    public function setBirthday($date)
    {
        $this->birthday = $date;
    }

    public function storeAgent()
    {
        $this->validate();

        $mobile = Mobile::refactor(en_num($this->mobile));

        $agent = Agent::query()->create([

            'Name_Lname' => $this->name,
            'Mobile' => $mobile,
            'Address' => $this->address,
            'BirthDay' => $this->birthday,
            'MelliCode' => $this->national_code,
        ]);

        $user = User::getOrCreateUserRecord($mobile);

        NotificationService::welcomeNewUser($user);
        NotificationService::loginInfo($user);

        NotificationService::informAdminAboutNewAgent($agent);

        $this->redirectRoute('nAdmin.edit-agent', $agent);
    }

    public function render()
    {

        return view('livewire.admin.forms.add-agent', [

        ])
            ->layout('layouts.tailwind-admin');

    }

    protected function getRules(): array
    {
        return [
            'name' => ['required', 'string',],
            'mobile' => ['required', 'mobile', Rule::unique('agents', 'Mobile')],
            'address' => ['required', 'string',],
            'birthday' => ['required', 'date_format:Y-m-d',],
            'national_code' => ['nullable', 'national_code', Rule::unique('agents', 'MelliCode')],
        ];
    }
}
