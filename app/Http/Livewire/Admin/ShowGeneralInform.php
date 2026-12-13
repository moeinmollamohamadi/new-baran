<?php

namespace App\Http\Livewire\Admin;

use App\Models\Agent;
use App\Models\Agricul;
use App\Models\Owner;
use Livewire\Component;

class ShowGeneralInform extends Component
{

    public $owners = [];
    public $agents = [];
    public $agricultures = [];
    public $owner_id;
    public $agent_id;
    public $search_owner;
    public $search_agent;
    public $search_agricul;

    public string $text = '';

    public function mount()
    {
        $owners = Owner::query()->get();
        $agents = Agent::query()->get();
        $agriculs = Agricul::query()->get();
        if (request('owner_id'))
            $this->owner_id = request('owner_id');
        if (request('agent_id'))
            $this->agent_id = request('agent_id');

        if ($this->owner_id && !$this->agent_id) {
            foreach ($owners as $i => $owner) {
                if ($this->owner_id == $owner->id){
                    $this->owners[$i] = [
                        'name' => $owner->getFullNameAttribute(),
                        'mobile' => $owner->Mobile1,
                        'check' => true,
                    ];
                    if ($owner->WorkerFLname&&$owner->Mobile2){
                        $this->owners[$i] = [
                            'name' => $owner->WorkerFLname.' (نماینده کشاورز) ',
                            'mobile' => $owner->Mobile2 ,
                            'check' => false,
                        ];

                    }

                }

            }
        }
        if (!$this->owner_id && $this->agent_id) {
            foreach ($agents as $i => $agent)
                if ($this->agent_id == $agent->id) {
                    $this->agents[$i] = [
                        'name' => $agent->getName(),
                        'mobile' => $agent->Mobile,
                        'check' => true,
                    ];
                }

        }

        if (!$this->owner_id && !$this->agent_id) {
            foreach ($agriculs as $i => $agricul)
                $this->agricultures[$i] = [
                    'name' => $agricul->getFullName(),
                    'mobile' => $agricul->Mobile,
                    'check' => false,
                ];

            foreach ($agents as $i => $agent)
                $this->agents[$i] = [
                    'name' => $agent->getName(),
                    'mobile' => $agent->Mobile,
                    'check' => false,
                ];


            foreach ($owners as $i => $owner) {
                $this->owners[$i] = [
                    'name' => $owner->getFullNameAttribute(),
                    'mobile' => $owner->Mobile1 ,
                    'check' => false,
                ];
                if ($owner->WorkerFLname&&$owner->Mobile2){
                    $this->owners[$i] = [
                        'name' => $owner->WorkerFLname.' (نماینده کشاورز) ',
                        'mobile' => $owner->Mobile2 ,
                        'check' => false,
                    ];

                }

            }

        }

    }

    public function OwnerAll()
    {
        foreach ($this->owners as $i => $owner) {
            $this->owners[$i]['check'] = !$this->owners[$i]['check'];
        }

    }

    public function AgentAll()
    {
        foreach ($this->agents as $i => $agent) {
            $this->agents[$i]['check'] = !$agent['check'];
        }

    }

    public function AgricultureAll()
    {
        foreach ($this->agricultures as $i => $agriculture) {
            $this->agricultures[$i]['check'] = !$this->agricultures[$i]['check'];
        }

    }

    public function send()
    {
        $this->validate();

        foreach ($this->owners as $owner)
            if ($owner['check'])
                sendSMS($owner['mobile'], $this->text);


        foreach ($this->agents as $agent)
            if ($agent['check'])
                sendSms($agent['mobile'], $this->text);

        foreach ($this->agricultures as $agriculture)
            if ($agriculture['check'])
                sendSMS($agriculture['mobile'], $this->text);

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
        if ($this->search_owner)
        {
            $search=$this->search_owner;
            // فیلتر کردن آرایه بر اساس نام
            $own = array_filter($this->owners, function ($owners) use ($search) {
                return stripos($owners['name'], $search) !== false;
            });

        }else{
            $own=$this->owners;
        }

        if ($this->search_agent)
        {
            $search=$this->search_agent;
            // فیلتر کردن آرایه بر اساس نام
            $agen = array_filter($this->agents, function ($agents) use ($search) {
                return stripos($agents['name'], $search) !== false;
            });

        }else{
            $agen=$this->agents;
        }
        if ($this->search_agricul)
        {
            $search=$this->search_agricul;
            // فیلتر کردن آرایه بر اساس نام
            $agri = array_filter($this->agricultures, function ($agricultures) use ($search) {
                return stripos($agricultures['name'], $search) !== false;
            });

        }else{
            $agri=$this->agricultures;
        }

        return view('livewire.admin.show-general-inform', [
            'own'=>$own,
            'agen'=>$agen,
            'agri'=>$agri,

        ])
            ->layout('layouts.tailwind-admin');

    }

    protected function getRules()
    {
        return [
            'text' => 'required|string',
        ];
    }
}
