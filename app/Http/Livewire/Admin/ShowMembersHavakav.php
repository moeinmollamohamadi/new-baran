<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;

class ShowMembersHavakav extends Component
{
    public $users = [];
    public $members ;
    public $text;
    public function mount(){
        $this->members=\App\MobailHavakav::AllMobileUsers();


            foreach ($this->members as $i => $member) {

                    $this->members[$i] = [
                        'name' => $member['name'],
                        'mobile' => $member['mobile'] ,
                        'updated_at' => $member['updated_at'] ,
                        'id' => $member['id'] ,
                        'check' => false,
                    ];
            }


    }
    protected function getRules()
    {
        return [
            'text' => 'required|string',
        ];
    }
    public function send()
    {
        $this->validate();

        foreach ($this->members as $member)
            if ($member['check'])
                sendSMS($member['mobile'], $this->text);



        $this->emitSelf('saved');

        $str='پیامکی با عنوان ';
        $str.=$this->text;
        $str.=' ';
        $str.='ارسال شد.';
        $this->text = '';
        session()->flash('accepted', $str);

    }

    public function render()
    {



        return view('livewire.admin.show-members-havakav')->layout('layouts.tailwind-admin');
    }
}
