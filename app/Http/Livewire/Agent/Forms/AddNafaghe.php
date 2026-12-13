<?php

namespace App\Http\Livewire\Agent\Forms;

use App\Models\AgentNafaghe;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\OwnerNafaghe;
use Livewire\Component;
use function auth;

class AddNafaghe extends Component
{
    public string $title = '';
    public string $description = '';
    public string $sum_price = '';
    public $hid = '';

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        $hole = Hole::query()->find($this->hid);
        $unitPrice = round($this->sum_price / ($hole->Dang * 16));

        $nafaghe = new AgentNafaghe();
        $nafaghe->title = $this->title;
        $nafaghe->hid = $this->hid;
        $nafaghe->agid = auth()->user()->agent->id;
        $nafaghe->sum_price = $this->sum_price;
        $nafaghe->unitPrice = $unitPrice;
        $nafaghe->description = $this->description;
        $nafaghe->created_at = now();
        $nafaghe->updated_at = now();
        $nafaghe->save();
        /*        $nafaghe=AgentNafaghe::query()
                    ->where('agid',\auth()->user()->agent->id)
                    ->where('sum_price',$this->sum_price)
                    ->where('unitPrice',$unitPrice)
                    ->first();*/

        $owners = Owner::query()->where('hid', $this->hid)->get();

        if (isset($owners))
            foreach ($owners as $owner) {
                $owner_nafaghe = new OwnerNafaghe();

                $owner_nafaghe->Nafaghe_id = $nafaghe->id;
                $owner_nafaghe->oid = $owner->id;
                $owner_nafaghe->hole_id = $nafaghe->hid;
                $owner_nafaghe->sumPrice = $unitPrice * $owner->Habbeh;
                $owner_nafaghe->created_at = now();
                $owner_nafaghe->updated_at = now();
                $owner_nafaghe->save();
            }

        $this->redirectRoute('nAgent.nafaghe');
    }

    public function render()
    {
        $holes = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds())->get();


        return view('livewire.agent.forms.add-nafaghe', [
            'holes' => $holes,
        ])->layout('layouts.tailwind-agent');
    }

    protected function getRules(): array
    {
        return [
            'title' => 'required|string',
            'sum_price' => 'required',
            'hid' => 'required',
        ];
    }
}
