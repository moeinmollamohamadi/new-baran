<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agent;
use App\Models\Agenthole;
use App\Models\Hole;
use App\Models\Owner;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class EditAgent extends Component
{
    use WithPagination;

    public $agent;

    public string $search = '';

    public string $name = '';
    public string $mobile = '';
    public string $national_code = '';
    public string $address = '';
    public string $birthday;

    public array $holeIds = [];

    protected $listeners = ['setBirthday'];

    public function mount(Agent $agent)
    {
        $this->agent = $agent;

        $this->holeIds = $agent->getHoleIds();

        $this->name = $agent->Name_Lname;
        $this->mobile = $agent->Mobile;
        $this->address = $agent->Address ?? '';
        $this->national_code = $agent->MelliCode ?? '';

        $this->birthday = ($agent->BirthDay ?? now())->format('Y-m-d');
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

        $this->agent->update([

            'Name_Lname' => $this->name,
            'Mobile' => $this->mobile,
            'Address' => $this->address,
            'BirthDay' => $this->birthday,
            'MelliCode' => $this->national_code,

        ]);

        $this->agent->refresh();
        $this->emitSelf('saved');
    }

    public function toggleHole(Hole $hole)
    {
        if (!in_array($hole->id, $this->holeIds)) {

            $relation = new Agenthole;
            $relation->agent_id = $this->agent->id;
            $relation->hole_id = $hole->id;
            $relation->save();

            $h_name = $hole['Name'];

            sendSMS([$this->agent['Mobile']], " شما در سمت متصدی به ایستگاه $h_name اضافه شدید.");

            foreach (Owner::query()->where('hid', $hole->id)->get() as $owner) {
                $a_name = $this->agent['Name_Lname'];

                $text = "$a_name به عنوان متصدی به ایستگاه " . "$h_name منتصب گردید.";

                sendSMS([$owner['Mobile1']], $text);
            }
        } else {
            Agenthole::query()
                ->where('agent_id', $this->agent->id)
                ->where('hole_id', $hole->id)
                ->delete();
        }

        $this->holeIds = $this->agent->getHoleIds();
    }

    public function render()
    {
        $holes = Hole::query()
            ->where('Name', 'like', "%{$this->search}%")
            ->orWhere('Number_Sahrayi', 'like', "%{$this->search}%")
            ->orWhere('HoleMobile', 'like', "%{$this->search}%")
            ->orderBy('id','desc')
        ;

        $granted = Hole::query()
            ->whereIn('id', $this->holeIds);

        return view('livewire.admin.forms.edit-agent', [

            'granted' => $granted->paginate(),
            'holes' =>  $holes->limit(20)->get(),
        ])
            ->layout('layouts.tailwind-admin');

    }

    protected function getRules(): array
    {
        return [
            'name' => ['required', 'string',],
            'mobile' => ['required', 'mobile', Rule::unique('agents', 'Mobile')->ignore($this->agent ? $this->agent->id : 0)],
            'address' => ['required', 'string',],
            'birthday' => ['required', 'date_format:Y-m-d',],
            'national_code' => ['required', 'national_code', Rule::unique('agents', 'MelliCode')->ignore($this->agent ? $this->agent->id : 0)],
        ];
    }
}
